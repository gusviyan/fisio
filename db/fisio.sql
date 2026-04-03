-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 03, 2026 at 03:36 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fisio`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bpjs`
--

CREATE TABLE `tbl_bpjs` (
  `id` int NOT NULL,
  `keterangan` varchar(20) NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  `panggil` int NOT NULL DEFAULT '0',
  `loket` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bpjs_rajal`
--

CREATE TABLE `tbl_bpjs_rajal` (
  `id` int NOT NULL,
  `poli` varchar(25) NOT NULL,
  `id_poli` int NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  `panggil` int NOT NULL DEFAULT '0',
  `loket` int NOT NULL DEFAULT '0',
  `dokter` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cs`
--

CREATE TABLE `tbl_cs` (
  `id` int NOT NULL,
  `keterangan` varchar(20) NOT NULL,
  `status` int NOT NULL,
  `panggil` int NOT NULL,
  `loket` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fisio`
--

CREATE TABLE `tbl_fisio` (
  `id` int NOT NULL,
  `prefix` varchar(5) DEFAULT NULL,
  `no_antrian` int DEFAULT NULL,
  `status` int DEFAULT '0',
  `panggil` int DEFAULT '0',
  `loket` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_fisio`
--

INSERT INTO `tbl_fisio` (`id`, `prefix`, `no_antrian`, `status`, `panggil`, `loket`, `created_at`) VALUES
(18, 'FA', 1, 1, 0, '0', '2026-04-02 09:45:38'),
(19, 'FB', 1, 1, 0, '0', '2026-04-02 09:45:50'),
(20, 'FC', 1, 1, 1, '0', '2026-04-02 09:46:01'),
(21, 'FB', 2, 0, 0, '0', '2026-04-02 09:46:13'),
(22, 'FB', 3, 1, 0, '0', '2026-04-02 09:46:20'),
(23, 'FD', 1, 1, 1, '0', '2026-04-02 09:46:32'),
(24, 'FA', 2, 0, 0, '0', '2026-04-02 09:58:41'),
(25, 'FA', 3, 0, 0, '0', '2026-04-02 10:29:01'),
(26, 'FA', 4, 0, 0, '0', '2026-04-02 10:51:33'),
(27, 'FA', 5, 0, 0, '0', '2026-04-02 10:53:48'),
(28, 'FB', 4, 0, 1, '0', '2026-04-02 10:54:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_umum`
--

CREATE TABLE `tbl_umum` (
  `id` int NOT NULL,
  `keterangan` varchar(20) NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  `panggil` int NOT NULL DEFAULT '0',
  `loket` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_bpjs`
--
ALTER TABLE `tbl_bpjs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_bpjs_rajal`
--
ALTER TABLE `tbl_bpjs_rajal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cs`
--
ALTER TABLE `tbl_cs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_fisio`
--
ALTER TABLE `tbl_fisio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_umum`
--
ALTER TABLE `tbl_umum`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_fisio`
--
ALTER TABLE `tbl_fisio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `e-daily4` ON SCHEDULE EVERY 1 DAY STARTS '2025-03-01 00:00:00' ON COMPLETION NOT PRESERVE ENABLE COMMENT 'clear tbl_cs' DO DELETE from tbl_cs$$

CREATE DEFINER=`root`@`localhost` EVENT `e_daily` ON SCHEDULE EVERY 1 DAY STARTS '2018-05-14 00:00:01' ON COMPLETION NOT PRESERVE ENABLE COMMENT 'Clears tbl_umum' DO Delete from tbl_umum$$

CREATE DEFINER=`root`@`localhost` EVENT `e_daily2` ON SCHEDULE EVERY 1 DAY STARTS '2018-02-11 00:00:01' ON COMPLETION NOT PRESERVE ENABLE COMMENT 'Clear tbl_bpjs_rajal' DO delete from tbl_bpjs_rajal$$

CREATE DEFINER=`root`@`localhost` EVENT `e_daily3` ON SCHEDULE EVERY 1 DAY STARTS '2018-05-14 00:00:01' ON COMPLETION NOT PRESERVE ENABLE COMMENT 'clear tbl_bpjs_rajal' DO DELETE from tbl_bpjs$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
