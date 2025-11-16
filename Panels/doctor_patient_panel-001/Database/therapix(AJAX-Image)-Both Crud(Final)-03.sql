-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 10, 2025 at 01:53 PM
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
  `phone_number` varchar(255) DEFAULT NULL,
  `users_id` int(11) DEFAULT NULL,
  `emergency_contact_name` varchar(100) NOT NULL,
  `emergency_contact_phone` varchar(20) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `email` varchar(255) NOT NULL,
  `age` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_profile_management`
--

INSERT INTO `patient_profile_management` (`first_name`, `last_name`, `date_of_birth`, `gender`, `address`, `city`, `phone_number`, `users_id`, `emergency_contact_name`, `emergency_contact_phone`, `relationship`, `created_at`, `updated_at`, `email`, `age`) VALUES
('ibrar', 'ibrar', '2025-09-25', 'Male', 'dsasaddsadsa', 'dsadsadsa', '123132132132', 5, 'sadasdsad', 'dsa', '123132132132', '2025-09-27 10:32:08', '2025-09-27 10:32:08', 'abdullahibrar1221@gmail.com', 29);

-- --------------------------------------------------------

--
-- Table structure for table `prescription_management`
--

CREATE TABLE `prescription_management` (
  `medName` varchar(255) NOT NULL,
  `dosage` varchar(100) NOT NULL,
  `frequency` varchar(100) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `patient_users_id` int(11) DEFAULT NULL,
  `Diagnosis_title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `Diagnostics` varchar(255) DEFAULT NULL,
  `bp` varchar(255) DEFAULT NULL,
  `hr` varchar(255) DEFAULT NULL,
  `temp` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription_management`
--

INSERT INTO `prescription_management` (`medName`, `dosage`, `frequency`, `duration`, `created_at`, `patient_users_id`, `Diagnosis_title`, `image`, `Diagnostics`, `bp`, `hr`, `temp`, `status`) VALUES
('klj', 'klj', 'klj', 'kjl', '2025-10-08 17:47:54', 2123, 'asd', '68e6a3ca20a8d7.56759031-5 side.jpg', 'ads', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 09:21:51', 2123, 'dsa', '68e77eaf5e36b6.43532167-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:12:32', 2123, 'fdsfdsfds', '68e78a908a6ba3.44952319-form.png', 'fdsfsd', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:12:45', 2123, 'dsa', '68e78a9d1c5001.10118644-form.png', 'adsdsa', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:13:09', 2123, 'dsa', '68e78ab512a377.91670431-form.png', 'dsadsa', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:13:46', 2123, 'adsasdsad', '68e78ada24f6f5.16358351-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:13:57', 2123, 'dsa', '68e78ae5d5db03.19272031-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:14:38', 2123, 'dasdsa', '68e78b0eed98a0.04887423-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:33:52', 2123, 'dsa', '68e78f907b8b31.21628894-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:34:14', 2123, 'dsa', '68e78fa6ae1692.35415259-form.png', 'submit value', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:36:25', 2123, 'dsa', '68e7902970c146.34762344-form.png', 'Submitted value', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:48:54', 2123, 'New teaser', '68e79316738c88.18947213-form.png', 'Second tesure', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:49:11', 2123, 'New teaser 2', '68e79327694124.76447202-form.png', 'Second tesure 2', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:49:43', 2123, 'dsa', '68e79347385443.31662724-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:50:03', 2123, 'dsa', '68e7935b4618c2.06676480-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:51:01', 2123, 'dsa', '68e79395d17335.44405472-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-09 10:51:28', 2123, 'dsa', '68e793b0c14c77.15807030-form.png', 'dsasad', '131214', '242424', '24', NULL),
('klj', 'klj', 'klj', 'kjl', '2025-10-10 10:13:19', 2123, 'dsa', '68e8dc3f870053.10572998-form.png', 'DSADSA', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prescription_management`
--
ALTER TABLE `prescription_management`
  ADD KEY `patient_users_id` (`patient_users_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
