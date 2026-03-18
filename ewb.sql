-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2024 at 06:52 AM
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
-- Database: `ewb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_name` varchar(250) NOT NULL,
  `product_desc` varchar(250) NOT NULL,
  `product_var` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_img` text NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `junior_product`
--

CREATE TABLE `junior_product` (
  `junior_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `jprice` int(11) NOT NULL,
  `jstock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `junior_product`
--

INSERT INTO `junior_product` (`junior_id`, `product_id`, `jprice`, `jstock`) VALUES
(1, 1, 199, 0),
(2, 2, 110, 0),
(3, 3, 110, 9),
(4, 4, 108, 10),
(5, 5, 108, 9),
(6, 6, 78, 9),
(7, 7, 130, 10),
(8, 8, -10, -10);

-- --------------------------------------------------------

--
-- Table structure for table `mega_product`
--

CREATE TABLE `mega_product` (
  `mega_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `mprice` int(11) NOT NULL,
  `mstock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mega_product`
--

INSERT INTO `mega_product` (`mega_id`, `product_id`, `mprice`, `mstock`) VALUES
(1, 1, 322, 0),
(2, 2, 152, 9),
(3, 3, 155, 10),
(4, 4, 125, 8),
(5, 5, 143, 10),
(6, 6, 112, 10),
(7, 7, 164, 10),
(8, 8, -1, -10);

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_var` varchar(255) NOT NULL,
  `product_img` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `sub_total` decimal(10,2) NOT NULL,
  `order_status` varchar(255) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_id`, `user_id`, `product_name`, `product_var`, `product_img`, `quantity`, `product_price`, `sub_total`, `order_status`, `order_date`) VALUES
(1, 2, 'Bulusan', 'Junior', '6650072f569a7.jpg', 5, 110.00, 550.00, 'Completed', '2024-05-24 11:31:48'),
(2, 2, 'Isarog', 'Mega', '6650078a09a76.jpg', 2, 125.00, 250.00, 'On Delivery', '2024-05-24 11:38:47'),
(3, 2, 'Taal', 'Junior', '6650086fe94fe.jpg', 1, 78.00, 78.00, 'pending', '2024-05-24 11:41:44'),
(4, 1, 'Bulusan', 'Junior', '6650072f569a7.jpg', 1, 110.00, 110.00, 'Completed', '2024-05-24 13:11:49'),
(5, 1, 'Dormant', 'Junior', '66500759a3f10.jpg', 1, 110.00, 110.00, 'Completed', '2024-05-24 13:11:49'),
(6, 1, 'Mt.Apo', 'Junior', '665006e84879b.jpg', 10, 199.00, 1990.00, 'Pending', '2024-05-24 13:26:59'),
(7, 1, 'Bulusan', 'Junior', '6650072f569a7.jpg', 4, 110.00, 440.00, 'Pending', '2024-05-24 13:26:59'),
(8, 5, 'Bulusan', 'Mega', '6650072f569a7.jpg', 1, 152.00, 152.00, 'On Delivery', '2024-05-24 13:31:59'),
(9, 5, 'Kanlaon', 'Junior', '665007b58f95a.jpg', 1, 108.00, 108.00, 'Pending', '2024-05-24 13:31:59'),
(10, 5, 'Mt.Apo', 'Mega', '665006e84879b.jpg', 10, 322.00, 3220.00, 'Pending', '2024-05-24 13:55:40');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL,
  `product_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `description`, `product_img`) VALUES
(1, 'Mt.Apo', 'Quadruple Quarter Pounder', '665006e84879b.jpg'),
(2, 'Bulusan', 'Bacon & Mushroom Quarter Pounder', '6650072f569a7.jpg'),
(3, 'Dormant', 'Keto Low-Carb Burger', '66500759a3f10.jpg'),
(4, 'Isarog', 'Single Quarter Pounder With Pineapple', '6650078a09a76.jpg'),
(5, 'Kanlaon', 'Barbeque Bacon Quarter Pounder', '665007b58f95a.jpg'),
(6, 'Taal', 'Single Quarter Pounder', '6650086fe94fe.jpg'),
(7, 'Banahaw', 'Double Quarter Pounder', '665022a161ad7.jpg'),
(8, 'Reiman', 'qweqweq', '66502b79ba294.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone_num` varchar(255) NOT NULL,
  `baranggay` varchar(255) NOT NULL,
  `municipality` varchar(250) NOT NULL,
  `landmark` varchar(250) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `date_reg` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`user_id`, `first_name`, `last_name`, `phone_num`, `baranggay`, `municipality`, `landmark`, `email`, `password`, `date_reg`) VALUES
(1, 'Reiman', 'Adoptante', '09912468741', 'Sooc', 'Lupi', 'Front of Elementary School', 'reiman@gmail.com', '$2y$10$6Wxm7oPHQw9j//LDriROXetrK6tNgEDmmYzUNh/Wup1OTNtYKRh5i', '2024-05-24 11:06:35'),
(2, 'John Paul', 'Albania', '09445389241', 'Sooc', 'Lupi', 'Sa may tapat ng elementary', 'johnpaulalbania27.buzz@gmail.com', '$2y$10$opkEVBK7MNFt0JCUE/sM7O4HKBfLv9PklSAwC/aJc1KR3NK25kiha', '2024-05-24 11:30:10'),
(5, 'Joshua', 'Godeloson', '093853892441', 'North Centro', 'Sipocot', 'Cbsua', 'joshua@gmail.com', '$2y$10$gymCOjlXmoA6qtyqKcu.Z.Ar6D1jk6Gy9/tzVuKgOmfSlS3U.U1d.', '2024-05-24 13:30:56');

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
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `Test` (`user_id`);

--
-- Indexes for table `junior_product`
--
ALTER TABLE `junior_product`
  ADD PRIMARY KEY (`junior_id`),
  ADD KEY `juniors` (`product_id`);

--
-- Indexes for table `mega_product`
--
ALTER TABLE `mega_product`
  ADD PRIMARY KEY (`mega_id`),
  ADD KEY `megas` (`product_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `details` (`user_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `junior_product`
--
ALTER TABLE `junior_product`
  MODIFY `junior_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mega_product`
--
ALTER TABLE `mega_product`
  MODIFY `mega_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `Test` FOREIGN KEY (`user_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `junior_product`
--
ALTER TABLE `junior_product`
  ADD CONSTRAINT `juniors` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mega_product`
--
ALTER TABLE `mega_product`
  ADD CONSTRAINT `megas` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `details` FOREIGN KEY (`user_id`) REFERENCES `user_details` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
