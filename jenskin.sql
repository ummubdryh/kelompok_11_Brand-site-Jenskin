-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2026 at 02:39 AM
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
-- Database: `jenskin`
--

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `pengirim` enum('user','admin') DEFAULT NULL,
  `dibaca` enum('yes','no') DEFAULT 'no',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id`, `user_id`, `pesan`, `pengirim`, `dibaca`, `created_at`) VALUES
(1, 8, 'halo', 'user', 'yes', '2026-05-17 14:53:59'),
(2, 8, 'Berapa lama pengiriman?', 'user', 'yes', '2026-05-17 14:54:02'),
(3, 8, 'secepatnya ', 'admin', 'yes', '2026-05-17 14:57:27'),
(4, 1, 'Produk masih ready?', 'user', 'yes', '2026-05-17 15:03:42'),
(5, 1, 'masih kak', 'admin', 'yes', '2026-05-17 15:10:01'),
(6, 8, 'mohon tunggu proses pengirimannya ya kak', 'admin', 'yes', '2026-05-17 15:20:03'),
(7, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:35'),
(8, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:38'),
(9, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:38'),
(10, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:41'),
(11, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:41'),
(12, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:44'),
(13, 8, 'Bisa COD?', 'user', 'yes', '2026-05-17 15:48:44'),
(14, 9, 'Produk masih ready?', 'user', 'yes', '2026-05-18 03:12:45'),
(15, 9, 'Produk masih ready?', 'user', 'yes', '2026-05-18 03:12:48'),
(16, 9, 'Produk masih ready?', 'user', 'yes', '2026-05-18 03:12:48'),
(17, 9, 'Produk masih ready?', 'user', 'yes', '2026-05-18 03:12:51'),
(18, 9, 'Produk masih ready?', 'user', 'yes', '2026-05-18 03:12:51'),
(19, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:05'),
(20, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:08'),
(21, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:08'),
(22, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:11'),
(23, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:11'),
(24, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:14'),
(25, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:14'),
(26, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:17'),
(27, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:17'),
(28, 9, 'Berapa lama pengiriman?', 'user', 'yes', '2026-05-18 03:13:18'),
(29, 9, 'Berapa lama pengiriman?', 'user', 'yes', '2026-05-18 03:13:21'),
(30, 9, 'Berapa lama pengiriman?', 'user', 'yes', '2026-05-18 03:13:21'),
(31, 9, 'Berapa lama pengiriman?', 'user', 'yes', '2026-05-18 03:13:25'),
(32, 9, 'Berapa lama pengiriman?', 'user', 'yes', '2026-05-18 03:13:25'),
(33, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:26'),
(34, 9, 'Bisa COD?', 'user', 'yes', '2026-05-18 03:13:26'),
(35, 9, 'masih kak', 'admin', 'no', '2026-05-18 03:14:15'),
(36, 9, 'masih kak', 'admin', 'no', '2026-05-18 03:14:20'),
(37, 9, 'masih kak', 'admin', 'no', '2026-05-18 03:14:25'),
(38, 1, 'halo', 'user', 'yes', '2026-05-18 03:25:24'),
(39, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:16'),
(40, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:23'),
(41, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:26'),
(42, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:29'),
(43, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:32'),
(44, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:35'),
(45, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:38'),
(46, 9, 'bisa banget ka', 'admin', 'no', '2026-05-22 08:02:41'),
(47, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:34'),
(48, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:37'),
(49, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:40'),
(50, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:43'),
(51, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:46'),
(52, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:49'),
(53, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:52'),
(54, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:55'),
(55, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:19:59'),
(56, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:03'),
(57, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:07'),
(58, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:11'),
(59, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:15'),
(60, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:19'),
(61, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:23'),
(62, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:27'),
(63, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:31'),
(64, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:35'),
(65, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:39'),
(66, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:43'),
(67, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:47'),
(68, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:51'),
(69, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:55'),
(70, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:20:59'),
(71, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:21:03'),
(72, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:21:07'),
(73, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:21:11'),
(74, 1, 'ada yang bisa saya bantu?', 'admin', 'yes', '2026-05-22 08:21:15'),
(75, 1, 'secepatnya ', 'admin', 'yes', '2026-05-22 08:22:33'),
(76, 1, 'Produk masih ready?', 'user', 'yes', '2026-05-22 08:50:14'),
(77, 1, 'masih ka', 'admin', 'no', '2026-05-28 12:13:34');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nohp` varchar(20) DEFAULT NULL,
  `varian` varchar(50) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `pembayaran` varchar(20) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `status` enum('pending','diproses','selesai') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga` int(11) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `produk` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `nama`, `alamat`, `nohp`, `varian`, `jumlah`, `pembayaran`, `bukti`, `status`, `created_at`, `harga`, `gambar`, `produk`) VALUES
(4, 5, 'dell', 'TenjoLayar', '081214387580', '100ml', 1, 'cod', '', 'selesai', '2026-05-10 17:12:44', 98000, 'moist.jpg', 'Honey Moisturizer'),
(11, 5, 'dimas', 'TenjoLayar', '081214387580', '', 2, 'transfer', '', 'selesai', '2026-05-15 13:52:23', 66900, '', 'Calendula Facial Wash'),
(17, 8, 'kamil', 'kahiyangan', '081546988968', '', 1, 'transfer', 'BTS ARIRANG.png', 'selesai', '2026-05-16 08:29:08', 66900, 'moist.jpg', 'Calendula Facial Wash'),
(19, 9, 'Ummu Badriyah', 'perumahan GSP sono keling-kesambi-kota cirebon', '083187117702', '', 1, 'cod', '', 'selesai', '2026-05-17 16:11:27', 162000, 'collagen.png', 'Jens Belly');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `gambar`, `deskripsi`) VALUES
(1, 'Gotukola Toner', 90440, 'toner.jpeg', 'Toner untuk melembabkan wajah'),
(2, 'Green Apple Face Serum', 87500, 'serum.jpeg', 'Serum wajah green apple'),
(3, 'Honey Moisturizer', 98000, 'moist.jpg', 'Moisturizer dengan madu'),
(4, 'Glazing Lip Serum', 76630, 'lip.jpeg', 'Lip serum glossy'),
(5, 'Deodorant Spray', 57365, 'deo.png', 'Spray deodorant tahan lama'),
(6, 'Jens Belly', 162000, 'collagen.png', 'Collagen untuk tubuh');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Jenskin', 'admin@gmail.com', '123456', 'admin', '2026-04-17 06:28:09'),
(5, 'samid', 'arii@gmail.com', '110107', 'user', '2026-05-09 17:22:00'),
(8, 'lupii', 'fiiiuu@gmail.com', '040507', 'user', '2026-05-10 20:58:42'),
(9, 'ummu', 'ummucantik@gmail.com', '123', 'user', '2026-05-17 16:09:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
