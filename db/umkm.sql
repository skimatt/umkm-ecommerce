-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jan 2026 pada 18.35
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umkm`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipient` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address_line_1` text NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `recipient`, `phone`, `address_line_1`, `city`, `postal_code`, `is_primary`, `created_at`) VALUES
(4, 19, 'Skimatt', '2838273738', 'contoh', 'Kota Banda Aceh', '9888', 1, '2026-01-04 04:42:26'),
(5, 18, 'Skimatt', '2838273738', 'jakarta raya, indonesia', 'Kota Banda Aceh', '9888', 1, '2026-01-05 00:23:55'),
(6, 18, 'Skimatt', '2838273738', 'jakarta raya, indonesia', 'Kota Banda Aceh', '9888', 0, '2026-01-05 00:24:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Seblak', 'seblak'),
(2, 'Topping', 'topping'),
(3, 'Paket Seblak', 'paket-seblak'),
(4, 'Minuman', 'minuman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `note` text DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT NULL,
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tracking_number` varchar(100) DEFAULT NULL,
  `payment_method` enum('transfer','cod') NOT NULL DEFAULT 'transfer',
  `status` enum('pending','confirmed','processing','shipped','completed','cancelled') DEFAULT 'pending',
  `order_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `note`, `total_amount`, `shipping_cost`, `tracking_number`, `payment_method`, `status`, `order_date`) VALUES
(32, 'INV-260103-8024', 19, 'Skimatt', 'skimatt10@gmail.com', '082239434989', 'eeeeeeeee, jakarta, 8733', 'wwwwwwwwwww', 65000.00, 50000.00, NULL, 'cod', 'completed', '2026-01-03 21:46:21'),
(33, 'INV-260103-4700', 19, 'Skimatt', 'skimatt10@gmail.com', '082239434989', 'eeeeeeeee, jakarta, 8733', '', 62000.00, 50000.00, NULL, 'transfer', 'completed', '2026-01-03 21:49:59'),
(34, 'INV-260103-5100', 19, 'Skimatt', 'skimatt10@gmail.com', '2838273738', 'contoh, Kota Banda Aceh, 9888', 'halo bg antar cepat laper', 116000.00, 18000.00, NULL, 'cod', 'completed', '2026-01-03 22:42:53'),
(35, 'INV-260104-3921', 18, 'Skimatt', 'admin@gmail.com', '2838273738', 'jakarta raya, indonesia, Kota Banda Aceh, 9888', 'kk', 31000.00, 18000.00, NULL, 'cod', 'completed', '2026-01-04 18:24:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(8, 32, 3, 'Mie Caluk Pedas Gila', 15000.00, 1, 15000.00),
(9, 33, 1, 'Mie Caluk Original', 12000.00, 1, 12000.00),
(10, 34, 1, 'Mie Caluk Original', 12000.00, 4, 48000.00),
(11, 34, 3, 'Mie Caluk Pedas Gila', 15000.00, 1, 15000.00),
(12, 34, 4, 'Mie Caluk Telur', 16000.00, 2, 32000.00),
(13, 34, 13, 'Teh Hangat', 3000.00, 1, 3000.00),
(14, 35, 2, 'Seblak Pedas', 13000.00, 1, 13000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('skimatt10@gmail.com', '2ecd997862b72e57fb182c435733835ee7f2eb0dac457ca0f1663a7750f08365', '2026-01-03 22:36:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Seblak Original', 'seblak-original', 'Seblak kuah kental khas dengan aroma kencur dan rasa gurih pedas seimbang.', 12000.00, 95, 1, '2026-01-04 03:23:56', '2026-01-05 00:30:39'),
(2, 1, 'Seblak Pedas', 'seblak-pedas', 'Seblak dengan level pedas lebih nendang dan kuah kental khas.', 13000.00, 99, 1, '2026-01-04 03:23:56', '2026-01-05 00:24:29'),
(3, 1, 'Seblak Pedas Gila', 'seblak-pedas-gila', 'Seblak super pedas untuk pecinta tantangan sejati.', 15000.00, 78, 1, '2026-01-04 03:23:56', '2026-01-05 00:30:39'),
(4, 1, 'Seblak Telur', 'seblak-telur', 'Seblak gurih dengan tambahan telur ayam segar.', 16000.00, 78, 1, '2026-01-04 03:23:56', '2026-01-04 23:18:51'),
(5, 2, 'Topping Tahu Crispy', 'topping-tahu-crispy', 'Topping tahu crispy renyah untuk seblak.', 3000.00, 200, 1, '2026-01-04 03:23:56', '2026-01-05 00:30:53'),
(6, 2, 'Topping Tempe Crispy', 'topping-tempe-crispy', 'Topping tempe crispy gurih pelengkap seblak.', 3000.00, 200, 1, '2026-01-04 03:23:56', '2026-01-05 00:30:53'),
(7, 2, 'Topping Bakwan Sayur', 'topping-bakwan-sayur', 'Bakwan sayur renyah sebagai topping seblak.', 3000.00, 150, 1, '2026-01-04 03:23:56', '2026-01-05 00:30:53'),
(8, 2, 'Topping Pisang Goreng', 'topping-pisang-goreng', 'Pisang goreng manis gurih sebagai tambahan.', 4000.00, 150, 1, '2026-01-04 03:23:56', '2026-01-05 00:30:53'),
(9, 3, 'Paket Seblak Pelajar', 'paket-seblak-pelajar', 'Seblak Original + 2 topping pilihan.', 16000.00, 100, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:04'),
(10, 3, 'Paket Seblak Kenyang', 'paket-seblak-kenyang', 'Seblak Pedas + telur + 2 topping.', 22000.00, 100, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:04'),
(11, 3, 'Paket Seblak Nongkrong', 'paket-seblak-nongkrong', '2 porsi seblak + 4 topping, cocok untuk rame-rame.', 35000.00, 80, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:04'),
(12, 4, 'Es Teh Manis Dingin', 'es-teh-manis-dingin', 'Es teh manis segar, penetral pedas seblak.', 4000.00, 200, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:14'),
(13, 4, 'Teh Hangat Manis', 'teh-hangat-manis', 'Teh hangat manis untuk menemani seblak.', 3000.00, 199, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:14'),
(14, 4, 'Air Mineral Dingin', 'air-mineral-dingin', 'Air mineral segar pelepas pedas.', 3000.00, 200, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:14'),
(15, 4, 'Es Jeruk Segar', 'es-jeruk-segar', 'Es jeruk segar dengan rasa asam manis alami.', 5000.00, 150, 1, '2026-01-04 03:23:56', '2026-01-05 00:31:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_galleries`
--

CREATE TABLE `product_galleries` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `product_galleries`
--

INSERT INTO `product_galleries` (`id`, `product_id`, `filename`, `is_main`, `uploaded_at`) VALUES
(58, 1, 'prod_1_1767475539_0.jpg', 1, '2026-01-04 04:25:39'),
(59, 2, 'prod_2_1767475545_0.jpg', 1, '2026-01-04 04:25:45'),
(60, 3, 'prod_3_1767475552_0.jpg', 1, '2026-01-04 04:25:52'),
(61, 4, 'prod_4_1767475558_0.jpg', 1, '2026-01-04 04:25:58'),
(62, 5, 'prod_5_1767475568_0.jpg', 1, '2026-01-04 04:26:08'),
(63, 6, 'prod_6_1767475575_0.jpg', 1, '2026-01-04 04:26:15'),
(64, 7, 'prod_7_1767475581_0.jpg', 1, '2026-01-04 04:26:21'),
(65, 8, 'prod_8_1767475586_0.jpg', 1, '2026-01-04 04:26:26'),
(66, 9, 'prod_9_1767475593_0.jpg', 1, '2026-01-04 04:26:33'),
(67, 10, 'prod_10_1767475600_0.jpg', 1, '2026-01-04 04:26:40'),
(68, 11, 'prod_11_1767475609_0.jpg', 1, '2026-01-04 04:26:49'),
(69, 12, 'prod_12_1767475617_0.jpg', 1, '2026-01-04 04:26:57'),
(70, 11, 'prod_11_1767475624_0.jpg', 1, '2026-01-04 04:27:04'),
(71, 13, 'prod_13_1767475631_0.jpg', 1, '2026-01-04 04:27:11'),
(72, 14, 'prod_14_1767475640_0.jpg', 1, '2026-01-04 04:27:20'),
(73, 15, 'prod_15_1767475647_0.jpg', 1, '2026-01-04 04:27:27'),
(74, 10, 'prod_10_1767475655_0.jpg', 1, '2026-01-04 04:27:35'),
(75, 2, 'prod_2_1767476670_0.jpg', 1, '2026-01-04 04:44:30'),
(76, 2, 'prod_2_1767476670_1.jpg', 0, '2026-01-04 04:44:30'),
(77, 2, 'prod_2_1767476670_2.jpg', 0, '2026-01-04 04:44:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') DEFAULT 'customer',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `google_id`, `profile_picture`, `password`, `role`, `last_login`, `created_at`) VALUES
(18, '', 'admin@gmail.com', NULL, NULL, '$2y$10$ueKwKvwXR/..ZXRLWVqamunsNqQvt194rxbI9WzPOhPI0iRPZCyKG', 'admin', NULL, '2025-12-28 18:39:54'),
(19, 'Skimatt', 'skimatt10@gmail.com', '116586366648585429620', 'https://lh3.googleusercontent.com/a/ACg8ocKBaF24qqHIYbldxlY0IPuurJAH1oK8h1uTVhW3EYJkikg5tZ8=s96-c', '$2y$10$rAzXDmbaxZKX3PG2OcDtseeR.cucBMY4..Ffx6NCEAwRskgfTPhG6', 'customer', NULL, '2025-12-28 13:48:16'),
(20, 'nexora', 'nexora80@gmail.com', '107697523223167556554', 'https://lh3.googleusercontent.com/a/ACg8ocIdi1NwOyjAA6-Q6wLrz8a4XqD1CxNgCxOzNlqDlWq3-YPI8g=s96-c', '$2y$10$E8mtTN4sSMENTa8ucU/gR.WXMKqTVQGU7BzPqxHxK3Jl5qOjXzMgG', 'customer', NULL, '2026-01-04 03:07:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `web_settings`
--

CREATE TABLE `web_settings` (
  `id` int(11) NOT NULL,
  `store_name` varchar(100) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `hero_heading_1` varchar(150) DEFAULT 'Belanja Kebutuhan',
  `hero_heading_2` varchar(150) DEFAULT 'Lebih Mudah.',
  `contact_phone` varchar(50) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `contact_address` text DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account` varchar(100) DEFAULT NULL,
  `bank_owner` varchar(100) DEFAULT NULL,
  `store_city` varchar(100) DEFAULT 'Bireuen',
  `hero_image` varchar(255) DEFAULT 'default_hero.jpg',
  `about_title` varchar(255) DEFAULT 'Visi & Misi Kami',
  `about_content` text DEFAULT 'TokoMVP hadir untuk memberdayakan UMKM lokal dengan menyediakan platform belanja online yang mudah dan terpercaya.',
  `about_image` varchar(255) DEFAULT 'default_about.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `web_settings`
--

INSERT INTO `web_settings` (`id`, `store_name`, `tagline`, `hero_heading_1`, `hero_heading_2`, `contact_phone`, `contact_email`, `contact_address`, `bank_name`, `bank_account`, `bank_owner`, `store_city`, `hero_image`, `about_title`, `about_content`, `about_image`) VALUES
(1, 'Seblak Nagih', 'Seblak Pedas Kencur • Kuah Kental • Topping Melimpah', 'Seblak Khas', 'Pedasnya Bikin Balik Lagi', '082239434989', 'seblaknagih@gmail.com', 'Jl. Nasional Bireuen – Banda Aceh, Bireuen', 'BCA', '123456789089', 'Seblak Nagih', 'Bireuen', 'banners_1767547735.jpg', 'Tentang Seblak Nagih', 'Seblak Nagih adalah UMKM kuliner lokal yang menyajikan seblak khas dengan kuah kental, aroma kencur yang kuat, dan level pedas yang bisa disesuaikan. Kami menggunakan bahan segar setiap hari dan melayani pesanan cepat untuk makan di tempat maupun delivery.', 'about_seblak.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `fk_order_user` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`token`),
  ADD KEY `email` (`email`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `product_galleries`
--
ALTER TABLE `product_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `web_settings`
--
ALTER TABLE `web_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `product_galleries`
--
ALTER TABLE `product_galleries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `fk_address_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `product_galleries`
--
ALTER TABLE `product_galleries`
  ADD CONSTRAINT `fk_product_gallery` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
