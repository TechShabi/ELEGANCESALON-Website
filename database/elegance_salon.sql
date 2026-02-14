-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 14, 2026 at 08:59 AM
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
-- Database: `elegance_salon`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `stylist_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `status` enum('booked','cancelled','completed') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`, `created_at`) VALUES
(1, 'Hair Services', 1, '2026-02-09 18:26:07'),
(2, 'Skin & Beauty', 1, '2026-02-13 12:35:10'),
(3, 'Nails', 1, '2026-02-13 12:35:22'),
(4, 'Makeup', 1, '2026-02-13 12:35:35');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `preferences` text DEFAULT NULL,
  `visits` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `min_level` int(11) DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `category_id`, `quantity`, `min_level`, `supplier`, `cost`) VALUES
(1, 'Hair Cutting Scissors', 1, 20, 5, 'XYZ Supplier', 500.00),
(2, 'Hair Color Dye', 1, 30, 10, 'ABC Supplier', 200.00),
(4, 'Manicure Set', 3, 50, 15, 'DEF Supplier', 300.00),
(5, 'Pedicure Set', 3, 50, 15, 'GHI Supplier', 350.00),
(6, 'Facial Cleanser', 2, 25, 5, 'JKL Supplier', 400.00),
(7, 'Makeup Brushes', 4, 60, 10, 'MNO Supplier', 250.00),
(8, 'Hair Mask', 1, 15, 5, 'PQR Supplier', 500.00);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `type` enum('contact','feedback') DEFAULT NULL,
  `is_seen` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `received_amount` decimal(10,2) DEFAULT NULL,
  `remaining_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) DEFAULT NULL,
  `service_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `service_image`, `price`, `duration`, `created_at`) VALUES
(1, 'Haircut', 'assets/images/services/1771025002_hair_cut.jpg', 1500.00, 45, '2026-02-13 23:23:22'),
(2, 'Facial', 'assets/images/services/1771035311_facial.webp', 1200.00, 60, '2026-02-14 02:15:11'),
(3, 'Hair Coloring', 'assets/images/services/1771035354_hair_coloring.jpg', 2500.00, 90, '2026-02-14 02:15:54'),
(4, 'Manicure', 'assets/images/services/1771035428_manicure.jpg', 800.00, 30, '2026-02-14 02:17:08'),
(5, 'Pedicure', 'assets/images/services/1771035465_padicure.webp', 1000.00, 30, '2026-02-14 02:17:45'),
(6, 'Hair Spa Treatment', 'assets/images/services/1771035503_hair_spa.jpg', 2000.00, 60, '2026-02-14 02:18:23'),
(7, 'Hair Styling', 'assets/images/services/1771035542_hair_styling.jpeg', 1500.00, 45, '2026-02-14 02:19:02'),
(8, 'Party Makeup', 'assets/images/services/1771035621_party_makeup.png', 3500.00, 90, '2026-02-14 02:20:21'),
(9, 'Bridal Makeup', 'assets/images/services/1771035669_bridal_makeup.jpg', 5000.00, 120, '2026-02-14 02:21:09');

-- --------------------------------------------------------

--
-- Table structure for table `service_stylist`
--

CREATE TABLE `service_stylist` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `stylist_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_stylist`
--

INSERT INTO `service_stylist` (`id`, `service_id`, `stylist_id`) VALUES
(1, 1, 2),
(2, 2, 3),
(3, 9, 4),
(4, 5, 5),
(5, 3, 6),
(6, 4, 7),
(7, 7, 8),
(8, 9, 9),
(9, 6, 10),
(10, 1, 11),
(11, 4, 12),
(12, 6, 13),
(13, 8, 14),
(14, 4, 15),
(15, 9, 16),
(16, 2, 17),
(17, 3, 18),
(18, 9, 19),
(19, 4, 20),
(20, 6, 21),
(21, 2, 22);

-- --------------------------------------------------------

--
-- Table structure for table `staff_profiles`
--

CREATE TABLE `staff_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bio` text DEFAULT NULL,
  `experience` int(11) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `extra_skills` text NOT NULL,
  `profile_completed` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_profiles`
--

INSERT INTO `staff_profiles` (`id`, `user_id`, `bio`, `experience`, `profile_image`, `extra_skills`, `profile_completed`, `created_at`) VALUES
(1, 1, '', 0, 'user_1_1771047775.jpg', '', 1, '2026-02-14 05:41:10'),
(2, 2, 'Expert in Haircuts', 5, NULL, 'Haircut', 1, '2026-02-12 07:00:00'),
(3, 3, 'Specializes in Facial Treatments', 4, NULL, 'Facial', 1, '2026-02-12 07:00:00'),
(4, 4, 'Experienced in Bridal Makeup', 6, NULL, 'Bridal Makeup', 1, '2026-02-12 07:00:00'),
(5, 5, 'Professional in Pedicure', 3, NULL, 'Pedicure', 1, '2026-02-12 07:00:00'),
(6, 6, 'Master in Hair Coloring', 7, NULL, 'Hair Coloring', 1, '2026-02-12 07:00:00'),
(7, 7, 'Manicure & Pedicure Expert', 5, NULL, 'Manicure', 1, '2026-02-12 07:00:00'),
(8, 8, 'Specialized in Hair Styling', 4, NULL, 'Hair Styling', 1, '2026-02-12 07:00:00'),
(9, 9, 'Bridal Makeup and Party Makeup Specialist', 6, NULL, 'Bridal Makeup', 1, '2026-02-12 07:00:00'),
(10, 10, 'Hair Spa and Facial Specialist', 4, NULL, 'Hair Spa, Facial', 1, '2026-02-12 07:00:00'),
(11, 11, 'Haircut and Hair Coloring Professional', 5, NULL, 'Haircut, Hair Coloring', 1, '2026-02-12 07:00:00'),
(12, 12, 'Manicure and Pedicure Expert', 5, NULL, 'Manicure, Pedicure', 1, '2026-02-12 07:00:00'),
(13, 13, 'Expert in Hair Cutting and Hair Spa Treatments', 7, NULL, 'Haircut, Hair Spa', 1, '2026-02-12 07:00:00'),
(14, 14, 'Specializes in Party Makeup and Hair Styling', 5, NULL, 'Party Makeup, Hair Styling', 1, '2026-02-12 07:00:00'),
(15, 15, 'Pedicure and Manicure Specialist', 4, NULL, 'Pedicure, Manicure', 1, '2026-02-12 07:00:00'),
(16, 16, 'Bridal Makeup Expert', 5, NULL, 'Bridal Makeup', 1, '2026-02-12 07:00:00'),
(17, 17, 'Facial and Hair Spa Expert', 6, NULL, 'Facial, Hair Spa', 1, '2026-02-12 07:00:00'),
(18, 18, 'Expert in Hair Coloring and Hair Styling', 6, NULL, 'Hair Coloring, Hair Styling', 1, '2026-02-12 07:00:00'),
(19, 19, 'Specializes in Bridal Makeup and Hair Styling', 4, NULL, 'Bridal Makeup, Hair Styling', 1, '2026-02-12 07:00:00'),
(20, 20, 'Manicure and Pedicure Specialist', 5, NULL, 'Manicure, Pedicure', 1, '2026-02-12 07:00:00'),
(21, 21, 'Specializes in Haircut and Hair Spa Treatments', 7, NULL, 'Haircut, Hair Spa', 1, '2026-02-12 07:00:00'),
(22, 22, 'Facial and Pedicure Expert', 5, NULL, 'Facial, Pedicure', 1, '2026-02-12 07:00:00'),
(23, 23, 'Expert in Hair Coloring and Bridal Makeup', 6, '', '3,9', 1, '2026-02-14 06:52:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','receptionist','stylist') DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Muhammad Shaban', '03246582352', 'technicalshabi123@gmail.com', '$2y$10$vp5A2h0TZUtwAD2dMdc9cOQwfVxiXUo3T8G642ryrFs.q7FMriENu', 'admin', 1, '2026-01-29 09:28:52'),
(2, 'Sarah Khan', '0300XXXXXXX', 'sarah123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(3, 'Ali Raza', '0301XXXXXXX', 'ali123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(4, 'Ayesha Tariq', '0302XXXXXXX', 'ayesha123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(5, 'Ahmed Shah', '0303XXXXXXX', 'ahmed123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(6, 'Zainab Fatima', '0304XXXXXXX', 'zainab123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(7, 'Fariha Ali', '0305XXXXXXX', 'fariha123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(8, 'Hira Iqbal', '0306XXXXXXX', 'hira123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(9, 'Faizan Hussain', '0307XXXXXXX', 'faizan123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(10, 'Sarah Ali', '0308XXXXXXX', 'sarahali123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(11, 'Nadia Khan', '0309XXXXXXX', 'nadia123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(12, 'Shazia Bibi', '0310XXXXXXX', 'shazia123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(13, 'Kamran Ali', '0311XXXXXXX', 'kamran123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(14, 'Mehmood Ahmed', '0312XXXXXXX', 'mehmood123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(15, 'Samiha Ali', '0313XXXXXXX', 'samiha123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(16, 'Zain Ali', '0314XXXXXXX', 'zain123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(17, 'Fariha Akhtar', '0315XXXXXXX', 'farihaakhtar123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(18, 'Haroon Khan', '0316XXXXXXX', 'haroon123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(19, 'Nida Zafar', '0317XXXXXXX', 'nida123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(20, 'Imran Shah', '0318XXXXXXX', 'imran123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(21, 'Waseem Raza', '0319XXXXXXX', 'waseem123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(22, 'Salma Yousaf', '0320XXXXXXX', 'salma123@gmail.com', '$2y$10$abcdefghijk1234567890hashed', 'stylist', 1, '2026-02-12 07:00:00'),
(23, 'Raheel Shah', '0321XXXXXXX', 'raheel123@gmail.com', '$2y$10$25HmyBFk.NU8AauoffaqYuwSmaVRfF/ruuJk0UaDIOPs.ukBq1R8y', 'stylist', 1, '2026-02-14 06:05:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `stylist_id` (`stylist_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_category` (`category_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_stylist`
--
ALTER TABLE `service_stylist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `stylist_id` (`stylist_id`);

--
-- Indexes for table `staff_profiles`
--
ALTER TABLE `staff_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `service_stylist`
--
ALTER TABLE `service_stylist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `staff_profiles`
--
ALTER TABLE `staff_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`stylist_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_inventory_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `service_stylist`
--
ALTER TABLE `service_stylist`
  ADD CONSTRAINT `service_stylist_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  ADD CONSTRAINT `service_stylist_ibfk_2` FOREIGN KEY (`stylist_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `staff_profiles`
--
ALTER TABLE `staff_profiles`
  ADD CONSTRAINT `staff_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
