<?php
require_once __DIR__ . '/Database.php';

class Petugas {
    private $db;

    public function __construct() {
        $this->db = new Database();
        date_default_timezone_set('Asia/Jakarta');
    }

    public function login($username, $password) {
        $conn = $this->db->getConn();
        $stmt = $conn->prepare("SELECT * FROM petugas WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }

    // --- LOGIKA UTAMA PEMANGGILAN (PRIORITAS CHECK-IN) ---
    public function panggilAntrianBerikutnya($poli) {
        $conn = $this->db->getConn();
        $today = date('Y-m-d');
        
        // 1. Cek antrean aktif (Query ini aman, tidak butuh nama)
        $cekAktif = $conn->prepare("SELECT id FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? AND status = 'dipanggil'");
        $cekAktif->bind_param("ss", $poli, $today);
        $cekAktif->execute();
        if ($cekAktif->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Harap selesaikan antrean yang sedang dipanggil terlebih dahulu.'];
        }

        // 2. CARI PASIEN BERIKUTNYA 
        $stmt = $conn->prepare("
            SELECT a.*, p.nama 
            FROM antrian a 
            JOIN pasien p ON a.pasien_id = p.id 
            WHERE a.poli = ? 
            AND a.tanggal_kunjungan = ? 
            AND a.status = 'menunggu' 
            AND a.waktu_kedatangan IS NOT NULL 
            ORDER BY a.waktu_kedatangan ASC, a.id ASC 
            LIMIT 1
        ");
        
        $stmt->bind_param("ss", $poli, $today);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($nextAntrian = $result->fetch_assoc()) {
            // Update status jadi 'dipanggil'
            $update = $conn->prepare("UPDATE antrian SET status = 'dipanggil', waktu_panggil = NOW() WHERE id = ?");
            $update->bind_param("i", $nextAntrian['id']);
            
            if ($update->execute()) {
                // Return data sudah lengkap dengan 'nama' berkat JOIN di atas
                return ['success' => true, 'data' => $nextAntrian];
            } else {
                return ['success' => false, 'message' => 'Gagal mengupdate status antrean.'];
            }
        } else {
            $cekSisa = $conn->prepare("SELECT COUNT(*) as total FROM antrian WHERE poli = ? AND tanggal_kunjungan = ? AND status = 'menunggu'");
            $cekSisa->bind_param("ss", $poli, $today);
            $cekSisa->execute();
            $sisa = $cekSisa->get_result()->fetch_assoc()['total'];
            
            if ($sisa > 0) {
                return ['success' => false, 'message' => 'Masih ada ' . $sisa . ' pasien, tapi BELUM ADA yang Check-In.'];
            }
            return ['success' => false, 'message' => 'Tidak ada antrean menunggu.'];
        }
    }
    public function updateStatusAntrian($id, $status) {
        $conn = $this->db->getConn();
        if (!in_array($status, ['menunggu', 'dipanggil', 'selesai', 'batal'])) return ['success' => false, 'message' => 'Status invalid'];

        $stmt = $conn->prepare("UPDATE antrian SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute() ? ['success' => true] : ['success' => false, 'message' => 'Error update'];
    }
    
    public function skipAntrian($id) {
        $conn = $this->db->getConn();
        $stmt = $conn->prepare("UPDATE antrian SET status = 'menunggu', waktu_panggil = NULL WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() ? ['success' => true, 'message' => 'Antrean dilewati'] : ['success' => false];
    }
}
?>