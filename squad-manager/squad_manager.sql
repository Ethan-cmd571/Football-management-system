-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 18, 2026 at 11:03 PM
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
-- Database: `squad_manager`
--

-- --------------------------------------------------------

--
-- Table structure for table `lineups`
--

CREATE TABLE `lineups` (
  `id` int(11) NOT NULL,
  `team` enum('main','academy') NOT NULL,
  `name` varchar(80) NOT NULL,
  `formation` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lineup_slots`
--

CREATE TABLE `lineup_slots` (
  `id` int(11) NOT NULL,
  `lineup_id` int(11) NOT NULL,
  `slot_code` varchar(10) NOT NULL,
  `player_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `players`
--

CREATE TABLE `players` (
  `id` int(11) NOT NULL,
  `team` enum('main','academy') NOT NULL DEFAULT 'academy',
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `dob` date NOT NULL,
  `nationality` varchar(60) DEFAULT NULL,
  `preferred_foot` enum('L','R','B') NOT NULL DEFAULT 'R',
  `position_primary` varchar(10) NOT NULL,
  `positions_secondary` varchar(50) DEFAULT NULL,
  `overall_rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `potential_rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `availability` enum('available','doubtful','injured','suspended') NOT NULL DEFAULT 'available',
  `contract_end` date DEFAULT NULL,
  `scholarship_end` date DEFAULT NULL,
  `minutes_season` int(11) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `players`
--

INSERT INTO `players` (`id`, `team`, `first_name`, `last_name`, `dob`, `nationality`, `preferred_foot`, `position_primary`, `positions_secondary`, `overall_rating`, `potential_rating`, `availability`, `contract_end`, `scholarship_end`, `minutes_season`, `notes`, `created_at`) VALUES
(1, 'main', 'Jack', 'Turner', '1997-04-11', 'England', 'R', 'GK', NULL, 78, 78, 'available', '2027-06-30', NULL, 1260, NULL, '2026-02-17 12:28:40'),
(3, 'main', 'Mason', 'Reed', '2008-02-19', 'England', 'R', 'CM', 'DM', 62, 78, 'available', NULL, '2027-06-30', 420, NULL, '2026-02-17 12:28:40'),
(4, 'academy', 'Ibrahim', 'Diallo', '2007-08-01', 'France', 'B', 'ST', 'LW', 64, 81, 'doubtful', NULL, '2027-06-30', 390, NULL, '2026-02-17 12:28:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lineups`
--
ALTER TABLE `lineups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lineup_slots`
--
ALTER TABLE `lineup_slots`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lineup_id` (`lineup_id`,`slot_code`),
  ADD KEY `player_id` (`player_id`);

--
-- Indexes for table `players`
--
ALTER TABLE `players`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lineups`
--
ALTER TABLE `lineups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lineup_slots`
--
ALTER TABLE `lineup_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `players`
--
ALTER TABLE `players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lineup_slots`
--
ALTER TABLE `lineup_slots`
  ADD CONSTRAINT `lineup_slots_ibfk_1` FOREIGN KEY (`lineup_id`) REFERENCES `lineups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lineup_slots_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
