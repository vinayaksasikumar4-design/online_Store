-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 09:40 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online_store1`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `description`, `created_at`) VALUES
(5, 'Fashion', '1761274551_Men-round-white.jpg', NULL, '2025-10-24 02:55:51'),
(6, 'Furniture', '1761275415_sofa_image.jpeg', NULL, '2025-10-24 03:10:15'),
(7, 'Electronics', '1761275559_Electronics.jpg', NULL, '2025-10-24 03:12:39'),
(8, 'Plants', '1761295128_Live_plants.jpg', NULL, '2025-10-24 08:38:48'),
(9, 'Kids & Toys', '1761295304_toys.jpg', NULL, '2025-10-24 08:41:44'),
(10, 'Grocery', '1761295376_Grocery.png', NULL, '2025-10-24 08:42:56'),
(11, 'Test', '1761716234_shopping-wallpaper-hd-54.jpg', NULL, '2025-10-29 05:37:14');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Confirmed','Shipped','Delivered') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `order_date`, `payment_method`) VALUES
(14, 2, '200.00', 'Pending', '2025-10-25 02:44:27', 'UPI'),
(15, 2, '545.00', 'Delivered', '2025-10-25 16:20:21', 'UPI'),
(16, 2, '1500.00', 'Pending', '2025-10-26 06:00:42', 'COD'),
(17, 2, '9999.00', 'Pending', '2025-10-26 06:00:56', 'UPI'),
(18, 7, '699.00', 'Delivered', '2025-10-26 06:01:46', 'Card'),
(19, 7, '545.00', 'Pending', '2025-10-26 06:02:20', 'Card');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(12, 14, 8, 1, '200.00'),
(13, 15, 4, 1, '545.00'),
(14, 16, 7, 1, '1500.00'),
(15, 17, 5, 1, '9999.00'),
(16, 18, 6, 1, '699.00'),
(17, 19, 4, 1, '545.00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `category_id`, `stock`, `status`, `created_at`) VALUES
(3, 'iPhone 17 Pro Max (Cosmic Orange, 1TB)', '189000.00', '1TB ROM\r\n17.53CM Super Retina XDR Display\r\n48MP+48MB+48MP | 18MP Front Camera\r\nA19 Chip, 6 Core Processor ', 'iphone.jpg', 7, 19, 'active', '2025-10-24 09:21:34'),
(4, 'Men Maroon Patterned Polo Neck T-Shirt', '545.00', 'Pure cotton\r\nSize M | S | XL | XXL\r\nNeck type: Polo Neck', 'allensolly.avif', 5, 7, 'active', '2025-10-24 09:37:51'),
(5, 'RECLINEX INDIA Emporio Fabric 3 + 1 Sofa Set (Cream Brown, DIY)', '9999.00', 'Polycotton\r\nFilling Material: Foam, Cotton\r\nFrame Material: Solid Wood\r\nDIY - Basic assembly to be done with simple tools by the customer, comes with instructions.', 'sofa.jpg', 6, 2, 'active', '2025-10-24 09:41:14'),
(6, 'Premium Cashew Nuts, Rich in Fiber & Vitamins Jar Pack (500g (Pack of 1))', '699.00', 'Flavour	whole cashew\r\nBrand	FreshoCartz\r\nItem Weight	500 Grams\r\nItem Form	Whole\r\nSpeciality	Gluten Free, Low Fat, Whole natural', 'cashew.jpeg', 10, 44, 'active', '2025-10-24 09:47:48'),
(7, 'RC Excavator Rechargeable Truck (With 360° Rotation & Moving Shovel)', '1500.00', 'HALO NATION 6 Channel RC Excavator\r\nMaterial: Plastic\r\nBattery Operated, 1 Battteries\r\nRechargeable Batteries\r\nWidth x Height: 30.5 cm x 13 cm\r\nAge: 5+ Years', 'JCB.jpg', 9, 99, 'active', '2025-10-24 10:49:16'),
(8, 'Lucky Bamboo Plant with Glass Container (Pack of 1)', '200.00', 'Plant Name: Lucky Bamboo Plant\r\nType: Foliage\r\nSuitable Location: Indoor, Outdoor\r\nContainer Type: Pot\r\nHeight: 150 mm', 'luckybambooo.jpeg', 8, 99, 'active', '2025-10-24 11:10:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin','delivery') DEFAULT 'customer',
  `address` text DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `address`, `contact`, `created_at`) VALUES
(2, 'vinayak', 'vin1@gmail.com', '$2y$10$BZC7kQ0PUL.h1TlucBbGEOB2kZhgd.h.T1J9/tPdKUeC4YuNlAu2G', 'customer', '1 house', '1111111111', '2025-10-23 09:29:17'),
(3, 'sona', 'sona@gmail.com', '$2y$10$EYTLhGpqxnZWnkCHT32EQejQSWejiEh.2pOd4Yy8sH1d4KtcXmFDC', 'delivery', 'sona house', '2222222222', '2025-10-23 09:30:40'),
(6, 'Admin', 'admin@store.com', '$2y$10$q0hLBG4RIGg2oMra6YzkkO3A1CfP/GqGqG56EJSq28oXRVBppdjwu', 'admin', NULL, NULL, '2025-10-23 10:38:51'),
(7, 'Arjun', 'vinayaksasikumar4@gmail.com', '$2y$10$umKxTPdK0eTgKaf3GRU8JORVG4n1Hlfw7lTEQkykcdZMJx1dJpLHe', 'customer', 'ABCD House', '1234567890', '2025-10-26 03:51:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
