-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 20, 2025 at 08:30 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jumbara_registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `team_id` bigint UNSIGNED NOT NULL,
  `type` enum('surat_tugas','kta_idcard','foto_peserta','data_anggota','bukti_pembayaran') COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `team_id`, `type`, `original_name`, `file_path`, `file_size`, `mime_type`, `created_at`, `updated_at`) VALUES
(1, 1, 'surat_tugas', 'ESSAI.pdf', 'documents/1755576597_surat_tugas_1.pdf', '66065', 'application/pdf', '2025-08-18 21:09:58', '2025-08-18 21:09:58'),
(2, 1, 'kta_idcard', 'Ilham.zip', 'documents/1755576598_kta_idcard_1.zip', '4071', 'application/zip', '2025-08-18 21:09:58', '2025-08-18 21:09:58'),
(3, 1, 'foto_peserta', 'Ilham.zip', 'documents/1755576598_foto_peserta_1.zip', '4071', 'application/zip', '2025-08-18 21:09:58', '2025-08-18 21:09:58'),
(4, 1, 'data_anggota', 'ESSAI.pdf', 'documents/1755576598_data_anggota_1.pdf', '66065', 'application/pdf', '2025-08-18 21:09:58', '2025-08-18 21:09:58'),
(5, 1, 'bukti_pembayaran', 'Logo.jpg', 'documents/1755576598_bukti_pembayaran_1.jpg', '1033867', 'image/jpeg', '2025-08-18 21:09:58', '2025-08-18 21:09:58'),
(6, 2, 'surat_tugas', 'Cuplikan layar 2025-08-19 130902.png', 'documents/1755585829_surat_tugas_2.png', '567959', 'image/png', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(7, 2, 'kta_idcard', 'Ilham.zip', 'documents/1755585829_kta_idcard_2.zip', '4071', 'application/zip', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(8, 2, 'foto_peserta', 'Ilham.zip', 'documents/1755585829_foto_peserta_2.zip', '4071', 'application/zip', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(9, 2, 'data_anggota', 'ESSAI.pdf', 'documents/1755585829_data_anggota_2.pdf', '66065', 'application/pdf', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(10, 2, 'bukti_pembayaran', 'kisspng-logo-information-technology-vector-graphics-royalt-5ccb565cc91a76.3238063115568297888237.jpg', 'documents/1755585829_bukti_pembayaran_2.jpg', '73885', 'image/jpeg', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(11, 3, 'surat_tugas', 'ESSAI.pdf', 'documents/1755659896_surat_tugas_3.pdf', '66065', 'application/pdf', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(12, 3, 'kta_idcard', 'Ilham.zip', 'documents/1755659896_kta_idcard_3.zip', '4071', 'application/zip', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(13, 3, 'foto_peserta', 'Ilham.zip', 'documents/1755659896_foto_peserta_3.zip', '4071', 'application/zip', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(14, 3, 'data_anggota', 'ESSAI.pdf', 'documents/1755659896_data_anggota_3.pdf', '66065', 'application/pdf', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(15, 3, 'bukti_pembayaran', 'Logo.jpg', 'documents/1755659896_bukti_pembayaran_3.jpg', '1033867', 'image/jpeg', '2025-08-19 20:18:16', '2025-08-19 20:18:16');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_18_084320_create_teams_table', 2),
(6, '2025_08_18_084339_create_team_members_table', 2),
(7, '2025_08_18_084345_create_documents_table', 2),
(8, '2025_08_18_084352_add_role_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mentor_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mentor_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('PMR Mula','PMR Madya','PMR Wira','KSR') COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_count` int NOT NULL DEFAULT '10',
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `qr_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attendance` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `user_id`, `school_name`, `email`, `mentor_name`, `mentor_phone`, `level`, `member_count`, `status`, `rejection_reason`, `qr_code`, `attendance`, `created_at`, `updated_at`) VALUES
(1, 4, 'wecd', 'cd@gmail.com', 'd', '12', 'PMR Wira', 10, 'rejected', 'Kurang Teliti', NULL, 0, '2025-08-18 21:09:56', '2025-08-18 23:38:30'),
(2, 5, 'SD JOMOKKERTO', 'ah@gmail.com', 'HADILD', '349298324', 'PMR Wira', 10, 'approved', NULL, NULL, 0, '2025-08-18 23:43:49', '2025-08-18 23:44:40'),
(3, 6, 'BABE', 'CjbB@s.com', 'jhads', '982', 'PMR Wira', 10, 'rejected', 'wwqeirdhiasufuasi', NULL, 0, '2025-08-19 20:18:16', '2025-08-19 20:18:59');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint UNSIGNED NOT NULL,
  `team_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `student_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `team_id`, `name`, `position`, `student_id`, `birth_date`, `gender`, `created_at`, `updated_at`) VALUES
(1, 1, 'Danny', 'Ketua', '6236236', '1990-03-17', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(2, 1, 'Sumber', 'Wakil Ketua', '9348923489', '2002-12-19', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(3, 1, 'ESA', 'Sekretaris', '87327832', '2001-07-07', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(4, 1, 'Hasan', 'Bendahara', '9139318', '1990-08-08', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(5, 1, 'Didik', 'Anggota', '13313131', '2000-12-12', 'P', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(6, 1, 'rusdi', 'Anggota', '69', '2000-09-19', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(7, 1, 'fuad', 'Anggota', '96', '2000-08-15', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(8, 1, 'faiz', 'Anggota', '32', '2000-07-14', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(9, 1, 'ucok', 'Anggota', '12', '2000-06-13', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(10, 1, 'dedi', 'Anggota', '11', '2000-05-12', 'L', '2025-08-18 21:09:57', '2025-08-18 21:09:57'),
(11, 2, 'SUGENG', 'Ketua', '123', '2002-12-12', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(12, 2, 'AGUNG SAYEKTI', 'Wakil Ketua', '322323', '2002-12-12', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(13, 2, 'EKA WIDI', 'Sekretaris', '122121212', '2001-08-08', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(14, 2, 'GUNAWAN', 'Bendahara', '2323', '2004-04-04', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(15, 2, 'R', 'Anggota', '3333', '2002-03-31', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(16, 2, 'W', 'Anggota', '1222', '2003-03-12', 'L', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(17, 2, 'T', 'Anggota', '1221', '2001-03-31', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(18, 2, 'MEKSI', 'Anggota', '82138', '2001-08-08', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(19, 2, 'RAW', 'Anggota', '21', '2002-02-08', 'P', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(20, 2, 'GYUSU', 'Anggota', '73128213', '2001-09-09', 'L', '2025-08-18 23:43:49', '2025-08-18 23:43:49'),
(21, 3, 'ds', 'Wakil Ketua', '19', '2000-12-12', 'L', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(22, 3, 'AJNJJ', 'Wakil Ketua', '324234', '2000-03-12', 'L', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(23, 3, 'jjasdndsak', 'Ketua', '2932', '2000-12-21', 'P', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(24, 3, 'jads', 'Sekretaris', '2i3', '2005-12-12', 'L', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(25, 3, 'HUAWUHUAW', 'Bendahara', '13131', '0020-12-12', 'P', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(26, 3, 'JASDASJIDDAS', 'Anggota', '13I31', '0020-12-12', 'P', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(27, 3, 'JADJSADJ', 'Anggota', '122112', '0023-12-12', 'P', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(28, 3, 'SAKSK', 'Anggota', '1212', '0023-10-10', 'P', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(29, 3, 'adjsdas', 'Anggota', 'DASKASDOK', '0023-12-12', 'L', '2025-08-19 20:18:16', '2025-08-19 20:18:16'),
(30, 3, 'KASSD', 'Anggota', '1292193', '0023-12-12', 'L', '2025-08-19 20:18:16', '2025-08-19 20:18:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','ketua') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ketua',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`) VALUES
(1, 'Admin PMI Semarang', 'admin@pmisemarang.com', '2025-08-18 01:48:00', '$2y$12$2irvVFbmA41wtTw3qkTIQOY2GruFHe1.3HBGmaoVRL7qRj0s5e1S2', NULL, '2025-08-18 01:48:00', '2025-08-18 01:48:00', 'admin', '081234567890'),
(2, 'ilham123', 'admin@gmail.com', NULL, '$2y$12$PFWHpbZ0iOkWH5YbIQBKs.9bWN2eTfbpXrurwbsmVdYQLF/RrXHgq', NULL, '2025-08-18 04:25:50', '2025-08-18 04:25:50', 'ketua', '923823491'),
(3, 'Danny Doisin', 'danny@gm.com', NULL, '$2y$12$i6HVB5A6EG3BmgZipbHsr.uTPKlKta.41oZPdv8tWJ59WbiURxOB6', NULL, '2025-08-18 04:30:59', '2025-08-18 04:30:59', 'ketua', '0932498324'),
(4, 'Danny Doisin', 'daus@gmai.com', NULL, '$2y$12$RNMWHh1II/3fI4taeienjeGVV3p5fP7hofJqCnwPcOdRsBxOpVOSG', NULL, '2025-08-18 18:21:54', '2025-08-18 18:21:54', 'ketua', '13821249147'),
(5, 'daon', 'm@gmai.com', NULL, '$2y$12$8yFOzLqxFYcL8EnwD.h.su0K2PfzYrSUIQFhESTFo.mmGn0Z9g0e6', NULL, '2025-08-18 23:39:32', '2025-08-18 23:39:32', 'ketua', '9234'),
(6, 'Kursi', 's@g.com', NULL, '$2y$12$OD0ZJ3Y5vF519Kv4V0PcDeMGdu3mj5CEOBuM0YOzQ93g2eu3TYTPG', NULL, '2025-08-19 19:57:19', '2025-08-19 19:57:19', 'ketua', '092826');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_team_id_foreign` (`team_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_user_id_foreign` (`user_id`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_members_team_id_foreign` (`team_id`);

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
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `team_members`
--
ALTER TABLE `team_members`
  ADD CONSTRAINT `team_members_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
