-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2026 at 05:31 AM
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
-- Database: `3rjs_autotrading`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `brand_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `brand_name`, `description`, `logo`, `status`, `created_at`) VALUES
(1, 'Bosch', 'German automotive parts manufacturer', NULL, 'active', '2026-05-27 06:13:54'),
(2, 'Brembo', 'Italian brake systems manufacturer', NULL, 'active', '2026-05-27 06:13:54'),
(3, 'Denso', 'Japanese automotive components manufacturer', NULL, 'active', '2026-05-27 06:13:54'),
(4, 'Shell', 'Oil and lubricants', NULL, 'active', '2026-05-27 06:13:54'),
(5, 'Motul', 'High performance lubricants', NULL, 'active', '2026-05-27 06:13:54'),
(6, 'Toyota Genuine', 'Original Toyota parts', NULL, 'active', '2026-05-27 06:13:54'),
(7, 'Honda Genuine', 'Original Honda parts', NULL, 'active', '2026-05-27 06:13:54'),
(8, 'Mitsubishi Genuine', 'Original Mitsubishi parts', NULL, 'active', '2026-05-27 06:13:54'),
(9, 'Castrol', 'Engine oils and lubricants', NULL, 'active', '2026-05-27 06:16:06'),
(10, 'NGK', 'Spark plugs and ignition parts', NULL, 'active', '2026-05-27 06:16:06');

-- --------------------------------------------------------

--
-- Table structure for table `cashiers`
--

CREATE TABLE `cashiers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('cashier') DEFAULT 'cashier',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(8, 'Cooling System', 'For Machine Cooling System', 'active', '2026-05-27 04:27:23', '2026-05-27 04:27:23'),
(9, 'Engine Parts', 'Engine components, oils, and related parts', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(11, 'Filters', 'Air, oil, fuel, and cabin filters', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(12, 'Electrical', 'Spark plugs, batteries, wiring, and lighting', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(13, 'Suspension', 'Shocks, struts, springs, and control arms', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(14, 'Exhaust System', 'Mufflers, catalytic converters, and pipes', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(15, 'Lubricants', 'Engine oils, transmission fluids, and greases', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(16, 'Glass', '', 'active', '2026-05-28 05:55:47', '2026-05-28 05:55:47');

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `part_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`id`, `category_id`, `part_name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(7, NULL, 'Brake Pad', 'Disc brake pads for various vehicles', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(8, NULL, 'Brake Disc', 'Brake rotors and discs', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(9, 11, 'Oil Filter', 'Engine oil filters', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(10, 11, 'Air Filter', 'Engine air filters', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(11, 12, 'Spark Plug', 'Ignition spark plugs', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(12, 13, 'Shock Absorber', 'Suspension shock absorbers', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(13, 9, 'Engine Oil', 'Synthetic and conventional engine oils', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(14, 8, 'Radiator', 'Engine cooling radiators', 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) DEFAULT 10,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `part_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(100) NOT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) DEFAULT 10,
  `image` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `part_id`, `brand_id`, `sku`, `barcode`, `price`, `stock`, `min_stock`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 7, 1, 'BP-BOS-001', '1234567890123', 1500.00, 25, 10, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(2, 7, 2, 'BP-BRM-001', '1234567890124', 2200.00, 12, 5, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(3, 7, 3, 'BP-DEN-001', '1234567890125', 1800.00, 18, 8, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(4, 7, 6, 'BP-TYT-001', '1234567890126', 2500.00, 8, 5, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(5, 8, 1, 'BD-BOS-001', '1234567890127', 3500.00, 15, 5, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(6, 8, 2, 'BD-BRM-001', '1234567890128', 4500.00, 8, 3, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(7, 9, 1, 'OF-BOS-001', '1234567890129', 350.00, 50, 20, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(8, 9, 3, 'OF-DEN-001', '1234567890130', 420.00, 30, 15, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(9, 9, 6, 'OF-TYT-001', '1234567890131', 550.00, 20, 10, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(10, 10, 1, 'AF-BOS-001', '1234567890132', 450.00, 40, 15, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(11, 10, 3, 'AF-DEN-001', '1234567890133', 500.00, 25, 10, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(12, 11, 10, 'SP-NGK-001', '1234567890134', 280.00, 60, 20, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(13, 11, 3, 'SP-DEN-001', '1234567890135', 320.00, 40, 15, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(14, 12, 1, 'SA-BOS-001', '1234567890136', 2800.00, 12, 5, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(15, 12, 6, 'SA-TYT-001', '1234567890137', 3500.00, 8, 3, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(16, 13, 4, 'EO-SHL-001', '1234567890138', 450.00, 100, 30, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(17, 13, 5, 'EO-MTL-001', '1234567890139', 650.00, 60, 20, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06'),
(18, 13, 9, 'EO-CST-001', '1234567890140', 550.00, 80, 25, NULL, 'active', '2026-05-27 06:16:06', '2026-05-27 06:16:06');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `cashier_id` int(11) DEFAULT NULL,
  `cashier_name` varchar(100) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','card','gcash') DEFAULT 'cash',
  `payment_amount` decimal(10,2) DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT NULL,
  `items_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_no`, `cashier_id`, `cashier_name`, `customer_name`, `total_amount`, `payment_method`, `payment_amount`, `change_amount`, `items_count`, `created_at`) VALUES
(6, 'INV-20260529-3506', NULL, 'June Rey Sabaldana', 'Walk-in Customer', 235.00, '', 500.00, 265.00, 2, '2026-05-29 01:58:01');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`) VALUES
(1, 2, 9, 'Oil', 1, 120.00, 120.00),
(2, 3, 10, 'dafwgfdfs', 2, 5000.00, 10000.00),
(3, 4, 10, 'dafwgfdfs', 2, 5000.00, 10000.00),
(5, 6, 13, 'Oil', 1, 135.00, 135.00),
(6, 6, NULL, 'Labor (Service)', 1, 100.00, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'company_name', '3RJ\'s Auto Trading', '2026-05-27 03:58:20'),
(2, 'company_email', 'admin@3rjs.com', '2026-05-27 03:58:20'),
(3, 'company_phone', '+63 912 345 6789', '2026-05-27 03:58:20'),
(4, 'company_address', '123 Auto Row, Manila, Philippines', '2026-05-27 03:58:20'),
(5, 'low_stock_alert', '10', '2026-05-27 03:58:20'),
(6, 'invoice_prefix', 'INV', '2026-05-27 03:58:20'),
(7, 'auto_delete_days', '30', '2026-05-27 03:58:20'),
(8, 'currency_symbol', '₱', '2026-05-27 03:58:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brand_name` (`brand_name`);

--
-- Indexes for table `cashiers`
--
ALTER TABLE `cashiers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `part_id` (`part_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `cashier_id` (`cashier_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `cashiers`
--
ALTER TABLE `cashiers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `parts`
--
ALTER TABLE `parts`
  ADD CONSTRAINT `parts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`part_id`) REFERENCES `parts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variants_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`cashier_id`) REFERENCES `cashiers` (`id`) ON DELETE SET NULL;

DELIMITER $$
--
-- Events
--
$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
