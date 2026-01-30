<?php
require_once __DIR__ . '/Database.php';

class SistemPendaftaran {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Validasi & simpan data pasien
    public function daftarPasien($nama, $nik, $noTelp, $alamat) {
        $conn = $this->db->getConn();
        
        // Validasi
        if (empty($nama) || empty($nik)) {
            return ['success' => false, 'message' => 'Nama dan NIK wajib diisi'];
        }
        
        if (strlen($nik) != 16) {
            return ['success' => false, 'message' => 'NIK harus 16 digit'];
        }
        
        // Generate nomor pendaftaran
        $noPendaftaran = 'REG' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $stmt = $conn->prepare("INSERT INTO pasien (no_pendaftaran, nama, nik, no_telp, alamat) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $noPendaftaran, $nama, $nik, $noTelp, $alamat);
        
        if ($stmt->execute()) {
            return [
                'success' => true, 
                'message' => 'Pendaftaran berhasil',
                'no_pendaftaran' => $noPendaftaran,
                'pasien_id' => $this->db->lastInsertId()
            ];
        }
        
        return ['success' => false, 'message' => 'Gagal menyimpan data'];
    }
    
    // Cari pasien berdasarkan NIK
    public function cariPasien($nik) {
        $conn = $this->db->getConn();
        $stmt = $conn->prepare("SELECT * FROM pasien WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
