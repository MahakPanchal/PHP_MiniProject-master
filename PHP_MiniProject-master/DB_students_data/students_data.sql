-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 04:38 AM
-- Server version: 10.6.15-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_mgmt`
--

-- --------------------------------------------------------

--
-- Table structure for table `students_data`
--

CREATE TABLE `students_data` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mysqlTime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `students_data`
--

INSERT INTO `students_data` (`id`, `name`, `course`, `gender`, `email`, `password`, `mysqlTime`) VALUES
(1, 'Rahul Gupta', 'Mca', '', 'rahulgupta001@gmail.com', 'Rahul@1234', '2026-12-15 04:12:15'),
(2, 'Ram Dixit', 'M.Tech(Cse)', '', 'ram123@gmail.com', 'ram@123', '2026-08-30 15:22:11'),
(4, 'Santosh Singh', 'b.tech(it)', '', 'santosh@gmail.com', 'S@12345', '2026-08-30 12:41:32'),
(5, 'Shoeb Parveze', 'B.tech(AI&ML)', '', 'shoeb@gmail.com', '123456', '2026-08-30 12:42:44'),
(7, 'Amir Khan', 'B.tech(AI&DS)', '', 'amit123@gmail.com', 'amit@123', '2026-08-30 15:15:14'),
(8, 'Sumit Verma', 'M.Tech cse', '', 'sumit@gmail.com', 'Sumit@123', '2026-08-30 15:13:53'),
(9, 'Ravi Yadav', 'mba', '', 'ravi@gmail.com', '12345', '2026-08-31 19:07:12'),
(10, 'Geeta Agrawal', 'B.TECH', '', 'geeta@gmail.com', '12345', '2026-12-15 03:54:15'),
(11, 'Pawan Gupta', 'M.TECH', '', 'pawan@gmail.com', '123456', '2026-12-15 04:15:34'),
(12, 'akshy yadav', 'BCA', 'Male', 'akshy@gmial.com', '12345', '2026-12-16 17:37:48'),
(14, 'sonu sharma', 'MCA', '', 'sonu@gmail.com', '12345', '2026-12-15 04:37:40'),
(16, 'Sumit Sharma', 'B.TECH', '', 'sumit@gmil.com', '12345', '2026-12-16 03:56:24'),
(17, 'Pooja verma', 'M.TECH', 'Female', 'pooja@gmail.com', 'Pooja@123', '2026-12-16 17:38:26'),
(18, 'Vivek Bhatnagar', 'B.TECH', 'Male', 'vivek@gmail.com', '12345', '2026-12-16 14:32:50'),
(19, 'Manoj Sharma', 'M.TECH', 'Male', 'manoj@gmail.com', 'Manoj@123', '2026-12-17 03:36:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students_data`
--
ALTER TABLE `students_data`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students_data`
--
ALTER TABLE `students_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
