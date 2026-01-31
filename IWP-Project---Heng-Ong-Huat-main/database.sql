-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 31, 2026 at 04:53 PM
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
-- Database: `wedding_planner`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `theme_color` varchar(20) DEFAULT '#8E2E3E',
  `priority` int(11) DEFAULT 2,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `theme_color`, `priority`, `status`, `created_at`) VALUES
('chinese', 'Chinese', 'Traditional Chinese wedding packages', '#8E2E3E', 2, 'active', '2026-01-31 07:44:57'),
('fusion', 'Fusion', 'Fusion wedding packages', '#8E2E3E', 2, 'active', '2026-01-31 07:44:57'),
('indian', 'Indian', 'Traditional Indian wedding packages', '#8E2E3E', 2, 'active', '2026-01-31 07:44:57'),
('malay', 'Malay', 'Traditional Malay wedding packages', '#8E2E3E', 2, 'active', '2026-01-31 07:44:57'),
('western', 'Western', 'Modern Western wedding packages', '#8E2E3E', 2, 'active', '2026-01-31 07:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `usertype` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `email`, `password`, `phone`, `usertype`, `created_at`) VALUES
(1, 'admin', 'admin@chaptertwo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', '2026-01-31 07:44:57'),
(5, 'Wei Han', 'weihan.chong@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '011-5566778', 'user', '2026-01-31 08:53:09'),
(6, 'Hakim', 'ismail.hakim@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '012-4456789', 'user', '2026-01-31 08:53:09'),
(7, 'Chan', 'kah@yahoo.com.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '016-2233884', 'user', '2026-01-31 08:53:09'),
(8, 'Brayan', 'brayan@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '017-9988776', 'user', '2026-01-31 08:53:09'),
(9, 'Sylus', 'sylus.aminah@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '019-3344551', 'user', '2026-01-31 08:53:09'),
(10, 'john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2...', '0123456789', 'user', '2026-01-18 02:00:00'),
(11, 'jane_tan', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2...', '0123456788', 'user', '2026-01-20 06:00:00'),
(12, 'mike_ross', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2...', '0123456787', 'user', '2026-01-22 00:30:00'),
(13, 'sarah_lee', 'sarah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2...', '0123456786', 'user', '2026-01-24 08:00:00'),
(14, 'lim_kopi', 'lim@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2...', '0112223334', 'user', '2026-01-26 02:30:00'),
(15, 'xuan', 'lexuan1202@gmail.com', '$2y$10$rCv5LJBk0Nda9sk5qYA49u1P35ansXocClYrDHqru/AEZKpY/.xru', NULL, 'user', '2026-01-31 13:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `postcode` varchar(20) NOT NULL,
  `state` varchar(100) NOT NULL,
  `wedding_date` date DEFAULT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` enum('Pending','Confirmed','Processing','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `email`, `phone`, `address`, `city`, `postcode`, `state`, `wedding_date`, `total`, `status`, `created_at`) VALUES
(5, 1, 'John Doe', 'john@example.com', '012-3456789', 'Kuala Lumpur', 'KL', '50000', 'KL', '2026-06-01', 5500.00, 'Completed', '2026-01-18 02:30:00'),
(6, 1, 'Jane Tan', 'jane@example.com', '012-3456788', 'Melaka', 'Melaka', '75000', 'Melaka', '2026-07-15', 12000.00, 'Completed', '2026-01-20 06:20:00'),
(7, 1, 'Mike Ross', 'mike@example.com', '012-3456787', 'Penang', 'George Town', '10000', 'Penang', '2026-08-20', 3500.00, 'Confirmed', '2026-01-22 01:00:00'),
(8, 1, 'Sarah Lee', 'sarah@example.com', '012-3456786', 'Johor', 'JB', '80000', 'Johor', '2026-09-10', 18500.00, 'Completed', '2026-01-24 08:45:00'),
(9, 1, 'Lim Kopi', 'lim@example.com', '011-2223334', 'Ipoh', 'Ipoh', '30000', 'Perak', '2026-10-05', 7200.00, 'Processing', '2026-01-26 03:00:00'),
(23, 6, 'Ismail Hakim Bin Roslan', 'ismail.hakim@gmail.com', '012-4456789', 'No 15, Jalan Melati 3, Taman Bukit Kuchai', 'Puchong', '47100', 'Selangor', '2026-11-20', 9600.00, 'Completed', '2026-01-28 06:15:00'),
(24, 7, 'Chan Kah Hou', 'kah@yahoo.com.my', '016-2233884', '45-G, Lorong Hang Jebat', 'Melaka', '75200', 'Melaka', '2026-12-10', 12000.00, 'Completed', '2026-01-30 02:00:00'),
(25, 8, 'Brayan Lee King', 'brayan@outlook.com', '017-9988776', 'B-12-3, Vista Kondominium', 'Bangsar', '59000', 'Kuala Lumpur', '2027-01-05', 8500.00, 'Confirmed', '2026-01-31 07:30:00'),
(27, 5, 'Chong Wei Han', 'weihan.chong@gmail.com', '011-5566778', 'No 8, Jalan Sultan Azlan Shah', 'Ipoh', '30000', 'Perak', '2026-12-25', 38000.00, 'Confirmed', '2026-02-02 06:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `package_id` varchar(80) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` varchar(80) NOT NULL,
  `title` varchar(255) NOT NULL,
  `culture` varchar(50) NOT NULL,
  `venue` enum('indoor','outdoor') NOT NULL DEFAULT 'indoor',
  `guest_size` enum('small','medium','large') NOT NULL DEFAULT 'medium',
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 10,
  `image` varchar(500) NOT NULL,
  `features` text NOT NULL COMMENT 'JSON array of features',
  `search_tags` text DEFAULT NULL,
  `gallery` text DEFAULT NULL COMMENT 'JSON array of image paths',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `title`, `culture`, `venue`, `guest_size`, `price`, `stock`, `image`, `features`, `search_tags`, `gallery`, `created_at`) VALUES
('chinese_bliss', 'Traditional Chinese Bliss', 'chinese', 'indoor', 'medium', 18888, 10, 'assets/images/packages/chinese.png', '[\"200 Pax Guests\",\"Tea Ceremony Set\",\"8-Course Dinner\",\"Traditional Backdrop\",\"KL City Venue\"]', 'chinese traditional red dinner tea ceremony banquet indoor', '[\"assets/images/packages/chinese2.webp\",\"assets/images/packages/chinese3.webp\",\"assets/images/packages/chinese4.jpg\",\"assets/images/packages/chinese5.webp\",\"assets/images/packages/chinese6.jpg\",\"assets/images/packages/chinese7.jpg\"]', '2026-01-31 07:44:57'),
('dream_beach', 'Dream Beach Wedding', 'western', 'outdoor', 'large', 49500, 10, 'assets/images/packages/beach.jpeg', '[\"500 Pax Guests\",\"Fairy Light Setup\",\"Tentage & Cooling\",\"Steakhouse Catering\",\"Forest Reserve Location\"]', 'western outdoor large beach camping wedding nature', '[\"assets/images/packages/beach2.jpg\",\"assets/images/packages/beach3.webp\",\"assets/images/packages/beach4.jpg\",\"assets/images/packages/beach5.jpg\",\"assets/images/packages/beach6.jpg\"]', '2026-01-31 07:44:57'),
('essential_nikah', 'Essential Nikah', 'malay', 'indoor', 'small', 15000, 10, 'assets/images/packages/nikah.jpg', '[\"50 Pax Guests\",\"Simple Decoration\",\"Professional Makeup\",\"Photography\",\"Melaka Location\"]', 'essential nikah malay indoor small', '[\"assets/images/packages/nikah2.webp\",\"assets/images/packages/malaysian-food.jpg\",\"assets/images/packages/nikah3.jpg\",\"assets/images/packages/nikah4.png\",\"assets/images/packages/nikah5.webp\"]', '2026-01-31 07:44:57'),
('garden_minimalist', 'Garden Minimalist Western', 'western', 'outdoor', 'small', 12500, 10, 'assets/images/packages/garden.jpg', '[\"40 Pax Guests\",\"Outdoor Arch\",\"Acoustic Band\",\"Western Set Menu\",\"Sunset View\"]', 'western modern outdoor garden sunset intimate small party', '[\"assets/images/packages/garden2.jpg\",\"assets/images/packages/garden3.jpg\",\"assets/images/packages/garden4.webp\",\"assets/images/packages/garden5.webp\",\"assets/images/packages/garden6.webp\"]', '2026-01-31 07:44:57'),
('indian_classic', 'Indian Temple Classic', 'indian', 'indoor', 'medium', 22000, 10, 'assets/images/packages/Indian.jpeg', '[\"300 Pax Guests\",\"Traditional Mandap\",\"Banana Leaf Catering\",\"Nadaswaram Band\",\"Traditional Decor\"]', 'indian traditional temple mandap priest colorful medium', '[\"assets/images/packages/indian2.jpeg\",\"assets/images/packages/indian3.jpeg\",\"assets/images/packages/indian4.jpg\",\"assets/images/packages/indian5.jpg\",\"assets/images/packages/indian6.jpeg\"]', '2026-01-31 07:44:57'),
('intimate_heritage', 'Heritage Boutique Stay', 'fusion', 'outdoor', 'small', 12000, 10, 'assets/images/packages/heritage.jpg', '[\"30 Pax Guests\",\"Heritage House Venue\",\"Peranakan Catering\",\"Vintage Decor\",\"Penang Location\"]', 'fusion heritage boutique outdoor small cheap peranakkan vintage', '[\"assets/images/packages/heritage2.jpg\",\"assets/images/packages/heritage3.jpg\",\"assets/images/packages/heritage4.jpg\",\"assets/images/packages/heritage5.jpeg\",\"assets/images/packages/heritage6.jpg\"]', '2026-01-31 07:44:57'),
('modern_metropolitan', 'Modern Metropolitan Fusion', 'fusion', 'indoor', 'medium', 48000, 10, 'assets/images/packages/modern.jpg', '[\"250 Pax Guests\",\"Fusion Buffet Menu\",\"LED Wall Decor\",\"Professional Emcee\",\"Skyscraper Venue\"]', 'fusion modern kl luxury rooftop indoor city vibe', '[\"assets/images/packages/Modern2.jpg\",\"assets/images/packages/modern3.jpg\",\"assets/images/packages/modern4.jpg\",\"assets/images/packages/modern5.webp\",\"assets/images/packages/modern6.jpg\",\"assets/images/packages/modern7.webp\"]', '2026-01-31 07:44:57'),
('royal_songket', 'Royale Songket Grand', 'malay', 'indoor', 'large', 35000, 10, 'assets/images/packages/royal.jpg', '[\"800 Pax Guests\",\"Full Pelamin Set\",\"Catering Buffet\",\"Live Kompang\",\"Hotel Ballroom\"]', 'malay traditional grand ballroom luxury songket buffet', '[\"assets/images/packages/Royale2.png\",\"assets/images/packages/Royale3.jpeg\",\"assets/images/packages/royale4.jpg\",\"assets/images/packages/royale5.jpg\"]', '2026-01-31 07:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `image_path`, `title`, `link`) VALUES
(1, 'assets/images/home/c2.jpg', 'Indoor Wedding', 'catalogue.php'),
(2, 'assets/images/home/w7.jpg', 'Outdoor Wedding', 'catalogue.php'),
(3, 'assets/images/home/w10.jpg', 'Malay Wedding', 'catalogue.php?c=malay'),
(4, 'assets/images/home/1769874008_一个超有氛围的中式婚礼💒_2_小雪糕🍧_来自小红书网页版.jpg', 'Chinese Wedding', 'catalogue.php?c=chinese'),
(5, 'assets/images/home/w3.jpg', 'Korean Wedding', 'catalogue.php');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `culture` (`culture`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `login` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `packages`
--
ALTER TABLE `packages`
  ADD CONSTRAINT `packages_ibfk_1` FOREIGN KEY (`culture`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
