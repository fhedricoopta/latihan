-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 21, 2025 at 03:48 AM
-- Server version: 10.11.13-MariaDB-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user20236018`
--

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) NOT NULL,
  `pesan` text NOT NULL,
  `jenis_layanan` enum('kost','elektronik','manufaktur','cctv') NOT NULL,
  `tanggal_kirim` datetime DEFAULT current_timestamp(),
  `status` enum('terkirim','dibalas') DEFAULT 'terkirim'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `email`, `telepon`, `pesan`, `jenis_layanan`, `tanggal_kirim`, `status`) VALUES
(21, 'FHEDRICO', 'fhedricoopta1@gmail.com', '08986384248', 'AKU AREP NGGAWE PAGER TAK NGGO MAGERI BEN RA KESURUPAN', 'manufaktur', '2025-10-21 08:14:04', 'terkirim'),
(22, 'Budi Santoso', 'budi@email.com', '081234567890', 'Ingin menyewa kamar kost', 'kost', '2024-01-15 00:00:00', 'terkirim'),
(23, 'Siti Rahayu', 'siti@email.com', '081234567891', 'Servis TV rusak', 'elektronik', '2024-01-20 00:00:00', 'terkirim'),
(24, 'Ahmad Wijaya', 'ahmad@email.com', '081234567892', 'Konsultasi pembuatan produk', 'manufaktur', '2024-02-05 00:00:00', 'terkirim'),
(25, 'Maria Ulfa', 'maria@email.com', '081234567893', 'Pasang CCTV untuk rumah', 'cctv', '2024-02-10 00:00:00', 'terkirim'),
(26, 'Rizki Pratama', 'rizki@email.com', '081234567894', 'Tanya kamar kosong', 'kost', '2024-02-15 00:00:00', 'terkirim'),
(27, 'Dewi Anggraini', 'dewi@email.com', '081234567895', 'Perbaikan kulkas', 'elektronik', '2024-03-01 00:00:00', 'terkirim'),
(28, 'Fajar Nugroho', 'fajar@email.com', '081234567896', 'Pesan produk custom', 'manufaktur', '2024-03-05 00:00:00', 'terkirim'),
(29, 'Lina Marlina', 'lina@email.com', '081234567897', 'Instalasi CCTV toko', 'cctv', '2024-03-10 00:00:00', 'terkirim'),
(30, 'Hendra Setiawan', 'hendra@email.com', '081234567898', 'Info fasilitas kost', 'kost', '2024-03-15 00:00:00', 'terkirim'),
(31, 'Rina Permata', 'rina@email.com', '081234567899', 'Servis AC tidak dingin', 'elektronik', '2024-03-20 00:00:00', 'terkirim'),
(32, 'Joko Susilo', 'joko@email.com', '081234567800', 'Desain rak custom', 'manufaktur', '2024-04-01 00:00:00', 'terkirim'),
(33, 'Sari Indah', 'sari@email.com', '081234567801', 'Upgrade sistem keamanan', 'cctv', '2024-04-05 00:00:00', 'terkirim'),
(34, 'Dimas Pratama', 'dimas@email.com', '081234567802', 'Booking kamar kost', 'kost', '2024-04-10 00:00:00', 'terkirim'),
(35, 'Anita Wulandari', 'anita@email.com', '081234567803', 'Perbaikan mesin cuci', 'elektronik', '2024-04-15 00:00:00', 'terkirim'),
(36, 'Rudi Hartono', 'rudi@email.com', '081234567804', 'Pembuatan meja kerja', 'manufaktur', '2024-04-20 00:00:00', 'terkirim'),
(37, 'Budi Santoso', 'budi@email.com', '081234567890', 'Ingin menyewa kamar kost', 'kost', '2022-01-15 10:00:00', 'terkirim'),
(38, 'Siti Rahayu', 'siti@email.com', '081234567891', 'Servis TV rusak', 'elektronik', '2022-03-20 14:30:00', 'terkirim'),
(39, 'Ahmad Wijaya', 'ahmad@email.com', '081234567892', 'Konsultasi pembuatan produk', 'manufaktur', '2022-06-05 09:15:00', 'terkirim'),
(40, 'Maria Ulfa', 'maria@email.com', '081234567893', 'Pasang CCTV untuk rumah', 'cctv', '2022-08-10 16:45:00', 'terkirim'),
(41, 'Rizki Pratama', 'rizki@email.com', '081234567894', 'Tanya kamar kosong', 'kost', '2022-11-15 11:20:00', 'terkirim'),
(42, 'Dewi Anggraini', 'dewi@email.com', '081234567895', 'Perbaikan kulkas', 'elektronik', '2023-01-10 13:10:00', 'terkirim'),
(43, 'Fajar Nugroho', 'fajar@email.com', '081234567896', 'Pesan produk custom', 'manufaktur', '2023-02-05 08:30:00', 'terkirim'),
(44, 'Lina Marlina', 'lina@email.com', '081234567897', 'Instalasi CCTV toko', 'cctv', '2023-04-10 15:25:00', 'terkirim'),
(45, 'Hendra Setiawan', 'hendra@email.com', '081234567898', 'Info fasilitas kost', 'kost', '2023-06-15 10:50:00', 'terkirim'),
(46, 'Rina Permata', 'rina@email.com', '081234567899', 'Servis AC tidak dingin', 'elektronik', '2023-08-20 14:15:00', 'terkirim'),
(47, 'Joko Susilo', 'joko@email.com', '081234567800', 'Desain rak custom', 'manufaktur', '2023-10-01 09:40:00', 'terkirim'),
(48, 'Sari Indah', 'sari@email.com', '081234567801', 'Upgrade sistem keamanan', 'cctv', '2023-12-05 16:00:00', 'terkirim'),
(49, 'Dimas Pratama', 'dimas@email.com', '081234567802', 'Booking kamar kost', 'kost', '2024-01-10 12:30:00', 'terkirim'),
(50, 'Anita Wulandari', 'anita@email.com', '081234567803', 'Perbaikan mesin cuci', 'elektronik', '2024-02-15 13:45:00', 'terkirim'),
(51, 'Rudi Hartono', 'rudi@email.com', '081234567804', 'Pembuatan meja kerja', 'manufaktur', '2024-03-20 11:10:00', 'terkirim'),
(52, 'Sari Dewi', 'sari.dewi@email.com', '081234567805', 'Pasang CCTV rumah baru', 'cctv', '2024-04-25 14:20:00', 'terkirim'),
(53, 'Bambang Sulistyo', 'bambang@email.com', '081234567806', 'Tanya harga kamar', 'kost', '2024-05-30 09:35:00', 'terkirim'),
(54, 'yoppy', 'christopherny88@gmail.com', '1232412424', 'kipas rusak', 'elektronik', '2025-10-21 10:39:34', 'terkirim'),
(55, 'Listyoo', 'adfsdf@gmail.com', 'Ning hp ne Yus', 'Cok tulungi sempakku dicolong', 'kost', '2025-10-21 10:42:10', 'terkirim');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
