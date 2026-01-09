-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 08, 2026 at 12:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rs_mata`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `dokter_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `nomor_antrian` int(11) DEFAULT NULL,
  `sumber` enum('online','onsite','petugas') DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `estimasi_waktu` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `dokter_id`, `tanggal`, `nomor_antrian`, `sumber`, `admin_id`, `created_at`, `estimasi_waktu`) VALUES
(1, 2, '2026-01-05', 1, 'online', NULL, '2026-01-04 00:54:28', '2026-01-04 08:30:00'),
(2, 2, '2026-01-09', 1, 'onsite', NULL, '2026-01-04 00:54:52', '2026-01-04 13:30:00'),
(3, 1, '2026-01-05', 1, 'online', NULL, '2026-01-04 00:55:07', '2026-01-04 08:30:00'),
(4, 1, '2026-01-05', 2, 'online', NULL, '2026-01-04 00:55:26', '2026-01-04 08:36:00'),
(5, 1, '2026-01-05', 3, 'online', NULL, '2026-01-04 00:56:31', '2026-01-04 08:42:00'),
(6, 1, '2026-01-05', 4, 'online', NULL, '2026-01-04 01:17:34', '2026-01-04 08:48:00'),
(35, 2, '2026-01-07', 1, 'onsite', NULL, '2026-01-07 15:35:15', '2026-01-07 13:30:00'),
(36, 1, '2026-01-08', 1, 'onsite', NULL, '2026-01-07 15:43:18', '2026-01-07 08:30:00'),
(37, 1, '2026-01-08', 2, 'onsite', NULL, '2026-01-07 15:44:23', '2026-01-07 08:36:00'),
(38, 1, '2026-01-08', 3, 'onsite', NULL, '2026-01-07 15:46:45', '2026-01-07 08:42:00'),
(39, 1, '2026-01-08', 4, 'onsite', NULL, '2026-01-07 15:50:48', '2026-01-07 08:48:00'),
(40, 2, '2026-01-09', 2, 'petugas', NULL, '2026-01-07 15:52:43', '2026-01-07 13:36:00'),
(41, 2, '2026-01-09', 3, 'petugas', NULL, '2026-01-07 15:52:54', '2026-01-07 13:42:00'),
(42, 2, '2026-01-09', 4, 'petugas', NULL, '2026-01-07 15:54:38', '2026-01-07 13:48:00'),
(43, 2, '2026-01-09', 5, 'petugas', NULL, '2026-01-07 15:54:45', '2026-01-07 13:54:00'),
(44, 2, '2026-01-09', 6, 'petugas', NULL, '2026-01-07 15:55:22', '2026-01-07 14:00:00'),
(45, 2, '2026-01-09', 7, 'petugas', NULL, '2026-01-07 15:57:11', '2026-01-07 14:06:00'),
(46, 1, '2026-01-06', 1, 'onsite', NULL, '2026-01-07 16:10:52', '2026-01-07 08:30:00'),
(47, 1, '2026-01-06', 2, 'onsite', NULL, '2026-01-07 16:13:15', '2026-01-07 08:36:00'),
(48, 1, '2026-01-06', 3, 'onsite', NULL, '2026-01-07 16:17:17', '2026-01-07 08:42:00'),
(49, 1, '2026-01-06', 4, 'onsite', NULL, '2026-01-07 16:21:06', '2026-01-07 08:48:00'),
(50, 1, '2026-01-07', 1, 'online', NULL, '2026-01-07 16:24:57', '2026-01-07 08:30:00'),
(51, 1, '2026-01-07', 2, 'online', NULL, '2026-01-07 16:25:51', '2026-01-07 08:36:00'),
(52, 1, '2026-01-07', 3, 'online', NULL, '2026-01-07 16:27:48', '2026-01-07 08:42:00'),
(53, 1, '2026-01-07', 4, 'online', 0, '2026-01-07 16:47:19', '2026-01-07 08:48:00'),
(54, 1, '2026-01-07', 5, 'online', 0, '2026-01-07 16:48:25', '2026-01-07 08:54:00'),
(55, 1, '2026-01-07', 6, 'online', 0, '2026-01-07 16:56:19', '2026-01-07 09:00:00'),
(56, 2, '2026-01-08', 1, 'onsite', 0, '2026-01-08 06:53:59', '2026-01-08 13:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `poli` varchar(50) DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id`, `nama`, `poli`, `jam_mulai`, `jam_selesai`) VALUES
(1, 'dr. Ade Irawan, Sp.M', 'Mata', '08:00:00', '12:00:00'),
(2, 'dr. Budi Prakoso, Sp.M', 'Mata', '13:00:00', '16:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokter_id` (`dokter_id`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
