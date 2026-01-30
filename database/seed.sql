-- Seed data untuk testing sistem antrian rumah sakit
USE antrian_rs;

-- Hapus data lama
TRUNCATE TABLE antrian;
TRUNCATE TABLE pasien;
TRUNCATE TABLE petugas;

-- Insert data petugas
-- Password untuk semua petugas: password
INSERT INTO petugas (username, password, nama, poli) VALUES 
('petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Ahmad Fauzi', 'Umum'),
('petugas2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Siti Nurhaliza', 'Gigi'),
('petugas3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Budi Santoso', 'Anak'),
('petugas4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Rina Wijaya', 'Mata'),
('petugas5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Hendra Gunawan', 'THT');

-- Insert data pasien
INSERT INTO pasien (no_pendaftaran, nama, nik, no_telp, alamat, created_at) VALUES 
('REG202412090001', 'Andi Wijaya', '3201234567890001', '081234567890', 'Jl. Merdeka No. 10, Jakarta', NOW()),
('REG202412090002', 'Budi Santoso', '3201234567890002', '081234567891', 'Jl. Sudirman No. 20, Jakarta', NOW()),
('REG202412090003', 'Citra Dewi', '3201234567890003', '081234567892', 'Jl. Gatot Subroto No. 30, Jakarta', NOW()),
('REG202412090004', 'Dedi Kurniawan', '3201234567890004', '081234567893', 'Jl. Thamrin No. 40, Jakarta', NOW()),
('REG202412090005', 'Eka Putri', '3201234567890005', '081234567894', 'Jl. Kuningan No. 50, Jakarta', NOW()),
('REG202412090006', 'Fajar Ramadhan', '3201234567890006', '081234567895', 'Jl. Senayan No. 60, Jakarta', NOW()),
('REG202412090007', 'Gita Savitri', '3201234567890007', '081234567896', 'Jl. Menteng No. 70, Jakarta', NOW()),
('REG202412090008', 'Hadi Purnomo', '3201234567890008', '081234567897', 'Jl. Kemang No. 80, Jakarta', NOW()),
('REG202412090009', 'Indah Permata', '3201234567890009', '081234567898', 'Jl. Kebayoran No. 90, Jakarta', NOW()),
('REG202412090010', 'Joko Widodo', '3201234567890010', '081234567899', 'Jl. Cikini No. 100, Jakarta', NOW()),
('REG202412090011', 'Kartika Sari', '3201234567890011', '081234567800', 'Jl. Tebet No. 110, Jakarta', NOW()),
('REG202412090012', 'Lukman Hakim', '3201234567890012', '081234567801', 'Jl. Matraman No. 120, Jakarta', NOW()),
('REG202412090013', 'Maya Anggraini', '3201234567890013', '081234567802', 'Jl. Cawang No. 130, Jakarta', NOW()),
('REG202412090014', 'Nanda Pratama', '3201234567890014', '081234567803', 'Jl. Pancoran No. 140, Jakarta', NOW()),
('REG202412090015', 'Olivia Tan', '3201234567890015', '081234567804', 'Jl. Kelapa Gading No. 150, Jakarta', NOW());

-- Insert data antrian untuk hari ini
-- Poli Umum
INSERT INTO antrian (pasien_id, no_antrian, poli, status, estimasi_waktu, created_at) VALUES 
(1, 'U001', 'Umum', 'selesai', '00:00:00', NOW()),
(2, 'U002', 'Umum', 'dipanggil', '00:10:00', NOW()),
(3, 'U003', 'Umum', 'menunggu', '00:20:00', NOW()),
(4, 'U004', 'Umum', 'menunggu', '00:30:00', NOW()),
(5, 'U005', 'Umum', 'menunggu', '00:40:00', NOW());

-- Poli Gigi
INSERT INTO antrian (pasien_id, no_antrian, poli, status, estimasi_waktu, created_at) VALUES 
(6, 'G001', 'Gigi', 'selesai', '00:00:00', NOW()),
(7, 'G002', 'Gigi', 'dipanggil', '00:10:00', NOW()),
(8, 'G003', 'Gigi', 'menunggu', '00:20:00', NOW()),
(9, 'G004', 'Gigi', 'menunggu', '00:30:00', NOW());

-- Poli Anak
INSERT INTO antrian (pasien_id, no_antrian, poli, status, estimasi_waktu, created_at) VALUES 
(10, 'A001', 'Anak', 'dipanggil', '00:00:00', NOW()),
(11, 'A002', 'Anak', 'menunggu', '00:10:00', NOW()),
(12, 'A003', 'Anak', 'menunggu', '00:20:00', NOW());

-- Poli Mata
INSERT INTO antrian (pasien_id, no_antrian, poli, status, estimasi_waktu, created_at) VALUES 
(13, 'M001', 'Mata', 'dipanggil', '00:00:00', NOW()),
(14, 'M002', 'Mata', 'menunggu', '00:10:00', NOW());

-- Poli THT
INSERT INTO antrian (pasien_id, no_antrian, poli, status, estimasi_waktu, created_at) VALUES 
(15, 'T001', 'THT', 'menunggu', '00:00:00', NOW());

-- Update waktu panggil untuk antrian yang dipanggil
UPDATE antrian SET waktu_panggil = NOW() WHERE status = 'dipanggil';

SELECT 'Seed data berhasil dijalankan!' as message;
SELECT 'Total Pasien:', COUNT(*) FROM pasien;
SELECT 'Total Petugas:', COUNT(*) FROM petugas;
SELECT 'Total Antrian:', COUNT(*) FROM antrian;
