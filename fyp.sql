-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 15, 2026 at 08:47 PM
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
-- Database: `fyp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`, `name`) VALUES
(1, 'xahmedmalik30600@gmail.com', '$2y$10$JrWRAo2xo./kMuVZlOb1reN9fzWwXBz8MMTTIehPCDKbPMZaswxAa', 'Main Admin');

-- --------------------------------------------------------

--
-- Table structure for table `all_users`
--

CREATE TABLE `all_users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_type` enum('lawyer','client') DEFAULT NULL,
  `lawyer_type` varchar(50) DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `all_users`
--

INSERT INTO `all_users` (`id`, `full_name`, `email`, `phone`, `address`, `password`, `user_type`, `lawyer_type`, `status`, `created_at`) VALUES
(1, 'umair', 'umairyousufzai123@gmail.com', '03002124724', 'R205 bufferzone ', '$2y$10$hMxYX2MYkdc1PiuukiRf2.qWnS/dURzVGBfqY9g4IbMVL.EqCb0Nu', 'lawyer', 'Family', 1, '2026-02-04 05:36:02'),
(2, 'Sufyan', 'alias30364@gmail.com', '03128807712', 'block10 north nazimabad', '$2y$10$JR6oO.1fBCbTb6DP7DSJK.E3Jxu7Qfg1eaYszUiWfehbStPUjWKiu', 'client', NULL, 1, '2026-02-04 05:37:19'),
(3, 'Essa', 'essasiddiqui@gmail.com', '03412518632', 'R210 block17', '$2y$10$vA16HwSSbOrTyJkYGJlZXeMLV9cYgq6iev3Y0RErBn6YiOy7wuPUa', 'lawyer', 'Criminal', 1, '2026-02-04 05:44:58'),
(4, 'Ahan', 'ahan@gmail.com', '032863423223', 'R870 block17', '$2y$10$EjNvK/m4SYwUqH17X4zG4uPGEJtc3gmA7V2BVMKMSkbd5w0NJJb16', 'lawyer', 'Civil', 1, '2026-02-04 06:15:46'),
(5, 'rajab', 'rajab@gmail.com', '384324789237', 'buffer zone', '$2y$10$rxkd.XasF8.urszDQOLewe.BW0HH6elq4BREllHxTXzXhjTZrU7eS', 'lawyer', 'Corporate', 1, '2026-02-04 06:17:02'),
(6, 'Mujeeb', 'mujeeb@gmail.com', '032863423223', 'block10 north nazimabad', '$2y$10$GhbCV.GcwuB94JsvhJTZeuHQizyBiRkyBpAl279LBkvJ9ok/lJkW2', 'lawyer', 'Tax', 1, '2026-02-04 06:25:39'),
(7, 'saqadat', 'sadaqat@gmail.com', '03128807712', 'R205 bufferzone ', '$2y$10$mkwQkmuUQkHekQwERGjk0OYNCNSzkeLmnK/JI2.lzB9tMTxorta..', 'lawyer', 'Property', 1, '2026-02-04 06:26:43'),
(8, 'aryan', 'aryan@gmail.com', '384324789237', 'R870 block17', '$2y$10$aPI7M9Ro8NTLWkbm7Enmm.FClHp6KMdEsHLDdO0GotFoza4Ss41Xu', 'lawyer', 'Tax', 1, '2026-02-04 14:02:14'),
(9, 'mujtaba', 'mujtubasohail39@gmail.com', '03082602383', 'R870 block17', '$2y$10$NFxT2LYNPhWdS0ErScHv0.FIaZGULZgwY9fcvAXczjARjogf8wcEa', 'client', NULL, 1, '2026-03-01 18:49:31');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `appointment_type` varchar(50) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text NOT NULL,
  `attorney` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `lawyer_id`, `name`, `email`, `phone`, `appointment_type`, `appointment_date`, `appointment_time`, `reason`, `attorney`, `notes`, `status`, `created_at`) VALUES
(1, 1, 'Sufiyan', 'alias30364@gmail.com', '03128807712', 'consultation', '2026-02-26', '12:47:00', 'for some crimina activity cases in which i am not involove', 'Essa', 'please help me ', 'approved', '2026-02-04 05:47:53'),
(2, 2, 'sufyan', 'alias30364@gmail.com', '03322751363', 'consultation', '2026-02-21', '00:57:00', 'for legal advice ', 'umair', 'please help', 'approved', '2026-02-04 07:54:52'),
(3, 6, 'sufyan', 'alias30364@gmail.com', '384324789237', 'consultation', '2026-02-28', '07:17:00', 'jhghjgj', 'Mujeeb', 'kkbhjhjgh', 'approved', '2026-02-04 14:12:53');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `full_name`, `email`, `phone`, `address`, `password`, `created_at`) VALUES
(1, 'Sufyan', 'alias30364@gmail.com', '03128807712', 'block10 north nazimabad', '$2y$10$JR6oO.1fBCbTb6DP7DSJK.E3Jxu7Qfg1eaYszUiWfehbStPUjWKiu', '2026-02-04 10:45:26'),
(2, 'mujtaba', 'mujtubasohail39@gmail.com', '03082602383', 'R870 block17', '$2y$10$NFxT2LYNPhWdS0ErScHv0.FIaZGULZgwY9fcvAXczjARjogf8wcEa', '2026-03-01 23:54:02');

-- --------------------------------------------------------

--
-- Table structure for table `lawyers`
--

CREATE TABLE `lawyers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `lawyer_type` varchar(50) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `total_cases` int(11) DEFAULT NULL,
  `won_cases` int(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `pending_cases` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','disabled') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyers`
--

INSERT INTO `lawyers` (`id`, `full_name`, `email`, `phone`, `address`, `lawyer_type`, `experience_years`, `total_cases`, `won_cases`, `password`, `pending_cases`, `status`, `created_at`) VALUES
(1, 'Essa', 'essasiddiqui@gmail.com', '03412518632', 'R210 block17', 'Criminal', 17, 182, 126, '$2y$10$vA16HwSSbOrTyJkYGJlZXeMLV9cYgq6iev3Y0RErBn6YiOy7wuPUa', 27, 'active', '2026-02-04 10:45:25'),
(2, 'umair', 'umairyousufzai123@gmail.com', '03002124724', 'R205 bufferzone ', 'Family', 12, 123, 120, '$2y$10$hMxYX2MYkdc1PiuukiRf2.qWnS/dURzVGBfqY9g4IbMVL.EqCb0Nu', 1, 'active', '2026-02-04 10:45:27'),
(3, 'rajab', 'rajab@gmail.com', '384324789237', 'buffer zone', 'Corporate', 12, 165, 124, '$2y$10$rxkd.XasF8.urszDQOLewe.BW0HH6elq4BREllHxTXzXhjTZrU7eS', 16, 'active', '2026-02-04 11:17:20'),
(4, 'Ahan', 'ahan@gmail.com', '032863423223', 'R870 block17', 'Civil', 23, 540, 459, '$2y$10$EjNvK/m4SYwUqH17X4zG4uPGEJtc3gmA7V2BVMKMSkbd5w0NJJb16', 60, 'active', '2026-02-04 11:17:21'),
(5, 'saqadat', 'sadaqat@gmail.com', '03128807712', 'R205 bufferzone ', 'Property', 36, 765, 580, '$2y$10$mkwQkmuUQkHekQwERGjk0OYNCNSzkeLmnK/JI2.lzB9tMTxorta..', 110, 'active', '2026-02-04 11:27:06'),
(6, 'Mujeeb', 'mujeeb@gmail.com', '032863423223', 'block10 north nazimabad', 'Tax', 2, 11, 5, '$2y$10$GhbCV.GcwuB94JsvhJTZeuHQizyBiRkyBpAl279LBkvJ9ok/lJkW2', 3, 'active', '2026-02-04 11:27:07'),
(7, 'aryan', 'aryan@gmail.com', '384324789237', 'R870 block17', 'Tax', 24, 176, 124, '$2y$10$aPI7M9Ro8NTLWkbm7Enmm.FClHp6KMdEsHLDdO0GotFoza4Ss41Xu', 16, 'active', '2026-02-04 19:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_extra`
--

CREATE TABLE `lawyer_extra` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `lawyer_type` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `total_cases` int(11) DEFAULT NULL,
  `won_cases` int(11) DEFAULT NULL,
  `pending_cases` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_reports`
--

CREATE TABLE `lawyer_reports` (
  `id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `reporter_id` int(11) DEFAULT NULL,
  `reason` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyer_reports`
--

INSERT INTO `lawyer_reports` (`id`, `lawyer_id`, `reporter_id`, `reason`, `message`, `created_at`) VALUES
(1, 1, 1, 'Delay in work', '12', '2026-02-04 12:50:50'),
(2, 4, 2, 'Fraud / Scam', 'bharwa hai yeh', '2026-03-01 23:56:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `all_users`
--
ALTER TABLE `all_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `lawyers`
--
ALTER TABLE `lawyers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `lawyer_extra`
--
ALTER TABLE `lawyer_extra`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `lawyer_reports`
--
ALTER TABLE `lawyer_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lawyer_id` (`lawyer_id`),
  ADD KEY `created_at` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `all_users`
--
ALTER TABLE `all_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lawyers`
--
ALTER TABLE `lawyers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lawyer_extra`
--
ALTER TABLE `lawyer_extra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `lawyer_reports`
--
ALTER TABLE `lawyer_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
