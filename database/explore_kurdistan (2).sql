-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 10, 2026 at 10:02 PM
-- Server version: 9.7.4
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `explore_kurdistan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$12$X8zvGbTGiMMgMmF3LBy.c.aMw7pTvCDoR9m6RxjfhmIofA3o2sGkK');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
CREATE TABLE IF NOT EXISTS `cities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(1, 'Hawler'),
(2, 'Silemani'),
(3, 'Duhok'),
(4, 'Halabja'),
(5, 'Zakho'),
(6, 'Ranya'),
(7, 'Koya'),
(8, 'Rawanduz');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Bilmas', 'bilmasbrjo@gmail.com', 'register php', '2026-12-05 17:31:04'),
(2, 'Bilmas', 'bilmasbrjo@gmail.com', 'hello from another world', '2026-12-05 17:34:13'),
(4, 'eman', 'eman.faisal11122004@gmail.com', 'you did such a great job', '2026-12-05 17:55:16'),
(5, 'Bilmas', 'bilmasbrjo@gmail.com', 'php is a hardest programing language to learn', '2026-12-05 18:34:31'),
(6, 'Bilmas', 'bilmasbrjo@gmail.com', 'hello from koya', '2026-12-06 16:32:16'),
(7, 'Bilmas', 'bilmasbrjo@gmail.com', 'jkhlhlhlhouou', '2026-12-07 08:45:02'),
(9, 'Bilmas', 'bilmasbrjo@gmail.com', 'hello from hawler', '2026-12-10 20:33:53');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

DROP TABLE IF EXISTS `places`;
CREATE TABLE IF NOT EXISTS `places` (
  `id` int NOT NULL AUTO_INCREMENT,
  `city` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`id`, `city`, `name`, `description`, `image`) VALUES
(1, 'Hawler', 'Erbil Citadel', 'One of the oldest cities in the world. It is over 6,000 years old.', 'citadel.avif'),
(2, 'Silemani', 'Goizha Waterfall', 'A beautiful waterfall near Silemani. Good for picnics and photos.', 'Goizha.webp'),
(3, 'Hawler', 'Sami Abdulrahman Park', 'The largest park in Kurdistan Region. It has gardens, lakes, and walking paths for families.', 'samiAbdulrahman.webp'),
(4, 'Hawler', 'Kurdish Textile Museum', 'A museum inside the Citadel walls. It shows centuries of Kurdish weaving and carpet making.', 'museum.webp'),
(5, 'Hawler', 'Qaysari Bazaar', 'A busy market in the heart of Hawler. You can find textiles, spices, jewelry, and handicrafts.', 'qyasare.webp'),
(6, 'Silemani', 'Chavi Land', 'An amusement park with rides and water attractions. The Ferris wheel at sunset has a beautiful view.', 'Chaviland.webp'),
(7, 'Silemani', 'Azmar Mountain', 'A mountain above Silemani, 2,200 meters high. It has panoramic views, picnic spots, and restaurants.', 'Azmer.webp'),
(8, 'Silemani', 'Saholaka', 'A busy street in Sulaymaniyah with shops and cafes. It is a popular place to walk and meet friends.', 'saholaka.webp'),
(9, 'Duhok', 'Lalish Temple', 'The holiest site of the Yazidi faith, in a narrow mountain valley. It has sacred springs and conical roofs.', 'lalish.webp'),
(10, 'Duhok', 'Delal Bridge', 'An ancient stone bridge over the Khabur River near Zakho. It is one of the most photographed places in Kurdistan.', 'delalBridge.webp'),
(11, 'Duhok', 'Duhok Dam', 'A reservoir surrounded by hills. It is perfect for picnics, boat rides, and sunsets.', 'duhokDam.webp'),
(12, 'Duhok', 'Akre Old Town', 'An old town on a mountainside with stone houses and winding alleys. It is famous for Newroz celebrations.', 'akre.webp'),
(13, 'Halabja', 'Halabja Memorial Monument', 'A monument for the victims of the 1988 chemical attack. Its museum has photographs and artifacts.', 'monument.webp'),
(14, 'Halabja', 'Hawraman Valley', 'A UNESCO World Heritage landscape with terraced villages on the mountainsides.', 'hawraman.webp'),
(15, 'Halabja', 'Ahmad Awa Waterfall', 'A waterfall near Halabja, surrounded by green nature. It is great for picnics and photos.', 'ahmadawa.webp'),
(16, 'Halabja', 'Horse Island', 'A small island in a lake near Halabja. You can reach it by boat. It has walking paths and mountain views.', 'horseisland.webp'),
(19, 'Hawler', 'Shandar park', 'Shanadar Park is a central public park in Erbil offering landscaped lawns, a lake, walking paths, and a cave-shaped art gallery.', '76ecd77190be7416.jpg'),
(20, 'Zakho', 'Zakho Bazaar', 'A lively market famous for traditional foods, fabrics, and Kurdish crafts.', 'qyasare.webp'),
(21, 'Zakho', 'Sharnaz Bridge', 'A peaceful historic bridge area along the river near Zakho, popular for walks and photography.', 'delalBridge.webp'),
(22, 'Zakho', 'Bekhal Resort', 'A mountain resort surrounded by waterfalls, caves, and dramatic limestone scenery.', 'duhok.webp'),
(23, 'Ranya', 'Zarivar Park', 'A green lakeside recreation area with walking paths and mountain views.', 'silemaniDetail.webp'),
(24, 'Ranya', 'Choman Valley', 'A scenic highland valley with fresh air, waterfalls, and picnic areas.', 'Azmer.webp'),
(25, 'Ranya', 'Qaladze', 'A historic mountain town known for dramatic landscapes and traditional villages.', 'hawraman.webp'),
(26, 'Koya', 'Koya Castle', 'An old hilltop fortress with panoramic views over Koya and the surrounding mountains.', 'hawlerDetail.webp'),
(27, 'Koya', 'Taq Taq Area', 'A calm countryside destination with orchards, rolling hills, and local restaurants.', 'duhokDetail.webp'),
(28, 'Koya', 'Gulan Mountain', 'A popular hiking and picnic destination near Koya with wide views across the plains.', 'Goizha.webp'),
(29, 'Rawanduz', 'Rawanduz Canyon', 'A spectacular gorge surrounded by steep cliffs and green mountain slopes.', 'duhokDetail.webp'),
(30, 'Rawanduz', 'Bekhal Waterfall', 'Cool mountain waters cascading between cliffs, one of the region’s best-known natural attractions.', 'ahmadawa.webp'),
(31, 'Rawanduz', 'Gali Ali Beg', 'A dramatic waterfall and mountain pass near Rawanduz with forested viewpoints.', 'halabjaDetail.webp');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
