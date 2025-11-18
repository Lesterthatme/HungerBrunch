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
-- Table structure for table `summaryofsales`
--

CREATE TABLE `summaryofsales` (
  `productName` varchar(100) NOT NULL,
  `quantityProduct` int(11) NOT NULL,
  `pRice` int(11) NOT NULL,
  `sUm` bigint(20) NOT NULL,
  `dAte` date NOT NULL,
  `groupID` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `summaryofsales`
--

INSERT INTO `summaryofsales` (`productName`, `quantityProduct`, `pRice`, `sUm`, `dAte`, `groupID`) VALUES
('Italian Pizza', 6, 390, 2340, '2024-05-04', 1),
('Italian Pizza', 4, 390, 1560, '2024-05-04', 2),
('Mediterranean Delight Pizza', 5, 360, 1800, '2024-05-04', 3),
('Mushroom Pizza', 4, 340, 1360, '2024-05-04', 4),
('Mushroom Pizza', 4, 340, 1360, '2024-05-04', 5),
('Mushroom Pizza', 4, 340, 1360, '2024-05-04', 6),
('Mushroom Pizza', 4, 340, 1360, '2024-05-04', 7),
('Coke', 3, 30, 90, '2024-05-04', 8),
('Italian Pizza', 3, 390, 1170, '2024-05-04', 9),
('Italian Pizza', 4, 390, 1560, '2024-05-04', 10),
('Italian Spaghetti', 5, 100, 500, '2024-05-04', 11),
('French Fries', 4, 60, 240, '2024-05-04', 12),
('Caesar Salad', 1, 150, 150, '2024-05-04', 13),
('French Fries', 4, 60, 240, '2024-05-04', 13),
('Chessy hot Corn', 2, 125, 250, '2024-05-04', 13),
('Ice Tea', 1, 30, 30, '2024-05-04', 13),
('Original Flavor Fries', 1, 50, 50, '2024-05-04', 13),
('Italian Pizza', 4, 390, 1560, '2024-05-04', 14),
('Italian Pizza', 4, 390, 1560, '2024-05-04', 15),
('Italian Pizza', 7, 390, 2730, '2024-05-04', 16),
('Fresh Garden Medley Pizza', 4, 310, 1240, '2024-05-04', 17),
('Coke Float', 3, 50, 150, '2024-05-05', 17),
('Fresh Garden Medley Pizza', 4, 310, 1240, '2024-05-04', 18),
('Coke Float', 3, 50, 150, '2024-05-05', 18),
('Caesar Salad', 7, 150, 1050, '2024-05-05', 19),
('Ice Tea', 4, 30, 120, '2024-05-05', 19),
('Caesar Salad', 7, 150, 1050, '2024-05-05', 20),
('Ice Tea', 4, 30, 120, '2024-05-05', 20),
('Fresh Garden Medley Pizza', 5, 310, 1550, '2024-05-05', 21),
('Fresh Garden Medley Pizza', 10, 310, 3100, '2024-05-05', 22),
('Fresh Garden Medley Pizza', 5, 310, 1550, '2024-05-05', 23),
('Fresh Garden Medley Pizza', 5, 310, 1550, '2024-05-05', 24),
('Fresh Garden Medley Pizza', 5, 310, 1550, '2024-05-05', 25),
('Chessy hot Corn', 2, 125, 250, '2024-05-05', 26),
('Sausage Sensation Pizza', 1, 290, 290, '2024-05-05', 26),
('Italian Pizza', 17, 390, 6630, '2024-05-05', 27),
('Carbonara', 1, 120, 120, '2024-05-05', 28),
('Cold Coffee', 7, 80, 560, '2024-05-05', 29),
('Coke', 10, 30, 300, '2024-05-05', 30),
('Crispy Fried Chicken', 1, 120, 120, '2024-05-05', 31),
('Original Flavor Fries', 5, 50, 250, '2024-05-05', 32),
('French Fries', 5, 60, 300, '2024-05-05', 33),
('Plain Rice', 13, 30, 390, '2024-05-05', 34),
('Italian Pizza', 1, 390, 390, '2024-05-05', 35),
('Italian Pizza', 1, 390, 390, '2024-05-05', 36),
('Carbonara', 5, 120, 600, '2024-05-06', 37),
('French Fries', 3, 60, 180, '2024-05-06', 37),
('Fresh Garden Medley Pizza', 5, 310, 1550, '2024-05-06', 37),
('Chessy hot Corn', 5, 125, 625, '2024-05-06', 37),
('Cold Coffee', 1, 80, 80, '2024-05-06', 37),
('Italian Pizza', 1, 390, 390, '2024-05-06', 37),
('Orange Juice', 9, 40, 360, '2024-05-06', 38),
('Mushroom Pizza', 4, 340, 1360, '2024-05-06', 38),
('Italian Pizza', 11, 390, 4290, '2024-05-06', 38),
('Chicken Nuggets', 4, 100, 400, '2024-05-06', 38),
('Italian Pizza', 1, 390, 390, '2024-05-06', 39),
('Mushroom Pizza', 7, 340, 2380, '2024-05-06', 40),
('Italian Pizza', 6, 390, 2340, '2024-05-06', 41),
('Crispy Fried Chicken', 5, 120, 600, '2024-05-06', 41),
('Italian Pizza', 4, 390, 1560, '2024-05-06', 42),
('Mushroom Pizza', 4, 340, 1360, '2024-05-06', 43),
('Italian Pizza', 3, 390, 1170, '2024-05-06', 43),
('Original Flavor Fries', 1, 50, 50, '2024-05-06', 43),
('Italian Pizza', 3, 390, 1170, '2024-05-06', 44),
('Bacon-Wrapped Dates', 3, 100, 300, '2024-05-06', 44),
('Ice Tea', 4, 30, 120, '2024-05-06', 44),
('Italian Pizza', 5, 390, 1950, '2024-05-06', 45),
('Italian Pizza', 5, 390, 1950, '2024-05-06', 46),
('Fresh Garden Medley Pizza', 5, 310, 1550, '2024-05-06', 47),
('Italian Pizza', 3, 390, 1170, '2024-05-06', 48),
('Italian Pizza', 4, 390, 1560, '2024-05-06', 49),
('Italian Pizza', 4, 390, 1560, '2024-05-06', 50),
('Italian Pizza', 3, 390, 1170, '2024-05-06', 51),
('Sausage Sensation Pizza', 1, 290, 290, '2024-05-06', 52),
('Coke Float', 4, 50, 200, '2024-05-06', 53),
('Italian Pizza', 3, 390, 1170, '2024-05-06', 54),
('Mushroom Pizza', 4, 340, 1360, '2024-05-06', 55),
('Crispy Fried Chicken', 4, 120, 480, '2024-05-06', 56),
('Italian Pizza', 2, 390, 780, '2024-05-06', 57),
('Italian Pizza', 4, 390, 1560, '2024-05-06', 58),
('Carbonara', 4, 120, 480, '2024-05-06', 59),
('Cold Coffee', 13, 80, 1040, '2024-05-06', 60),
('Mushroom Soup', 8, 80, 640, '2024-05-07', 61),
('Coke', 3, 30, 90, '2024-05-07', 61),
('Bacon-Wrapped Dates', 4, 100, 400, '2024-05-07', 61),
('Orange Juice', 4, 40, 160, '2024-05-07', 62),
('Italian Pizza', 5, 390, 1950, '2024-05-07', 63),
('Mushroom Pizza', 5, 340, 1700, '2024-05-07', 64);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
