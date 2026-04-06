-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 09:08 AM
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
-- Database: `ankur_rupvatika_dump`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_mobile` varchar(15) NOT NULL,
  `alternate_customer_mobile` varchar(255) DEFAULT NULL,
  `customer_village` varchar(255) DEFAULT NULL,
  `customer_taluka` varchar(255) DEFAULT NULL,
  `customer_district` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `delivery_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `lot_nos` varchar(255) DEFAULT NULL,
  `total_alloted_trays` int(11) NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `delivery_status` enum('Pending','Delivered') DEFAULT NULL,
  `sorting_ids` varchar(255) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery__mapping`
--

CREATE TABLE `delivery__mapping` (
  `id` int(11) NOT NULL,
  `delivery_id` int(11) NOT NULL,
  `sorting_id` int(11) NOT NULL,
  `lot_no` varchar(50) NOT NULL,
  `tray_assigned` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `travel_date` date NOT NULL,
  `category_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `bill_image` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected','Clarification') NOT NULL DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_approvals`
--

CREATE TABLE `expense_approvals` (
  `approval_id` int(11) NOT NULL,
  `expense_id` int(11) NOT NULL,
  `approved_by` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `comment` text DEFAULT NULL,
  `approved_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `daily_limit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_categories`
--

INSERT INTO `expense_categories` (`category_id`, `category_name`, `daily_limit`, `status`, `created_at`) VALUES
(1, 'Travel', 2000.00, 1, '2026-03-11 15:01:42'),
(2, 'Food', 500.00, 1, '2026-03-11 15:01:42'),
(3, 'Stay', 3000.00, 1, '2026-03-11 15:01:42'),
(4, 'Fuel', 1500.00, 1, '2026-03-11 15:01:42'),
(5, 'Miscellaneous', 1000.00, 1, '2026-03-11 15:01:42');

-- --------------------------------------------------------

--
-- Table structure for table `expense_notifications`
--

CREATE TABLE `expense_notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `expense_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expired_lots`
--

CREATE TABLE `expired_lots` (
  `id` int(11) NOT NULL,
  `sorting_id` int(11) NOT NULL,
  `date_sorted` date NOT NULL,
  `expired_qty` int(11) NOT NULL,
  `disposal_note` text DEFAULT NULL,
  `expired_date` datetime DEFAULT current_timestamp(),
  `status` varchar(255) DEFAULT 'Expired'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items_categories`
--

CREATE TABLE `items_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `parent_category_id` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items_categories`
--

INSERT INTO `items_categories` (`category_id`, `category_name`, `parent_category_id`) VALUES
(1, 'Seed', 0),
(11, 'Tray', 0),
(35, 'Bitter Gourd', 1),
(36, 'Marigold', 1),
(37, 'Chilli', 1),
(38, 'Watermelon', 1),
(39, 'Broccoli', 1),
(40, 'Cabbage', 1),
(41, 'Capsicum', 1),
(42, 'Cucumber', 1),
(43, 'Drum Stick', 1),
(44, 'Muskmelon', 1),
(45, 'Daisy', 1),
(46, 'Tomato', 1),
(50, 'Pestisides', 0),
(51, 'Fertilizers', 0),
(52, 'Cocopeat', 0),
(58, 'Tray Big -126', 11),
(59, 'Tray Small - 126', 11),
(60, 'Tray Cup - 70', 11),
(61, 'Tray Cup - 60', 11),
(62, 'Tray Cup - 40', 11),
(63, 'Tray Small - 104', 11),
(64, 'Tray Cup - 102', 11),
(65, 'Tray Cup - 150', 11),
(66, 'Tray Cup-100', 11),
(68, 'Cauliflower', 1),
(69, 'Coco- Peat Bricks ', 52),
(112, 'Pestiside', 50),
(113, 'Fertilizer', 51),
(114, 'Tray Big - 104', 11),
(115, 'Brinjal', 1),
(123, 'Tray Big Sq - 126', 11),
(124, 'Papya', 1),
(125, 'Zukini', 1),
(127, 'Tuar', 1),
(128, 'Pumpkin-MPH-1', 1),
(129, 'Spongegourd', 1),
(130, 'Bottale Gourd', 1);

-- --------------------------------------------------------

--
-- Table structure for table `items_master`
--

CREATE TABLE `items_master` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `variation_id` int(11) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `quantity_in_stock` int(11) DEFAULT NULL,
  `item_code` varchar(255) DEFAULT NULL,
  `created_date` date NOT NULL DEFAULT current_timestamp(),
  `date_of_manufacture` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items_master`
--

INSERT INTO `items_master` (`item_id`, `item_name`, `category_id`, `variation_id`, `unit_price`, `quantity_in_stock`, `item_code`, `created_date`, `date_of_manufacture`, `expiry_date`) VALUES
(31, 'Bitter Gourd Amanshri ', 35, 21, NULL, 0, '19389040002', '2024-05-20', '2024-03-28', '2024-11-29'),
(32, 'Bitter Gourd Rushan ', 35, 21, NULL, 105, '32971813003', '2024-05-20', '2023-10-30', '2024-07-08'),
(33, 'Bitter Gourd US 1315', 35, 22, NULL, 0, '19392660003', '2024-05-20', '2024-02-09', '2024-10-28'),
(34, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'A01521', '2024-05-20', '2024-05-10', '2024-12-30'),
(40, 'Broccoli Saki ', 39, 29, NULL, 3, '10020015', '2024-05-20', '2023-08-28', '2024-01-22'),
(41, 'Cabbage Red Jewel ', 40, 30, NULL, 0, '10018638', '2024-05-20', '2023-05-30', '2024-02-09'),
(42, 'Cabbage Veera ', 40, 30, NULL, 60, 'JK1215103K', '2024-05-20', '2023-09-13', '2024-06-02'),
(43, 'Cabbage Videshi ', 40, 30, NULL, 0, 'ANNAJI-PNQ-16-1948', '2024-05-20', '2024-04-27', '2024-12-05'),
(44, 'Capsicum Indus 11', 41, 23, NULL, 0, '442', '2024-05-20', '2024-03-20', '2024-12-04'),
(45, 'Capsicum Paladin ', 41, 25, NULL, 0, '0019053834', '2024-05-20', NULL, NULL),
(46, 'Chilli AK-47 ', 37, 30, NULL, 0, '402VNK0003', '2024-05-20', NULL, NULL),
(47, 'Chilli Armour ', 37, 31, NULL, 0, '19572410004', '2024-05-20', '2024-01-09', '2024-08-06'),
(48, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-1530/24', '2024-05-20', '2024-01-01', '2024-11-20'),
(51, 'Chilli Bullet Raja ', 37, 30, NULL, 41, 'SNX-44202', '2024-05-20', '2024-03-10', '2024-12-10'),
(52, 'Chilli G4 Tandav ', 37, 30, NULL, 0, 'SNX-/28810', '2024-05-20', '2024-04-05', '2025-01-05'),
(53, 'Chilli Jewelary ', 37, 30, NULL, 0, '18HD13-PM-2-R', '2024-05-20', '2024-02-01', '2024-07-16'),
(54, 'Chilli Lalpari ', 37, 30, NULL, 0, '154', '2024-05-20', '2024-04-07', '2024-11-30'),
(55, 'Chilli Navtej ', 37, 30, NULL, 0, '0000071054', '2024-05-21', '2023-10-13', '2024-05-18'),
(56, 'Chilli Shakti-51 ', 37, 30, NULL, 25, 'MKK-127-23F', '2024-05-21', '2023-10-04', '2024-06-28'),
(57, 'Chilli Shark-1 ', 37, 30, NULL, 0, '2376228', '2024-05-21', NULL, NULL),
(58, 'Chilli Siri NCH -1233 ', 37, 30, NULL, 40, 'AGW174295', '2024-05-21', '2024-12-14', '2024-09-10'),
(59, 'Chilli Spiceking ', 37, 30, NULL, 285, 'JKL238409K', '2024-05-21', '2023-12-09', '2024-08-28'),
(60, 'Chilli Talwar ', 37, 30, NULL, 0, '2305128', '2024-05-21', NULL, NULL),
(61, 'Chilli US-730', 37, 31, NULL, 0, '40054160002', '2024-05-21', '2024-03-20', '2024-11-09'),
(62, 'Chinese Cabbage Melody ', 40, 30, NULL, 0, '10019573', '2024-05-21', '2023-06-26', '2024-03-07'),
(63, 'Cucumber 557 ', 42, 21, NULL, 2, 'TS-22-829', '2024-05-21', '2021-01-11', '2021-08-20'),
(64, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS42-22-5419', '2024-05-21', '2024-04-29', '2024-12-05'),
(65, 'Daisy- Safed Bijli ', 45, 30, NULL, 7, '2304', '2024-05-21', '2023-04-08', '2024-01-05'),
(68, 'Drum Stick Odisa Plus ', 43, 73, NULL, 18, 'Primary', '2024-05-21', '2024-10-04', '2025-04-25'),
(70, 'Marigold Bengal Orange ', 36, 26, NULL, 2, '4471265', '2024-05-21', '2024-04-27', '2024-12-10'),
(73, 'Marigold Fresh Orange ', 36, 23, NULL, 1, 'I2324-010-14', '2024-05-21', '2023-07-21', '2024-04-05'),
(74, 'Marigold Laxmi Genco ', 36, 23, NULL, 0, '24-013', '2024-05-21', NULL, NULL),
(75, 'Marigold Pitamber ', 36, 23, NULL, 0, '597', '2024-05-21', '2024-02-15', '2024-07-30'),
(76, 'Marigold Smart Yellow ', 36, 23, NULL, 3, 'I2324-009-32', '2024-05-21', '2024-04-03', '2024-12-15'),
(77, 'Marigold Shrivalli', 36, 23, NULL, 2, '23-142', '2024-05-21', '2024-03-04', '2024-12-01'),
(78, 'Tray Big - 126', 58, 35, NULL, 24981, 'TB-126', '2024-05-21', '2026-02-04', '2026-10-31'),
(79, 'Marigold Super Orange', 36, 23, NULL, 0, '4471039', '2024-05-21', NULL, NULL),
(80, 'Tray Small - 126', 59, 36, NULL, 7177, 'TS-126', '2024-05-21', '2025-06-01', '2026-03-31'),
(81, 'Marigold Super Orange', 36, 27, NULL, 0, '4467948', '2024-05-21', '2024-04-27', '2025-01-07'),
(82, 'Muskmelon Kundan', 44, 37, NULL, 0, '5755SM', '2024-05-21', '2022-11-09', '2023-07-27'),
(83, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '33855901003', '2024-05-21', '2023-10-17', '2024-06-15'),
(84, 'Muskmelon Raja', 44, 40, NULL, 0, 'SNX-1515', '2024-05-21', '2022-08-20', '2023-05-20'),
(85, 'Tray Cup - 70', 60, 39, NULL, 0, 'TC-70', '2024-05-21', '2024-07-08', '2025-07-08'),
(86, 'Tray Cup - 60 Square', 61, 55, NULL, 2207, 'TC-60', '2024-05-21', '2025-03-31', '2025-12-31'),
(87, 'Tomato 6242', 46, 47, NULL, 0, '0019077359', '2024-05-21', '2024-01-27', '2024-10-21'),
(88, 'Tray Cup - 40', 62, 42, NULL, 0, 'TC-40', '2024-05-21', '2024-07-08', '2025-07-08'),
(89, 'Tray Small - 104', 63, 53, NULL, 9865, 'TC-104', '2024-05-21', '2024-07-08', '2025-07-08'),
(90, 'Tomato Aahan', 46, 47, NULL, 24, '18857880001', '2024-05-21', '2022-05-28', '2023-02-08'),
(91, 'Tray Cup - 102', 64, 54, NULL, 100, 'TC-102', '2024-05-21', '2024-11-06', '2025-03-31'),
(92, 'Tray Cup - 150', 65, 45, NULL, 0, 'TC-150', '2024-05-21', NULL, NULL),
(93, 'Tray Cup-100', 66, 56, NULL, 1800, 'TC-100', '2024-05-21', '2024-11-06', '2025-03-31'),
(94, 'Tomato ADV 575', 46, 30, NULL, 5, '582VOA0013', '2024-05-21', '2024-01-19', '2024-10-05'),
(95, 'Tomato Aryaman', 46, 49, NULL, 0, '0240291349', '2024-05-21', '2024-04-25', '2025-01-22'),
(96, 'Tomato Atharva', 46, 49, NULL, 0, '0240177299', '2024-05-21', '2024-01-19', '2024-10-16'),
(97, 'Tomato Bhumika', 46, 30, NULL, 0, 'SNX-4457', '2024-05-21', '2024-04-19', '2025-01-19'),
(98, 'Tomato Kaveri 055', 46, 30, NULL, 9, 'IJH250700K', '2024-05-21', '2022-08-06', '2023-04-26'),
(99, 'Tomato Season Red', 46, 40, NULL, 5, 'OS-202104I-05', '2024-05-21', '2023-04-13', '2023-11-22'),
(100, 'Tomato Season Red', 46, 30, NULL, 5, 'OS-202106I-14', '2024-05-21', '2022-05-30', '2023-01-25'),
(101, 'Tomato Shreya', 46, 47, NULL, 9, '4374055', '2024-05-21', '2022-05-26', '2023-01-19'),
(102, 'Tomato US-440', 46, 47, NULL, 1201, '18229080005', '2024-05-21', '2023-04-07', '2023-11-27'),
(103, 'Watermelon Bahubali', 38, 37, NULL, 0, 'SNX-8556', '2024-05-21', '2023-11-30', '2024-08-30'),
(104, 'Watermelon 1901', 38, 37, NULL, 0, 'IJK260842K', '2024-05-21', '2022-11-14', '2023-08-03'),
(105, 'Watermelon Maxx', 38, 50, NULL, 0, '19017550003', '2024-05-21', '2023-11-21', '2024-08-16'),
(106, 'Watermelon Simbha', 38, 38, NULL, 0, '0019234514', '2024-05-21', '2024-03-27', '2024-12-24'),
(107, 'Capsicum Gacela', 41, 38, NULL, 6, '16794624', '2024-05-21', '2021-03-23', '2021-12-18'),
(108, 'Chilli Picador', 37, 31, NULL, 3, '0017587483', '2024-05-21', '2022-04-20', '2022-12-03'),
(113, 'Chilli Pride', 37, 30, NULL, 0, '15813009', '2024-05-27', '2024-01-27', '2024-10-09'),
(114, 'Tomato Akhand', 46, 30, NULL, 20, '59-97-9919066', '2024-05-27', '2024-05-16', '2025-01-17'),
(115, 'Chilli NU-601', 37, 30, NULL, 20, 'NUAW-12102397', '2024-05-28', '2024-05-18', '2025-02-04'),
(116, 'Broccoli Saki', 39, 57, NULL, 0, 'BRO060524005', '2024-05-29', NULL, NULL),
(118, 'Cabbage Royal Ball', 40, 29, NULL, 0, '0018637817', '2024-05-29', '2024-01-01', '2024-07-01'),
(119, 'Tomato Saaho', 46, 49, NULL, 0, '0019103877', '2024-05-31', '2024-01-31', '2024-10-30'),
(120, 'Cucumber shiny', 42, 40, NULL, 0, '15818002', '2024-05-31', '2024-04-13', '2025-01-03'),
(122, 'Coco-Peat Bricks', 69, 60, NULL, 10074, 'Blossom', '2024-05-31', '2026-02-07', '2026-12-31'),
(124, 'Nutriroot super', 112, 61, NULL, 61, 'RW-02', '2024-06-05', NULL, NULL),
(127, 'Nutriroot super', 112, 73, NULL, 60, 'RW 02', '2024-06-05', NULL, NULL),
(128, 'Organic Magic', 112, 63, NULL, 18, 'TOML-303', '2024-06-05', NULL, NULL),
(129, 'Bio Vita', 112, 63, NULL, 1, '23BXN233-3', '2024-06-05', NULL, NULL),
(130, 'Green Miracle', 112, 63, NULL, 11, '257', '2024-06-05', NULL, NULL),
(131, 'Atonik', 112, 63, NULL, 60, 'EAK2402034', '2024-06-05', NULL, NULL),
(132, 'Folibion', 112, 64, NULL, 5, 'PV-FB23-013', '2024-06-05', NULL, NULL),
(133, 'Max-50', 112, 63, NULL, 9, 'FF-03', '2024-06-05', NULL, NULL),
(134, 'Tag Bio', 112, 65, NULL, 10, '2', '2024-06-05', NULL, NULL),
(135, 'Abacuss', 112, 83, NULL, 19, 'Ac-26', '2024-06-05', NULL, NULL),
(136, 'Abacuss', 112, 85, NULL, 1, 'AC 26', '2024-06-05', NULL, NULL),
(137, 'Daman Bio-R303+', 112, 85, NULL, 0, 'PWPL/BIO/20234', '2024-06-05', NULL, NULL),
(138, 'Daman+', 112, 85, NULL, 9, 'PMPL/D+/2022/3', '2024-06-05', NULL, NULL),
(139, 'Daman A47+', 112, 85, NULL, 28, 'PWPL/DMN+/2023/2', '2024-06-05', NULL, NULL),
(140, 'Vigore Raja', 112, 68, NULL, 17, 'MHVGR/231013/02', '2024-06-05', NULL, NULL),
(141, 'Irma', 112, 69, NULL, 3, 'STPBAL/0011', '2024-06-05', NULL, NULL),
(142, 'Cabrio-Top', 112, 70, NULL, 5, 'ACT/23078/AQ', '2024-06-05', NULL, NULL),
(143, 'Delegate', 112, 71, NULL, 11, 'C/691/N92/DG/1', '2024-06-05', NULL, NULL),
(144, 'Magister', 112, 85, NULL, 1, 'JUL/225W032', '2024-06-05', NULL, NULL),
(145, 'Borofoll-B20', 112, 69, NULL, 2, 'B/137', '2024-06-05', NULL, NULL),
(146, 'Decorus', 112, 74, NULL, 0, 'DE-35-23', '2024-06-05', NULL, NULL),
(147, 'Regent-Sc', 112, 85, NULL, 8, 'SARSC-22074', '2024-06-05', NULL, NULL),
(148, 'Alika', 112, 83, NULL, 9, 'SAP/2D/20019', '2024-06-05', NULL, NULL),
(149, 'Cirrus', 112, 77, NULL, 1, 'SCRS/108', '2024-06-05', NULL, NULL),
(150, 'savakar', 112, 85, NULL, 2, 'SKR/D/22', '2024-06-05', NULL, NULL),
(151, 'savakar', 112, 79, NULL, 2, 'SKR/D-22', '2024-06-05', NULL, NULL),
(152, 'Score', 112, 85, NULL, 1, 'SAP/2F/20044', '2024-06-05', NULL, NULL),
(153, 'D-One', 112, 81, NULL, 1, 'KGO/0009', '2024-06-05', NULL, NULL),
(154, 'Tamboli', 112, 82, NULL, 0, 'BTB1307007', '2024-06-05', NULL, NULL),
(155, 'V-Fighter', 112, 83, NULL, 20, '1', '2024-06-05', NULL, NULL),
(156, 'Shinwa', 112, 84, NULL, 1, 'J/22027', '2024-06-05', NULL, NULL),
(158, 'V-Speed-90', 112, 85, NULL, 0, '01', '2024-06-05', NULL, NULL),
(159, 'Perfect', 112, 95, NULL, 0, '23/0245', '2024-06-05', NULL, NULL),
(160, 'Actara', 112, 73, NULL, 1, 'SBS/3E2J169', '2024-06-05', NULL, NULL),
(161, 'Cuman-L', 112, 74, NULL, 2, 'SPL3D20049', '2024-06-05', NULL, NULL),
(162, 'Tilt', 112, 83, NULL, 0, 'M/812/0659', '2024-06-05', NULL, NULL),
(163, 'Lihocin', 112, 79, NULL, 6, 'ALH/220237/A', '2024-06-05', NULL, NULL),
(164, 'Blue Copper', 112, 73, NULL, 8, 'NA/141/397', '2024-06-05', NULL, NULL),
(165, 'Bio Zyme-Cropet', 112, 63, NULL, 129, 'BBC23LBO/14', '2024-06-05', NULL, NULL),
(166, 'Jivras', 112, 74, NULL, 13, 'Primery', '2024-06-05', NULL, NULL),
(168, 'Quantis', 112, 74, NULL, 111, 'Primery 1', '2024-06-05', NULL, NULL),
(169, 'Glucomic', 112, 74, NULL, 1, 'Primery 2', '2024-06-05', NULL, NULL),
(170, 'Taba', 112, 74, NULL, 2, 'Primery 3', '2024-06-05', NULL, NULL),
(171, 'Vidyut', 112, 84, NULL, 1, 'Primery 4', '2024-06-05', NULL, NULL),
(172, 'Antracol', 112, 61, NULL, 2, 'Primary 5P', '2024-06-05', NULL, NULL),
(173, 'Dhanuka-M-45', 112, 61, NULL, 5, 'Primery 6', '2024-06-05', NULL, NULL),
(175, 'Saaf', 112, 61, NULL, 2, 'Primery 7', '2024-06-05', NULL, NULL),
(176, 'Yoro', 112, 87, NULL, 3, 'Primary 8', '2024-06-05', NULL, NULL),
(177, 'Dhanuka-M-45', 112, 73, NULL, 7, 'Primary 9', '2024-06-05', NULL, NULL),
(178, 'Roko', 112, 61, NULL, 20, 'Primary 10', '2024-06-05', NULL, NULL),
(179, 'RPS-76', 112, 68, NULL, 1, 'Primary 11', '2024-06-05', NULL, NULL),
(180, 'Conika', 112, 68, NULL, 7, 'Primary 12', '2024-06-05', NULL, NULL),
(181, 'Daimond', 112, 68, NULL, 4, 'Primary 13', '2024-06-05', NULL, NULL),
(182, 'Ralligold', 112, 96, NULL, 36, 'Primary 14', '2024-06-05', NULL, NULL),
(183, 'Ralligold', 112, 88, NULL, 40, 'Primary 15', '2024-06-05', NULL, NULL),
(184, 'Soluseamix', 112, 73, NULL, 5, 'Primary 17', '2024-06-05', NULL, NULL),
(185, 'Matrix', 112, 68, NULL, 6, 'Primary 18', '2024-06-05', NULL, NULL),
(186, 'Dhanustin', 112, 73, NULL, 2, 'Primary 19', '2024-06-05', NULL, NULL),
(187, 'Dhanpreet', 112, 68, NULL, 0, 'Primary 20', '2024-06-05', NULL, NULL),
(188, 'Mateo Maxx', 112, 68, NULL, 0, 'Primary 21', '2024-06-05', NULL, NULL),
(190, 'Ramedy', 112, 86, NULL, 8, 'Primary 22', '2024-06-05', NULL, NULL),
(191, 'A To Z', 112, 74, NULL, 79, 'Primary 23', '2024-06-05', NULL, NULL),
(192, 'A TO Z', 112, 83, NULL, 0, 'Primary 24', '2024-06-05', NULL, NULL),
(193, 'A To Z', 112, 64, NULL, 0, ' Primary 25', '2024-06-05', NULL, NULL),
(194, 'Cuisine Gold', 112, 68, NULL, 3, 'Primary 26', '2024-06-05', NULL, NULL),
(195, 'Troffe', 112, 68, NULL, 22, 'Primary 27', '2024-06-05', NULL, NULL),
(196, 'Sweep Power', 112, 74, NULL, 6, 'Primary 28', '2024-06-05', NULL, NULL),
(197, 'SRP', 112, 73, NULL, 35, 'Primary  29', '2024-06-05', NULL, NULL),
(198, 'Max-50', 112, 64, NULL, 9, 'Primary 30', '2024-06-05', NULL, NULL),
(199, 'Mask-Metalxyl 35%WS', 112, 68, NULL, 47, 'Primary 31', '2024-06-05', NULL, NULL),
(200, 'Bavistin', 112, 73, NULL, 15, 'Primary 32', '2024-06-05', NULL, NULL),
(201, 'Genral Liquid', 112, 89, NULL, 2, 'Primary 33', '2024-06-05', NULL, NULL),
(202, '0:52:34', 113, 90, NULL, 3, 'Primary 34', '2024-06-05', NULL, NULL),
(203, '12:11:18', 113, 90, NULL, 0, 'Primary 35', '2024-06-05', NULL, NULL),
(204, '13:40:13', 113, 90, NULL, 10, 'Primary 36', '2024-06-05', NULL, NULL),
(205, '19:19:19', 113, 90, NULL, 0, 'Primary 37', '2024-06-05', NULL, NULL),
(206, '00:00:51', 113, 90, NULL, 0, 'Primary 38', '2024-06-05', NULL, NULL),
(207, '00:00:50', 113, 90, NULL, 7, 'Primary 39', '2024-06-05', NULL, NULL),
(208, '13:00:45', 113, 90, NULL, 5, 'Primary 40', '2024-06-05', NULL, NULL),
(210, 'Kelvet Perl', 113, 90, NULL, 4, 'Primary 41', '2024-06-05', NULL, NULL),
(211, '12:11:18', 113, 90, NULL, 5, 'Primary 42', '2024-06-05', NULL, NULL),
(212, '12:00:23', 113, 90, NULL, 5, 'Primary 43', '2024-06-05', NULL, NULL),
(213, '14.5:17:0.2;0:0.3', 113, 90, NULL, 3, 'Primary 44', '2024-06-05', NULL, NULL),
(214, '17:00:17', 113, 90, NULL, 4, 'Primary 45', '2024-06-05', NULL, NULL),
(215, 'Thionutri', 113, 86, NULL, 3, 'Primary 46', '2024-06-05', NULL, NULL),
(216, 'Cabrio-Top', 112, 94, NULL, 20, 'Primary 47', '2024-06-05', NULL, NULL),
(217, 'Samras-Bio', 112, 83, NULL, 8, 'Primary 48 ', '2024-06-05', NULL, NULL),
(218, 'Multiplex Kranti', 112, 83, NULL, 8, 'KAN032', '2024-06-05', NULL, NULL),
(219, 'Green Miracle', 112, 64, NULL, 1, 'Primary 49', '2024-06-05', NULL, NULL),
(220, 'Decorus', 112, 64, NULL, 10, 'Primary 50', '2024-06-05', NULL, NULL),
(221, 'Vayego', 112, 85, NULL, 3, 'Primary 51 ', '2024-06-05', NULL, NULL),
(222, 'Shinwa', 112, 93, NULL, 9, 'Primary 52 ', '2024-06-05', NULL, NULL),
(223, 'Simodis', 112, 91, NULL, 2, 'Primary 53', '2024-06-05', NULL, NULL),
(224, 'Spadin', 112, 92, NULL, 32, 'Primary 54', '2024-06-05', NULL, NULL),
(225, 'Quantico', 112, 74, NULL, 6, 'Primary 55', '2024-06-05', NULL, NULL),
(226, 'Transform', 112, 74, NULL, 6, 'Primary 56', '2024-06-05', NULL, NULL),
(227, 'Star Gold', 112, 85, NULL, 26, 'Primary 57', '2024-06-05', NULL, NULL),
(228, 'Leadar', 112, 88, NULL, 30, 'Primary 58', '2024-06-05', NULL, NULL),
(229, 'Cabbage Dollar', 40, 30, NULL, 0, 'TS-PNQ-16-809', '2024-06-06', NULL, NULL),
(230, 'Cabbage Evergreen', 40, 98, NULL, 0, 'NUBR-742250A', '2024-06-06', NULL, NULL),
(232, 'Tray Big - 104', 114, 100, NULL, 8702, 'TC-104 Big', '2024-06-07', '2024-07-08', '2025-03-31'),
(233, 'Marigold Laxmi Genco', 36, 23, NULL, 11, '24-020', '2024-06-14', '2024-05-22', '2025-02-19'),
(234, 'Marigold Shrivalli', 36, 23, NULL, 5, '24-021', '2024-06-14', '2024-05-22', '2025-02-19'),
(235, 'Marigold Basanti', 36, 38, NULL, 4, '23-140', '2024-06-14', '2024-03-04', '2024-12-01'),
(236, 'Chilli NCH-811', 37, 30, NULL, 0, '54-97-9911936', '2024-06-15', NULL, NULL),
(238, 'V-Bahar', 112, 85, NULL, 20, '001', '2024-06-16', NULL, NULL),
(239, 'Cabbage Saint', 40, 30, NULL, 0, '0241454932', '2024-06-16', '2024-05-25', '2025-02-23'),
(240, 'Marigold Yuki Yellow', 36, 50, NULL, 1, 'NUM-10403607', '2024-06-17', '2024-06-05', '2025-02-22'),
(243, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-003', '2024-06-19', '2024-05-03', '2025-01-27'),
(246, 'Chilli Navtej', 37, 30, NULL, 0, '0000075674', '2024-06-22', '2023-11-09', '2024-07-12'),
(247, 'Chilli Navtej', 37, 30, NULL, 0, '0000074138', '2024-06-22', '2023-12-18', '2024-04-08'),
(248, 'Chilli Navtej', 37, 30, NULL, 0, '0000074142', '2024-06-22', '2023-10-19', '2024-07-13'),
(249, 'Chilli Navtej', 37, 30, NULL, 0, '0000075677', '2024-06-22', '2023-11-09', '2024-07-12'),
(250, 'Chilli Lalpari', 37, 30, NULL, 0, '160', '2024-06-22', '2024-06-28', '2025-02-18'),
(251, 'Chilli Lalpari', 37, 30, NULL, 0, '155', '2024-06-22', '2024-04-07', '2024-11-30'),
(252, 'Marigold Dream Yellow', 36, 23, NULL, 0, 'AO1525', '2024-06-22', '2024-05-10', '2024-12-30'),
(253, 'Marigold Fresh Orange', 36, 23, NULL, 1, '12324-010-13', '2024-06-22', '2023-07-04', '2024-03-15'),
(254, 'Marigold Pitamber', 36, 23, NULL, 0, '596', '2024-06-22', '2024-02-15', '2024-07-30'),
(255, 'Tomato Bhumika', 46, 30, NULL, 0, 'SNX-4882', '2024-06-24', '2024-05-25', '2025-02-25'),
(256, 'Chilli Armour', 37, 31, NULL, 0, '40248680001', '2024-06-26', '2024-06-11', '2025-02-16'),
(258, 'Cabbage BC-79', 40, 104, NULL, 0, '0019132611', '2024-06-26', NULL, NULL),
(259, 'Cabbage Euro-2', 40, 30, NULL, 0, '362VOF0013', '2024-06-26', NULL, NULL),
(260, 'Cauliflower Utapati-473', 68, 30, NULL, 0, 'TS-PNQ-18-1470', '2024-06-26', '2024-05-18', '2025-01-05'),
(261, 'Chilli Jewelary', 37, 30, NULL, 0, '21GH-155B(PM)-3', '2024-06-26', NULL, NULL),
(262, 'Cabbage Dollar', 40, 30, NULL, 0, 'DL-TS-PNQ-16-813', '2024-06-29', '2024-06-05', '2025-01-20'),
(263, 'Cauliflower Utapati-473', 68, 30, NULL, 0, 'DL-TS-PNQ-18-1471', '2024-07-01', '2024-05-27', '2025-01-05'),
(264, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS42-22-5420', '2024-07-01', '2024-06-12', '2025-01-20'),
(265, 'Cauliflower Dhaval-043', 68, 30, NULL, 0, '4471322', '2024-07-02', '2024-04-29', '2025-01-15'),
(268, 'Bitter Gourd Rushan', 35, 21, NULL, 2, '19052560002', '2024-07-04', '2023-08-04', '2024-04-28'),
(269, 'Bitter Gourd Rushan', 35, 21, NULL, 1, '32097305004', '2024-07-04', '2023-11-07', '2024-07-23'),
(270, 'Cabbage Saint', 40, 30, NULL, 0, '0240167142', '2024-07-04', '2024-01-16', '2024-10-15'),
(271, 'Marigold Yellow SW-513', 36, 50, NULL, 0, 'G120000009', '2024-07-04', '2024-03-29', '2024-12-23'),
(272, 'Marigold Orange SW-512', 36, 50, NULL, 0, 'GO60000025', '2024-07-04', '2024-06-25', '2025-02-22'),
(273, 'Tomato Saaho', 46, 49, NULL, 0, '0019270653', '2024-07-04', '2024-04-08', '2025-01-02'),
(274, 'Tomato Saaho', 46, 49, NULL, 0, '0019243674', '2024-07-04', '2024-03-29', '2024-12-21'),
(275, 'Tomato Saaho', 46, 49, NULL, 0, '0019108293', '2024-07-04', '2024-02-03', '2024-10-31'),
(276, 'Watermelon Maxx', 38, 50, NULL, 0, '19017010003', '2024-07-05', '2023-11-22', '2024-08-16'),
(277, 'Tomato Aahan', 46, 47, NULL, 13, '18856660001', '2024-07-05', '2022-05-30', '2023-02-07'),
(278, 'Tomato Shreya', 46, 47, NULL, 0, '4373872', '2024-07-05', '2022-05-25', '2023-01-05'),
(279, 'Tomato Aryaman', 46, 49, NULL, 0, '0241144976', '2024-07-08', '2024-04-25', '2025-01-22'),
(280, 'Watermelon Simbha', 38, 38, NULL, 0, '0019292178', '2024-07-08', '2024-04-13', '2025-01-12'),
(281, 'Marigold Pitamber ', 36, 23, NULL, 0, '660', '2024-07-09', '2024-06-22', '2024-12-06'),
(282, 'Marigold Pitamber ', 36, 23, NULL, 0, '598', '2024-07-09', '2024-02-15', '2024-07-30'),
(283, 'Marigold -KSP 5460 Yellow ', 36, 38, NULL, 0, '2403541', '2024-07-09', '2024-06-12', '2025-03-02'),
(284, 'chilli Testing', 37, 30, NULL, 0, '12345', '2024-07-11', '2024-07-10', '0025-03-31'),
(285, 'Tomato Guru', 46, 30, NULL, 0, 'AO-1572', '2024-07-11', '2024-04-20', '2024-12-20'),
(288, 'Marigold Dream Yellow', 36, 23, NULL, 0, 'AO-1536', '2024-07-13', '2024-04-10', '2024-10-10'),
(289, 'Marigold Dream Yellow', 36, 23, NULL, 0, 'AO-1359', '2024-07-13', '2024-04-10', '2024-10-10'),
(290, 'Chilli Pride', 37, 30, NULL, 0, '15813101', '2024-07-14', '2024-03-26', '2024-12-01'),
(291, 'Chilli Pride', 37, 30, NULL, 0, '15644110', '2024-07-14', '2024-01-27', '2024-10-09'),
(292, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-009', '2024-07-16', '2024-06-11', '2025-03-05'),
(293, 'Tomato Saaho', 46, 25, NULL, 0, '0019150511', '2024-07-16', '2024-02-26', '2024-10-19'),
(294, 'Tomato Saaho', 46, 25, NULL, 0, '0019488302', '2024-07-16', '2024-06-25', '2025-03-13'),
(295, 'Tomato Aryaman', 46, 49, NULL, 0, '0241155352', '2024-07-16', '2024-04-24', '2025-01-23'),
(296, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-1503/24', '2024-07-20', '2024-02-22', '2024-11-20'),
(297, 'Cauliflower White Flash', 68, 47, NULL, 0, 'CF0110624014', '2024-07-21', '2024-06-27', '2025-02-12'),
(300, 'Brinjal Bartok', 115, 38, NULL, 0, '1234', '2024-07-23', '2024-07-22', '2025-03-31'),
(301, 'Brinjal Bartok', 115, 38, NULL, 0, '553-5823', '2024-07-24', '2024-06-13', '2025-03-11'),
(302, 'Marigold Amber', 36, 38, NULL, 0, '4013', '2024-07-24', '2024-07-10', '2024-12-09'),
(303, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'AO-1488', '2024-07-26', '2024-06-01', '2025-02-15'),
(304, 'Marigold Pushpa Yellow ', 36, 23, NULL, 1, 'AO-1430', '2024-07-26', '2024-06-20', '2025-03-25'),
(305, 'Capsicum Paladin', 41, 31, NULL, 0, '0019123447', '2024-07-28', '2024-02-14', '2024-11-08'),
(306, 'Tomato Aryaman', 46, 49, NULL, 0, '0241144480', '2024-07-30', '2024-04-24', '2025-01-22'),
(307, 'Cucumber shiny', 42, 40, NULL, 0, '15935310', '2024-08-02', '2024-06-11', '2025-02-25'),
(308, 'Cauliflower CFL 6099', 68, 25, NULL, 0, '0019476892', '2024-08-02', '2024-06-21', '2025-03-17'),
(309, 'Cauliflower CFL 6099', 68, 25, NULL, 0, '0019434801', '2024-08-02', '2024-06-04', '2025-03-02'),
(311, 'Tray Big Sq - 126', 123, 35, NULL, 22019, 'TB-Sq-126', '2024-08-03', '2025-12-31', '2026-09-30'),
(312, 'Capsicum Paladin', 41, 25, NULL, 0, '0019552689', '2024-08-06', '2024-07-18', '2025-03-14'),
(313, 'Brinjal Bartok', 115, 38, NULL, 0, '653-5823', '2024-08-08', '2024-08-05', '2025-05-02'),
(315, 'Cucumbar - KCUH 002', 42, 40, NULL, 0, 'ILF231211L', '2024-08-10', '2024-06-05', '2025-02-25'),
(316, 'Chilli Talwar', 37, 30, NULL, 0, '2305492', '2024-08-10', '2024-04-08', '2024-12-31'),
(317, 'Cauliflower Dhaval-043', 68, 30, NULL, 0, '4480859', '2024-08-10', '2024-07-08', '2025-03-11'),
(318, 'Chilli Prachi', 37, 30, NULL, 0, 'ABC', '2024-08-11', '2024-08-11', '2025-08-11'),
(319, 'Chilli Prachi', 37, 30, NULL, 0, 'RB-0323-25', '2024-08-13', '2024-11-09', '2025-08-25'),
(320, 'Cauliflower White Flash', 68, 47, NULL, 0, 'CF-0110724009', '2024-08-15', '2024-07-24', '2025-03-14'),
(321, 'Cucumbar Shivalik', 42, 40, NULL, 0, 'UGI-2713/24', '2024-08-15', '2024-06-17', '2025-03-10'),
(322, 'Cucumber shiny', 42, 40, NULL, 0, '15979603', '2024-08-15', '2024-06-17', '2025-03-09'),
(323, 'Chilli Balaram', 37, 102, NULL, 0, 'UGI-2476-24', '2024-08-16', '2024-06-04', '2025-03-01'),
(325, 'Cucumbar Shivalik', 42, 40, NULL, 0, 'UGI-3575-24', '2024-08-22', '2024-08-17', '2025-05-10'),
(326, 'Cauliflower Mahima-80', 68, 30, NULL, 0, '123', '2024-08-23', '2024-08-23', '2025-02-23'),
(327, 'Cabbage Dollar', 40, 30, NULL, 0, 'DL-TS-PNQ-16-815', '2024-08-25', '2024-07-20', '2025-03-05'),
(328, 'Cabbage Lotus', 40, 30, NULL, 0, 'NUW-20291092', '2024-08-30', '2024-07-20', '2025-06-04'),
(329, 'Cauliflower Mahima-80', 68, 30, NULL, 0, '392VOH0015', '2024-08-31', '2024-03-09', '2025-04-26'),
(330, 'Cauliflower Mahima-80', 68, 30, NULL, 0, '392VOH0024', '2024-08-31', '2024-08-09', '2025-04-26'),
(331, 'Cauliflower WS-936', 68, 30, NULL, 0, 'DL-TS-PNQ-18-1728', '2024-08-31', '2024-06-17', '2025-02-05'),
(332, 'Tomato SW 1517', 46, 47, NULL, 0, 'T330000055', '2024-08-31', '2024-05-17', '2025-02-10'),
(333, 'Tomato 1057', 46, 47, NULL, 0, '1111', '2024-08-31', '2024-08-31', '2025-03-31'),
(334, 'Watermelon Bahubali', 38, 37, NULL, 0, 'SNX-251215', '2024-09-03', '2024-07-20', '2025-04-20'),
(335, 'Cauliflower Dhaval-043', 68, 30, NULL, 0, '4480984', '2024-09-03', '2024-07-09', '2025-03-06'),
(336, 'Cucumber shiny', 42, 40, NULL, 0, '15979707', '2024-09-03', '2024-08-14', '2025-04-15'),
(337, 'Cauliflower Fujiyama', 68, 30, NULL, 0, '*****', '2024-09-05', '2024-09-05', '2025-03-31'),
(338, 'Cauliflower Dhaval-043', 68, 30, NULL, 0, ' 4480984', '2024-09-06', '2024-07-09', '2025-03-06'),
(339, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-3576-24', '2024-09-06', '2024-08-17', '2025-05-10'),
(340, 'Tomato 1057', 46, 47, NULL, 0, '0019634034', '2024-09-06', '2024-08-06', '2025-04-04'),
(341, 'Cauliflower Fujiyama', 68, 30, NULL, 0, '402471', '2024-09-06', '2024-07-17', '2025-03-25'),
(343, 'Papya-Taywan-786', 124, 30, NULL, 0, '**', '2024-09-09', '2024-09-09', '2025-03-31'),
(344, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS42-22-5415', '2024-09-12', '2024-07-17', '2025-02-20'),
(346, 'Cauliflower Madhuri', 68, 30, NULL, 0, '***', '2024-09-13', '2024-09-13', '2025-03-31'),
(347, 'Chilli Tej - 55', 37, 30, NULL, 0, '1222147', '2024-09-14', '2024-05-02', '2025-01-01'),
(348, 'Chilli Kiran - 111', 37, 30, NULL, 0, 'PB-1223739', '2024-09-14', '2024-05-01', '2025-01-01'),
(349, 'Marigold Fortune Ball', 36, 38, NULL, 0, '778988', '2024-09-14', '2024-06-12', '2025-01-16'),
(350, 'Marigold Fortune Orange', 36, 38, NULL, 0, '6620240', '2024-09-14', '2024-06-01', '2025-01-05'),
(351, 'Cucumber shiny', 42, 40, NULL, 0, '15979801', '2024-09-14', '2024-08-14', '2025-04-18'),
(352, 'Cucumber shiny', 42, 40, NULL, 0, '15979806', '2024-09-15', '2024-08-27', '2025-05-19'),
(355, 'Watermelon Vijay', 38, 37, NULL, 0, '777', '2024-09-16', '2024-09-16', '2025-03-31'),
(356, 'Cauliflower Welcome 808', 68, 30, NULL, 0, 'DL-TS-PNQ-18-885', '2024-09-16', '2024-09-05', '2025-04-20'),
(357, 'Tomato Mahan', 46, 30, NULL, 5, 'DL-TS-PNQ-33-3009', '2024-09-16', '2024-09-03', '2025-04-20'),
(358, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-007', '2024-09-17', '2024-06-03', '2025-02-28'),
(359, 'Tomato Saaho', 46, 49, NULL, 0, '0019434275', '2024-09-17', '2024-06-04', '2025-02-24'),
(360, 'Chilli Talwar', 37, 30, NULL, 0, '2303344', '2024-09-17', '2024-04-13', '2025-01-01'),
(361, 'Marigold Amber', 36, 50, NULL, 0, '3776', '2024-09-17', '2024-08-29', '2025-01-28'),
(362, 'Tomato SW 1517', 46, 47, NULL, 5, 'T330000042', '2024-09-17', '2024-05-09', '2025-01-22'),
(363, 'Watermelon Vijay', 38, 37, NULL, 0, 'AO1182', '2024-09-18', '2024-06-01', '2025-03-01'),
(364, 'Cauliflower White Flash', 68, 47, NULL, 0, 'CF011084001', '2024-09-19', '2024-08-19', '2025-04-14'),
(365, 'Cucumbar Shivalik', 42, 40, NULL, 0, 'UGI-3845-24', '2024-09-19', '2024-09-09', '2025-06-01'),
(366, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-3901-24', '2024-09-20', '2024-09-11', '2025-06-10'),
(367, 'Cauliflower Dhaval-043', 68, 30, NULL, 0, '4480253', '2024-09-21', '2024-07-02', '2025-03-15'),
(368, 'Capsicum Paladin', 41, 25, NULL, 1, '0019646634', '2024-09-23', '2024-08-12', '2025-04-12'),
(369, 'Capsicum Excel', 41, 30, NULL, 0, 'SP0010624001', '2024-09-27', '2024-06-18', '2025-02-10'),
(370, 'Cucumber shiny', 42, 40, NULL, 0, '0019979901', '2024-09-27', '2024-09-10', '2025-06-03'),
(371, 'Bitter Gourd Robusta', 35, 30, NULL, 0, '34549201004', '2024-09-27', '2024-09-25', '2025-03-31'),
(372, 'Tomato Shahenshah', 46, 30, NULL, 5, '8765449', '2024-09-28', '2024-08-15', '2025-03-25'),
(373, 'Tomato Virang', 46, 30, NULL, 0, 'xyz', '2024-09-29', '2024-09-28', '2025-03-31'),
(374, 'Tomato Virang', 46, 30, NULL, 0, '0242001156', '2024-09-30', '2024-07-24', '2025-04-17'),
(375, 'Tomato 1057', 46, 47, NULL, 0, '0019537671', '2024-09-30', '2024-07-11', '2025-03-09'),
(376, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-015', '2024-10-01', '2024-08-30', '2025-05-24'),
(377, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-010', '2024-10-01', '2024-06-17', '2025-03-11'),
(378, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-006', '2024-10-01', '2024-05-24', '2025-02-18'),
(379, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-011', '2024-10-03', '2024-06-24', '2025-03-18'),
(380, 'Cauliflower Mahima-80', 68, 30, NULL, 0, '392VO10001', '2024-10-03', '2024-09-02', '2025-05-20'),
(382, 'Bitter Gourd Bolero', 35, 37, NULL, 0, 'zzzz', '2024-10-04', '2024-10-04', '2025-05-31'),
(383, 'Watermelon Singham', 38, 37, NULL, 0, 'zzz', '2024-10-04', '2024-10-04', '2025-05-31'),
(384, 'Watermelon Simbha', 38, 38, NULL, 0, '0019534425', '2024-10-04', '2024-07-20', '2025-04-07'),
(385, 'Watermelon Simbha', 38, 38, NULL, 0, '0019691574', '2024-10-04', '2024-08-22', '2025-05-18'),
(386, 'Tomato Saaho', 46, 49, NULL, 0, '0019132598', '2024-10-05', '2024-02-17', '2024-11-14'),
(387, 'Tomato Baaho', 46, 47, NULL, 53, '0019511231', '2024-10-05', '2024-07-03', '2025-03-23'),
(388, 'Chilli Prachi', 37, 30, NULL, 0, 'KB0623-133', '2024-10-05', '2024-04-10', '2025-01-09'),
(389, 'Watermelon Singham', 38, 37, NULL, 0, 'R50270522-2-2', '2024-10-05', '2024-09-21', '2025-03-25'),
(390, 'Chilli Prachi', 37, 30, NULL, 0, 'RB-0123-30-3', '2024-10-05', '2024-09-28', '2025-06-25'),
(393, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'KO-82404', '2024-10-06', '2024-09-03', '2025-03-25'),
(394, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'KO-82407', '2024-10-06', '2024-09-03', '2025-03-25'),
(395, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5419', '2024-10-06', '2024-04-29', '2024-12-05'),
(396, 'Bitter Gourd Bolero', 35, 37, NULL, 0, 'DL-TS-PNQ-13-373', '2024-10-06', '2024-09-21', '2025-05-05'),
(397, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5421', '2024-10-09', '2024-09-30', '2025-05-05'),
(398, 'Cabbage Dollar', 40, 30, NULL, 0, 'DL-TS-PNQ-16-818', '2024-10-09', '2024-08-23', '2025-04-05'),
(399, 'Watermelon Bahubali', 38, 68, NULL, 0, 'SNX-2128', '2024-10-09', '2024-08-05', '2025-05-05'),
(400, 'Watermelon Bahubali', 38, 37, NULL, 0, 'SNX-2802', '2024-10-10', '2024-09-18', '2025-06-18'),
(401, 'Papya-Red Lady', 124, 30, NULL, 0, '8D90SA', '2024-10-11', '2024-10-07', '2025-03-17'),
(402, 'Chilli Navtej ', 37, 30, NULL, 0, '0000084129', '2024-10-11', '2024-05-10', '2024-12-28'),
(403, 'Chilli Lalpari ', 37, 30, NULL, 0, '1708', '2024-10-13', '2024-04-19', '2024-12-12'),
(404, 'Chilli Talwar', 37, 30, NULL, 0, '2302794', '2024-10-15', '2024-07-15', '2025-04-07'),
(405, 'Watermelon Vijay ( AW/02/001 )', 38, 37, NULL, 0, 'AO-1182', '2024-10-18', '2024-06-01', '2025-03-01'),
(406, 'Tomato Saaho', 46, 49, NULL, 0, '0019060502', '2024-10-19', '2024-10-11', '2025-06-12'),
(407, 'Watermelon Simbha', 38, 25, NULL, 0, '0019821337', '2024-10-19', '2024-09-25', '2025-06-22'),
(408, 'Tray Small-126', 59, 36, NULL, 1000, 'TS', '2024-10-20', '2024-10-20', '2025-03-31'),
(409, 'Chilli Shark-1', 37, 30, NULL, 240, '24762001', '2024-10-22', '2024-11-27', '2026-09-24'),
(410, 'Watermelon Maxx', 38, 50, NULL, 0, '19017670003', '2024-10-31', '2024-08-31', '2025-05-23'),
(411, 'Watermelon Maxx', 38, 50, NULL, 0, '40192170003', '2024-10-31', '2024-08-31', '2025-05-23'),
(412, 'Watermelon Maxx', 38, 50, NULL, 0, '18410200003', '2024-10-31', '2024-08-26', '2025-04-08'),
(413, 'Chilli Shark-1', 37, 30, NULL, 0, '23762104', '2024-10-31', '2024-10-15', '2025-06-24'),
(414, 'Tomato Myla', 46, 30, NULL, 0, '0019382232', '2024-10-31', '2024-10-10', '2025-04-10'),
(415, 'Chilli Balaram', 37, 102, NULL, 0, 'UGI-4393/24', '2024-10-31', '2024-10-19', '2025-07-10'),
(416, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-2022', '2024-10-31', '2024-10-16', '2025-07-16'),
(417, 'Chilli AK-47', 37, 30, NULL, 0, '402VOH0006', '2024-11-03', '2024-09-19', '2025-05-06'),
(418, 'Watermelon Prachand', 38, 37, NULL, 0, '2300725', '2024-11-04', '2024-08-16', '2025-05-04'),
(419, 'Muskmelon Kundan', 44, 37, NULL, 0, '6792-SH', '2024-11-04', '2024-10-17', '2025-06-03'),
(420, 'Watermelon Vijay ( AW/02/001 )', 38, 37, NULL, 0, 'Ao-1730', '2024-11-05', '2024-06-01', '2025-03-01'),
(421, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'AO-1607', '2024-11-05', '2024-06-01', '2025-02-15'),
(422, 'Watermelon Maxx', 38, 50, NULL, 0, '33748701004', '2024-11-07', '2024-09-29', '2025-05-28'),
(423, 'Muskmelon Kundan', 44, 37, NULL, 0, '5755-SO', '2024-11-07', '2024-10-02', '2025-06-11'),
(424, 'Watermelon Virat', 38, 37, NULL, 0, '000', '2024-11-07', '2024-11-07', '2025-03-31'),
(425, 'Cauliflower Tetris', 68, 29, NULL, 0, '0000', '2024-11-07', '2024-11-07', '2025-05-31'),
(426, 'Watermelon 1901', 38, 37, NULL, 0, 'KLJ280716K', '2024-11-09', '2024-10-05', '2025-06-24'),
(427, 'Tomato Virang', 46, 30, NULL, 0, '0242238002', '2024-11-10', '2024-08-12', '2025-05-09'),
(428, 'Marigold Yash Orenge', 36, 23, NULL, 0, '00000', '2024-11-10', '2024-11-10', '2025-04-30'),
(429, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'KO-5910822', '2024-11-11', '2024-09-03', '2025-03-25'),
(430, 'Chilli Prachi', 37, 30, NULL, 0, 'PB-0124-10', '2024-11-11', '2024-10-28', '2025-07-25'),
(431, 'Chilli Prachi', 37, 30, NULL, 0, 'RB-1222-18.5', '2024-11-11', '2024-09-09', '2025-06-25'),
(432, 'Cauliflower Tetris', 68, 29, NULL, 0, '0019773284', '2024-11-14', '2024-09-10', '2025-06-05'),
(433, 'Watermelon Maxx', 38, 38, NULL, 0, '40192000003', '2024-11-14', '2024-10-09', '2025-06-22'),
(434, 'Cucumbar Kafka', 42, 38, NULL, 0, '0019558715', '2024-11-14', '2024-07-23', '2025-04-15'),
(435, 'Cucumbar Soltane', 42, 21, NULL, 0, '19879640', '2024-11-14', '2024-11-14', '2025-06-14'),
(436, 'Watermelon Vijay ( AW/02/001 )', 38, 37, NULL, 0, 'AO-1718', '2024-11-14', '2024-06-01', '2025-03-01'),
(437, 'Watermelon Prachand', 38, 37, NULL, 0, '2300686', '2024-11-15', '2024-08-16', '2025-05-04'),
(438, 'Watermelon Maxx', 38, 50, NULL, 0, '40192060003', '2024-11-15', '2024-10-20', '2025-06-22'),
(439, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-2815', '2024-11-16', '2024-10-25', '2025-07-25'),
(440, 'Watermelon Prachand', 38, 37, NULL, 0, '2301189', '2024-11-16', '2024-08-05', '2025-05-04'),
(441, 'Chilli Talwar', 37, 30, NULL, 0, '2401287', '2024-11-17', '2024-06-27', '2025-03-16'),
(442, 'Watermelon Maxx', 38, 50, NULL, 0, '40191940003', '2024-11-17', '2024-10-25', '2025-07-12'),
(444, 'Papya-Red Lady', 124, 30, NULL, 0, '7D63SB', '2024-11-21', '2024-11-08', '2025-04-17'),
(445, 'Tomato Saaho', 46, 49, NULL, 0, '0019901175', '2024-11-21', '2024-10-23', '2025-07-13'),
(446, 'Watermelon Simbha', 38, 38, NULL, 0, '0019822106', '2024-11-21', '2024-09-25', '2025-06-23'),
(447, 'Watermelon Prachand', 38, 37, NULL, 0, '2250218', '2024-11-23', '2024-09-28', '2025-06-15'),
(448, 'Watermelon Prachand', 38, 37, NULL, 0, '2250342', '2024-11-23', '2024-11-07', '2025-07-27'),
(449, 'Watermelon Jigna Gold', 38, 37, NULL, 0, 'Test 123', '2024-11-25', '2024-11-01', '2025-03-31'),
(450, 'Sweet Pepper Viper', 41, 38, NULL, 0, '6671475', '2024-11-26', '2024-08-05', '2025-05-02'),
(451, 'Watermelon Singham', 38, 37, NULL, 0, '09-1124-205', '2024-11-26', '2024-11-19', '2025-05-25'),
(452, 'Watermelon Jigna Gold', 38, 37, NULL, 0, '24704-53', '2024-11-26', '2024-11-15', '2025-08-13'),
(454, 'Tomato Virang', 46, 30, NULL, 0, '0242577704', '2024-11-28', '2024-09-18', '2025-06-12'),
(455, 'Chilli 2132', 37, 31, NULL, 0, 'K2312-9-38', '2024-11-28', '2024-10-26', '2025-07-10'),
(456, 'Watermelon Maxx', 38, 50, NULL, 0, '40192130003', '2024-11-29', '2024-11-02', '2025-07-06'),
(457, 'Chilli Meera', 37, 30, NULL, 10, 'AO-1938', '2024-11-29', '2024-07-15', '2025-04-01'),
(458, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-8642', '2024-11-29', '2024-11-10', '2025-08-10'),
(459, 'Papya-WS-46', 124, 102, NULL, 0, '000000', '2024-11-29', '2024-11-29', '2025-06-30'),
(460, 'Chinese Cabbage Melody', 40, 30, NULL, 3, 'CC0031024001', '2024-11-29', '2024-10-01', '2025-06-14'),
(461, 'Broccoli Saki', 39, 29, NULL, 0, 'BR0061124002', '2024-11-29', '2024-11-08', '2025-07-15'),
(462, 'Cucumbar Shivalik', 42, 40, NULL, 0, 'UGI-4392/24', '2024-11-29', '2024-10-19', '2025-07-10'),
(463, 'Cucumbar Akamsha', 42, 40, NULL, 0, 'RP-23440', '2024-12-02', '2024-09-09', '2025-06-02'),
(464, 'Papya-WS-46', 124, 107, NULL, 0, 'TS-44-788', '2024-12-03', '2024-11-29', '2025-05-05'),
(465, 'Watermelon Maxx', 38, 50, NULL, 0, '40192010003', '2024-12-03', '2024-11-28', '2025-08-22'),
(466, 'Cucumbar - KCUH 002', 42, 40, NULL, 0, 'ILJ231229L', '2024-12-03', '2024-10-05', '2025-06-24'),
(467, 'Watermelon Vijay ', 38, 37, NULL, 0, 'AO-1883', '2024-12-03', '2024-06-01', '2025-03-01'),
(468, 'Watermelon Virat', 38, 37, NULL, 1, 'AO-1816', '2024-12-03', '2024-09-01', '2025-05-01'),
(469, 'Watermelon KSP-1358-Melody', 38, 37, NULL, 0, '2406682', '2024-12-03', '2024-10-28', '2025-07-20'),
(470, 'Watermelon Singham', 38, 37, NULL, 0, '6-1024-100', '2024-12-03', '2024-10-28', '2025-04-25'),
(471, 'Chilli Teja-4', 37, 30, NULL, 0, '0000092504', '2024-12-04', '2024-10-15', '2025-06-07'),
(472, 'Chilli Navtej ', 37, 30, NULL, 0, '0000094278', '2024-12-04', '2024-11-07', '2025-07-10'),
(473, 'Chilli Gauri', 37, 30, NULL, 0, '11111', '2024-12-04', '2024-11-29', '2025-08-19'),
(474, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5422', '2024-12-04', '2024-11-19', '2025-07-05'),
(475, 'Cucumbar Fadiya', 42, 38, NULL, 0, '666-5526', '2024-12-05', '2024-09-30', '2025-06-27'),
(476, 'Watermelon Surya', 38, 37, NULL, 0, 'SIS-214882', '2024-12-05', '2024-09-15', '2025-05-15'),
(477, 'Chilli Navtej ', 37, 30, NULL, 0, '0000094227', '2024-12-06', '2024-11-08', '2025-06-25'),
(478, 'Chilli Navtej ', 37, 30, NULL, 0, '0000094228', '2024-12-06', '2024-11-08', '2025-06-25'),
(479, 'Chilli Navtej ', 37, 30, NULL, 0, '0000094229', '2024-12-06', '2024-11-08', '2025-06-25'),
(480, 'Watermelon KSP-1358-Melody', 38, 37, NULL, 0, '2406387', '2024-12-06', '2024-09-14', '2025-06-01'),
(481, 'Watermelon KSP-1358-Melody', 38, 37, NULL, 0, '2406410', '2024-12-06', '2024-09-14', '2025-06-01'),
(482, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-6484', '2024-12-07', '2024-12-01', '2025-09-01'),
(483, 'Watermelon 1901', 38, 37, NULL, 18, 'KLK280724N', '2024-12-07', '2024-11-08', '2025-07-28'),
(484, 'Watermelon 1901', 38, 37, NULL, 0, 'KLK280729K', '2024-12-07', '2024-11-19', '2025-08-08'),
(485, 'Watermelon KSP-1358-Melody', 38, 37, NULL, 0, '2406644', '2024-12-07', '2024-11-29', '2025-08-17'),
(486, 'Watermelon KSP-1358-Melody', 38, 37, NULL, 0, '2406441', '2024-12-07', '2024-11-29', '2025-08-17'),
(487, 'Chilli Talwar', 37, 30, NULL, 0, '2408393', '2024-12-07', '2024-11-29', '2025-08-17'),
(488, 'Chilli Shark-1', 37, 30, NULL, 600, '24762002', '2024-12-09', '2024-12-07', '2026-09-24'),
(489, 'Tomato 6242', 46, 30, NULL, 0, '0019920581', '2024-12-10', '2024-10-22', '2025-07-20'),
(490, 'Chilli Gauri', 37, 30, NULL, 0, '60043902', '2024-12-10', '2024-11-29', '2025-07-19'),
(491, 'Watermelon Virat', 38, 37, NULL, 0, 'AO-1773', '2024-12-12', '2024-09-01', '2025-05-01'),
(492, 'Chilli prajwala', 37, 30, NULL, 0, '5555', '2024-12-13', '2024-12-13', '2025-05-13'),
(493, 'Muskmelon Raja', 44, 40, NULL, 5, 'SNX-8484', '2024-12-15', '2024-09-15', '2025-05-15'),
(494, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'KO-82406', '2024-12-15', '2024-09-03', '2025-03-25'),
(495, 'Chilli 2132', 37, 31, NULL, 0, 'K-2312-9-38', '2024-12-15', '2024-10-26', '2025-07-10'),
(496, 'Muskmelon WS-139', 44, 37, NULL, 4, 'DL-TS-PNQ-42-407', '2024-12-15', '2024-11-06', '2025-06-20'),
(497, 'Tomato -2352', 46, 49, NULL, 0, 'TTDVKR020A', '2024-12-15', '2023-11-04', '2024-07-26'),
(498, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'KO-5210823', '2024-12-15', '2024-09-03', '2025-03-25'),
(499, 'Cabbage Samrat', 40, 30, NULL, 0, 'LLHQIS-005Z', '2024-12-15', '2023-07-05', '2025-03-28'),
(500, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5423', '2024-12-15', '2024-12-02', '2025-07-20'),
(501, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'KO-52230823', '2024-12-16', '2024-09-03', '2025-03-25'),
(503, 'Tomato JK-811', 46, 30, NULL, 0, 'KBS', '2024-12-23', '2024-12-23', '2025-06-17'),
(504, 'Watermelon Maxx', 38, 38, NULL, 0, '40192120003', '2024-12-23', '2024-12-07', '2025-06-16'),
(505, 'Muskmelon Kundan', 44, 37, NULL, 0, '6746-SE', '2024-12-23', '2024-12-16', '2025-09-05'),
(506, 'Marigold Super Orange', 36, 38, NULL, 0, 'IN-0003970', '2024-12-23', '2024-10-16', '2025-07-13'),
(507, 'Chilli Gauri', 37, 30, NULL, 0, '60043951', '2024-12-24', '2024-12-16', '2025-09-10'),
(508, 'Chilli Pride', 37, 30, NULL, 0, '15859801', '2024-12-24', '2024-10-15', '2025-07-02'),
(509, 'Chilli Shark-1', 37, 30, NULL, 700, '2410709', '2024-12-24', '2024-12-18', '2026-09-24'),
(510, 'Cucumber shiny', 42, 40, NULL, 0, '15979901', '2024-12-26', '2024-09-10', '2025-06-03'),
(511, 'Tomato Salaar', 46, 30, NULL, 0, 'SK', '2024-12-26', '2024-12-26', '2025-06-17'),
(512, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-8880', '2024-12-27', '2024-12-15', '2025-08-15'),
(513, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-2110', '2024-12-27', '2024-12-01', '2025-09-01'),
(514, 'Chilli Prachi', 37, 30, NULL, 0, 'KB1224-9', '2025-01-01', '2024-12-21', '2025-09-20'),
(515, 'Marigold Akshada Yellow', 36, 38, NULL, 3, 'NCS-MGAY-3759-A3', '2025-01-01', '2024-12-24', '2025-09-17'),
(516, 'Marigold Akshada Yellow', 36, 38, NULL, 1, 'NCS-MGAY-3680-A1', '2025-01-01', '2024-05-08', '2025-02-01'),
(517, 'Chilli Talwar', 37, 30, NULL, 0, '2408518', '2025-01-01', '2024-12-07', '2025-08-24'),
(518, 'Tomato 6242', 46, 25, NULL, 0, '019920593', '2025-01-01', '2024-10-22', '2025-07-20'),
(519, 'Cauliflower Snow Quick', 68, 29, NULL, 0, 'SKB', '2025-01-01', '2025-01-01', '2025-09-30'),
(520, 'Tomato Saaho', 46, 49, NULL, 0, '00988990', '2025-01-03', '2024-11-11', '2025-08-07'),
(521, 'Papya-WS-46', 124, 107, NULL, 0, 'TS-44-789', '2025-01-03', '2024-12-30', '2025-06-05'),
(522, 'Cucumber shiny', 42, 40, NULL, 0, '16093901', '2025-01-04', '2024-11-05', '2025-07-29'),
(523, 'Cucumbar Shivalik', 42, 40, NULL, 0, 'UGI-4391-24', '2025-01-04', '2024-10-19', '2025-07-10'),
(524, 'Tomato JKTH-811', 46, 30, NULL, 0, 'MGK-64528L', '2025-01-04', '2024-10-21', '2025-04-05'),
(525, 'Papya-Red Lady', 124, 37, NULL, 20, '8D90SA-2', '2025-01-05', '2025-01-29', '2025-07-15'),
(526, 'Chilli US-730', 37, 31, NULL, 0, '34034401003', '2025-01-07', '2024-10-29', '2025-06-15'),
(527, 'Watermelon Guru', 38, 37, NULL, 20, 'SNX-6000', '2025-01-08', '2024-11-20', '2025-08-20'),
(528, 'Cauliflower Snow Quick', 68, 29, NULL, 0, '0019879699', '2025-01-08', '2024-10-08', '2025-06-20'),
(530, 'Chilli Shark-1', 37, 30, NULL, 810, '2410751', '2025-01-12', '2025-01-08', '2026-09-24'),
(531, 'Chilli Balaram', 37, 30, NULL, 240, 'UGI-1060-25', '2025-01-12', '2025-01-08', '2025-10-01'),
(532, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-1053-25', '2025-01-12', '2025-01-08', '2025-10-01'),
(533, 'Bitter Gourd Kaveri-406', 35, 37, NULL, 0, 'LLL220502-K', '2025-01-12', '2024-12-13', '2025-09-02'),
(534, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '34578305003', '2025-01-15', '2025-01-04', '2025-08-31'),
(535, 'Muskmelon Kundan', 44, 37, NULL, 3, 'UX0792T-YB', '2025-01-15', '2025-01-02', '2025-09-23'),
(536, 'Chilli Shark-1', 37, 30, NULL, 1, '2410733', '2025-01-15', '2025-01-02', '2025-09-14'),
(537, 'Chilli Talwar', 37, 30, NULL, 0, '2409801', '2025-01-15', '2024-12-23', '2025-09-15'),
(538, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'AO-1665', '2025-01-15', '2024-10-01', '2025-05-15'),
(540, 'Chilli Lalpari ', 37, 30, NULL, 26, '168', '2025-01-18', '2025-01-15', '2025-09-05'),
(541, 'Watermelon Maxx', 38, 50, NULL, 0, '40192090003', '2025-01-19', '2025-01-09', '2025-09-29'),
(543, 'Watermelon Black Boss', 38, 61, NULL, 0, 'PQR', '2025-01-25', '2025-01-25', '2025-09-25'),
(544, 'Cucumbar Shivalik', 42, 40, NULL, 9, 'UGI-5305/24', '2025-01-28', '2024-12-14', '2025-09-10'),
(545, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-1188-25', '2025-01-28', '2025-01-21', '2025-10-20'),
(546, 'Watermelon Black Boss', 38, 38, NULL, 0, '79', '2025-01-28', '2024-11-28', '2025-08-12'),
(547, 'Cauliflower 1522', 68, 30, NULL, 0, 'k.j', '2025-01-28', '2025-01-28', '2025-02-14'),
(548, 'Chilli AK-47', 37, 30, NULL, 0, '402VOL0002', '2025-01-29', '2024-12-06', '2025-08-23'),
(549, 'Watermelon Baahu', 38, 37, NULL, 0, 'SNX-4339', '2025-01-29', '2025-01-02', '2025-10-01'),
(550, 'Bitter Gourd Amanshri', 35, 21, NULL, 1, '35116401003', '2025-02-01', '2025-01-21', '2025-10-03'),
(551, 'Cabbage Red Jewel', 40, 30, NULL, 0, 'CB0091024005', '2025-02-01', '2024-10-04', '2025-06-14'),
(552, 'Watermelon Virat', 38, 37, NULL, 7, 'AO-2006', '2025-02-01', '2024-11-01', '2025-06-01'),
(553, 'Cauliflower-1522', 68, 30, NULL, 0, '0020139766', '2025-02-01', '2025-02-03', '2025-09-16'),
(554, 'Chilli Jewelary ', 37, 30, NULL, 0, '24NH201(PM)-1', '2025-02-01', '2025-01-01', '2025-09-16'),
(555, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-021', '2025-02-01', '2024-09-28', '2025-06-22'),
(556, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5424', '2025-02-02', '2025-01-27', '2025-09-05'),
(557, 'Tomato Champ-33', 46, 47, NULL, 0, '40620100002', '2025-02-02', '2025-01-16', '2025-10-03'),
(558, 'Cucumbar Fadiya', 42, 38, NULL, 0, '06740677', '2025-02-04', '2025-01-15', '2025-11-12'),
(559, 'Cucumbar Nazia', 42, 108, NULL, 0, 'IN0011989', '2025-02-04', '2025-01-25', '2025-10-12'),
(560, 'Chilli Anokhi', 37, 30, NULL, 0, 'sks', '2025-02-05', '2025-02-05', '2025-10-05'),
(561, 'Papya-Apsara', 124, 30, NULL, 3, '24-101', '2025-02-05', '2025-01-30', '2025-11-27'),
(562, 'Marigold Shrivalli', 36, 38, NULL, 20, '24-026', '2025-02-05', '2024-06-15', '2025-03-11'),
(563, 'Marigold Laxmi Genco ', 36, 38, NULL, 20, '24-077', '2025-02-05', '2024-12-22', '2025-10-19'),
(564, 'Marigold Basanti', 36, 38, NULL, 10, '24-080', '2025-02-05', '2024-12-26', '2025-10-23'),
(565, 'Watermelon Force-9', 38, 38, NULL, 0, '35470101004', '2025-02-08', '2025-01-30', '2025-09-23'),
(566, 'Chilli Adira', 37, 30, NULL, 0, 'Ap', '2025-02-09', '2025-02-09', '2025-08-01'),
(567, 'Papya-WS-46', 124, 107, NULL, 0, 'TS-44-790', '2025-02-10', '2025-02-01', '2025-07-20'),
(568, 'Zukini Orelia', 125, 109, NULL, 5, 'J-80157', '2025-02-10', '2024-05-21', '2025-02-05'),
(569, 'Zukini Himani', 125, 40, NULL, 4, 'DL-TS-PNQ-37-240', '2025-02-10', '2024-09-21', '2025-05-05'),
(570, 'Watermelon MHWM-03', 38, 37, NULL, 4, '0000096738', '2025-02-10', '2024-12-24', '2025-08-28'),
(571, 'Chilli 2132', 37, 29, NULL, 0, 'K2404-15-3', '2025-02-13', '2024-12-14', '2025-08-25'),
(572, 'Cabbage Videshi', 40, 30, NULL, 3, 'DL-ANNAJI-PNQ-16-1955', '2025-02-13', '2024-08-09', '2025-03-20'),
(573, 'Chilli Aston', 37, 30, NULL, 0, 'KJ', '2025-02-13', '2025-02-13', '2025-09-30'),
(574, 'Watermelon Maxx', 38, 50, NULL, 0, '40192100003', '2025-02-19', '2025-01-27', '2025-09-29'),
(575, 'Tomato SVTD-8323', 46, 49, NULL, 0, '0', '2025-02-21', '2025-02-21', '2025-08-01'),
(576, 'Tomato SVTD-8323', 46, 49, NULL, 0, '0243333288', '2025-02-23', '2024-11-30', '2025-08-27'),
(578, 'Chilli Jewelary ', 37, 30, NULL, 0, '24NH201(PM)-12', '2025-02-23', '2024-12-02', '2025-08-15'),
(579, 'Chilli Anokhi', 37, 30, NULL, 0, 'HP0070125004', '2025-02-23', '2025-01-31', '2025-09-12'),
(580, 'Papya Shabnam', 124, 110, NULL, 0, 'DL-90557/00000/00', '2025-02-23', '2024-10-24', '2025-04-18'),
(581, 'Papya-Red Lady', 124, 37, NULL, 0, '9D10SA', '2025-02-25', '2025-02-10', '2025-07-29'),
(582, 'Capsicum Indus 11', 41, 23, NULL, 0, '450', '2025-02-25', '2025-02-11', '2025-10-26'),
(583, 'Capsicum Paladin', 41, 25, NULL, 11, '0020098929', '2025-02-26', '2024-12-13', '2025-09-04'),
(584, 'Papya-WS-46', 124, 110, NULL, 0, 'TS-44-791', '2025-02-27', '2025-02-21', '2025-08-30'),
(585, 'Papya-WS-46', 124, 110, NULL, 0, 'TS-44-792', '2025-02-27', '2025-02-27', '2025-08-30'),
(586, 'Papya-WS-46', 124, 110, NULL, 0, 'TS-44-793', '2025-02-27', '2025-02-27', '2025-08-30'),
(587, 'Watermelon Baahu', 38, 37, NULL, 124, 'SNX-4402', '2025-02-27', '0025-12-22', '2025-10-22'),
(588, 'Bitter Gourd US 1315', 35, 22, NULL, 0, '33765202005', '2025-02-28', '2024-12-05', '2025-08-17'),
(589, 'Tomato 6242', 46, 47, NULL, 0, '0020041027', '2025-02-28', '2024-12-03', '2025-08-25'),
(590, 'Tomato Atharva', 46, 49, NULL, 0, '0242856335', '2025-02-28', '2024-10-21', '2025-07-10'),
(591, 'Tomato Power Up', 46, 38, NULL, 0, '34869901003', '2025-02-28', '2025-01-31', '2025-08-30'),
(592, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'AO-1668', '2025-03-02', '2025-01-01', '2025-08-16'),
(593, 'Chilli Adira', 37, 30, NULL, 25, '242425812', '2025-03-02', '2025-02-19', '2025-11-04'),
(594, 'Chilli Aston', 37, 30, NULL, 0, 'RP22504', '2025-03-02', '2024-12-30', '2025-09-23'),
(595, 'Tomato 6242', 46, 47, NULL, 0, '0020168859', '2025-03-02', '2025-01-18', '2025-10-09'),
(596, 'Cabbage Dollar', 40, 30, NULL, 0, 'DL-TS-PNQ-16-824', '2025-03-04', '2025-02-07', '2025-09-20'),
(597, 'Chilli Teja-4', 37, 30, NULL, 0, '0000097194', '2025-03-05', '2025-01-23', '2025-09-01'),
(598, 'papaya Sapna F1', 124, 109, NULL, 1, '4418383', '2025-03-06', '2025-03-06', '2025-09-30'),
(599, 'papaya Ameena', 124, 110, NULL, 0, 'DL93457/00000/00', '2025-03-06', '2025-01-10', '2025-06-10'),
(601, 'Chilli Mahatej', 37, 102, NULL, 0, '1AZ6', '2025-03-08', '2025-03-01', '2025-05-15'),
(602, 'Tomato 6242', 46, 25, NULL, 0, '0020068605', '2025-03-10', '2024-12-06', '2025-08-28'),
(603, 'Chilli Mahatej', 37, 30, NULL, 0, 'GRB-ILN-06', '2025-03-11', '2025-01-28', '2025-08-30'),
(604, 'Bitter Gourd US 1315', 35, 21, NULL, 0, '34075190004', '2025-03-15', '2025-03-04', '2025-11-09'),
(605, 'Marigold Yellow Star', 36, 38, NULL, 0, 'MYS', '2025-03-16', '2025-03-16', '2025-09-30'),
(606, 'Chilli Teja-4', 37, 30, NULL, 24, '0000097572', '2025-03-16', '2025-01-23', '2025-09-01'),
(607, 'Papya-Red Lady', 124, 37, NULL, 0, '6D44-SR', '2025-03-18', '2025-03-12', '2025-09-09'),
(608, 'Chilli 1056', 37, 30, NULL, 0, '6501', '2025-03-18', '2025-03-18', '2025-09-30'),
(609, 'Tomato Saaho', 46, 25, NULL, 0, '0019938785', '2025-03-20', '2024-10-29', '2025-07-24'),
(610, 'Cauliflower-1522', 68, 29, NULL, 0, '0020267254', '2025-03-20', '2025-03-06', '2025-12-03'),
(611, 'Cauliflower-1522', 68, 25, NULL, 0, '0020244606', '2025-03-20', '2025-02-25', '2025-11-10'),
(612, 'Brinjal Triveni', 115, 30, NULL, 0, 'BT', '2025-03-20', '2025-03-20', '2025-09-30'),
(613, 'Chilli 1525', 37, 102, NULL, 0, 'SNX-2222', '2025-03-21', '2025-03-05', '2025-12-04'),
(614, 'Chilli Fire-50', 37, 30, NULL, 0, 'SNX-66842', '2025-03-21', '2025-01-22', '2025-10-22'),
(615, 'Chilli Laxmi', 37, 30, NULL, 0, 'SNX-20228', '2025-03-21', '2025-01-22', '2025-10-22'),
(616, 'Chilli Aston', 37, 30, NULL, 10, 'RP-21855', '2025-03-21', '2025-03-15', '2025-12-08'),
(617, 'Chilli Jewelary ', 37, 30, NULL, 0, '24NH162(PM)-9-R', '2025-03-21', '2025-03-01', '2025-08-13'),
(618, 'Marigold Yellow Star', 36, 27, NULL, 2, 'MGO-180125005', '2025-03-24', '2025-01-15', '2025-09-14'),
(619, 'Marigold Yellow Star', 36, 23, NULL, 0, 'MGO-180125007', '2025-03-24', '2025-01-15', '2025-09-14'),
(620, 'Marigold Amber', 36, 50, NULL, 0, '4369', '2025-03-24', '2025-02-19', '2025-07-18'),
(621, 'Brinjal Trishul', 115, 30, NULL, 0, 'B T', '2025-03-25', '2025-03-25', '2025-09-30'),
(622, 'Bitter Gourd Robusta', 35, 22, NULL, 0, '34981301004', '2025-03-28', '2025-01-10', '2025-08-22'),
(623, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5430', '2025-03-29', '2025-03-12', '2025-10-20'),
(624, 'Tomato Aryaman', 46, 49, NULL, 0, '0250572255', '2025-04-02', '2025-02-27', '2025-11-25');
INSERT INTO `items_master` (`item_id`, `item_name`, `category_id`, `variation_id`, `unit_price`, `quantity_in_stock`, `item_code`, `created_date`, `date_of_manufacture`, `expiry_date`) VALUES
(625, 'Tomato Guru', 46, 30, NULL, 35, 'AO-1470', '2025-04-03', '2025-01-01', '2025-08-15'),
(626, 'Chilli US-730', 37, 31, NULL, 0, '40812140001', '2025-04-06', '2025-03-14', '2025-11-23'),
(627, 'Capsicum Indus 11', 41, 112, NULL, 0, '452', '2025-04-08', '2025-03-18', '2025-12-02'),
(629, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-029', '2025-04-13', '2024-11-27', '2025-08-21'),
(630, 'Capsicum Indus 11', 41, 23, NULL, 0, '453', '2025-04-13', '2025-03-20', '2025-12-04'),
(631, 'Bitter Gourd Amanshri', 35, 21, NULL, 0, '40696980002', '2025-04-13', '2025-02-15', '2025-11-02'),
(632, 'Brinjal Arihant', 115, 30, NULL, 0, 'K-236-68295', '2025-04-14', '2024-12-23', '2025-09-21'),
(633, 'Marigold Ashtagandha +', 36, 23, NULL, 0, '1344', '2025-04-16', '2025-02-28', '2025-08-12'),
(634, 'Marigold Super Orange', 36, 23, NULL, 0, 'IN0003952', '2025-04-16', '2024-10-16', '2025-07-13'),
(635, 'Brinjal Virat', 115, 30, NULL, 0, 'BV', '2025-04-18', '2025-04-18', '2025-12-31'),
(636, 'Brinjal Gulshan', 115, 30, NULL, 0, 'BG', '2025-04-18', '2025-04-18', '2025-12-31'),
(637, 'Brinjal Sampada', 115, 30, NULL, 0, 'BS', '2025-04-18', '2025-04-18', '2025-12-31'),
(638, 'Brinjal Virat', 115, 30, NULL, 0, 'PV-027', '2025-04-19', '2025-03-13', '2025-12-07'),
(639, 'Brinjal Sampada', 115, 30, NULL, 0, 'PBS-019', '2025-04-19', '2025-03-04', '2025-11-26'),
(640, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5431', '2025-04-20', '2025-03-17', '2025-10-20'),
(641, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'AO-1666', '2025-04-21', '2025-01-01', '2025-11-01'),
(642, 'Tomato Aryaman', 46, 49, NULL, 0, '0250991167', '2025-04-22', '2025-04-10', '2026-01-08'),
(643, 'Bitter Gourd Atharva', 35, 37, NULL, 2, 'SNX-2824', '2025-04-23', '2025-03-05', '2025-12-04'),
(644, 'Tomato Aryaman', 46, 30, NULL, 0, '0251064236', '2025-04-26', '2025-04-17', '2026-01-15'),
(645, 'Tomato Bhumika', 46, 30, NULL, 0, 'SNX-2008', '2025-04-27', '2025-04-08', '2026-01-08'),
(646, 'Capsicum Intruder', 41, 31, NULL, 10, '0020312908', '2025-04-27', '2025-03-24', '2025-11-30'),
(647, 'Tomato Saaho', 46, 49, NULL, 0, '0020226882', '2025-04-27', '2025-02-21', '2025-11-12'),
(648, 'Cauliflower-1522', 68, 25, NULL, 0, '0020278998', '2025-04-27', '2025-03-13', '2025-12-07'),
(649, 'Cucumbar Sujata', 42, 21, NULL, 0, 'BS-42-22-5432', '2025-04-28', '2025-04-03', '2025-11-20'),
(650, 'Cucumber Rizwan', 42, 114, NULL, 1, '82-RZ', '2025-04-30', '2025-04-25', '2025-12-25'),
(651, 'Cucumbar Sujata', 42, 21, NULL, 1, 'BS-42-22-5435', '2025-04-30', '2025-04-26', '2025-12-05'),
(652, 'Marigold Amber', 36, 50, NULL, 0, '4538', '2025-05-01', '2025-04-10', '2025-09-09'),
(653, 'Tomato Meghdoot-2048', 46, 49, NULL, 0, '0020266982', '2025-05-01', '2025-03-05', '2025-12-03'),
(656, 'Brinjal 2710', 115, 30, NULL, 0, 'sample', '2025-05-04', '2025-05-01', '2025-06-04'),
(657, 'Brinjal Sampada', 115, 30, NULL, 0, 'PBS-020', '2025-05-04', '2025-05-01', '2025-06-06'),
(658, 'Brinjal Virat', 115, 30, NULL, 0, 'PV-025', '2025-05-04', '2025-04-30', '2025-06-09'),
(659, 'Cabbage Saint', 40, 30, NULL, 0, '0250645220', '2025-05-04', '2025-03-06', '2025-12-04'),
(660, 'Cucumbar Nazia', 42, 30, NULL, 0, 'IN0018241', '2025-05-04', '2025-04-26', '2025-12-30'),
(661, 'Chilli Gauri', 37, 30, NULL, 0, '15867853', '2025-05-06', '2025-04-18', '2025-12-27'),
(662, 'Marigold Ashtagandha +', 36, 30, NULL, 0, '1290', '2025-05-06', '2025-02-18', '2025-08-02'),
(663, 'Marigold Ashtagandha +', 36, 38, NULL, 0, '1289', '2025-05-06', '2025-02-18', '2025-08-02'),
(664, 'Marigold Ashtagandha +', 36, 50, NULL, 0, '1235', '2025-05-06', '2025-02-12', '2025-07-27'),
(665, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-028', '2025-05-07', '2024-11-26', '2025-08-20'),
(666, 'Cabbage Dollar', 40, 30, NULL, 0, 'DLTSPNQ16826', '2025-05-16', '2025-04-10', '2025-11-20'),
(667, 'Tomato Aryaman', 46, 30, NULL, 0, '0251074814', '2025-05-16', '2025-04-17', '2026-01-16'),
(668, 'Tomato Saaho', 46, 30, NULL, 0, '0020383965', '2025-05-16', '2025-04-17', '2025-12-17'),
(669, 'Tomato Saaho', 46, 30, NULL, 0, '0020383534', '2025-05-16', '2025-04-16', '2025-12-17'),
(671, 'Chilli Gauri', 37, 30, NULL, 0, '15867952', '2025-05-17', '2025-04-18', '2025-12-27'),
(673, 'Brinjal 704', 115, 30, NULL, 0, '704', '2025-05-19', '2025-05-19', '2025-12-31'),
(674, 'Marigold Dream Yellow ', 36, 23, NULL, 0, 'AO-2199-T5', '2025-05-21', '2025-04-01', '2025-12-01'),
(675, 'Brinjal NO 704', 115, 30, NULL, 0, '0000098138', '2025-05-22', '2025-05-18', '2025-12-31'),
(676, 'Brinjal Bartok', 115, 38, NULL, 0, '6745585', '2025-05-22', '2025-07-03', '2026-03-03'),
(677, 'Tomato Bhumika', 46, 30, NULL, 131, 'SNX-75406', '2025-05-22', '2025-05-02', '2026-02-02'),
(679, 'Marigold parag', 36, 23, NULL, 1, 'MP', '2025-05-23', '2025-05-01', '2025-12-31'),
(682, 'Cabbage Veer 333', 40, 30, NULL, 0, 'CV303', '2025-05-23', '2025-05-23', '2025-12-31'),
(683, 'Capsicum Excel', 41, 30, NULL, 0, 'SP0010425002', '2025-05-25', '2025-04-25', '2025-12-11'),
(684, 'Cabbage Euro-2', 40, 30, NULL, 30, '362VPC0012', '2025-05-26', '2025-03-28', '2025-12-13'),
(685, 'Chilli Talwar', 37, 30, NULL, 0, '2503816', '2025-05-29', '2025-04-16', '2026-01-06'),
(686, 'Marigold Ashtagandha +', 36, 23, NULL, 0, '1459', '2025-05-29', '2025-04-18', '2025-10-02'),
(687, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-044', '2025-05-29', '2025-05-13', '2026-02-07'),
(689, 'Chilli Pukhraj', 37, 30, NULL, 0, 'SNX4882', '2025-05-30', '2025-02-21', '2025-09-27'),
(690, 'Marigold Pushparaj', 36, 38, NULL, 0, 'SIS-2862', '2025-06-02', '2025-04-18', '2025-12-18'),
(691, 'Cauliflower 2115', 68, 30, NULL, 0, 'CF', '2025-06-02', '2025-06-02', '2026-03-01'),
(692, 'Marigold Tennis Ball', 36, 23, NULL, 0, '342', '2025-06-03', '2025-02-22', '2025-08-06'),
(693, 'Brinjal Harsh', 115, 30, NULL, 0, 'DL91746/00000/00', '2025-06-04', '2024-06-24', '2025-06-07'),
(694, 'Flawar KCAH-2115', 68, 30, NULL, 30, 'LMA-217455-k', '2025-06-04', '2025-01-29', '2025-10-18'),
(696, 'Tomato ABHI SV-405', 46, 30, NULL, 0, 'TMO-100530', '2025-06-19', '2025-05-17', '2026-01-29'),
(697, 'Watermelon Simbha', 38, 25, NULL, 0, '20219065', '2025-06-21', '2025-02-11', '2025-11-07'),
(699, 'Tomato Animesh', 46, 47, NULL, 0, '0020510432', '2025-06-22', '2025-05-21', '2026-02-18'),
(700, 'Marigold Dream Yellow ', 36, 23, NULL, 3, 'AO-2426', '2025-06-23', '2025-06-10', '2026-01-10'),
(701, 'Marigold Pitamber ', 36, 23, NULL, 0, '796', '2025-06-23', '2025-06-07', '2025-11-22'),
(703, 'Chilli Talwar', 37, 30, NULL, 0, '2410022', '2025-06-24', '2025-03-12', '2025-12-02'),
(704, 'Chilli Talwar', 37, 30, NULL, 0, '2500417', '2025-06-24', '2025-03-12', '2025-12-02'),
(705, 'Cucumbar Fadiya', 42, 38, NULL, 0, '6740677', '2025-06-24', '2025-01-15', '2025-10-12'),
(706, 'Tomato Saaho', 46, 49, NULL, 0, '0020561928', '2025-06-26', '2025-06-04', '2026-02-27'),
(707, 'Tomato Saaho', 46, 25, NULL, 0, '0020590005', '2025-06-26', '2025-06-18', '2026-03-10'),
(708, 'Cauliflower CFL 6099', 68, 25, NULL, 0, '0020566373', '2025-06-26', '2025-06-12', '2026-02-23'),
(709, 'Watermelon Simbha', 38, 38, NULL, 0, '0020299518', '2025-06-26', '2025-03-18', '2025-12-14'),
(710, 'Cauliflower Dhaval-043', 68, 30, NULL, 50, 'IN-0019665', '2025-06-30', '2025-05-08', '2025-12-18'),
(711, 'Marigold Pitamber ', 36, 23, NULL, 0, '847', '2025-06-30', '2025-06-24', '2025-12-08'),
(712, 'Cauliflower White Flash', 68, 47, NULL, 32, 'CF0110625005', '2025-06-30', '2025-06-23', '2026-02-12'),
(713, 'Tomato Pari', 46, 47, NULL, 0, '40620060002', '2025-07-01', '2025-04-08', '2025-12-19'),
(714, 'Cauliflower-1522', 68, 25, NULL, 0, '0020326020', '2025-07-01', '2025-03-28', '2025-12-05'),
(715, 'Tomato Saaho', 46, 101, NULL, 0, '0020591186', '2025-07-01', '2025-06-19', '2026-02-27'),
(716, 'Marigold Ashtagandha +', 36, 23, NULL, 1, '1456', '2025-07-01', '2025-04-14', '2025-09-30'),
(717, 'Marigold Ashtagandha +', 36, 23, NULL, 1, '1457', '2025-07-01', '2025-04-14', '2025-09-30'),
(718, 'Tomato HY NO. 906', 46, 30, NULL, 25, '000105943', '2025-07-01', '2025-06-10', '2026-01-28'),
(719, 'Tomato Saaho', 46, 25, NULL, 0, '0020435919', '2025-07-01', '2025-04-28', '2026-01-04'),
(720, 'Tomato Saaho', 46, 49, NULL, 0, '0020562045', '2025-07-01', '2025-06-10', '2026-02-27'),
(722, 'Tomato Aryaman', 46, 30, NULL, 0, '0251716601', '2025-07-03', '2025-06-23', '2026-03-19'),
(723, 'Cabbage Saint', 40, 30, NULL, 49, '0251478962', '2025-07-03', '2025-05-28', '2026-02-26'),
(727, 'Cabbage Dollar', 40, 30, NULL, 0, 'DL-TS-PNQ-16-829', '2025-07-05', '2025-06-24', '2025-07-05'),
(728, 'Marigold Orange SW-512', 36, 50, NULL, 0, 'GO60000097', '2025-07-05', '2025-06-23', '2026-02-16'),
(729, 'Marigold Yellow SW-513', 36, 50, NULL, 0, 'G120000074', '2025-07-05', '2025-02-25', '2025-10-26'),
(730, 'Capsicum Monalisa', 41, 30, NULL, 2, 'CM', '2025-07-05', '2025-07-05', '2026-03-31'),
(731, 'Tomato EZ- 9120', 46, 30, NULL, 0, 'EZ', '2025-07-05', '2025-07-01', '2026-03-31'),
(732, 'Cauliflower Sweet Heart', 68, 30, NULL, 0, 'SH', '2025-07-05', '2025-07-05', '2026-03-31'),
(733, 'Chilli Navtej ', 37, 30, NULL, 53, '0000105690', '2025-07-05', '2025-06-12', '2026-03-07'),
(734, 'Marigold Amber', 36, 50, NULL, 0, '5116', '2025-07-07', '2025-05-28', '2025-10-27'),
(736, 'Cabbage Saint', 40, 30, NULL, 0, '0251344377', '2025-07-08', '2025-05-15', '2026-02-13'),
(737, 'Cucumber shiny', 42, 40, NULL, 0, '60269951', '2025-07-08', '2025-03-25', '2025-12-16'),
(738, 'Marigold Prime Orenge', 36, 50, NULL, 0, 'MPO', '2025-07-10', '2025-07-10', '2026-02-10'),
(739, 'Tomato Aryaman', 46, 30, NULL, 0, '0251158335', '2025-07-11', '2025-04-26', '2026-01-24'),
(740, 'Cauliflower Sweet Heart', 68, 30, NULL, 0, '0000106690', '2025-07-12', '2025-07-03', '2026-02-28'),
(741, 'Tur', 127, 30, NULL, 30000, 'T', '2025-07-15', '2025-07-15', '2025-07-15'),
(742, 'Tomato Pari', 46, 47, NULL, 0, '35473705003', '2025-07-18', '2025-06-20', '2026-01-03'),
(743, 'Marigold parag', 36, 23, NULL, 0, 'SNX-2422', '2025-07-18', '2025-04-22', '2025-12-22'),
(744, 'Cabbage Lotus', 40, 30, NULL, 0, 'NUM-30922090', '2025-07-18', '2025-06-05', '2026-02-22'),
(745, 'Marigold Yash Orenge', 36, 23, NULL, 3, 'AO-2357-T-2', '2025-07-20', '2025-06-20', '2026-01-10'),
(746, 'Marigold Dream Yellow ', 36, 23, NULL, 7, 'AO-2227', '2025-07-20', '2025-07-15', '2026-02-15'),
(747, 'Tomato Aryaman', 46, 30, NULL, 0, '0251716606', '2025-07-21', '2025-06-25', '2026-03-19'),
(748, 'Tomato Adhiraaj', 46, 49, NULL, 0, '0251012022', '2025-07-21', '2025-04-16', '2026-01-10'),
(749, 'Marigold Aakash Orenge', 36, 50, NULL, 0, 'AO', '2025-07-27', '2025-07-01', '2026-02-28'),
(750, 'Cauliflower CFL 6099', 68, 25, NULL, 10, '0020614063', '2025-07-31', '2025-06-24', '2026-03-04'),
(751, 'Tomato 1057', 46, 47, NULL, 0, '0020591163', '2025-08-01', '2025-06-20', '2026-03-13'),
(752, 'Cauliflower Shrawan', 68, 30, NULL, 0, '392VPG0001', '2025-08-05', '2025-07-01', '2026-03-18'),
(753, 'Cucumber shiny', 42, 40, NULL, 0, '60269955', '2025-08-07', '2025-06-09', '2026-03-06'),
(754, 'Brinjal Bartok', 115, 38, NULL, 0, '668-3898', '2025-08-07', '2025-07-26', '2026-04-24'),
(755, 'Cucumbar Akamsha', 42, 40, NULL, 5, 'RP-24305', '2025-08-07', '2025-07-27', '2026-04-20'),
(756, 'Cucumbar Nazia', 42, 108, NULL, 0, 'IN-0018241', '2025-08-10', '2025-04-26', '2025-12-30'),
(757, 'Cucumbar Sagar', 42, 21, NULL, 0, '6807520325015162730', '2025-08-10', '2025-07-02', '2026-03-29'),
(758, 'Capsicum Huntington', 41, 31, NULL, 0, 'CH', '2025-08-12', '2025-08-12', '2026-03-31'),
(759, 'Tomato Charming Red', 46, 30, NULL, 2, '2 TL-2-2403-03', '2025-08-16', '2025-08-12', '2026-04-29'),
(760, 'Cucumber shiny', 42, 40, NULL, 1, '60270353', '2025-08-16', '2025-06-17', '2026-03-10'),
(761, 'Tomato Virang', 46, 30, NULL, 0, '0252036513', '2025-08-18', '2025-07-28', '2026-04-21'),
(762, 'Chilli-UG-345', 37, 30, NULL, 0, 'UGI-3036-25', '2025-08-18', '2025-08-12', '2026-05-10'),
(763, 'Marigold Eden Orange [ IMP ]', 36, 50, NULL, 0, 'NUA-92516795', '2025-08-19', '2025-04-10', '2025-12-27'),
(764, 'Tomato Virang', 46, 30, NULL, 0, '0252036511', '2025-08-24', '2025-07-28', '2026-04-21'),
(765, 'Chilli Talwar', 37, 30, NULL, 0, '2501838', '2025-08-24', '2025-05-07', '2026-01-27'),
(766, 'Marigold Super Orange ', 36, 38, NULL, 0, 'IN-0025537', '2025-08-25', '2025-06-18', '2026-03-04'),
(767, 'Cucumber shiny', 42, 40, NULL, 0, '60270354', '2025-08-27', '2025-07-23', '2026-04-10'),
(768, 'Tomato Charming Red', 46, 30, NULL, 1, '2 TL-2-2505-03', '2025-08-27', '2025-06-26', '2026-03-18'),
(769, 'Brinjal Bartok', 115, 38, NULL, 0, '674-5585', '2025-08-28', '2025-06-05', '2026-03-03'),
(770, 'Capsicum OSP-1011 ORBI-Genetics', 41, 30, NULL, 0, 'OSP', '2025-08-28', '2025-08-28', '2026-03-31'),
(771, 'Chilli Balaram', 37, 30, NULL, 0, 'UGI-1139-25', '2025-08-28', '2025-01-08', '2025-10-01'),
(772, 'Tomato Charming Red', 46, 30, NULL, 90, '2 TL-2-2505-06', '2025-08-30', '2025-08-20', '2026-05-17'),
(773, 'Tomato Saaho', 46, 49, NULL, 1, '0020742810', '2025-08-30', '2025-08-21', '2026-05-10'),
(774, 'Cupsicum ORB 1011', 41, 38, NULL, 0, 'OS-GEM GOLD A84901G04', '2025-08-31', '2025-03-28', '2025-12-04'),
(775, 'Marigold Super Orange ', 36, 23, NULL, 1, 'IN-0011919', '2025-09-02', '2025-01-23', '2025-10-19'),
(776, 'Brinjal Bartok', 115, 38, NULL, 0, '6683903', '2025-09-05', '2025-08-25', '2026-05-22'),
(777, 'Chilli Gauri', 37, 30, NULL, 0, '60658552', '2025-09-05', '2026-08-01', '2026-04-25'),
(778, 'Cucumbar Nazia', 42, 30, NULL, 0, 'IN0029361', '2025-09-05', '2025-08-21', '2026-05-20'),
(779, 'Tomato Virang', 46, 30, NULL, 0, '0252264040', '2025-09-09', '2025-08-20', '2026-05-13'),
(780, 'Tomato EZ- 9120', 46, 30, NULL, 0, '522.025', '2025-09-09', '2025-06-23', '2026-03-20'),
(781, 'Sweet Pepper Viper', 41, 38, NULL, 0, '671.8288', '2025-09-09', '2025-08-25', '2026-05-22'),
(783, 'Chilli-UG-345', 37, 30, NULL, 0, '3224/25', '2025-09-10', '2025-09-02', '2026-06-01'),
(784, 'Cucumbar Sagar', 42, 30, NULL, 0, '68045203258902751', '2025-09-10', '2025-04-28', '2026-01-23'),
(785, 'Cucumbar Sagar', 42, 30, NULL, 0, '6807520325015162744', '2025-09-10', '2025-07-02', '2026-03-29'),
(786, 'Papya-WS-46', 124, 21, NULL, 0, 'TS-44871', '2025-09-11', '2025-09-06', '2026-02-20'),
(790, 'Muskmelon Boby', 44, 37, NULL, 0, 'boby', '2025-09-11', '2025-09-11', '2026-03-31'),
(792, 'Cucumber shiny', 42, 40, NULL, 0, '60270355', '2025-09-15', '2025-08-16', '2026-05-06'),
(793, 'cucumbar GURAKHA', 42, 30, NULL, 50, 'TR0725720550049', '2025-09-16', '2025-06-25', '2026-03-19'),
(794, 'Brinjal Bartok', 115, 30, NULL, 0, '668.3903', '2025-09-16', '2025-08-25', '2026-05-22'),
(795, 'Sweet Pepper Viper', 41, 38, NULL, 0, '6718288', '2025-09-18', '2025-09-12', '2026-06-10'),
(796, 'Muskmelon Bobby', 44, 37, NULL, 0, 'SD1736T-WE', '2025-09-23', '2025-09-12', '2026-05-13'),
(797, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '35864701003', '2025-09-24', '2025-08-16', '2026-04-13'),
(798, 'Watermelon 1901', 38, 37, NULL, 0, 'LMI-270208K', '2025-09-26', '2025-09-15', '2026-06-04'),
(799, 'Watermelon Simbha', 38, 38, NULL, 0, '0020730227', '2025-09-26', '2025-08-13', '2026-05-05'),
(800, 'Capsicum Kaamos', 41, 38, NULL, 0, '0020723470', '2025-09-26', '2025-08-05', '2026-04-17'),
(801, 'Watermelon Simbha', 38, 38, NULL, 0, '0020846702', '2025-09-27', '2025-09-18', '2026-06-16'),
(802, 'Watermelon Vijay ( AW/02/001 )', 38, 37, NULL, 10, 'AO-2724', '2025-10-01', '2025-05-01', '2026-04-01'),
(803, 'Muskmelon Bindu', 44, 40, NULL, 60, 'AO-2817', '2025-10-01', '2025-09-01', '2026-04-01'),
(804, 'Watermelon Simbha', 38, 25, NULL, 0, '0020855710', '2025-10-01', '2025-09-23', '2026-06-21'),
(805, 'Cupsicum ORB 1011', 41, 38, NULL, 0, 'GEM GOLD BD-2-1165 G-04', '2025-10-01', '2025-09-26', '2026-06-14'),
(806, 'Capsicum OSP-1026', 41, 38, NULL, 0, 'OS-SP-2801-1', '2025-10-01', '2025-10-01', '2026-06-01'),
(807, 'Cupsicum 21SP54', 41, 38, NULL, 0, 'OS-P24278', '2025-10-01', '2025-10-01', '2026-06-01'),
(808, 'Cupsicum SP-7023', 41, 38, NULL, 0, 'OS-A', '2025-10-01', '2025-10-01', '2026-06-01'),
(809, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '36185401003', '2025-10-02', '2025-09-22', '2026-06-10'),
(810, 'Capsicum Huntington', 41, 31, NULL, 22, '0251995494', '2025-10-03', '2025-07-21', '2026-04-17'),
(811, 'Capsicum Excel', 41, 30, NULL, 43, 'SP0010925001', '2025-10-03', '2025-09-26', '2026-05-13'),
(812, 'Watermelon Impact', 38, 109, NULL, 60, '35472401004', '2025-10-04', '2025-08-25', '2026-04-24'),
(813, 'Marigold Orange SW-507 ( IMP )', 36, 50, NULL, 3, 'G090000050R', '2025-10-09', '2025-02-18', '2025-10-20'),
(814, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'K05-2425-01', '2025-10-10', '2025-09-01', '2026-02-25'),
(815, 'Tomato Navneet', 46, 116, NULL, 5, 'PTN-004', '2025-10-11', '2025-09-20', '2026-06-14'),
(816, 'Muskmelon Kundan', 44, 37, NULL, 12, 'MEO722T-XJ', '2025-10-12', '2025-03-12', '2025-12-09'),
(817, 'Chilli-UG-345', 37, 30, NULL, 0, 'UGI-3227-25', '2025-10-12', '2025-09-02', '2026-06-01'),
(818, 'Chilli Gauri', 37, 30, NULL, 0, '60675151', '2025-10-12', '2025-09-09', '2026-05-04'),
(819, 'Watermelon Surya', 38, 37, NULL, 5, 'SIS-0525', '2025-10-13', '2025-05-02', '2026-02-02'),
(820, 'Tomato Saaho', 46, 49, NULL, 0, '0020783241', '2025-10-14', '2025-08-28', '2026-05-13'),
(821, 'Chilli Talwar', 37, 30, NULL, 0, '2500378', '2025-10-15', '2025-03-12', '2025-12-02'),
(822, 'Watermelon BH-1-Bhujang', 38, 61, NULL, 0, 'SNX-4424', '2025-10-16', '2025-09-25', '2026-06-25'),
(823, 'Watermelon BH-1-Bhujang', 38, 37, NULL, 0, 'SNX-150525', '2025-10-16', '2025-08-30', '2026-05-01'),
(824, 'Brinjal Super Gaurav', 115, 30, NULL, 49, 'PS-053', '2025-10-18', '2025-08-12', '2026-05-06'),
(825, 'Chilli Vaishnavi', 37, 30, NULL, 0, 'CV', '2025-10-23', '2025-10-23', '2026-06-17'),
(826, 'Chilli Gauri', 37, 30, NULL, 0, '60676452', '2025-10-24', '2025-10-11', '2026-06-27'),
(828, 'Chilli Dhoom', 37, 31, NULL, 0, 'DH', '2025-10-25', '2025-10-25', '2026-02-12'),
(830, 'Cauliflower Shuhasini', 68, 30, NULL, 0, '12', '2025-10-26', '2025-11-01', '2026-01-10'),
(831, 'Cabbage Dollar', 40, 30, NULL, 0, 'DL-TS-PNQ-16-834', '2025-10-27', '2025-09-05', '2026-04-20'),
(832, 'Brinjal Super Gaurav', 115, 30, NULL, 0, 'PS-055', '2025-10-28', '2025-09-09', '2026-06-03'),
(833, 'Chilli Dhoom', 37, 31, NULL, 10, 'IN-0029278', '2025-10-30', '2025-08-19', '2026-05-03'),
(834, 'Chilli Vaishnavi', 37, 118, NULL, 0, '0000112976', '2025-11-04', '2025-10-17', '2026-05-19'),
(835, 'Watermelon Singham', 38, 37, NULL, 0, '03-0825-59', '2025-11-06', '2025-08-26', '2026-02-19'),
(836, 'Muskmelon Vijay SB-555', 44, 105, NULL, 0, 'K-051110323', '2025-11-06', '2025-09-01', '2026-03-25'),
(837, 'Pumpkin-MPH-1', 128, 37, NULL, 0, '0000106749', '2025-11-06', '2025-07-07', '2026-01-20'),
(838, 'Watermelon Prachand', 38, 37, NULL, 0, '2300590', '2025-11-08', '2025-07-28', '2026-04-27'),
(839, 'Tomato 1057', 46, 47, NULL, 0, '0020651542', '2025-11-08', '2025-07-09', '2026-03-27'),
(841, 'Marigold Amber', 36, 50, NULL, 6, '5188', '2025-11-09', '2025-09-24', '2026-02-23'),
(842, 'Watermelon Maxx', 38, 50, NULL, 0, '36117601004', '2025-11-10', '2025-10-22', '2026-05-01'),
(843, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '36278501003', '2025-11-10', '2025-10-07', '2026-06-14'),
(844, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '36276701003', '2025-11-10', '2025-10-21', '2026-06-20'),
(845, 'Cucumbar Akamsha', 42, 40, NULL, 0, 'RP-24732', '2025-11-10', '2025-10-06', '2026-06-29'),
(846, 'Watermelon Maxx', 38, 50, NULL, 0, '36127401004', '2025-11-11', '2025-10-22', '2026-05-01'),
(847, 'Cauliflower Mahima-80', 68, 30, NULL, 0, '392VPH0027', '2025-11-14', '2025-08-18', '2026-05-05'),
(848, 'Cauliflower Regal Glow', 68, 30, NULL, 0, '0020898447', '2025-11-14', '2025-10-16', '2026-07-13'),
(849, 'Watermelon Marshal', 38, 37, NULL, 5, '10243572', '2025-11-17', '2025-10-08', '2026-07-02'),
(850, 'Tomato Power Up', 46, 49, NULL, 60, '41307220002', '2025-11-17', '2025-10-29', '2026-06-26'),
(851, 'Watermelon Xenia', 38, 37, NULL, 30, '0000108210', '2025-11-18', '2025-07-22', '2026-04-10'),
(852, 'Chilli Navtej ', 37, 30, NULL, 0, '0000111577', '2025-11-18', '2025-10-06', '2026-06-22'),
(853, 'Chilli Talwar', 37, 30, NULL, 0, '2514934', '2025-11-18', '2025-10-31', '2026-07-19'),
(854, 'Watermelon Candy', 38, 37, NULL, 0, '2512523', '2025-11-18', '2025-09-11', '2026-05-31'),
(855, 'Cauliflower Tetris', 68, 29, NULL, 0, '0020776723', '2025-11-18', '2025-08-22', '2026-05-21'),
(856, 'Muskmelon Raja', 44, 37, NULL, 20, 'SNX-2825', '2025-11-19', '2025-10-14', '2026-07-14'),
(857, 'Marigold parag', 36, 23, NULL, 5, 'SNX-4455', '2025-11-19', '2025-10-15', '2026-04-15'),
(858, 'Watermelon Simbha', 38, 38, NULL, 0, '0020915592', '2025-11-21', '2025-10-27', '2026-07-22'),
(859, 'Watermelon Vijay ( AW/02/001 )', 38, 37, NULL, 160, 'AO-2742', '2025-11-25', '2025-09-01', '2026-04-01'),
(860, 'Watermelon Simbha', 38, 25, NULL, 0, '0020898030', '2025-11-25', '2025-10-17', '2026-07-13'),
(861, 'Chilli Prachi', 37, 30, NULL, 50, 'KB-1125-19.4', '2025-11-26', '2025-11-24', '2026-08-14'),
(862, 'Marigold Vijeta', 36, 23, NULL, 0, 'MV', '2025-11-26', '2025-11-26', '2026-05-31'),
(863, 'Tomato Saaho', 46, 49, NULL, 1000, '0020800511', '2025-11-26', '2025-09-01', '2026-05-29'),
(865, 'Capsicum Harita', 41, 30, NULL, 0, 'CHA', '2025-11-27', '2025-11-27', '2026-06-30'),
(866, 'Watermelon Jigna Gold', 38, 37, NULL, 0, '24704-131', '2025-11-27', '2025-07-31', '2026-04-28'),
(867, 'Watermelon BH-1-Bhujang', 38, 61, NULL, 0, 'SNX-4820', '2025-11-28', '2025-10-31', '2026-07-31'),
(868, 'Chilli NCH-811', 37, 30, NULL, 0, '54-97-9911940', '2025-11-28', '2025-11-20', '2026-06-28'),
(869, 'Spongegourd Daksha', 129, 37, NULL, 0, 'RP-21285', '2025-11-28', '2025-10-17', '2026-07-10'),
(870, 'Watermelon Mukasa', 38, 37, NULL, 0, 'WM', '2025-11-29', '2025-11-29', '2026-06-30'),
(871, 'Watermelon Maxx', 38, 50, NULL, 0, '36117701004', '2025-11-29', '2025-10-30', '2026-07-07'),
(872, 'Watermelon Simbha', 38, 25, NULL, 0, '0020929164', '2025-11-30', '2025-10-31', '2026-07-29'),
(873, 'Watermelon Simbha', 38, 38, NULL, 0, '0020950862', '2025-11-30', '2025-11-17', '2026-08-13'),
(874, 'Watermelon Mukasa', 38, 38, NULL, 0, 'IN0029330', '2025-12-01', '2025-08-20', '2026-05-18'),
(875, 'Chilli Jewelary ', 37, 30, NULL, 0, '25NH041 (PM)-10', '2025-12-02', '2025-10-03', '2026-06-17'),
(876, 'Chilli Gauri', 37, 30, NULL, 0, '60676453', '2025-12-02', '2025-11-03', '2026-07-18'),
(877, 'Cucumber shiny', 42, 40, NULL, 4, '60270755', '2025-12-02', '2025-09-08', '2026-05-16'),
(878, 'Chilli Armour', 37, 31, NULL, 110, '40827120001', '2025-12-06', '2025-09-23', '2026-05-10'),
(879, 'Papya-WS-46', 124, 26, NULL, 0, 'TS-44-883', '2025-12-06', '2025-11-06', '2026-04-20'),
(880, 'Cucumbar Sujata', 42, 21, NULL, 6, 'BS-42-22-5448', '2025-12-12', '2025-12-10', '2026-07-20'),
(881, 'Cabbage Dollar', 40, 30, NULL, 100, 'DL-TS-PNQ-16-835', '2025-12-12', '2025-11-12', '2026-06-20'),
(882, 'Chilli Supreme Hot', 37, 30, NULL, 25, 'HP-0041125002', '2025-12-12', '2025-11-25', '2026-07-13'),
(883, 'Tomato Athrava', 46, 30, NULL, 0, '2801320', '2025-12-12', '2025-11-06', '2026-07-06'),
(884, 'Watermelon Maxx', 38, 50, NULL, 0, '41404830001', '2025-12-12', '2025-11-27', '2026-08-09'),
(885, 'Watermelon Simbha', 38, 25, NULL, 0, '0020963352', '2025-12-12', '2025-11-26', '2026-08-24'),
(886, 'Watermelon Simbha', 38, 38, NULL, 0, '0020960383', '2025-12-12', '2025-12-02', '2026-08-06'),
(887, 'Sweet Pepper Viper', 41, 38, NULL, 0, '6733977', '2025-12-14', '2025-12-11', '2026-09-09'),
(888, 'Watermelon KSP-1358-Melody', 38, 37, NULL, 0, '2513183', '2025-12-17', '2025-09-12', '2026-05-31'),
(889, 'Papya-WS-46', 124, 107, NULL, 0, 'TS-44-896', '2025-12-17', '2025-12-11', '2026-05-20'),
(894, 'Brinjal NBH -1214', 115, 30, NULL, 0, 'TB41339', '2025-12-22', '2025-11-01', '2026-03-01'),
(895, 'Brinjal NBH -1214', 115, 30, NULL, 0, 'TB 41339', '2025-12-22', '2025-11-08', '2026-02-01'),
(896, 'Bottale Gourd Anokhi', 130, 22, NULL, 0, '40875890001', '2025-12-23', '2025-08-04', '2026-03-01'),
(897, 'Chilli Talwar', 37, 30, NULL, 0, '2515168', '2025-12-24', '2025-12-10', '2026-08-30'),
(898, 'Chilli Gauri', 37, 30, NULL, 0, '60676454', '2025-12-24', '2025-11-22', '2026-08-19'),
(899, 'Chilli 2132', 37, 29, NULL, 0, 'K-2413-35-52', '2025-12-26', '2025-10-31', '2026-07-10'),
(900, 'Tomato Athrava', 46, 49, NULL, 30, '0253174882', '2025-12-26', '2025-11-25', '2026-08-12'),
(901, 'Watermelon Candy', 38, 37, NULL, 0, '2513088', '2025-12-26', '2025-10-06', '2026-06-28'),
(902, 'Tomato Saaho', 46, 25, NULL, 100, '0021008580', '2025-12-26', '2025-12-22', '2026-09-16'),
(903, 'Chilli 1525', 37, 30, NULL, 0, 'SNX-4222', '2025-12-26', '2025-08-28', '2026-05-28'),
(904, 'Chilli Romy-21', 37, 30, NULL, 0, '2424224307', '2025-12-27', '2025-02-21', '2025-12-27'),
(905, 'Bitter Gourd Nitika', 35, 37, NULL, 0, 'IN0036020', '2025-12-30', '2025-11-27', '2026-07-17'),
(906, 'Chilli 1525', 37, 30, NULL, 75, 'SNX-8002', '2025-12-30', '2025-12-15', '2026-09-15'),
(907, 'Cucumbar - KCUH 002', 42, 40, NULL, 80, 'LMJ-290062-K', '2025-12-31', '2025-10-21', '2026-07-10'),
(908, 'Kaveri 055', 46, 30, NULL, 50, 'JMG-231158-N', '2025-12-31', '2025-07-12', '2026-04-01'),
(909, 'Tomato Saaho', 46, 49, NULL, 600, '0020974135', '2025-12-31', '2025-12-06', '2026-08-09'),
(910, 'Cauliflower WS-764', 68, 30, NULL, 0, 'DL-TS-PNQ-18-1662', '2026-01-01', '2025-12-01', '2026-07-20'),
(912, 'Watermelon Simbha', 38, 25, NULL, 0, '0020945243', '2026-01-06', '2025-11-11', '2026-08-10'),
(913, 'Chilli Gauri', 37, 30, NULL, 22, '60676752', '2026-01-07', '2025-12-24', '2026-08-18'),
(914, 'Watermelon Maxx', 38, 50, NULL, 9, '41376050003', '2026-01-07', '2025-12-01', '2026-08-02'),
(915, 'Chilli US-730', 37, 102, NULL, 40, '35303801003', '2026-01-09', '2025-12-09', '2026-07-28'),
(916, 'Chilli Talwar', 37, 30, NULL, 15, '2515410', '2026-01-09', '2025-12-09', '2026-08-30'),
(917, 'Sugar Plus', 38, 37, NULL, 20, 'NUP45692094', '2026-01-09', '2025-12-10', '2026-08-26'),
(918, 'Marigold Amber', 36, 38, NULL, 1, '5084', '2026-01-10', '2025-12-12', '2026-05-11'),
(919, 'Marigold Super Orange ', 36, 38, NULL, 3, 'IN0025537', '2026-01-10', '2025-06-18', '2026-03-04'),
(920, 'Marigold Super Orange ', 36, 50, NULL, 0, 'IN0041372', '2026-01-11', '2025-12-19', '2026-09-04'),
(921, 'Cucumbar Nazia', 42, 108, NULL, 0, 'IN0034913', '2026-01-14', '2025-10-30', '2026-07-12'),
(923, 'Watermelon Simbha', 38, 25, NULL, 0, '0021051674', '2026-01-18', '2026-01-12', '2026-10-11'),
(924, 'Watermelon Simbha', 38, 38, NULL, 50, '0021039884', '2026-01-18', '2026-01-05', '2026-09-26'),
(925, 'Watermelon Simbha', 38, 38, NULL, 0, '0021049077', '2026-01-18', '2026-01-14', '2026-10-09'),
(926, 'Chilli-UG-345', 37, 30, NULL, 15, 'UGI-1018-26', '2026-01-18', '2026-01-06', '2026-10-01'),
(928, 'Brinjal Super Gaurav', 115, 30, NULL, 42, 'PS-062', '2026-01-20', '2025-11-27', '2026-08-21'),
(929, 'Cucumber Shantala', 42, 40, NULL, 5, 'BL-BS-22-6476', '2026-01-20', '2025-11-28', '2026-07-20'),
(930, 'Chilli Anokhi', 37, 30, NULL, 0, 'HP-0071125002', '2026-01-20', '2025-10-10', '2026-06-02'),
(931, 'Bitter Gourd Robusta', 35, 21, NULL, 0, '35778501004', '2026-01-20', '2025-10-10', '2026-06-02'),
(932, 'Chilli Gauri', 37, 30, NULL, 350, '60676754', '2026-01-20', '2026-01-06', '2026-10-03'),
(933, 'Chilli Talwar', 37, 30, NULL, 100, '2514554', '2026-01-20', '2025-10-31', '2026-07-19'),
(934, 'Chilli Talwar', 37, 30, NULL, 75, '2515262', '2026-01-20', '2025-10-31', '2026-07-19'),
(935, 'Chilli Talwar', 37, 30, NULL, 75, '2514476', '2026-01-20', '2025-10-31', '2026-07-19'),
(936, 'Chilli Talwar', 37, 30, NULL, 75, '2514477', '2026-01-20', '2025-10-31', '2026-07-19'),
(937, 'Muskmelon Layalpur ', 44, 38, NULL, 0, '35866301003', '2026-01-22', '2025-12-08', '2026-05-17'),
(938, 'Chilli Durga', 37, 30, NULL, 100, 'NUPG-60111014', '2026-01-23', '2026-01-13', '2026-09-30'),
(939, 'Chilli Talwar', 37, 30, NULL, 500, '2514703', '2026-01-25', '2025-12-04', '2026-08-23'),
(940, 'Chilli SW-412', 37, 30, NULL, 0, '412', '2026-01-25', '2026-01-25', '2026-09-30'),
(941, 'Brinjal Mukta', 115, 102, NULL, 0, 'DM-07049/00000/01', '2026-01-25', '2025-09-30', '2026-06-07'),
(942, 'Brinjal Daksh', 115, 30, NULL, 0, 'Z-BR/11250317', '2026-01-25', '2025-12-19', '2026-08-17'),
(943, 'Cucumber shiny', 42, 40, NULL, 3, '60728351', '2026-01-25', '2025-09-10', '2026-06-06'),
(944, 'Cucumber shiny', 42, 40, NULL, 2, '60818150', '2026-01-25', '2025-11-04', '2026-07-28'),
(945, 'Chilli Dhoom', 37, 31, NULL, 25, 'IN-0039023', '2026-01-26', '2025-12-03', '2026-08-31'),
(946, 'Watermelon Trupti', 38, 37, NULL, 5, 'ARTSNJ007', '2026-01-27', '2025-07-26', '2026-04-21'),
(947, 'Tomato 6242', 46, 47, NULL, 0, '0020757143', '2026-01-30', '2025-08-19', '2026-05-15'),
(948, 'Cauliflower Snow Quick', 68, 30, NULL, 0, '0021024372', '2026-02-01', '2025-12-23', '2026-09-17'),
(949, 'Capsicum Indus 11', 41, 23, NULL, 13, '459', '2026-02-04', '2026-01-08', '2026-09-23'),
(950, 'Chilli Jewelary ', 37, 30, NULL, 40, '25NH041 (PM)-8', '2026-02-05', '2025-08-01', '2026-04-16'),
(951, 'Chilli Green Sizzler', 37, 30, NULL, 15, 'NU-2504120', '2026-02-05', '2025-11-18', '2026-08-04'),
(952, 'Cauliflower-1522', 68, 29, NULL, 100, '0021068251', '2026-02-08', '2026-01-24', '2026-10-11'),
(953, 'Cucumbar Nazia', 42, 108, NULL, 0, 'IN0042692', '2026-02-11', '2026-01-13', '2026-08-27'),
(954, 'Watermelon Force-9', 38, 38, NULL, 0, '36762601004', '2026-02-11', '2025-12-22', '2026-08-10'),
(955, 'Watermelon Force-9', 38, 38, NULL, 0, '35471401004', '2026-02-11', '2025-09-03', '2026-05-30'),
(956, 'Tomato 6242', 46, 47, NULL, 0, '0020899719', '2026-02-11', '2025-10-18', '2026-07-05'),
(957, 'Watermelon BH-1-Bhujang', 38, 37, NULL, 100, 'SNX-4310', '2026-02-12', '2025-12-15', '2026-09-15'),
(959, 'Chilli Prachi', 37, 30, NULL, 80, 'KB-1225-4.7', '2026-02-12', '2025-12-20', '2026-08-25'),
(960, 'Cauliflower 370', 68, 30, NULL, 10, '0000117273', '2026-02-13', '2026-01-30', '2026-10-26'),
(963, 'Papya-WS-46', 124, 26, NULL, 10, 'TS-44-911', '2026-02-15', '2026-01-01', '2026-06-20'),
(964, 'Papya-J-15', 124, 37, NULL, 1, 'SG-159-B', '2026-02-15', '2025-11-25', '2026-05-24'),
(965, 'Tomato Bhumika', 46, 30, NULL, 50, 'SNX-5408', '2026-02-15', '2026-01-20', '2026-10-20'),
(966, 'Capsicum Indus 11', 41, 23, NULL, 0, '458', '2026-02-15', '2025-11-25', '2026-08-09'),
(967, 'Cucumbar Sujata', 42, 21, NULL, 70, 'BS-42-22-5449', '2026-02-16', '2026-02-11', '2026-09-20'),
(968, 'Bitter Gourd Amanshri', 35, 21, NULL, 17, '36402201003', '2026-02-17', '2026-01-13', '2026-09-05'),
(969, 'Bitter Gourd US-1315', 35, 21, NULL, 15, '35201464004', '2026-02-18', '2025-12-09', '2026-07-24');

-- --------------------------------------------------------

--
-- Table structure for table `items_variations`
--

CREATE TABLE `items_variations` (
  `variation_id` int(11) NOT NULL,
  `variation_type` varchar(50) DEFAULT NULL,
  `variation_value` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items_variations`
--

INSERT INTO `items_variations` (`variation_id`, `variation_type`, `variation_value`) VALUES
(21, '500 Seeds', 'Pkts'),
(22, '250 Seeds', 'Pkts'),
(23, '10,000 Seeds', 'Tin'),
(24, '50,000 Seeds', 'Pkts'),
(25, '20,000 Seeds', 'Pkts'),
(26, '12,000 Seeds', 'Pkts'),
(27, '5,000 Seeds', 'Tin'),
(29, '2000 Seeds', 'Pkts'),
(30, '10 Gm', 'Pkts'),
(31, '1500 Seeds', 'Pkts'),
(33, '1Kg', 'Pkts'),
(34, '126', 'Crops'),
(35, 'Big', '125'),
(36, 'Small', '125'),
(37, '50 gm', 'Pkts'),
(38, '1000 Seeds', 'Pkts'),
(39, 'Cup', '70'),
(40, '25 gm', 'Pkts'),
(41, 'Cup', '60'),
(42, 'Cup', '40'),
(43, 'Cup', '104'),
(44, 'Cup', '102'),
(45, 'Cup', '150'),
(46, 'Cup', '10'),
(47, '3000 Seeds', 'Pkts'),
(48, '3800 Seeds', 'Pkts'),
(49, '3500 Seeds', 'Pkts'),
(50, '10,000 Seeds', 'Pkts'),
(53, 'Small U', '100'),
(54, 'Big', '102'),
(55, 'Big', '60'),
(56, 'Big', '100'),
(59, '2000 Seeds', 'Pkts'),
(60, '5 Kgs', 'Bricks'),
(61, '1 KG', 'Pkts'),
(63, '1 Lit', 'Can'),
(64, '5 Lit', 'Can'),
(65, '250 GM', 'Bottles'),
(68, '250 GM', 'Pkts'),
(69, '500 GM', 'Bottles'),
(70, '600 GM', 'Bottles'),
(71, '180 ML', 'Bottles'),
(73, '500 GM', 'Pkts'),
(74, '1 Lit', 'Bottles'),
(76, '500 ML', 'Can'),
(77, '2 Lit', 'Bottles'),
(79, '100 ML', 'Bottles'),
(81, '150 ML', 'Bottles'),
(82, '30 ML', 'Bottles'),
(83, '500 ML', 'Bottles'),
(84, '50 ML', 'Bottles'),
(85, '250 ML', 'Bottles'),
(86, '5 KG', 'Bag'),
(87, '40 GM', 'Pkts'),
(88, '100 GM', 'Pkts'),
(89, '20 Lit', 'Can'),
(90, '25 KG', 'Bag'),
(91, '240 ML', 'Bottles'),
(92, '80 ML', 'Bottles'),
(93, '160 ML', 'Bottles'),
(94, '300 GM', 'Bottles'),
(95, '200 ML', 'Bottles'),
(96, '200 GM', 'Pkts'),
(97, '500 ML', 'Pkts'),
(98, '9 GM', 'Pkts'),
(99, '104', 'Big'),
(100, 'Big', '100'),
(101, '3500 Seeds', 'Pkts'),
(102, '10 Gm', 'Pkts'),
(104, '2500 Seeds', 'Pkts'),
(105, '1100 Seeds', 'Pkts'),
(106, 'Cup', '100'),
(107, '600 Seeds', 'Tin'),
(108, '800 Seeds', 'Pkt'),
(109, '100 Seeds', 'Pkts'),
(110, '5 Gm', 'Pkts'),
(111, '250 Seeds', 'Pkt'),
(112, '50000 Seeds', 'Tin'),
(114, '300 Seeds', 'Pkts'),
(115, '5 KG', 'Bag'),
(116, '15 Gm', 'Pkts'),
(118, '1800 Seeds', 'Pkts'),
(122, '12000 Seeds', 'Pkt');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(10) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `login_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_gcs`
--

CREATE TABLE `lot_gcs` (
  `lot_gcs_id` int(255) NOT NULL,
  `lot_sg_id` varchar(255) NOT NULL,
  `item_id` int(255) NOT NULL,
  `lot_no` varchar(255) NOT NULL,
  `tray_size` varchar(255) NOT NULL,
  `tray_qty` varchar(255) NOT NULL,
  `tray_qty_temp` varchar(255) NOT NULL,
  `sowing_date` datetime DEFAULT NULL,
  `date_of_movement_crop` date NOT NULL,
  `transfered_to_shed` varchar(255) NOT NULL,
  `qty_moved_on_bed` varchar(255) NOT NULL,
  `bed_no` varchar(255) DEFAULT NULL,
  `lot_status` enum('Growing In Progress','Growing Done') NOT NULL DEFAULT 'Growing In Progress',
  `supervisor_gcs_id` int(11) DEFAULT NULL,
  `is_combined` int(255) DEFAULT 0,
  `lot_stored_in_shed` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_gcs__beds`
--

CREATE TABLE `lot_gcs__beds` (
  `bed_id` int(255) NOT NULL,
  `lot_gcs_id` int(255) NOT NULL,
  `sorting_id` int(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `bed_no` varchar(255) NOT NULL,
  `qty` int(255) NOT NULL,
  `temp_qty` int(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_gcs__mapping`
--

CREATE TABLE `lot_gcs__mapping` (
  `id` int(255) NOT NULL,
  `lot_gcs_id` int(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `temp_qty` varchar(255) NOT NULL,
  `lot_gcs_mapping_status` enum('Growing In Progress','Growing Done') NOT NULL DEFAULT 'Growing In Progress',
  `is_sorting` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_gcs__worker`
--

CREATE TABLE `lot_gcs__worker` (
  `worker_id` int(255) NOT NULL,
  `lot_no` varchar(255) NOT NULL,
  `lot_gcs_id` int(255) NOT NULL,
  `sorting_id` int(255) DEFAULT NULL,
  `worker_name` varchar(255) NOT NULL,
  `working_hours` varchar(255) DEFAULT NULL,
  `working_date` date DEFAULT current_timestamp(),
  `phase` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_sg`
--

CREATE TABLE `lot_sg` (
  `lot_sg_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `unit` text DEFAULT NULL,
  `item_id` int(255) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `packets_size` varchar(55) NOT NULL,
  `packets_qty` int(11) NOT NULL,
  `lot_no` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tray_item_id` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `tray_quantity_requested` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sowing_date` datetime NOT NULL,
  `delivery_date` varchar(400) DEFAULT NULL,
  `total_production` int(11) NOT NULL,
  `lot_status` enum('Sowing','Germinating','Germinated','Done') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT 'Sowing',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `order_ids` varchar(255) DEFAULT NULL,
  `buffer_order_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_sg__worker`
--

CREATE TABLE `lot_sg__worker` (
  `worker_id` int(11) NOT NULL,
  `lot_no` varchar(55) NOT NULL,
  `lot_sg_id` int(11) NOT NULL,
  `lot_status` varchar(55) NOT NULL,
  `worker_name` varchar(255) NOT NULL,
  `working_date` date NOT NULL DEFAULT current_timestamp(),
  `working_hr` enum('Full Day','Half Day') NOT NULL COMMENT '''Full Day'',''Half Day'''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_sorting`
--

CREATE TABLE `lot_sorting` (
  `sorting_id` int(11) NOT NULL,
  `lot_gcs_id` int(11) DEFAULT NULL,
  `bed_no` varchar(255) DEFAULT NULL,
  `tray_size` varchar(255) DEFAULT NULL,
  `tray_taken` int(11) DEFAULT NULL,
  `date_sorted` date DEFAULT NULL,
  `quality_a` int(11) DEFAULT NULL,
  `quality_b` int(11) DEFAULT NULL,
  `wastage` int(11) DEFAULT NULL,
  `sorttrays` varchar(255) DEFAULT NULL,
  `avail` enum('Yes','No') DEFAULT 'Yes',
  `lot_status` enum('Sorting In Progress','Ready To Dispatch','Delivered','Expired') DEFAULT 'Sorting In Progress',
  `supervisor_gcs_id` int(11) DEFAULT NULL,
  `disposal_status` enum('Pending','Disposed') NOT NULL DEFAULT 'Pending',
  `disposal_note` varchar(255) DEFAULT NULL,
  `expired_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lot_sorting__copy`
--

CREATE TABLE `lot_sorting__copy` (
  `sorting_id` int(11) NOT NULL,
  `lot_gcs_id` int(11) DEFAULT NULL,
  `bed_no` varchar(255) DEFAULT NULL,
  `tray_size` varchar(255) DEFAULT NULL,
  `tray_taken` int(11) DEFAULT NULL,
  `date_sorted` date DEFAULT NULL,
  `quality_a` int(11) DEFAULT NULL,
  `quality_b` int(11) DEFAULT NULL,
  `wastage` int(11) DEFAULT NULL,
  `sorttrays` varchar(255) DEFAULT NULL,
  `avail` enum('Yes','No') DEFAULT 'Yes',
  `lot_status` enum('Sorting In Progress','Ready To Dispatch','Delivered','Expired') DEFAULT 'Sorting In Progress',
  `supervisor_gcs_id` int(11) DEFAULT NULL,
  `disposal_status` enum('Pending','Disposed') NOT NULL DEFAULT 'Pending',
  `disposal_note` varchar(255) DEFAULT NULL,
  `expired_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_mobile` varchar(20) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `order_date` date DEFAULT NULL,
  `delivery_date` varchar(400) DEFAULT NULL,
  `sowing_date` varchar(300) DEFAULT NULL,
  `transport_charges` varchar(255) DEFAULT '0',
  `total_amount` decimal(10,2) DEFAULT NULL,
  `advance_payment` decimal(10,2) DEFAULT NULL,
  `payment_mode` varchar(255) NOT NULL DEFAULT 'cash',
  `UTRNo` varchar(255) DEFAULT NULL,
  `cheque_no` varchar(255) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT 'New Order',
  `cancel_reason` varchar(255) DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_mode` varchar(50) NOT NULL DEFAULT 'With Delivery',
  `flag` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `is_today_delivered` int(11) DEFAULT 0,
  `buffer_order_id` int(11) DEFAULT 0,
  `order_closed_date` date DEFAULT NULL,
  `order_taken_by` int(11) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders__returns`
--

CREATE TABLE `orders__returns` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `sorting_id` int(11) NOT NULL,
  `lot_no` varchar(50) NOT NULL,
  `return_qty` int(11) NOT NULL,
  `return_reason` varchar(255) DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `return_qty` int(11) NOT NULL DEFAULT 0,
  `return_reason` varchar(255) DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_stock_mapping`
--

CREATE TABLE `order_stock_mapping` (
  `order_stock_mapping_id` int(255) NOT NULL,
  `request_id` int(255) NOT NULL,
  `lot_sg_id` int(255) DEFAULT NULL,
  `order_id` int(255) NOT NULL,
  `is_buffer_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_history`
--

CREATE TABLE `purchase_history` (
  `purchase_id` int(11) NOT NULL,
  `item_code` varchar(255) DEFAULT NULL,
  `item_name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `variation_id` int(11) NOT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `quantity_purchased` int(11) NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `invoice_number` varchar(50) DEFAULT NULL,
  `purchase_date` date NOT NULL DEFAULT current_timestamp(),
  `date_of_manufacture` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `purchase_history`
--
DELIMITER $$
CREATE TRIGGER `delete_purchase_history_trigger` AFTER DELETE ON `purchase_history` FOR EACH ROW BEGIN
    -- Reduce items_master quantity_in_stock by the deleted quantity_purchased
    UPDATE items_master 
    SET quantity_in_stock = quantity_in_stock - OLD.quantity_purchased
    WHERE category_id = OLD.category_id 
    AND variation_id = OLD.variation_id 
    AND item_code = OLD.item_code;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `request_id` int(11) NOT NULL,
  `request_for` varchar(255) NOT NULL,
  `lot_sg_id` int(255) DEFAULT NULL,
  `lot_gcs_id` int(255) DEFAULT NULL,
  `lot_no` varchar(255) DEFAULT NULL,
  `shed` varchar(255) NOT NULL DEFAULT '0',
  `item_id` int(11) DEFAULT NULL,
  `quantity_requested` int(11) DEFAULT NULL,
  `item_used` int(255) NOT NULL DEFAULT 0,
  `item_returned` int(255) NOT NULL DEFAULT 0,
  `item_remaining` int(255) NOT NULL DEFAULT 0,
  `tray_item_id` int(255) DEFAULT 0,
  `tray_quantity_requested` int(11) DEFAULT 0,
  `tray_returned` int(11) DEFAULT 0,
  `coco_item_id` int(255) DEFAULT NULL,
  `coco_quantity_requested` int(11) DEFAULT 0,
  `coco_returned` int(11) DEFAULT 0,
  `request_status` enum('Demand Pending','Demand Approved','Rejected','Return Pending','Return Approved') NOT NULL DEFAULT 'Demand Pending' COMMENT '''Demand Pending'',''Demand Approved'',''Rejected'',''Return Pending'',''Return Approved''',
  `return_status` tinyint(1) DEFAULT 0,
  `remark` varchar(255) DEFAULT NULL,
  `supervisor_user_id` int(255) NOT NULL,
  `delivery_date` varchar(400) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `order_ids` varchar(255) DEFAULT NULL,
  `buffer_order_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `request__item_used`
--

CREATE TABLE `request__item_used` (
  `used_id` int(255) NOT NULL,
  `request_id` int(10) NOT NULL,
  `lot_no` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `request__lot_packet_history`
--

CREATE TABLE `request__lot_packet_history` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `lot_no` varchar(50) DEFAULT NULL,
  `packets_given` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transportation`
--

CREATE TABLE `transportation` (
  `transport_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `transport_type` varchar(50) DEFAULT NULL,
  `transport_date` date DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `vehicle_number` varchar(20) DEFAULT NULL,
  `departure_location` varchar(255) DEFAULT NULL,
  `arrival_location` varchar(255) DEFAULT NULL,
  `entry_reading` decimal(10,2) DEFAULT NULL,
  `entry_file` varchar(255) DEFAULT NULL,
  `exit_reading` decimal(10,2) DEFAULT NULL,
  `exit_file` varchar(255) DEFAULT NULL,
  `platform_number` varchar(50) DEFAULT NULL,
  `run_date` date DEFAULT NULL,
  `total_run` decimal(10,2) DEFAULT NULL,
  `transport_status` enum('Completed','In Progress') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transports`
--

CREATE TABLE `transports` (
  `transport_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `driver_name` varchar(255) NOT NULL,
  `vehicle_no` varchar(55) NOT NULL,
  `entry_reading` int(11) NOT NULL,
  `exit_reading` int(11) NOT NULL,
  `platform_no` varchar(255) NOT NULL,
  `delivery_charges` int(11) DEFAULT NULL,
  `out_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tray_carat_mapping`
--

CREATE TABLE `tray_carat_mapping` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `lot_sg_id` int(11) DEFAULT NULL,
  `lot_no` varchar(50) DEFAULT NULL,
  `tray_id` int(11) NOT NULL,
  `packet_qty` varchar(100) DEFAULT NULL,
  `from_carat` varchar(255) DEFAULT NULL,
  `to_carat` varchar(255) DEFAULT NULL,
  `carat_used` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'no-img.png',
  `DOB` date NOT NULL,
  `AadharNo` varchar(255) NOT NULL DEFAULT 'NA',
  `PanNo` varchar(255) NOT NULL DEFAULT 'NA',
  `Adhar_img` varchar(255) NOT NULL DEFAULT 'id-placeholder.png',
  `PAN_img` varchar(255) NOT NULL DEFAULT 'id-placeholder.png',
  `user_type` enum('SuperAdmin','BillingOfficer','DDOfficer','SupervisorGCS','SupervisorSG','SaleOfficer','Admin','StoreOfficer') DEFAULT 'Admin',
  `status` enum('Active','Inactive','Pending') DEFAULT 'Active',
  `unit` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `auth_token` varchar(255) DEFAULT NULL,
  `reset_token_expiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `phone`, `avatar`, `DOB`, `AadharNo`, `PanNo`, `Adhar_img`, `PAN_img`, `user_type`, `status`, `unit`, `created_at`, `updated_at`, `reset_token`, `auth_token`, `reset_token_expiration`) VALUES
(43, 'ADMIN USER', 'admin@ankurropvatika.com', '123456', '9999999999', 'no-img.png', '2023-11-01', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'Admin', 'Active', NULL, '2023-11-01 06:29:22', '2025-08-29 11:54:32', NULL, NULL, NULL),
(49, 'BILLING USER', 'billing@ankurropvatika.com', '123456', '9400000000', 'no-img.png', '2024-03-01', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'BillingOfficer', 'Active', NULL, '2024-03-14 23:38:52', '2024-03-14 23:39:24', NULL, NULL, NULL),
(50, 'DDOFFICER USER', 'ddofficer@ankurropvatika.com', '123456', '8080808182', 'no-img.png', '2023-03-09', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'DDOfficer', 'Active', NULL, '2024-03-14 23:44:55', '2026-02-05 03:31:43', '173d632ee79cdc204ba21e86fa882d6c2ff16e914fefcde8ed5426fcedcb561f', NULL, '2025-06-12 12:44:13'),
(51, 'SUPERVISORGCS USER', 'supervisorgcs_unit1@ankurropvatika.com', '123456', '8080808182', 'no-img.png', '2023-03-07', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SupervisorGCS', 'Active', 'unit 1', '2024-03-14 23:46:43', '2026-01-06 09:39:20', NULL, NULL, NULL),
(52, 'SUPERVISORSG USER', 'supervisorsg_unit2@ankurropvatika.com', '123458', '8484848684', 'no-img.png', '2023-03-15', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SupervisorSG', 'Active', 'unit 2', '2024-03-14 23:48:30', '2024-05-25 08:07:07', NULL, NULL, NULL),
(53, 'SALEOFFICER USER', 'salesofficer@ankurropvatika.com', '123456', '8403030164', 'no-img.png', '2022-03-09', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SaleOfficer', 'Active', NULL, '2024-03-14 23:49:42', '2026-01-17 05:23:22', NULL, NULL, NULL),
(54, 'STORE OFFICER', 'storeofficer@ankurropvatika.com', '123456', '9595959595', 'no-img.png', '2022-03-09', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'StoreOfficer', 'Active', NULL, '2024-03-14 23:56:34', '2026-01-06 08:53:35', NULL, NULL, NULL),
(55, 'SUPERVISORGCS USER', 'supervisorgcs_unit2@ankurropvatika.com', '123456', '8080808182', 'no-img.png', '2023-03-07', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SupervisorGCS', 'Active', 'unit 2', '2024-03-14 23:46:43', '2025-05-31 04:19:38', NULL, NULL, NULL),
(56, 'SUPERVISORGCS USER', 'supervisorgcs_unit3@ankurropvatika.com', '123456', '8080808182', 'no-img.png', '2023-03-07', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SupervisorGCS', 'Active', 'unit 3', '2024-03-14 23:46:43', '2025-02-04 06:43:35', NULL, NULL, NULL),
(57, 'SUPERVISORSG USER', 'supervisorsg@ankurropvatika.com', '123456', '8484848684', 'no-img.png', '2023-03-15', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SupervisorSG', 'Active', 'unit 1', '2024-03-14 23:48:30', '2026-02-05 12:23:05', NULL, NULL, NULL),
(58, 'SUPERVISORSG USER', 'supervisorsg_unit3@ankurropvatika.com', '123458', '8484848684', 'no-img.png', '2023-03-15', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SupervisorSG', 'Active', 'unit 3', '2024-03-14 23:48:30', '2024-05-25 08:07:20', NULL, NULL, NULL),
(59, 'Kishor Appasaheb', 'kishorsalesofficer@ankurropvatika.com', '123456', '8484848684', 'no-img.png', '2023-03-15', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SaleOfficer', 'Active', 'AdminSaleOfficer', '2024-03-14 23:48:30', '2026-03-12 08:13:14', NULL, NULL, NULL),
(60, 'Tejrao Bargal', 'tejrao@ankurropvatika.com', 'Tbargal@123', '9975284753', 'tejrao_bargal.jpeg', '2023-11-01', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SuperAdmin', 'Active', NULL, '2023-11-01 06:29:22', '2026-03-12 05:56:28', NULL, 'f4bad067aaabb6b2f36a716e88550979d3bc50c81e900653807d829e3f80997d', NULL),
(61, 'Bilal Ahmed', 'bilal@ankurropvatika.com', '123456', '8403030164', 'no-img.png', '2022-03-09', 'NA', 'NA', 'id-placeholder.png', 'id-placeholder.png', 'SaleOfficer', 'Active', NULL, '2024-03-14 23:49:42', '2026-01-17 05:23:22', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `workers`
--

CREATE TABLE `workers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(15) DEFAULT 'NA',
  `aadhar_no` varchar(12) DEFAULT 'NA',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `worker_attendance`
--

CREATE TABLE `worker_attendance` (
  `id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `attendance_status` enum('Present','Absent','On Leave','Half Day') NOT NULL,
  `attendance_type` enum('Full Day','Half Day') NOT NULL,
  `remarks` text DEFAULT NULL,
  `lot_number` varchar(50) DEFAULT NULL,
  `working_type` varchar(255) DEFAULT 'NA',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `idx_name` (`customer_name`),
  ADD KEY `idx_mobile` (`customer_mobile`);

--
-- Indexes for table `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`delivery_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `delivery__mapping`
--
ALTER TABLE `delivery__mapping`
  ADD PRIMARY KEY (`id`),
  ADD KEY `delivery_id` (`delivery_id`),
  ADD KEY `sorting_id` (`sorting_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `expense_approvals`
--
ALTER TABLE `expense_approvals`
  ADD PRIMARY KEY (`approval_id`),
  ADD KEY `expense_id` (`expense_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `expense_notifications`
--
ALTER TABLE `expense_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `expired_lots`
--
ALTER TABLE `expired_lots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items_categories`
--
ALTER TABLE `items_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `parent_category_id` (`parent_category_id`);

--
-- Indexes for table `items_master`
--
ALTER TABLE `items_master`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_code` (`item_code`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `variation_id` (`variation_id`);

--
-- Indexes for table `items_variations`
--
ALTER TABLE `items_variations`
  ADD PRIMARY KEY (`variation_id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lot_gcs`
--
ALTER TABLE `lot_gcs`
  ADD PRIMARY KEY (`lot_gcs_id`);

--
-- Indexes for table `lot_gcs__beds`
--
ALTER TABLE `lot_gcs__beds`
  ADD PRIMARY KEY (`bed_id`);

--
-- Indexes for table `lot_gcs__mapping`
--
ALTER TABLE `lot_gcs__mapping`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lot_gcs__worker`
--
ALTER TABLE `lot_gcs__worker`
  ADD PRIMARY KEY (`worker_id`);

--
-- Indexes for table `lot_sg`
--
ALTER TABLE `lot_sg`
  ADD PRIMARY KEY (`lot_sg_id`);

--
-- Indexes for table `lot_sg__worker`
--
ALTER TABLE `lot_sg__worker`
  ADD PRIMARY KEY (`worker_id`);

--
-- Indexes for table `lot_sorting`
--
ALTER TABLE `lot_sorting`
  ADD PRIMARY KEY (`sorting_id`),
  ADD KEY `lot_gcs_id` (`lot_gcs_id`);

--
-- Indexes for table `lot_sorting__copy`
--
ALTER TABLE `lot_sorting__copy`
  ADD PRIMARY KEY (`sorting_id`),
  ADD KEY `lot_gcs_id` (`lot_gcs_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `orders__returns`
--
ALTER TABLE `orders__returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `order_stock_mapping`
--
ALTER TABLE `order_stock_mapping`
  ADD PRIMARY KEY (`order_stock_mapping_id`);

--
-- Indexes for table `purchase_history`
--
ALTER TABLE `purchase_history`
  ADD PRIMARY KEY (`purchase_id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `request__item_used`
--
ALTER TABLE `request__item_used`
  ADD PRIMARY KEY (`used_id`);

--
-- Indexes for table `request__lot_packet_history`
--
ALTER TABLE `request__lot_packet_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transportation`
--
ALTER TABLE `transportation`
  ADD PRIMARY KEY (`transport_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `transports`
--
ALTER TABLE `transports`
  ADD PRIMARY KEY (`transport_id`);

--
-- Indexes for table `tray_carat_mapping`
--
ALTER TABLE `tray_carat_mapping`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `workers`
--
ALTER TABLE `workers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `worker_attendance`
--
ALTER TABLE `worker_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `worker_id` (`worker_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery`
--
ALTER TABLE `delivery`
  MODIFY `delivery_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery__mapping`
--
ALTER TABLE `delivery__mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_approvals`
--
ALTER TABLE `expense_approvals`
  MODIFY `approval_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `expense_notifications`
--
ALTER TABLE `expense_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expired_lots`
--
ALTER TABLE `expired_lots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items_categories`
--
ALTER TABLE `items_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `items_master`
--
ALTER TABLE `items_master`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=970;

--
-- AUTO_INCREMENT for table `items_variations`
--
ALTER TABLE `items_variations`
  MODIFY `variation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_gcs`
--
ALTER TABLE `lot_gcs`
  MODIFY `lot_gcs_id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_gcs__beds`
--
ALTER TABLE `lot_gcs__beds`
  MODIFY `bed_id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_gcs__mapping`
--
ALTER TABLE `lot_gcs__mapping`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_gcs__worker`
--
ALTER TABLE `lot_gcs__worker`
  MODIFY `worker_id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_sg`
--
ALTER TABLE `lot_sg`
  MODIFY `lot_sg_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_sg__worker`
--
ALTER TABLE `lot_sg__worker`
  MODIFY `worker_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_sorting`
--
ALTER TABLE `lot_sorting`
  MODIFY `sorting_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lot_sorting__copy`
--
ALTER TABLE `lot_sorting__copy`
  MODIFY `sorting_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders__returns`
--
ALTER TABLE `orders__returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_stock_mapping`
--
ALTER TABLE `order_stock_mapping`
  MODIFY `order_stock_mapping_id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_history`
--
ALTER TABLE `purchase_history`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `request__item_used`
--
ALTER TABLE `request__item_used`
  MODIFY `used_id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `request__lot_packet_history`
--
ALTER TABLE `request__lot_packet_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transportation`
--
ALTER TABLE `transportation`
  MODIFY `transport_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transports`
--
ALTER TABLE `transports`
  MODIFY `transport_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tray_carat_mapping`
--
ALTER TABLE `tray_carat_mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `workers`
--
ALTER TABLE `workers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `worker_attendance`
--
ALTER TABLE `worker_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery`
--
ALTER TABLE `delivery`
  ADD CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `delivery__mapping`
--
ALTER TABLE `delivery__mapping`
  ADD CONSTRAINT `delivery__mapping_ibfk_1` FOREIGN KEY (`delivery_id`) REFERENCES `delivery` (`delivery_id`),
  ADD CONSTRAINT `delivery__mapping_ibfk_2` FOREIGN KEY (`sorting_id`) REFERENCES `lot_sorting` (`sorting_id`);

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `expenses_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`category_id`);

--
-- Constraints for table `expense_approvals`
--
ALTER TABLE `expense_approvals`
  ADD CONSTRAINT `expense_approvals_ibfk_1` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`expense_id`),
  ADD CONSTRAINT `expense_approvals_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `expense_notifications`
--
ALTER TABLE `expense_notifications`
  ADD CONSTRAINT `expense_notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `lot_sorting`
--
ALTER TABLE `lot_sorting`
  ADD CONSTRAINT `lot_sorting_ibfk_1` FOREIGN KEY (`lot_gcs_id`) REFERENCES `lot_gcs` (`lot_gcs_id`);

--
-- Constraints for table `lot_sorting__copy`
--
ALTER TABLE `lot_sorting__copy`
  ADD CONSTRAINT `lot_sorting__copy_ibfk_1` FOREIGN KEY (`lot_gcs_id`) REFERENCES `lot_gcs` (`lot_gcs_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items_master` (`item_id`);

--
-- Constraints for table `transportation`
--
ALTER TABLE `transportation`
  ADD CONSTRAINT `transportation_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `worker_attendance`
--
ALTER TABLE `worker_attendance`
  ADD CONSTRAINT `worker_attendance_ibfk_1` FOREIGN KEY (`worker_id`) REFERENCES `workers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
