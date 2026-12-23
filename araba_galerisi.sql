-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 21, 2026 at 08:47 AM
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
-- Database: `araba_galerisi`
--

-- --------------------------------------------------------

--
-- Table structure for table `arabalar`
--

CREATE TABLE `arabalar` (
  `id` int(11) NOT NULL,
  `marka` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `yil` int(11) NOT NULL,
  `fiyat` decimal(12,2) NOT NULL,
  `resim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_turkish_ci;

--
-- Dumping data for table `arabalar`
--

INSERT INTO `arabalar` (`id`, `marka`, `model`, `yil`, `fiyat`, `resim`) VALUES
(1, 'BMW', '320i', 2022, 1850000.00, NULL),
(2, 'Mercedes', 'C200', 2023, 2400000.00, NULL),
(3, 'Renault', 'Clio', 2021, 850000.00, NULL),
(4, 'Toyota', 'Corolla', 2022, 950000.00, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arabalar`
--
ALTER TABLE `arabalar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `arabalar`
--
ALTER TABLE `arabalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
