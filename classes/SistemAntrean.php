<?php
require_once __DIR__ . '/Database.php';

class SistemAntrean {
    private $db;
    private $waktuPerPasien = 10; // Estimasi 10 Menit per orang
    
    // --- KONFIGURASI POLI (KUOTA & JAM BUKA) ---
    private $poliConfig = [
        'Umum' => ['kuota' => 20, 'jam_buka' => '08:00'],
        'Gigi' => ['kuota' => 20, 'jam_buka' => '09:00'],
        'Anak' => ['kuota' => 20, 'jam_buka' => '09:00'],
        'Mata' => ['kuota' => 20, 'jam_buka' => '13:00'], 
        'THT'  => ['kuota' => 20, 'jam_buka' => '10:00']
    ];
    
    public function __construct() {
        $this->db = new Database();
        date_default_timezone_set('Asia/Jakarta');
    }
    
    // --- 1. PENDAFTARAN PASIEN (Cek Kuota & Duplikasi) ---
    public function ambilAntrian($pasienId, $poli, $tanggalKunjungan) {
        $conn = $this->db->getConn();
        
        // Cek Config Poli
        if (!array_key_exists($poli, $this->poliConfig)) {
            return ['success' => false, 'message' => "Poli tidak valid."];
        }

        // Cek Duplikasi Antrean Aktif
        $sqlGlobal = "SELECT poli, status FROM antrian WHERE pasien_id = ? AND tanggal_kunjungan = ? AND status IN ('menunggu', 'dipanggil')";
        $stmtGlobal = $conn->prepare($sqlGlobal);
        $stmtGlobal->bind_param("is", $pasienId, $tanggalKunjungan);
        $stmtGlobal->execute();
        if ($stmtGlobal->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => "Anda masih memiliki antrean aktif untuk tanggal tersebut."];
        }

        // Cek Kuota
        $kuotaMaksimal = $this->poliConfig[$poli]['kuota'];
        $stmtKuota = $conn->prepare("SELECT COUNT(*) as total FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? AND status != 'batal'");
        $stmtKuota->bind_param("ss", $poli, $tanggalKunjungan);
        $stmtKuota->execute();
        $terisi = $stmtKuota->get_result()->fetch_assoc()['total'];
        
        if ($terisi >= $kuotaMaksimal) {
            return ['success' => false, 'message' => "Mohon maaf, Kuota Poli $poli untuk tanggal tersebut sudah PENUH ($terisi/$kuotaMaksimal)."];
        }

        // Simpan Data
        $noAntrian = $this->generateNoAntrian($poli, $tanggalKunjungan);
        $estimasi = $this->hitungEstimasi($poli, $tanggalKunjungan);
        
        $stmt = $conn->prepare("INSERT INTO antrian (pasien_id, no_antrian, poli, tanggal_kunjungan, estimasi_waktu, created_at, status) VALUES (?, ?, ?, ?, ?, NOW(), 'menunggu')");
        $stmt->bind_param("issss", $pasienId, $noAntrian, $poli, $tanggalKunjungan, $estimasi);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'no_antrian' => $noAntrian,
                'estimasi_waktu' => $estimasi,
                'poli' => $poli,
                'tanggal' => $tanggalKunjungan,
                'jam_buka' => $this->poliConfig[$poli]['jam_buka']
            ];
        }
        return ['success' => false, 'message' => 'Gagal menyimpan data antrean.'];
    }

    // --- 2. VERIFIKASI KEHADIRAN (CHECK-IN) ---
    public function verifikasiKedatangan($noAntrian) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        
        $stmt = $conn->prepare("
            SELECT a.id, a.no_antrian, a.waktu_kedatangan, a.poli, p.nama 
            FROM antrian a 
            JOIN pasien p ON a.pasien_id = p.id 
            WHERE a.no_antrian = ? 
            AND a.tanggal_kunjungan = ? 
            AND a.status = 'menunggu'
        ");
        
        $stmt->bind_param("ss", $noAntrian, $today);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        if (!$result) {
            return ['success' => false, 'message' => 'Nomor antrean tidak ditemukan untuk jadwal hari ini.'];
        }
        
        if ($result['waktu_kedatangan'] != NULL) {
            return ['success' => false, 'message' => 'Pasien ' . $result['nama'] . ' sudah check-in sebelumnya.'];
        }

        $update = $conn->prepare("UPDATE antrian SET waktu_kedatangan = NOW() WHERE id = ?");
        $update->bind_param("i", $result['id']);
        
        if ($update->execute()) {
            return ['success' => true, 'message' => 'Berhasil! Pasien <b>' . $result['nama'] . '</b> (' . $result['no_antrian'] . ') ditandai HADIR.'];
        }
        return ['success' => false, 'message' => 'Gagal update database.'];
    }

    // --- 3. FUNGSI BARU: CEK POSISI ANTREAN (Untuk File Cek PHP) ---
    public function cekPosisiAntrian($poli, $tanggalKunjungan, $antrianId) {
        $conn = $this->db->getConn();
        
        $stmt = $conn->prepare("
            SELECT COUNT(*) as sisa_antrian 
            FROM antrian 
            WHERE poli = ? 
            AND tanggal_kunjungan = ? 
            AND status IN ('menunggu', 'dipanggil') 
            AND id < ?
        ");
        
        $stmt->bind_param("ssi", $poli, $tanggalKunjungan, $antrianId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        return $result['sisa_antrian'] + 1;
    }

    // --- 4. INFO KUOTA HARIAN ---
    public function getInfoKuotaHarian() {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        $info = [];

        foreach ($this->poliConfig as $namaPoli => $config) {
            $stmt = $conn->prepare("SELECT COUNT(*) as terisi FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? AND status != 'batal'");
            $stmt->bind_param("ss", $namaPoli, $today);
            $stmt->execute();
            $terisi = $stmt->get_result()->fetch_assoc()['terisi'];
            
            $kuota = $config['kuota'];
            $sisa = $kuota - $terisi;
            if ($sisa < 0) $sisa = 0;

            $info[] = [
                'poli' => $namaPoli,
                'buka' => $config['jam_buka'],
                'kuota' => $kuota,
                'terisi' => $terisi,
                'sisa' => $sisa,
                'status_penuh' => ($sisa == 0)
            ];
        }
        return $info;
    }

    // --- 5. HELPER FUNCTIONS ---
    public function getPoliList() {
        return $this->poliConfig;
    }
    
    private function generateNoAntrian($poli, $tanggalKunjungan) {
        $conn = $this->db->getConn();
        $prefix = strtoupper(substr($poli, 0, 1));
        $stmt = $conn->prepare("SELECT no_antrian FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? ORDER BY id DESC LIMIT 1");
        $stmt->bind_param("ss", $poli, $tanggalKunjungan);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $nextNum = $result ? intval(substr($result['no_antrian'], 1)) + 1 : 1;
        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }
    
    private function hitungEstimasi($poli, $tanggalKunjungan) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        $jamBukaPoli = $this->poliConfig[$poli]['jam_buka'] ?? "08:00"; 

        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? AND status IN ('menunggu', 'dipanggil')");
        $stmt->bind_param("ss", $poli, $tanggalKunjungan);
        $stmt->execute();
        $jumlahAntrianDiDepan = $stmt->get_result()->fetch_assoc()['total'];

        $waktuBukaTimestamp = strtotime($tanggalKunjungan . ' ' . $jamBukaPoli);
        $sekarang = time();
        $durasiTungguDetik = $jumlahAntrianDiDepan * ($this->waktuPerPasien * 60);

        if ($tanggalKunjungan > $today || ($tanggalKunjungan == $today && $sekarang < $waktuBukaTimestamp)) {
             $selisihKeBuka = ($sekarang < $waktuBukaTimestamp) ? ($waktuBukaTimestamp - $sekarang) : 0;
             return $this->detikKeJam($selisihKeBuka + $durasiTungguDetik);
        }
        if ($jumlahAntrianDiDepan == 0) return "00:00:00"; 
        return $this->detikKeJam($durasiTungguDetik);
    }
    
    private function detikKeJam($detik) {
        $jam = floor($detik / 3600);
        $menit = floor(($detik % 3600) / 60);
        $sisaDetik = $detik % 60;
        return sprintf("%02d:%02d:%02d", $jam, $menit, $sisaDetik);
    }
    
    // Fungsi wajib untuk dashboard petugas
    public function updateStatusAntrian($id, $status) {
        $conn = $this->db->getConn();
        $stmt = $conn->prepare("UPDATE antrian SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute() ? ['success' => true] : ['success' => false];
    }

    public function batalkanAntrian($noAntrian) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        $stmt = $conn->prepare("UPDATE antrian SET status = 'batal' WHERE no_antrian = ? AND tanggal_kunjungan >= ? AND status IN ('menunggu', 'dipanggil')");
        $stmt->bind_param("ss", $noAntrian, $today);
        $stmt->execute();
        return $stmt->affected_rows > 0 ? ['success' => true, 'message' => 'Antrean dibatalkan'] : ['success' => false, 'message' => 'Gagal batal'];
    }

    public function skipAntrian($id) {
        $conn = $this->db->getConn();
        $stmt = $conn->prepare("UPDATE antrian SET status = 'menunggu', waktu_panggil = NULL WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() ? ['success' => true] : ['success' => false];
    }
    
    // Getters untuk Petugas
    public function getAntrianMenunggu($poli = null) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        if ($poli) {
            $stmt = $conn->prepare("SELECT a.*, p.nama FROM antrian a JOIN pasien p ON a.pasien_id = p.id WHERE a.poli = ? AND a.tanggal_kunjungan = ? AND a.status = 'menunggu' ORDER BY a.id ASC");
            $stmt->bind_param("ss", $poli, $today);
        } else {
            $stmt = $conn->prepare("SELECT a.*, p.nama FROM antrian a JOIN pasien p ON a.pasien_id = p.id WHERE a.tanggal_kunjungan = ? AND a.status = 'menunggu' ORDER BY a.poli, a.id ASC");
            $stmt->bind_param("s", $today);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getAntrianDipanggil($poli = null) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        if ($poli) {
            $stmt = $conn->prepare("SELECT a.*, p.nama FROM antrian a JOIN pasien p ON a.pasien_id = p.id WHERE a.poli = ? AND a.tanggal_kunjungan = ? AND a.status = 'dipanggil' ORDER BY a.waktu_panggil DESC LIMIT 1");
            $stmt->bind_param("ss", $poli, $today);
        } else {
            $stmt = $conn->prepare("SELECT a.*, p.nama FROM antrian a JOIN pasien p ON a.pasien_id = p.id WHERE a.tanggal_kunjungan = ? AND a.status = 'dipanggil' ORDER BY a.waktu_panggil DESC");
            $stmt->bind_param("s", $today);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function panggilAntrianBerikutnya($poli) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        // Logic Smart Calling (Join Pasien)
        $cekAktif = $conn->prepare("SELECT id FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? AND status = 'dipanggil'");
        $cekAktif->bind_param("ss", $poli, $today);
        $cekAktif->execute();
        if ($cekAktif->get_result()->num_rows > 0) return ['success' => false, 'message' => 'Selesaikan antrean aktif dulu.'];

        $stmt = $conn->prepare("SELECT a.*, p.nama FROM antrian a JOIN pasien p ON a.pasien_id = p.id WHERE a.poli = ? AND a.tanggal_kunjungan = ? AND a.status = 'menunggu' AND a.waktu_kedatangan IS NOT NULL ORDER BY a.waktu_kedatangan ASC, a.id ASC LIMIT 1");
        $stmt->bind_param("ss", $poli, $today);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($nextAntrian = $result->fetch_assoc()) {
            $update = $conn->prepare("UPDATE antrian SET status = 'dipanggil', waktu_panggil = NOW() WHERE id = ?");
            $update->bind_param("i", $nextAntrian['id']);
            return $update->execute() ? ['success' => true, 'data' => $nextAntrian] : ['success' => false, 'message' => 'Gagal update'];
        } 
        return ['success' => false, 'message' => 'Tidak ada antrean menunggu yang sudah Check-In.'];
    }
}
?>