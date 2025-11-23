-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 17, 2024 at 08:38 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `covid e-project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin-id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact_number` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin-id`, `username`, `email`, `password`, `contact_number`) VALUES
(2, 'Filza', 'admin@gmail.com', '$2y$10$mKIALuAx/kUQ4tuQCzMs5OAi0AKYDpdw1rtGGDg8mpfQCDodSbM0W', 2147483647);

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointment-id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `hospital` varchar(255) NOT NULL,
  `issue` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointment-id`, `name`, `patient_id`, `hospital`, `issue`, `status`) VALUES
(60, 'jaisha', 29, 'Indus Hospital', 'ssfs', 'pending'),
(61, 'jaisha', 29, 'Indus Hospital', 'ssfs', 'pending'),
(62, 'abeeha', 29, 'Indus Hospital', 'sddfdhg', 'pending'),
(63, 'abeeha', 29, 'Jinnah Hospital', 'dgfh', 'pending'),
(64, 'abeeha', 29, 'Jinnah Hospital', 'dgfh', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `hospital`
--

CREATE TABLE `hospital` (
  `hospital-id` int(11) NOT NULL,
  `hospital_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Waiting for approval',
  `admin_approval` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital`
--

INSERT INTO `hospital` (`hospital-id`, `hospital_name`, `email`, `password`, `role`, `address`, `location`, `phone`, `status`, `admin_approval`) VALUES
(5, 'indus Hospital', 'indus@gmail.com', '$2y$10$kYd8LOy1jGdr0Y9mSFcn3e0aW4LYA7RHBqbndbqUxHcfzilLXySiu', 'Indus Hospital', 'Karachi', 'pakistan', 2147483647, 'approved', 'approved'),
(6, 'jinnah Hospital', 'jinnah@gmail.com', '$2y$10$/MjU4R1vUHOn7/nhHNYZU.rFfLeP9A3USYuFvLEPN0Puk1pi.gzme', 'Jinnah Hospital', 'Karachi', 'pakistan', 2147483647, 'approved', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `patient-id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`patient-id`, `username`, `email`, `password`, `address`, `location`, `phone`) VALUES
(22, 'Filza', 'filza@gmail.com', '1', 'Karachi', 'pakistan', 2147483647),
(27, 'Sana', 'sana@gmail.com', '123', 'Karachi', 'pakistan', 2147483647),
(28, 'Kinza', 'kinza@gmail.com', '$2y$10$Y61dEqZzAUbibx4RA92Wv.PWgk3/ZPkfM7a/S9.p0h642flC9D4lC', 'Karachi', 'pakistan', 2147483647),
(29, 'jaisha', 'jaisha@gmail.com', '$2y$10$bJEDMcPKFyTcdY/s65.jFuggrrJEkPdh9kPlLpEktE49WCmqfE2AC', 'karachi', 'pakistan', 213123445),
(30, 'dua', 'dua@gmail.com', '$2y$10$eCKLPHH8LDE6tsdNY3KahuOFQeT8IJLN7PYIIJpy/sOoApZRN82JW', 'karachi', 'pak', 2147483647);

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `hospital` varchar(255) NOT NULL,
  `test` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `result` varchar(255) NOT NULL DEFAULT 'wait for result',
  `Hospital_approval` enum('pending','positive','negative') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test`
--

INSERT INTO `test` (`id`, `patient_id`, `name`, `gender`, `hospital`, `test`, `date`, `status`, `result`, `Hospital_approval`) VALUES
(12, 29, 'jaisha', 'Female', 'Jinnah', 'Polymerase Chain Reaction (PCR) Test', '2024-01-18', 'pending', 'wait for result', 'pending'),
(13, 30, 'dua', 'Female', 'Jinnah', 'Antigen Test', '2024-01-26', 'pending', 'wait for result', 'pending'),
(14, 30, 'dua', 'Female', 'Jinnah', 'Antigen Test', '2024-01-26', 'pending', 'wait for result', 'pending'),
(15, 30, 'dua', 'Female', 'Jinnah', 'Antigen Test', '2024-01-26', 'pending', 'wait for result', 'pending'),
(16, 30, 'dua', 'Female', 'Jinnah', 'Antigen Test', '2024-01-26', 'pending', 'wait for result', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `vaccine`
--

CREATE TABLE `vaccine` (
  `id` int(11) NOT NULL,
  `patient_id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `hospital` varchar(255) NOT NULL,
  `vaccine` varchar(255) NOT NULL,
  `date` int(11) NOT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `result` varchar(255) NOT NULL DEFAULT 'wait for result',
  `Hospital_approval` enum('pending','positive','negative') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccine`
--

INSERT INTO `vaccine` (`id`, `patient_id`, `name`, `gender`, `hospital`, `vaccine`, `date`, `status`, `result`, `Hospital_approval`) VALUES
(22, 29, 'jaisha', 'Female', 'Jinnah', 'Sinovac', 2026, 'pending', 'wait for result', 'pending'),
(23, 29, 'jaisha', 'Female', 'Jinnah', 'Sinovac', 2026, 'pending', 'wait for result', 'pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin-id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointment-id`),
  ADD KEY `patient-id` (`name`),
  ADD KEY `hospital-id` (`hospital`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `hospital`
--
ALTER TABLE `hospital`
  ADD PRIMARY KEY (`hospital-id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`patient-id`);

--
-- Indexes for table `test`
--
ALTER TABLE `test`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `vaccine`
--
ALTER TABLE `vaccine`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin-id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointment-id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `hospital`
--
ALTER TABLE `hospital`
  MODIFY `hospital-id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `patient-id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `test`
--
ALTER TABLE `test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `vaccine`
--
ALTER TABLE `vaccine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`patient-id`);

--
-- Constraints for table `test`
--
ALTER TABLE `test`
  ADD CONSTRAINT `test_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`patient-id`);

--
-- Constraints for table `vaccine`
--
ALTER TABLE `vaccine`
  ADD CONSTRAINT `vaccine_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient` (`patient-id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
