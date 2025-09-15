-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 04:17 AM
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
(5, 'justin boyson', 8, '2025-09-18', '22:06:00', '09123456789', '123 Albay st.', 'home', NULL, 'Near jollibee', 1, 2, '2', 'Pampanga', 'Snow', 'confirmed', '2025-09-03 06:05:13', '2025-09-03 06:06:48'),
(6, 'justin boyson', 8, '2025-09-18', '11:45:00', '09112456781', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'J4Win Signature Massage', 'La Union', 'Hanna', 'confirmed', '2025-09-13 18:44:26', '2025-09-14 06:10:04'),
(7, 'justin boyson', 8, '2025-09-18', '14:14:00', '09112456781', NULL, 'hotel', 'Maganda Hotel Room 6', 'Near in Jollibee Town', 1, 2, 'J4Win Signature Massage', 'Baliuag', 'Hanna', 'pending', '2025-09-13 19:12:11', '2025-09-13 19:12:11'),
(8, 'justin boyson', 8, '2025-09-28', '12:15:00', '09064885267', NULL, 'hotel', 'Gogo Hotel, Room 1', 'Near in Jollibee Town', 1, 2, 'Combination Massage', 'Baliuag', 'Hanna', 'confirmed', '2025-09-13 19:15:44', '2025-09-13 19:36:23'),
(9, 'justin boyson', 8, '2025-09-23', '22:40:00', '09064885267', '123 A Santa Rosa St', 'home', NULL, 'Near in Jollibee Town', 1, 2, 'J4WIN Signature Massage', 'Tagaytay', 'Hanna', 'pending', '2025-09-14 05:38:16', '2025-09-14 05:38:16'),
(10, 'justin boyson', 8, '2025-09-25', '23:45:00', '09112456781', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'Shiatsu Massage', 'Tagaytay', 'Aya', 'pending', '2025-09-14 05:43:18', '2025-09-14 05:43:18'),
(11, 'justin boyson', 8, '2025-09-17', '23:05:00', '09215422141', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'J4Win Signature Massage', 'La Union', 'Hanna', 'pending', '2025-09-14 06:05:14', '2025-09-14 06:05:14'),
(12, 'justin boyson', 8, '2025-09-20', '23:10:00', '09112456781', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'Shiatsu Massage', 'Baguio City', 'Aya', 'pending', '2025-09-14 06:09:36', '2025-09-14 06:09:36'),
(13, 'justin boyson', 8, '2025-09-06', '23:20:00', '09112456781', NULL, 'hotel', 'Maganda Hotel Room 6', 'Near in Jollibee Town', 1, 2, 'Couple Massage', 'La Union', 'Hanna', 'pending', '2025-09-14 06:18:51', '2025-09-14 06:18:51'),
(14, 'justin boyson', 8, '2025-09-21', '23:20:00', '09112456781', '123 A Santa Rosa St', 'home', NULL, 'Near in Jollibee Town', 1, 2, 'Thai Massage', 'La Union', 'Hanna', 'pending', '2025-09-14 06:19:17', '2025-09-14 06:19:17'),
(15, 'justin boyson', 8, '2025-09-13', '23:20:00', '09112456781', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'Combination Massage', 'La Union', 'Snow', 'pending', '2025-09-14 06:20:02', '2025-09-14 06:20:02'),
(16, 'jeric carrascal', 9, '2025-09-20', '12:40:00', '09215422141', NULL, 'hotel', 'Gogo Hotel Room 5', 'Near in Jollibee Town', 1, 2, 'J4WIN Signature Massage', 'Baguio City', 'Sky', 'pending', '2025-09-15 07:36:51', '2025-09-15 07:36:51'),
(17, 'jeric carrascal', 9, '2025-09-18', '12:45:00', '09215422141', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'J4WIN Signature Massage', 'Tagaytay', 'Hanna', 'pending', '2025-09-15 07:41:20', '2025-09-15 07:41:20'),
(18, 'jeric carrascal', 9, '2025-09-25', '12:45:00', '09215422141', NULL, 'hotel', 'Gogo Hotel Room 5', 'Near in Jollibee Town', 1, 2, 'Combination Massage', 'Tarlac City', 'Snow', 'pending', '2025-09-15 07:44:13', '2025-09-15 07:44:13'),
(19, 'jeric carrascal', 9, '2025-09-16', '13:00:00', '09112456781', '123 A Santa Rosa St', 'home', NULL, 'jollibee', 1, 2, 'Shiatsu Massage', 'Tagaytay', 'Heart', 'pending', '2025-09-15 07:58:26', '2025-09-15 07:58:26'),
(20, 'jeric carrascal', 9, '2025-09-17', '14:10:00', '09064885267', '123 A Santa Rosa St', 'home', NULL, 'malapit lang dyan', 1, 2, 'Pre-Natal Massage', 'Baguio City', 'Sky', 'pending', '2025-09-15 08:07:16', '2025-09-15 08:07:16');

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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `created_at`, `updated_at`, `is_active`, `sort_order`) VALUES
(1, 'What types of massage services do you offer?', 'We offer Swedish Massage, Shiatsu Massage, Thai Massage, Thai Combination Massage, J4Win Signature Massage, Couple Massage, and Pre-natal Massage. Each service is designed to provide specific therapeutic benefits.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 1),
(2, 'How much do your massage services cost?', 'Our prices range from 899 for Swedish Massage to 1,799 for Couple Massage. J4Win Signature Massage is 1,499. All prices are for standard session durations as specified for each service.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 2),
(3, 'Do you provide home service massages?', 'Yes! We offer both home service and hotel service massages. You can choose your preferred location when booking an appointment through our website.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 3),
(4, 'What areas do you serve?', 'We have branches in Pampanga, Baguio, Batangas, and other locations. Our therapists can travel to your home or hotel within our service areas.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 4),
(5, 'How do I book an appointment?', 'You can book an appointment through our website by selecting your preferred service, date, time, and location. You will need to create an account and verify your email with an OTP code.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 5),
(6, 'Can I cancel or reschedule my appointment?', 'Yes, you can manage your appointments through your account. Please contact us as soon as possible if you need to make changes to your booking.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 6),
(7, 'What should I expect during my first massage session?', 'Our professional therapists will discuss your preferences and any health concerns before starting. We ensure a comfortable and relaxing environment for all our clients.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 7),
(8, 'Do you offer couple massage sessions?', 'Yes! Our Couple Massage service allows you and your partner to enjoy a relaxing massage experience together in our specially designed couples room for 1,799.', '2025-09-14 02:37:45', '2025-09-14 02:37:45', 1, 8),
(9, 'anong ulam mo?', 'opo', '2025-09-13 19:05:58', '2025-09-13 19:05:58', 1, 0);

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
(9, 1, '370646', 'login', '2025-09-14 02:45:44', '2025-09-13 18:45:44', 0, '2025-09-13 18:45:17', '2025-09-13 18:45:44'),
(11, 1, '528393', 'login', '2025-09-14 13:05:22', '2025-09-14 05:05:22', 0, '2025-09-14 05:05:04', '2025-09-14 05:05:22'),
(12, 8, '210148', 'login', '2025-09-14 13:06:19', '2025-09-14 05:06:19', 0, '2025-09-14 05:05:59', '2025-09-14 05:06:19'),
(13, 8, '521807', 'login', '2025-09-14 15:54:00', '2025-09-14 07:54:00', 0, '2025-09-14 07:53:34', '2025-09-14 07:54:00'),
(14, 8, '474068', 'login', '2025-09-14 16:01:23', '2025-09-14 08:01:23', 0, '2025-09-14 08:00:54', '2025-09-14 08:01:23'),
(15, 8, '172344', 'login', '2025-09-14 16:02:46', '2025-09-14 08:02:46', 0, '2025-09-14 08:01:56', '2025-09-14 08:02:46'),
(16, 8, '252887', 'login', '2025-09-14 16:11:21', '2025-09-14 08:11:21', 0, '2025-09-14 08:06:52', '2025-09-14 08:11:21'),
(17, 8, '109531', 'login', '2025-09-14 16:32:39', '2025-09-14 08:32:39', 0, '2025-09-14 08:32:21', '2025-09-14 08:32:39'),
(18, 8, '158353', 'login', '2025-09-14 17:38:01', '2025-09-14 09:38:01', 0, '2025-09-14 09:37:30', '2025-09-14 09:38:01'),
(19, 9, '180432', 'login', '2025-09-15 14:36:03', '2025-09-15 06:36:03', 0, '2025-09-15 06:34:08', '2025-09-15 06:36:03'),
(20, 9, '822770', 'login', '2025-09-15 15:16:55', '2025-09-15 07:16:55', 0, '2025-09-15 07:16:27', '2025-09-15 07:16:55'),
(21, 10, '347394', 'login', '2025-09-15 18:22:32', '2025-09-15 10:22:32', 0, '2025-09-15 10:22:13', '2025-09-15 10:22:32'),
(22, 12, '839400', 'login', '2025-09-15 18:34:49', '2025-09-15 10:34:49', 0, '2025-09-15 10:34:15', '2025-09-15 10:34:49'),
(23, 8, '354091', 'login', '2025-09-15 18:36:04', '2025-09-15 10:36:04', 0, '2025-09-15 10:35:37', '2025-09-15 10:36:04');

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
(1, 'Swedish Massage', 1000.00, 'A classic relaxing massage therapy using long strokes, kneading, and circular movements. Perfect for first-time clients and those seeking stress relief. 1-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(2, 'Shiatsu Massage', 1000.00, 'Traditional Japanese massage therapy applying finger pressure on specific points. Helps relieve stress, tension, and promotes natural healing. 1-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(3, 'Thai Massage', 1000.00, 'Ancient healing system combining acupressure, Indian Ayurvedic principles, and assisted yoga postures. Helps improve flexibility and energy flow. 1.5-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(4, 'Combination Massage', 1000.00, 'A unique blend of traditional Thai massage techniques with aromatherapy oils. Combines pressure point therapy with smooth, flowing strokes. 1.5-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(5, 'J4Win Signature Massage', 1000.00, 'Our premium signature service combining the best techniques from Swedish, Thai, and aromatherapy massage. Includes hot stone therapy and special focus areas. 2-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(6, 'Couple Massage', 1000.00, 'Share a relaxing massage experience with your partner in our specially designed couple\'s room. Includes aromatherapy and choice of Swedish or Thai techniques. 1-hour session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40'),
(7, 'Pre-natal Massage', 1000.00, 'Specially designed massage for expecting mothers (after first trimester). Helps relieve back pain, reduce swelling, and improve sleep. 1-hour gentle session.', '2025-09-03 02:48:40', '2025-09-03 02:48:40');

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
('4hA0p05xIEdlEV7NeTiV0BEPxDRhmNG0MbWlGjKi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjlSVmJBWnRxZzFNYzFvY3RUazFLbldLRXRXbVAwTlpKZXZMemhLMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvZmFxcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1757961187),
('4MaB9q4STNO1YlpCx4HbKnlAgRmNokDICHQtqLKy', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSzR2QU8xYzZJUEdWVHc1MTJSRHBaQVRJek14a21PZEU0aXhkODhtMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly9sb2NhbGhvc3QvbmV3X3Byb2plY3QvcHVibGljL3NlcnZpY2UiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1757873352),
('8Qq5u9T4PDLDdvpnWGShssknwf1TlP0VcWfsGhPu', 15, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZnRramsxeGFWT2tJRnljdHFIbk5MTTZqQmpIZ2Z1WUVDSDhoSTZ6OSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvZmFxcyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE1O30=', 1757962988),
('AL4ewRC5hzCAWU1iGlC8pV2nInuhzSP0LNmHEdQc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiajFKWmpaWHFDdGJvdHVhY2FtaUVUMUFDWGJOWElHcXJYM1V1N3hJdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvZmFxcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1757873744),
('bBpW6JDWFCYr9nNsXFAsULplJhTPzSu3lpSLxDLr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRTRlTnFSRmdsd1NKeTBOcEdXcTUwZmZwaWQzdkdJTG5kSGJid0lNMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1756898685),
('jUNUlaXCkg9XeSlXpW6gE7tdFjvEqpMGxde52Mng', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQklKN2dTVnJObVRNRXN2YUt1eUJZVDJZUFR2bnVNV09zQVhOamtYUyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi90aGVyYXBpc3QiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1757873611),
('Ryg8T5RGmGgjy0rXhiuVjG54rA2yDI1vD5jR8b6m', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYm1CWkNCazdtOE9oNHpvS1N6bzNsNEpVekxqWmxOWll6S2RGRmU2SyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC91c2VyLXByb2ZpbGUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo4O30=', 1756913994),
('yLyIwmRAu5ed0HiXLeaS8gllPUduweycF3y94M0Y', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMkhDRkJCblVZY0RFQ2w3ZVZHc04wd2ZtcXRwTUZKeUR1NlRETU1OZyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvZmFxcyI7fX0=', 1757989021),
('YTdrnjlK1vjbiVW2fR2NuXHjXpCHudnt5wq6zope', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZVdVaWIycWQzejhLMExUanpURURDUlRkQ1dzVm9Fc1ppbElSODYzUyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9hcHBvaW50bWVudCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1757820984);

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
(8, 'justin', 'boyson', NULL, NULL, 'images/profile/68b8412bd7494_1756905771.png', 'user', 'justinderi2@gmail.com', NULL, '$2y$12$X0kzFdMn07TpEZZTNI7Jk.dnTte30IdPzhDcqPioI2WKOKbRx5umi', NULL, '2025-09-03 05:18:58', '2025-09-03 05:22:51'),
(9, 'jeric', 'carrascal', NULL, NULL, NULL, 'user', 'pawlariouuus@gmail.com', NULL, '$2y$12$dfXuvlIbBGSF7DTDXmDPPOgXV9xXAW2GxNE1njDpYnw82QjqN50c2', NULL, '2025-09-15 06:32:55', '2025-09-15 06:32:55'),
(10, 'vaughn', 'kaldero', NULL, NULL, NULL, 'user', 'vaughnkaldero@gmail.com', NULL, '$2y$12$iT/VCNp7LdO3H9Mnxasyt.0enoNWZ64FFBBPi/B7bBesBBylem.G.', NULL, '2025-09-15 10:19:51', '2025-09-15 10:19:51'),
(11, 'jeric', 'anderson', NULL, NULL, NULL, 'user', 'andersonjeric16@gmail.com', NULL, '$2y$12$zkcsMA1dBVxB0YmLsOoUZOQjNs652fa5vsn5A2plyZG6D3NXShOoW', NULL, '2025-09-15 10:25:40', '2025-09-15 10:25:40'),
(12, 'martin', 'salonga', NULL, NULL, NULL, 'user', 'linespython@gmail.com', NULL, '$2y$12$mf3zxGdpj4WaO3ELLP5Hb.8UrqN6y.9t7l3YXlhI.t1GhzNIJPcaS', NULL, '2025-09-15 10:33:06', '2025-09-15 10:33:06'),
(13, 'Luigi Danille', 'Bulatao', NULL, NULL, NULL, 'user', 'jscript754@gmail.com', NULL, '$2y$12$XEJWpQ6jjlNAjUi7PhtMt.gegoKiw2apmFWgfOfrE8csB9zaA0bRa', NULL, '2025-09-15 10:40:31', '2025-09-15 10:40:31'),
(14, 'marlon', 'sakayan', NULL, NULL, NULL, 'user', 'marcubatumbakal@gmail.com', NULL, '$2y$12$pnNCQL82CJTlxXpFoDd8suopNpVENPAHdOasz5OUizVwb5xRRga6u', NULL, '2025-09-15 10:55:21', '2025-09-15 10:55:21'),
(15, 'justin', 'biber', NULL, NULL, NULL, 'user', 'lebron.j69150@gmail.com', NULL, '$2y$12$/vBYCc3bl/Xb1.rpKHMYDucb5Vq08ODTVcWLnHVw0WjBs8ExSiZeS', NULL, '2025-09-15 11:01:07', '2025-09-15 11:01:07');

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
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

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
