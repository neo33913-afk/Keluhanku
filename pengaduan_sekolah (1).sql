-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 05:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id_category` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id_category`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Sarana dan Prasarana', 'Kerusakan bangunan, meja, kursi, papan tulis, dan perlengkapan kelas'),
(2, 'Kebersihan', 'Toilet, kantin, halaman, dan kebersihan lingkungan sekolah'),
(3, 'Fasilitas Pembelajaran', 'Laboratorium, perpustakaan, proyektor, dan jaringan internet'),
(4, 'Pelayanan Sekolah', 'Pelayanan administrasi dan layanan dari guru atau staf'),
(5, 'Keamanan dan Ketertiban', 'Keamanan area sekolah, parkir, dan ketertiban siswa'),
(6, 'Lainnya', 'Permasalahan lain yang tidak termasuk kategori di atas');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id_complaint` int(11) NOT NULL,
  `nomor_pengaduan` varchar(20) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_category` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `bukti_foto` varchar(100) DEFAULT NULL,
  `status` enum('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  `tanggapan` text DEFAULT NULL,
  `tanggal_pengaduan` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id_complaint`, `nomor_pengaduan`, `id_user`, `id_category`, `judul`, `deskripsi`, `bukti_foto`, `status`, `tanggapan`, `tanggal_pengaduan`, `updated_at`) VALUES
(1, 'KLH-20261201-0001', 3, 1, 'Kursi kelas XI RPL 1 rusak', 'Ada lima kursi yang kakinya patah dan berbahaya jika diduduki.', NULL, 'Selesai', 'Kursi sudah diganti dengan yang baru.', '2026-12-01 01:15:00', '2026-12-08 01:55:52'),
(2, 'KLH-20261203-0002', 3, 2, 'Toilet lantai 2 bau dan kotor', 'Toilet di dekat lab komputer berbau dan tidak ada air bersih.', NULL, 'Selesai', 'Sedang dikoordinasikan dengan petugas kebersihan.', '2026-12-03 03:30:00', '2026-12-08 02:14:43'),
(3, 'KLH-20261205-0003', 4, 3, 'Proyektor lab komputer tidak menyala', 'Proyektor di Lab 1 tidak menyala sejak awal minggu.', NULL, 'Diproses', 'oke maseeee', '2026-12-05 02:00:00', '2026-12-08 03:32:15'),
(4, 'KLH-20261207-0004', 4, 4, 'Antrean administrasi terlalu lama', 'Pengurusan surat keterangan siswa memakan waktu lebih dari satu minggu.', NULL, 'Baru', NULL, '2026-12-07 06:20:00', '2026-12-08 01:55:52'),
(5, 'KLH-20261208-0005', 4, 6, 'Belajar HTML dan CSS', 'Saya Sudah Muak ERROR mulu', NULL, 'Selesai', 'oke baik', '2026-12-08 02:09:31', '2026-12-08 02:15:28'),
(6, 'KLH-20261208-0006', 4, 5, 'HAMA MAIN ROLE BAWAH', 'Role bawah tidur besok ngehamuy lagi', 'e7dd9251dc207a8bf938cf7a32714681.jpg', 'Baru', NULL, '2026-12-08 02:10:29', '2026-12-08 02:10:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','pelapor') NOT NULL DEFAULT 'pelapor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Administrator Sekolah', 'admin', '$2y$10$fMX90.GEptwo5K3cPZM/r.XJJCdz7tgkVmBTQUnithDlwGfzLHV36', 'admin', '2026-12-08 01:55:52'),
(2, 'Petugas Sarpras', 'petugas', '$2y$10$s3xZa1fvNLMS4gPgerEvNeZY4BY5o0fV2pzR2krqSadtqVcIaDwCO', 'petugas', '2026-12-08 01:55:52'),
(3, 'Budi Santoso', 'budi', '$2y$10$Elw5984dyNCM0oR.oy2Mg.qasQ9/ND14UhvVTZHm4Akkl9fq7i2Ny', 'pelapor', '2026-12-08 01:55:52'),
(4, 'Siti Aminah', 'siti', '$2y$10$Elw5984dyNCM0oR.oy2Mg.qasQ9/ND14UhvVTZHm4Akkl9fq7i2Ny', 'pelapor', '2026-12-08 01:55:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_category`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id_complaint`),
  ADD UNIQUE KEY `nomor_pengaduan` (`nomor_pengaduan`),
  ADD KEY `fk_complaints_user` (`id_user`),
  ADD KEY `fk_complaints_category` (`id_category`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id_category` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id_complaint` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_complaints_category` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
