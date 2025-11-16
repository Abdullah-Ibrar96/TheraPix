-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 08:00 AM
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
(19, 'akbar', 'ali', 'doctor221@gmail.com', '03158293460', '2025-09-06', 'Aliha', 'Psyio Therapy', 'pending', '2025-08-24 16:52:26');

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
(18, 'Abdullah Ibrar', 'Psychologists', '2025-08-01', 'Aha khan', '9 Pm to 6 Am', 'uploads/68ae87a7e9357-author-1.jpg', 'abdullahabrar39811@gmail.com', 'Clinical Psychologist');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(3, 'Dua', 'asdf@gmail.com', '$2y$10$bY2ewsJsNa.FLILu1fRVOuAOL.gCjna32TmJq5A5DjSw7lBXPQAsW', 'doctor', '2025-07-31 13:21:33'),
(6, 'Warisha', 'warisha@gmail.com', '$2y$10$Z07QrNLjQ6o5Wdx.DW9BF.CyQKq/tprwGBnmkrbmSbZx0eH1gUyaC', 'doctor', '2025-08-05 07:06:16'),
(7, 'Warisha01', 'xyz@gmail.com', '$2y$10$FngwBEhO4DTl71x0usHSc.wl0sZwtBU4fQBjwedkaCnlQrSEL5gg.', 'doctor', '2025-08-06 16:58:52'),
(10, 'Khadija', 'kha@gmail.com', '$2y$10$yqDXDNCdga9ELJtuC9OJQesGP.BS9M/XyMtlp.3agnSfSUHYYO5TO', 'user', '2025-08-14 06:08:24'),
(11, 'Qadeer', 'iwgui@gmail.com', '$2y$10$WqA0jGW6H3Rz2uu0A.JP8OaNRRXs5TS8wcBdIG2JDbtnFtsxSWbt6', '', '2025-08-14 06:09:33'),
(12, 'Danial', 'danial@mirza.com', '$2y$10$1DlOEASzhx3IULnH1rgsvufYZvJjPdVHZVBQL7c68zUsAeZZ9pmpC', 'admin', '2025-08-21 09:36:48'),
(13, 'Warisha', 'admin@labflow.com', '$2y$10$OL4wgUFH7PeDy6DkOpNpFON5DcTNEgXJtwTrR.V.mmx5sRgonAHNC', 'admin', '2025-08-21 09:39:15'),
(14, 'Ayesha', 'abc@gmail.com', '$2y$10$6.qbRz8QcBBR.kOLzkcqx.Xz4j534NOo73gr0U6CshHB.yMi4bmFm', 'doctor', '2025-08-21 09:39:38'),
(15, 'Iqra', 'iqra@gmail.com', '$2y$10$9s7zxJ4kzw5GrBkFALGo/OaqsDH8Q8j3Q1XqnO1o35hXKXpMwD4a6', 'admin', '2025-08-21 09:55:28'),
(16, 'Abdullah Ibrar', 'doctor221@gmail.com', '$2y$10$wUAZ8sGDdVsxbWAdyEBTZ.QmJFgH7t23Li.ZfACNTIJdyZ6InGvuu', 'user', '2025-08-23 16:04:15'),
(17, 'Abdullah Ibrar', 'abdullahabrar398@gmail.com', '$2y$10$vhOrbZAVDFoJ0SqULWqth.IwDjqNCk54jnGLuG71biaHh6dSZYcfK', 'admin', '2025-08-23 16:26:53'),
(18, 'Abdullah Ibrar', 'abdullahabrar39811@gmail.com', '$2y$10$7xuJ/u/jQ/VyhBwrVACtE.cWhCvlPYRgta/nK3o2zZq7eZFn2ksWW', 'doctor', '2025-08-24 07:07:18'),
(19, 'Aliha', 'Anwar@gmail.com', '$2y$10$o1rmzo2PGN0pQUqBfxde8eOQM/dyxuhf1SBl8BwqjP9IuNbm6tSZW', 'doctor', '2025-08-24 16:43:49'),
(20, 'Doctor5142', 'Doctor5142@gmail.com', '$2y$10$YyCWMitA8FGvWNB.oBO5Z.57MHlU3K5RhZ9ArBq6GE.PwgxUxx5PO', 'user', '2025-08-24 16:51:39');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
