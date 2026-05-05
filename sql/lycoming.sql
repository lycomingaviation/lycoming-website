-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 05, 2026 at 01:18 PM
-- Server version: 10.4.16-MariaDB
-- PHP Version: 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lycoming`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_academy`
--

CREATE TABLE `tbl_academy` (
  `id` int(11) NOT NULL,
  `school` varchar(255) NOT NULL,
  `percentage` varchar(255) NOT NULL,
  `passed-out-year` varchar(25) NOT NULL,
  `registerId` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_academy`
--

INSERT INTO `tbl_academy` (`id`, `school`, `percentage`, `passed-out-year`, `registerId`, `createdAt`, `updatedAt`) VALUES
(3, 'cbe', '200', '2025', 2, '2025-08-14 10:13:49', '2025-08-15 07:23:14'),
(5, 'EJRHB', '100', '2020', 4, '2025-08-17 03:59:36', '2025-08-17 03:59:36'),
(6, 'Green home school,Ganesh clg ', '80', '2020 ', 5, '2026-01-28 05:15:32', '2026-01-28 05:15:32'),
(7, 'Pachamuthu Matric Higher Secondary School', '65', '2022', 6, '2026-02-11 06:45:33', '2026-02-11 06:45:33'),
(8, 'VelammalVidhyashram ', '66.8', '2026', 7, '2026-02-13 08:31:51', '2026-02-13 08:31:51'),
(9, 'VelammalVidhyashram ', '66.8', '2026', 8, '2026-02-13 08:35:41', '2026-02-13 08:35:41');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phoneNumber` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `addressId` int(11) NOT NULL,
  `role` enum('Admin','Superadmin') NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `firstName`, `lastName`, `email`, `phoneNumber`, `password`, `addressId`, `role`, `createdAt`, `updatedAt`) VALUES
(1, 'Elamathi', '', '9025136685', '9988776655', '8MvcBBOhcUVmyCuCBEy++lAyVEZNN29iWFU3L3BheWd6MUR6UlE9PQ==', 1, 'Superadmin', '2024-09-11 03:44:57', '2024-09-11 03:44:57'),
(3, 'suriya', '', 'jayasuriya.p@zerame.com', '9988776644', 'OkJZVdj1Y5FDCYMvEXQ79DZOamQyQTlSaHEzZXlhNjRJK01iZmc9PQ==', 7, 'Admin', '2024-09-11 04:29:22', '2024-09-11 04:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact`
--

CREATE TABLE `tbl_contact` (
  `id` int(11) NOT NULL,
  `name` varchar(300) NOT NULL,
  `phoneNumber` varchar(13) NOT NULL,
  `email` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `createdDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updateedDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_contact`
--

INSERT INTO `tbl_contact` (`id`, `name`, `phoneNumber`, `email`, `message`, `createdDate`, `updateedDate`) VALUES
(2, 'murugan', '6379579484', 'muruga@gmail.com', 'heyy ', '2025-08-11 11:45:02', '2025-08-11 11:45:02'),
(3, 'murugaa', '7485475454', 'muruga@gmail.com', 'heyyy', '2025-08-11 16:02:57', '2025-08-11 16:02:57'),
(4, 'new', '7484647674', 'new@gmail.com', 'haii', '2025-08-13 12:48:16', '2025-08-13 12:48:16'),
(5, 'week', '8554752211', 'sakthivelg367@gmail.com', 'test', '2025-08-14 16:25:46', '2025-08-14 16:25:46'),
(6, 'week', '8554752211', 'sakthivelg367@gmail.com', 'text', '2025-08-17 03:58:13', '2025-08-17 03:58:13'),
(7, 'Mohammed ', '9123524986', 'isalaudhin000@hmail.com', 'Check ', '2026-01-28 05:23:09', '2026-01-28 05:23:09'),
(8, 'Mohammed ', '9123524986', 'isalaudhin000@hmail.com', 'Check ', '2026-01-28 05:23:22', '2026-01-28 05:23:22'),
(9, 'Mohammed ', '9123524986', 'isalaudhin000@hmail.com', 'Check ', '2026-01-28 05:23:36', '2026-01-28 05:23:36'),
(10, 'K.SREE SHANTH', '9443070636', 'sangeetha1901844@gmail.com', 'Watsup number please ', '2026-02-02 14:41:02', '2026-02-02 14:41:02'),
(11, 'Bala kumar ', '9042430639', 'nagarajnagaraj36907@gmail.com', 'I am currently studying in school Can I join your academy after the exam ', '2026-02-08 08:50:53', '2026-02-08 08:50:53'),
(12, 'Bala kumar ', '9042430639', 'nagarajnagaraj36907@gmail.com', 'I am currently studying in school Can I join your academy after the exam ', '2026-02-08 08:51:35', '2026-02-08 08:51:35'),
(13, 'Bala kumar ', '9042430639', 'nagarajnagaraj36907@gmail.com', 'I am currently studying in school Can I join your academy after the exam ', '2026-02-08 08:52:01', '2026-02-08 08:52:01'),
(14, 'Bala kumar ', '9042430639', 'nagarajnagaraj36907@gmail.com', 'I am currently studying in school Can I join your academy after the exam ', '2026-02-08 08:52:30', '2026-02-08 08:52:30'),
(15, 'Bala kumar.N', '9042430639', 'nagarajnagaraj36907@gmail.com', 'I am currently studying in school Can I join your academy after the exam ', '2026-02-08 08:53:04', '2026-02-08 08:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_event`
--

CREATE TABLE `tbl_event` (
  `id` int(11) NOT NULL,
  `eventName` varchar(255) NOT NULL,
  `uploadType` varchar(255) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_event`
--

INSERT INTO `tbl_event` (`id`, `eventName`, `uploadType`, `createdAt`, `updatedAt`) VALUES
(2, 'Jet Day', 'Youtube Video Link', '2025-08-13 15:20:57', '2025-08-13 15:35:47'),
(3, 'testing', 'Images', '2025-08-13 15:22:27', '2025-08-13 15:35:42');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(105) NOT NULL,
  `keyword` text NOT NULL,
  `eventid` int(11) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_gallery`
--

INSERT INTO `tbl_gallery` (`id`, `title`, `keyword`, `eventid`, `status`, `createdAt`, `updatedAt`) VALUES
(3, 'Images', '', 3, 'Active', '2025-08-14 06:29:20', '2025-08-14 08:50:33'),
(4, 'link', '', 2, 'Active', '2025-08-14 06:30:49', '2025-08-14 06:30:49'),
(6, 'test image', '', 3, 'Active', '2025-08-14 16:28:10', '2025-08-14 16:28:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery_attachement`
--

CREATE TABLE `tbl_gallery_attachement` (
  `id` int(11) NOT NULL,
  `galleryIdfk` int(11) NOT NULL,
  `imageName` varchar(105) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_gallery_attachement`
--

INSERT INTO `tbl_gallery_attachement` (`id`, `galleryIdfk`, `imageName`, `createdAt`, `updatedAt`) VALUES
(9, 3, '14-08-2025-689da3bb88562.webp', '2025-08-14 08:52:11', '2025-08-14 08:52:11'),
(10, 3, '14-08-2025-689da3bb91151.webp', '2025-08-14 08:52:11', '2025-08-14 08:52:11'),
(11, 3, '14-08-2025-689da3bb98fe9.webp', '2025-08-14 08:52:11', '2025-08-14 08:52:11'),
(12, 3, '14-08-2025-689da3bba329d.webp', '2025-08-14 08:52:11', '2025-08-14 08:52:11'),
(13, 3, '14-08-2025-689da3bbab0cf.webp', '2025-08-14 08:52:11', '2025-08-14 08:52:11'),
(14, 3, '14-08-2025-689da4055de06.webp', '2025-08-14 08:53:25', '2025-08-14 08:53:25'),
(15, 3, '14-08-2025-689da405646bd.webp', '2025-08-14 08:53:25', '2025-08-14 08:53:25'),
(16, 3, '14-08-2025-689da4056a2a2.webp', '2025-08-14 08:53:25', '2025-08-14 08:53:25'),
(17, 3, '14-08-2025-689da4056f73e.webp', '2025-08-14 08:53:25', '2025-08-14 08:53:25'),
(20, 3, '14-08-2025-689e11b02caf0.webp', '2025-08-14 16:41:20', '2025-08-14 16:41:20'),
(21, 6, '14-08-2025-689e11bf7db6a.webp', '2025-08-14 16:41:35', '2025-08-14 16:41:35'),
(23, 6, '14-08-2025-689e1251e5ecb.webp', '2025-08-14 16:44:01', '2025-08-14 16:44:01');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery_link`
--

CREATE TABLE `tbl_gallery_link` (
  `id` int(11) NOT NULL,
  `galleryId` int(11) NOT NULL,
  `link` text NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_gallery_link`
--

INSERT INTO `tbl_gallery_link` (`id`, `galleryId`, `link`, `createdAt`, `updatedAt`) VALUES
(12, 4, 'https://www.youtube.com/watch?v=d8uEdeMgikU', '2025-08-14 16:26:25', '2025-08-14 16:26:25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_register`
--

CREATE TABLE `tbl_register` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `fatherName` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `postalCode` varchar(25) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `placeOfBirth` varchar(255) NOT NULL,
  `citizenship` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `batch` varchar(255) NOT NULL,
  `signature` text NOT NULL,
  `date` text NOT NULL,
  `createdAt` timestamp NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_register`
--

INSERT INTO `tbl_register` (`id`, `name`, `fatherName`, `gender`, `address`, `city`, `state`, `postalCode`, `mobile`, `email`, `dob`, `placeOfBirth`, `citizenship`, `course`, `batch`, `signature`, `date`, `createdAt`, `updatedAt`) VALUES
(2, 'NEW1', 'NEW1', 'Female', 'SAVE1', 'SATHY1', 'TN1', '6736731', '8378378781', 'test1@gmail.com', '10/05/2002', 'sathy1', 'india1', 'Ground Staff', 'next-batch', '', '15/08/2025', '2025-08-13 15:36:54', '2025-08-15 07:23:14'),
(4, 'KJDFBJ', 'WEJHVB', 'male', 'text', 'WREJMHB', 'MJWHRB', '6374060133', '89657413234', 'sakthivelg367@gmail.com', '01/02/2002', 'JRHVB', 'ERJHB', 'cpl', 'current-batch', '', '12/08/2025', '2025-08-17 03:59:36', '2025-08-17 03:59:36'),
(5, 'Mohammed ', 'Sowkath ali ', 'male', '2-3masuthi complex omai mariyamman govil street,Omalur’s,Salem.', 'Salem', 'Tamilnadu', '636005', '9123524986', 'isalaudhin000@hmail.com', '21/10/1999', 'Omalur ', 'Indian', 'cpl', 'next-batch', '', '28/01/2026', '2026-01-28 05:15:32', '2026-01-28 05:15:32'),
(6, 'Yokesh S', 'Shankar M', 'male', '3/132,Pazhaiyur,Maravadi post\r\n', 'Dharamapuri', 'Tamil Nadu', '635205', '6369874003', 'megayokesh26@gmail.com', '09/01/2005', 'Dharmapuri ', 'Indian', 'cpl', 'next-batch', '', '1/5/2026', '2026-02-11 06:45:33', '2026-02-11 06:45:33'),
(7, 'RUPANE.S ', 'SHANMUGAM. K', 'male', 'Srp colony 8th street peravallur chennai 600082', 'Chennai', 'Tamilnadu', '600082', '9064043741', 'rupaneshanmugam@gmail.com', '14062008', 'Chennai', 'India', 'cpl', 'next-batch', '', '14062026', '2026-02-13 08:31:51', '2026-02-13 08:31:51'),
(8, 'Rupane Shanmugam', 'Shanmugam ', 'male', '8, Srp Colony 1st Main Road\r\n1/26', 'Chennai', 'Tamil Nadu', '600082', '08122073731', 'rupaneshanmugam@gmail.com', '14062008', 'Chennai ', 'India ', 'cpl', 'next-batch', '', '14062026', '2026-02-13 08:35:41', '2026-02-13 08:35:41');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seminar_registration`
--

CREATE TABLE `tbl_seminar_registration` (
  `id` int(11) NOT NULL,
  `name_capital` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `contact_number` varchar(50) NOT NULL,
  `location` varchar(255) NOT NULL,
  `in_12th` varchar(20) NOT NULL,
  `looking_for` varchar(100) NOT NULL,
  `cpl_knowledge_rating` tinyint(4) DEFAULT 0,
  `cabin_crew_knowledge_rating` tinyint(4) DEFAULT 0,
  `ground_staff_knowledge_rating` tinyint(4) DEFAULT 0,
  `why_participate` text DEFAULT NULL,
  `previous_experience` varchar(10) NOT NULL,
  `guest_relationship` varchar(50) NOT NULL,
  `how_know_event` varchar(255) NOT NULL,
  `attended_2024_event` varchar(10) NOT NULL,
  `razorpay_payment_id` varchar(100) NOT NULL,
  `razorpay_order_id` varchar(100) NOT NULL,
  `razorpay_signature` varchar(255) NOT NULL,
  `ticket_path` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `ticket_number` varchar(20) DEFAULT NULL,
  `entry_status` enum('not_arrived','arrived') DEFAULT 'not_arrived',
  `entry_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_seminar_registration`
--

INSERT INTO `tbl_seminar_registration` (`id`, `name_capital`, `email`, `qualification`, `contact_number`, `location`, `in_12th`, `looking_for`, `cpl_knowledge_rating`, `cabin_crew_knowledge_rating`, `ground_staff_knowledge_rating`, `why_participate`, `previous_experience`, `guest_relationship`, `how_know_event`, `attended_2024_event`, `razorpay_payment_id`, `razorpay_order_id`, `razorpay_signature`, `ticket_path`, `created_at`, `ticket_number`, `entry_status`, `entry_time`) VALUES
(1, 'Sakthivel', 'sakthivelg367@gmail.com', '10', '9025136685', 'Sathyamangalam', 'YES', 'COMPLETE CPL(PILOT) PROCESS', 1, 2, 1, 'nil', 'Yes', 'PARENTS', 'Youtube', 'Yes', 'pay_SI6OrQhEgVUI9Y', 'order_SI6OgTXVzZEaWq', 'a4fba9e8f5fdb9cfb987738ecb31b2268cfee91e0e9d709bb9e7b531fb75d50b', NULL, '2026-02-19 23:55:04', 'LY001', 'not_arrived', NULL),
(2, 'Elamathi', 'elamathiraj2001@gmail.com', '12', '9944016240', 'Sathyamangalam', 'YES', 'COMPLETE CPL(PILOT) PROCESS', 2, 2, 2, 'nil', 'Yes', 'PARENTS', 'Instagram', 'Yes', 'pay_SI6XGVfWUJuEyD', 'order_SI6X7mixATUk9m', '709cee6508bc5d528adffc381c5878afacb925ecc5f9e0fa0d3797de3f62e8a5', NULL, '2026-02-20 00:02:59', 'LY002', 'arrived', '2026-02-19 19:36:07'),
(3, 'Elamathi', 'elamathiraj2001@gmail.com', '10', '9988776655', 'sathy', 'YES', 'COMPLETE CPL(PILOT) PROCESS', 2, 1, 2, 'hi', 'Yes', 'PARENTS', 'Youtube', 'Yes', 'pay_SIl06BljAFmvqW', 'order_SIkztt1LJeNQqF', '826181c538f65ddc81b8c30809bc770acc9d2948b17efeae16e6bd789ee5fc5c', NULL, '2026-02-21 15:38:02', 'LY003', 'not_arrived', NULL),
(4, 'Elamathi', 'elamathiraj2001@gmail.com', '10', '9988776655', 'sathyww', 'YES', 'COMPLETE CPL(PILOT) PROCESS', 1, 1, 1, 'nmc', 'Yes', 'PARENTS', 'Instagram', 'Yes', 'pay_SIl4TKZwExHfe9', 'order_SIl3pBcRXUZzYe', '2827db44bbf72990c0def54ee8f2849373e7c576a00349a8b0d42a49485025a0', NULL, '2026-02-21 15:42:10', 'LY004', 'not_arrived', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonial`
--

CREATE TABLE `tbl_testimonial` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `role` varchar(105) NOT NULL,
  `description` text NOT NULL,
  `imageName` varchar(205) NOT NULL,
  `starCount` varchar(11) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_testimonial`
--

INSERT INTO `tbl_testimonial` (`id`, `name`, `role`, `description`, `imageName`, `starCount`, `gender`, `createdAt`, `updatedAt`) VALUES
(11, 'Aravindhan', 'student', 'My college provided a great learning environment with supportive faculty, good infrastructure, and ample opportunities for both academic and personal growth. It helped shape my skills, confidence, and', '18-08-2025-68a34e56f1f7d.webp', '', '', '2025-08-12 17:45:40', '2025-08-18 16:01:27'),
(12, 'Mukinthiya', 'student', 'I am pursuing BBA in Airline and Airport Management at Asset College. The seven-day orientation program was a well-planned and enriching experience. The highlight was the Queensland trip, which offere', '18-08-2025-68a34e08645b8.webp', '', '', '2025-08-12 17:46:00', '2025-08-18 16:00:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_academy`
--
ALTER TABLE `tbl_academy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tbl_admin_ibfk_1` (`addressId`);

--
-- Indexes for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_event`
--
ALTER TABLE `tbl_event`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_gallery_attachement`
--
ALTER TABLE `tbl_gallery_attachement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_gallery_link`
--
ALTER TABLE `tbl_gallery_link`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_register`
--
ALTER TABLE `tbl_register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seminar_registration`
--
ALTER TABLE `tbl_seminar_registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_testimonial`
--
ALTER TABLE `tbl_testimonial`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_academy`
--
ALTER TABLE `tbl_academy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_event`
--
ALTER TABLE `tbl_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_gallery_attachement`
--
ALTER TABLE `tbl_gallery_attachement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_gallery_link`
--
ALTER TABLE `tbl_gallery_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_register`
--
ALTER TABLE `tbl_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_seminar_registration`
--
ALTER TABLE `tbl_seminar_registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_testimonial`
--
ALTER TABLE `tbl_testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
