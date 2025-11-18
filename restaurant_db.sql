-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 17, 2024 at 05:42 PM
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
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_ID` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_ID`, `name`, `email`, `pass`) VALUES
(1, 'Marge Vijandre', 'admin1@gmail.com', '123'),
(5, 'erot', 'lesterarjay@gmail.com', 'lister');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_ID` int(100) NOT NULL,
  `product_ID` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` bigint(20) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL,
  `sum` bigint(20) NOT NULL,
  `date` date NOT NULL,
  `groupID` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `coupID` int(11) NOT NULL,
  `coupCode` varchar(50) NOT NULL,
  `coupPercent` int(11) NOT NULL,
  `coupOrigQuantity` int(11) NOT NULL,
  `coupStartingDate` date NOT NULL,
  `coupExpirationDate` date NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`coupID`, `coupCode`, `coupPercent`, `coupOrigQuantity`, `coupStartingDate`, `coupExpirationDate`, `status`) VALUES
(1, 'Hungers2k24', 10, 100, '2024-05-01', '2024-05-31', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredient_ID` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `expirationDate` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`ingredient_ID`, `name`, `category`, `quantity`, `price`, `expirationDate`, `status`, `image`) VALUES
(7, 'Sugar', '', 15, 530, '2024-05-09', 'expired', '');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` bigint(12) NOT NULL,
  `message` varchar(500) NOT NULL,
  `date` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `number`, `message`, `date`, `status`) VALUES
(1, 'Marge', 'admin1@gmail.com', 90879080, 'Your coffee has so much caffeine!', '2024-05-16 02:37:29', 'Done');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_ID` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `description` varchar(200) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_ID`, `name`, `category`, `price`, `description`, `image`) VALUES
(1, 'Margherita Pizza', 'Pizza', 320, 'Made with fresh harvested tomatoes', 'Pizza1.png'),
(2, 'Mushroom Pizza', 'Pizza', 340, 'Offers a rich umami taste with earthy undertones', 'pizza2.png'),
(3, 'Italian Pizza', 'Pizza', 390, 'A timeless delight that encapsulates the artistry and tradition of Italian cuisine', 'pizza3.png'),
(4, 'Sausage Sensation Pizza', 'Pizza', 290, 'A bold flavor punch with savory sausage', 'pizza4.png'),
(5, 'Mediterranean Delight Pizza', 'Pizza', 360, 'Savor the taste of the Mediterranean with every mouthwatering bite of this delectable creation', 'pizza5.png'),
(6, 'Fresh Garden Medley Pizza', 'Pizza', 310, 'harmonize atop a bed of melted cheese and tangy tomato sauce', 'pizza6.png'),
(7, 'Crispy Fried Chicken', 'Other Dishes', 120, 'Buttermilk-brined, seasoned, and fried to a golden crunch.', 'chickenplain.avif'),
(8, 'Chicken Nuggets', 'Other Dishes', 100, 'Crispy, bite-sized chicken perfect for dipping', 'crispychicken.jpg'),
(9, 'French Fries', 'Other Dishes', 60, 'Golden and crispy, served with your choice of dipping sauce', 'PlainFries.jpg'),
(10, 'Original Flavor Fries', 'Other Dishes', 50, 'Our signature fries', 'Fries2.avif'),
(11, 'Carbonara', 'Other Dishes', 120, 'Classic Italian pasta with a creamy egg and cheese sauce', 'Carbonara.jpg'),
(12, 'Italian Spaghetti', 'Other Dishes', 100, 'Embodies comfort and tradition, delighting palates worldwide with its irresistible taste and timeless appeal', 'Spaghetti.jpg'),
(13, 'Coke', 'Drinks', 30, 'one of the worlds most recognizable carbonated beverages', 'Cokes.png'),
(14, 'Coke Float', 'Drinks', 50, 'Refreshing carbonated drinks with delicious ice cream on top', 'CokeFloat.png'),
(15, 'Orange Juice', 'Drinks', 40, 'Freshly pick from farm to restaurant', 'OrangeJuice.png'),
(16, 'Water', 'Drinks', 0, 'clean mineral water', 'Waters.png'),
(17, 'ice tea', 'Drinks', 30, 'A refreshing blend of brewed tea', 'icetea.png'),
(18, 'Cold Coffee', 'Drinks', 80, 'A smooth and invigorating beverage crafted by chilling freshly brewed coffee', 'coffee.jpg'),
(19, 'Mashed Potato', 'Add-Ons', 60, 'Creamy, buttery, and perfectly seasoned', 'Mashedpotato.jpg'),
(20, 'Mushroom Soup', 'Add-Ons', 80, 'A creamy soup with tender mushrooms and subtle herbs', 'MushroomSoup.jpg'),
(21, 'Caesar Salad', 'Add-Ons', 80, 'Crisp salad with creamy dressing and garlicky croutons', 'Salad.jpg'),
(22, 'Plain Rice', 'Add-Ons', 30, 'A variety of our bestselling flavors', 'Rice.avif'),
(23, 'Bacon-Wrapped Dates', 'Add-Ons', 100, 'A delicious appetizer made by stuffing Medjool dates with creamy cheese', 'bacon.jpg'),
(24, 'Chessy hot Corn', 'Add-Ons', 125, 'A popular party appetizer that combines the flavors of corn, cheese, and various spices', 'corn.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `summaryoforders`
--

CREATE TABLE `summaryoforders` (
  `productName` varchar(100) NOT NULL,
  `quantityProduct` int(11) NOT NULL,
  `pRice` int(11) NOT NULL,
  `sum` bigint(20) NOT NULL,
  `date` date NOT NULL,
  `groupID` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
('Mushroom Pizza', 1, 340, 340, '2024-05-17', 1);

-- --------------------------------------------------------

--
-- Table structure for table `summaryofsalesfullinfo`
--

CREATE TABLE `summaryofsalesfullinfo` (
  `receiptNumber` int(11) NOT NULL,
  `fulldate` datetime DEFAULT NULL,
  `cusName` varchar(100) NOT NULL,
  `cusDiscounted` bigint(20) NOT NULL,
  `cusOrigPrice` bigint(20) NOT NULL,
  `user_ID` int(11) NOT NULL,
  `groupID` int(11) NOT NULL,
  `cusModePayment` varchar(50) NOT NULL,
  `cusOption` varchar(50) NOT NULL,
  `cusAddress` varchar(100) NOT NULL,
  `cusNumber` bigint(20) NOT NULL,
  `cusLandmark` varchar(100) NOT NULL,
  `deliveryFee` bigint(20) NOT NULL,
  `discountCode` varchar(50) NOT NULL,
  `discountPercent` int(11) NOT NULL,
  `sTatus` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `summaryofsalesfullinfo`
--

INSERT INTO `summaryofsalesfullinfo` (`receiptNumber`, `fulldate`, `cusName`, `cusDiscounted`, `cusOrigPrice`, `user_ID`, `groupID`, `cusModePayment`, `cusOption`, `cusAddress`, `cusNumber`, `cusLandmark`, `deliveryFee`, `discountCode`, `discountPercent`, `sTatus`) VALUES
(1, '2024-05-17 17:37:44', 'Jovic Gonzales ', 340, 340, 2, 1, 'Credit Card', 'Online', 'Telaptio, SIB', 987654321, 'Nellie\'s Store', 70, 'none', 0, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `totalofeachproduct`
--

CREATE TABLE `totalofeachproduct` (
  `productID` int(11) NOT NULL,
  `productName` varchar(100) NOT NULL,
  `productSumOrders` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `totalofeachproduct`
--

INSERT INTO `totalofeachproduct` (`productID`, `productName`, `productSumOrders`) VALUES
(1, 'Margherita Pizza', 0),
(2, 'Mushroom Pizza', 0),
(3, 'Italian Pizza', 0),
(4, 'Sausage Sensation Pizza', 0),
(5, 'Mediterranean Delight Pizza', 0),
(6, 'Fresh Garden Medley Pizza', 0),
(7, '', 0),
(8, '', 0),
(9, '', 0),
(10, 'Crispy Fried Chicken', 0),
(11, 'Chicken Nuggets', 0),
(12, '', 0),
(13, '', 0),
(14, '', 0),
(15, '', 0),
(16, 'French Fries', 0),
(17, 'Original Flavor Fries', 0),
(18, '', 0),
(19, '', 0),
(20, '', 0),
(21, '', 0),
(22, 'Carbonara', 0),
(23, 'Italian Spaghetti', 0),
(24, '', 0),
(25, '', 0),
(26, '', 0),
(27, '', 0),
(28, 'Coke', 0),
(29, 'Coke Float', 0),
(30, 'Orange Juice', 0),
(31, 'Water', 0),
(32, 'Ice Tea', 0),
(33, 'Cold Coffee', 0),
(34, 'Mashed Potato', 0),
(35, 'Mushroom Soup', 0),
(36, 'Caesar Salad', 0),
(37, 'Plain Rice', 0),
(38, 'Bacon-wrapped Dates', 0),
(39, 'Chessy hot Corn', 0);

-- --------------------------------------------------------

--
-- Table structure for table `usedcoupon`
--

CREATE TABLE `usedcoupon` (
  `usedcoupID` int(11) NOT NULL,
  `coupUsed` int(11) NOT NULL,
  `coupRemaining` int(11) NOT NULL,
  `coupUsedDate` date NOT NULL,
  `coupDiscounted` int(11) NOT NULL,
  `groupID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_ID` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `landmark` varchar(100) NOT NULL,
  `contact` bigint(20) NOT NULL,
  `pass` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_ID`, `name`, `email`, `address`, `landmark`, `contact`, `pass`) VALUES
(1, 'Alex De Guzman  ', 'alex123@gmail.com', 'Borja, SIB', 'ADG Water Station', 9998738241, 'ALEX'),
(2, 'Jovic Gonzales ', 'jovic@gmail.com', 'Telaptio, SIB', 'Nellie\'s Store', 987654321, 'JOVIC');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_ID`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`coupID`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`ingredient_ID`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_ID`);

--
-- Indexes for table `summaryofsalesfullinfo`
--
ALTER TABLE `summaryofsalesfullinfo`
  ADD PRIMARY KEY (`receiptNumber`);

--
-- Indexes for table `totalofeachproduct`
--
ALTER TABLE `totalofeachproduct`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `coupID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `ingredient_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `summaryofsalesfullinfo`
--
ALTER TABLE `summaryofsalesfullinfo`
  MODIFY `receiptNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `totalofeachproduct`
--
ALTER TABLE `totalofeachproduct`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
