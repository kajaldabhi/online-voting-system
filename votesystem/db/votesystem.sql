-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2025 at 12:27 PM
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
-- Database: `votesystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(60) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `photo` varchar(150) NOT NULL,
  `created_on` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `firstname`, `lastname`, `photo`, `created_on`) VALUES
(1, 'kajal ', '$2y$10$tmj10Zskx1uTDoOwCmWiZOIvKyfQc4EJWd6gJcCZ5UZGofI/bdfhO', 'kajal', 'dabhi', 'profile.jpg', '2018-04-02');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `photo` varchar(150) NOT NULL,
  `platform` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `position_id`, `firstname`, `lastname`, `photo`, `platform`) VALUES
(18, 8, 'RAVAL', 'ISHITA', 'profile.jpg', 'SAMPLE'),
(19, 8, 'GHODASARA', 'HELI', 'facebook-profile-image.jpeg', 'SAMPLE'),
(20, 9, 'DERAIYA', 'NANDINI', 'profile.jpg', 'SAMPLE'),
(21, 9, 'LAMBA', 'SNEHA', 'facebook-profile-image.jpeg', 'SAMPLE');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'DABHI M. KAJAL', 'kajaldabhi575@gmail.com', '1234567890', 'add', '2025-03-21 17:11:22'),
(2, 'DABHI M. KAJAL', 'kajaldabhi575@gmail.com', '1234567890', 'kjhkjhjh', '2025-03-21 17:18:04'),
(3, 'DABHI M. KAJAL', 'kajaldabhi575@gmail.com', '1234567890', 'bfgff', '2025-03-21 17:20:40'),
(4, 'Shital Dabhi', 'kajaldabhi698@gmail.com', '09726470514', 'jgfgjfgk', '2025-03-21 17:21:30'),
(5, 'DABHI DRASHTI', 'kajaldabhi698@gmail.com', '09726470514', 'HELLOOO', '2025-03-21 17:50:17');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` int(11) NOT NULL,
  `description` varchar(50) NOT NULL,
  `max_vote` int(11) NOT NULL,
  `priority` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`id`, `description`, `max_vote`, `priority`) VALUES
(8, 'PRECIDENT', 1, 1),
(9, 'VICE-PRECIDENT', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `id` int(11) NOT NULL,
  `voters_id` varchar(15) NOT NULL,
  `password` varchar(60) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `photo` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`id`, `voters_id`, `password`, `firstname`, `lastname`, `photo`, `email`) VALUES
(4, 'nvC8YXiJoWUaKbl', '$2y$10$JA0AsZkKNyMdHlQCV89oIO6TQ0DDplLgfqPTiL1vg6iP9XKPRZbXG', 'dabhi', 'shital', 'facebook-profile-image.jpeg', 'kajaldabhi698@gmail.com'),
(6, 'xpofWXHab7BqyPd', '$2y$10$xOxYVOPNXdon2seyaHYJeOVSKEW1F8MdgGK8VsZRSPdboj2WpjNjm', 'DABHI', 'KETAN', 'profile.jpg', 'kajaldabhi698@gmail.com'),
(9, 'ikTz8tF5LC2oyPI', '$2y$10$6m0pSbWqhG3ESTrVPawNDOv7EFdnQlqFQj9nZ/EfF3yubB4ELg0ay', 'NISHA', 'PANJWANI', 'facebook-profile-image.jpeg', 'panjvaninisha@gmail.com'),
(10, 'vqJELCNy9azfHMY', '$2y$10$rxaTdZuBvluz/A5WnXTw6uN5tv3YPL4kGLo5dYfgCj80pPV8LTqPm', 'DABHI', 'KAJAL', '', 'kajaldabhi575@gmail.com'),
(11, 'dJCKqeF7IQ2SpTa', '$2y$10$BltD00R1fjgIK5gXaOudzOmEOxNMfVlSBeTacD9/lZH2feL9FkI0q', 'dabhi', 'jinu', 'profile.jpg', 'kajaldabhi575@gmail.com'),
(12, 'kTS2BUj1JCcMHRx', '$2y$10$K9XLad0IQeqpDRstGBnhzO0DvFX9msgJBjmQBYqupBFTol8e1TzbO', 'dabhi ', 'nirmala', 'facebook-profile-image.jpeg', 'kajaldabhi575@gmail.com'),
(15, 'hiFor2POd3YnQ7W', '$2y$10$zCKRJkrep0WucN3aMJGo5eLF9jjq77NAPKWInmkiNtfDVFM63RW6K', 'dabhi', 'rohit', 'profile.jpg', 'kajaldabhi698@gmail.com'),
(16, 'jqF96xe1GfcHtZl', '$2y$10$/wRnGb.S1gI2t5mFY3qEKeONui00jYsWMiEZBv37jrAiRzqJ64ziy', 'dabhi', 'ketan', '', 'ketandabhi.1212@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voters_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `voters_id`, `candidate_id`, `position_id`) VALUES
(81, 6, 18, 8),
(82, 6, 21, 9),
(83, 11, 18, 8),
(84, 11, 20, 9);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
