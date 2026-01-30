SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00"; 

-- --------------------------------------------------------

DROP TABLE IF EXISTS `pasien`;
CREATE TABLE IF NOT EXISTS `pasien` (
  `id` int NOT NULL AUTO_INCREMENT,
  `no_pendaftaran` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `alamat` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_pendaftaran` (`no_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id`, `no_pendaftaran`, `nama`, `nik`, `no_telp`, `alamat`, `created_at`) VALUES
(1, 'REG202412090001', 'Andi Wijaya', '3201234567890001', '081234567890', 'Jl. Merdeka No. 10, Jakarta', '2025-12-10 00:30:09'),
(2, 'REG202412090002', 'Budi Santoso', '3201234567890002', '081234567891', 'Jl. Sudirman No. 20, Jakarta', '2025-12-10 00:30:09'),
(3, 'REG202412090003', 'Citra Dewi', '3201234567890003', '081234567892', 'Jl. Gatot Subroto No. 30, Jakarta', '2025-12-10 00:30:09'),
(4, 'REG202412090004', 'Dedi Kurniawan', '3201234567890004', '081234567893', 'Jl. Thamrin No. 40, Jakarta', '2025-12-10 00:30:09'),
(5, 'REG202412090005', 'Eka Putri', '3201234567890005', '081234567894', 'Jl. Kuningan No. 50, Jakarta', '2025-12-10 00:30:09'),
(6, 'REG202412090006', 'Fajar Ramadhan', '3201234567890006', '081234567895', 'Jl. Senayan No. 60, Jakarta', '2025-12-10 00:30:09'),
(7, 'REG202412090007', 'Gita Savitri', '3201234567890007', '081234567896', 'Jl. Menteng No. 70, Jakarta', '2025-12-10 00:30:09'),
(8, 'REG202412090008', 'Hadi Purnomo', '3201234567890008', '081234567897', 'Jl. Kemang No. 80, Jakarta', '2025-12-10 00:30:09'),
(9, 'REG202412090009', 'Indah Permata', '3201234567890009', '081234567898', 'Jl. Kebayoran No. 90, Jakarta', '2025-12-10 00:30:09'),
(10, 'REG202412090010', 'Joko Widodo', '3201234567890010', '081234567899', 'Jl. Cikini No. 100, Jakarta', '2025-12-10 00:30:09'),
(11, 'REG202412090011', 'Kartika Sari', '3201234567890011', '081234567800', 'Jl. Tebet No. 110, Jakarta', '2025-12-10 00:30:09'),
(12, 'REG202412090012', 'Lukman Hakim', '3201234567890012', '081234567801', 'Jl. Matraman No. 120, Jakarta', '2025-12-10 00:30:09'),
(13, 'REG202412090013', 'Maya Anggraini', '3201234567890013', '081234567802', 'Jl. Cawang No. 130, Jakarta', '2025-12-10 00:30:09'),
(14, 'REG202412090014', 'Nanda Pratama', '3201234567890014', '081234567803', 'Jl. Pancoran No. 140, Jakarta', '2025-12-10 00:30:09'),
(15, 'REG202412090015', 'Olivia Tan', '3201234567890015', '081234567804', 'Jl. Kelapa Gading No. 150, Jakarta', '2025-12-10 00:30:09');

-- --------------------------------------------------------

--
-- Table structure for table `antrian`
--

DROP TABLE IF EXISTS `antrian`;
CREATE TABLE IF NOT EXISTS `antrian` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pasien_id` int NOT NULL,
  `no_antrian` varchar(10) NOT NULL,
  `poli` varchar(50) NOT NULL,
  
  `tanggal_kunjungan` date NOT NULL, 
  
  `status` enum('menunggu','dipanggil','selesai','batal') DEFAULT 'menunggu',
  `estimasi_waktu` varchar(50) DEFAULT NULL, 
  `waktu_panggil` timestamp NULL DEFAULT NULL,
  
  `waktu_kedatangan` timestamp NULL DEFAULT NULL, 
  
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pasien_id` (`pasien_id`),
  UNIQUE KEY `unique_antrian` (`pasien_id`, `poli`, `tanggal_kunjungan`) 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `antrian`
-- Tanggal kunjungan saya set '2025-12-10' sesuai data asli 
--

INSERT INTO `antrian` (`id`, `pasien_id`, `no_antrian`, `poli`, `tanggal_kunjungan`, `status`, `estimasi_waktu`, `waktu_panggil`, `waktu_kedatangan`, `created_at`) VALUES
(1, 1, 'U001', 'Umum', '2025-12-10', 'selesai', '00:00:00', NULL, NULL, '2025-12-10 00:30:09'),
(2, 2, 'U002', 'Umum', '2025-12-10', 'selesai', '00:10:00', '2025-12-10 00:30:10', NULL, '2025-12-10 00:30:09'),
(3, 3, 'U003', 'Umum', '2025-12-10', 'selesai', '00:20:00', '2025-12-10 00:33:06', NULL, '2025-12-10 00:30:09'),
(4, 4, 'U004', 'Umum', '2025-12-10', 'batal', '00:30:00', '2025-12-10 03:27:31', NULL, '2025-12-10 00:30:09'),
(5, 5, 'U005', 'Umum', '2025-12-10', 'dipanggil', '00:40:00', '2025-12-10 03:27:35', NULL, '2025-12-10 00:30:09'),
(6, 6, 'G001', 'Gigi', '2025-12-10', 'selesai', '00:00:00', NULL, NULL, '2025-12-10 00:30:09'),
(7, 7, 'G002', 'Gigi', '2025-12-10', 'dipanggil', '00:10:00', '2025-12-10 00:30:10', NULL, '2025-12-10 00:30:09'),
(8, 8, 'G003', 'Gigi', '2025-12-10', 'menunggu', '00:20:00', NULL, NULL, '2025-12-10 00:30:09'),
(9, 9, 'G004', 'Gigi', '2025-12-10', 'menunggu', '00:30:00', NULL, NULL, '2025-12-10 00:30:09'),
(10, 10, 'A001', 'Anak', '2025-12-10', 'dipanggil', '00:00:00', '2025-12-10 00:30:10', NULL, '2025-12-10 00:30:09'),
(11, 11, 'A002', 'Anak', '2025-12-10', 'menunggu', '00:10:00', NULL, NULL, '2025-12-10 00:30:09'),
(12, 12, 'A003', 'Anak', '2025-12-10', 'menunggu', '00:20:00', NULL, NULL, '2025-12-10 00:30:09'),
(13, 13, 'M001', 'Mata', '2025-12-10', 'dipanggil', '00:00:00', '2025-12-10 00:30:10', NULL, '2025-12-10 00:30:09'),
(14, 14, 'M002', 'Mata', '2025-12-10', 'menunggu', '00:10:00', NULL, NULL, '2025-12-10 00:30:09'),
(15, 15, 'T001', 'THT', '2025-12-10', 'dipanggil', '00:00:00', '2025-12-10 03:28:12', NULL, '2025-12-10 00:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

DROP TABLE IF EXISTS `petugas`;
CREATE TABLE IF NOT EXISTS `petugas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `poli` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id`, `username`, `password`, `nama`, `poli`) VALUES
(1, 'petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Ahmad Fauzi', 'Umum'),
(2, 'petugas2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Siti Nurhaliza', 'Gigi'),
(3, 'petugas3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Budi Santoso', 'Anak'),
(4, 'petugas4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Rina Wijaya', 'Mata'),
(5, 'petugas5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Hendra Gunawan', 'THT');

COMMIT;