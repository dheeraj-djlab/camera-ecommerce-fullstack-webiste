-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `store`
--
CREATE DATABASE IF NOT EXISTS `store` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `store`;

-- Drop tables if they exist, in order of dependency
DROP TABLE IF EXISTS `user_item`;
DROP TABLE IF EXISTS `product_reviews`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `items`;
DROP TABLE IF EXISTS `admin_login`;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--
CREATE TABLE `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `specs` TEXT DEFAULT NULL,
  `stock_quantity` INT(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `items`
--
INSERT INTO `items` (`id`, `name`, `price`, `image_path`, `description`, `specs`, `stock_quantity`) VALUES
(1, 'Cannon EOS', 36000, '5.jpg', 'High-quality DSLR for stunning photography. Capture your moments with precision and clarity.', '24.1MP APS-C CMOS Sensor, DIGIC 8 Image Processor, 4K Video Recording, 3.0" Vari-Angle Touchscreen LCD.', 10),
(2, 'Nikon DSLR', 40000, '2.jpg', 'Professional-grade DSLR with advanced features for the discerning photographer.', '20.9MP DX-Format CMOS Sensor, EXPEED 5 Image Processor, 4K UHD Video Recording, 153-Point AF System.', 15),
(3, 'Sony DSLR', 45000, '3.jpg', 'Compact and powerful DSLR, perfect for enthusiasts looking for quality and portability.', '24.2MP APS-C Exmor CMOS Sensor, BIONZ X Image Processor, Full HD 1080p Video at 60 fps, Fast Hybrid AF.', 5),
(4, 'Olympus DSLR', 50000, '4.jpg', 'Versatile DSLR with excellent image stabilization, ideal for action and travel.', '16MP Live MOS Sensor, TruePic VIII Image Processor, 5-Axis Image Stabilization, 4K Video at 30 fps.', 8),
(5, 'GoPro MAX', 13000, 'gopro1.jpg', 'Capture everything with this 360 action camera. Spherical video and next-level stabilization.', '360 Video, 5.6K30 Spherical Video, HyperSmooth Max Stabilization, PowerPano, Waterproof to 16ft.', 25),
(6, 'GO pro Hero', 30000, 'gopro2.jpg', 'Rugged and waterproof action camera designed for the toughest adventures.', '12MP Sensor, 4K60 Video, HyperSmooth 3.0 Image Stabilization, Live Streaming in 1080p.', 30),
(7, 'Go pro action', 8000, 'gopro3.jpg', 'Compact action camera for everyday adventures and capturing life on the go.', '12MP Sensor, 4K Video at 30fps, RockSteady Stabilization, Waterproof to 11m.', 12),
(8, 'go pro Eos mark', 18000, 'gopro44.jpg', 'A reliable action camera with great features for capturing high-quality footage.', '16MP Sensor, 4K/30fps Video, Advanced Image Stabilization, Built-in Wi-Fi and Bluetooth.', 7),
(9, 'DJI Mini 4 Pro', 80000, 'drone1.jpg', 'Ultralight and foldable drone for stunning aerial shots, packed with pro-level features.', 'Under 249g, 4K/60fps HDR Video, Omnidirectional Obstacle Sensing, Extended Battery Life.', 20),
(10, 'DJI Air 3', 100000, 'drone2.jpg', 'Powerful drone with dual primary cameras, offering versatile perspectives and incredible image quality.', 'Wide-Angle & 3x Medium Tele Camera, 46-Min Max Flight Time, APAS 5.0 Obstacle Avoidance.', 40),
(11, 'DJI phantom 4 PRO', 150000, 'drone33.jpg', 'Professional imaging drone with a 1-inch CMOS sensor for superior aerial photography and videography.', '1-inch 20MP Sensor, 4K/60fps Video, 5-Direction Obstacle Sensing, 30-Minute Flight Time.', 18),
(12, 'Holy Stone HS720E', 130000, 'drone44.jpg', 'GPS drone with 4K EIS camera for adults, offering a stable and high-quality flying experience.', '4K EIS Anti-Shake Camera, GPS Auto Return, Brushless Motors, 26 Mins Flight Time.', 22);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `reset_token` VARCHAR(255) NULL DEFAULT NULL,
  `reset_token_expires_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=7;

--
-- Dumping data for table `users`
--
INSERT INTO `users` (`id`, `name`, `email`, `password`, `contact`, `city`, `address`, `is_admin`, `reset_token`, `reset_token_expires_at`) VALUES
(1, 'jeevith', 'jeevith@gmail.com', '708175b3fdb269c4ebe8e7751bb3fccd', '9283746352', 'Bengaluru', 'JP Nagar 2nd Phase', 0, NULL, NULL),
(2, 'Vishal', 'vishal@gmail.com', '72eea11febe23ae3dcab2bf59794c54c', '9120394750', 'Chennai', 'T Nagar', 0, NULL, NULL),
(3, 'veeraj', 'veeraj@gmail.com', '1b7b4c38f626766bbdcfc895e2c514f6', '9718273679', 'Delhi', 'PMO', 0, NULL, NULL),
(4, 'Raj', 'raj@gmail.com', '1537c1dea8479ff52bc68336e323385f', '9281736475', 'Bengaluru', 'Basavangudi', 0, NULL, NULL),
(5, 'Ravi', 'ravi@gmail.com', 'f4690de2554616f5b853d35f5a7970d4', '9182712098', 'Chennai', 'abc', 0, NULL, NULL),
(6, 'Vishwadutt', 'vishwadutt99@gmail.com', '8231ac09972b51e692a5f515f8349a29', '9741301718', 'Bengaluru', 'Jayanagar 3rd Block', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--
DROP TABLE IF EXISTS `admin_login`;
CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- IMPORTANT: Passwords should be hashed in a production environment!
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_login`
--
INSERT INTO `admin_login` (`email`, `password`) VALUES
('dheera17@gmail.com', 'Dheeraj2004'), -- Reminder: Hash this password!
('vighnesh17@gmail.com', 'Vighnesh2005'), -- Reminder: Hash this password!
('prtaham21@gmail.com', 'Prathan2006'); -- Reminder: Hash this password!

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--
CREATE TABLE `product_reviews` (
  `review_id` INT NOT NULL AUTO_INCREMENT,
  `item_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL, 
  `reviewer_name` VARCHAR(100) NOT NULL,
  `rating` TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
  `review_text` TEXT NULL,
  `review_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`review_id`),
  FOREIGN KEY (`item_id`) REFERENCES `items`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL 
);

--
-- Dumping data for table `product_reviews`
--
DELETE FROM `product_reviews` WHERE `item_id` IN (1,2,3,4,5,6,7,8,9,10,11,12); 

INSERT INTO `product_reviews` (`item_id`, `reviewer_name`, `rating`, `review_text`, `status`, `review_date`) VALUES
(1, 'Amit S.', 5, 'Amazing camera, great value for money. The picture quality is superb!', 'approved', '2023-04-10 10:00:00'),
(1, 'Priya K.', 4, 'Good features and easy to use. A bit bulky for carrying around all day, but performance is solid.', 'approved', '2023-04-12 14:30:00'),
(2, 'Rohan M.', 5, 'Top-notch performance! This DSLR has exceeded all my expectations. Worth every penny.', 'approved', '2023-05-01 09:15:00'),
(2, 'Sneha B.', 4, 'Very capable camera. The autofocus is incredibly fast. Wish it had a flip screen.', 'pending', '2023-05-05 11:00:00'),
(4, 'User123', 4, 'Great for travel due to its compact size and image stabilization. Battery life could be better.', 'approved', '2023-06-20 16:45:00'),
(6, 'AdventureSeeker', 5, 'Perfect for extreme sports! It has survived a few drops and still works flawlessly. Video quality is stunning.', 'approved', '2023-07-15 12:00:00'),
(9, 'DroneFlyer', 5, 'Incredible drone for its size. The 4K video is crisp and stable. Easy to fly too!', 'approved', '2023-08-02 18:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_item`
--
CREATE TABLE `user_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity_ordered` INT NOT NULL DEFAULT 1,
  `price_at_purchase` DECIMAL(10,2) NOT NULL,
  `status` ENUM('In Cart', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'In Cart',
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `tracking_number` VARCHAR(100) NULL DEFAULT NULL,
  `estimated_delivery_date` DATE NULL DEFAULT NULL,
  `delivery_name` VARCHAR(255) NULL DEFAULT NULL,
  `delivery_contact` VARCHAR(20) NULL DEFAULT NULL,
  `delivery_address_line1` VARCHAR(255) NULL DEFAULT NULL,
  `delivery_address_line2` VARCHAR(255) NULL DEFAULT NULL,
  `delivery_city` VARCHAR(100) NULL DEFAULT NULL,
  `delivery_state` VARCHAR(100) NULL DEFAULT NULL,
  `delivery_zip_code` VARCHAR(20) NULL DEFAULT NULL,
  `delivery_country` VARCHAR(100) NULL DEFAULT 'India',
  `payment_method` VARCHAR(50) NULL DEFAULT NULL,
  `payment_status` ENUM('Pending', 'Completed', 'Failed', 'Refunded') NOT NULL DEFAULT 'Pending',
  `order_group_id` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `user_id_idx` (`user_id`), 
  INDEX `item_id_idx` (`item_id`), 
  INDEX `idx_tracking_number` (`tracking_number`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_item`
--
INSERT INTO `user_item` (`id`, `user_id`, `item_id`, `quantity_ordered`, `price_at_purchase`, `status`, `order_date`, `tracking_number`, `estimated_delivery_date`, `delivery_name`, `delivery_contact`, `delivery_address_line1`, `delivery_address_line2`, `delivery_city`, `delivery_state`, `delivery_zip_code`, `delivery_country`, `payment_method`, `payment_status`) VALUES
(1, 1, 2, 1, 0.00, 'Confirmed', '2020-06-07 21:08:35', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', NULL, 'Pending'),
(2, 1, 10, 1, 0.00, 'Confirmed', '2020-06-07 21:08:38', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', NULL, 'Pending'),
(3, 3, 7, 1, 0.00, 'Confirmed', '2020-06-07 21:09:06', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', NULL, 'Pending'),
(4, 3, 12, 1, 0.00, 'Confirmed', '2020-06-07 21:09:10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', NULL, 'Pending'),
(5, 5, 5, 1, 0.00, 'Confirmed', '2020-06-07 21:22:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', NULL, 'Pending'),
(6, 5, 1, 1, 0.00, 'Confirmed', '2020-06-07 21:22:03', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'India', NULL, 'Pending');

-- To update the user_item table status ENUM to include 'In Cart' and re-order for clarity:
-- Run this command in your MySQL database (e.g., via phpMyAdmin)
-- ALTER TABLE `user_item` 
-- MODIFY `status` ENUM('In Cart', 'Pending Payment', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled') 
-- NOT NULL DEFAULT 'In Cart'; 
-- Make sure to adjust the DEFAULT if 'Pending Payment' is more appropriate for new orders from checkout.
-- For items added via cart-add.php, 'In Cart' is the correct initial status.

-- If you also need to update existing '1' status values to 'In Cart' (if any were created due to previous script logic):
-- UPDATE `user_item` SET `status` = 'In Cart' WHERE `status` = '1'; -- (Use with caution, check data first)

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `items`
  AUTO_INCREMENT=13;

ALTER TABLE `users`
  AUTO_INCREMENT=7;

ALTER TABLE `product_reviews`
  AUTO_INCREMENT=1;

ALTER TABLE `user_item`
  AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
-- (Added after all tables are created and primary keys are defined)
--

ALTER TABLE `product_reviews`
  ADD CONSTRAINT `fk_review_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user_item`
  ADD CONSTRAINT `fk_user_item_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_item_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

-- Note: The 'users' table above has an 'is_admin' column.
-- With the introduction of a separate 'admin_login' table below,
-- the 'is_admin' column in the 'users' table might become redundant
-- for primary admin authentication, or could be repurposed.
-- The current implementation will prioritize the 'admin_login' table for admin access.

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;