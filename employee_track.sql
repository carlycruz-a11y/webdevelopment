-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Oct 23, 2026 at 04:43 PM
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
-- Database: `employee_track`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `job_positions` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `last_name`, `first_name`, `email`, `created_at`, `job_positions`) VALUES
(1, 'ridley', 'reagan', 'reagan_ridley@cognito.com', '2026-10-23 00:57:58', ''),
(2, 'hand', 'brett', 'brett_hand@cognito.com', '2026-10-23 00:57:58', ''),
(3, 'thompson', 'gigi', 'gigi_thompson@cognito.com', '2026-10-23 00:57:58', ''),
(4, 'lee', 'andrew', 'andrew_lee@cognito.com', '2026-10-23 00:57:58', ''),
(5, 'stemcell', 'steve', 'steve_stemcell@cognito.com', '2026-10-23 00:57:58', ''),
(6, 'ridley', 'ron', 'ron_ridley@cognito.com', '2026-10-23 00:57:58', ''),
(7, 'Scheimpough', 'jr', 'jr_Scheimpough@cognito.com', '2026-10-23 00:57:58', ''),
(8, 'dolphman', 'glenn', 'glenn_dolphman@cognito.com', '2026-10-23 00:57:58', ''),
(9, 'stadler', 'ron', 'ron_stadler@cognito.com', '2026-10-23 00:57:58', ''),
(10, 'reeves', 'keanu', 'keanu_reeves@cognito.com', '2026-10-23 00:57:58', ''),
(31, 'cruz', 'carly michelle ', 'carly.cruz@ciit.edu.ph', '2026-10-23 21:34:36', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
