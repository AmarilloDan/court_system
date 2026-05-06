-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 06:36 AM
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
-- Database: `court_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking_history`
--

CREATE TABLE `booking_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reservation_date` date NOT NULL,
  `time_slot` varchar(50) NOT NULL,
  `court` varchar(50) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courts`
--

CREATE TABLE `courts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `hourly_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courts`
--

INSERT INTO `courts` (`id`, `name`, `description`, `hourly_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Court 1', 'Training', 250.00, 1, '2026-05-05 17:39:31', '2026-05-05 17:39:31'),
(2, 'Court 2', 'Training', 250.00, 1, '2026-05-05 17:39:31', '2026-05-05 17:39:31'),
(3, 'Court 3', 'Indoor court', 250.00, 1, '2026-05-05 17:39:31', '2026-05-05 17:39:31'),
(4, 'Court 4', 'Indoor court', 250.00, 1, '2026-05-05 17:39:31', '2026-05-05 17:39:31');

-- --------------------------------------------------------

--
-- Table structure for table `downpayments`
--

CREATE TABLE `downpayments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('GCash','Cash') NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `proof_image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `incoming` int(11) DEFAULT 0,
  `sellable` int(11) DEFAULT 0,
  `damaged` int(11) DEFAULT 0,
  `expense` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_name`, `incoming`, `sellable`, `damaged`, `expense`, `created_at`) VALUES
(1, 'Racket', 24, 335, 2153, 24.00, '2026-04-09 10:15:24'),
(2, 'Shuttle Cock', 0, 92, 128, 932.00, '2026-04-09 10:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `method` varchar(50) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `payment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `reservation_id`, `user_id`, `amount`, `method`, `reference`, `proof`, `status`, `payment_date`) VALUES
(1, 2, NULL, 250.00, 'Cash', '', '', 'pending', '2026-04-29 15:02:40'),
(2, 3, NULL, 250.00, 'GCash', '1234543212345', 'uploads/payments/1777446600_wala.png', 'pending', '2026-04-29 15:10:00'),
(3, 0, NULL, 250.00, 'GCash', '1223324242', 'uploads/payments/1777893786_ano.png', 'approved', '2026-05-04 19:23:06'),
(4, 5, NULL, 150.00, 'Cash', '', '', 'pending', '2026-05-04 20:16:34'),
(5, 17, NULL, 200.00, 'GCash', '1234543212345', 'uploads/payments/1777975886_wala.png', 'pending', '2026-05-05 18:11:26'),
(6, 18, NULL, 250.00, 'Cash', '', '', 'pending', '2026-05-05 22:14:19'),
(7, 0, 22, 200.00, 'GCash', '1234322r31', 'uploads/payments/1778003350_651409759_939852318540108_8916396770133992395_n.jpg', 'pending', '2026-05-06 01:49:10');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `price` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `stock`, `price`, `created_at`) VALUES
(3, 'Pillows', 200, 15.00, '2026-04-21 05:01:34'),
(4, 'Nagaraya', 300, 15.00, '2026-04-21 05:02:04'),
(5, 'Shuttle Cock (Normal)', 300, 25.00, '2026-04-21 05:03:18'),
(6, 'Mineral water(Small)', 200, 20.00, '2026-04-21 05:04:17'),
(7, 'Mountain Dew', 198, 20.00, '2026-04-21 05:05:56'),
(9, 'Pepsi', 150, 20.00, '2026-04-21 05:16:31'),
(10, 'Sock', 10, 100.00, '2026-04-25 14:22:23'),
(13, 'Coke', 97, 20.00, '2026-04-29 07:04:42'),
(14, 'Racket', 98, 300.00, '2026-05-05 17:15:54');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `court` int(11) NOT NULL,
  `player_name` varchar(100) DEFAULT NULL,
  `reservation_date` date NOT NULL,
  `time_slot` varchar(20) NOT NULL,
  `status` varchar(20) DEFAULT 'reserved',
  `user_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `court`, `player_name`, `reservation_date`, `time_slot`, `status`, `user_name`) VALUES
(21, 22, 1, '', '2026-05-05', '08:00-09:00 am', 'reserved', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `customer_name`, `product_name`, `quantity`, `total`, `created_at`) VALUES
(1, 'Dan Amarillo', 'Shuttle Cock', 1, 200.00, '2026-04-25 12:24:03'),
(3, 'Dan Amarillo', 'Mountain Dew', 2, 40.00, '2026-04-25 15:48:48'),
(4, 'waf', 'Sock', 2, 200.00, '2026-04-26 15:56:41'),
(5, 'Dan Amarillo', 'Coke', 3, 60.00, '2026-04-29 07:05:05'),
(6, 'Ace Darelle Amarillo', 'Racket', 2, 600.00, '2026-05-05 17:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL,
  `activity` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id`, `activity`, `created_at`) VALUES
(1, 'User #4 created reservation #1 on court 2 for 2026-04-09 06:00-07:00', '2026-04-09 12:54:51'),
(2, 'User #4 created reservation #2 on court 4 for 2026-04-09 07:00-08:00', '2026-04-09 13:08:38'),
(3, 'User #10 created reservation #3 on court 4 for 2026-04-13 08:00-09:00', '2026-04-13 13:31:44'),
(4, 'User #10 created reservation #4 on court 4 for 2026-04-13 08:00-09:00 am', '2026-04-13 14:25:05'),
(5, 'Admin #0 updated reservation #3 to status active', '2026-04-13 14:25:43'),
(6, 'Admin #0 updated reservation #3 to status active', '2026-04-13 14:27:16'),
(7, 'User #10 created reservation #5 on court 4 for 2026-04-16 08:00-09:00 am', '2026-04-16 16:35:15'),
(8, 'Admin #0 updated reservation #5 to status active', '2026-04-16 16:35:47'),
(9, 'Admin #0 updated reservation #5 to status cancelled', '2026-04-16 16:35:51'),
(10, 'User #10 created reservation #0 on court 4 for 2026-04-16 08:00-09:00 am', '2026-04-16 16:48:41'),
(11, 'User #10 created reservation #0 on court 4 for 2026-04-16 09:00-10:00 am', '2026-04-16 16:51:25'),
(12, 'User #11 created reservation #0 on court 4 for 2026-04-16 10:00-11:00 am', '2026-04-16 16:52:53'),
(13, 'User #10 created reservation #0 on court 4 for 2026-04-20 08:00-09:00 am', '2026-04-20 15:17:08'),
(14, 'User #13 created reservation #0 on court 4 for 2026-04-20 09:00-10:00 am', '2026-04-20 15:35:30'),
(15, 'User #13 created reservation #0 on court 4 for 2026-04-20 10:00-11:00 am', '2026-04-20 15:43:20'),
(16, 'User #13 created reservation #0 on court 4 for 2026-04-20 11:00-12:00 pm', '2026-04-20 15:58:18'),
(17, 'User #10 created reservation #0 on court 4 for 2026-04-21 08:00-09:00 am', '2026-04-21 12:57:50'),
(18, 'User #14 created reservation #0 on court 4 for 2026-04-21 09:00-10:00 am', '2026-04-21 14:10:54'),
(19, 'User #15 created reservation #0 on court 4 for 2026-04-22 08:00-09:00 am', '2026-04-22 14:31:20'),
(20, 'User #16 created reservation #0 on court 4 for 2026-04-22 08:00-09:00 am', '2026-04-22 14:37:16'),
(21, 'User #16 created reservation #0 on court 4 for 2026-04-25 08:00-09:00 am', '2026-04-25 23:39:55'),
(22, 'User #16 created reservation #0 on court 4 for 2026-04-01 08:00-09:00 am', '2026-04-27 00:56:09'),
(23, 'User #16 created reservation #0 on court 4 for 2026-04-26 08:00-09:00 am', '2026-04-27 01:00:53'),
(24, 'User #17 created reservation #0 on court 7 for 2026-04-26 09:00-10:00 am', '2026-04-27 02:43:21'),
(25, 'User #17 created reservation #0 on court 4 for 2026-04-27 08:00-09:00 am', '2026-04-27 11:22:36'),
(26, 'User #17 created reservation #2 on court 4 for 2026-04-29 08:00-09:00 am', '2026-04-29 14:53:18'),
(27, 'User #18 created reservation #3 on court 8 for 2026-04-29 09:00-10:00 am', '2026-04-29 15:09:31'),
(28, 'User #18 created reservation #4 on court 4 for 2026-05-04 09:00-10:00 am', '2026-05-04 19:22:38'),
(29, 'User #17 created reservation #5 on court 4 for 2026-05-04 08:00-09:00 am', '2026-05-04 19:30:33'),
(30, 'User #19 created reservation #6 on court 7 for 2026-05-04 10:00-11:00 am', '2026-05-05 01:18:48'),
(31, 'User #19 created reservation #7 on court 9 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:23:34'),
(32, 'User #19 created reservation #8 on court 7 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:26:24'),
(33, 'User #19 created reservation #9 on court 7 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:29:59'),
(34, 'User #19 created reservation #10 on court 9 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:30:54'),
(35, 'User #19 created reservation #12 on court 9 for 2026-05-04 11:00-12:00 pm', '2026-05-05 01:39:23'),
(36, 'User #19 created reservation #13 on court 8 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:39:57'),
(37, 'User #19 created reservation #14 on court 7 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:41:42'),
(38, 'User #17 created reservation #15 on court 7 for 2026-05-04 09:00-10:00 am', '2026-05-05 01:43:15'),
(39, 'User #17 created reservation #16 on court 4 for 2026-05-05 08:00-09:00 am', '2026-05-05 18:05:07'),
(40, 'User #16 created reservation #17 on court 7 for 2026-05-05 09:00-10:00 am', '2026-05-05 18:11:03'),
(41, 'User #20 created reservation #18 on court 8 for 2026-05-05 10:00-11:00 am', '2026-05-05 22:14:03'),
(42, 'User #19 created reservation #19', '2026-05-06 01:22:58'),
(43, 'User #21 created reservation #20', '2026-05-06 01:42:59'),
(44, 'User #22 created reservation #21', '2026-05-06 01:47:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `contact_number` int(11) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `address`, `contact`, `password`, `role`, `contact_number`, `profile_photo`, `created_at`) VALUES
(22, 'Bone, John Andrei R.', 'Bone@gmail.com', 'WalangHamo St, SPC', NULL, '$2y$10$Uawlf3RNFJoSKjqzLx4Sf.qoz2oYWskI3FMh2FDXYbk5AEmyjfaYK', 'user', 2147483647, 'uploads/user_22_1778003229.jpg', '2026-05-05 17:46:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking_history`
--
ALTER TABLE `booking_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `courts`
--
ALTER TABLE `courts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `downpayments`
--
ALTER TABLE `downpayments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `reservation_id` (`reservation_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payments_user` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_booking` (`court`,`reservation_date`,`time_slot`),
  ADD KEY `fk_reservations_user` (`user_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `booking_history`
--
ALTER TABLE `booking_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courts`
--
ALTER TABLE `courts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `downpayments`
--
ALTER TABLE `downpayments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_history`
--
ALTER TABLE `booking_history`
  ADD CONSTRAINT `booking_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `downpayments`
--
ALTER TABLE `downpayments`
  ADD CONSTRAINT `downpayments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `downpayments_ibfk_2` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_reservations_court` FOREIGN KEY (`court`) REFERENCES `courts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservations_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
