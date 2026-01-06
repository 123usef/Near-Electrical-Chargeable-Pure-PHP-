-- ============================================================
-- SmartIOT - EV Charging Station Management System
-- Database Schema
-- ============================================================
-- This SQL file creates all required tables for the SmartIOT
-- EV charging station management system.
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ============================================================
-- Database Creation
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ev` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ev`;

-- ============================================================
-- Table: users
-- Stores user account information and authentication data
-- ============================================================

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: stations
-- Stores charging station information
-- ============================================================

CREATE TABLE `stations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: charging_stations
-- Stores charging station GPS coordinates for map display
-- ============================================================

CREATE TABLE `charging_stations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `availability_status` enum('Available','Occupied','Unavailable') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: charging_time_slots
-- Manages booking time slots for each station
-- ============================================================

CREATE TABLE `charging_time_slots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `station_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `station_id` (`station_id`),
  CONSTRAINT `fk_station_time_slot` FOREIGN KEY (`station_id`) REFERENCES `charging_stations` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: charging_sessions
-- Records all charging sessions (active and historical)
-- ============================================================

CREATE TABLE `charging_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `payment_status` enum('Unpaid','Paid') DEFAULT 'Unpaid',
  `amount` decimal(10,2) DEFAULT 0.00,
  `slot_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: payments
-- Stores payment transaction records
-- ============================================================

CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','completed','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: paymentdetails
-- Stores payment card information
-- ============================================================

CREATE TABLE `paymentdetails` (
  `user_id` int(50) NOT NULL,
  `cardholdername` varchar(100) NOT NULL,
  `cardnumber` int(100) NOT NULL,
  `ExpiryDate` date NOT NULL,
  `cvv` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: alerts
-- Stores system-wide alerts
-- ============================================================

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: user_alerts
-- Maps alerts to users (many-to-many relationship)
-- ============================================================

CREATE TABLE `user_alerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `alert_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `alert_id` (`alert_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Table: system_alerts
-- Alternative alert storage with read status
-- ============================================================

CREATE TABLE `system_alerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` varchar(255) DEFAULT NULL,
  `alert_date` datetime DEFAULT current_timestamp(),
  `status` enum('Unread','Read') DEFAULT 'Unread',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Foreign Key Constraints
-- ============================================================

ALTER TABLE `user_alerts`
  ADD CONSTRAINT `user_alerts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_alerts_ibfk_2` FOREIGN KEY (`alert_id`) REFERENCES `alerts` (`id`);

ALTER TABLE `charging_sessions`
  ADD CONSTRAINT `fk_session_slot` FOREIGN KEY (`slot_id`) REFERENCES `charging_time_slots` (`id`);

-- ============================================================
-- Sample Data
-- ============================================================

-- Sample charging stations with GPS coordinates
INSERT INTO `charging_stations` (`id`, `name`, `latitude`, `longitude`, `availability_status`) VALUES
(1, 'Station A', 40.71277600, -74.00597400, 'Available'),
(2, 'Station B', 34.05223500, -118.24368300, 'Occupied'),
(3, 'Station C', 37.77492900, -122.41941800, 'Unavailable');

-- Sample station
INSERT INTO `stations` (`id`, `name`, `location`, `status`) VALUES
(1, 'Downtown Charging Hub', '123 Main St', 'Available');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
