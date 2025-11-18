-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 07, 2024 at 10:15 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `summaryofsalesfullinfo`
--

CREATE TABLE `summaryofsalesfullinfo` (
  `receiptNumber` int(11) NOT NULL,
  `fullDate` datetime DEFAULT NULL,
  `cusName` varchar(100) NOT NULL,
  `cusDiscounted` bigint(20) NOT NULL,
  `cusOrigprice` bigint(20) NOT NULL,
  `groupID` int(11) NOT NULL,
  `cusModepayment` varchar(50) NOT NULL,
  `cusOption` varchar(50) NOT NULL,
  `cusAddress` varchar(100) NOT NULL,
  `cusNumber` bigint(20) NOT NULL,
  `cusLandmark` varchar(100) NOT NULL,
  `deliveryFee` bigint(20) NOT NULL,
  `discountCode` varchar(50) NOT NULL,
  `discountPercent` int(11) NOT NULL,
  `sTatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `summaryofsalesfullinfo`
--

INSERT INTO `summaryofsalesfullinfo` (`receiptNumber`, `fullDate`, `cusName`, `cusDiscounted`, `cusOrigprice`, `groupID`, `cusModepayment`, `cusOption`, `cusAddress`, `cusNumber`, `cusLandmark`, `deliveryFee`, `discountCode`, `discountPercent`, `sTatus`) VALUES
(1, NULL, 'ss', 2340, 2340, 1, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(2, NULL, 'ssssss', 1404, 1560, 2, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'Hungers2k24', 10, 'Completed'),
(3, NULL, 'Gerald Tiongson', 1620, 1800, 3, 'gcash', ' Deliver', 'Bakbakan, Pinaod Bulacan', 123132, 'tapat ng sanjuan elem', 59, 'Hungers2k24', 10, 'Completed'),
(4, NULL, '', 1360, 1360, 7, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(5, NULL, 'lester ', 90, 90, 8, 'cash', ' Deliver', 'San Juan', 1212, 'none', 0, 'none', 0, 'Completed'),
(6, NULL, 'aa', 1170, 1170, 9, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(7, NULL, 'tt', 1560, 1560, 10, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(8, NULL, 'immans', 500, 500, 11, 'gcash', ' Deliver', 'Bakbakan, Pinaod Bulacan', 1213123, 'basuit way', 99, 'none', 0, 'Completed'),
(9, NULL, 'Claridy', 240, 240, 12, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(10, NULL, 'Gerald Tiongson', 720, 720, 13, 'cash', ' Deliver', 'San Juan', 123123123, 'tapat ng sanjuan elem', 34, 'none', 0, 'Completed'),
(11, NULL, 'Althea', 1404, 1560, 14, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(12, NULL, 'geraldine', 1560, 1560, 15, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(13, NULL, 'immans', 2730, 2730, 16, 'cash', ' Deliver', 'Bakbakan, Pinaod Bulacan', 2121, '232', 55, 'none', 0, 'Completed'),
(14, NULL, 'geraldine', 1390, 1390, 18, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(15, NULL, 'Marge', 1170, 1170, 20, 'cash', ' Deliver', 'San Juan', 0, 'none', 0, 'none', 0, 'Completed'),
(16, NULL, 'Althea', 1550, 1550, 21, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(17, NULL, 'aa', 3100, 3100, 22, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(18, NULL, 'immanwheels', 1550, 1550, 23, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(19, NULL, 'immanwheels', 1550, 1550, 24, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(20, NULL, 'Jack', 1550, 1550, 25, 'gcash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(21, NULL, 'hh', 540, 540, 26, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(22, NULL, 'aa', 6630, 6630, 27, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(23, NULL, '', 120, 120, 28, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(24, NULL, '', 560, 560, 29, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(25, NULL, '', 300, 300, 30, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(26, NULL, '', 120, 120, 31, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(27, NULL, '', 250, 250, 32, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(28, NULL, '', 300, 300, 33, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(29, NULL, '', 390, 390, 34, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(30, NULL, '', 390, 390, 36, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(31, NULL, 'Jack Dadivas', 3425, 3425, 37, 'gcash', ' Deliver', 'Buhol na Manga, San Miguel Bulacan', 9553453212, 'sa crossing mismo', 98, 'none', 0, 'Completed'),
(32, NULL, '', 6410, 6410, 38, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(33, NULL, '', 390, 390, 39, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(34, NULL, '', 2380, 2380, 40, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(35, NULL, '', 2940, 2940, 41, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(36, NULL, '', 1560, 1560, 42, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(37, '2024-05-06 10:38:32', '', 2580, 2580, 43, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(38, '2024-05-06 10:41:17', 'geraldine', 1431, 1590, 44, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'Hungers2k24', 10, 'Completed'),
(39, '2024-05-06 13:00:36', '', 1950, 1950, 45, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(40, '2024-05-06 13:05:10', '', 1950, 1950, 46, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(41, '2024-05-06 13:05:24', '', 1550, 1550, 47, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(42, '2024-05-06 13:21:04', '', 1170, 1170, 48, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(43, '2024-05-06 15:17:18', '', 1404, 1560, 49, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'Hungers2k24', 10, 'Completed'),
(44, '2024-05-06 15:23:27', '', 1560, 1560, 50, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(45, '2024-05-06 15:42:33', '', 1170, 1170, 51, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(46, '2024-05-06 16:12:29', '', 290, 290, 52, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(47, '2024-05-06 16:12:55', '', 200, 200, 53, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(48, '2024-05-06 16:13:36', '', 1170, 1170, 54, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(49, '2024-05-06 16:26:46', '', 1360, 1360, 55, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(50, '2024-05-06 16:27:38', 'Althea', 432, 480, 56, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'Hungers2k24', 10, 'Completed'),
(51, '2024-05-06 16:27:48', '', 780, 780, 57, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(52, '2024-05-06 16:34:41', '', 1560, 1560, 58, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(53, '2024-05-06 16:34:55', '', 480, 480, 59, 'cash', ' Deliver', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(54, '2024-05-06 16:37:44', '', 1040, 1040, 60, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(55, '2024-05-07 02:04:49', '', 1130, 1130, 61, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(56, '2024-05-07 03:21:37', '', 160, 160, 62, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed'),
(57, '2024-05-07 09:55:20', 'Joland', 1950, 1950, 63, 'cash', ' Deliver', 'San Juan', 95478412534, 'Sa gawing church', 30, 'none', 0, 'Completed'),
(58, '2024-05-07 10:08:17', '', 1700, 1700, 64, 'cash', ' Walk-in', 'none', 0, 'none', 0, 'none', 0, 'Completed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `summaryofsalesfullinfo`
--
ALTER TABLE `summaryofsalesfullinfo`
  ADD PRIMARY KEY (`receiptNumber`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `summaryofsalesfullinfo`
--
ALTER TABLE `summaryofsalesfullinfo`
  MODIFY `receiptNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
