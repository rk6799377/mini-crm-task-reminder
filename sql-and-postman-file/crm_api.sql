-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 07:14 AM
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
-- Database: `crm_api`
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
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `status` enum('new','contacted','qualified','lost') NOT NULL DEFAULT 'new',
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `name`, `email`, `phone`, `status`, `assigned_to`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Velva Wolf', 'birdie08@example.net', '9874563211', 'qualified', 3, '2026-04-16 22:30:21', '2026-04-16 23:10:42'),
(2, 'Mikel Howell DDS', 'daren.kuphal@example.net', '662-930-9316', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(3, 'Shayne Lesch', 'tkeeling@example.com', '520-944-0682', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(4, 'Ross Zulauf I', 'ruby.nitzsche@example.com', '559-797-5641', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(5, 'Marcos Bauch', 'conroy.alysha@example.org', '301.912.3126', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(6, 'Delta Jaskolski', 'jrenner@example.org', '1-979-241-4304', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(7, 'Lexie Muller', 'thiel.norberto@example.com', '(585) 652-5935', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(8, 'Miss Bonita Zieme', 'erwin.kreiger@example.net', '269-484-5196', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(9, 'Alf VonRueden V', 'oren89@example.com', '(318) 975-8438', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(10, 'Nicole Friesen IV', 'kquitzon@example.com', '785-949-6869', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(11, 'Dr. Kip Cormier DVM', 'abahringer@example.com', '+18044511862', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(12, 'Lavern Koepp', 'cristina.kassulke@example.net', '430-699-3973', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(13, 'Dr. Freida Lakin PhD', 'brandon.becker@example.com', '(503) 883-5233', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(14, 'Prof. Kasandra O\'Hara', 'shea95@example.org', '540.747.9814', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(15, 'Yazmin Keebler', 'candida.jones@example.com', '458.586.1383', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(16, 'Maxine Kuvalis', 'qnader@example.com', '(804) 424-2574', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(17, 'Dr. Wilfrid Hammes', 'quinton72@example.org', '+1 (540) 773-2157', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(18, 'Garland Kemmer', 'nitzsche.meta@example.net', '708.346.0262', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(19, 'Sebastian Ward', 'thompson.dayton@example.org', '+1.334.820.3073', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(20, 'Brianne Williamson', 'zcassin@example.net', '1-773-324-9419', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(21, 'Prof. Eric Sipes', 'royce.blick@example.org', '469.822.5509', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(22, 'Queenie Daugherty', 'irosenbaum@example.net', '908.759.2264', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(23, 'Hope Wunsch', 'kevon59@example.net', '(458) 641-9849', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(24, 'Drake Ernser', 'connelly.kurt@example.org', '1-469-250-8640', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(25, 'Mitchel Grimes DDS', 'heloise.rohan@example.com', '(410) 461-5194', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(26, 'Oral Okuneva DDS', 'samantha05@example.net', '+1 (580) 692-1770', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(27, 'Dr. Alan Miller PhD', 'miller.patience@example.org', '+1.623.457.1328', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(28, 'Samantha Rath', 'smclaughlin@example.net', '+1.267.334.6543', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(29, 'Lane Stokes Jr.', 'wwilderman@example.com', '+15642280836', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(30, 'Tod Kuhic', 'zjakubowski@example.net', '1-727-571-1878', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(31, 'Elfrieda Ryan', 'dach.sharon@example.com', '+1 (934) 372-0979', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(32, 'Jimmy Pollich', 'koss.hester@example.org', '929.259.7213', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(33, 'Prof. Roderick Reilly III', 'tfunk@example.net', '+16059170952', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(34, 'Harmony Murazik', 'oconner.jeff@example.net', '972.273.1951', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(35, 'Cecile Bechtelar IV', 'eveline58@example.com', '614-365-2403', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(36, 'Laurianne Ledner III', 'rod.block@example.net', '+1-239-630-1368', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(37, 'Vladimir Sanford', 'vinnie.gutmann@example.org', '+14583590778', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(38, 'Jovani Von', 'eveline.koelpin@example.com', '(334) 289-6256', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(39, 'Chloe Weissnat', 'amelie.reynolds@example.com', '(743) 495-8931', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(40, 'Lorenzo Mertz', 'cameron.wunsch@example.org', '816-548-6208', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(41, 'Lizeth Bogisich', 'stewart.osinski@example.net', '(985) 388-6697', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(42, 'Jensen Schoen', 'enitzsche@example.org', '+1-248-660-1005', 'contacted', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(43, 'Jasen Bradtke', 'qmuller@example.org', '1-270-506-9494', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(44, 'Mrs. Zella Bartell DDS', 'hauck.else@example.net', '+1-850-776-8927', 'qualified', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(45, 'Trenton Reilly', 'lempi87@example.com', '+18487715462', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(46, 'Reinhold Walter', 'jswaniawski@example.net', '678.448.9010', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(47, 'Chet Pfannerstill', 'keven60@example.com', '1-239-657-1565', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(48, 'Dr. Marcelina Mayer', 'lebsack.gail@example.com', '(781) 559-8695', 'new', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(49, 'Miss Simone Nicolas', 'fiona69@example.net', '551-610-3911', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(50, 'Matilde Lynch', 'boyer.hershel@example.com', '1-959-306-4682', 'lost', 1, '2026-04-16 22:30:21', '2026-04-16 22:30:21'),
(51, 'Rahul', 'rahulcdi436@gmail.com', '9874563210', 'new', 2, '2026-04-16 22:34:46', '2026-04-16 22:49:28');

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
(4, '2026_04_16_112053_create_personal_access_tokens_table', 1),
(5, '2026_04_16_162752_create_leads_table', 1),
(6, '2026_04_16_163133_create_tasks_table', 1),
(7, '2026_04_16_175149_add_reminder_columns_to_tasks_table', 1);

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
('OVlPbqtiJrOkLJMKFgpbBXO4PbczROUpVy1kolhe', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM2s0Sk9HNVZucXVCZE9LUjRrV2lHMzJWZlEyb0lmbGxmYmdobE5qZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3QvdGFzay9jcm0tYXBpL3B1YmxpYy9hZG1pbi90YXNrcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4udGFza3MuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1776402586),
('PDhs2ODoE6v5h3jJ1hkAp55uP0qVsJGkXPCgCwM9', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRHhybjEyMFVSZ1RQRldaTDY0bHlsM1N4RGxPclZaT09wUmFEUDhCbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3QvdGFzay9jcm0tYXBpL3B1YmxpYy9hZG1pbi9sZWFkcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4ubGVhZHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1776402563);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lead_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date NOT NULL,
  `priority` enum('low','medium','high') NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reminded_at_48h` timestamp NULL DEFAULT NULL,
  `reminded_at_7d` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `lead_id`, `title`, `description`, `due_date`, `priority`, `is_completed`, `assigned_to`, `created_at`, `updated_at`, `reminded_at_48h`, `reminded_at_7d`) VALUES
(1, 51, 'dummy', 'follow up', '2026-04-17', 'medium', 0, 2, '2026-04-14 21:36:42', '2026-04-16 23:08:49', '2026-04-16 23:08:49', NULL),
(2, 1, 'demo', 'this is testing', '2026-04-17', 'medium', 0, 3, '2026-04-14 22:11:09', '2026-04-16 23:15:08', '2026-04-16 23:15:08', NULL),
(3, 1, 'Test', 'Testing', '2026-04-17', 'medium', 0, 3, '2026-04-14 22:39:45', '2026-04-16 23:42:12', '2026-04-16 23:42:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@admin.com', NULL, '$2y$12$WM4i3PrAkA6HFe3uh3OqOuWsTefhCZkyo7yMPPAtvf8fQd4mXjqwG', 'admin', NULL, '2026-04-16 22:29:25', '2026-04-16 22:29:25'),
(2, 'User', 'user@user.com', NULL, '$2y$12$2lNehTcjsZuKqPvzYFxduOYX8DAHjT1/dwiyMNNrGzGh/vYBdLatW', 'user', NULL, '2026-04-16 22:31:40', '2026-04-16 22:31:40'),
(3, 'Rahul', 'rk6799377@gmail.com', NULL, '$2y$12$l7kCfx/JqWwHMjwn.JTe5.skDYmn5T5UJmquzG7eVdrp4/dhmNgVu', 'user', NULL, '2026-04-16 23:10:05', '2026-04-16 23:10:05');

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
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leads_assigned_to_foreign` (`assigned_to`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_lead_id_foreign` (`lead_id`),
  ADD KEY `tasks_assigned_to_foreign` (`assigned_to`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tasks_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
