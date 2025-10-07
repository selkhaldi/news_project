-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3366
-- Generation Time: Oct 07, 2025 at 10:47 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES cp1256 */;

--
-- Database: `news`
--

-- --------------------------------------------------------

--
-- Table structure for table `news_category`
--

CREATE TABLE `news_category` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_category`
--

INSERT INTO `news_category` (`id`, `cat_name`) VALUES
(1, '√Œ»«— ”Ì«”Ì…'),
(2, '√Œ»«— —Ì«÷Ì…'),
(3, '√Œ»«— Àﬁ«›Ì…'),
(4, '√Œ»«— ⁄·„Ì…'),
(7, '√Œ»«—  ﬂ‰Ê·ÊÃÌ…');

-- --------------------------------------------------------

--
-- Table structure for table `news_tb`
--

CREATE TABLE `news_tb` (
  `id` int(11) NOT NULL,
  `news_category` int(5) NOT NULL,
  `news_label` varchar(200) NOT NULL,
  `news_detail` varchar(1000) NOT NULL,
  `news_image` varchar(100) NOT NULL,
  `add_user` int(5) NOT NULL,
  `deleted` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_tb`
--

INSERT INTO `news_tb` (`id`, `news_category`, `news_label`, `news_detail`, `news_image`, `add_user`, `deleted`) VALUES
(7, 1, '„’«œ—: «‰ Â«¡ «·„»«ÕÀ«  «·√Ê·Ï »Ì‰ «·Ê”ÿ«¡ ÊÕ„«” ›Ì ‘—„ «·‘ÌŒ.', '#⁄«Ã‹‹‹‹‹‹‹‹‹‹‹‹‹·...\r\n„’«œ—: «‰ Â«¡ «·„»«ÕÀ«  «·√Ê·Ï »Ì‰ «·Ê”ÿ«¡ ÊÕ„«” ›Ì ‘—„ «·‘ÌŒ.\r\n\r\n- ·ﬁ«¡ «·Ê”ÿ«¡ „⁄ Ê›œ Õ„«” « ”„ »«·≈ÌÃ«»Ì…\r\n\r\n- «··ﬁ«¡ « ”„ »«·≈ÌÃ«»Ì… ÊÕœœ Œ«—ÿ… ÿ—Ìﬁ ÃÊ·… «·„»«ÕÀ«  «·Õ«·Ì… Ê¬·Ì« Â«\r\n\r\n- Ê›œ Õ„«” √ﬂœ ··Ê”ÿ«¡ √‰ «” „—«— «·ﬁ’› ›Ì €“… Ì‘ﬂ·  ÕœÌ« √„«„ «·≈›—«Ã ⁄‰ «·√”—Ï\r\n\r\n- Ê›œ Õ„«” ÷„ «À‰Ì‰ „‰ Ê›œÂ« «·–Ì ‰Ã« „‰ „Õ«Ê·… «·«€ Ì«· ›Ì «·œÊÕ… Â„« Œ·Ì· «·ÕÌ…†Ê“«Â—†Ã»«—Ì‰', '1.gif', 1, 0),
(8, 1, ' —«„»: \"·ﬁœ  ·ﬁÌ‰« ≈‘«—… „‰ ≈Ì—«‰ - Ì—ÌœÊ‰ —ƒÌ… ’›ﬁ…†›Ì†€“…\"', ' —«„»: \"·ﬁœ  ·ﬁÌ‰« ≈‘«—… „‰ ≈Ì—«‰ - Ì—ÌœÊ‰ —ƒÌ… ’›ﬁ…†›Ì†€“…\"', 'images/1.gif', 1, 0),
(11, 1, '⁄«Ã· |  —„»: «·’›ﬁ… ›Ì €“… „Â„… ·≈”—«∆Ì· Ê«·⁄«·„ «·⁄—»Ì Ê«·⁄«·„ √Ã„⁄.................', '⁄«Ã· |  —„»: «·’›ﬁ… ›Ì €“… „Â„… ·≈”—«∆Ì· Ê«·⁄«·„ «·⁄—»Ì Ê«·⁄«·„ √Ã„⁄\r\n\r\n⁄«Ã· |  —„»: Œÿ… €“…  Õﬁﬁ «·”·«„ ›Ì†«·‘—ﬁ†«·√Ê”ÿ*\"', 'images/', 1, 0),
(12, 1, 'fdsff', 'sfdff', 'images/', 1, 1),
(13, 1, '] „»«ÕÀ«  ‘—„ «·‘ÌŒ ” —ﬂ“ ⁄·Ï Œ—«∆ÿ «‰”Õ«» ÃÌ‘ «·«Õ ·«· «·≈”—«∆Ì·Ì „‰ ﬁÿ«⁄ €“…\r\n\r\n\r\n', '„—«”· «·€œ: „»«ÕÀ«  ‘—„ «·‘ÌŒ ” —ﬂ“ ⁄·Ï Œ—«∆ÿ «‰”Õ«» ÃÌ‘ «·«Õ ·«· «·≈”—«∆Ì·Ì „‰ ﬁÿ«⁄ €“…\r\n\r\n- ‰“⁄ ”·«Õ Õ„«” ”ÌﬂÊ‰ „‰ «·ﬁ÷«Ì« «·„ÿ—ÊÕ… Œ·«· «Ã „«⁄«  ‘—„ «·‘ÌŒ\r\n\r\n- „›«Ê÷«  ‘—„ «·‘ÌŒ ” ‘Âœ „‰«ﬁ‘… ¬·Ì«  Êﬁ› ≈ÿ·«ﬁ «·‰«— Ê — Ì»«  ', 'images/1.gif', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `deleted` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `deleted`) VALUES
(1, 'marah', 'marah@gmail.com', 'marah', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `news_category`
--
ALTER TABLE `news_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_tb`
--
ALTER TABLE `news_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `news_category`
--
ALTER TABLE `news_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `news_tb`
--
ALTER TABLE `news_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
