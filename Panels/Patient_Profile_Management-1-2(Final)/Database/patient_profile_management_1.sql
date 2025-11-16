-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 08:29 PM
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `patient_profile_management`
--
ALTER TABLE `patient_profile_management`
  ADD UNIQUE KEY `phone_number` (`phone_number`),
  ADD KEY `users_id` (`users_id`);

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
