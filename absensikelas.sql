-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2025 at 08:14 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absensikelas`
--

-- --------------------------------------------------------

--
-- Table structure for table `datasiswa`
--

CREATE TABLE `datasiswa` (
  `idsiswa` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(12) NOT NULL,
  `alamat` text NOT NULL,
  `Nik` varchar(17) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `datasiswa`
--

INSERT INTO `datasiswa` (`idsiswa`, `nama`, `kelas`, `alamat`, `Nik`) VALUES
(9, 'sunan lutfi albukhory', 'XII RPL 3', 'kp.cimapag', '12324334334'),
(10, 'muhamad latip saprilah', 'XII RPL 3', 'kp.bunijaya', '3434144154544'),
(11, 'Rifki hardiansyah', 'XII RPL 3', 'kp.pasir malang', '1341413431434'),
(12, 'Mufly saputra', 'XII RPL 3', 'kp.bunijaya', '34314141141334'),
(13, 'zahwan faturahman', 'XII RPL 3', 'kp.cinengah', '3413414234241'),
(14, 'nik nik', 'XII RPL 3', 'kp.cimenteng', '123232434545'),
(15, 'angelita', 'XII RPL 3', 'kp.pamokolan', '12131234354555'),
(16, 'jesy aprilia', 'XII RPL 3', 'kp.cilangari', '214312413434'),
(17, 'moch irfan', 'XII RPL 3', 'kp.cicariu', '324235526256'),
(18, 'miftahul huda', 'XII RPL 3', 'kp.cilangari', '4566778657889'),
(19, 'fikri amruloh', 'XII RPL 3', 'kp.cisuren', '3443546878789'),
(20, 'indrwan', 'XII RPL 3', 'kp.cihideung', '344235567789');

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran`
--

CREATE TABLE `kehadiran` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kehadiran`
--

INSERT INTO `kehadiran` (`id`, `nama`, `kelas`, `status`, `tanggal`, `waktu`, `keterangan`) VALUES
(53, 'angelita', 'XII RPL 3', 'Alpa', '2025-11-20', '11:53:10', ''),
(54, 'fikri amruloh', 'XII RPL 3', 'Alfa', '2025-11-20', '11:53:10', ''),
(55, 'indrwan', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(56, 'jesy aprilia', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(57, 'miftahul huda', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(58, 'moch irfan', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(59, 'Mufly saputra', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(61, 'nik nik', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(62, 'Rifki hardiansyah', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(63, 'sunan lutfi albukhory', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', ''),
(64, 'zahwan faturahman', 'XII RPL 3', 'Hadir', '2025-11-20', '11:53:10', '');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int NOT NULL,
  `id_kelas` int NOT NULL,
  `nama_kelas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `alamat` varchar(225) DEFAULT NULL,
  `Nik` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(1, 'admin123@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `datasiswa`
--
ALTER TABLE `datasiswa`
  ADD PRIMARY KEY (`idsiswa`);

--
-- Indexes for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `datasiswa`
--
ALTER TABLE `datasiswa`
  MODIFY `idsiswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kehadiran`
--
ALTER TABLE `kehadiran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
