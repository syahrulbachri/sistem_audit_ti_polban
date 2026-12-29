-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 08:07 AM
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
-- Database: `db_audit_it_polban`
--
CREATE DATABASE IF NOT EXISTS `db_audit_it_polban` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_audit_it_polban`;
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL COMMENT 'ID user (NULL untuk sistem)',
  `username` varchar(50) DEFAULT NULL COMMENT 'Username user',
  `role` enum('admin','auditor','auditee','pimpinan') DEFAULT NULL COMMENT 'Role user',
  `action` varchar(20) NOT NULL COMMENT 'LOGIN, LOGOUT, CREATE, UPDATE, DELETE, EXPORT',
  `table_name` varchar(50) DEFAULT NULL COMMENT 'Nama tabel yang diubah',
  `description` text NOT NULL COMMENT 'Deskripsi detail aktivitas',
  `ip_address` varchar(50) DEFAULT NULL COMMENT 'IP Address user',
  `user_agent` text DEFAULT NULL COMMENT 'Browser & OS user',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `role`, `action`, `table_name`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-01 09:00:00'),
(2, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-01 09:00:00'),
(3, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-01 09:00:00'),
(4, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-01 09:00:00'),
(5, 10, 'upt_tik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-10 10:00:00'),
(6, 14, 'perpus', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-10 10:00:00'),
(7, 21, 'lab_komputer', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-10 10:00:00'),
(8, 22, 'akademik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-10 10:00:00'),
(9, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-20 14:00:00'),
(10, 13, 'auditor2', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-20 14:00:00'),
(11, 13, 'auditor2', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-20 14:00:00'),
(12, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Ganjil 2025/2026)', '127.0.0.1', 'Data contoh', '2025-09-20 14:00:00'),
(13, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Keamanan Informasi ISO 27001 - UPT TIK (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-01 09:00:00'),
(14, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-01 09:00:00'),
(15, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-01 09:00:00'),
(16, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-01 09:00:00'),
(17, 10, 'upt_tik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Keamanan Informasi ISO 27001 - UPT TIK (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-10 10:00:00'),
(18, 14, 'perpus', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-10 10:00:00'),
(19, 21, 'lab_komputer', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-10 10:00:00'),
(20, 22, 'akademik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-10 10:00:00'),
(21, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Keamanan Informasi ISO 27001 - UPT TIK (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-20 14:00:00'),
(22, 13, 'auditor2', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-20 14:00:00'),
(23, 13, 'auditor2', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-20 14:00:00'),
(24, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Genap 2025/2026)', '127.0.0.1', 'Data contoh', '2026-03-20 14:00:00'),
(25, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-01 09:00:00'),
(26, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-01 09:00:00'),
(27, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-01 09:00:00'),
(28, 7, 'admin', 'admin', 'CREATE', 'audits', 'Membuat rencana audit: Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-01 09:00:00'),
(29, 10, 'upt_tik', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-10 10:00:00'),
(30, 14, 'perpus', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-10 10:00:00'),
(31, 21, 'lab_komputer', 'auditee', 'UPDATE', 'audit_question_assignments', 'Mengirim jawaban: Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-10 10:00:00'),
(32, 1, 'auditor', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-20 14:00:00'),
(33, 13, 'auditor2', 'auditor', 'UPDATE', 'audits', 'Menilai audit: Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2026/2027)', '127.0.0.1', 'Data contoh', '2026-10-20 14:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `audits`
--

CREATE TABLE `audits` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `auditee_id` int(11) NOT NULL,
  `periode_id` int(11) DEFAULT NULL,
  `created_by_auditor` int(11) DEFAULT NULL,
  `framework` varchar(100) DEFAULT NULL,
  `status` enum('aktif','menunggu_jawaban','menunggu_penilaian','menunggu_revisi','menunggu_finalisasi','selesai') NOT NULL DEFAULT 'aktif',
  `final_score` decimal(5,2) DEFAULT NULL,
  `revision_note` text DEFAULT NULL,
  `deadline` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `admin_viewed_at` datetime DEFAULT NULL,
  `final_score_binary` decimal(5,2) DEFAULT NULL,
  `final_score_maturity` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audits`
--

INSERT INTO `audits` (`id`, `title`, `auditee_id`, `periode_id`, `created_by_auditor`, `framework`, `status`, `final_score`, `revision_note`, `deadline`, `created_at`, `updated_at`, `admin_viewed_at`, `final_score_binary`, `final_score_maturity`) VALUES
(101, 'Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2025/2026)', 10, 21, 1, 'ISO 27001', 'selesai', 60.0, NULL, '2025-12-05', '2025-09-01 09:00:00', '2025-09-20 14:00:00', NULL, NULL, NULL),
(102, 'Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2025/2026)', 14, 21, 13, 'COBIT 2019', 'selesai', 2.33, NULL, '2025-12-05', '2025-09-01 09:00:00', '2025-09-20 14:00:00', NULL, NULL, NULL),
(103, 'Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2025/2026)', 21, 21, 13, 'COBIT 2019', 'selesai', 3.11, NULL, '2025-12-05', '2025-09-01 09:00:00', '2025-09-20 14:00:00', NULL, NULL, NULL),
(104, 'Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Ganjil 2025/2026)', 22, 21, 1, 'ISO 27001', 'selesai', 40.0, NULL, '2025-12-05', '2025-09-01 09:00:00', '2025-09-20 14:00:00', NULL, NULL, NULL),
(111, 'Audit Keamanan Informasi ISO 27001 - UPT TIK (Genap 2025/2026)', 10, 22, 1, 'ISO 27001', 'selesai', 70.0, NULL, '2026-06-05', '2026-03-01 09:00:00', '2026-03-20 14:00:00', NULL, NULL, NULL),
(112, 'Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Genap 2025/2026)', 14, 22, 13, 'COBIT 2019', 'selesai', 3.11, NULL, '2026-06-05', '2026-03-01 09:00:00', '2026-03-20 14:00:00', NULL, NULL, NULL),
(113, 'Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Genap 2025/2026)', 21, 22, 13, 'COBIT 2019', 'selesai', 3.67, NULL, '2026-06-05', '2026-03-01 09:00:00', '2026-03-20 14:00:00', NULL, NULL, NULL),
(114, 'Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Genap 2025/2026)', 22, 22, 1, 'ISO 27001', 'selesai', 60.0, NULL, '2026-06-05', '2026-03-01 09:00:00', '2026-03-20 14:00:00', NULL, NULL, NULL),
(121, 'Audit Keamanan Informasi ISO 27001 - UPT TIK (Ganjil 2026/2027)', 10, 1, 1, 'ISO 27001', 'selesai', 80.0, NULL, '2026-12-31', '2026-10-01 09:00:00', '2026-10-20 14:00:00', NULL, NULL, NULL),
(122, 'Audit Tata Kelola TI COBIT 2019 - UPT Perpustakaan (Ganjil 2026/2027)', 14, 1, 13, 'COBIT 2019', 'menunggu_finalisasi', 3.56, NULL, '2026-12-31', '2026-10-01 09:00:00', '2026-10-20 14:00:00', NULL, NULL, NULL),
(123, 'Audit Tata Kelola TI COBIT 2019 - Laboratorium Komputer JTK (Ganjil 2026/2027)', 21, 1, 13, 'COBIT 2019', 'menunggu_penilaian', NULL, NULL, '2026-12-31', '2026-10-01 09:00:00', '2026-10-10 10:00:00', NULL, NULL, NULL),
(124, 'Audit Keamanan Informasi ISO 27001 - Bagian Akademik (Ganjil 2026/2027)', 22, 1, 1, 'ISO 27001', 'menunggu_jawaban', NULL, NULL, '2026-12-31', '2026-10-01 09:00:00', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_questions`
--

CREATE TABLE `audit_questions` (
  `id` int(11) NOT NULL,
  `framework` varchar(100) NOT NULL,
  `scoring_type` enum('biner','skala') DEFAULT NULL,
  `score_min` int(11) DEFAULT NULL,
  `score_max` int(11) DEFAULT NULL,
  `clause_code` varchar(20) DEFAULT NULL,
  `question_text` text NOT NULL,
  `is_standard` tinyint(1) DEFAULT 1 COMMENT '1=Template, 0=Custom',
  `created_at` datetime DEFAULT current_timestamp()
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
(119, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 03:50:16'),
(120, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 06:56:14'),
(121, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-21 08:27:52'),
(122, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'tes', 0, '2026-08-21 09:06:20'),
(124, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'tes', 0, '2026-08-24 08:15:02'),
(127, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'tesss', 0, '2026-08-27 15:42:06'),
(128, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'p', 0, '2026-08-28 14:04:30'),
(129, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'testi', 0, '2026-08-31 14:44:01'),
(130, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'testi', 0, '2026-08-31 14:46:57'),
(131, 'COBIT 2019', NULL, NULL, NULL, 'CUST-1', 'tes aja', 0, '2026-09-24 08:32:16'),
(132, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'cccc', 0, '2026-09-24 08:32:50'),
(133, 'ISO 27001', NULL, NULL, NULL, 'CUST-1', 'pp', 0, '2026-12-09 12:42:42'),
(139, 'COBIT 2019', 'skala', 0, 5, 'CUST-1', 'apakah nabimu nasihan?', 0, '2026-12-18 10:44:13');

-- --------------------------------------------------------

--
-- Table structure for table `audit_question_assignments`
--

CREATE TABLE `audit_question_assignments` (
  `id` int(11) NOT NULL,
  `audit_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer` text DEFAULT NULL COMMENT 'Jawaban dari Auditee',
  `answered_at` datetime DEFAULT NULL,
  `evidence_file` longblob DEFAULT NULL COMMENT 'File bukti dalam format binary',
  `evidence_filename` text DEFAULT NULL,
  `evidence_uploaded_at` datetime DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL COMMENT 'Nilai dari Auditor',
  `needs_revision` tinyint(1) DEFAULT 0 COMMENT '1 = Auditor menandai perlu revisi, 0 = Tidak perlu revisi (bisa request improve)',
  `revisi_deskripsi` text DEFAULT NULL,
  `revisi_rekomendasi` text DEFAULT NULL,
  `auditee_revisi_sent_at` datetime DEFAULT NULL,
  `improve_request_sent_at` datetime DEFAULT NULL,
  `is_improve_request` tinyint(1) DEFAULT 0 COMMENT '1 = Auditee mengajukan request improve nilai, 0 = Normal',
  `note` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_question_assignments`
--

INSERT INTO `audit_question_assignments` (`id`, `audit_id`, `question_id`, `answer`, `answered_at`, `evidence_filename`, `evidence_uploaded_at`, `score`, `needs_revision`, `created_at`, `updated_at`) VALUES
(1, 101, 20, 'Kebijakan keamanan informasi sudah ditetapkan melalui SK Direktur dan disosialisasikan kepada seluruh staf.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_001.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(2, 101, 21, 'Pembagian peran masih dilakukan secara lisan.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(3, 101, 22, 'Pengajuan, persetujuan, dan pelaksanaan akses dilakukan oleh petugas berbeda.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_003.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(4, 101, 24, 'Inventaris perangkat, aplikasi, dan data diperbarui setiap semester.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_004.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(5, 101, 25, 'Penggunaan media lepasan diatur dalam SOP dan wajib dipindai antivirus.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_005.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(6, 101, 26, 'Dokumen sudah diberi klasifikasi Rahasia, Terbatas, atau Umum.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_006.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(7, 101, 29, 'Masih terdapat akun bersama dan hak akses admin yang berlebih.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(8, 101, 33, 'Insiden ditangani langsung tanpa prosedur dan pencatatan.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(9, 101, 44, 'Ruang server memakai kartu akses dan buku tamu.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_009.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(10, 101, 56, 'Backup dilakukan, tetapi belum pernah diuji restore.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(11, 102, 65, 'Program TI belum dipetakan ke Renstra.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(12, 102, 66, 'Register risiko TI diperbarui dan dilaporkan kepada pimpinan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_012.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(13, 102, 67, 'Manfaat pengadaan belum diukur setelah implementasi.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(14, 102, 68, 'Belum ada batas toleransi risiko yang disepakati.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(15, 102, 69, 'Pemakaian server dan lisensi dipantau untuk efisiensi.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_015.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(16, 102, 70, 'Masukan pengguna dikumpulkan secara insidental.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(17, 102, 78, 'SLA layanan disepakati dan dilaporkan setiap bulan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_017.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(18, 102, 95, 'Laporan kinerja TI dibuat hanya bila diminta.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(19, 102, 96, 'Evaluasi pengendalian internal belum terjadwal.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(20, 103, 65, 'Rencana TI diturunkan dari Renstra Polban dan ditinjau tahunan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_020.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(21, 103, 66, 'Register risiko TI diperbarui dan dilaporkan kepada pimpinan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_021.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(22, 103, 67, 'Manfaat pengadaan belum diukur setelah implementasi.', '2025-09-10 10:00:00', NULL, NULL, 2, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(23, 103, 68, 'Batas toleransi risiko ditetapkan dan menjadi acuan mitigasi.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_023.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(24, 103, 69, 'Pemakaian server dan lisensi dipantau untuk efisiensi.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_024.pdf"]', '2025-09-10 10:00:00', 4, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(25, 103, 70, 'Kebutuhan pengguna dibahas dalam rapat koordinasi berkala.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_025.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(26, 103, 78, 'SLA layanan disepakati dan dilaporkan setiap bulan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_026.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(27, 103, 95, 'Indikator kinerja TI dilaporkan setiap triwulan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_027.pdf"]', '2025-09-10 10:00:00', 4, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(28, 103, 96, 'Evaluasi pengendalian internal TI dilakukan setiap tahun.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_028.pdf"]', '2025-09-10 10:00:00', 3, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(29, 104, 20, 'Kebijakan masih berupa draf dan belum disosialisasikan.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(30, 104, 21, 'Peran keamanan informasi tercantum dalam uraian tugas setiap petugas.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_030.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(31, 104, 22, 'Satu petugas masih mengajukan sekaligus menyetujui akses.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(32, 104, 24, 'Inventaris perangkat, aplikasi, dan data diperbarui setiap semester.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_032.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(33, 104, 25, 'Belum ada aturan tertulis mengenai penggunaan flashdisk.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(34, 104, 26, 'Dokumen belum diberi klasifikasi yang seragam.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(35, 104, 29, 'Masih terdapat akun bersama dan hak akses admin yang berlebih.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(36, 104, 33, 'Insiden ditangani langsung tanpa prosedur dan pencatatan.', '2025-09-10 10:00:00', NULL, NULL, 0, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(37, 104, 44, 'Ruang server memakai kartu akses dan buku tamu.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_037.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(38, 104, 56, 'Backup harian berjalan otomatis dan uji restore dilakukan tiap triwulan.', '2025-09-10 10:00:00', '["contoh_bukti_jawaban_038.pdf"]', '2025-09-10 10:00:00', 1, 0, '2025-09-01 09:00:00', '2025-09-20 14:00:00'),
(39, 111, 20, 'Kebijakan keamanan informasi sudah ditetapkan melalui SK Direktur dan disosialisasikan kepada seluruh staf.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_039.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(40, 111, 21, 'Peran keamanan informasi tercantum dalam uraian tugas setiap petugas.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_040.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(41, 111, 22, 'Pengajuan, persetujuan, dan pelaksanaan akses dilakukan oleh petugas berbeda.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_041.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(42, 111, 24, 'Inventaris perangkat, aplikasi, dan data diperbarui setiap semester.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_042.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(43, 111, 25, 'Penggunaan media lepasan diatur dalam SOP dan wajib dipindai antivirus.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_043.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(44, 111, 26, 'Dokumen belum diberi klasifikasi yang seragam.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(45, 111, 29, 'Hak akses diberikan sesuai peran dan ditinjau setiap semester.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_045.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(46, 111, 33, 'Tim dan SOP respons insiden tersedia serta pernah disimulasikan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_046.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(47, 111, 44, 'Ruang server hanya dikunci biasa tanpa pencatatan tamu.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(48, 111, 56, 'Backup dilakukan, tetapi belum pernah diuji restore.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(49, 112, 65, 'Rencana TI diturunkan dari Renstra Polban dan ditinjau tahunan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_049.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(50, 112, 66, 'Register risiko TI diperbarui dan dilaporkan kepada pimpinan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_050.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(51, 112, 67, 'Manfaat investasi TI diukur dengan indikator yang disepakati.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_051.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(52, 112, 68, 'Batas toleransi risiko ditetapkan dan menjadi acuan mitigasi.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_052.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(53, 112, 69, 'Pemakaian server dan lisensi dipantau untuk efisiensi.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_053.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(54, 112, 70, 'Kebutuhan pengguna dibahas dalam rapat koordinasi berkala.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_054.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(55, 112, 78, 'SLA layanan disepakati dan dilaporkan setiap bulan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_055.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(56, 112, 95, 'Indikator kinerja TI dilaporkan setiap triwulan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_056.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(57, 112, 96, 'Evaluasi pengendalian internal TI dilakukan setiap tahun.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_057.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(58, 113, 65, 'Rencana TI diturunkan dari Renstra Polban dan ditinjau tahunan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_058.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(59, 113, 66, 'Register risiko TI diperbarui dan dilaporkan kepada pimpinan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_059.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(60, 113, 67, 'Manfaat investasi TI diukur dengan indikator yang disepakati.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_060.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(61, 113, 68, 'Batas toleransi risiko ditetapkan dan menjadi acuan mitigasi.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_061.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(62, 113, 69, 'Pemakaian server dan lisensi dipantau untuk efisiensi.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_062.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(63, 113, 70, 'Kebutuhan pengguna dibahas dalam rapat koordinasi berkala.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_063.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(64, 113, 78, 'SLA layanan disepakati dan dilaporkan setiap bulan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_064.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(65, 113, 95, 'Indikator kinerja TI dilaporkan setiap triwulan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_065.pdf"]', '2026-03-10 10:00:00', 4, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(66, 113, 96, 'Evaluasi pengendalian internal TI dilakukan setiap tahun.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_066.pdf"]', '2026-03-10 10:00:00', 3, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(67, 114, 20, 'Kebijakan keamanan informasi sudah ditetapkan melalui SK Direktur dan disosialisasikan kepada seluruh staf.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_067.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(68, 114, 21, 'Peran keamanan informasi tercantum dalam uraian tugas setiap petugas.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_068.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(69, 114, 22, 'Satu petugas masih mengajukan sekaligus menyetujui akses.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(70, 114, 24, 'Inventaris perangkat, aplikasi, dan data diperbarui setiap semester.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_070.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(71, 114, 25, 'Belum ada aturan tertulis mengenai penggunaan flashdisk.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(72, 114, 26, 'Dokumen sudah diberi klasifikasi Rahasia, Terbatas, atau Umum.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_072.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(73, 114, 29, 'Masih terdapat akun bersama dan hak akses admin yang berlebih.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(74, 114, 33, 'Insiden ditangani langsung tanpa prosedur dan pencatatan.', '2026-03-10 10:00:00', NULL, NULL, 0, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(75, 114, 44, 'Ruang server memakai kartu akses dan buku tamu.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_075.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(76, 114, 56, 'Backup harian berjalan otomatis dan uji restore dilakukan tiap triwulan.', '2026-03-10 10:00:00', '["contoh_bukti_jawaban_076.pdf"]', '2026-03-10 10:00:00', 1, 0, '2026-03-01 09:00:00', '2026-03-20 14:00:00'),
(77, 121, 20, 'Kebijakan keamanan informasi sudah ditetapkan melalui SK Direktur dan disosialisasikan kepada seluruh staf.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_077.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(78, 121, 21, 'Peran keamanan informasi tercantum dalam uraian tugas setiap petugas.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_078.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(79, 121, 22, 'Pengajuan, persetujuan, dan pelaksanaan akses dilakukan oleh petugas berbeda.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_079.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(80, 121, 24, 'Inventaris perangkat, aplikasi, dan data diperbarui setiap semester.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_080.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(81, 121, 25, 'Penggunaan media lepasan diatur dalam SOP dan wajib dipindai antivirus.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_081.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(82, 121, 26, 'Dokumen sudah diberi klasifikasi Rahasia, Terbatas, atau Umum.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_082.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(83, 121, 29, 'Hak akses diberikan sesuai peran dan ditinjau setiap semester.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_083.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(84, 121, 33, 'Insiden ditangani langsung tanpa prosedur dan pencatatan.', '2026-10-10 10:00:00', NULL, NULL, 0, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(85, 121, 44, 'Ruang server memakai kartu akses dan buku tamu.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_085.pdf"]', '2026-10-10 10:00:00', 1, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(86, 121, 56, 'Backup dilakukan, tetapi belum pernah diuji restore.', '2026-10-10 10:00:00', NULL, NULL, 0, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(87, 122, 65, 'Rencana TI diturunkan dari Renstra Polban dan ditinjau tahunan.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_087.pdf"]', '2026-10-10 10:00:00', 4, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(88, 122, 66, 'Register risiko TI diperbarui dan dilaporkan kepada pimpinan.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_088.pdf"]', '2026-10-10 10:00:00', 3, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(89, 122, 67, 'Manfaat investasi TI diukur dengan indikator yang disepakati.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_089.pdf"]', '2026-10-10 10:00:00', 4, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(90, 122, 68, 'Batas toleransi risiko ditetapkan dan menjadi acuan mitigasi.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_090.pdf"]', '2026-10-10 10:00:00', 3, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(91, 122, 69, 'Pemakaian server dan lisensi dipantau untuk efisiensi.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_091.pdf"]', '2026-10-10 10:00:00', 4, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(92, 122, 70, 'Kebutuhan pengguna dibahas dalam rapat koordinasi berkala.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_092.pdf"]', '2026-10-10 10:00:00', 3, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(93, 122, 78, 'SLA layanan disepakati dan dilaporkan setiap bulan.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_093.pdf"]', '2026-10-10 10:00:00', 4, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(94, 122, 95, 'Indikator kinerja TI dilaporkan setiap triwulan.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_094.pdf"]', '2026-10-10 10:00:00', 3, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(95, 122, 96, 'Evaluasi pengendalian internal TI dilakukan setiap tahun.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_095.pdf"]', '2026-10-10 10:00:00', 4, 0, '2026-10-01 09:00:00', '2026-10-20 14:00:00'),
(96, 123, 65, 'Program TI belum dipetakan ke Renstra.', '2026-10-10 10:00:00', NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(97, 123, 66, 'Register risiko TI diperbarui dan dilaporkan kepada pimpinan.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_097.pdf"]', '2026-10-10 10:00:00', NULL, 0, '2026-10-01 09:00:00', NULL),
(98, 123, 67, 'Manfaat investasi TI diukur dengan indikator yang disepakati.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_098.pdf"]', '2026-10-10 10:00:00', NULL, 0, '2026-10-01 09:00:00', NULL),
(99, 123, 68, 'Belum ada batas toleransi risiko yang disepakati.', '2026-10-10 10:00:00', NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(100, 123, 69, 'Pemakaian server dan lisensi dipantau untuk efisiensi.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_100.pdf"]', '2026-10-10 10:00:00', NULL, 0, '2026-10-01 09:00:00', NULL),
(101, 123, 70, 'Kebutuhan pengguna dibahas dalam rapat koordinasi berkala.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_101.pdf"]', '2026-10-10 10:00:00', NULL, 0, '2026-10-01 09:00:00', NULL),
(102, 123, 78, 'SLA sudah ada tetapi jarang dipantau.', '2026-10-10 10:00:00', NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(103, 123, 95, 'Indikator kinerja TI dilaporkan setiap triwulan.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_103.pdf"]', '2026-10-10 10:00:00', NULL, 0, '2026-10-01 09:00:00', NULL),
(104, 123, 96, 'Evaluasi pengendalian internal TI dilakukan setiap tahun.', '2026-10-10 10:00:00', '["contoh_bukti_jawaban_104.pdf"]', '2026-10-10 10:00:00', NULL, 0, '2026-10-01 09:00:00', NULL),
(105, 124, 20, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(106, 124, 21, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(107, 124, 22, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(108, 124, 24, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(109, 124, 25, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(110, 124, 26, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(111, 124, 29, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(112, 124, 33, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(113, 124, 44, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL),
(114, 124, 56, NULL, NULL, NULL, NULL, NULL, 0, '2026-10-01 09:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `frameworks`
--

CREATE TABLE `frameworks` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `scoring_type` enum('binary','scale','gabungan') DEFAULT NULL,
  `max_score` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `frameworks`
--

INSERT INTO `frameworks` (`id`, `nama`, `deskripsi`, `scoring_type`, `max_score`, `is_active`, `created_at`) VALUES
(1, 'ISO 27001', 'Standar internasional untuk manajemen keamanan informasi (ISMS). Penilaian bersifat biner (Sesuai/Tidak Sesuai).', 'binary', 1, 1, '2026-08-19 08:00:05'),
(2, 'COBIT 2019', 'Framework tata kelola dan manajemen TI perusahaan. Penilaian menggunakan skala tingkat kematangan 0-5.', 'scale', 5, 1, '2026-08-19 08:00:05');

-- --------------------------------------------------------

--
-- Table structure for table `framework_options`
--

CREATE TABLE `framework_options` (
  `id` int(11) NOT NULL,
  `framework_id` int(11) NOT NULL,
  `score_value` int(11) NOT NULL,
  `label` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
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
(23, 2, 5, 'Optimizing', 'Proses terus ditingkatkan secara berkelanjutan berdasarkan feedback', 5);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(10) UNSIGNED NOT NULL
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
  `id` int(11) NOT NULL,
  `nama_periode` varchar(100) NOT NULL,
  `tahun` int(11) NOT NULL,
  `status` enum('draft','open','closed') NOT NULL DEFAULT 'draft',
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `periodes`
--

INSERT INTO `periodes` (`id`, `nama_periode`, `tahun`, `status`, `tanggal_mulai`, `tanggal_selesai`, `created_at`) VALUES
(1, 'Semester Ganjil 2026/2027', 2026, 'open', '2026-07-14', '2026-12-31', '2026-07-01 08:00:00'),
(2, 'Semester Genap 2026/2027', 2027, 'draft', '2027-01-11', '2027-06-30', '2026-07-01 08:00:00'),
(21, 'Semester Ganjil 2025/2026', 2025, 'closed', '2025-07-14', '2025-12-31', '2025-06-20 08:00:00'),
(22, 'Semester Genap 2025/2026', 2026, 'closed', '2026-01-12', '2026-06-30', '2025-12-20 08:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `question_scoring_options`
--

CREATE TABLE `question_scoring_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `question_id` int(11) NOT NULL,
  `score_value` int(11) NOT NULL,
  `label` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question_scoring_options`
--


-- --------------------------------------------------------

--
-- Table structure for table `temuans`
--

CREATE TABLE `temuans` (
  `id` int(11) NOT NULL,
  `audit_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `tingkat_risiko` enum('Rendah','Sedang','Tinggi','Kritis') DEFAULT 'Sedang',
  `deskripsi_temuan` text NOT NULL,
  `rekomendasi` text DEFAULT NULL,
  `rtl_description` text DEFAULT NULL,
  `rtl_deadline` date DEFAULT NULL,
  `rtl_anggaran` decimal(15,2) DEFAULT NULL,
  `bukti_perbaikan` longtext DEFAULT NULL,
  `auditor_note` text DEFAULT NULL,
  `status` enum('Open','In_Progress','Closed') DEFAULT 'Open',
  `closed_at` datetime DEFAULT NULL,
  `revisi_sent_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temuans`
--

INSERT INTO `temuans` (`id`, `audit_id`, `question_id`, `tingkat_risiko`, `deskripsi_temuan`, `rekomendasi`, `rtl_description`, `rtl_deadline`, `rtl_anggaran`, `bukti_perbaikan`, `auditor_note`, `status`, `closed_at`, `revisi_sent_at`, `updated_at`, `created_at`) VALUES
(1, 101, 21, 'Sedang', 'Peran dan tanggung jawab keamanan informasi belum didefinisikan secara formal.', 'Menetapkan struktur dan uraian peran keamanan informasi.', 'Menyusun SK peran keamanan informasi dan menyosialisasikannya.', '2026-01-20', 1000000, '["contoh_bukti_temuan_01.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(2, 101, 29, 'Kritis', 'Kontrol akses belum menerapkan prinsip least privilege.', 'Meninjau hak akses berkala dan mencabut akses berlebih.', 'Meninjau seluruh akun dan menyusun matriks hak akses.', '2026-01-20', 1500000, '["contoh_bukti_temuan_02.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(3, 101, 33, 'Rendah', 'Belum ada rencana respons insiden keamanan informasi yang terdokumentasi.', 'Menyusun prosedur dan tim respons insiden.', 'Menyusun SOP respons insiden dan membentuk tim tanggap.', '2026-01-20', 2000000, '["contoh_bukti_temuan_03.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(4, 101, 56, 'Tinggi', 'Backup data belum diuji restore secara berkala.', 'Melakukan uji restore setiap triwulan dan mendokumentasikannya.', 'Menyusun jadwal uji restore dan laporan hasilnya.', '2026-01-20', 2500000, '["contoh_bukti_temuan_04.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(5, 102, 65, 'Sedang', 'Tata kelola TI belum selaras dengan strategi organisasi.', 'Memetakan program TI terhadap Renstra.', 'Menyusun matriks keselarasan program TI dengan Renstra.', '2026-01-20', 500000, '["contoh_bukti_temuan_05.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(6, 102, 67, 'Kritis', 'Manfaat investasi TI belum terukur.', 'Menetapkan indikator manfaat tiap investasi.', 'Menyusun format evaluasi manfaat pasca pengadaan.', '2026-01-20', 1000000, '["contoh_bukti_temuan_06.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(7, 102, 68, 'Rendah', 'Risk appetite TI belum ditetapkan.', 'Menetapkan batas toleransi risiko TI.', 'Menyusun dokumen risk appetite bersama pimpinan.', '2026-01-20', 1500000, '["contoh_bukti_temuan_07.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(8, 102, 70, 'Tinggi', 'Pelibatan pemangku kepentingan belum berjalan efektif.', 'Menjadwalkan forum koordinasi kebutuhan TI.', 'Menyusun jadwal rapat koordinasi dan notulensinya.', '2026-01-20', 2000000, '["contoh_bukti_temuan_08.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(9, 102, 95, 'Sedang', 'Kinerja TI belum dipantau dan dilaporkan secara rutin.', 'Menetapkan indikator kinerja dan laporan triwulanan.', 'Menyusun indikator kinerja TI dan format laporan.', '2026-01-20', 2500000, '["contoh_bukti_temuan_09.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(10, 102, 96, 'Kritis', 'Efektivitas pengendalian internal TI belum dievaluasi berkala.', 'Mengevaluasi pengendalian internal minimal setahun sekali.', 'Menjadwalkan evaluasi pengendalian internal tahunan.', '2026-01-20', 500000, '["contoh_bukti_temuan_10.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(11, 103, 67, 'Rendah', 'Manfaat investasi TI belum terukur.', 'Menetapkan indikator manfaat tiap investasi.', 'Menyusun format evaluasi manfaat pasca pengadaan.', '2026-01-20', 1000000, '["contoh_bukti_temuan_11.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(12, 104, 20, 'Tinggi', 'Kebijakan keamanan informasi belum ditetapkan secara resmi.', 'Menetapkan kebijakan melalui SK dan menyosialisasikannya.', 'Menyusun dan mengesahkan SK kebijakan keamanan informasi.', '2026-01-20', 1500000, '["contoh_bukti_temuan_12.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(13, 104, 22, 'Sedang', 'Pemisahan tugas pada pengelolaan akses belum diterapkan.', 'Memisahkan peran pengaju, penyetuju, dan pelaksana.', 'Membuat alur persetujuan akses dua tingkat.', '2026-01-20', 2000000, '["contoh_bukti_temuan_13.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(14, 104, 25, 'Kritis', 'Penggunaan media penyimpanan lepasan belum diatur.', 'Menyusun aturan penggunaan media lepasan.', 'Menyusun SOP media lepasan dan menyosialisasikannya.', '2026-01-20', 2500000, '["contoh_bukti_temuan_14.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(15, 104, 26, 'Rendah', 'Klasifikasi informasi belum diterapkan pada dokumen unit.', 'Menyusun pedoman klasifikasi dan melabeli dokumen penting.', 'Membuat pedoman klasifikasi dan melabeli dokumen.', '2026-01-20', 500000, '["contoh_bukti_temuan_15.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(16, 104, 29, 'Tinggi', 'Kontrol akses belum menerapkan prinsip least privilege.', 'Meninjau hak akses berkala dan mencabut akses berlebih.', 'Meninjau seluruh akun dan menyusun matriks hak akses.', '2026-01-20', 1000000, '["contoh_bukti_temuan_16.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(17, 104, 33, 'Sedang', 'Belum ada rencana respons insiden keamanan informasi yang terdokumentasi.', 'Menyusun prosedur dan tim respons insiden.', 'Menyusun SOP respons insiden dan membentuk tim tanggap.', '2026-01-20', 1500000, '["contoh_bukti_temuan_17.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-01-15 10:00:00', NULL, '2026-01-15 10:00:00', '2025-09-20 14:00:00'),
(18, 111, 26, 'Kritis', 'Klasifikasi informasi belum diterapkan pada dokumen unit.', 'Menyusun pedoman klasifikasi dan melabeli dokumen penting.', 'Membuat pedoman klasifikasi dan melabeli dokumen.', '2026-07-20', 2000000, '["contoh_bukti_temuan_18.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(19, 111, 44, 'Rendah', 'Akses fisik ruang server belum tercatat secara konsisten.', 'Menerapkan kartu akses atau pencatatan keluar-masuk.', 'Memasang kartu akses dan mewajibkan pencatatan tamu.', '2026-07-20', 2500000, '["contoh_bukti_temuan_19.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(20, 111, 56, 'Tinggi', 'Backup data belum diuji restore secara berkala.', 'Melakukan uji restore setiap triwulan dan mendokumentasikannya.', 'Menyusun jadwal uji restore dan laporan hasilnya.', '2026-07-20', 500000, '["contoh_bukti_temuan_20.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(21, 114, 22, 'Sedang', 'Pemisahan tugas pada pengelolaan akses belum diterapkan.', 'Memisahkan peran pengaju, penyetuju, dan pelaksana.', 'Membuat alur persetujuan akses dua tingkat.', '2026-07-20', 1000000, '["contoh_bukti_temuan_21.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(22, 114, 25, 'Kritis', 'Penggunaan media penyimpanan lepasan belum diatur.', 'Menyusun aturan penggunaan media lepasan.', 'Menyusun SOP media lepasan dan menyosialisasikannya.', '2026-07-20', 1500000, '["contoh_bukti_temuan_22.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(23, 114, 29, 'Rendah', 'Kontrol akses belum menerapkan prinsip least privilege.', 'Meninjau hak akses berkala dan mencabut akses berlebih.', 'Meninjau seluruh akun dan menyusun matriks hak akses.', '2026-07-20', 2000000, '["contoh_bukti_temuan_23.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(24, 114, 33, 'Tinggi', 'Belum ada rencana respons insiden keamanan informasi yang terdokumentasi.', 'Menyusun prosedur dan tim respons insiden.', 'Menyusun SOP respons insiden dan membentuk tim tanggap.', '2026-07-20', 2500000, '["contoh_bukti_temuan_24.pdf"]', 'Bukti sudah diverifikasi, temuan ditutup.', 'Closed', '2026-07-15 10:00:00', NULL, '2026-07-15 10:00:00', '2026-03-20 14:00:00'),
(25, 121, 33, 'Sedang', 'Belum ada rencana respons insiden keamanan informasi yang terdokumentasi.', 'Menyusun prosedur dan tim respons insiden.', 'Menyusun SOP respons insiden dan membentuk tim tanggap.', '2027-01-20', 500000, '["contoh_bukti_temuan_25.pdf"]', 'RTL disetujui, bukti menunggu verifikasi auditor.', 'In_Progress', NULL, NULL, '2026-10-20 14:00:00', '2026-10-20 14:00:00'),
(26, 121, 56, 'Kritis', 'Backup data belum diuji restore secara berkala.', 'Melakukan uji restore setiap triwulan dan mendokumentasikannya.', NULL, NULL, NULL, NULL, NULL, 'Open', NULL, NULL, '2026-10-20 14:00:00', '2026-10-20 14:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `role` enum('admin','auditor','auditee','pimpinan') NOT NULL DEFAULT 'auditee',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `photo`, `role`, `created_at`, `updated_at`) VALUES
(1, 'auditor', '$2y$10$q7IuVJevSCnhvhg/HRcTROZy.4ugnXPrNn1Ii6dXyIkTqwCCWJy0S', 'Budi Santoso, S.T., M.T.', NULL, 'auditor', '2026-07-27 09:37:03', '2026-10-22 08:26:21'),
(7, 'admin', '$2a$12$XUnLj46Zebu6A6Ebu3kDDuwVvGFw8MYqBGHvy2PoaqRttGpuVw86O', 'Administrator Sistem Audit', NULL, 'admin', '2026-07-30 20:24:29', '2026-08-04 00:33:27'),
(8, 'pimpinan', '$2y$10$alSt0kAXqU0xWKLkwEPVm..qsq1krY1cUfu9J1Ux.8NGzp4CVewk2', 'Kepala UPT TIK', NULL, 'pimpinan', '2026-07-31 06:44:05', '2026-08-31 12:08:37'),
(10, 'upt_tik', '$2y$10$xzjTrM2.3THMo6HaFaoSceMkJBwKuFYWyVslEbioQ39B4RucEw.xy', 'UPT Teknologi Informasi dan Komunikasi', NULL, 'auditee', '2026-08-11 07:17:33', '2026-08-13 00:41:52'),
(13, 'auditor2', '$2y$10$npQ2o.tGBGXCg6C1fSlzwOsk8ClHCmSNi6xpj5Xk3/Q8epP8hxOpa', 'Andi Pratama, S.Kom., M.Kom.', NULL, 'auditor', '2026-08-31 14:44:27', '2026-08-31 14:44:27'),
(14, 'perpus', '$2y$10$tbYLBYisJc3XlyObGl0o1ubNGv9t2DtCRYsudikn1PjyXB7tyLbfG', 'UPT Perpustakaan', NULL, 'auditee', '2026-08-31 14:46:16', '2026-08-31 14:46:16'),
(21, 'lab_komputer', '$2y$10$XFsbcFWr2WSiSFfBsUNv5.WtgFu2j58Xtg5U53NEqq6Z6jFMMwgUu', 'Laboratorium Komputer JTK', NULL, 'auditee', '2026-08-15 08:00:00', '2026-08-15 08:00:00'),
(22, 'akademik', '$2y$10$XFsbcFWr2WSiSFfBsUNv5.WtgFu2j58Xtg5U53NEqq6Z6jFMMwgUu', 'Bagian Akademik dan Kemahasiswaan', NULL, 'auditee', '2026-08-15 08:05:00', '2026-08-15 08:05:00');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `audits`
--
ALTER TABLE `audits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `audit_questions`
--
ALTER TABLE `audit_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `audit_question_assignments`
--
ALTER TABLE `audit_question_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `frameworks`
--
ALTER TABLE `frameworks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `framework_options`
--
ALTER TABLE `framework_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `periodes`
--
ALTER TABLE `periodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `question_scoring_options`
--
ALTER TABLE `question_scoring_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `temuans`
--
ALTER TABLE `temuans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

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
