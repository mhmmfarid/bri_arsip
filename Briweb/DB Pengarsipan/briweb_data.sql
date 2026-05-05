-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2024 at 11:47 PM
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
-- Database: `briweb_data`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_akun`
--

CREATE TABLE `tb_akun` (
  `pn` varchar(8) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `password` varchar(16) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_akun`
--

INSERT INTO `tb_akun` (`pn`, `nama`, `password`) VALUES
('00112233', 'Raihan Raja', '12345'),
('00328525', 'Muhammad Rizki Beurata', 'Acehmedan*457');

-- --------------------------------------------------------

--
-- Table structure for table `tb_berkas_keluar`
--

CREATE TABLE `tb_berkas_keluar` (
  `cif` varchar(7) NOT NULL,
  `nama_nasabah` varchar(50) NOT NULL,
  `no_rekening` varchar(16) NOT NULL,
  `jenis_pinjaman` enum('KUR MIKRO','KUPEDES RAKYAT','KUPEDES KOMERSIAL','BRIGUNA') NOT NULL,
  `tob` varchar(40) NOT NULL,
  `tanggal_keluar` datetime NOT NULL,
  `petugas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_berkas_keluar`
--

INSERT INTO `tb_berkas_keluar` (`cif`, `nama_nasabah`, `no_rekening`, `jenis_pinjaman`, `tob`, `tanggal_keluar`, `petugas`) VALUES
('HJU9990', 'Rafa', '0993010345567109', 'BRIGUNA', 'Unit Karadenan', '2024-11-25 21:53:00', 'Rizki'),
('RTY4573', 'Budi', '0993010277456107', 'KUR MIKRO', 'Unit Karadenan', '2024-11-25 00:00:00', 'Hanif'),
('RTYE566', 'Zainuddin', '0993010357786109', 'BRIGUNA', 'Unit Jati Jajar', '2024-11-25 00:00:00', 'Hanif');

-- --------------------------------------------------------

--
-- Table structure for table `tb_berkas_masuk`
--

CREATE TABLE `tb_berkas_masuk` (
  `cif` varchar(7) NOT NULL,
  `nama_nasabah` varchar(50) NOT NULL,
  `no_rekening` varchar(16) NOT NULL,
  `jenis_pinjaman` enum('KUR MIKRO','KUPEDES RAKYAT','KUPEDES KOMERSIAL','BRIGUNA') NOT NULL,
  `tob` varchar(40) NOT NULL,
  `tanggal_masuk` datetime NOT NULL,
  `alamat_lemari` varchar(15) NOT NULL,
  `petugas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_berkas_masuk`
--

INSERT INTO `tb_berkas_masuk` (`cif`, `nama_nasabah`, `no_rekening`, `jenis_pinjaman`, `tob`, `tanggal_masuk`, `alamat_lemari`, `petugas`) VALUES
('HJU8667', 'Rifai', '7200089901881109', 'KUPEDES KOMERSIAL', 'Unit Cikaret', '2024-11-25 21:55:00', 'I.A.3.45', 'RIZKI'),
('HYGH788', 'Ayub', '7109788922899108', 'KUR MIKRO', 'Unit Cilodong', '2024-11-27 15:52:00', 'III.A.2.56', 'HANIF'),
('WERT677', 'Reja', '8109345678891107', 'BRIGUNA', 'Cabang Pasar Minggu', '2024-11-27 18:30:00', 'II.E.4.45', 'RIZKI');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_akun`
--
ALTER TABLE `tb_akun`
  ADD PRIMARY KEY (`pn`);

--
-- Indexes for table `tb_berkas_keluar`
--
ALTER TABLE `tb_berkas_keluar`
  ADD PRIMARY KEY (`cif`);

--
-- Indexes for table `tb_berkas_masuk`
--
ALTER TABLE `tb_berkas_masuk`
  ADD PRIMARY KEY (`cif`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
