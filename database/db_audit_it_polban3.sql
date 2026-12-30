-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 29, 2026 at 08:04 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_audit_it_polban3`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL COMMENT 'ID user (NULL untuk sistem)',
  `username` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Username user',
  `role` enum('admin','auditor','auditee','pimpinan') COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Role user',
  `action` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'LOGIN, LOGOUT, CREATE, UPDATE, DELETE, EXPORT',
  `table_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Nama tabel yang diubah',
  `description` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Deskripsi detail aktivitas',
  `ip_address` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'IP Address user',
  `user_agent` text COLLATE utf8mb4_general_ci COMMENT 'Browser & OS user',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `table_name`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:55:49'),
(2, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:56:35'),
(3, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:56:40'),
(4, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:56:46'),
(5, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:56:51'),
(6, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:56:58'),
(7, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:57:24'),
(8, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:57:27'),
(9, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:57:32'),
(10, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 1\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:57:46'),
(11, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:57:58'),
(12, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:58:00'),
(13, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:58:08'),
(14, 10, 'upt_tik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban audit \"tes 1\" ke auditor (menunggu penilaian)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 13:59:35'),
(15, 10, 'upt_tik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban audit \"tes 2\" ke auditor (menunggu penilaian)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:00:28'),
(16, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:00:34'),
(17, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:00:40'),
(18, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:25:34'),
(19, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:25:43'),
(20, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:26:54'),
(21, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:27:00'),
(22, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 14:33:21'),
(23, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 15:08:36'),
(24, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 15:10:32'),
(25, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 15:28:32'),
(26, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 15:28:40'),
(27, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-11 15:31:55'),
(28, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:03:18'),
(29, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:54:01'),
(30, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:54:39'),
(31, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:54:45'),
(32, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:54:58'),
(33, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 13:55:00'),
(34, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:01:53'),
(35, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:37:11'),
(36, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:40:37'),
(37, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:41:02'),
(38, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:41:07'),
(39, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 3\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:41:21'),
(40, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:41:28'),
(41, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:43:23'),
(42, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:46:56'),
(43, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 14:49:24'),
(44, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 15:03:22'),
(45, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 2\'. Status: Selesai. Temuan dibuat: 1.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 15:04:17'),
(46, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 15:11:13'),
(47, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 15:50:31'),
(48, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 15:53:11'),
(49, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-12 15:53:17'),
(50, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:09:19'),
(51, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:11:14'),
(52, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:18:48'),
(53, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 14:39:43'),
(54, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 17:55:25'),
(55, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 17:55:36'),
(56, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-23 17:55:42'),
(57, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:38:45'),
(58, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:39:13'),
(59, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:39:18'),
(60, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:39:54'),
(61, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:40:20'),
(62, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:40:31'),
(63, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:40:37'),
(64, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 4\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:41:25'),
(65, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 5\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:41:36'),
(66, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:41:40'),
(67, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:41:45'),
(68, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:55:55'),
(69, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:56:00'),
(70, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 4\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 12:56:23'),
(71, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:30:44'),
(72, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:31:05'),
(73, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:31:43'),
(74, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:31:48'),
(75, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 4\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:31:57'),
(76, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 4\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:31:58'),
(77, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:32:03'),
(78, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:32:14'),
(79, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:32:47'),
(80, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:32:53'),
(81, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 4\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:33:11'),
(82, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 5\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 14:34:07'),
(83, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:07:30'),
(84, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:07:35'),
(85, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:09:50'),
(86, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:09:58'),
(87, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:11:41'),
(88, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:11:45'),
(89, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:13:17'),
(90, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:13:42'),
(91, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:14:35'),
(92, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:14:46'),
(93, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:27:00'),
(94, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:27:07'),
(95, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:27:28'),
(96, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:28:05'),
(97, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:28:17'),
(98, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:28:29'),
(99, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 6\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:29:22'),
(100, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 7\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:29:30'),
(101, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:29:32'),
(102, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:29:39'),
(103, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:31:12'),
(104, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:31:18'),
(105, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 6\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:56:15'),
(106, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 7\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:56:57'),
(107, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:57:57'),
(108, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-25 15:58:04'),
(109, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 11:01:18'),
(110, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:34:53'),
(111, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:34:58'),
(112, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:37:24'),
(113, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:37:31'),
(114, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:38:28'),
(115, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:38:35'),
(116, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:41:15'),
(117, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:41:24'),
(118, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:42:39'),
(119, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:42:44'),
(120, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:43:15'),
(121, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:43:20'),
(122, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:43:54'),
(123, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 15:43:59'),
(124, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 18:55:35'),
(125, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 18:55:59'),
(126, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 18:56:06'),
(127, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 19:42:35'),
(128, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 19:42:41'),
(129, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 19:44:27'),
(130, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 19:44:32'),
(131, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 5\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 20:26:38'),
(132, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 5\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 20:27:28'),
(133, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:12:22'),
(134, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:15:17'),
(135, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:15:24'),
(136, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:16:21'),
(137, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:16:41'),
(138, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:16:58'),
(139, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:17:02'),
(140, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 1\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:17:13'),
(141, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 3 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:17:23'),
(142, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:17:26'),
(143, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:17:31'),
(144, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:19:19'),
(145, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 11:19:26'),
(146, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:33:09'),
(147, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:37:00'),
(148, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:38:12'),
(149, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:40:46'),
(150, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:40:51'),
(151, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:41:46'),
(152, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:41:51'),
(153, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:43:10'),
(154, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:43:15'),
(155, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:43:49'),
(156, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:44:30'),
(157, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:45:42'),
(158, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 14:45:54'),
(159, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:02:15'),
(160, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:02:22'),
(161, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:02:57'),
(162, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:03:02'),
(163, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:03:37'),
(164, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:08:19'),
(165, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:09:24'),
(166, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:09:29'),
(167, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:09:47'),
(168, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:09:52'),
(169, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:09:59'),
(170, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:10:10'),
(171, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:10:15'),
(172, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:10:21'),
(173, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:12:02'),
(174, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:12:07'),
(175, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:13:28'),
(176, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:14:17'),
(177, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:14:28'),
(178, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:15:03'),
(179, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:15:09'),
(180, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:15:41'),
(181, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:18:54'),
(182, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:19:00'),
(183, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:19:24'),
(184, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:19:29'),
(185, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:19:43'),
(186, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:20:10'),
(187, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:32:22'),
(188, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:32:27'),
(189, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:20'),
(190, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:22'),
(191, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:27'),
(192, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 4 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:36'),
(193, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:40'),
(194, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:33:47'),
(195, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:37:54'),
(196, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:00'),
(197, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:55'),
(198, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:38:59'),
(199, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:39:09'),
(200, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:40:36'),
(201, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:40:44'),
(202, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:41:13'),
(203, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:41:18'),
(204, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:42:56'),
(205, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:43:14'),
(206, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:43:19'),
(207, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:43:40'),
(208, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:43:44'),
(209, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:43:53'),
(210, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:43:59'),
(211, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:44:07'),
(212, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:44:29'),
(213, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:44:33');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `table_name`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(214, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:44:46'),
(215, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:45:03'),
(216, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:45:09'),
(217, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:45:15'),
(218, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:45:20'),
(219, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:45:31'),
(220, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 15:47:01'),
(221, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:07'),
(222, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:12'),
(223, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:35'),
(224, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:38'),
(225, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:43'),
(226, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:54'),
(227, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:01:57'),
(228, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:02:06'),
(229, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:03:23'),
(230, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:03:28'),
(231, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:04:16'),
(232, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:05:05'),
(233, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:05:15'),
(234, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:05:45'),
(235, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:05:52'),
(236, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:06:09'),
(237, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:06:23'),
(238, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:06:32'),
(239, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:08:02'),
(240, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:08:18'),
(241, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:08:23'),
(242, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:10:02'),
(243, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:10:07'),
(244, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:12:10'),
(245, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:12:15'),
(246, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:20:39'),
(247, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:20:47'),
(248, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:24:16'),
(249, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:24:29'),
(250, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:25:44'),
(251, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:25:50'),
(252, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:28:07'),
(253, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:28:19'),
(254, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:28:24'),
(255, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:28:35'),
(256, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:28:43'),
(257, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:30:04'),
(258, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:30:36'),
(259, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:42:50'),
(260, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:42:56'),
(261, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:43:54'),
(262, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:44:00'),
(263, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:45:11'),
(264, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:45:30'),
(265, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:46:40'),
(266, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-27 16:46:46'),
(267, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:35:30'),
(268, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 2\'. Status: Selesai. Temuan dibuat: 3.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:54:04'),
(269, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:54:07'),
(270, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:54:15'),
(271, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:56:08'),
(272, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 12:56:14'),
(273, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:17:41'),
(274, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:17:46'),
(275, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:30:30'),
(276, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:30:35'),
(277, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:30:44'),
(278, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:30:46'),
(279, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:30:52'),
(280, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:49:45'),
(281, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:49:56'),
(282, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:50:07'),
(283, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:50:12'),
(284, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:51:39'),
(285, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:51:45'),
(286, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:53:15'),
(287, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:53:31'),
(288, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:53:50'),
(289, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 13:53:55'),
(290, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:00:53'),
(291, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:01:01'),
(292, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 1\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:04:09'),
(293, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:51:59'),
(294, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:52:12'),
(295, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:52:49'),
(296, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:52:52'),
(297, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:52:57'),
(298, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 4 pertanyaan untuk audit \"tes 3\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:08'),
(299, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:09'),
(300, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:15'),
(301, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:33'),
(302, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:43'),
(303, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:46'),
(304, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:53:50'),
(305, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:54:47'),
(306, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:57:01'),
(307, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:57:07'),
(308, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:58:00'),
(309, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 14:58:05'),
(310, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:00:40'),
(311, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:03:18'),
(312, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:03:25'),
(313, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:03:49'),
(314, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:03:53'),
(315, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:03:58'),
(316, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 3\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:04:08'),
(317, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:04:28'),
(318, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:04:33'),
(319, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:05:11'),
(320, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:05:16'),
(321, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:05:39'),
(322, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:06:56'),
(323, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:07:05'),
(324, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:07:11'),
(325, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:07:47'),
(326, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:07:53'),
(327, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:09:50'),
(328, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 3\'. Status: Selesai. Temuan dibuat: 4.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:10:47'),
(329, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:59:44'),
(330, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:59:48'),
(331, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 15:59:55'),
(332, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:00:09'),
(333, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:00:18'),
(334, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:01:01'),
(335, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:01:13'),
(336, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:01:22'),
(337, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:01:43'),
(338, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:02:29'),
(339, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:02:34'),
(340, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:02:41'),
(341, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:05:01'),
(342, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:05:08'),
(343, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:06:04'),
(344, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:06:10'),
(345, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:06:40'),
(346, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:06:42'),
(347, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:06:48'),
(348, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:07:00'),
(349, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 16:07:11'),
(350, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 13:00:47'),
(351, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 3\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 14:08:12'),
(352, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 3\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 14:08:54'),
(353, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 3\'. Status: Selesai. Temuan dibuat: 1.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 14:57:32'),
(354, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 3\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 15:15:21'),
(355, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 15:31:22'),
(356, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 3\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 15:53:04'),
(357, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 12:56:37'),
(358, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:00:38'),
(359, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:00:55'),
(360, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:01:12'),
(361, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:01:28'),
(362, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:01:33'),
(363, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:01:39'),
(364, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 1\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:01:50'),
(365, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:02:06'),
(366, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 3\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:02:19'),
(367, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 4\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:02:31'),
(368, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:02:36'),
(369, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:02:42'),
(370, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:04:37'),
(371, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:04:52'),
(372, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:05:27'),
(373, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:05:42'),
(374, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:05:52'),
(375, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:06:00'),
(376, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:12:46'),
(377, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:12:47'),
(378, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:24:50'),
(379, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:24:50'),
(380, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:24:52'),
(381, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:34:11'),
(382, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:34:17'),
(383, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:34:40'),
(384, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:35:05'),
(385, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:35:31'),
(386, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:35:54'),
(387, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:35:57'),
(388, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:36:02'),
(389, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 1\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:36:14'),
(390, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:36:29'),
(391, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:36:35'),
(392, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:36:48'),
(393, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:37:18'),
(394, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:37:24'),
(395, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:37:49'),
(396, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:38:57'),
(397, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:44:57'),
(398, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:45:03'),
(399, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:45:49'),
(400, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:45:55'),
(401, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:46:27'),
(402, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 13:46:55'),
(403, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 1\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:14:54'),
(404, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 2\'. Status: Selesai. Temuan dibuat: 1.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:15:06'),
(405, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:15:31'),
(406, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:15:37'),
(407, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:15:57'),
(408, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:16:04'),
(409, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 6 pertanyaan untuk audit \"tes 4\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:16:13'),
(410, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 6 pertanyaan untuk audit \"tes 3\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:16:24'),
(411, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:16:27'),
(412, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:16:31'),
(413, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:17:03'),
(414, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:17:10'),
(415, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:18:34'),
(416, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 4\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:18:52'),
(417, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:19:13'),
(418, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:19:25'),
(419, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:20:01'),
(420, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:20:05'),
(421, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:20:20'),
(422, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:22:43'),
(423, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:22:48');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `table_name`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(424, 7, 'admin', 'admin', 'UPDATE', 'periodes', 'Mengaktifkan periode: Semester Ganjil 2026/2027', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:22:54'),
(425, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:23:23'),
(426, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 14:23:27'),
(427, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 15:48:41'),
(428, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 15:48:49'),
(429, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Memfinalisasi audit \'tes 2\'. Status: Selesai. Temuan dibuat: 0.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 15:49:13'),
(430, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 15:49:33'),
(431, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-02 15:49:41'),
(432, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 10:31:41'),
(433, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:48:30'),
(434, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:50:26'),
(435, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:50:30'),
(436, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:50:47'),
(437, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:50:52'),
(438, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:54:04'),
(439, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 13:54:09'),
(440, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:20:49'),
(441, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:20:53'),
(442, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:36:56'),
(443, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:37:01'),
(444, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:37:46'),
(445, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:37:49'),
(446, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:37:53'),
(447, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:37:59'),
(448, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:38:05'),
(449, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:38:11'),
(450, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:47:01'),
(451, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:47:08'),
(452, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:52:57'),
(453, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 14:53:04'),
(454, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 08:43:20'),
(455, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 08:43:31'),
(456, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 08:43:39'),
(457, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 08:44:02'),
(458, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 09:39:19'),
(459, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 09:53:30'),
(460, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 09:54:53'),
(461, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 10:02:14'),
(462, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 10:02:45'),
(463, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 10:07:47'),
(464, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-07 10:25:32'),
(465, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 09:53:43'),
(466, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:12:53'),
(467, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:16:58'),
(468, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:17:11'),
(469, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-08 12:20:40'),
(470, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:41:43'),
(471, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:42:01'),
(472, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:42:06'),
(473, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: testing', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:42:42'),
(474, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:42:49'),
(475, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:42:55'),
(476, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:50:45'),
(477, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 12:50:59'),
(478, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 13:08:53'),
(479, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 13:09:17'),
(480, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 13:12:14'),
(481, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 14:34:02'),
(482, 7, 'admin', 'admin', 'CREATE', 'frameworks', 'Menambahkan framework: tes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 14:36:31'),
(483, 7, 'admin', 'admin', 'CREATE', 'audit_questions', 'Menambahkan pertanyaan: tes11111111111111111111...', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 14:36:54'),
(484, 7, 'admin', 'admin', 'CREATE', 'audit_questions', 'Menambahkan pertanyaan: tes222222222222222...', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 14:37:24'),
(485, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 08:18:55'),
(486, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 13:39:20'),
(487, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 13:39:21'),
(488, 7, 'admin', 'admin', 'UPDATE', 'audits', 'Memperpanjang deadline audit \'tes 1\' dari 2026-12-01 menjadi 2026-12-04 (+3 hari)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 13:41:47'),
(489, 8, 'pimpinan', 'pimpinan', 'LOGIN', 'system', 'User login: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:53:47'),
(490, 8, 'pimpinan', 'pimpinan', 'LOGOUT', 'system', 'User logout: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:53:58'),
(491, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:54:04'),
(492, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:54:14'),
(493, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:54:28'),
(494, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:54:28'),
(495, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 15:59:59'),
(496, 8, 'pimpinan', 'pimpinan', 'LOGIN', 'system', 'User login: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 16:00:03'),
(497, 8, 'pimpinan', 'pimpinan', 'LOGOUT', 'system', 'User logout: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 16:00:10'),
(498, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 16:00:16'),
(499, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 16:10:34'),
(500, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 16:10:42'),
(501, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 08:14:43'),
(502, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 13:25:59'),
(503, 7, 'admin', 'admin', 'UPDATE', 'periodes', 'Mengubah status periode \"Semester Ganjil 2026/2027\" menjadi Nonaktif (Closed)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:39:19'),
(504, 7, 'admin', 'admin', 'UPDATE', 'periodes', 'Mengubah status periode \"Semester Ganjil 2026/2027\" menjadi Aktif (Open)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:39:52'),
(505, 7, 'admin', 'admin', 'UPDATE', 'periodes', 'Mengubah status periode \"Semester Ganjil 2026/2027\" menjadi Nonaktif (Closed)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:39:54'),
(506, 7, 'admin', 'admin', 'UPDATE', 'periodes', 'Mengubah status periode \"Semester Ganjil 2026/2027\" menjadi Aktif (Open)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:39:55'),
(507, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:45:59'),
(508, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:46:22'),
(509, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:46:45'),
(510, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 4', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:47:16'),
(511, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 5', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:47:34'),
(512, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes 6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:48:01'),
(513, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:48:21'),
(514, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:48:29'),
(515, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 5\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:48:53'),
(516, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 4\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:49:17'),
(517, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 3\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:49:31'),
(518, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 2\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:49:41'),
(519, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan 5 pertanyaan untuk audit \"tes 1\" ke Auditee.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:49:52'),
(520, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:49:56'),
(521, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:50:10'),
(522, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:54:17'),
(523, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:54:25'),
(524, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 3\'. Status saat ini: menunggu_revisi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:55:15'),
(525, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 4\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:55:49'),
(526, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 2\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:58:39'),
(527, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menyimpan Penilaian Sementara untuk audit \'tes 1\'. Status saat ini: menunggu_finalisasi.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:59:08'),
(528, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:59:45'),
(529, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 14:59:53'),
(530, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:12:17'),
(531, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:12:24'),
(532, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:21:39'),
(533, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:21:44'),
(534, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:31:25'),
(535, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:31:43'),
(536, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:32:10'),
(537, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:32:16'),
(538, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:33:27'),
(539, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:33:35'),
(540, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:34:34'),
(541, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 15:34:40'),
(542, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 16:17:30'),
(543, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 16:17:39'),
(544, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:14:11'),
(545, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:51:45'),
(546, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:51:49'),
(547, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:51:58'),
(548, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:52:05'),
(549, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:52:08'),
(550, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-14 19:52:17'),
(551, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-15 10:10:48'),
(552, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-15 14:42:05'),
(553, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 13:34:41'),
(554, 7, 'admin', 'admin', 'UPDATE', 'periodes', 'Mengubah status periode \"Semester Ganjil 2026/2027\" menjadi Nonaktif (Closed)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:08:01'),
(555, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:25:20'),
(556, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:25:30'),
(557, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:32:38'),
(558, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:32:43'),
(559, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:42:16'),
(560, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:42:31'),
(561, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:47:42'),
(562, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:48:12'),
(563, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:49:57'),
(564, 8, 'pimpinan', 'pimpinan', 'LOGIN', 'system', 'User login: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:50:08'),
(565, 8, 'pimpinan', 'pimpinan', 'LOGOUT', 'system', 'User logout: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:57:58'),
(566, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-21 14:58:05'),
(567, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-22 16:46:18'),
(568, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: tes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-22 16:46:51'),
(569, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-22 16:46:59'),
(570, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-22 16:47:19'),
(571, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-22 16:49:38'),
(572, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 10:52:27'),
(573, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:03:47'),
(574, 7, 'admin', 'admin', 'DELETE', 'audits', 'Menghapus rencana audit: tes', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:11:20'),
(575, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:13:32'),
(576, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:13:41'),
(577, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:15:22'),
(578, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:15:26'),
(579, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:18:46'),
(580, 1, 'auditor', 'auditor', 'LOGIN', 'system', 'User login: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:18:51'),
(581, 1, 'auditor', 'auditor', 'LOGOUT', 'system', 'User logout: auditor', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:19:11'),
(582, 10, 'upt_tik', 'auditee', 'LOGIN', 'system', 'User login: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:19:18'),
(583, 10, 'upt_tik', 'auditee', 'LOGOUT', 'system', 'User logout: upt_tik', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:20:49'),
(584, 8, 'pimpinan', 'pimpinan', 'LOGIN', 'system', 'User login: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:20:54'),
(585, 8, 'pimpinan', 'pimpinan', 'LOGOUT', 'system', 'User logout: pimpinan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:29:32'),
(586, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:29:36'),
(587, 7, 'admin', 'admin', 'LOGOUT', 'system', 'User logout: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:47:11'),
(588, 7, 'admin', 'admin', 'LOGIN', 'system', 'User login: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-29 14:47:16');

-- --------------------------------------------------------

--
-- Table structure for table `audits`
--

CREATE TABLE `audits` (
  `id` int NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `auditee_id` int NOT NULL,
  `periode_id` int DEFAULT NULL,
  `created_by_auditor` int DEFAULT NULL,
  `framework` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('aktif','menunggu_jawaban','menunggu_penilaian','menunggu_revisi','menunggu_finalisasi','selesai') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'aktif',
  `final_score` decimal(5,2) DEFAULT NULL,
  `revision_note` text COLLATE utf8mb4_general_ci,
  `deadline` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  `admin_viewed_at` datetime DEFAULT NULL,
  `final_score_binary` decimal(5,2) DEFAULT NULL,
  `final_score_maturity` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audits`
--

INSERT INTO `audits` (`id`, `title`, `auditee_id`, `periode_id`, `created_by_auditor`, `framework`, `status`, `final_score`, `revision_note`, `deadline`, `created_at`, `updated_at`, `admin_viewed_at`, `final_score_binary`, `final_score_maturity`) VALUES
(6, 'tes 1', 10, 2, 1, 'COBIT 2019', 'selesai', 5.00, NULL, '2026-12-15', '2026-12-14 14:45:59', '2026-12-14 14:59:08', '2026-12-15 11:09:39', NULL, NULL),
(7, 'tes 2', 10, 2, 1, 'COBIT 2019', 'menunggu_finalisasi', 4.80, NULL, '2026-12-15', '2026-12-14 14:46:22', '2026-12-14 14:58:39', NULL, NULL, NULL),
(8, 'tes 3', 10, 2, 1, 'COBIT 2019', 'menunggu_revisi', 2.80, NULL, '2026-12-15', '2026-12-14 14:46:45', '2026-12-14 14:55:15', NULL, NULL, NULL),
(9, 'tes 4', 10, 2, 1, 'COBIT 2019', 'menunggu_penilaian', 4.80, NULL, '2026-12-30', '2026-12-14 14:47:16', '2026-12-14 14:55:49', NULL, NULL, NULL),
(10, 'tes 5', 10, 2, 1, 'COBIT 2019', 'menunggu_jawaban', NULL, NULL, '2026-12-15', '2026-12-14 14:47:34', '2026-12-14 15:34:30', NULL, NULL, NULL),
(11, 'tes 6', 10, 2, 1, 'COBIT 2019', 'aktif', NULL, NULL, '2026-12-15', '2026-12-14 14:48:00', NULL, NULL, NULL, NULL),
(12, 'Audit Sistem Informasi COBIT 2019 - Dummy', 10, 2, 1, 'COBIT 2019', 'selesai', 4.20, NULL, '2026-12-20', '2026-12-15 10:21:42', '2026-12-15 10:21:42', NULL, 4.20, 4.20);

-- --------------------------------------------------------

--
-- Table structure for table `audit_questions`
--

CREATE TABLE `audit_questions` (
  `id` int NOT NULL,
  `framework` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `scoring_type` enum('biner','skala') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `score_min` int DEFAULT NULL,
  `score_max` int DEFAULT NULL,
  `clause_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `question_text` text COLLATE utf8mb4_general_ci NOT NULL,
  `is_standard` tinyint(1) DEFAULT '1' COMMENT '1=Template, 0=Custom',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_questions`
--

INSERT INTO `audit_questions` (`id`, `framework`, `scoring_type`, `score_min`, `score_max`, `clause_code`, `question_text`, `is_standard`, `created_at`) VALUES
(1, 'ISO 27001', NULL, NULL, NULL, 'A.8.1.1', 'Apakah inventaris aset informasi telah didokumentasikan dan diperbarui secara berkala?', 1, '2026-07-27 11:24:10'),
(2, 'ISO 27001', NULL, NULL, NULL, 'A.8.1.2', 'Apakah setiap aset informasi memiliki pemilik yang bertanggung jawab?', 1, '2026-07-27 11:24:10'),
(3, 'ISO 27001', NULL, NULL, NULL, 'A.8.2.1', 'Apakah klasifikasi informasi (Rahasia/Terbatas/Umum) telah diterapkan pada dokumen?', 1, '2026-07-27 11:24:10'),
(4, 'ISO 27001', NULL, NULL, NULL, 'A.8.3.1', 'Apakah media penyimpanan dapat dipindahkan (USB/Harddisk) dikelola sesuai prosedur?', 1, '2026-07-27 11:24:10'),
(5, 'ISO 27001', NULL, NULL, NULL, 'A.8.9.1', 'Apakah konfigurasi keamanan perangkat keras dan lunak telah distandarisasi?', 1, '2026-07-27 11:24:10'),
(6, 'COBIT 2019', NULL, NULL, NULL, 'EDM01.01', 'Apakah kerangka kerja tata kelola TI selaras dengan strategi organisasi?', 1, '2026-07-27 04:30:50'),
(7, 'COBIT 2019', NULL, NULL, NULL, 'EDM01.02', 'Apakah risiko TI telah diidentifikasi dan dikelola dalam konteks pencapaian tujuan bisnis?', 1, '2026-07-27 04:30:50'),
(8, 'COBIT 2019', NULL, NULL, NULL, 'APO01.01', 'Apakah kerangka kerja manajemen TI telah ditetapkan dan dipelihara?', 1, '2026-07-27 04:30:50'),
(9, 'COBIT 2019', NULL, NULL, NULL, 'APO02.01', 'Apakah strategi TI telah didefinisikan berdasarkan kebutuhan bisnis masa depan?', 1, '2026-07-27 04:30:50'),
(10, 'COBIT 2019', NULL, NULL, NULL, 'APO03.01', 'Apakah arsitektur enterprise TI telah didokumentasikan dan dikelola?', 1, '2026-07-27 04:30:50'),
(11, 'COBIT 2019', NULL, NULL, NULL, 'APO05.01', 'Apakah portofolio investasi TI dikelola untuk memaksimalkan nilai bisnis?', 1, '2026-07-27 04:30:50'),
(12, 'COBIT 2019', NULL, NULL, NULL, 'BAI01.01', 'Apakah program-program TI dikelola sepanjang siklus hidupnya?', 1, '2026-07-27 04:30:50'),
(13, 'COBIT 2019', NULL, NULL, NULL, 'BAI03.01', 'Apakah solusi TI diuji secara memadai sebelum dirilis ke produksi?', 1, '2026-07-27 04:30:50'),
(14, 'COBIT 2019', NULL, NULL, NULL, 'BAI06.01', 'Apakah perubahan TI dikelola melalui proses change management yang terstruktur?', 1, '2026-07-27 04:30:50'),
(15, 'COBIT 2019', NULL, NULL, NULL, 'DSS01.01', 'Apakah operasi TI didukung oleh prosedur operasional yang terdokumentasi?', 1, '2026-07-27 04:30:50'),
(16, 'COBIT 2019', NULL, NULL, NULL, 'DSS02.01', 'Apakah permintaan layanan (service requests) dikelola sesuai SLA yang disepakati?', 1, '2026-07-27 04:30:50'),
(17, 'COBIT 2019', NULL, NULL, NULL, 'DSS05.01', 'Apakah kontrol keamanan diterapkan pada layanan dan infrastruktur TI?', 1, '2026-07-27 04:30:50'),
(19, 'COBIT 2019', NULL, NULL, NULL, 'MEA02.01', 'Apakah sistem pengendalian internal TI dievaluasi efektivitasnya secara berkala?', 1, '2026-07-27 04:30:50'),
(20, 'ISO 27001', NULL, NULL, NULL, '5.1', 'Apakah kebijakan keamanan informasi telah ditetapkan, didokumentasikan, dan dikomunikasikan kepada seluruh personel?', 1, '2026-07-31 14:38:35'),
(21, 'ISO 27001', NULL, NULL, NULL, '5.2', 'Apakah peran dan tanggung jawab keamanan informasi telah didefinisikan dengan jelas?', 1, '2026-07-31 14:38:35'),
(22, 'ISO 27001', NULL, NULL, NULL, '5.3', 'Apakah terdapat pemisahan tugas (segregation of duties) yang jelas untuk mencegah konflik kepentingan?', 1, '2026-07-31 14:38:35'),
(23, 'ISO 27001', NULL, NULL, NULL, '5.7', 'Apakah terdapat mekanisme untuk memperoleh dan menganalisis intelijen ancaman keamanan siber?', 1, '2026-07-31 14:38:35'),
(24, 'ISO 27001', NULL, NULL, NULL, '5.9', 'Apakah inventaris aset informasi (hardware, software, data) telah didokumentasikan dan diperbarui secara berkala?', 1, '2026-07-31 14:38:35'),
(25, 'ISO 27001', NULL, NULL, NULL, '5.10', 'Apakah penggunaan aset informasi yang dapat dipindahkan diatur dalam kebijakan yang jelas?', 1, '2026-07-31 14:38:35'),
(26, 'ISO 27001', NULL, NULL, NULL, '5.12', 'Apakah klasifikasi informasi (Rahasia, Terbatas, Umum) telah diterapkan sesuai kebutuhan bisnis?', 1, '2026-07-31 14:38:35'),
(27, 'ISO 27001', NULL, NULL, NULL, '5.13', 'Apakah pelabelan informasi (labeling) diterapkan sesuai dengan tingkat klasifikasinya?', 1, '2026-07-31 14:38:35'),
(28, 'ISO 27001', NULL, NULL, NULL, '5.14', 'Apakah prosedur transfer informasi (email, file sharing, cloud) telah ditetapkan dan aman?', 1, '2026-07-31 14:38:35'),
(29, 'ISO 27001', NULL, NULL, NULL, '5.15', 'Apakah kontrol akses informasi diterapkan berdasarkan prinsip least privilege (kebutuhan minimum)?', 1, '2026-07-31 14:38:35'),
(30, 'ISO 27001', NULL, NULL, NULL, '5.16', 'Apakah manajemen identitas pengguna (user lifecycle) diterapkan dari onboard hingga offboard?', 1, '2026-07-31 14:38:35'),
(31, 'ISO 27001', NULL, NULL, NULL, '5.17', 'Apakah autentikasi pengguna (password policy/MFA) diterapkan pada seluruh sistem kritis?', 1, '2026-07-31 14:38:35'),
(32, 'ISO 27001', NULL, NULL, NULL, '5.23', 'Apakah keamanan informasi untuk layanan cloud (cloud services) diatur dan dimonitor?', 1, '2026-07-31 14:38:35'),
(33, 'ISO 27001', NULL, NULL, NULL, '5.24', 'Apakah terdapat rencana manajemen dan respons insiden keamanan informasi?', 1, '2026-07-31 14:38:35'),
(34, 'ISO 27001', NULL, NULL, NULL, '5.26', 'Apakah terdapat prosedur respons terhadap insiden keamanan siber yang teruji?', 1, '2026-07-31 14:38:35'),
(35, 'ISO 27001', NULL, NULL, NULL, '5.30', 'Apakah terdapat kesiapan ICT untuk business continuity (BCP) dan disaster recovery (DRP)?', 1, '2026-07-31 14:38:35'),
(36, 'ISO 27001', NULL, NULL, NULL, '5.34', 'Apakah privasi dan perlindungan data pribadi (PII/Data Mahasiswa) diterapkan sesuai regulasi?', 1, '2026-07-31 14:38:35'),
(37, 'ISO 27001', NULL, NULL, NULL, '5.36', 'Apakah kepatuhan (compliance) terhadap kebijakan keamanan dimonitor secara berkala?', 1, '2026-07-31 14:38:35'),
(38, 'ISO 27001', NULL, NULL, NULL, '6.1', 'Apakah dilakukan screening latar belakang (background check) sebelum merekrut karyawan/magang?', 1, '2026-07-31 14:38:35'),
(39, 'ISO 27001', NULL, NULL, NULL, '6.3', 'Apakah training awareness keamanan informasi diberikan kepada seluruh personel secara berkala?', 1, '2026-07-31 14:38:35'),
(40, 'ISO 27001', NULL, NULL, NULL, '6.6', 'Apakah karyawan dan pihak ketiga menandatangani perjanjian kerahasiaan (NDA)?', 1, '2026-07-31 14:38:35'),
(41, 'ISO 27001', NULL, NULL, NULL, '6.7', 'Apakah terdapat kebijakan kerja remote/WFH yang aman (secure remote working)?', 1, '2026-07-31 14:38:35'),
(42, 'ISO 27001', NULL, NULL, NULL, '6.8', 'Apakah terdapat mekanisme pelaporan kejadian keamanan informasi (whistleblowing/reporting)?', 1, '2026-07-31 14:38:35'),
(43, 'ISO 27001', NULL, NULL, NULL, '7.1', 'Apakah perimeter keamanan fisik (gedung, ruang server) diterapkan dan dijaga?', 1, '2026-07-31 14:38:35'),
(44, 'ISO 27001', NULL, NULL, NULL, '7.2', 'Apakah kontrol akses fisik (kartu akses, biometrik, buku tamu) ke fasilitas diterapkan?', 1, '2026-07-31 14:38:35'),
(45, 'ISO 27001', NULL, NULL, NULL, '7.5', 'Apakah perlindungan terhadap ancaman fisik dan lingkungan (API, APAR, UPS) tersedia?', 1, '2026-07-31 14:38:35'),
(46, 'ISO 27001', NULL, NULL, NULL, '7.7', 'Apakah kebijakan clear desk dan clear screen diterapkan pada area kerja?', 1, '2026-07-31 14:38:35'),
(47, 'ISO 27001', NULL, NULL, NULL, '7.10', 'Apakah media penyimpanan (USB, harddisk eksternal) diamankan dan dikontrol penggunaannya?', 1, '2026-07-31 14:38:35'),
(48, 'ISO 27001', NULL, NULL, NULL, '7.14', 'Apakah disposal atau reuse peralatan TI dilakukan dengan aman (data wiping)?', 1, '2026-07-31 14:38:35'),
(49, 'ISO 27001', NULL, NULL, NULL, '8.1', 'Apakah endpoint devices (laptop/PC) diamankan dengan standar konfigurasi yang sama?', 1, '2026-07-31 14:38:35'),
(50, 'ISO 27001', NULL, NULL, NULL, '8.2', 'Apakah hak akses istimewa (privileged access rights) dikelola dan dimonitor?', 1, '2026-07-31 14:38:35'),
(51, 'ISO 27001', NULL, NULL, NULL, '8.3', 'Apakah akses informasi dibatasi sesuai kebutuhan bisnis (need-to-know)?', 1, '2026-07-31 14:38:35'),
(52, 'ISO 27001', NULL, NULL, NULL, '8.5', 'Apakah secure authentication (MFA/2FA) diterapkan pada sistem kritis?', 1, '2026-07-31 14:38:35'),
(53, 'ISO 27001', NULL, NULL, NULL, '8.7', 'Apakah proteksi terhadap malware (antivirus/anti-ransomware) diterapkan dan diupdate?', 1, '2026-07-31 14:38:35'),
(54, 'ISO 27001', NULL, NULL, NULL, '8.8', 'Apakah vulnerability management (patch management) dilakukan secara berkala?', 1, '2026-07-31 14:38:35'),
(55, 'ISO 27001', NULL, NULL, NULL, '8.12', 'Apakah data leakage prevention (DLP) diterapkan untuk mencegah kebocoran data?', 1, '2026-07-31 14:38:35'),
(56, 'ISO 27001', NULL, NULL, NULL, '8.13', 'Apakah backup informasi dilakukan secara berkala dan diuji restore-nya?', 1, '2026-07-31 14:38:35'),
(57, 'ISO 27001', NULL, NULL, NULL, '8.15', 'Apakah logging aktivitas sistem (system logs) diterapkan dan disimpan dengan aman?', 1, '2026-07-31 14:38:35'),
(58, 'ISO 27001', NULL, NULL, NULL, '8.16', 'Apakah monitoring aktivitas jaringan dan sistem dilakukan secara real-time?', 1, '2026-07-31 14:38:35'),
(59, 'ISO 27001', NULL, NULL, NULL, '8.19', 'Apakah instalasi software pada perangkat kerja dikontrol (whitelisting)?', 1, '2026-07-31 14:38:35'),
(60, 'ISO 27001', NULL, NULL, NULL, '8.20', 'Apakah network security (firewall, IDS/IPS) diterapkan pada jaringan internal dan eksternal?', 1, '2026-07-31 14:38:35'),
(61, 'ISO 27001', NULL, NULL, NULL, '8.22', 'Apakah segregasi jaringan (VLAN, DMZ) diterapkan untuk memisahkan traffic kritis?', 1, '2026-07-31 14:38:35'),
(62, 'ISO 27001', NULL, NULL, NULL, '8.23', 'Apakah web filtering diterapkan untuk memblokir akses ke situs berbahaya?', 1, '2026-07-31 14:38:35'),
(63, 'ISO 27001', NULL, NULL, NULL, '8.24', 'Apakah kriptografi (enkripsi) digunakan untuk proteksi data sensitif saat transit dan rest?', 1, '2026-07-31 14:38:35'),
(64, 'ISO 27001', NULL, NULL, NULL, '8.32', 'Apakah change management diterapkan untuk setiap perubahan pada infrastruktur TI?', 1, '2026-07-31 14:38:35'),
(65, 'COBIT 2019', NULL, NULL, NULL, 'EDM01.01', 'Apakah kerangka kerja tata kelola TI selaras dengan strategi organisasi?', 1, '2026-07-31 14:38:35'),
(66, 'COBIT 2019', NULL, NULL, NULL, 'EDM01.02', 'Apakah risiko TI telah diidentifikasi dan dikelola dalam konteks pencapaian tujuan bisnis?', 1, '2026-07-31 14:38:35'),
(67, 'COBIT 2019', NULL, NULL, NULL, 'EDM02.01', 'Apakah manfaat dari investasi TI dioptimalkan dan terukur?', 1, '2026-07-31 14:38:35'),
(68, 'COBIT 2019', NULL, NULL, NULL, 'EDM03.01', 'Apakah risiko TI dikelola sesuai dengan risk appetite organisasi?', 1, '2026-07-31 14:38:35'),
(69, 'COBIT 2019', NULL, NULL, NULL, 'EDM04.01', 'Apakah penggunaan sumber daya TI dioptimalkan (biaya, infrastruktur)?', 1, '2026-07-31 14:38:35'),
(70, 'COBIT 2019', NULL, NULL, NULL, 'EDM05.01', 'Apakah stakeholder engagement dilakukan secara efektif untuk kebutuhan TI?', 1, '2026-07-31 14:38:35'),
(71, 'COBIT 2019', NULL, NULL, NULL, 'APO01.01', 'Apakah kerangka kerja manajemen TI telah ditetapkan dan dipelihara?', 1, '2026-07-31 14:38:35'),
(72, 'COBIT 2019', NULL, NULL, NULL, 'APO02.01', 'Apakah strategi TI telah didefinisikan berdasarkan kebutuhan bisnis masa depan?', 1, '2026-07-31 14:38:35'),
(73, 'COBIT 2019', NULL, NULL, NULL, 'APO03.01', 'Apakah arsitektur enterprise TI telah didokumentasikan dan dikelola?', 1, '2026-07-31 14:38:35'),
(74, 'COBIT 2019', NULL, NULL, NULL, 'APO05.01', 'Apakah portofolio investasi TI dikelola untuk memaksimalkan nilai bisnis?', 1, '2026-07-31 14:38:35'),
(75, 'COBIT 2019', NULL, NULL, NULL, 'APO06.01', 'Apakah anggaran dan biaya TI dikelola, dimonitor, dan dilaporkan?', 1, '2026-07-31 14:38:35'),
(76, 'COBIT 2019', NULL, NULL, NULL, 'APO07.01', 'Apakah SDM TI (kompetensi, kapasitas) dikelola dengan efektif?', 1, '2026-07-31 14:38:35'),
(77, 'COBIT 2019', NULL, NULL, NULL, 'APO08.01', 'Apakah hubungan dengan stakeholder (user, manajemen) dikelola dengan baik?', 1, '2026-07-31 14:38:35'),
(78, 'COBIT 2019', NULL, NULL, NULL, 'APO09.01', 'Apakah level layanan (SLA) disepakati, dimonitor, dan dilaporkan?', 1, '2026-07-31 14:38:35'),
(79, 'COBIT 2019', NULL, NULL, NULL, 'APO10.01', 'Apakah vendor dan supplier TI dikelola (kontrak, kinerja, risiko)?', 1, '2026-07-31 14:38:35'),
(80, 'COBIT 2019', NULL, NULL, NULL, 'APO11.01', 'Apakah manajemen kualitas TI diterapkan pada seluruh layanan?', 1, '2026-07-31 14:38:35'),
(81, 'COBIT 2019', NULL, NULL, NULL, 'APO12.01', 'Apakah risiko TI diidentifikasi, dinilai, dan dimitigasi secara berkala?', 1, '2026-07-31 14:38:35'),
(82, 'COBIT 2019', NULL, NULL, NULL, 'APO13.01', 'Apakah keamanan informasi dikelola sesuai standar internasional?', 1, '2026-07-31 14:38:35'),
(83, 'COBIT 2019', NULL, NULL, NULL, 'BAI01.01', 'Apakah program dan proyek TI dikelola sepanjang siklus hidupnya?', 1, '2026-07-31 14:38:35'),
(84, 'COBIT 2019', NULL, NULL, NULL, 'BAI03.01', 'Apakah solusi TI diuji secara memadai sebelum dirilis ke produksi?', 1, '2026-07-31 14:38:35'),
(85, 'COBIT 2019', NULL, NULL, NULL, 'BAI06.01', 'Apakah perubahan TI dikelola melalui proses change management yang terstruktur?', 1, '2026-07-31 14:38:35'),
(86, 'COBIT 2019', NULL, NULL, NULL, 'BAI07.01', 'Apakah perubahan TI diimplementasikan dan di-validasi dengan aman?', 1, '2026-07-31 14:38:35'),
(87, 'COBIT 2019', NULL, NULL, NULL, 'BAI10.01', 'Apakah konfigurasi aset TI (CMDB) dikelola dan diperbarui?', 1, '2026-07-31 14:38:35'),
(88, 'COBIT 2019', NULL, NULL, NULL, 'DSS01.01', 'Apakah operasi TI didukung oleh prosedur operasional (SOP) yang terdokumentasi?', 1, '2026-07-31 14:38:35'),
(89, 'COBIT 2019', NULL, NULL, NULL, 'DSS02.01', 'Apakah permintaan layanan (service requests) dikelola sesuai SLA?', 1, '2026-07-31 14:38:35'),
(90, 'COBIT 2019', NULL, NULL, NULL, 'DSS03.01', 'Apakah insiden TI dicatat, diklasifikasikan, dan diselesaikan tepat waktu?', 1, '2026-07-31 14:38:35'),
(91, 'COBIT 2019', NULL, NULL, NULL, 'DSS04.01', 'Apakah masalah TI (root cause analysis) dikelola untuk mencegah terulang?', 1, '2026-07-31 14:38:35'),
(92, 'COBIT 2019', NULL, NULL, NULL, 'DSS05.01', 'Apakah kontrol keamanan diterapkan pada layanan dan infrastruktur TI?', 1, '2026-07-31 14:38:35'),
(93, 'COBIT 2019', NULL, NULL, NULL, 'DSS06.01', 'Apakah proses bisnis TI dikontrol untuk memastikan integritas data?', 1, '2026-07-31 14:38:35'),
(94, 'COBIT 2019', NULL, NULL, NULL, 'DSS07.01', 'Apakah data backup dan restore dilakukan dan diuji secara berkala?', 1, '2026-07-31 14:38:35'),
(95, 'COBIT 2019', NULL, NULL, NULL, 'MEA01.01', 'Apakah kinerja TI dipantau dan dilaporkan kepada pemangku kepentingan?', 1, '2026-07-31 14:38:35'),
(96, 'COBIT 2019', NULL, NULL, NULL, 'MEA02.01', 'Apakah sistem pengendalian internal TI dievaluasi efektivitasnya secara berkala?', 1, '2026-07-31 14:38:35'),
(97, 'COBIT 2019', NULL, NULL, NULL, 'MEA03.01', 'Apakah kepatuhan terhadap regulasi eksternal (UU PDP, dll) dimonitor?', 1, '2026-07-31 14:38:35'),
(115, 'contoh biner', NULL, NULL, NULL, '1', 'apapapapapap', 1, '2026-08-21 03:37:27'),
(116, 'contoh skala', NULL, NULL, NULL, '1', 'apappapapaaa', 1, '2026-08-21 03:37:55'),
(117, 'contoh biner', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 03:40:09'),
(118, 'contoh skala', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 03:40:31'),
(119, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 03:50:16'),
(120, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 06:56:14'),
(121, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 08:27:52'),
(122, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'tes', 0, '2026-08-21 09:06:20'),
(123, 'contoh biner', NULL, NULL, NULL, 'CUST-1', 'tes', 0, '2026-08-24 08:14:07'),
(124, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'tes', 0, '2026-08-24 08:15:02'),
(125, 'contoh', NULL, NULL, NULL, 's', 'asasasasasasasa', 1, '2026-08-26 08:42:28'),
(126, 'contoh', NULL, NULL, NULL, 's', 'asasasasasasasa', 1, '2026-08-26 08:46:17'),
(127, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'tesss', 0, '2026-08-27 15:42:06'),
(128, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-28 14:04:30'),
(129, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'testi', 0, '2026-08-31 14:44:01'),
(130, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'testi', 0, '2026-08-31 14:46:57'),
(131, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'tes aja', 0, '2026-09-24 08:32:16'),
(132, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'cccc', 0, '2026-09-24 08:32:50'),
(133, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'pp', 0, '2026-12-09 12:42:42'),
(134, 'tes', 'biner', 0, 1, '', 'tes11111111111111111111', 1, '2026-12-09 14:36:54'),
(135, 'tes', 'skala', 1, 3, '', 'tes222222222222222', 1, '2026-12-09 14:37:24'),
(136, 'tes', 'biner', 0, 1, 'CUST-1', 'hvgjfyj', 0, '2026-12-22 16:46:51');

-- --------------------------------------------------------

--
-- Table structure for table `audit_question_assignments`
--

CREATE TABLE `audit_question_assignments` (
  `id` int NOT NULL,
  `audit_id` int NOT NULL,
  `question_id` int NOT NULL,
  `answer` text COLLATE utf8mb4_general_ci COMMENT 'Jawaban dari Auditee',
  `answered_at` datetime DEFAULT NULL,
  `evidence_file` longblob COMMENT 'File bukti dalam format binary',
  `evidence_filename` text COLLATE utf8mb4_general_ci,
  `evidence_uploaded_at` datetime DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL COMMENT 'Nilai dari Auditor',
  `needs_revision` tinyint(1) DEFAULT '0' COMMENT '1 = Auditor menandai perlu revisi, 0 = Tidak perlu revisi (bisa request improve)',
  `revisi_deskripsi` text COLLATE utf8mb4_general_ci,
  `revisi_rekomendasi` text COLLATE utf8mb4_general_ci,
  `auditee_revisi_sent_at` datetime DEFAULT NULL,
  `improve_request_sent_at` datetime DEFAULT NULL,
  `is_improve_request` tinyint(1) DEFAULT '0' COMMENT '1 = Auditee mengajukan request improve nilai, 0 = Normal',
  `note` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_question_assignments`
--

INSERT INTO `audit_question_assignments` (`id`, `audit_id`, `question_id`, `answer`, `answered_at`, `evidence_file`, `evidence_filename`, `evidence_uploaded_at`, `score`, `needs_revision`, `revisi_deskripsi`, `revisi_rekomendasi`, `auditee_revisi_sent_at`, `improve_request_sent_at`, `is_improve_request`, `note`, `created_at`, `updated_at`) VALUES
(24, 10, 8, NULL, NULL, NULL, '[\"1797237270_9005eb08ac6254d3719b.pdf\"]', '2026-12-14 15:34:30', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-12-14 14:48:53', NULL),
(25, 10, 71, NULL, NULL, NULL, '[\"1797237270_df6b8e568f05d854da10.pdf\"]', '2026-12-14 15:34:30', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-12-14 14:48:53', NULL),
(26, 10, 9, NULL, NULL, NULL, '[\"1797237270_8c80885c9dacd347407c.pdf\"]', '2026-12-14 15:34:30', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-12-14 14:48:53', NULL),
(27, 10, 72, NULL, NULL, NULL, '[\"1797237270_2ce3d1037563d88bff1d.pdf\"]', '2026-12-14 15:34:30', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-12-14 14:48:53', NULL),
(28, 10, 10, NULL, NULL, NULL, '[\"1797237270_a1877f4fdfd30835e08f.pdf\"]', '2026-12-14 15:34:30', NULL, 0, NULL, NULL, NULL, NULL, 0, NULL, '2026-12-14 14:48:53', NULL),
(29, 9, 8, 'tes', NULL, NULL, '[\"1797234678_6b1b7b65a9879e7809d0.pdf\"]', '2026-12-14 14:51:18', NULL, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:17', NULL),
(30, 9, 71, 'tes', NULL, NULL, '[\"1797234678_9707f80c9ab8408229fd.pdf\"]', '2026-12-14 14:51:18', NULL, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:17', NULL),
(31, 9, 9, 'tes', NULL, NULL, '[\"1797234678_79ccf728f7c2fe8207f7.pdf\"]', '2026-12-14 14:51:18', NULL, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:17', NULL),
(32, 9, 72, 'tes', NULL, NULL, '[\"1797234678_4a8b25a64bb68866ec6b.pdf\"]', '2026-12-14 14:51:18', NULL, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:17', NULL),
(33, 9, 10, 'tes', NULL, NULL, '[\"1797234678_c6ebc89362e66caa6ee5.pdf\"]', '2026-12-14 14:51:18', NULL, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:17', NULL),
(34, 8, 8, 'tes', NULL, NULL, '[\"1797234752_a11d55ec7b6575a7d9fb.pdf\"]', '2026-12-14 14:52:32', 0.00, 1, 'tes', 'tes', NULL, NULL, 0, '', '2026-12-14 14:49:31', NULL),
(35, 8, 71, 'tes', NULL, NULL, '[\"1797234752_6cc60bd27012fbc0ea23.pdf\"]', '2026-12-14 14:52:32', 4.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:31', NULL),
(36, 8, 9, 'tes', NULL, NULL, '[\"1797234752_6747aa985dfdb62e7523.pdf\"]', '2026-12-14 14:52:32', 1.00, 1, 'tes', 'tes', NULL, NULL, 0, '', '2026-12-14 14:49:31', NULL),
(37, 8, 72, 'tes', NULL, NULL, '[\"1797234752_73ee1e610d43018d5007.pdf\"]', '2026-12-14 14:52:32', 4.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:31', NULL),
(38, 8, 10, 'tes', NULL, NULL, '[\"1797234752_2dc632536fe77af2407f.pdf\"]', '2026-12-14 14:52:32', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:31', NULL),
(39, 7, 8, 'tes', NULL, NULL, '[\"1797234799_35f9f10e7315b4dde42c.pdf\"]', '2026-12-14 14:53:19', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:41', NULL),
(40, 7, 71, 'tes', NULL, NULL, '[\"1797234799_81fe2d44eabdd0fde632.pdf\"]', '2026-12-14 14:53:19', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:41', NULL),
(41, 7, 9, 'tes', NULL, NULL, '[\"1797234799_ac005f554840853cd2c3.pdf\"]', '2026-12-14 14:53:19', 4.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:41', NULL),
(42, 7, 72, 'tes', NULL, NULL, '[\"1797234799_fb01d5de18b36d3e3d1d.pdf\"]', '2026-12-14 14:53:19', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:41', NULL),
(43, 7, 10, 'tes', NULL, NULL, '[\"1797234799_ab3f7f8939b0ae25146a.pdf\"]', '2026-12-14 14:53:19', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:41', NULL),
(44, 6, 8, 'tes', NULL, NULL, '[\"1797234845_8c68de21ae6ac5a14526.pdf\"]', '2026-12-14 14:54:05', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:52', NULL),
(45, 6, 71, 'tes', NULL, NULL, '[\"1797234845_428f104dfae033fc0618.pdf\"]', '2026-12-14 14:54:05', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:52', NULL),
(46, 6, 9, 'tes', NULL, NULL, '[\"1797234845_7e78e9307c4694f02c20.pdf\"]', '2026-12-14 14:54:05', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:52', NULL),
(47, 6, 72, 'tes', NULL, NULL, '[\"1797234845_afb1c46f271611b00ccd.pdf\"]', '2026-12-14 14:54:05', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:52', NULL),
(48, 6, 10, 'tes', NULL, NULL, '[\"1797234845_14bf2f8ccecfe4f5189e.pdf\"]', '2026-12-14 14:54:05', 5.00, 0, NULL, NULL, NULL, NULL, 0, '', '2026-12-14 14:49:52', NULL),
(49, 12, 77, 'Organisasi telah melakukan koordinasi dengan stakeholder melalui rapat evaluasi secara berkala.', '2026-12-15 10:21:42', NULL, '[\"bukti_audit_dummy.pdf\"]', '2026-12-15 10:21:42', 4.00, 0, NULL, NULL, NULL, NULL, 0, 'Koordinasi sudah berjalan dengan baik.', '2026-12-15 10:21:42', '2026-12-15 10:21:42'),
(50, 12, 78, 'Organisasi telah memiliki prosedur layanan TI dan melakukan pemantauan terhadap pencapaian SLA.', '2026-12-15 10:21:42', NULL, NULL, NULL, 4.00, 0, NULL, NULL, NULL, NULL, 0, 'Prosedur layanan tersedia.', '2026-12-15 10:21:42', '2026-12-15 10:21:42'),
(51, 12, 79, 'Pengelolaan vendor dilakukan melalui evaluasi kontrak dan pemantauan kinerja penyedia layanan.', '2026-12-15 10:21:42', NULL, NULL, NULL, 5.00, 0, NULL, NULL, NULL, NULL, 0, 'Evaluasi vendor telah dilaksanakan.', '2026-12-15 10:21:42', '2026-12-15 10:21:42'),
(52, 12, 80, 'Pengendalian kualitas TI dilakukan melalui pengujian dan evaluasi secara berkala.', '2026-12-15 10:21:42', NULL, NULL, NULL, 4.00, 0, NULL, NULL, NULL, NULL, 0, 'Pengujian kualitas telah berjalan.', '2026-12-15 10:21:42', '2026-12-15 10:21:42'),
(53, 12, 81, 'Identifikasi risiko TI dilakukan dan didokumentasikan dalam laporan evaluasi risiko.', '2026-12-15 10:21:42', NULL, NULL, NULL, 4.00, 0, NULL, NULL, NULL, NULL, 0, 'Dokumentasi risiko tersedia.', '2026-12-15 10:21:42', '2026-12-15 10:21:42');

-- --------------------------------------------------------

--
-- Table structure for table `frameworks`
--

CREATE TABLE `frameworks` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `scoring_type` enum('binary','scale','gabungan') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `max_score` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `frameworks`
--

INSERT INTO `frameworks` (`id`, `nama`, `deskripsi`, `scoring_type`, `max_score`, `is_active`, `created_at`) VALUES
(1, 'ISO 27001', 'Standar internasional untuk manajemen keamanan informasi (ISMS). Penilaian bersifat biner (Sesuai/Tidak Sesuai).', 'binary', 1, 1, '2026-08-19 08:00:05'),
(2, 'COBIT 2019', 'Framework tata kelola dan manajemen TI perusahaan. Penilaian menggunakan skala tingkat kematangan 0-5.', 'scale', 5, 1, '2026-08-19 08:00:05'),
(4, 'contoh biner', 'penilaian dengan dua pilihan saja', 'binary', 1, 0, '2026-08-20 01:37:12'),
(5, 'contoh skala', 'penilaian berdasarkan skala ', 'scale', 3, 0, '2026-08-20 01:43:16'),
(7, 'contoh', 'contoh', 'binary', 1, 0, '2026-08-26 01:38:48'),
(8, 'tes', '', 'gabungan', NULL, 1, '2026-12-09 07:36:31');

-- --------------------------------------------------------

--
-- Table structure for table `framework_options`
--

CREATE TABLE `framework_options` (
  `id` int NOT NULL,
  `framework_id` int NOT NULL,
  `score_value` int NOT NULL,
  `label` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `sort_order` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `framework_options`
--

INSERT INTO `framework_options` (`id`, `framework_id`, `score_value`, `label`, `description`, `sort_order`) VALUES
(16, 1, 1, 'Sesuai', 'Kontrol atau persyaratan diterapkan dengan baik dan memenuhi kriteria audit', 1),
(17, 1, 0, 'Tidak Sesuai', 'Kontrol atau persyaratan tidak ada/tidak diterapkan atau tidak memenuhi kriteria audit', 0),
(18, 2, 0, 'Incomplete', 'Proses tidak ada atau tidak terimplementasi', 0),
(19, 2, 1, 'Performed', 'Proses dilakukan secara ad-hoc dan tidak terstandarisasi', 1),
(20, 2, 2, 'Managed', 'Proses terencana, dimonitor, dan disesuaikan dengan kebutuhan', 2),
(21, 2, 3, 'Established', 'Proses terstandarisasi dan terdokumentasi di seluruh organisasi', 3),
(22, 2, 4, 'Predictable', 'Proses diukur dan dikendalikan dengan metrik yang jelas', 4),
(23, 2, 5, 'Optimizing', 'Proses terus ditingkatkan secara berkelanjutan berdasarkan feedback', 5),
(24, 4, 0, 'tidak', 'tidak mengikuti standar', 0),
(25, 4, 1, 'ya', 'mengikuti standar', 1),
(26, 5, 1, 'buruk', 'keterangan dan bukti tidak sesuai', 1),
(27, 5, 2, 'sedikit baik', 'salah satu dari keterangan dan bukti sesuai', 2),
(28, 5, 3, 'baik', 'keterangan dan bukti sesuai', 3),
(34, 7, 0, 'tes', 'tes', 0),
(35, 7, 1, 'contoh', 'tes', 1);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-09-29-065523', 'App\\Database\\Migrations\\AddDraftStatusToPeriodes', 'default', 'App', 1790932160, 1),
(2, '2026-10-06-032651', 'App\\Database\\Migrations\\AddAdminViewedToAudits', 'default', 'App', 1791257235, 2),
(3, '2026-11-10-023613', 'App\\Database\\Migrations\\AddRevisionLogicToAudits', 'default', 'App', 1794278209, 3),
(4, '2026-11-11-063300', 'App\\Database\\Migrations\\AddImproveRequestToAssignments', 'default', 'App', 1794378797, 4),
(5, '2026-11-16-081906', 'App\\Database\\Migrations\\AddRevisiColumnsToAssignments', 'default', 'App', 1794817181, 5),
(6, '2026-11-20-032037', 'App\\Database\\Migrations\\AlterTemuansBuktiPerbaikanLongtext', 'default', 'App', 1795582414, 6),
(7, '2026-11-25-045259', 'App\\Database\\Migrations\\AddAuditeeRevisiSentAt', 'default', 'App', 1795582430, 7),
(8, '2026-11-26-035846', 'App\\Database\\Migrations\\AddImproveRequestSentAt', 'default', 'App', 1795665576, 8),
(9, '2026-11-26-122918', 'App\\Database\\Migrations\\AlterEvidenceFilenameToText', 'default', 'App', 1795696190, 9),
(10, '2026-12-04-065012', 'App\\Database\\Migrations\\AddComboScoringSupport', 'default', 'App', 1796801777, 10),
(11, '2026-12-04-073009', 'App\\Database\\Migrations\\FixFrameworkScoringTypeEnum', 'default', 'App', 1796801777, 10);

-- --------------------------------------------------------

--
-- Table structure for table `periodes`
--

CREATE TABLE `periodes` (
  `id` int NOT NULL,
  `nama_periode` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tahun` int NOT NULL,
  `status` enum('draft','open','closed') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'draft',
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `periodes`
--

INSERT INTO `periodes` (`id`, `nama_periode`, `tahun`, `status`, `tanggal_mulai`, `tanggal_selesai`, `created_at`) VALUES
(1, 'Semester Ganjil 2026/2027', 2026, 'closed', '2026-07-14', '2026-12-31', '2026-08-12 04:18:43'),
(2, 'Semester Genap 2026/2027', 2027, 'open', '2027-01-11', '2027-06-30', '2026-08-12 04:19:32'),
(4, 'Semester Ganjil', 2026, 'draft', '2027-07-28', '2027-12-28', '2026-09-29 08:54:51');

-- --------------------------------------------------------

--
-- Table structure for table `question_scoring_options`
--

CREATE TABLE `question_scoring_options` (
  `id` int UNSIGNED NOT NULL,
  `question_id` int NOT NULL,
  `score_value` int NOT NULL,
  `label` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question_scoring_options`
--

INSERT INTO `question_scoring_options` (`id`, `question_id`, `score_value`, `label`, `sort_order`) VALUES
(1, 134, 1, 'ya', 0),
(2, 134, 0, 'tidak', 1),
(3, 135, 1, 'Belum Ada', 0),
(4, 135, 2, 'Level 2', 1),
(5, 135, 3, 'Optimal', 2),
(6, 136, 1, 'Ya', 0),
(7, 136, 0, 'Tidak', 1);

-- --------------------------------------------------------

--
-- Table structure for table `temuans`
--

CREATE TABLE `temuans` (
  `id` int NOT NULL,
  `audit_id` int NOT NULL,
  `question_id` int NOT NULL,
  `tingkat_risiko` enum('Rendah','Sedang','Tinggi','Kritis') COLLATE utf8mb4_general_ci DEFAULT 'Sedang',
  `deskripsi_temuan` text COLLATE utf8mb4_general_ci NOT NULL,
  `rekomendasi` text COLLATE utf8mb4_general_ci,
  `rtl_description` text COLLATE utf8mb4_general_ci,
  `rtl_deadline` date DEFAULT NULL,
  `rtl_anggaran` decimal(15,2) DEFAULT NULL,
  `bukti_perbaikan` longtext COLLATE utf8mb4_general_ci,
  `auditor_note` text COLLATE utf8mb4_general_ci,
  `status` enum('Open','In_Progress','Closed') COLLATE utf8mb4_general_ci DEFAULT 'Open',
  `closed_at` datetime DEFAULT NULL,
  `revisi_sent_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temuans`
--

INSERT INTO `temuans` (`id`, `audit_id`, `question_id`, `tingkat_risiko`, `deskripsi_temuan`, `rekomendasi`, `rtl_description`, `rtl_deadline`, `rtl_anggaran`, `bukti_perbaikan`, `auditor_note`, `status`, `closed_at`, `revisi_sent_at`, `updated_at`, `created_at`) VALUES
(1, 5, 8, 'Sedang', 'tes', 'tes', NULL, NULL, NULL, NULL, NULL, 'Open', NULL, NULL, NULL, '2026-11-30 12:54:04'),
(2, 5, 71, 'Sedang', 'tes', 'tes', NULL, NULL, NULL, NULL, NULL, 'Open', NULL, NULL, NULL, '2026-11-30 12:54:04'),
(3, 5, 9, 'Sedang', 'tes', 'tes', NULL, NULL, NULL, NULL, NULL, 'Open', NULL, NULL, NULL, '2026-11-30 12:54:04'),
(8, 7, 9, 'Tinggi', 'tes tes', 'tes tes', NULL, NULL, NULL, NULL, NULL, 'Open', NULL, NULL, NULL, '2026-12-01 14:57:32'),
(9, 2, 9, 'Tinggi', 'tes', 'tes', NULL, NULL, NULL, NULL, NULL, 'Open', NULL, NULL, NULL, '2026-12-02 14:15:06'),
(10, 12, 77, 'Sedang', 'Dokumentasi koordinasi dengan stakeholder belum sepenuhnya tersusun secara sistematis.', 'Membuat dokumentasi rapat dan laporan koordinasi secara terstruktur.', 'Menyusun dokumentasi koordinasi stakeholder.', '2026-12-25', 500000.00, NULL, 'Perlu dilakukan perbaikan dokumentasi.', 'Open', NULL, NULL, '2026-12-15 10:21:42', '2026-12-15 10:21:42'),
(11, 12, 78, 'Tinggi', 'Pemantauan pencapaian SLA belum dilakukan secara konsisten.', 'Menerapkan monitoring SLA secara berkala dan membuat laporan evaluasi.', 'Melaksanakan monitoring SLA setiap bulan.', '2026-12-22', 1000000.00, '[\"rtl_monitoring_sla.pdf\"]', 'Sedang dalam proses tindak lanjut.', 'In_Progress', NULL, NULL, '2026-12-15 10:21:42', '2026-12-15 10:21:42'),
(12, 12, 79, 'Rendah', 'Dokumentasi evaluasi kinerja vendor sebelumnya belum tersimpan secara terpusat.', 'Menyimpan seluruh laporan evaluasi vendor dalam repositori terpusat.', 'Melakukan pengarsipan laporan evaluasi vendor.', '2026-12-10', 300000.00, '[\"rtl_arsip_vendor.pdf\",\"rtl_screenshot_repo.jpg\"]', 'Perbaikan telah diverifikasi dan dinyatakan selesai.', 'Closed', '2026-12-15 10:21:42', NULL, '2026-12-15 10:21:42', '2026-12-15 10:21:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `fullname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('admin','auditor','auditee','pimpinan') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'auditee',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `photo`, `role`, `created_at`, `updated_at`) VALUES
(1, 'auditor', '$2y$10$q7IuVJevSCnhvhg/HRcTROZy.4ugnXPrNn1Ii6dXyIkTqwCCWJy0S', 'Budi Santoso', NULL, 'auditor', '2026-07-27 09:37:03', '2026-10-22 08:26:21'),
(7, 'admin', '$2a$12$XUnLj46Zebu6A6Ebu3kDDuwVvGFw8MYqBGHvy2PoaqRttGpuVw86O', 'administrator', NULL, 'admin', '2026-07-30 20:24:29', '2026-08-04 00:33:27'),
(8, 'pimpinan', '$2y$10$alSt0kAXqU0xWKLkwEPVm..qsq1krY1cUfu9J1Ux.8NGzp4CVewk2', 'pimpinan upt-tik', NULL, 'pimpinan', '2026-07-31 06:44:05', '2026-08-31 12:08:37'),
(10, 'upt_tik', '$2y$10$xzjTrM2.3THMo6HaFaoSceMkJBwKuFYWyVslEbioQ39B4RucEw.xy', 'Unit Pelaksana Teknis Teknologi Informasi Komunikasi', NULL, 'auditee', '2026-08-11 07:17:33', '2026-08-13 00:41:52'),
(13, 'auditor2', '$2y$10$npQ2o.tGBGXCg6C1fSlzwOsk8ClHCmSNi6xpj5Xk3/Q8epP8hxOpa', 'andy', NULL, 'auditor', '2026-08-31 14:44:27', '2026-08-31 14:44:27'),
(14, 'perpus', '$2y$10$tbYLBYisJc3XlyObGl0o1ubNGv9t2DtCRYsudikn1PjyXB7tyLbfG', 'perpustakaan', NULL, 'auditee', '2026-08-31 14:46:16', '2026-08-31 14:46:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `audits`
--
ALTER TABLE `audits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auditee_id` (`auditee_id`),
  ADD KEY `periode_id` (`periode_id`);

--
-- Indexes for table `audit_questions`
--
ALTER TABLE `audit_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_question_assignments`
--
ALTER TABLE `audit_question_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_assignment` (`audit_id`,`question_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `frameworks`
--
ALTER TABLE `frameworks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `framework_options`
--
ALTER TABLE `framework_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_framework_score` (`framework_id`,`score_value`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `periodes`
--
ALTER TABLE `periodes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question_scoring_options`
--
ALTER TABLE `question_scoring_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `temuans`
--
ALTER TABLE `temuans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_id` (`audit_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=589;

--
-- AUTO_INCREMENT for table `audits`
--
ALTER TABLE `audits`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `audit_questions`
--
ALTER TABLE `audit_questions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `audit_question_assignments`
--
ALTER TABLE `audit_question_assignments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `frameworks`
--
ALTER TABLE `frameworks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `framework_options`
--
ALTER TABLE `framework_options`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `periodes`
--
ALTER TABLE `periodes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `question_scoring_options`
--
ALTER TABLE `question_scoring_options`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `temuans`
--
ALTER TABLE `temuans`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audits`
--
ALTER TABLE `audits`
  ADD CONSTRAINT `audits_ibfk_1` FOREIGN KEY (`auditee_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `audits_ibfk_2` FOREIGN KEY (`periode_id`) REFERENCES `periodes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_question_assignments`
--
ALTER TABLE `audit_question_assignments`
  ADD CONSTRAINT `audit_question_assignments_ibfk_1` FOREIGN KEY (`audit_id`) REFERENCES `audits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `audit_question_assignments_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `audit_questions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
