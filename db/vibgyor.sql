-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 06:41 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vibgyor`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin@vibgyor.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cartid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `infoid` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `rate` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `orderno` varchar(50) NOT NULL,
  `dt` date NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `nm` text NOT NULL,
  `email` text NOT NULL,
  `sub` text NOT NULL,
  `msg` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `pid`, `img`) VALUES
(1, 1, '1758434522_1.jpg'),
(2, 1, '1758434522_2.jpg'),
(3, 1, '1758434522_3.jpg'),
(4, 1, '1758434522_4.jpg'),
(5, 1, '1758434522_5.jpg'),
(6, 2, '1758440083_1.jpg'),
(7, 2, '1758440083_2.jpg'),
(8, 2, '1758440083_3.jpg'),
(9, 2, '1758440083_4.jpg'),
(10, 2, '1758440083_5.jpg'),
(11, 2, '1758449507_1.jpg'),
(12, 2, '1758449508_2.jpg'),
(13, 2, '1758449508_3.jpg'),
(14, 2, '1758449508_4.jpg'),
(15, 2, '1758449508_5.jpg'),
(16, 4, '1758951804_p5.jpg'),
(17, 4, '1758951804_p4.jpg'),
(18, 4, '1758951804_p3.jpg'),
(19, 4, '1758951804_p2.jpg'),
(20, 4, '1758951804_p1.jpg'),
(21, 5, '1758956847_5.jpg'),
(22, 5, '1758956847_4.jpg'),
(23, 5, '1758956847_3.jpg'),
(24, 5, '1758956847_2.jpg'),
(25, 5, '1758956847_1.jpg'),
(26, 6, '1759155239_l5.jpg'),
(27, 6, '1759155239_l4.jpg'),
(28, 6, '1759155239_l3.jpg'),
(29, 6, '1759155239_l2.jpg'),
(30, 6, '1759155239_l1.jpg'),
(31, 7, '1759155411_j5.jpg'),
(32, 7, '1759155411_j4.jpg'),
(33, 7, '1759155411_j3.jpg'),
(34, 7, '1759155411_j2.jpg'),
(35, 7, '1759155411_j1.jpg'),
(36, 8, '1759572970_5.jpg'),
(37, 8, '1759572970_4.jpg'),
(38, 8, '1759572970_3.jpg'),
(39, 8, '1759572970_2.jpg'),
(40, 8, '1759572970_1.jpg'),
(41, 9, '1759573402_5.jpg'),
(42, 9, '1759573402_4.jpg'),
(43, 9, '1759573402_3.jpg'),
(44, 9, '1759573402_2.jpg'),
(45, 9, '1759573402_1.jpg'),
(46, 9, '1759638880_5.jpg'),
(47, 9, '1759638880_4.jpg'),
(48, 9, '1759638880_3.jpg'),
(49, 9, '1759638880_2.jpg'),
(50, 9, '1759638880_1.jpg'),
(51, 10, '1759639110_5.jpg'),
(52, 10, '1759639110_4.jpg'),
(53, 10, '1759639110_3.jpg'),
(54, 10, '1759639110_2.jpg'),
(55, 10, '1759639110_1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `info`
--

CREATE TABLE `info` (
  `id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `size` varchar(20) NOT NULL,
  `fit` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `original` int(11) NOT NULL,
  `discount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info`
--

INSERT INTO `info` (`id`, `pid`, `size`, `fit`, `color`, `original`, `discount`) VALUES
(1, 1, 'XS', 'Regular Fit', 'Burgundy', 1299, 899),
(2, 2, 'S', 'Slim Fit', 'Cream', 2073, 632),
(3, 2, 'M', 'Regular Fit', 'Cream', 2073, 710),
(4, 4, 'NA', 'NA', 'Red', 9577, 1277),
(5, 5, 'NA', 'NA', 'Black', 1898, 626),
(6, 6, 'S', 'Regular Fit', 'White', 2410, 595),
(7, 7, 'S', 'NA', 'Beige', 5299, 1430),
(8, 8, 'S', 'NA', 'Pink', 5499, 1299),
(9, 9, 'S', 'Regular Fit', 'Yellow', 2499, 999),
(10, 9, 'S', 'Regular Fit', 'Pink', 1999, 403),
(11, 10, 'S', 'Regular Fit', 'White', 5999, 1599);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `oid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `orderno` varchar(25) NOT NULL,
  `total` int(11) NOT NULL,
  `dt` date NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `code` text NOT NULL,
  `name` text NOT NULL,
  `cat` text NOT NULL,
  `fabric` text NOT NULL,
  `garment` text NOT NULL,
  `des` text NOT NULL,
  `img` text NOT NULL,
  `sts` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `cat`, `fabric`, `garment`, `des`, `img`, `sts`) VALUES
(1, '1002', 'Plus Size Women Top', 'Crop Tops', 'Polyster', 'Machine', 'Burgundy solid woven regular top, has a mandarin collar, long sleeves, button closure.', 'Top.png', 1),
(2, '1003', 'Shirt Collared Top With Trousers Co-Ords', 'Cord Sets', 'Polyster', 'Machine', 'This co-ords consists of a shirt and trousers. Beige-colored solid shirt, has a shirt collar neck and sleeveless, secured with button closure. Beige-colored trousers, has an elasticated waistband with slip-on closure has 2 pockets. The model (height 5.8 Feet) is wearing a size S', 'm1.jpg', 1),
(4, '1004', 'Floral Woven Design Zari Detailed Pure Chiffon Saree', 'Saree', 'Chiffon', 'Machine', 'The saree comes with an unstitched blouse piece.  The blouse worn by the model might be for modelling purpose only. Check the image of the blouse piece to understand how the actual blouse piece looks like.', 'pmain.jpg', 1),
(5, '1005', 'Mandarin Collar Printed Monochrome Tunic', 'Kurtis and Tunics Tops', 'Cotton', 'Machine', 'Black and white printed tunic ,has a mandarin collar, three-quarter sleeves. The model (height 160 cm) is wearing a size S', 'tmain.jpg', 1),
(6, '1006', 'Women Solid Lace Frill Pure Cotton Afghan Salwar', 'Bottomwear', 'Cotton', 'Machine', 'Solid lace frill Afghan Salwar, has an elasticated waistband with slip-on closure. The model (height 5 Feet 8 Inch) is wearing a size S', 'man.jpg', 1),
(7, '1007', 'Women Self Design Hooded Tailored Jacket', 'Jacket', 'Polyster', 'Machine', 'Self-design tailored jacket with faux fur all-over, has a hood, 2 pockets, zip closure, long sleeves, straight hem, and polyester lining. The model (height 5 Feet 8 Inch) is wearing a size S', 'jmn.jpg', 1),
(8, '1010', 'Women Ethnic Motifs Embroidered Thread Work Kurta with Trousers and Dupatta', 'Kurtis and Tunics Tops', 'Cotton', 'Machine', 'Embroidered Kurta with Trousers with dupatta. Ethnic motifs embroidered. Straight shape, Round neck, three-quarter regular sleeves. Thread work detail. Calf length with straight hem. Cotton blend machine weave fabric.', 'dmn.jpg', 1),
(9, '1011', 'Women Floral Embroidered Regular Thread Work Kurta with Trousers and With Dupatta', 'Kurtis and Tunics Tops', 'Cotton', 'Handwash', 'Embroidered Kurta with Trousers with dupatta. Floral embroidered. V-neck, three-quarter regular sleeves. Na pockets thread work detail. Calf length length with scalloped hem. Viscose rayon machine weave fabric. ', 'kmn.jpg', 1),
(10, '1012', 'Floral Printed V-Neck Cotton Straight Kurta', 'Kurtis and Tunics Tops', 'Cotton', 'Machine', 'Cream and purple printed kurta,Floral printed,V-neck,Three-quarter, regular sleeves,Straight shape with regular style,Calf length with straight hem,Machine weave regular cotton', 'amn.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `uid` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` text NOT NULL,
  `mob` varchar(10) NOT NULL,
  `pw` text NOT NULL,
  `adds` text NOT NULL,
  `street` text NOT NULL,
  `town` varchar(50) NOT NULL,
  `pin` varchar(6) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`uid`, `name`, `email`, `mob`, `pw`, `adds`, `street`, `town`, `pin`, `status`) VALUES
(1, 'Bibin Tomy', 'bibin@gmail.com', '9876543210', 'bibin123', 'Kalayil House', 'Nirappelkada', 'Kattappana', '685508', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cartid`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `info`
--
ALTER TABLE `info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`oid`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cartid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `info`
--
ALTER TABLE `info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `oid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
