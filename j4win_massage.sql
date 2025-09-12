-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 03, 2025 at 06:28 PM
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
-- Database: `j4win_massage`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `contact_number` varchar(255) NOT NULL,
  `home_address` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `hotel_address` varchar(255) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `pax` int(11) DEFAULT NULL,
  `hours` int(11) DEFAULT NULL,
  `service` varchar(255) DEFAULT NULL,
  `branch` varchar(255) DEFAULT NULL,
  `therapist` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `user_id`, `date`, `time`, `contact_number`, `home_address`, `type`, `hotel_address`, `landmark`, `pax`, `hours`, `service`, `branch`, `therapist`, `status`, `created_at`, `updated_at`) VALUES
(5, 'justin boyson', 8, '2025-09-18', '22:06:00', '09123456789', '123 Albay st.', 'home', NULL, 'Near jollibee', 1, 2, '2', 'Pampanga', 'Snow', 'confirmed', '2025-09-03 06:05:13', '2025-09-03 06:06:48');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('j4win_massage_cache_admin@example.com|127.0.0.1:timer', 'i:1756908225;', 1756908225),
('j4win_massage_cache_justinderi2@gmail.com|127.0.0.1', 'i:1;', 1756913971),
('j4win_massage_cache_justinderi2@gmail.com|127.0.0.1:timer', 'i:1756913971;', 1756913971);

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
(4, '2025_06_26_155657_create_appointments_table', 1),
(5, '2025_07_04_124121_update_users_table_add_names_and_user_type', 1),
(6, '2025_07_04_140737_update_appointments_table_add_details', 1),
(7, '2025_07_04_144418_add_name_and_userid_to_appointments_table', 1),
(8, '2025_07_11_121632_update_users_table_add_gender_phone_image', 1),
(9, '2025_07_13_064305_add_status_to_appointments_table', 1),
(10, '2025_08_31_000000_create_otp_codes_table', 1),
(11, '2025_09_01_132051_add_service_after_hours_to_appointments_table', 1),
(12, '2025_09_02_133941_create_services_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(10) NOT NULL,
  `purpose` varchar(32) NOT NULL DEFAULT 'login',
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `consumed_at` timestamp NULL DEFAULT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `user_id`, `code`, `purpose`, `expires_at`, `consumed_at`, `attempts`, `created_at`, `updated_at`) VALUES
(1, 1, '175878', 'login', '2025-09-03 11:23:49', '2025-09-03 03:23:49', 0, '2025-09-03 03:23:14', '2025-09-03 03:23:49'),
(2, 1, '507305', 'login', '2025-09-03 11:37:06', '2025-09-03 03:37:06', 0, '2025-09-03 03:36:31', '2025-09-03 03:37:06'),
(3, 1, '743251', 'login', '2025-09-03 13:11:30', '2025-09-03 05:11:30', 0, '2025-09-03 05:11:00', '2025-09-03 05:11:30'),
(4, 1, '475402', 'login', '2025-09-03 14:03:24', '2025-09-03 06:03:24', 0, '2025-09-03 06:02:57', '2025-09-03 06:03:24'),
(5, 8, '837361', 'login', '2025-09-03 14:04:42', '2025-09-03 06:04:42', 0, '2025-09-03 06:03:59', '2025-09-03 06:04:42'),
(6, 1, '706012', 'login', '2025-09-03 14:06:33', '2025-09-03 06:06:33', 0, '2025-09-03 06:06:04', '2025-09-03 06:06:33'),
(7, 8, '429849', 'login', '2025-09-03 15:39:49', '2025-09-03 07:39:49', 0, '2025-09-03 07:39:17', '2025-09-03 07:39:49');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `price`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Swedish Massage', 899.00, 'A classic relaxing massage therapy using long strokes, kneading, and circular movements. Perfect for first-time clients and those seeking stress relief. 1-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(2, 'Shiatsu Massage', 999.00, 'Traditional Japanese massage therapy applying finger pressure on specific points. Helps relieve stress, tension, and promotes natural healing. 1-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(3, 'Thai Massage', 1099.00, 'Ancient healing system combining acupressure, Indian Ayurvedic principles, and assisted yoga postures. Helps improve flexibility and energy flow. 1.5-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(4, 'Thai Combination Massage', 1299.00, 'A unique blend of traditional Thai massage techniques with aromatherapy oils. Combines pressure point therapy with smooth, flowing strokes. 1.5-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(5, 'J4Win Signature Massage', 1499.00, 'Our premium signature service combining the best techniques from Swedish, Thai, and aromatherapy massage. Includes hot stone therapy and special focus areas. 2-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(6, 'Couple Massage', 1799.00, 'Share a relaxing massage experience with your partner in our specially designed couple\'s room. Includes aromatherapy and choice of Swedish or Thai techniques. 1-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(7, 'Pre-natal Massage', 999.00, 'Specially designed massage for expecting mothers (after first trimester). Helps relieve back pain, reduce swelling, and improve sleep. 1-hour gentle session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bBpW6JDWFCYr9nNsXFAsULplJhTPzSu3lpSLxDLr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRTRlTnFSRmdsd1NKeTBOcEdXcTUwZmZwaWQzdkdJTG5kSGJid0lNMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1756898685),
('Ryg8T5RGmGgjy0rXhiuVjG54rA2yDI1vD5jR8b6m', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYm1CWkNCazdtOE9oNHpvS1N6bzNsNEpVekxqWmxOWll6S2RGRmU2SyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC91c2VyLXByb2ZpbGUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo4O30=', 1756913994);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_type` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `gender`, `phone`, `image`, `user_type`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'User', 'male', '+1234567890', NULL, 'admin', 'admin@example.com', '2025-09-03 02:48:39', '$2y$12$MNYHBuUjehFirYFuQkcgEeCYr6Pe2z3wxZd/JkRGmLtYW.kzB.HZy', NULL, '2025-09-03 02:48:39', '2025-09-03 02:48:39'),
(2, 'Super', 'Admin', 'female', '+1234567891', NULL, 'admin', 'superadmin@example.com', '2025-09-03 02:48:39', '$2y$12$VFYdI0WI31tAn.EH4BIIHemjcySeMUzdne5EzgtcGga23jWatFaPi', NULL, '2025-09-03 02:48:39', '2025-09-03 02:48:39'),
(3, 'John', 'Doe', 'male', '+1234567892', NULL, 'customer', 'john.doe@example.com', '2025-09-03 02:48:39', '$2y$12$kGHO01mZCit0j/wtd6GZEetCjrMhdnSUUrx/R.tU.QpE9GQ3baW8W', NULL, '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(4, 'Jane', 'Smith', 'female', '+1234567893', NULL, 'customer', 'jane.smith@example.com', '2025-09-03 02:48:39', '$2y$12$kum/wM3/2y/UfobujuOGCuD2H1tys8R0q5gdIvJzfzKTRfmOPmiry', NULL, '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(5, 'Mike', 'Johnson', 'male', '+1234567894', NULL, 'customer', 'mike.johnson@example.com', '2025-09-03 02:48:40', '$2y$12$4AWc2KFwkpC6d42Tycp6OOGj3LQ7czD1l9RXdWw/yudRkqKq8sgqW', NULL, '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(6, 'Sarah', 'Wilson', 'female', '+1234567895', NULL, 'customer', 'sarah.wilson@example.com', '2025-09-03 02:48:40', '$2y$12$oA687TmOxgrB3Cfao7W3VOTldkyS4mizrwwIwjj9r13GFMBUqp4W2', NULL, '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(7, 'David', 'Brown', 'male', '+1234567896', NULL, 'customer', 'david.brown@example.com', '2025-09-03 02:48:40', '$2y$12$8hnTOWUwaHiRJIaPmZk/velIEW2BFyjGKL0zQrJ.QpemnL5KuFVri', NULL, '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(8, 'justin', 'boyson', NULL, NULL, 'images/profile/68b8412bd7494_1756905771.png', 'user', 'justinderi2@gmail.com', NULL, '$2y$12$X0kzFdMn07TpEZZTNI7Jk.dnTte30IdPzhDcqPioI2WKOKbRx5umi', NULL, '2025-09-03 05:18:58', '2025-09-03 05:22:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otp_codes_user_id_purpose_index` (`user_id`,`purpose`),
  ADD KEY `otp_codes_expires_at_index` (`expires_at`),
  ADD KEY `otp_codes_consumed_at_index` (`consumed_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD CONSTRAINT `otp_codes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
