-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 08, 2026 at 02:35 AM
-- Server version: 10.11.13-MariaDB-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user20236002`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `nama_foto` varchar(255) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `nama_foto`, `deskripsi`, `kategori`, `tanggal`) VALUES
(1, 'satu.webp', 'Well', 'Vibe', '2026-05-01 18:19:33'),
(2, 'dua.webp', 'Seger Men', 'Menu', '2025-03-16 13:38:51'),
(8, 'hero.jpeg', 'Oh this is awesome', 'Special', '2026-05-07 04:50:08'),
(9, '1.jpg', 'Cool ', 'Guitaris', '2026-05-07 04:54:40'),
(10, 'GettyImages-2231911830-00b87b5565ff4cb9a2380db483ce82b1.jpg', 'Akhirnya bisa vibing bareng Oasis', 'Guest Star', '2026-05-08 01:29:03'),
(11, 'our-cozy-bar.jpg', 'Tempatnya cozy banget', 'Place', '2026-05-08 01:33:08'),
(14, 'Screenshot_20260310_094225_Gallery (1).jpg', 'Perusuh', 'Strangers', '2026-05-08 02:04:39'),
(15, 'IMG-20260206-WA0061.jpg', 'Top 1 spender in April', 'Customers', '2026-05-08 02:07:49'),
(16, 'ketempelan.jpeg', 'ketempelan waktu nongkrong disini', 'Ghost', '2026-05-08 02:09:37'),
(17, '7475243630119159351.png', 'Guest Star andalan kalau disini', 'Guest Star', '2026-05-08 02:11:14'),
(18, 'IMG-20250720-WA0042.jpeg', '50 aja kak', 'BU', '2026-05-08 02:16:45');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `komentar` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `nama`, `komentar`, `rating`, `created_at`) VALUES
(1, 'Pauline Aja', 'Semua sajiannya enak dan affordable', 5, '2026-05-06 06:33:42'),
(2, 'Celeng Meong', 'Gilak ini enak bgt men tempatnya', 4, '2026-05-06 06:33:42'),
(3, 'Acong Geming', 'Pelayanannya ramah, waitersnya lucu gemes', 5, '2026-05-06 06:33:42'),
(4, 'Hanung Fotografer', 'Gokil sih lightingnya, cocok buat cinematic aerokkk', 5, '2026-05-06 06:33:42'),
(5, 'Dono Real', 'Musik asik enak buat joget', 4, '2026-05-06 06:33:42'),
(6, 'Pakde Pelatih', 'Rekomen buat ngedate, menunya lengkap', 5, '2026-05-06 06:33:42'),
(7, 'Hanan Pendekar', 'Guest Starnya gacor', 4, '2026-05-06 06:33:42'),
(8, 'Ramuy Plenger', 'Alkoholnya lengkap mantap', 5, '2026-05-06 06:33:42'),
(9, 'Opet !Error', 'Cozy, ada space untuk berfikir', 4, '2026-05-06 06:33:42'),
(13, 'Kayis', 'Seru banget wajib kesini tiap weekend dehh', 5, '2026-05-07 03:42:31'),
(19, 'Haters', 'Mahal, gaenak, sound burik, bau', 1, '2026-05-07 07:41:37'),
(24, 'minumannya enak murah tempat keren', 'celink ganteng', 1, '2026-05-08 01:55:31'),
(25, 'minumannya enak murah tempat keren', 'celink jahat', 1, '2026-05-08 01:57:34');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `judul`, `deskripsi`, `gambar`) VALUES
(1, 'Coffee Time', 'Coffee is never boring! Our coffee blends will keep you energized.', 'https://www.shutterstock.com/shutterstock/videos/1068771494/thumb/6.jpg?ip=x480'),
(2, 'Snack & Chill', 'Snacks and heavy meals that make your stomach full', 'https://www.shutterstock.com/shutterstock/videos/3396146537/thumb/1.jpg?ip=x480'),
(3, 'Vibes & Drinks', 'Raise your glass! A cocktail or mocktail is ready to accompany you.', 'https://images.fineartamerica.com/images-medium-large-5/glass-of-red-wine-on-black-background-josep-maria-penalver.jpg'),
(4, 'Night Groove', 'Live beats that make hanging out even more exciting', 'https://www.soundhammer.in/cdn/shop/articles/Gear_Live_Music_Image.webp?v=1744170034');

-- --------------------------------------------------------

--
-- Table structure for table `stats`
--

CREATE TABLE `stats` (
  `id` int(11) NOT NULL,
  `label` varchar(50) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stats`
--

INSERT INTO `stats` (`id`, `label`, `nilai`) VALUES
(1, 'Coffee', 95),
(2, 'Vibe', 90),
(3, 'Service', 85),
(4, 'Comfort', 92),
(5, 'Community', 88);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
