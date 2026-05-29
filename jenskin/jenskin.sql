-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 17, 2026 at 02:58 PM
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
(4, 5, 'dell', 'TenjoLayar', '081214387580', '100ml', 1, 'cod', '', 'pending', '2026-05-10 17:12:44', 98000, 'moist.jpg', 'Honey Moisturizer'),
(10, 5, 'dell', 'kahiyangan', '081214387580', '', 3, 'cod', '', 'pending', '2026-05-15 13:35:49', 90440, 'moist.jpg', 'Gotukola Toner'),
(11, 5, 'dimas', 'TenjoLayar', '081214387580', '', 2, 'transfer', '', 'pending', '2026-05-15 13:52:23', 66900, '', 'Calendula Facial Wash'),
(12, 5, 'dimas', 'kahiyangan', '081546988968', '', 1, 'transfer', '', 'pending', '2026-05-15 13:53:46', 90440, 'moist.jpg', 'Gotukola Toner'),
(13, 5, 'dell', 'TenjoLayar', '081214387580', '', 1, 'transfer', 'jk 100.png', 'pending', '2026-05-15 17:36:10', 98000, 'moist.jpg', 'Honey Moisturizer'),
(14, 5, 'dimas', 'kahiyangan', '081214387580', '', 2, '', '', 'pending', '2026-05-15 18:01:27', 57365, 'deo.png', 'Deodorant Spray'),
(15, 8, 'kamil', 'kahiyangan', '081546988968', '', 1, 'transfer', 'jk 100.png', 'selesai', '2026-05-16 06:18:23', 57365, 'deo.png', 'Deodorant Spray'),
(16, 8, 'kamil', 'kahiyangan', '081214387580', '', 1, 'transfer', 'hee.jpeg', 'pending', '2026-05-16 06:33:02', 162000, 'moist.jpg', 'Jens Belly'),
(17, 8, 'kamil', 'kahiyangan', '081546988968', '', 1, 'transfer', 'BTS ARIRANG.png', 'pending', '2026-05-16 08:29:08', 66900, 'moist.jpg', 'Calendula Facial Wash'),
(18, 8, 'upi', 'kahiyangannn', '081214387580', '', 1, 'transfer', 'BTS ARIRANG.png', 'diproses', '2026-05-16 08:51:25', 66900, 'moist.jpg', 'Calendula Facial Wash');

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
(8, 'lupii', 'fiiiuu@gmail.com', '040507', 'user', '2026-05-10 20:58:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
