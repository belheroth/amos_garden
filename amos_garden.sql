-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 05:18 AM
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
-- Database: `amos_garden`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`) VALUES
(1, 'amos', 'plants123');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'dwada', 'kimfabie@gmail.com', '$2y$10$5pmPl9myWFstR1za/j1cWOMsUkroBtm3MMVMu0ESEvT1IF0N9ZGjC', '2026-04-08 09:05:47'),
(2, 'kimfabie', 'kimfabie159@gmail.com', '$2y$10$R0hRDvhKMqQj1Rp7zS4.POKF8fIgo860IIfntX8laBvGl1X9Vtd3S', '2026-04-08 09:08:41'),
(3, 'kimfabie', 'joanaolivefaith.eroles@gmail.com', '$2y$10$ziirMS5C44/q3VNy3VCkfe5Pd47rc2ho7/ZBgMseRvf90sSx.TE2W', '2026-04-15 05:51:34');

-- --------------------------------------------------------

--
-- Table structure for table `landscaping_requests`
--

CREATE TABLE `landscaping_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `details` text NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `delivery_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending',
  `order_type` varchar(20) DEFAULT 'Delivery'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `email`, `delivery_address`, `total_amount`, `order_date`, `status`, `order_type`) VALUES
(1, 'daw', NULL, NULL, 'dwad', 1400.00, '2026-04-08 08:07:21', 'Delivered', 'Delivery'),
(2, 'dawd', NULL, NULL, 'awda', 200.00, '2026-04-08 08:51:15', 'Delivered', 'Delivery'),
(3, 'dwa', NULL, NULL, 'da', 200.00, '2026-04-08 08:55:02', 'Delivered', 'Delivery'),
(4, 'dad', NULL, NULL, 'adawd', 2131.00, '2026-04-08 09:00:09', 'Delivered', 'Delivery'),
(5, 'dwadad', NULL, NULL, 'Store Pickup', 150.00, '2026-04-08 09:06:56', 'Delivered', 'Pickup'),
(6, 'dawda dwadwa', '01931231321', 'kimfaiba@gmail.com', 'Store Pickup', 2681.00, '2026-04-08 13:57:49', 'Delivered', 'Pickup'),
(7, 'kimfabied dawda', '092312313', 'kimfabie159@gmail.com', 'Store Pickup', 200.00, '2026-04-08 13:59:59', 'Delivered', 'Pickup'),
(8, 'kimfabie dwada', '231231312321', 'kimfabie159@gmail.com', 'Store Pickup', 3281.00, '2026-04-08 14:16:19', 'Delivered', 'Pickup'),
(9, 'kimfabie dwada', '312313131231321', 'kimfabie159@gmail.com', 'Store Pickup', 4131.00, '2026-04-08 15:05:14', 'Delivered', 'Pickup'),
(10, 'kimfabie dwada', 'dawda', 'kimfabie159@gmail.com', 'dawda, Unit/Apt: dawda, Parañaque City', 150.00, '2026-04-08 15:13:20', 'Pending', 'Delivery'),
(11, 'kimfabie dwadawd', '1231231231231', 'joanaolivefaith.eroles@gmail.com', 'Store Pickup', 99999999.99, '2026-04-15 05:54:03', 'Pending', 'Pickup');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT 'Indoor Plants'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock_quantity`, `image_url`, `category`) VALUES
(1, 'Aloe Vera', 'Great for indoor air, needs little water.', 150.00, 20, 'aloe.jpg', 'Succulents'),
(2, 'Snake Plant', 'Very hardy, thrives in low light.', 200.00, 15, 'snake.jpg', 'Succulents'),
(5, 'dadwa', 'dad', 2131.00, 321313, 'uploads/monstera.png', 'Indoor Plants'),
(6, 'yeah boi', 'dwadawda', 2000.00, 123, 'uploads/flows.jpg', 'Indoor Plants'),
(7, 'eeaea', 'awadwd', 99999999.99, 2147483647, 'uploads/brown7.jpg', 'Indoor Plants');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `landscaping_requests`
--
ALTER TABLE `landscaping_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `landscaping_requests`
--
ALTER TABLE `landscaping_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
