-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 04 Apr 2026 pada 19.54
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

CREATE DATABASE IF NOT EXISTS jumbara_registration;
USE jumbara_registration;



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
-- Struktur dari tabel `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint UNSIGNED NOT NULL,
  `team_member_id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('hadir','izin','tidak_hadir') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `check_in_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `attendances`
--

INSERT INTO `attendances` (`id`, `team_member_id`, `date`, `status`, `created_at`, `updated_at`, `check_in_time`) VALUES
(1, 11, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(2, 12, '2026-04-04', 'izin', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(3, 13, '2026-04-04', 'izin', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(4, 14, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(5, 15, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(6, 16, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(7, 17, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(8, 18, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(9, 19, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09'),
(10, 20, '2026-04-04', 'hadir', '2026-04-04 02:14:52', '2026-04-04 04:09:09', '11:09:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `team_id` bigint UNSIGNED NOT NULL,
  `type` enum('surat_tugas','kta_idcard','foto_peserta','data_anggota','bukti_pembayaran') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `documents`
--

INSERT INTO `documents` (`id`, `team_id`, `type`, `original_name`, `file_path`, `file_size`, `mime_type`, `created_at`, `updated_at`) VALUES
(1, 1, 'surat_tugas', 'logo_pmi.png', 'documents/1775287243_surat_tugas_1.png', '22802', 'image/png', '2026-04-04 00:20:43', '2026-04-04 00:20:43'),
(2, 1, 'kta_idcard', 'archive (1).zip', 'documents/1775287243_kta_idcard_1.zip', '798275', 'application/zip', '2026-04-04 00:20:43', '2026-04-04 00:20:43'),
(3, 1, 'foto_peserta', 'archive (1).zip', 'documents/1775287243_foto_peserta_1.zip', '798275', 'application/zip', '2026-04-04 00:20:43', '2026-04-04 00:20:43'),
(4, 1, 'data_anggota', 'Tugas_Data Acquisition & Data Understanding.pdf', 'documents/1775287243_data_anggota_1.pdf', '130951', 'application/pdf', '2026-04-04 00:20:43', '2026-04-04 00:20:43'),
(5, 1, 'bukti_pembayaran', 'Tugas_Data Acquisition & Data Understanding.pdf', 'documents/1775287243_bukti_pembayaran_1.pdf', '130951', 'application/pdf', '2026-04-04 00:20:43', '2026-04-04 00:20:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_08_18_084320_create_teams_table', 1),
(6, '2025_08_18_084339_create_team_members_table', 1),
(7, '2025_08_18_084345_create_documents_table', 1),
(8, '2025_08_18_084352_add_role_to_users_table', 1),
(9, '2026_04_03_153708_add_group_number_to_teams_table', 1),
(10, '2026_04_03_181932_add_attendance_to_team_members_table', 1),
(11, '2026_04_04_055603_create_attendances_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `teams`
--

CREATE TABLE `teams` (
  `id` bigint UNSIGNED NOT NULL,
  `group_number` int DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `school_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mentor_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mentor_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('PMR Mula','PMR Madya','PMR Wira','KSR') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_count` int NOT NULL DEFAULT '10',
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `teams`
--

INSERT INTO `teams` (`id`, `group_number`, `user_id`, `school_name`, `email`, `mentor_name`, `mentor_phone`, `level`, `member_count`, `status`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'smp1semarang', 'smp1semarang@email.com', 'budi', '08546698485', 'PMR Madya', 10, 'approved', NULL, '2026-04-04 00:20:43', '2026-04-04 02:01:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint UNSIGNED NOT NULL,
  `team_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `competition` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attendance` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `team_members`
--

INSERT INTO `team_members` (`id`, `team_id`, `name`, `student_id`, `birth_date`, `competition`, `gender`, `attendance`, `created_at`, `updated_at`) VALUES
(11, 1, 'aa', '1', NULL, 'Peer Leadership', 'L', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(12, 1, 'bb', '2', NULL, 'Perawatan Keluarga', 'L', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(13, 1, 'cc', '3', NULL, 'Pertolongan Pertama', 'P', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(14, 1, 'dd', '4', NULL, 'Pertolongan Pertama', 'P', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(15, 1, 'ee', '5', NULL, 'Perawatan Keluarga', 'L', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(16, 1, 'ff', '6', NULL, 'Story Telling', 'P', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(17, 1, 'gg', '7', NULL, 'Desain Komik', 'L', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(18, 1, 'hh', '8', NULL, 'Lomba Cerdas Cermat', 'L', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(19, 1, 'ii', '9', NULL, 'Lomba Cerdas Cermat', 'P', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02'),
(20, 1, 'jj', '10', NULL, 'Lomba Cerdas Cermat', 'P', 0, '2026-04-04 01:50:02', '2026-04-04 01:50:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','ketua') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ketua',
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`) VALUES
(1, 'Admin PMI Semarang', 'admin@pmisemarang.com', '2026-04-04 00:14:28', '$2y$12$0rWeBObApxXEOy6BxeDOoO5D.KfFea7wbkEtRY.m8UOI5ViaKUZsS', '6B2vDl1l3mLiUo6N2uyoogBMZfmaw20nOBbEPPKD80kLUmQCewi4NCbsOPc9', '2026-04-04 00:14:28', '2026-04-04 11:32:53', 'admin', '081234567890'),
(2, 'danny', 'danny@email.com', NULL, '$2y$12$QdLNO1.moEs40Fv5fz.xHOIYH3IjNbItSDqbQSxeCha0qs3IJl5hO', '1x2rismYoAyCZzX8Jf1ARjSWmK0IkxIZV2OcMzftA3zqrSOMzxvPtMCEtSqf', '2026-04-04 00:16:16', '2026-04-04 01:52:27', 'ketua', '08546569854'),
(3, 'Administrator', 'admin@jumbara.com', NULL, '$2y$12$5xN5m/eI4MSoNqhoJ3Xcg.ofbbdKsCmVqGymnTfLEZCQE57IgG152', NULL, '2026-04-04 11:15:25', '2026-04-04 11:15:25', 'admin', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_member_id` (`team_member_id`,`date`);

--
-- Indeks untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documents_team_id_foreign` (`team_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_members_team_id_foreign` (`team_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_team_member_id_foreign` FOREIGN KEY (`team_member_id`) REFERENCES `team_members` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `team_members`
--
ALTER TABLE `team_members`
  ADD CONSTRAINT `team_members_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
