-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2026 at 04:36 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mydatabase`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `people` int(11) DEFAULT NULL,
  `status` enum('confirmed','waiting') DEFAULT 'confirmed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `booking_date`, `booking_time`, `people`, `status`, `created_at`) VALUES
(4, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '19:07:00', 5, 'confirmed', '2025-11-22 13:34:20'),
(5, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '13:50:00', 5, 'confirmed', '2025-12-02 17:20:22'),
(6, 'Ranjit singh ', 'mcse.jeet@hotmail.com', '2025-12-24', '22:22:00', 20, 'confirmed', '2025-12-24 08:45:28'),
(7, 'riya', 'sharmaayesha9015@gmail.com', '2025-12-30', '18:16:00', 5, 'confirmed', '2025-12-24 08:46:14'),
(8, 'admin', 'mcse.jeet@hotmail.com', '2025-12-23', '22:22:00', 14, 'confirmed', '2025-12-24 08:52:49'),
(9, 'kavya', 'sharmaayesha9015@gmail.com', '2025-12-31', '18:23:00', 5, 'confirmed', '2025-12-24 08:53:16'),
(10, 'kavya', 'sharmaayesha9015@gmail.com', '2025-12-31', '18:23:00', 5, 'confirmed', '2025-12-24 08:54:14'),
(11, 'kavya', 'sharmaayesha9015@gmail.com', '2025-12-31', '18:23:00', 5, 'confirmed', '2025-12-24 08:54:25'),
(12, 'kavya', 'sharmaayesha9015@gmail.com', '2025-12-31', '18:23:00', 1, 'confirmed', '2025-12-24 08:54:47'),
(13, 'admin', 'mcse.jeet@hotmail.com', '2025-12-23', '22:22:00', 14, 'confirmed', '2025-12-24 08:54:57'),
(14, 'mom', 'sharmaayesha9015@gmail.com', '2025-12-26', '16:25:00', 3, 'confirmed', '2025-12-24 08:55:45'),
(15, 'mom', 'sharmaayesha9015@gmail.com', '2025-12-26', '16:25:00', 3, 'confirmed', '2025-12-24 08:56:02'),
(16, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '21:08:00', 5, 'confirmed', '2025-12-24 12:38:56'),
(17, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '18:59:00', 5, 'confirmed', '2025-12-24 13:29:11'),
(18, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '23:33:00', 5, 'confirmed', '2025-12-27 17:03:15'),
(19, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '14:03:00', 5, 'confirmed', '2025-12-29 07:34:34'),
(20, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '03:33:00', 5, 'confirmed', '2025-12-30 06:03:37'),
(21, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '15:08:00', 5, 'confirmed', '2025-12-30 07:38:48'),
(22, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '15:08:00', 5, 'confirmed', '2025-12-30 07:50:35'),
(23, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '15:08:00', 3, 'confirmed', '2025-12-30 07:50:53'),
(24, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '15:08:00', 7, 'waiting', '2025-12-30 07:51:03'),
(25, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '18:37:00', 5, 'waiting', '2025-12-30 09:07:42'),
(26, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '16:56:00', 5, 'waiting', '2026-07-23 11:22:49'),
(27, 'riya', 'sharmaayesha9015@gmail.com', '2025-11-29', '17:13:00', 5, 'waiting', '2026-07-23 11:41:57'),
(28, 'riya', 'sharmaayesha9015@gmail.com', '2026-07-17', '22:40:00', 5, 'waiting', '2026-07-23 12:08:26'),
(29, 'riya', 'riyashrma04@gmail.com', '2026-06-30', '21:07:00', 2, 'waiting', '2026-07-23 12:34:29');

-- --------------------------------------------------------

--
-- Table structure for table `giftcards`
--

CREATE TABLE `giftcards` (
  `id` int(11) NOT NULL,
  `recipient_name` varchar(150) DEFAULT NULL,
  `recipient_email` varchar(150) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `giftcards`
--

INSERT INTO `giftcards` (`id`, `recipient_name`, `recipient_email`, `amount`, `message`, `created_at`) VALUES
(3, 'riya', 'sharmaayesha9015@gmail.com', 100.00, 'mnbhgh', '2025-11-22 13:34:30'),
(4, 'riya', 'sharmaayesha9015@gmail.com', 100.00, 'nldn', '2025-12-02 17:20:30'),
(5, 'riya', 'sharmaayesha9015@gmail.com', 100.00, 'perfect', '2025-12-24 12:39:11'),
(6, 'kamal', 'cricketerdream777@gmail.com', 100.00, 'thnku', '2025-12-24 13:30:00'),
(7, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'sas', '2025-12-27 18:50:20'),
(8, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'fgf', '2025-12-29 07:34:44'),
(9, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'thnku', '2025-12-30 07:52:32'),
(10, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'axZ', '2026-07-18 15:45:21'),
(11, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'wdsa', '2026-07-23 11:42:06'),
(12, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'wdsd', '2026-07-23 11:57:16'),
(13, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'qsa', '2026-07-23 12:09:18'),
(14, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'perfect', '2026-07-23 12:31:47'),
(15, 'riya', 'sharmaayesha9015@gmail.com', 111.00, 'perfect', '2026-07-23 12:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `review`, `created_at`) VALUES
(4, 'kamal', 'hjgj', '2025-11-22 13:34:55'),
(5, 'kamal', 'perfect', '2025-12-02 17:20:39'),
(6, 'kamal', 'perfect', '2025-12-24 12:39:22'),
(7, 'riya', 'good', '2025-12-24 13:30:58'),
(8, '3igdi', 'kjsd', '2025-12-27 18:50:09'),
(9, '3igdi', 'dsfsf', '2025-12-29 07:34:56'),
(10, 'riya', 'perfect', '2025-12-30 06:02:19'),
(11, 'riya', 'perfect', '2025-12-30 07:53:03'),
(12, 'wsqa', 'qswS', '2026-07-23 11:42:20'),
(13, 'wsqa', 'a', '2026-07-23 11:45:54'),
(14, '3igdi', 'perfect', '2026-07-23 11:57:03'),
(15, '3igdi', 'perfect', '2026-07-23 11:57:07'),
(16, '3igdiazazass', 'as', '2026-07-23 12:08:43'),
(17, 'riya', 'perfect', '2026-07-23 12:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','partner','employee') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `linked_partner_id` int(11) DEFAULT NULL,
  `linked_employee_id` int(11) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `giftcards`
--
ALTER TABLE `giftcards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `giftcards`
--
ALTER TABLE `giftcards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
