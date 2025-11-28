-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 04:51 PM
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
-- Database: `approval`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`username`, `password`, `nama`, `status`) VALUES
('admin', '456', 'sinta', 'admin'),
('general manager', '789', 'pahmi', 'general'),
('procurement manager', '111', 'irman', 'procurement'),
('superior', '222', 'najwa', 'superior'),
('user', '123', 'Budi', 'user'),
('warehouse supervisor', '333', 'zahra', 'warehouse');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int(11) NOT NULL,
  `no_pengajuan` varchar(50) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `qty` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `tanggal_diperlukan` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `id_user` int(11) NOT NULL,
  `status_superior` enum('pending','disetujui','ditolak') DEFAULT 'pending',
  `tgl_superior` datetime DEFAULT NULL,
  `status_warehouse` enum('pending','tersedia','tidak_tersedia') DEFAULT NULL,
  `tgl_warehouse` datetime DEFAULT NULL,
  `status_procurement` enum('pending','disetujui','ditolak') DEFAULT NULL,
  `tgl_procurement` datetime DEFAULT NULL,
  `status_gm` enum('pending','disetujui','ditolak') DEFAULT NULL,
  `tgl_gm` datetime DEFAULT NULL,
  `status_akhir` enum('diproses','ditolak','selesai') DEFAULT 'diproses',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id_pengajuan`, `no_pengajuan`, `kode_barang`, `nama_barang`, `qty`, `satuan`, `tanggal_diperlukan`, `keterangan`, `id_user`, `status_superior`, `tgl_superior`, `status_warehouse`, `tgl_warehouse`, `status_procurement`, `tgl_procurement`, `status_gm`, `tgl_gm`, `status_akhir`, `created_at`) VALUES
(1, '1', '123', 'syaza najwa', 1, '2', '2025-04-10', 's', 1, 'disetujui', '2025-04-30 13:13:42', NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-04-30 13:04:18'),
(2, '1', '123', 'sda', 1, '3', '2025-04-17', 'ss', 1, 'ditolak', '2025-04-30 13:15:06', NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-04-30 13:14:58'),
(3, '1', '123', '123', 123, '123', '2025-04-17', '123', 1, 'disetujui', '2025-05-03 22:18:00', NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-04-30 13:27:23'),
(4, '2', '123', '123', 123, '123', '2025-04-17', 'qwe', 1, 'ditolak', '2025-05-05 07:55:05', NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-04-30 13:30:27'),
(5, '3', '123', '123', 123, '123', '2025-04-17', '123', 1, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-04-30 13:31:56'),
(6, '1', '123', '123', 6, '6', '2025-04-21', '6', 1, 'disetujui', '2025-05-05 07:59:51', NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-04-30 13:32:28'),
(7, '1', '123', 'ban', 1, '2', '2025-05-03', '', 1, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-05-03 20:19:43'),
(8, '1', '123', 'paku', 1, '2', '2025-05-04', '', 1, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'diproses', '2025-05-04 17:15:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id_pengajuan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
