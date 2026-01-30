CREATE DATABASE IF NOT EXISTS antrian_rs;
USE antrian_rs;

-- Tabel Pasien
CREATE TABLE IF NOT EXISTS pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    nik VARCHAR(16) UNIQUE NOT NULL, --  UNIQUE agar NIK tidak bisa ganda di level database
    no_telp VARCHAR(15),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Antrian
CREATE TABLE IF NOT EXISTS antrian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT NOT NULL,
    no_antrian VARCHAR(10) NOT NULL,
    poli VARCHAR(50) NOT NULL,
    tanggal_kunjungan DATE NOT NULL, 
    status ENUM('menunggu', 'dipanggil', 'selesai', 'batal') DEFAULT 'menunggu',
    estimasi_waktu VARCHAR(50),
    waktu_panggil TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id),
    -- Mencegah satu pasien daftar poli yang sama di tanggal yang sama (Double Protection)
    UNIQUE KEY unique_antrian (pasien_id, poli, tanggal_kunjungan)
);

-- Tabel Petugas
CREATE TABLE IF NOT EXISTS petugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    poli VARCHAR(50) NOT NULL
);

-- Insert default petugas
INSERT INTO petugas (username, password, nama, poli) VALUES 
('petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petugas Umum', 'Umum'),
('petugas2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petugas Gigi', 'Gigi');
-- Password default: password