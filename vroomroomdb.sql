-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Generation Time: Mar 28, 2026 at 12:26 AM
-- Server version: 12.0.2-MariaDB-ubu2404
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vroomroomdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `car_id`, `user_id`, `start_date`, `end_date`, `status`, `total_price`, `created_at`) VALUES
(1, 3, 2, '2026-02-27', '2026-02-28', 'cancelled', 120.00, '2026-02-23 16:24:08'),
(2, 8, 2, '2026-03-27', '2026-03-29', 'cancelled', 117.00, '2026-03-02 21:55:51'),
(4, 8, 2, '2026-03-27', '2026-03-29', 'confirmed', 117.00, '2026-03-04 23:40:42'),
(6, 8, 5, '2026-03-31', '2026-04-01', 'confirmed', 78.00, '2026-03-17 08:05:50'),
(7, 3, 4, '2026-03-28', '2026-03-29', 'confirmed', 120.00, '2026-03-27 10:59:52'),
(8, 2, 4, '2026-03-28', '2026-03-29', 'confirmed', 150.00, '2026-03-27 20:54:53'),
(9, 2, 10, '2026-03-31', '2026-04-02', 'cancelled', 225.00, '2026-03-27 21:00:09');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `brand`, `model`, `price_per_day`, `owner_id`, `image_url`) VALUES
(2, 'BMW', '1 Series', 75.00, 2, 'https://upload.wikimedia.org/wikipedia/commons/6/6a/BMW_F40_IMG_0432.jpg'),
(3, 'Audi', 'A3', 60.00, 2, 'https://upload.wikimedia.org/wikipedia/commons/b/b2/Audi_A3_Limousine_2.0_TDI_Ambiente_S-line_%288V%29_–_Frontansicht%2C_1._März_2014%2C_Velbert.jpg'),
(4, 'Mercedes', 'Cls 63 pack AMG', 150.00, 2, 'https://upload.wikimedia.org/wikipedia/commons/8/81/2014_Mercedes-Benz_CLS63_AMG_S-Model%2C_Front_Left%2C_08-29-2018.jpg'),
(5, 'DACIA', 'Sandero', 39.00, 2, 'https://upload.wikimedia.org/wikipedia/commons/6/69/Dacia_Sandero_2023_Front_1.jpg'),
(6, 'Mercedes', 'Class A', 129.00, 2, '/uploads/e8e8f03bf5e294645401.jpg'),
(7, 'Mercedes', 'Class A pack amg', 149.00, 5, '/uploads/a15004c02dad1ebc8db7.png'),
(8, 'Ford', 'Fiesta', 39.00, 6, 'https://upload.wikimedia.org/wikipedia/commons/1/14/2022_Ford_Fiesta.jpg'),
(9, 'Mercedes', 'G class', 349.00, 4, 'https://commons.wikimedia.org/wiki/Special:FilePath/Mercedes%20G-Class.jpg'),
(10, 'Plato', '2012', 60.00, NULL, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvNVOAfZpEQiB-wJiHBzSfryWlAuSwba0q2g&s'),
(11, 'Jeep', 'Wrangler Rubicon', 119.00, 5, '/uploads/44bbf9385a9902787f31.webp');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('customer','owner','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Owner One', 'owner@vroomroom.com', '$2y$12$WxgMA2MJONJVe6yg2Rj3yuZS8rHWnaGexSeFa/hKSfqLSiZXDJU42', 'owner', '2026-02-21 14:12:13'),
(2, 'sara', 'sara@customer.com', '$2y$12$0boxcqlDIX47HFAiuezR8.PQIGJkzc.VKsLMrWkW9l30GIyu1Wp4K', 'customer', '2026-02-22 14:06:34'),
(4, 'Aziz', 'aziz@admin.com', '$2y$12$bt4sAnm2NyF.TMSq8CrHHun5pEwNWe/phN8102NQ13iKVOqQ7CL.K', 'admin', '2026-02-25 00:17:41'),
(5, 'salma', 'salma@owner.com', '$2y$12$Q3rrvtSavguvscQhk7kNt.LcvrbG970VpXEsW1ejUiMUp2HXcneMK', 'owner', '2026-02-25 01:04:17'),
(6, 'zoro', 'zoro@owner.com', '$2y$12$ztC1Y4VBX3AqMTjrnsI0dunSFY6VrcMzOIwrSLOyDJ8pLpnY5OtRO', 'owner', '2026-02-25 19:49:19'),
(10, 'Test', 'test@admin.com', '$2y$12$0DdDvy3H.xq61zZgrM1jx.07oUTKteRSW28/tfz1khkq9KqEqrsdy', 'admin', '2026-03-27 20:59:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cars_owner` (`owner_id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `fk_cars_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
