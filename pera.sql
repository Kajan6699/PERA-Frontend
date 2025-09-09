-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 09, 2025 at 09:08 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pera`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'New',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'shanjee', 'jdbhjdf@gmail.com', '1234567890', 'sdfghewiwjhdu', 'Completed', '2025-09-04 03:00:49', '2025-09-05 12:47:27'),
(2, 'hgsdvhfds', 'dgvg@gmail.com', '1234567890', 'hdvghds', 'Completed', '2025-09-04 03:06:22', '2025-09-05 12:20:04'),
(3, 'hgvhd', 'hdgvdchhg@gmail.com', '1234567890', 'jhebfj', 'In Progress', '2025-09-04 03:06:40', '2025-09-05 13:00:08'),
(5, 'gvehgfgv', 'fdxcvj@gmail.com', '1234567899', 'uygyhjfd', 'In Progress', '2025-09-04 03:49:43', '2025-09-05 13:00:03'),
(7, 'rtfgh', 'saedfg@gmail.com', '1234567890', 'dfghnb', 'New', '2025-09-05 13:12:24', '2025-09-05 13:12:24'),
(8, 'hggbfwer', 'sdfgh@gmail.com', '1234567888', 'esdfghjnme', 'New', '2025-09-08 22:22:51', '2025-09-08 22:22:51');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_04_081404_create_contact_messages_table', 1),
(5, '2025_09_04_081725_create_personal_access_tokens_table', 1),
(8, '2025_09_04_095500_create_projects_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `blurb` text DEFAULT NULL,
  `owner` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `img`, `blurb`, `owner`, `address`, `price`, `status`, `images`, `created_at`, `updated_at`) VALUES
(2, 'Coastal Viaduct', '/images/project2.jpg', 'Segmental pier works, post-tensioning, and marine piling operations.', 'Southern Ports', 'Coastal Zone, Matara', 'LKR 420M', 'ongoing', '[\"/images/project2.jpg\",\"/images/Project1.jpeg\",\"/images/project3.jpg\"]', '2025-09-04 10:01:37', '2025-09-05 03:17:06'),
(3, 'Transit Hub Facadeggcgsd', 'uploads/projects/lrLF9TlElqntaNzffXYdIibDwzkfPOqHu9GApw3H.jpg', 'Unitized curtain wall installation with thermal and acoustic performance.', 'Urban Council', 'Central Bus Terminal, Kandy', '123456', 'finished', '[\"\\/images\\/project3.jpg\",\"\\/images\\/Project1.jpeg\",\"\\/images\\/project2.jpg\",\"uploads\\/projects\\/iK0ubhhICPvlf3JH3nB5dhuHdgbxbaJS2KXUepXH.jpg\"]', '2025-09-04 10:01:37', '2025-09-05 00:47:29'),
(6, 'Coastal Viaduct', '/images/project2.jpg', 'Segmental pier works, post-tensioning, and marine piling operations.', 'Ports Authority', 'Harbour Link, Galle', 'LKR 405M', 'ongoing', '[\"/images/project2.jpg\",\"/images/project3.jpg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(7, 'Ready-Mix Plant Upgrade', '/images/Project1.jpeg', 'Batching efficiency improvements and automated QA/QC lab integration.', 'CementCo', 'Industrial Zone, Puttalam', 'LKR 98M', 'finished', '[\"/images/Project1.jpeg\",\"/images/project3.jpg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(8, 'Cable-Stayed Link', 'uploads/projects/Yw9lQ9d7y53syQzjflTx7QX2wIjE1oZVZWaoi19E.jpg', 'Stay-cable stressing, deck closure pours, and final commissioning.', 'Highways Authority', 'River Crossing, Anuradhapura', 'LKR 510M', 'finished', '[\"uploads\\/projects\\/6eQIaSOYMjDNTN8QBx6afSuIVwirDoQBvoKqtXpe.jpg\",\"uploads\\/projects\\/fbr7AIY30nvCYpi3Xno10sfvoZTud2HKMgt0Iv9z.jpg\"]', '2025-09-04 10:01:37', '2025-09-08 23:50:06'),
(9, 'Cable-Stayed Link', '/images/project2.jpg', 'Stay-cable stressing, deck closure pours, and final commissioning.', 'Highways Authority', 'North Link, Vavuniya', 'LKR 470M', 'finished', '[\"/images/project2.jpg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(10, 'Industrial Warehouse', '/images/project3.jpg', 'Pre-engineered structure with racking, fire systems, and dock levellers.', 'Retail Logistics', 'Katunayake FTZ', 'LKR 220M', 'ongoing', '[\"/images/project3.jpg\",\"/images/project2.jpg\"]', '2025-09-04 10:01:37', '2025-09-04 10:51:16'),
(11, 'Ready-Mix Plant Upgrade', '/images/Project1.jpeg', 'Batching efficiency improvements and automated QA/QC lab integration.', 'Allied Concrete', 'Seeduwa Industrial Park', 'LKR 110M', 'ongoing', '[\"/images/Project1.jpeg\"]', '2025-09-04 10:01:37', '2025-09-05 03:17:01'),
(12, 'Industrial Warehouse', '/images/project3.jpg', 'Pre-engineered structure with racking, fire systems, and dock levellers.', 'Agro Storage', 'Kurunegala', 'LKR 195M', 'finished', '[\"/images/project3.jpg\",\"/images/Project1.jpeg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(13, 'Cable-Stayed Link', '/images/project2.jpg', 'Stay-cable stressing, deck closure pours, and final commissioning.', 'Highways Authority', 'Mahaweli Crossing', 'LKR 530M', 'finished', '[\"/images/project2.jpg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(14, 'Industrial Warehouse', '/images/project3.jpg', 'Pre-engineered structure with racking, fire systems, and dock levellers.', 'Textile Supply', 'Wathupitiwala EPZ', 'LKR 210M', 'finished', '[\"/images/project3.jpg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(15, 'Ready-Mix Plant Upgrade', '/images/Project1.jpeg', 'Batching efficiency improvements and automated QA/QC lab integration.', 'Union Mix', 'Gampaha', 'LKR 105M', 'finished', '[\"/images/Project1.jpeg\"]', '2025-09-04 10:01:37', '2025-09-04 10:01:37'),
(17, 'gfvhbnsd', '/storage/uploads/projects/yHytI3IMkaW9A8OQN9UEOWp1z9x09bCstGBKfUxL.jpg', 'fghvbnd', 'fgbhn', 'dfghbn', '123456', 'finished', '[\"\\/storage\\/uploads\\/projects\\/2ZSpastSCW27GOY2izlEtUXwGYXOZ2uNnwtTN2BK.jpg\"]', '2025-09-04 14:15:26', '2025-09-09 00:12:49'),
(18, 'Cable-Stayed Link', '/storage/uploads/projects/jn2QNAf5cHYe7efPoncR81yW2xS7z6UIgiehYr6w.jpg', 'Stay-cable stressing, deck closure pours, and final commissioning.', 'Highways Authority', 'River Crossing, Anuradhapura', '510', 'finished', '[]', '2025-09-04 14:41:29', '2025-09-08 22:18:55'),
(22, 'Demo Projectgb 1757021286', NULL, 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[]', '2025-09-04 15:58:06', '2025-09-04 15:58:06'),
(23, 'Demo Projectgb 1757021315', NULL, 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[]', '2025-09-04 15:58:35', '2025-09-04 15:58:35'),
(24, 'Demo Projectgb 1757021321', NULL, 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[]', '2025-09-04 15:58:40', '2025-09-04 15:58:40'),
(25, 'Demo Projectgb 1757021330', NULL, 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[]', '2025-09-04 15:58:49', '2025-09-04 15:58:49'),
(26, 'Demo Projectgb 1757021332', NULL, 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[]', '2025-09-04 15:58:52', '2025-09-04 15:58:52'),
(28, 'hebde', 'uploads/projects/NP29aV1iXdniQYTYyK2ODTYpHyuIK9z4PXSJJn0N.jpg', 'd. db', 'edde', 'bhv d', '34516', 'ongoing', '[\"uploads\\/projects\\/iA93YNYk2HGMYMs7c4OCL5n8m0gBskjB2hq4wQCd.jpg\"]', '2025-09-04 23:08:54', '2025-09-04 23:08:54'),
(29, 'ewfgdhsjk', 'uploads/projects/M0flSQJ37oSBR7MNva4YI7951PAEDZLOjCIOZsBn.jpg', 'retfgyhjk', 'werty', 'werftghjk', '123456788888', 'ongoing', '[\"uploads\\/projects\\/bjjR7lYHWwBIy1HYkhF4HaWNX6B3bHtZAwH010P5.jpg\"]', '2025-09-04 23:38:34', '2025-09-04 23:38:34'),
(30, 'Demo Projectgb 1757052545', NULL, 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[]', '2025-09-05 00:39:04', '2025-09-05 00:39:04'),
(31, 'Demo Projectgb 1757061780', 'uploads/projects/9VScUv2SkCrTF7NiYqOJPuZCdEnYqk0ZgGfpTnRc.jpg', 'Short blurb from Postman', 'ACME Holdings', 'Colombo', '185000000', 'ongoing', '[\"uploads\\/projects\\/fkp9v4W4JfUCyYx9lzE8Ct7bwfXAaKpuCC8iihIm.jpg\",\"uploads\\/projects\\/JeiyV0uq8ViNIQhg4oOij6c9mfMaTp9HsYJeguGv.jpg\",\"uploads\\/projects\\/iA8BmNiG6LuxAwhx2BHgGLKn3NTHFCO3nhoX0WrB.jpg\",\"uploads\\/projects\\/HoBse7ycNlQnswmjeSKmHENKitbDylkL9w75yhFp.jpg\"]', '2025-09-05 03:12:59', '2025-09-09 00:26:11'),
(32, 'dfgh', 'uploads/projects/Z16HhEnybCjBnBgpgbDXGQtercwRrXzz37O4buD5.jpg', 'dfghjds', 'behgdgu', 'hgvgdtyg', '345252', 'finished', '[\"uploads\\/projects\\/P5yT7Q0HByBvpy4GJtdhvwcg8soBuJzBUHntsK9A.jpg\"]', '2025-09-05 03:18:44', '2025-09-05 03:18:44'),
(34, 'fr', 'uploads/projects/RXy0zeuZRzQlVtqu0IwlTPaVqih1G9Kxw07qqKJS.jpg', 'drfghjnm', 'dfghjs', 'fghjmfdc', '122222000000', 'finished', '[\"uploads\\/projects\\/XZiM3cGQLbpUSyyidnsHGcqtyhVhY9KVMOKFGXaK.jpg\",\"uploads\\/projects\\/K4uPay3lrHYjPbkiv0xKWCa5mdxGijtU3h1eFFLY.jpg\"]', '2025-09-08 23:51:15', '2025-09-09 00:04:20');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'peraEng9182', 'admin@example.com', NULL, '$2y$12$R7yqqAaVxqNgohDpbs53pOsBS41fwpMVhosKPEwVXuo7FEe6Uy0V2', NULL, '2025-09-09 07:00:41', '2025-09-09 01:35:48'),
(2, 'peraeng', 'PERAENG00110', 'peraeng.com', NULL, 'Little5*', NULL, '2025-09-09 07:04:01', '2025-09-09 07:04:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id_index` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
