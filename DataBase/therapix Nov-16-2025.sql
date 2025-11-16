-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 09:08 AM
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
(8, 'Aliyaan', 'Khan7657', 'abc@gmail.com', '03142562345526', '2025-08-15', 'Dr.Umer Farooq', 'Couples and Marriage Therapy', 'pending', '2025-07-31 15:16:12'),
(9, 'Aliyaan', 'Akram', 'warhfi@gmail.com', '03142562345', '2025-08-30', 'Dr.Umer Farooq', 'CBT Therapy', 'pending', '2025-08-06 16:43:30'),
(10, 'Bushra', 'Anum', 'bcd@gmail.com', '03142562345526', '2025-08-07', 'Dr.Amina Tariq', 'EMDR Therapy', 'pending', '2025-08-06 16:51:57'),
(11, 'Aliyaan', 'Khan7657', 'ayeshasajan@gmail.com', '03142562345526', '2025-09-06', 'Dr.Umer Farooq', 'Couples and Marriage Therapy', 'pending', '2025-08-06 16:54:12'),
(12, 'Khadija', 'Akram', 'khi@gmail.com', '03142562345', '2025-08-29', 'Dr.Umer Farooq', 'Couples and Marriage Therapy', 'pending', '2025-08-06 16:56:53'),
(13, 'Bushra', 'Khan', 'asdf@gmail.com', '03142562345', '2025-08-09', 'Dr.Sana Javed', 'Couples and Marriage Therapy', 'pending', '2025-08-06 16:57:38'),
(14, 'abdullah', 'ibrar', 'doctor221@gmail.com', '03158293460', '2025-08-29', NULL, NULL, 'pending', '2025-08-23 18:38:40'),
(15, 'abdullah', 'ibrar', 'doctor221@gmail.com', '03158293460', '2025-09-03', NULL, NULL, 'pending', '2025-08-23 18:46:29'),
(16, 'abdullah', 'ibrar', 'doctor221@gmail.com', '03158293460', '2025-09-04', NULL, NULL, 'pending', '2025-08-23 18:47:42'),
(17, 'abdullahsaas', 'ibrarsaas', 'doctor221@gmail.com', '03158293460', '2025-09-06', 'Ayesha', 'Psyio Therapy', 'approved', '2025-08-23 18:50:59'),
(18, 'Ayesha', 'Bibi', 'abdullahabrar39811@gmail.com', '03158293460', '2025-09-04', 'Ayesha', 'Psyio Therapy', 'pending', '2025-08-24 16:11:12'),
(19, 'akbar', 'ali', 'doctor221@gmail.com', '03158293460', '2025-09-06', 'Aliha', 'Psyio Therapy', 'approved', '2025-08-24 16:52:26'),
(21, 'ayesha', 'noor', 'ayesha.noor01@yahoo.com', '0123456789', '2025-11-08', 'Ahmed Raza', 'Clinical Psychologist', 'pending', '2025-10-18 17:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `name`, `comment`, `rating`, `created_at`) VALUES
(2, 'Qadeer', 'This product is awesome!!!', 5, '2025-08-07 20:13:58');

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
(1, 'Danish', 'abc@gmail.com', '03142562345', 'Therapy Session', 'kjbk.', 'Online', 'kjgb'),
(2, 'Danish', 'abc@gmail.com', '03142562345', 'Other', 'uguhkj', 'Online', 'jhjgbjb'),
(3, 'Minza', 'abc@gmail.com', '03142562345', 'Other', 'uguhkj', 'Online', 'jhjgbjb'),
(4, 'Checking', 'chihih@gmail.com', '059717197091', 'Therapy Session', 'badgbekikehgiwoehgksjenblksdnblhiwehw\'oihg\'woihglksrbnkjdfbgiuerhgowiehgoiehnbjkvdsngoighwroihjf', 'Face to Face', 'hgekhdnighhwigiowvndegiqdiq negiwivhiwhr vgwhjgiohorihgoiwrhlghnlgwiohoihwgdlhvnldsbhv');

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
(1, 'Warisha', 'abc@gmail.com', '03142562345', 'Billing Question', 'i have question about billing .......', '2025-07-31 13:59:28'),
(2, 'Warisha', 'abc@gmail.com', '03142562345', 'Medical Concern', 'ighwogjnviworjnio', '2025-08-06 16:38:15');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `expertise` varchar(100) NOT NULL,
  `joining_date` date NOT NULL,
  `previous_hospitals` text DEFAULT NULL,
  `available_timings` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `sub_expertise` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `expertise`, `joining_date`, `previous_hospitals`, `available_timings`, `image_path`, `email`, `sub_expertise`) VALUES
(10, 'Khadija', 'Counsellors', '2025-06-11', 'Agha Khan', '2:00 PM to 8:00 PM (Daily)', 'uploads/68f11fc99da5a-2 side.jpg', 'kha@gmail.com', 'Counsellor (Adults)'),
(18, 'Abdullah Ibrar', 'Psychologists', '2025-08-01', 'Aha khan', '9 Pm to 6 Am', 'uploads/68ae87a7e9357-author-1.jpg', 'abdullahabrar39811@gmail.com', 'Clinical Psychologist'),
(21, 'Ahmed Raza', 'Psychologists', '2025-10-17', 'Agha Khan', '2:00 PM to 8:00 PM (Daily)', 'uploads/68f3ce708ebf2-images (1).jpg', 'ahmed.raza92@gmail.com', 'Clinical Psychologist');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `stock` int(11) DEFAULT 0,
  `status` enum('In Stock','Low Stock','Out of Stock','Discontinued') DEFAULT 'In Stock',
  `image` varchar(255) DEFAULT 'uploads/default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `description`, `price`, `discount`, `stock`, `status`, `image`) VALUES
(1, 'Abdullah Ibrar', 'hello', 12.00, 1.00, 7, 'In Stock', 'uploads/1756020947_props drilling Ai Overview.png'),
(2, 'Abdullah Ibrarsad', 'hellosda', 12.00, 1.00, 9, 'In Stock', 'uploads/1756021005_event event.taget JavaScript.png'),
(3, 'plug', 'ajlksaljdalj', 12.00, 3.00, 2, 'In Stock', 'uploads/1756023654_WhatsApp Image 2025-07-06 at 19.43.37_1e3ac78d.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_prescription`
--

CREATE TABLE `medicine_prescription` (
  `medicine_id` int(11) NOT NULL,
  `medName` varchar(255) DEFAULT NULL,
  `dosage` varchar(255) DEFAULT NULL,
  `frequency` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine_prescription`
--

INSERT INTO `medicine_prescription` (`medicine_id`, `medName`, `dosage`, `frequency`, `duration`, `created_at`) VALUES
(1, 'Paracetamol', '500mg', '1 tablet every 6 hours', '5 days', '2025-10-16'),
(2, 'Amoxicillin', '250mg', '1 capsule every 8 hours', '7 days', '2025-10-16'),
(3, 'Lisinopril', '10mg', '1 tablet daily', '30 days', '2025-10-16'),
(4, 'Ibuprofen', '200mg', '1 tablet every 8 hours as needed', '3 days', '2025-10-16'),
(5, 'Metformin', '500mg', '1 tablet twice daily', '60 days', '2025-10-16');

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
(1, 'ayeshasajan@gmail.com', '2025-07-31 15:29:14'),
(2, 'warhfi@gmail.com', '2025-08-03 07:58:02'),
(3, 'xyz@gmail.com', '2025-08-06 16:08:08'),
(4, 'asdf@gmail.com', '2025-08-09 14:36:55'),
(5, 'fuig@gmail.com', '2025-08-09 18:13:28'),
(11, 'asdhjbf@gmail.com', '2025-08-14 06:51:10');

-- --------------------------------------------------------

--
-- Table structure for table `our_gallery`
--

CREATE TABLE `our_gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `our_gallery`
--

INSERT INTO `our_gallery` (`id`, `image_path`, `caption`, `description`, `created_at`) VALUES
(3, 'uploads/68ac43b3f225d-Gallery222.jpg', NULL, '12345', '2025-08-25 11:06:27'),
(4, 'uploads/68ac4bd5756dc-Gallery222.jpg', NULL, 'dasdsadas', '2025-08-25 11:41:09'),
(5, 'uploads/68ac8c2800e98-author-1.jpg', 'dsadsa', 'sadsd', '2025-08-25 16:15:36'),
(6, 'uploads/68ac8dba39f3d-author-2.jpg', 'asdsadas', 'dasdsa', '2025-08-25 16:22:18'),
(7, 'uploads/68ac9391e936b-author-7.jpg', 'sdadsadas', 'dasdsa', '2025-08-25 16:47:13'),
(8, 'uploads/68ac94185f324-author-7.jpg', 'sdadsadas', 'dasdsa', '2025-08-25 16:49:28');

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
('ibrar', 'ibrar', '2025-09-25', 'Male', 'dsasaddsadsa', 'dsadsadsa', '123132132132', 5, 'sadasdsad', 'dsa', '123132132132', '2025-09-27 10:32:08', '2025-09-27 10:32:08', 'abdullahibrar1221@gmail.com', 29),
('ibrar', 'ibrar', '2025-09-25', 'Male', 'dsasaddsadsa', 'dsadsadsa', '123132132132', 5, 'sadasdsad', 'dsa', '123132132132', '2025-09-27 10:32:08', '2025-09-27 10:32:08', 'abdullahibrar1221@gmail.com', 29),
('Noor', 'Noor', '2021-02-19', 'Female', 'Shadman Town', 'Karachi', '231321', 22, '03123456789', 'Brother', '3213232132', '2025-10-19 08:59:42', '2025-10-19 08:59:42', 'ayesha.noor01@yahoo.com', 14);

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

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `category`) VALUES
(1, 'iPhone 15', 79900.00, 'Latest Apple smartphone', 'Mobile'),
(2, 'Samsung Galaxy S23', 69900.00, 'Android flagship phone', 'Mobile'),
(3, 'MacBook Air M2', 99900.00, 'Apple thin and light laptop', 'Laptop');

-- --------------------------------------------------------

--
-- Table structure for table `professions`
--

CREATE TABLE `professions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `sub_profession` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `professions`
--

INSERT INTO `professions` (`id`, `name`, `sub_profession`) VALUES
(10, 'Psychologists', 'Clinical Psychologist'),
(11, 'Counsellors', 'Counsellor (Adults)'),
(13, 'Couples and Marriage Counsellors', 'Couples Counsellor');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `status`) VALUES
(3, 'Dua', 'asdf@gmail.com', '$2y$10$bY2ewsJsNa.FLILu1fRVOuAOL.gCjna32TmJq5A5DjSw7lBXPQAsW', 'doctor', '2025-07-31 13:21:33', 'Disabled'),
(6, 'Warisha', 'warisha@gmail.com', '$2y$10$Z07QrNLjQ6o5Wdx.DW9BF.CyQKq/tprwGBnmkrbmSbZx0eH1gUyaC', 'doctor', '2025-08-05 07:06:16', 'Active'),
(7, 'Warisha01', 'xyz@gmail.com', '$2y$10$FngwBEhO4DTl71x0usHSc.wl0sZwtBU4fQBjwedkaCnlQrSEL5gg.', 'doctor', '2025-08-06 16:58:52', 'Active'),
(10, 'Khadija', 'kha@gmail.com', '$2y$10$yqDXDNCdga9ELJtuC9OJQesGP.BS9M/XyMtlp.3agnSfSUHYYO5TO', 'user', '2025-08-14 06:08:24', 'Disabled'),
(11, 'Qadeer', 'iwgui@gmail.com', '$2y$10$WqA0jGW6H3Rz2uu0A.JP8OaNRRXs5TS8wcBdIG2JDbtnFtsxSWbt6', '', '2025-08-14 06:09:33', 'Active'),
(12, 'Danial', 'danial@mirza.com', '$2y$10$1DlOEASzhx3IULnH1rgsvufYZvJjPdVHZVBQL7c68zUsAeZZ9pmpC', 'admin', '2025-08-21 09:36:48', 'Active'),
(13, 'Warisha', 'admin@labflow.com', '$2y$10$OL4wgUFH7PeDy6DkOpNpFON5DcTNEgXJtwTrR.V.mmx5sRgonAHNC', 'admin', '2025-08-21 09:39:15', 'Active'),
(14, 'Ayesha', 'abc@gmail.com', '$2y$10$6.qbRz8QcBBR.kOLzkcqx.Xz4j534NOo73gr0U6CshHB.yMi4bmFm', 'doctor', '2025-08-21 09:39:38', 'Active'),
(15, 'Iqra', 'iqra@gmail.com', '$2y$10$9s7zxJ4kzw5GrBkFALGo/OaqsDH8Q8j3Q1XqnO1o35hXKXpMwD4a6', 'admin', '2025-08-21 09:55:28', 'Active'),
(16, 'Abdullah Ibrar', 'doctor221@gmail.com', '$2y$10$wUAZ8sGDdVsxbWAdyEBTZ.QmJFgH7t23Li.ZfACNTIJdyZ6InGvuu', 'user', '2025-08-23 16:04:15', 'Active'),
(17, 'Abdullah Ibrar', 'abdullahabrar398@gmail.com', '$2y$10$vhOrbZAVDFoJ0SqULWqth.IwDjqNCk54jnGLuG71biaHh6dSZYcfK', 'admin', '2025-08-23 16:26:53', 'Active'),
(18, 'Abdullah Ibrar', 'abdullahabrar39811@gmail.com', '$2y$10$7xuJ/u/jQ/VyhBwrVACtE.cWhCvlPYRgta/nK3o2zZq7eZFn2ksWW', 'doctor', '2025-08-24 07:07:18', 'Active'),
(19, 'Aliha', 'Anwar@gmail.com', '$2y$10$o1rmzo2PGN0pQUqBfxde8eOQM/dyxuhf1SBl8BwqjP9IuNbm6tSZW', 'doctor', '2025-08-24 16:43:49', 'Active'),
(20, 'Doctor5142', 'Doctor5142@gmail.com', '$2y$10$YyCWMitA8FGvWNB.oBO5Z.57MHlU3K5RhZ9ArBq6GE.PwgxUxx5PO', 'user', '2025-08-24 16:51:39', 'Active'),
(21, 'Ahmed Raza', 'ahmed.raza92@gmail.com', '$2y$10$7R63M9M.dSAR7I/jklwh6Oe7n7/wUNK7ucmHkYbQw5ul5hhBYPkGi', 'doctor', '2025-10-18 17:23:24', 'Active'),
(22, 'Ayesha Noor', 'ayesha.noor01@yahoo.com', '$2y$10$fAPdH4SAEhq3vtGyswyF5O9TQm7eR5MplK0k7RPks.5zqqMp2DnB6', 'user', '2025-10-18 17:23:55', 'Active'),
(23, 'Bilal Khan', 'bilal.khan.pk@hotmail.com', '$2y$10$B0Gv91fOVpMQQVNz6TYXsu3efG4SfKqgtjhHu1yo.N1QkojUhjMi.', 'user', '2025-10-18 17:24:13', 'Active'),
(24, 'Sana Malik', 'sana.malik07@gmail.com', '$2y$10$.lxOTzfzH2s4BrYQ1kxIc.9RqTJyp5gtG4lZth4/s8oF7oNkuJkYK', 'user', '2025-10-18 17:24:32', 'Disabled'),
(25, 'Danish Mehmood', 'danish.mehmood.pk@outlook.com', '$2y$10$jEz8nQJFBdyBCiaw3UUpieRn3WZ8IDJK96mZqvcgZoO7HBbyu4Suy', 'admin', '2025-10-18 17:25:43', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `vision_of_wellness`
--

CREATE TABLE `vision_of_wellness` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vision_of_wellness`
--

INSERT INTO `vision_of_wellness` (`id`, `image_path`, `description`, `created_at`) VALUES
(1, 'uploads/68ac94fde260e-author-6.jpg', 'iyiuuiy', '2025-08-25 16:53:17'),
(2, 'uploads/68ac9667ed678-author-3.jpg', 'hger', '2025-08-25 16:59:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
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
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medicine_prescription`
--
ALTER TABLE `medicine_prescription`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `our_gallery`
--
ALTER TABLE `our_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescription_management`
--
ALTER TABLE `prescription_management`
  ADD KEY `patient_users_id` (`patient_users_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `professions`
--
ALTER TABLE `professions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vision_of_wellness`
--
ALTER TABLE `vision_of_wellness`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_appointments`
--
ALTER TABLE `contact_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `our_gallery`
--
ALTER TABLE `our_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `professions`
--
ALTER TABLE `professions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `vision_of_wellness`
--
ALTER TABLE `vision_of_wellness`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
