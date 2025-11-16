-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 08:26 PM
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
-- Database: `therapix`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `therapist_name` varchar(100) DEFAULT NULL,
  `session_type` varchar(100) DEFAULT NULL,
  `status` enum('pending','approved','declined') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `first_name`, `last_name`, `email`, `phone`, `appointment_date`, `therapist_name`, `session_type`, `status`, `created_at`) VALUES
(5, 'ismail', 'ali', 'abcd112@gmail.com', '11111', '2025-07-25', 'Dr.Ahmed Khan', 'Hypnotherapist', 'pending', '2025-07-18 04:17:36'),
(6, 'Aliyaan', 'Khan', 'abc@gmail.com', '03142562345', '2025-08-01', 'Dr.Umer Farooq', 'Couples and Marriage Therapy', 'pending', '2025-07-29 18:44:29'),
(7, 'Aliyaan', 'Akram', 'abc@gmail.com', '03142562345', '2025-07-25', 'Dr.Amina Tariq', 'Couples and Marriage Therapy', 'pending', '2025-07-31 07:00:17'),
(8, 'Aliyaan', 'Khan7657', 'abc@gmail.com', '03142562345526', '2025-08-15', 'Dr.Umer Farooq', 'Couples and Marriage Therapy', 'pending', '2025-07-31 15:16:12');

-- --------------------------------------------------------

--
-- Table structure for table `contact_appointments`
--

CREATE TABLE `contact_appointments` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `service_required` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `appointment_type` varchar(50) NOT NULL,
  `referral_source` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_appointments`
--

INSERT INTO `contact_appointments` (`id`, `full_name`, `email`, `phone`, `service_required`, `message`, `appointment_type`, `referral_source`) VALUES
(1, 'Danish', 'abc@gmail.com', '03142562345', 'Therapy Session', 'kjbk.', 'Online', 'kjgb');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `reason` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `reason`, `message`, `created_at`) VALUES
(1, 'Warisha', 'abc@gmail.com', '03142562345', 'Billing Question', 'i have question about billing .......', '2025-07-31 13:59:28');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `subscribed_at`) VALUES
(1, 'ayeshasajan@gmail.com', '2025-07-31 15:29:14');

-- --------------------------------------------------------

--
-- Table structure for table `patient_profile_management`
--

CREATE TABLE `patient_profile_management` (
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `users_id` int(11) DEFAULT NULL,
  `emergency_contact_name` varchar(100) NOT NULL,
  `emergency_contact_phone` varchar(20) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_profile_management`
--

INSERT INTO `patient_profile_management` (`first_name`, `last_name`, `date_of_birth`, `gender`, `address`, `city`, `phone_number`, `users_id`, `emergency_contact_name`, `emergency_contact_phone`, `relationship`, `created_at`, `updated_at`, `email`) VALUES
('ibrar', 'ibrar', '0000-00-00', 'Female', '', '', '', 5, '', '', '', '2025-09-26 17:59:59', '2025-09-26 17:59:59', 'abdullahibrar1221@gmail.com'),
('ibrar', 'ibrar', '2025-09-27', 'Male', 'adssdadsa', 'dsadsdsa', '231321', 5, 'dsasdadsa', 'sdasaddsa', '3213232132', '2025-09-26 17:48:49', '2025-09-26 17:48:49', 'abdullahibrar1221@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(250) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `email`, `password`, `role`, `created_at`, `last_name`) VALUES
(5, 'abdullah', 'abdullahibrar1221@gmail.com', '$2y$10$Kr4qBXe8zzM8rqMCyujbdOoR8ff9tcoNZhqjKPIJG4ih8EBx3FrOW', 'user', '2025-09-26 16:02:21', 'ibrar');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_appointments`
--
ALTER TABLE `contact_appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `patient_profile_management`
--
ALTER TABLE `patient_profile_management`
  ADD UNIQUE KEY `phone_number` (`phone_number`),
  ADD KEY `users_id` (`users_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_appointments`
--
ALTER TABLE `contact_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `patient_profile_management`
--
ALTER TABLE `patient_profile_management`
  ADD CONSTRAINT `patient_profile_management_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
