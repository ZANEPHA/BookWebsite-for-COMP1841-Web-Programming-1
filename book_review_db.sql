-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 09:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `book_review_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `full_name`, `email`, `user_name`, `password`) VALUES
(1, 'ZANE', 'zannahonkai@gmail.com', 'ZANADMIN1', '$2y$10$NxTmHBCkO3yxQ5G2lcq94uOAIFX9a4APUcxsUqDqXyIAc6XUptwyS'),
(2, 'RealZane', 'godlightningthunder@gmail.com', 'ZANE2', '$2y$10$GMGDQW67k1VHzxo4HzvWKuPaOlk6Bn7Lh9h7cUo3ef9Xev7NJdkye'),
(4, 'ZANE3', 'zanebusinessgain@gmail.com', 'CoolZane', '$2y$10$kjDBaWsPKjR9RBa537xLv.5dOPfZ5Pj/s.bFI4N/iFuPyQxTiUVna'),
(6, 'ZANE4', 'thisIsntaMail@notmail.com', 'CoolerZane', '$2y$10$BqXChutYiixX9CQDSgzZtOb2V73kX1vu9K3y1odiGf3Fh9RG3ooO.');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(5000) DEFAULT NULL,
  `position` int(11) NOT NULL
) ;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `position`) VALUES
(18, 'History', 'Book that are about the History of an event, person,..etc', 2),
(19, 'Fictional', 'Book of fantasy, things that are only in your imagination.', 3),
(21, 'Educational', 'Books that are educational and can be learning resources', 1),
(22, 'Psychology', 'Book that are about the mind of every creatures.', 4),
(23, 'Testing Purposes', 'Hi, yes i wrote this', 5);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` varchar(500) DEFAULT NULL,
  `content` varchar(5000) DEFAULT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `author_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `title`, `summary`, `content`, `image_name`, `author_id`, `category_id`, `created_at`) VALUES
(5, 'hi', 'new', 'soick', '6b0ef946ee79f.png', 1, 21, '2026-12-01 00:00:00'),
(6, 'oktest2', 'is it work', 'maybe', '6b0ef999b7c08.png', 1, 21, '2026-12-01 00:00:00'),
(7, 'test3', 'Real-test', 'Does it work for real', '6b0f01284579a.png', 1, 19, '2026-12-01 00:00:00'),
(8, 'test4', 'someting', 'my keyboard keeps missing an H', '6b0f01468c9fc.png', 1, 18, '2026-12-01 00:00:00'),
(9, 'test5', 'last one', 'i set limit 5 on te recent table', '6b0f017fabefd.png', 1, 18, '2026-12-01 00:00:00'),
(12, 'new new', '123', 'yup yup', '6b0fcff688eca.png', 2, 19, '2026-12-02 00:00:00'),
(13, 'Review of the Illusion of Life: Disney Animation Book', 'Pretty Cool Book, Very useful', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', '6b100e853bad2.png', 1, 21, '2026-12-02 00:00:00'),
(17, 'Test1', '', 'Lorem ipsum gi do', '', 1, 23, '2026-12-03 00:00:00'),
(18, 'Test2', '', '', '', 1, 23, '2026-12-03 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_author` (`author_id`),
  ADD KEY `fk_category` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_author` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`),
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
