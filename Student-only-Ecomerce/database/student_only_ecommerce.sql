-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2025 at 07:47 AM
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
-- Database: `student_only_ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `Appointment_id` int(11) NOT NULL,
  `Doctor_id` int(11) NOT NULL,
  `Patient_id` int(11) NOT NULL,
  `Date` date NOT NULL,
  `time` time NOT NULL,
  `Status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`Appointment_id`, `Doctor_id`, `Patient_id`, `Date`, `time`, `Status`, `created_at`) VALUES
(10, 1, 1, '2025-03-13', '13:00:00', 'pending', '2025-03-11 07:30:13');

-- --------------------------------------------------------

--
-- Table structure for table `calendar`
--

CREATE TABLE `calendar` (
  `Calendar_id` int(11) NOT NULL,
  `Doctor_id` int(11) NOT NULL,
  `Status` enum('available','booked','blocked','holiday') NOT NULL,
  `date` date NOT NULL,
  `start_time` time DEFAULT '09:00:00',
  `end_time` time DEFAULT '17:00:00',
  `Description` text DEFAULT NULL,
  `max_appointments` int(11) DEFAULT 50,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calendar`
--

INSERT INTO `calendar` (`Calendar_id`, `Doctor_id`, `Status`, `date`, `start_time`, `end_time`, `Description`, `max_appointments`, `created_at`) VALUES
(95, 1, 'available', '2025-04-09', '09:00:00', '17:00:00', 'Regular working hours', 50, '2025-03-05 09:55:23'),
(96, 1, 'available', '2025-04-10', '09:00:00', '17:00:00', 'Regular working hours', 50, '2025-03-05 09:55:23'),
(97, 1, 'available', '2025-04-11', '09:00:00', '17:00:00', 'Regular working hours', 50, '2025-03-05 09:55:23'),
(101, 1, 'available', '2025-03-13', '09:00:00', '17:00:00', '', 50, '2025-03-11 07:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `clinic_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `specialization`, `license_number`, `clinic_address`) VALUES
(1, 7, NULL, NULL, NULL),
(2, 10, 'MBBS,MD', '4SD2589', 'Mangalore'),
(3, 11, 'MD,MBBS', '9879861654', 'Kankanadi'),
(4, 2, 'MBBS,MD', '4SD2589', 'Mangalore'),
(5, 2, 'MBBS,MD', '4SD2589', 'Mangalore');

-- --------------------------------------------------------

--
-- Table structure for table `lab_reports`
--

CREATE TABLE `lab_reports` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `report_title` varchar(200) DEFAULT NULL,
  `report_content` text DEFAULT NULL,
  `report_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_reports`
--

INSERT INTO `lab_reports` (`id`, `patient_id`, `doctor_id`, `report_title`, `report_content`, `report_file`, `created_at`, `file_path`) VALUES
(3, 2, 7, 'fdasf', 'fadsf', NULL, '2025-02-28 06:17:09', 'uploads/reports/report_67c154e5d2575.pdf'),
(4, 2, 7, 'Boold Test', 'Test was normal take rest', NULL, '2025-02-28 06:18:30', 'uploads/reports/report_67c155362928c.pdf'),
(5, 9, 10, 'vbzx', 'vbb', NULL, '2025-03-04 06:02:25', 'uploads/reports/report_67c697717d815.pdf'),
(6, 9, 7, 'blood Test', 'result is normal', NULL, '2025-03-11 09:31:39', 'uploads/reports/report_67d002fb558f9.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_direct_buy` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`, `payment_method`, `payment_status`, `created_at`, `is_direct_buy`) VALUES
(21, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:25:21', 0),
(22, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:27:27', 0),
(23, 2, 1414.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:30:45', 0),
(24, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:32:10', 0),
(25, 2, 202.00, 'processing', 'fsgs', 'credit_card', 'paid', '2025-02-27 09:38:51', 0),
(26, 8, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:47:46', 0),
(27, 8, 404.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:47:57', 0),
(28, 8, 404.00, 'processing', 'fgds', 'paypal', 'paid', '2025-02-27 09:49:45', 0),
(29, 2, 1010.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:50:43', 0),
(30, 2, 1010.00, 'pending', NULL, NULL, 'pending', '2025-02-27 09:51:05', 0),
(31, 2, 1010.00, 'processing', 'asfadf', 'paypal', 'paid', '2025-02-27 09:51:10', 0),
(32, 2, 1212.00, 'completed', 'mangalore', 'paypal', 'paid', '2025-02-27 09:55:56', 0),
(33, 2, 202.00, 'processing', 'dsfasffadsfas', 'credit_card', 'paid', '2025-02-27 09:56:18', 0),
(34, 2, 1414.00, 'processing', 'garg', 'credit_card', 'paid', '2025-02-27 10:25:15', 0),
(35, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:02:29', 0),
(36, 7, 202.00, 'completed', 'gsfg', 'credit_card', 'paid', '2025-02-27 11:03:36', 0),
(37, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:16:29', 0),
(38, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:16:34', 0),
(39, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:16:46', 0),
(40, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:16:55', 0),
(41, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:16:59', 0),
(42, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:17:03', 0),
(43, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:17:58', 0),
(44, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:18:16', 0),
(45, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:18:28', 0),
(46, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:18:31', 0),
(47, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:19:51', 0),
(48, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:20:46', 0),
(49, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:20:51', 0),
(50, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:20:53', 0),
(51, 2, 606.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:21:05', 0),
(52, 2, 606.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:21:23', 0),
(53, 2, 606.00, 'completed', 'gfsg', 'paypal', 'paid', '2025-02-27 11:21:30', 0),
(54, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:22:06', 0),
(55, 2, 20.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:22:11', 0),
(56, 2, 444.00, 'processing', 'fgsdgsd', 'credit_card', 'paid', '2025-02-27 11:24:08', 0),
(57, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:25:46', 0),
(58, 2, 20.00, 'processing', 'dsafa', 'credit_card', 'paid', '2025-02-27 11:27:52', 0),
(59, 2, 1030.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:29:50', 0),
(60, 2, 1030.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:30:08', 0),
(61, 2, 1030.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:30:12', 0),
(62, 2, 20.00, 'completed', 'gfgsfgsg', 'credit_card', 'paid', '2025-02-27 11:30:24', 0),
(63, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:31:39', 0),
(64, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:32:04', 0),
(65, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:32:09', 0),
(66, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:32:29', 0),
(67, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:32:36', 0),
(68, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:34:00', 0),
(69, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:34:07', 0),
(70, 2, 20.00, 'processing', 'ffds', 'credit_card', 'paid', '2025-02-27 11:34:19', 0),
(71, 2, 222.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:34:52', 0),
(72, 2, 424.00, 'processing', 'gfsdgsgfs', 'credit_card', 'paid', '2025-02-27 11:36:11', 0),
(73, 2, 20.00, 'processing', 'gfhh', 'credit_card', 'paid', '2025-02-27 11:37:15', 0),
(74, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:38:06', 0),
(75, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-02-27 11:38:21', 0),
(76, 2, 404.00, 'processing', 'fas', 'credit_card', 'paid', '2025-02-28 06:30:15', 0),
(77, 2, 202.00, 'completed', 'vvcb', 'credit_card', 'paid', '2025-03-04 08:45:15', 0),
(78, 2, 202.00, 'processing', 'fsgsfg', 'paypal', 'paid', '2025-03-04 08:53:24', 0),
(79, 2, 202.00, 'completed', 'fsfgsfg', 'credit_card', 'paid', '2025-03-04 08:55:19', 0),
(80, 2, 202.00, 'processing', 'vzvz', 'paypal', 'paid', '2025-03-04 08:56:44', 0),
(81, 2, 202.00, 'processing', 'fdsg', 'paypal', 'paid', '2025-03-04 08:57:38', 0),
(82, 2, 20.00, 'processing', 'vzvv', 'credit_card', 'paid', '2025-03-04 08:58:58', 0),
(83, 2, 202.00, 'completed', 'fdasf', 'paypal', 'paid', '2025-03-04 09:09:52', 0),
(84, 2, 202.00, 'processing', 'gfsdgsgsfg', 'paypal', 'paid', '2025-03-04 09:12:27', 0),
(85, 2, 202.00, 'processing', 'vfgafgagagf', 'cod', 'pending', '2025-03-04 09:13:10', 0),
(86, 2, 202.00, 'pending', NULL, NULL, 'pending', '2025-03-04 09:17:19', 0),
(87, 2, 202.00, 'processing', 'fgd', 'credit_card', 'paid', '2025-03-04 09:17:29', 0),
(88, 2, 202.00, 'processing', 'vzxvzv', 'credit_card', 'paid', '2025-03-04 09:18:00', 0),
(89, 2, 404.00, 'processing', 'vsad', 'credit_card', 'paid', '2025-03-04 09:30:07', 0),
(90, 2, 202.00, 'completed', 'hfljfdla', 'paypal', 'paid', '2025-03-04 09:33:48', 1),
(91, 2, 20.00, 'processing', 'jgguit', 'credit_card', 'paid', '2025-03-04 11:20:34', 1),
(92, 7, 5.00, 'pending', NULL, NULL, 'pending', '2025-03-07 05:28:27', 1),
(93, 2, 242.00, 'pending', NULL, NULL, 'pending', '2025-03-13 05:29:58', 0),
(94, 2, 20.00, 'processing', 'dasfas', 'paypal', 'paid', '2025-03-13 05:31:38', 0),
(95, 2, 20.00, 'processing', 'terwy', 'paypal', 'paid', '2025-03-13 05:32:57', 1),
(96, 2, 424.00, 'processing', 'fsgdfg', 'paypal', 'paid', '2025-03-13 05:33:41', 0),
(97, 8, 5.00, 'processing', 'saf', 'cod', 'pending', '2025-03-13 05:37:37', 1),
(98, 8, 20.00, 'processing', 'sgsdfg', 'credit_card', 'paid', '2025-03-13 05:38:57', 1),
(99, 2, 20.00, 'processing', 'vbfghs', 'credit_card', 'paid', '2025-03-13 05:39:34', 1),
(100, 2, 40.00, 'processing', 'ghjjgj', 'credit_card', 'paid', '2025-03-13 05:40:07', 0),
(101, 2, 5.00, 'processing', 'fddsadafs', 'paypal', 'paid', '2025-03-18 05:15:07', 1),
(102, 2, 202.00, 'processing', 'safasdf', 'credit_card', 'paid', '2025-03-18 05:15:58', 1),
(105, 2, 5.00, 'processing', 'fgfg', 'paypal', 'paid', '2025-03-18 09:50:41', 1),
(106, 2, 15.00, 'processing', 'fdg', 'credit_card', 'paid', '2025-03-18 11:04:34', 0);

-- --------------------------------------------------------

--
-- Stand-in structure for view `order_details`
-- (See below for the actual view)
--
CREATE TABLE `order_details` (
`order_id` int(11)
,`order_date` timestamp
,`customer_name` varchar(100)
,`customer_email` varchar(100)
,`total_amount` decimal(10,2)
,`order_status` enum('pending','processing','completed','cancelled')
,`payment_status` enum('pending','paid','failed')
,`shipping_address` text
,`payment_method` varchar(50)
,`products` mediumtext
,`quantities` mediumtext
,`prices` mediumtext
);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(21, 21, 13, 1, 202.00),
(22, 22, 13, 1, 202.00),
(23, 23, 12, 4, 202.00),
(24, 23, 13, 1, 202.00),
(25, 23, 15, 2, 202.00),
(26, 24, 13, 1, 202.00),
(27, 25, 12, 1, 202.00),
(28, 26, 12, 1, 202.00),
(29, 27, 12, 2, 202.00),
(30, 28, 12, 2, 202.00),
(31, 29, 12, 1, 202.00),
(32, 29, 15, 4, 202.00),
(33, 30, 12, 1, 202.00),
(34, 30, 15, 4, 202.00),
(35, 31, 12, 1, 202.00),
(36, 31, 15, 4, 202.00),
(37, 32, 12, 1, 202.00),
(38, 32, 15, 5, 202.00),
(39, 33, 13, 1, 202.00),
(40, 34, 15, 4, 202.00),
(41, 34, 12, 3, 202.00),
(42, 35, 12, 1, 202.00),
(43, 36, 13, 1, 202.00),
(44, 37, 16, 1, 20.00),
(45, 38, 16, 1, 20.00),
(46, 39, 16, 1, 20.00),
(47, 40, 16, 1, 20.00),
(48, 41, 16, 1, 20.00),
(49, 42, 15, 1, 202.00),
(50, 43, 15, 1, 202.00),
(51, 44, 15, 1, 202.00),
(52, 45, 15, 1, 202.00),
(53, 46, 15, 1, 202.00),
(54, 47, 15, 1, 202.00),
(55, 48, 15, 1, 202.00),
(56, 49, 15, 1, 202.00),
(57, 50, 15, 1, 202.00),
(58, 51, 15, 3, 202.00),
(59, 52, 15, 3, 202.00),
(60, 53, 15, 3, 202.00),
(61, 54, 16, 1, 20.00),
(62, 55, 17, 1, 20.00),
(63, 56, 17, 2, 20.00),
(64, 56, 15, 1, 202.00),
(65, 56, 11, 1, 202.00),
(66, 57, 12, 1, 202.00),
(67, 58, 16, 1, 20.00),
(68, 59, 17, 1, 20.00),
(69, 59, 12, 4, 202.00),
(70, 59, 13, 1, 202.00),
(71, 60, 17, 1, 20.00),
(72, 60, 12, 4, 202.00),
(73, 60, 13, 1, 202.00),
(74, 61, 17, 1, 20.00),
(75, 61, 12, 4, 202.00),
(76, 61, 13, 1, 202.00),
(77, 62, 16, 1, 20.00),
(78, 63, 16, 1, 20.00),
(79, 63, 15, 1, 202.00),
(80, 64, 16, 1, 20.00),
(81, 64, 15, 1, 202.00),
(82, 65, 16, 1, 20.00),
(83, 65, 15, 1, 202.00),
(84, 66, 16, 1, 20.00),
(85, 66, 15, 1, 202.00),
(86, 67, 16, 1, 20.00),
(87, 67, 15, 1, 202.00),
(88, 68, 16, 1, 20.00),
(89, 68, 15, 1, 202.00),
(90, 69, 16, 1, 20.00),
(91, 69, 15, 1, 202.00),
(92, 70, 16, 1, 20.00),
(93, 71, 17, 1, 20.00),
(94, 71, 11, 1, 202.00),
(95, 72, 17, 1, 20.00),
(96, 72, 11, 2, 202.00),
(97, 73, 16, 1, 20.00),
(98, 74, 13, 1, 202.00),
(99, 75, 12, 1, 202.00),
(100, 76, 13, 1, 202.00),
(101, 76, 12, 1, 202.00),
(102, 77, 12, 1, 202.00),
(103, 78, 15, 1, 202.00),
(104, 79, 11, 1, 202.00),
(105, 80, 15, 1, 202.00),
(106, 81, 15, 1, 202.00),
(107, 82, 16, 1, 20.00),
(108, 83, 15, 1, 202.00),
(109, 84, 12, 1, 202.00),
(110, 85, 12, 1, 202.00),
(111, 86, 15, 1, 202.00),
(112, 87, 15, 1, 202.00),
(113, 88, 11, 1, 202.00),
(114, 89, 15, 2, 202.00),
(115, 90, 11, 1, 202.00),
(116, 91, 17, 1, 20.00),
(117, 92, 18, 1, 5.00),
(118, 93, 16, 1, 20.00),
(119, 93, 15, 1, 202.00),
(120, 93, 17, 1, 20.00),
(121, 94, 17, 1, 20.00),
(122, 95, 17, 1, 20.00),
(123, 96, 16, 1, 20.00),
(124, 96, 12, 2, 202.00),
(125, 97, 18, 1, 5.00),
(126, 98, 17, 1, 20.00),
(127, 99, 17, 1, 20.00),
(128, 100, 17, 1, 20.00),
(129, 100, 16, 1, 20.00),
(130, 101, 18, 1, 5.00),
(131, 102, 11, 1, 202.00),
(132, 105, 18, 1, 5.00),
(133, 106, 18, 3, 5.00);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `medical_history` text DEFAULT NULL,
  `insurance_details` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `medical_history`, `insurance_details`) VALUES
(1, 2, '', ''),
(2, 9, 'dsf', 'adsf');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `status`) VALUES
(11, 4, 'bandage', 'gfsdg', 202.00, 492, 'uploads/products/product_67bdb5a34937a.jpg', 1),
(12, 4, 'bandage', 'used to treat the wounds', 202.00, 484, 'uploads/products/product_67bff6e4a1e32.jpg', 1),
(13, 4, 'bandage', 'used to treat the wounds', 202.00, 497, 'uploads/products/product_67bffecebcf1e.png', 1),
(15, 15, 'bandage', 'vdsa', 202.00, 474, 'uploads/products/product_67c01d9ae4891.png', 1),
(16, 2, 'syrup', 'used for colds', 20.00, 198, 'uploads/products/product_67c04922ae2d6.png', 1),
(17, 2, 'syrup', 'used for colds', 20.00, 200, 'uploads/products/product_67c04ac981918.png', 1),
(18, 2, 'bandages', 'fasfda', 5.00, 20, 'uploads/products/product_67c6c9c55a988.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `description`, `status`) VALUES
(2, 'Medical Supplies', 'Medical equipment and supplies', 1),
(4, 'First Aid', 'First aid supplies and kits', 1),
(15, 'First Aid Kit', 'bandages', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `is_primary`) VALUES
(5, 11, 'uploads/products/product_67bdb5a3a2570.jpg', 0),
(6, 11, 'uploads/products/product_67bdb5a3b82ed.jpg', 0),
(7, 12, 'uploads/products/product_67bff6e4af690.png', 0),
(8, 12, 'uploads/products/product_67bff6e4cbe64.jpg', 0),
(9, 13, 'uploads/products/product_67bffececa5e0.jpg', 0),
(13, 16, 'uploads/products/product_67c04922beb06.png', 0),
(14, 16, 'uploads/products/product_67c04922d5a1c.jpg', 0),
(15, 17, 'uploads/products/product_67c04ac99ee71.png', 0),
(16, 17, 'uploads/products/product_67c04ac9b8b8a.jpg', 0),
(17, 18, 'uploads/products/product_67c6c9c55be8d.png', 0),
(18, 18, 'uploads/products/product_67c6c9c55e23c.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','doctor','patient') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(2, 'patient', 'patient@gmail.com', '9632612163', '$2y$10$2R5fZClnyLW/kAxkPeYcQeoGL7cC/OSrwzVdq1VHIa7wdmXrkBOrS', 'patient', '2025-02-25 05:48:13'),
(7, 'doctor', 'doctor@gmail.com', '9865321263', '$2y$10$5k9GjU6MtOs00Ai1vdlpLu61YbJQHUzSx6w9XUDVz1bHfFe7ItfXK', 'doctor', '2025-02-25 07:22:26'),
(8, 'Admin', 'admin@gmail.com', '1234567891', '$2y$10$QyYuWZEw.cvjiAK882C5S.Y1O567jS5vIm13qF9gjqr6SgfxGVlxK', 'admin', '2025-02-25 09:29:39'),
(9, 'patient2', 'patient2@gmail.com', '7896541230', '$2y$10$hOVoASV4ejjReTEbeInX2Oqs47TCGbYjb3yHJteeFnT4SI39qvN.S', 'patient', '2025-02-28 05:04:19'),
(10, 'doctor2', 'doctor2@gmail.com', '97984656', '$2y$10$gR681FqXGbjykr9kz8QDfuwBmYG10BvLnFa/KAckKh8paDdQKutlq', 'doctor', '2025-03-04 06:02:04'),
(11, 'doctor3', 'doctor3@gmail.com', '88693225', '$2y$10$7n5iOsKBpiIOf4HMcBGuue2EcJvvFtE.GNAN.IcEsBlqahDbH7iMK', 'doctor', '2025-03-04 09:24:44'),
(12, 'afaf', 'addffdmin@gmail.com', '+5949896', '$2y$10$Yl2brCiQMCTzxTrgj/2Lpe8hU.frkulApEN3SZIOY/szNvBDwJHJ6', 'patient', '2025-03-18 10:06:39'),
(13, 'user', 'powerofsilence04@gmail.com', '565496749674', '$2y$10$N0y8LIyxUWnlQYdVSToRO.k5Soy5/X43dLX5vEj/83fLRpHLUdWCC', 'patient', '2025-03-19 06:04:26');

-- --------------------------------------------------------

--
-- Structure for view `order_details`
--
DROP TABLE IF EXISTS `order_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `order_details`  AS SELECT `o`.`id` AS `order_id`, `o`.`created_at` AS `order_date`, `u`.`name` AS `customer_name`, `u`.`email` AS `customer_email`, `o`.`total_amount` AS `total_amount`, `o`.`status` AS `order_status`, `o`.`payment_status` AS `payment_status`, `o`.`shipping_address` AS `shipping_address`, `o`.`payment_method` AS `payment_method`, group_concat(`p`.`name` separator ',') AS `products`, group_concat(`oi`.`quantity` separator ',') AS `quantities`, group_concat(`oi`.`price` separator ',') AS `prices` FROM (((`orders` `o` join `users` `u` on(`o`.`user_id` = `u`.`id`)) join `order_items` `oi` on(`o`.`id` = `oi`.`order_id`)) join `products` `p` on(`oi`.`product_id` = `p`.`id`)) GROUP BY `o`.`id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`Appointment_id`),
  ADD KEY `idx_doctor_date_time` (`Doctor_id`,`Date`,`time`),
  ADD KEY `idx_patient` (`Patient_id`);

--
-- Indexes for table `calendar`
--
ALTER TABLE `calendar`
  ADD PRIMARY KEY (`Calendar_id`),
  ADD UNIQUE KEY `unique_doctor_date` (`Doctor_id`,`date`),
  ADD KEY `idx_date` (`date`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order` (`order_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `Appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `calendar`
--
ALTER TABLE `calendar`
  MODIFY `Calendar_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`Doctor_id`) REFERENCES `doctors` (`doctor_id`),
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`Patient_id`) REFERENCES `patients` (`patient_id`);

--
-- Constraints for table `calendar`
--
ALTER TABLE `calendar`
  ADD CONSTRAINT `calendar_ibfk_1` FOREIGN KEY (`Doctor_id`) REFERENCES `doctors` (`doctor_id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD CONSTRAINT `lab_reports_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `lab_reports_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
