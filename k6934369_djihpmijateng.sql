-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 11:51 PM
-- Server version: 10.5.29-MariaDB-cll-lve
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `k6934369_djihpmijateng`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` text DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 11:42:48'),
(2, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 11:42:55'),
(3, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 11:57:35'),
(4, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 11:57:41'),
(5, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 12:15:31'),
(6, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 12:21:51'),
(7, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 12:23:14'),
(8, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 12:25:39'),
(9, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 12:25:45'),
(10, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 12:43:59'),
(11, 1, 'Tambah Produk Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 13:20:28'),
(12, 1, 'Edit Produk Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 13:20:54'),
(13, 1, 'Edit Produk Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 13:23:24'),
(14, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '2026-05-13 13:23:38'),
(15, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-13 14:43:05'),
(16, 1, 'Edit User', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-13 23:05:34'),
(17, 1, 'Edit User', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-13 23:07:06'),
(18, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-13 23:14:52'),
(19, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-13 23:23:28'),
(20, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-13 23:23:36'),
(21, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 00:41:22'),
(22, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 00:45:22'),
(23, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 00:45:42'),
(24, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 00:45:49'),
(25, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 11:23:42'),
(26, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 11:24:06'),
(27, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:09'),
(28, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:23'),
(29, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:26'),
(30, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:30'),
(31, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:33'),
(32, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:40'),
(33, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:29:57'),
(34, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:30:11'),
(35, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:30:20'),
(36, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:30:40'),
(37, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:30:55'),
(38, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:31:06'),
(39, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:47:02'),
(40, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:47:31'),
(41, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 12:54:00'),
(42, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 13:08:10'),
(43, 1, 'Hapus Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 13:08:28'),
(44, 1, 'Edit Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 13:08:42'),
(45, 1, 'Edit Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 13:12:39'),
(46, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 13:16:07'),
(47, 1, 'Tambah Produk Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 13:24:28'),
(48, 1, 'Edit Kategori Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:00:35'),
(49, 1, 'Edit Kategori Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:00:46'),
(50, 1, 'Hapus Kategori Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:01:10'),
(51, 1, 'Edit Produk Hukum', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:15:47'),
(52, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:40:18'),
(53, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:55:59'),
(54, 1, 'Registrasi User Baru', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:56:31'),
(55, 1, 'Edit User', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:57:02'),
(56, 2, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 15:57:14'),
(57, 2, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 16:20:51'),
(58, 2, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 16:21:01'),
(59, 2, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 16:26:27'),
(60, 2, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-14 16:26:36'),
(61, 2, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 02:46:46'),
(62, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 02:46:51'),
(63, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 02:48:00'),
(64, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 03:28:37'),
(65, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 11:04:40'),
(66, 1, 'Update Hak Akses Role', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 11:08:49'),
(67, 1, 'Tambah Menu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 11:20:47'),
(68, 1, 'Tambah Ebook', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 22:25:28'),
(69, 1, '1', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 22:48:03'),
(70, 2, '2', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 22:48:18'),
(71, 2, '2', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 22:54:51'),
(72, 1, '1', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 22:54:59'),
(73, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:01:51'),
(74, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:01:59'),
(75, 1, 'Edit User', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:02:48'),
(76, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:04:34'),
(77, 2, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:04:40'),
(78, 2, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:06:33'),
(79, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:06:40'),
(80, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:10:27'),
(81, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:10:32'),
(82, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:19:30'),
(83, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:19:45'),
(84, 1, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:20:26'),
(85, 2, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:20:36'),
(86, 2, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-15 23:52:16'),
(87, 2, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 00:23:30'),
(88, 0, 'Registrasi User Baru', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 00:43:40'),
(89, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 01:33:39'),
(90, 1, 'Mengaktifkan user: Shakila', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 01:38:22'),
(91, 1, 'Mengaktifkan user: Shakila', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 01:40:15'),
(92, 3, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 02:57:56'),
(93, 3, 'Logout Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 02:58:14'),
(94, 0, 'Registrasi User Baru', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 03:06:11'),
(95, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 03:24:33'),
(96, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 04:37:28'),
(97, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 04:37:35'),
(98, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 04:40:54'),
(99, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:00:50'),
(100, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:00:57'),
(101, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:01:03'),
(102, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:01:07'),
(103, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:01:12'),
(104, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:01:17'),
(105, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:01:20'),
(106, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:01:23'),
(107, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:02:07'),
(108, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:04:11'),
(109, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:04:18'),
(110, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:04:22'),
(111, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:04:24'),
(112, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:04:26'),
(113, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:04'),
(114, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:09'),
(115, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:18'),
(116, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:36'),
(117, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:39'),
(118, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:42'),
(119, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:05:46'),
(120, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:06:25'),
(121, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:06:29'),
(122, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:06:34'),
(123, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:06:36'),
(124, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:07:10'),
(125, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:09:41'),
(126, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:09:44'),
(127, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:09:51'),
(128, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:12:21'),
(129, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:12:24'),
(130, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:12:30'),
(131, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:12:33'),
(132, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:13:06'),
(133, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:13:09'),
(134, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:13:11'),
(135, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:14:13'),
(136, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:17:04'),
(137, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:17:07'),
(138, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:17:09'),
(139, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:21:02'),
(140, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:21:09'),
(141, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:21:22'),
(142, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:22:38'),
(143, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:24:37'),
(144, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:24:39'),
(145, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:24:48'),
(146, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:24:49'),
(147, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:24:51'),
(148, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:24:53'),
(149, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:28:21'),
(150, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:28:24'),
(151, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:28:28'),
(152, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:28:31'),
(153, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:31:36'),
(154, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:31:38'),
(155, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:36:38'),
(156, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:36:40'),
(157, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:36:43'),
(158, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:36:50'),
(159, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:39:21'),
(160, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:39:24'),
(161, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:44:20'),
(162, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:44:24'),
(163, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:44:32'),
(164, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:45:01'),
(165, 1, 'Melihat ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:45:43'),
(166, 1, 'Download ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:45:46'),
(167, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:46:24'),
(168, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:46:28'),
(169, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:46:34'),
(170, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:46:47'),
(171, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:47:22'),
(172, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:47:24'),
(173, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:47:58'),
(174, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:48:02'),
(175, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:50:07'),
(176, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:50:09'),
(177, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:50:48'),
(178, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:52:54'),
(179, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:52:58'),
(180, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:53:54'),
(181, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:53:57'),
(182, 1, 'Download dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:54:08'),
(183, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:55:06'),
(184, 1, 'Download dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:55:08'),
(185, 1, 'Melihat ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:55:18'),
(186, 1, 'Download ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:55:22'),
(187, 1, 'Melihat ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:57:38'),
(188, 1, 'Melihat ebook: Belajar Matematika SD Kelas 3', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:58:24'),
(189, 1, 'Melihat ebook: Belajar Matematika SD Kelas 3', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:58:43'),
(190, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:58:54'),
(191, 1, 'Melihat ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 05:59:13'),
(192, 1, 'Melihat dokumen hukum: SOP Menerima Tamu', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 06:09:05'),
(193, 1, 'Melihat ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 06:09:20'),
(194, 1, 'Melihat ebook: Buku Buku', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 06:09:21'),
(195, 1, 'Melihat dokumen hukum: SOP Kendaraan', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-16 06:22:27'),
(196, 1, 'Login Sistem', '::1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 09:40:00'),
(197, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 10:09:28'),
(198, 0, 'Registrasi User Baru', '182.2.51.2', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', '2026-05-17 10:17:41'),
(199, 1, 'Mengaktifkan user: M. Nashir Jamaludin', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 10:18:36'),
(200, 1, 'Mengaktifkan user: Salsa', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 10:35:06'),
(201, 1, 'Edit User', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 10:36:23'),
(202, 1, 'Mengaktifkan user: Shakila', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 10:36:32'),
(203, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:04:33'),
(204, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:43:03'),
(205, 1, 'Edit User', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:44:47'),
(206, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:45:19'),
(207, 1, 'Update Hak Akses Role', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:46:30'),
(208, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:47:06'),
(209, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:48:22'),
(210, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:49:30'),
(211, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:49:57'),
(212, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:50:21'),
(213, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:50:39'),
(214, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:51:51'),
(215, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:52:06'),
(216, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:53:49'),
(217, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:54:00'),
(218, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:54:22'),
(219, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:55:07'),
(220, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:56:30'),
(221, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:57:03'),
(222, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:57:15'),
(223, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:57:26'),
(224, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:57:35'),
(225, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:57:54'),
(226, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:58:24'),
(227, 1, 'Edit Menu', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-17 12:58:52'),
(228, 0, 'Registrasi User Baru', '114.10.18.159', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-05-17 13:30:12'),
(229, 0, 'Registrasi User Baru', '114.79.21.253', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-05-17 13:34:20'),
(230, 0, 'Download dokumen hukum: SOP Kendaraan', '216.73.216.183', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-05-17 13:49:44'),
(231, 1, 'Login Sistem', '36.50.184.90', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-17 15:57:48'),
(232, 1, 'Mengaktifkan user: Zuwana Fatimah Dewi', '36.50.184.90', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-17 15:59:22'),
(233, 1, 'Mengaktifkan user: Aura Naylus Sava', '36.50.184.90', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-17 15:59:28'),
(234, 1, 'Edit User', '36.50.184.90', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-17 16:00:00'),
(235, 1, 'Update Hak Akses Role', '36.50.184.90', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-17 16:01:24'),
(236, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-17 23:05:50'),
(237, 2, 'Login Sistem', '140.213.139.95', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 00:51:01'),
(238, 6, 'Login Sistem', '114.10.18.141', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-05-18 01:39:33'),
(239, 7, 'Login Sistem', '114.79.21.42', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-05-18 01:40:19'),
(240, 2, 'Login Sistem', '112.215.122.136', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 01:51:56'),
(241, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 01:56:06'),
(242, 7, 'Login Sistem', '114.79.21.42', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36', '2026-05-18 01:56:16'),
(243, 7, 'Login Sistem', '114.79.21.42', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 02:06:51'),
(244, 6, 'Login Sistem', '114.10.127.191', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 02:07:07'),
(245, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 02:30:34'),
(246, 7, 'Login Sistem', '114.79.21.42', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 02:31:24'),
(247, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:39:35'),
(248, 1, 'Edit User', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:41:02'),
(249, 1, 'Tambah Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:47:44'),
(250, 1, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:48:10'),
(251, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:48:14'),
(252, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:48:32'),
(253, 2, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:48:45'),
(254, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:48:53'),
(255, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:49:00'),
(256, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:49:07'),
(257, 2, 'Tambah Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:51:56'),
(258, 2, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 02:52:18'),
(259, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 03:02:16'),
(260, 2, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 03:02:38'),
(261, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 03:02:46'),
(262, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 03:03:16'),
(263, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 03:03:23'),
(264, 2, 'Tambah Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 03:43:20');
INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `user_agent`, `created_at`) VALUES
(265, 2, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 04:22:04'),
(266, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 04:27:14'),
(267, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1', '2026-05-18 05:05:59'),
(268, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1', '2026-05-18 05:06:27'),
(269, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1', '2026-05-18 05:12:53'),
(270, 1, 'Login Sistem', '140.213.169.53', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 05:42:45'),
(271, 1, 'Tambah Produk Hukum', '140.213.169.53', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 05:44:59'),
(272, 1, 'Hapus Produk Hukum', '140.213.169.53', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 05:46:25'),
(273, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 05:46:56'),
(274, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 05:49:56'),
(275, 1, 'Logout Sistem', '140.213.169.67', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 05:57:38'),
(276, 0, 'Download dokumen hukum: ANGGARAN DASAR dan ANGGARAN RUMAH TANGGA Palang Merah Indonesia', '140.213.169.67', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-18 05:58:39'),
(277, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 06:23:12'),
(278, 1, 'Tambah Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 06:24:14'),
(279, 1, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 06:24:23'),
(280, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 06:32:03'),
(281, 6, 'Tambah Ebook', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-18 06:36:57'),
(282, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:20:59'),
(283, 1, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:21:15'),
(284, 1, 'Tambah Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:22:48'),
(285, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:23:24'),
(286, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:23:32'),
(287, 2, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:23:49'),
(288, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:24:00'),
(289, 1, 'Edit User', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:24:22'),
(290, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:24:41'),
(291, 2, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:24:49'),
(292, 2, 'Melihat dokumen hukum: AD/ART Palang Merah Indonesia', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:26:45'),
(293, 2, 'Melihat dokumen hukum: AD/ART Palang Merah Indonesia', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:27:00'),
(294, 2, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:30:37'),
(295, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:30:52'),
(296, 1, 'Logout Sistem', '182.8.194.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-18 13:31:00'),
(297, 7, 'Login Sistem', '114.79.21.122', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-20 02:40:46'),
(298, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-20 02:48:13'),
(299, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-20 03:15:12'),
(300, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-20 03:21:18'),
(301, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '74.7.227.180', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', '2026-05-20 11:23:45'),
(302, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '74.7.227.180', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', '2026-05-20 11:23:48'),
(303, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '74.7.227.180', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', '2026-05-20 11:23:48'),
(304, 0, 'Download dokumen hukum: SOP Kendaraan', '74.7.227.180', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', '2026-05-20 11:23:49'),
(305, 1, 'Login Sistem', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-20 23:58:15'),
(306, 1, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-20 23:59:58'),
(307, 1, 'Hapus Produk Hukum', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-21 00:00:09'),
(308, 1, 'Hapus Ebook', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-21 00:00:28'),
(309, 1, 'Hapus Ebook', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-21 00:00:34'),
(310, 1, 'Edit Ebook', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-21 00:01:51'),
(311, 1, 'Menambahkan kategori ebook: Peraturan', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-21 00:02:27'),
(312, 1, 'Hapus Ebook', '182.8.194.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-05-21 00:02:55'),
(313, 1, 'Login Sistem', '182.8.211.69', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-21 11:23:47'),
(314, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-22 04:16:55'),
(315, 6, 'Login Sistem', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-25 06:43:47'),
(316, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-25 06:54:36'),
(317, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-25 07:00:41'),
(318, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-25 07:09:40'),
(319, 6, 'Tambah Produk Hukum', '112.78.47.69', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-25 07:13:25'),
(320, 7, 'Login Sistem', '114.79.22.25', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 05:15:46'),
(321, 6, 'Login Sistem', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:17:06'),
(322, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:27:37'),
(323, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:32:16'),
(324, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:35:35'),
(325, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:39:15'),
(326, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:42:40'),
(327, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:44:54'),
(328, 6, 'Edit Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:45:10'),
(329, 6, 'Edit Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:45:33'),
(330, 6, 'Edit Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:45:47'),
(331, 6, 'Edit Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:46:01'),
(332, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:47:38'),
(333, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:50:25'),
(334, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:52:40'),
(335, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 05:58:07'),
(336, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:02:46'),
(337, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:16:36'),
(338, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:21:00'),
(339, 6, 'Tambah Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:34:56'),
(340, 6, 'Edit Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:35:58'),
(341, 6, 'Tambah Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:41:47'),
(342, 6, 'Tambah Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 06:48:07'),
(343, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 07:00:24'),
(344, 6, 'Edit Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 07:01:44'),
(345, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 07:04:49'),
(346, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 07:14:18'),
(347, 6, 'Login Sistem', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 07:59:57'),
(348, 6, 'Tambah Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 08:02:54'),
(349, 6, 'Tambah Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-05 08:07:13'),
(350, 6, 'Login Sistem', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 02:44:17'),
(351, 6, 'Login Sistem', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 03:27:12'),
(352, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 03:38:19'),
(353, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 03:49:23'),
(354, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 03:56:25'),
(355, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 04:10:12'),
(356, 6, 'Tambah Ebook', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 04:30:29'),
(357, 6, 'Edit Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 04:49:24'),
(358, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 04:54:47'),
(359, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 05:17:15'),
(360, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 05:24:54'),
(361, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 05:38:43'),
(362, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 05:48:14'),
(363, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 05:52:51'),
(364, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 05:59:36'),
(365, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:06:45'),
(366, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:13:03'),
(367, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:15:52'),
(368, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:21:17'),
(369, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:24:37'),
(370, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:28:37'),
(371, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:32:05'),
(372, 6, 'Tambah Produk Hukum', '36.73.148.206', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-08 06:37:31'),
(373, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:00:44'),
(374, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:00:45'),
(375, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:15'),
(376, 0, 'Download dokumen hukum: Kemitraan', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:17'),
(377, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:19'),
(378, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:20'),
(379, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:20'),
(380, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:22'),
(381, 0, 'Download dokumen hukum: PO Kode Perilaku', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:22'),
(382, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:23'),
(383, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:23'),
(384, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:26'),
(385, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:26'),
(386, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:27'),
(387, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:28'),
(388, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:28'),
(389, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:29'),
(390, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:29'),
(391, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:30'),
(392, 0, 'Download dokumen hukum: Penanggulangan Bencana', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:30'),
(393, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:31'),
(394, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:32'),
(395, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:33'),
(396, 0, 'Download dokumen hukum: Pelayanan', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:33'),
(397, 0, 'Download dokumen hukum: Pencitraan', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:34'),
(398, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:35'),
(399, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:36'),
(400, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:36'),
(401, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:37'),
(402, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:38'),
(403, 0, 'Download dokumen hukum: Peraturan Pemerintah Undang-Undang', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:40'),
(404, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:41'),
(405, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:42'),
(406, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:42'),
(407, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:44'),
(408, 0, 'Download dokumen hukum: Lampiran Keputusan petunjuk BD', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:44'),
(409, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:45'),
(410, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:46'),
(411, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '74.7.242.57', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-06-19 02:01:46'),
(412, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '74.7.243.215', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-13 09:07:14'),
(413, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '74.7.243.215', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-13 09:07:15'),
(414, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '182.1.0.113', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:01:17'),
(415, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '36.69.2.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:02:20'),
(416, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:02:21'),
(417, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '36.69.2.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:02:59'),
(418, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '36.69.2.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:03:11'),
(419, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '36.69.2.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:03:26'),
(420, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '36.69.2.166', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:04:10'),
(421, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:09:41'),
(422, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:09:49'),
(423, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:09:57'),
(424, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:10:05'),
(425, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:10:20'),
(426, 0, 'Download dokumen hukum: Lampiran Keputusan petunjuk BD', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:10:47'),
(427, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:10:52'),
(428, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:11:31'),
(429, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:11:59'),
(430, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:13:29'),
(431, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:13:51'),
(432, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:13:59'),
(433, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:14:07'),
(434, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:14:13'),
(435, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:14:33'),
(436, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:14:49'),
(437, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:14:55'),
(438, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:08'),
(439, 0, 'Download dokumen hukum: Pencitraan', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:16'),
(440, 0, 'Download dokumen hukum: Kemitraan', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:22'),
(441, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:28'),
(442, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:33'),
(443, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:39'),
(444, 0, 'Download dokumen hukum: Pelayanan', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:45'),
(445, 0, 'Download dokumen hukum: PO Kode Perilaku', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:15:51'),
(446, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:16:07'),
(447, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:16:16'),
(448, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:16:32'),
(449, 0, 'Download dokumen hukum: Penanggulangan Bencana', '36.90.187.165', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Mobile Safari/537.36', '2026-07-17 05:17:23'),
(450, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:12:17'),
(451, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:13:50'),
(452, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:17:48'),
(453, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:18:17'),
(454, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:18:50'),
(455, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:19:45'),
(456, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:20:23'),
(457, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:21:57'),
(458, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '216.73.217.177', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-07-17 12:21:57'),
(459, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:45:33'),
(460, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:46:38'),
(461, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:47:33'),
(462, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:49:13'),
(463, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:50:14'),
(464, 0, 'Download dokumen hukum: Kemitraan', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:51:07'),
(465, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:51:57'),
(466, 0, 'Download dokumen hukum: Peraturan Pemerintah Undang-Undang', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:52:49'),
(467, 0, 'Download dokumen hukum: Pelayanan', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:53:27'),
(468, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:54:10'),
(469, 0, 'Download dokumen hukum: Penanggulangan Bencana', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:54:38'),
(470, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:55:08'),
(471, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:55:36'),
(472, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:56:03'),
(473, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:56:26'),
(474, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '74.7.243.205', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-07-30 04:56:42'),
(475, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:28'),
(476, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:30'),
(477, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:30'),
(478, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:32'),
(479, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:33'),
(480, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:33'),
(481, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:34'),
(482, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '74.7.241.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-05 01:22:34'),
(483, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '74.7.227.10', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-12 05:19:30'),
(484, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '74.7.227.20', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-29 03:08:56'),
(485, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '74.7.227.20', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-29 03:08:57'),
(486, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '74.7.227.20', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-08-29 03:08:58'),
(487, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '103.247.122.197', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '2026-09-07 03:28:41'),
(488, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '74.7.241.53', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-07 06:42:36'),
(489, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '74.7.241.53', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-07 06:49:31'),
(490, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '74.7.241.53', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-07 06:49:53'),
(491, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '74.7.241.53', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-07 06:50:10'),
(492, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '74.7.241.53', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-07 06:50:22'),
(493, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '74.7.241.53', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-07 06:50:30'),
(494, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '74.7.227.141', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-15 06:28:47'),
(495, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:45:20'),
(496, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:45:21'),
(497, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:45:21'),
(498, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:45:22'),
(499, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:45:45'),
(500, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:45:47'),
(501, 0, 'Download dokumen hukum: Pencitraan', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:46:11'),
(502, 0, 'Download dokumen hukum: Lampiran Keputusan petunjuk BD', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:46:12'),
(503, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:46:33'),
(504, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:46:36');
INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `user_agent`, `created_at`) VALUES
(505, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:47:13'),
(506, 0, 'Download dokumen hukum: PO Kode Perilaku', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:47:17'),
(507, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:47:36'),
(508, 0, 'Download dokumen hukum: Kemitraan', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:48:06'),
(509, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:49:04'),
(510, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:49:06'),
(511, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:49:26'),
(512, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:49:50'),
(513, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:50:49'),
(514, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:51:33'),
(515, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '216.73.217.50', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-16 14:53:41'),
(516, 0, 'Download dokumen hukum: Pencitraan', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:42:58'),
(517, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:43:27'),
(518, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:43:33'),
(519, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:43:50'),
(520, 0, 'Download dokumen hukum: Penanggulangan Bencana', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:43:56'),
(521, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:45:36'),
(522, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:45:58'),
(523, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '74.7.227.13', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-09-17 11:46:12'),
(524, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:48:40'),
(525, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:26'),
(526, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:29'),
(527, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:29'),
(528, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:29'),
(529, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:54'),
(530, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:54'),
(531, 0, 'Download dokumen hukum: Pelayanan', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:59'),
(532, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:50:59'),
(533, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:51:36'),
(534, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 15:51:40'),
(535, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:23:49'),
(536, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:24:16'),
(537, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:25:02'),
(538, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:25:28'),
(539, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:26:56'),
(540, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:26:57'),
(541, 0, 'Download dokumen hukum: Penanggulangan Bencana', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:26:57'),
(542, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:35:12'),
(543, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '216.73.216.32', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-09-17 16:35:39'),
(544, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '74.7.241.42', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-22 20:49:43'),
(545, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 12:58:50'),
(546, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 12:59:10'),
(547, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 12:59:19'),
(548, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 12:59:30'),
(549, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 13:01:09'),
(550, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 13:01:29'),
(551, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 13:01:48'),
(552, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 13:01:58'),
(553, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '74.7.241.35', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-10-31 13:02:08'),
(554, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:39:46'),
(555, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:40:36'),
(556, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:40:48'),
(557, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:41:45'),
(558, 0, 'Download dokumen hukum: Pencitraan', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:42:26'),
(559, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:43:08'),
(560, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:43:42'),
(561, 0, 'Download dokumen hukum: Lampiran Keputusan petunjuk BD', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:44:47'),
(562, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:45:09'),
(563, 0, 'Download dokumen hukum: Pelayanan', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 12:46:31'),
(564, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 13:05:58'),
(565, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-02 13:06:19'),
(566, 1, 'Login Sistem', '36.80.241.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-03 01:41:20'),
(567, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:17:55'),
(568, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:18:45'),
(569, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:18:45'),
(570, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:20:30'),
(571, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:20:37'),
(572, 0, 'Download dokumen hukum: Penanggulangan Bencana', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:21:20'),
(573, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:37:52'),
(574, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:38:02'),
(575, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:38:06'),
(576, 0, 'Download dokumen hukum: PO Kode Perilaku', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:38:32'),
(577, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 14:39:20'),
(578, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:24:51'),
(579, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:27:00'),
(580, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:27:11'),
(581, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:40:40'),
(582, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:40:40'),
(583, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:40:41'),
(584, 0, 'Download dokumen hukum: Peraturan Pemerintah Undang-Undang', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:40:45'),
(585, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:40:46'),
(586, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '216.73.217.8', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-03 15:58:35'),
(587, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 15:58:15'),
(588, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:00:15'),
(589, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:01:46'),
(590, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:03:49'),
(591, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:03:54'),
(592, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:04:02'),
(593, 0, 'Download dokumen hukum: Kemitraan', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:05:04'),
(594, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:05:17'),
(595, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:05:42'),
(596, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '216.73.216.41', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', '2026-11-04 16:07:22'),
(597, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:16'),
(598, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:16'),
(599, 0, 'Download dokumen hukum: Penanggulangan Bencana', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:17'),
(600, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:18'),
(601, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:19'),
(602, 0, 'Download dokumen hukum: Peraturan Pemerintah Undang-Undang', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:21'),
(603, 0, 'Download dokumen hukum: Pelayanan', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:22'),
(604, 0, 'Download dokumen hukum: PO Kode Perilaku', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:22'),
(605, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:23'),
(606, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:23'),
(607, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:24'),
(608, 0, 'Download dokumen hukum: Pencitraan', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:25'),
(609, 0, 'Download dokumen hukum: Kemitraan', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:25'),
(610, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:28'),
(611, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:29'),
(612, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:31'),
(613, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:32'),
(614, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '74.7.243.201', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', '2026-11-16 12:07:33'),
(615, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '57.141.16.93', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:30:29'),
(616, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '57.141.16.114', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:31:35'),
(617, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '57.141.16.7', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:31:39'),
(618, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '57.141.16.54', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:33:40'),
(619, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '57.141.16.114', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:34:15'),
(620, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '57.141.16.126', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:34:28'),
(621, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '57.141.16.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-17 11:40:44'),
(622, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '57.141.16.23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-20 00:55:54'),
(623, 0, 'Download dokumen hukum: Peraturan Pemerintah Undang-Undang', '57.141.16.57', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-20 01:58:22'),
(624, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.16.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-20 02:35:57'),
(625, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '57.141.16.102', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-20 02:55:07'),
(626, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '57.141.16.55', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-20 04:17:03'),
(627, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '57.141.16.0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-externalagent/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-20 04:59:01'),
(628, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '57.141.16.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-25 04:38:49'),
(629, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '57.141.14.33', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-11-30 20:57:05'),
(630, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '57.141.14.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:13:12'),
(631, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '57.141.14.12', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:13:16'),
(632, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '57.141.14.74', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:13:34'),
(633, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '57.141.14.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:13:49'),
(634, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '57.141.14.61', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:13:53'),
(635, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '57.141.14.111', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:13:56'),
(636, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '57.141.14.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:03'),
(637, 0, 'Download dokumen hukum: Keputusan Presiden Republik Indonesia Serikat', '57.141.14.31', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:06'),
(638, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '57.141.14.97', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:32'),
(639, 0, 'Download dokumen hukum: Pencitraan', '57.141.14.103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:37'),
(640, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '57.141.14.102', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:41'),
(641, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '57.141.14.84', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:47'),
(642, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '57.141.14.94', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:48'),
(643, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '57.141.14.73', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:14:52'),
(644, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '57.141.14.39', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:15:00'),
(645, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '57.141.14.54', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:15:03'),
(646, 0, 'Download dokumen hukum: PO Kode Perilaku', '57.141.14.13', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:15:05'),
(647, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '57.141.14.96', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:15:10'),
(648, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '57.141.14.89', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:15:20'),
(649, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '57.141.14.24', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:15:45'),
(650, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '57.141.14.66', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:03'),
(651, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '57.141.14.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:06'),
(652, 0, 'Download dokumen hukum: Penanggulangan Bencana', '57.141.14.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:11'),
(653, 0, 'Download dokumen hukum: Pelayanan', '57.141.14.78', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:17'),
(654, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '57.141.14.34', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:23'),
(655, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '57.141.14.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:30'),
(656, 0, 'Download dokumen hukum: Kemitraan', '57.141.14.28', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:38'),
(657, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '57.141.14.47', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:40'),
(658, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.14.73', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:45'),
(659, 0, 'Download dokumen hukum: Peraturan Pemerintah Undang-Undang', '57.141.14.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:16:59'),
(660, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '57.141.14.108', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:17:13'),
(661, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '57.141.14.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:17:18'),
(662, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '57.141.14.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-10 00:17:19'),
(663, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.16.49', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:10'),
(664, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '57.141.16.0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:12'),
(665, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '57.141.16.38', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:21'),
(666, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '57.141.16.26', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:22'),
(667, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '57.141.16.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:27'),
(668, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '57.141.16.5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:33'),
(669, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '57.141.16.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:18:54'),
(670, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '57.141.16.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:24'),
(671, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '57.141.16.107', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:26'),
(672, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '57.141.16.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:29'),
(673, 0, 'Download dokumen hukum: Lampiran Keputusan petunjuk BD', '57.141.16.95', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:34'),
(674, 0, 'Download dokumen hukum: Kemitraan', '57.141.16.38', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:34'),
(675, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '57.141.16.88', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:49'),
(676, 0, 'Download dokumen hukum: Pencitraan', '57.141.16.41', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:19:53'),
(677, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '57.141.16.120', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:06'),
(678, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '57.141.16.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:14'),
(679, 0, 'Download dokumen hukum: Pelayanan', '57.141.16.124', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:24'),
(680, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '57.141.16.42', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:27'),
(681, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '57.141.16.94', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:29'),
(682, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '57.141.16.121', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:29'),
(683, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '57.141.16.126', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:40'),
(684, 0, 'Download dokumen hukum: Penanggulangan Bencana', '57.141.16.44', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:46'),
(685, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '57.141.16.109', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:49'),
(686, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '57.141.16.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:49'),
(687, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '57.141.16.117', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:50'),
(688, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.16.14', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-15 04:20:55'),
(689, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '57.141.16.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:18:14'),
(690, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '57.141.16.15', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:18:21'),
(691, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '57.141.16.57', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:18:27'),
(692, 0, 'Download dokumen hukum: Pencitraan', '57.141.16.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:18:51');
INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `user_agent`, `created_at`) VALUES
(693, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '57.141.16.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:06'),
(694, 0, 'Download dokumen hukum: PO Kode Perilaku', '57.141.16.18', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:15'),
(695, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '57.141.16.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:21'),
(696, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '57.141.16.16', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:29'),
(697, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '57.141.16.48', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:47'),
(698, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '57.141.16.105', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:47'),
(699, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '57.141.16.25', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:47'),
(700, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '57.141.16.58', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:19:53'),
(701, 0, 'Download dokumen hukum: Kemitraan', '57.141.16.107', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:04'),
(702, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '57.141.16.31', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:09'),
(703, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '57.141.16.16', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:10'),
(704, 0, 'Download dokumen hukum: Pelayanan', '57.141.16.44', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:15'),
(705, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '57.141.16.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:23'),
(706, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '57.141.16.94', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:34'),
(707, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '57.141.16.113', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:45'),
(708, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '57.141.16.98', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:20:50'),
(709, 0, 'Download dokumen hukum: AD/ART Palang Merah Indonesia', '57.141.16.19', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:02'),
(710, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '57.141.16.120', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:15'),
(711, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '57.141.16.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:20'),
(712, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '57.141.16.49', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:28'),
(713, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '57.141.16.21', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:31'),
(714, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '57.141.16.119', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:39'),
(715, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '57.141.16.97', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:21:55'),
(716, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '57.141.16.88', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:22:00'),
(717, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '57.141.16.35', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-16 05:22:13'),
(718, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '57.141.16.21', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:12:54'),
(719, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '57.141.16.95', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:13:11'),
(720, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '57.141.16.19', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:13:23'),
(721, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '57.141.16.99', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:13:26'),
(722, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '57.141.16.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:13:39'),
(723, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '57.141.16.16', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:13:43'),
(724, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '57.141.16.46', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:13:47'),
(725, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '57.141.16.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:03'),
(726, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '57.141.16.125', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:04'),
(727, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '57.141.16.37', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:12'),
(728, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '57.141.16.119', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:24'),
(729, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.16.106', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:43'),
(730, 0, 'Download dokumen hukum: Pelayanan', '57.141.16.89', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:50'),
(731, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '57.141.16.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:54'),
(732, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '57.141.16.51', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:14:58'),
(733, 0, 'Download dokumen hukum: Penanggulangan Bencana', '57.141.16.40', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:02'),
(734, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '57.141.16.26', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:03'),
(735, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '57.141.16.11', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:05'),
(736, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '57.141.16.111', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:14'),
(737, 0, 'Download dokumen hukum: Kemitraan', '57.141.16.126', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:19'),
(738, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '57.141.16.90', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:27'),
(739, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '57.141.16.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:45'),
(740, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '57.141.16.12', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:46'),
(741, 0, 'Download dokumen hukum: Pencitraan', '57.141.16.37', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:48'),
(742, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '57.141.16.35', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:51'),
(743, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '57.141.16.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:15:53'),
(744, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '57.141.16.16', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:04'),
(745, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '57.141.16.125', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:05'),
(746, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '57.141.16.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:09'),
(747, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '57.141.16.96', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:26'),
(748, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '57.141.16.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:32'),
(749, 0, 'Download dokumen hukum: PO Kode Perilaku', '57.141.16.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:33'),
(750, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '57.141.16.36', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:49'),
(751, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '57.141.16.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36 Edg/153.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:52'),
(752, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '57.141.16.19', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:16:56'),
(753, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '57.141.16.60', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-17 12:17:02'),
(754, 0, 'Download dokumen hukum: Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.16.90', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:04:48'),
(755, 0, 'Download dokumen hukum: Penanggulangan Bencana', '57.141.16.29', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:05:07'),
(756, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '57.141.16.9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:05:23'),
(757, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '57.141.16.126', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:19'),
(758, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '57.141.16.43', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:26'),
(759, 0, 'Download dokumen hukum: Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '57.141.16.106', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:27'),
(760, 0, 'Download dokumen hukum: Surat Edaran Pedoman CID Pakaian Seragam', '57.141.16.18', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:31'),
(761, 0, 'Download dokumen hukum: Lampiran Keputusan petunjuk BD', '57.141.16.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:42'),
(762, 0, 'Download dokumen hukum: PO Kode Perilaku', '57.141.16.120', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:50'),
(763, 0, 'Download dokumen hukum: Pedoman Surat Menyurat PMI', '57.141.16.2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:51'),
(764, 0, 'Download dokumen hukum: Pedoman CID dan Pakaian Seragam PMI', '57.141.16.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:52'),
(765, 0, 'Download dokumen hukum: Pencitraan', '57.141.16.47', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:57'),
(766, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '57.141.16.32', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:15:59'),
(767, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '57.141.16.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:02'),
(768, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '57.141.16.108', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:06'),
(769, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '57.141.16.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:09'),
(770, 0, 'Download dokumen hukum: Kemitraan', '57.141.16.94', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:12'),
(771, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '57.141.16.52', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:12'),
(772, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '57.141.16.35', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:17'),
(773, 0, 'Download dokumen hukum: Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '57.141.16.56', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:22'),
(774, 0, 'Download dokumen hukum: 092 SKEP Petunjuk Pelaksanaan BD[10835]', '57.141.16.92', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:26'),
(775, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '57.141.16.56', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:27'),
(776, 0, 'Download dokumen hukum: Sertifikat Merek-Kemnkumham', '57.141.16.127', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:32'),
(777, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '57.141.16.44', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:34'),
(778, 0, 'Download dokumen hukum: Pelayanan', '57.141.16.102', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:36'),
(779, 0, 'Download dokumen hukum: Sistem Komando Penanganan Darurat Bencana', '57.141.16.102', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:39'),
(780, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '57.141.16.37', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:41'),
(781, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '57.141.16.40', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:44'),
(782, 0, 'Download dokumen hukum: Penguatan Tata Kelola Keuangan dan Organisasi', '57.141.16.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:48'),
(783, 0, 'Download dokumen hukum: Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '57.141.16.10', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:54'),
(784, 0, 'Download dokumen hukum: Sertifikat Merek PMI', '57.141.16.56', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:16:59'),
(785, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '57.141.16.11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:17:04'),
(786, 0, 'Download dokumen hukum: Kementrian Hukum dan Hak Asasi Manusia', '57.141.16.110', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:17:18'),
(787, 0, 'Download dokumen hukum: Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '57.141.16.40', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 11:17:21'),
(788, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia ', '57.141.16.44', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Edg/156.0.0.0 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:10'),
(789, 0, 'Download dokumen hukum: Kepengurusan Palang Merah Indonesia', '57.141.16.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:12'),
(790, 0, 'Download dokumen hukum: Pedoman Penggunaan Identitas Organisasi PMI', '57.141.16.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:14'),
(791, 0, 'Download dokumen hukum: Palang Merah Indonesia Tingkat Kecamatan', '57.141.16.52', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:17'),
(792, 0, 'Download dokumen hukum: Pencitraan', '57.141.16.47', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:19'),
(793, 0, 'Download dokumen hukum: Peraturan Organisasi Tentang Markas PMI ', '57.141.16.98', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:21'),
(794, 0, 'Download dokumen hukum: Pedoman Surat Menyurat', '57.141.16.55', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:25'),
(795, 0, 'Download dokumen hukum: Pedoman Seragam Palang Merah Indonesia', '57.141.16.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:29'),
(796, 0, 'Download dokumen hukum: Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '57.141.16.3', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:30'),
(797, 0, 'Download dokumen hukum: Kemitraan', '57.141.16.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:31'),
(798, 0, 'Download dokumen hukum: Tata Kelola Keuangan Palang Merah Indonesia', '57.141.16.96', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:34'),
(799, 0, 'Download dokumen hukum: PO Kode Perilaku', '57.141.16.54', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:36'),
(800, 0, 'Download dokumen hukum: SDM &amp; Pengembangannya', '57.141.16.25', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:39'),
(801, 0, 'Download dokumen hukum: Pelayanan', '57.141.16.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:42'),
(802, 0, 'Download dokumen hukum: Piagam Komite Audit Palang Merah Indonesia', '57.141.16.11', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:44'),
(803, 0, 'Download dokumen hukum: Unit Donor Darah Palang Merah Indonesia', '57.141.16.7', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:48'),
(804, 0, 'Download dokumen hukum: Peraturan Kepegawaian', '57.141.16.103', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:49'),
(805, 0, 'Download dokumen hukum: Perencanaan, Pelaporan, dan Evaluasi', '57.141.16.114', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:51'),
(806, 0, 'Download dokumen hukum: Pengurus Pusat Palang Merah Indonesia', '57.141.16.108', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:55'),
(807, 0, 'Download dokumen hukum: Pengelolaan Aset dan Logistik Palang Merah Indonesia', '57.141.16.97', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:25:56'),
(808, 0, 'Download dokumen hukum: Pengelolaan Keuangan Palang Merah Indonesia', '57.141.16.111', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:26:00'),
(809, 0, 'Download dokumen hukum: Pokok-Pokok Kepegawaian', '57.141.16.99', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 (compatible; meta-webindexer/1.1 (+https://developers.facebook.com/docs/sharing/webmasters/crawler))', '2026-12-20 15:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `ebooks`
--

CREATE TABLE `ebooks` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `file_pdf` varchar(255) DEFAULT NULL,
  `access_type` enum('public','internal') DEFAULT 'internal',
  `status` enum('publish','draft') DEFAULT 'publish',
  `total_views` int(11) DEFAULT 0,
  `total_downloads` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ebooks`
--

INSERT INTO `ebooks` (`id`, `category_id`, `title`, `author`, `description`, `cover_image`, `file_pdf`, `access_type`, `status`, `total_views`, `total_downloads`, `created_by`, `created_at`) VALUES
(4, 1, 'Buku Referensi PMER', 'Biro Perencanaan PMI Pusat, Tim ME&R Palang Merah Amerika', 'Buku Referensi PMER\r\nPeerencanaan, Monitoring, Evaluasi, dan Pelaporan', '1780641293_cover.png', '1780641293_ebook.pdf', NULL, 'publish', 0, 0, 6, '2026-06-05 06:34:56'),
(5, 2, 'DAFTAR TILIK PEDOMAN KEAMANAN UNTUK PENUGASAN KOMPONEN PMI', 'Palang Merah Indonesia ', 'DAFTAR TILIK PEDOMAN KEAMANAN UNTUK PENUGASAN KOMPONEN PMI', '1780641706_cover.png', '1780641706_ebook.pdf', 'public', 'publish', 0, 0, 6, '2026-06-05 06:41:47'),
(6, 1, 'TANGGAP TANGKAS TANGGUH MENGHADAPI BENCANA', 'Badan Nasional Penanggulangan Bencana', 'BUKU SAKU TANGGAP TANGKAS TANGGUH MENGHADAPI BENCANA', '1780642086_cover.png', '1780642086_ebook.pdf', 'public', 'publish', 0, 0, 6, '2026-06-05 06:48:07'),
(7, 2, 'PANDUAN PENUGASAN PERSONEL PMI PADA MASA DARURAT', 'Markas Pusat Palang Merah Indonesia', 'Panduan Penugasan Personel PMI pada Masa Darurat', '1780646568_cover.png', '1780646568_ebook.pdf', 'public', 'publish', 0, 0, 6, '2026-06-05 08:02:54'),
(8, 2, 'PEDOMAN PELAPORAN PELAYANAN DARAH NASIONAL', 'Unit Donor Darah Pusat Palang Merah Indonesia', '', '1780646833_cover.png', '1780646833_ebook.pdf', 'public', 'publish', 0, 0, 6, '2026-06-05 08:07:13'),
(9, 2, 'Panduan Perencanaan dan Pelaporan', 'Palang Merah Indonesia ', 'Panduan Perencanaan dan Pelaporan', '1780893028_cover.png', '1780893028_ebook.pdf', 'public', 'publish', 1, 0, 6, '2026-06-08 04:30:29');

-- --------------------------------------------------------

--
-- Table structure for table `ebook_categories`
--

CREATE TABLE `ebook_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ebook_categories`
--

INSERT INTO `ebook_categories` (`id`, `category_name`, `created_at`) VALUES
(1, 'Pertolongan Pertama', '2026-05-15 02:49:32'),
(2, 'Peraturan', '2026-05-21 00:02:27');

-- --------------------------------------------------------

--
-- Table structure for table `legal_categories`
--

CREATE TABLE `legal_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legal_categories`
--

INSERT INTO `legal_categories` (`id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Peraturan Daerah', 'Produk hukum peraturan daerah', '2026-05-13 13:19:12'),
(3, 'AD/ART', 'Anggaran Dasar Anggaran Rumah Tangga', '2026-05-13 13:19:12'),
(4, 'Instruksi Bupati', 'Instruksi kepala daerah', '2026-05-13 13:19:12'),
(5, 'Surat Edaran', 'Surat edaran resmi pemerintah', '2026-05-13 13:19:12'),
(6, 'Peraturan Pemerintah', 'Peraturan pemerintah pusat', '2026-05-13 13:19:12'),
(7, 'Undang-Undang', 'Produk hukum nasional', '2026-05-13 13:19:12'),
(8, 'Keputusan Kepala Dinas', 'Keputusan internal dinas', '2026-05-13 13:19:12'),
(9, 'PO', 'Peraturan Organisasi', '2026-05-13 13:19:12'),
(10, 'MoU / Kerjasama', 'Dokumen kerjasama dan memorandum', '2026-05-13 13:19:12'),
(11, 'SOP', 'Standar operasional prosedur', '2026-05-13 13:19:12'),
(12, 'Dokumen Hukum Lainnya', 'Dokumen hukum umum', '2026-05-13 13:19:12');

-- --------------------------------------------------------

--
-- Table structure for table `legal_documents`
--

CREATE TABLE `legal_documents` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `document_number` varchar(100) DEFAULT NULL,
  `publish_year` varchar(10) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_document` varchar(255) DEFAULT NULL,
  `document_type` varchar(100) DEFAULT NULL,
  `publisher` varchar(150) DEFAULT NULL,
  `status` enum('publish','draft') DEFAULT 'publish',
  `access_type` enum('public','internal') DEFAULT 'public',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `total_views` int(11) DEFAULT 0,
  `total_downloads` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legal_documents`
--

INSERT INTO `legal_documents` (`id`, `category_id`, `title`, `document_number`, `publish_year`, `description`, `file_document`, `document_type`, `publisher`, `status`, `access_type`, `created_by`, `created_at`, `total_views`, `total_downloads`) VALUES
(9, 3, 'AD/ART Palang Merah Indonesia', '2024', '2024', 'Segenap Pengurus Pusat Palang Merah Indonesia (PMI) Se-Indonesia telah\r\nmenetapkan Anggaran Dasar dan Anggaran Rumah Tangga melalui\r\nMusyawarah Nasional (Munas) PMI XXI yang berlangsung pada tanggal 16-\r\n18 Desember 2019 di Jakarta, Tim Perumus yang ditetapkan oleh Pimpinan\r\nMunas PMI XXII Tahun 2024 dengan persetujuan Pengurus Pusat PMI dan\r\nPengurus PMI Provinsi Se-Indonesia telah mengamanatkan untuk tetap\r\nmenggunakan Anggaran Dasar dan Anggaran Rumah Tangga hasil Munas\r\nXXI tersebut.', '1779110563_4087.pdf', 'Peraturan', 'PMI Pusat', 'publish', 'public', 1, '2026-05-18 13:22:48', 23, 12),
(10, 9, 'Pokok-Pokok Kepegawaian', '006/2011', '2026', 'Pokok-Pokok Kepegawaian', '1779246912_5146.pdf', 'Peraturan', 'PMI Pusat', 'publish', 'public', 6, '2026-05-20 03:15:12', 16, 13),
(11, 9, 'Pedoman Surat Menyurat', '2010', '2026', 'Pedoman Surat Menyurat', '1779247278_5409.pdf', 'Peraturan', 'Pengurus Pusat', 'publish', 'public', 6, '2026-05-20 03:21:18', 16, 13),
(12, 8, 'Surat Edaran Pedoman CID Pakaian Seragam', '054/OPEH/11/2024', '2026', 'Surat Edaran Pedoman CID Pakaian Seragam', '1779692076_9414.pdf', 'Keputusan', 'PMI Pusat', 'publish', 'public', 6, '2026-05-25 06:54:36', 14, 9),
(13, 8, 'Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '010/KEP/PP PMI/I/2024', '2026', 'Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia', '1779692441_7750.pdf', 'Keputusan', 'Pengurus Pusat PMI', 'publish', 'public', 6, '2026-05-25 07:00:41', 15, 11),
(14, 9, 'Pedoman Penggunaan Identitas Organisasi PMI', '010/KEP/PP-PMI/I/2024', '2026', 'Pedoman Penggunaan Identitas Organisasi PMI', '1779692978_9563.pdf', 'Pedoman', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-05-25 07:09:40', 14, 11),
(15, 9, 'Pedoman Seragam Palang Merah Indonesia', '011/KEP/PP-PMI/I/2024', '2026', 'Pedoman Seragam Palang Merah Indonesia', '1779693203_6563.pdf', 'Pedoman', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-05-25 07:13:25', 15, 11),
(16, 9, 'PO Kode Perilaku', '0658/ORG/IV/2017', '2026', 'PO Kode Perilaku', '1780637257_9442.pdf', 'Peraturan Organisasi', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:27:37', 17, 10),
(17, 9, 'Pelayanan', '003/PO/PP PMI/I/2011', '2026', 'Pelayanan', '1780637536_8740.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:32:16', 17, 12),
(18, 9, 'SDM &amp; Pengembangannya', '004/PO/PP PMI/I/2011', '2026', 'SDM &amp; Pengembangannya', '1780637735_6779.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:35:35', 16, 10),
(19, 9, 'Tata Kelola Keuangan Palang Merah Indonesia', '005/PO/PP PMI/I/2011', '2026', 'Tata Kelola Keuangan Palang Merah Indonesia', '1780637955_4389.pdf', 'Peraturan ', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:39:15', 17, 11),
(20, 9, 'Perencanaan, Pelaporan, dan Evaluasi', '007/PO/PP PMI/I/2011', '2026', 'Perencanaan, Pelaporan, dan Evaluasi', '1780638160_9129.pdf', 'Peraturan ', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:42:40', 13, 9),
(21, 9, 'Kemitraan', '008/PO/PP PMI/I/2011', '2026', 'Kemitraan', '1780638294_7825.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:44:54', 17, 12),
(22, 9, 'Pencitraan', '009/PO/PP PMI/I/2011', '2026', 'Pencitraan', '1780638458_5643.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:47:38', 17, 12),
(23, 9, 'Pengelolaan Aset dan Logistik Palang Merah Indonesia', '010/PO/PP PMI/II/2011', '2026', 'Pengelolaan Aset dan Logistik Palang Merah Indonesia', '1780638625_3447.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:50:25', 16, 12),
(24, 9, 'Palang Merah Indonesia Tingkat Kecamatan', '011/PO/PP PMI/X/2011', '2026', 'Palang Merah Indonesia Tingkat Kecamatan', '1780638760_8574.pdf', 'Peraturan ', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:52:40', 15, 10),
(25, 9, 'Peraturan Organisasi Tentang Markas PMI ', '001/PO/PP.PMI/IV/2020', '2026', 'Peraturan Organisasi Tentang Markas PMI ', '1780639087_6163.pdf', 'Peraturan ', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 05:58:07', 16, 10),
(26, 9, 'Kepengurusan Palang Merah Indonesia', '002/PO/PP.PMI/V/2020', '2026', 'Kepengurusan Palang Merah Indonesia', '1780639365_8127.pdf', 'Peraturan ', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 06:02:46', 16, 12),
(27, 8, '092 SKEP Petunjuk Pelaksanaan BD[10835]', '092/KEP/PMI-JATENG/II/2022', '2026', '092 SKEP Petunjuk Pelaksanaan BD[10835]', '1780640196_9734.pdf', 'Keputusan', 'Pengurus PMI Provinsi Jawa Tengah', 'publish', 'public', 6, '2026-06-05 06:16:36', 17, 10),
(28, 8, 'Lampiran Keputusan petunjuk BD', '092/KEP/PMI-JATENG/II/2022', '2026', 'Lampiran Keputusan petunjuk BD', '1780640460_5551.pdf', 'Keputusan', 'Pengurus PMI Provinsi Jawa Tengah', 'publish', 'public', 6, '2026-06-05 06:21:00', 21, 7),
(29, 12, 'Kementrian Hukum dan Hak Asasi Manusia', 'AHU.2.UM.01.01-775', '2026', 'Kementrian Hukum dan Hak Asasi Manusia', '1780642824_1245.pdf', 'Keputusan', 'Direktorat Jenderal Administrasi Hukum Umum, Kementrian Hukum  dan HAM RI', 'publish', 'public', 6, '2026-06-05 07:00:24', 16, 11),
(30, 12, 'Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '-', '2026', 'Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia', '1780643089_7683.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-05 07:04:49', 18, 14),
(31, 12, 'Keputusan Presiden Republik Indonesia Serikat', 'No.25 Tahun 1950, dan No.246 Tahun 1963', '2026', 'Keputusan Presiden Republik Indonesia Serikat', '1780643656_3345.pdf', 'Keputusan', 'Presiden Republik Indonesia', 'publish', 'public', 6, '2026-06-05 07:14:18', 16, 12),
(32, 11, 'Pedoman Surat Menyurat PMI', '-', '2026', 'Pedoman Surat Menyurat PMI', '1780889899_9332.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 03:38:19', 15, 9),
(33, 9, 'Pengelolaan Keuangan Palang Merah Indonesia', '01 Tahun 2021', '2026', 'Pengelolaan Keuangan Palang Merah Indonesia', '1780890562_6385.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 03:49:23', 17, 13),
(34, 12, 'Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '18 Tahun 2010', '2026', 'Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana', '1780890985_2089.pdf', 'Peraturan', 'Kepala Badan Nasional Penanggulangan Bencana', 'publish', 'public', 6, '2026-06-08 03:56:25', 16, 11),
(35, 12, 'Sistem Komando Penanganan Darurat Bencana', '03 Tahun 2016', '2026', 'Sistem Komando Penanganan Darurat Bencana', '1780891812_3190.pdf', 'Peraturan', 'Kepala Badan Nasional Penanggulangan Bencana', 'publish', 'public', 6, '2026-06-08 04:10:12', 18, 14),
(36, 11, 'Penguatan Tata Kelola Keuangan dan Organisasi', '27 Mei 2025', '2026', 'Penguatan Tata Kelola Keuangan dan Organisasi', '1780894487_8902.pdf', 'Keputusan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 04:54:47', 18, 13),
(37, 9, 'Piagam Komite Audit Palang Merah Indonesia', '01  /PO.PMI/IV/2025', '2026', 'Piagam Komite Audit Palang Merah Indonesia', '1780895835_8546.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 05:17:15', 17, 11),
(38, 9, 'Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '002/PO/PP PMI/ V /2024', '2026', 'Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia', '1780896293_9633.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 05:24:54', 15, 14),
(39, 9, 'Pengelolaan Keuangan Palang Merah Indonesia ', '01 Tahun 2021', '2026', 'Pengelolaan Keuangan Palang Merah Indonesia ', '1780897122_3495.pdf', 'Peraturan ', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 05:38:43', 16, 12),
(40, 9, 'Pengurus Pusat Palang Merah Indonesia', '004/PO/PP PMI/V /2024', '2026', 'Pengurus Pusat Palang Merah Indonesia', '1780897693_9829.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 05:48:14', 18, 12),
(41, 9, 'Unit Donor Darah Palang Merah Indonesia', '03 /PO/PP.PMI/X/2025', '2026', 'Unit Donor Darah Palang Merah Indonesia', '1780897969_5580.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 05:52:51', 18, 12),
(42, 6, 'Peraturan Pemerintah Undang-Undang', '7 Tahun 2019', '2026', 'Peraturan Pemerintah Undang-Undang', '1780898374_6474.pdf', 'Peraturan', 'Kementrian Sekretaris Negara Republik Indonesia', 'publish', 'public', 6, '2026-06-08 05:59:36', 15, 10),
(43, 6, 'Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '7 Tahun 2019', '2026', 'Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '1780898802_9193.pdf', 'Peraturan', 'Kementrian Sekretaris Negara Republik Indonesia', 'publish', 'public', 6, '2026-06-08 06:06:45', 17, 11),
(44, 6, 'Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '63 Tahun 2016', '2026', 'Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi', '1780899183_6148.pdf', 'Peraturan', 'Menteri Riset, Teknologi, dan Pendidikan Tinggi Republik Indonesia', 'publish', 'public', 6, '2026-06-08 06:13:03', 16, 11),
(45, 7, 'Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '0614/Org/IV/2018', '2026', 'Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan ', '1780899352_7756.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 06:15:52', 16, 9),
(46, 12, 'Sertifikat Merek PMI', '-', '2026', 'Sertifikat Merek PMI', '1780899677_3728.pdf', 'Keputusan', 'Menteri Hukum dan HAM ', 'publish', 'public', 6, '2026-06-08 06:21:17', 20, 14),
(47, 12, 'Sertifikat Merek-Kemnkumham', '-', '2026', 'Sertifikat Merek-Kemnkumham', '1780899877_2370.pdf', 'Keputusan', 'Menteri Hukum dan HAM ', 'publish', 'public', 6, '2026-06-08 06:24:37', 21, 14),
(48, 9, 'Peraturan Kepegawaian', '020 A/KEP/PP.PMI/I/2014', '2026', 'Peraturan Kepegawaian Markas Pusat Palang Merah Indonesia', '1780900117_9537.pdf', 'Peraturan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 06:28:37', 19, 11),
(49, 5, 'Pedoman CID dan Pakaian Seragam PMI', '054/OPEH/II/2024', '2026', 'Pedoman Penggunaan Identitas Organisasi (Corporate Identity) dan Pakaian Seragam PMI.', '1780900325_8234.pdf', 'Keputusan', 'Pengurus Pusat Palang Merah Indonesia', 'publish', 'public', 6, '2026-06-08 06:32:05', 14, 8),
(50, 7, 'Penanggulangan Bencana', '24 Tahun 2007', '2026', 'Penanggulangan Bencana', '1780900651_5052.pdf', 'Keputusan', 'Presiden Republik Indonesia', 'publish', 'public', 6, '2026-06-08 06:37:31', 18, 11);

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `menu_link` varchar(200) NOT NULL,
  `menu_icon` varchar(100) DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `urutan` int(11) DEFAULT 0,
  `is_active` enum('yes','no') DEFAULT 'yes',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `menu_name`, `menu_link`, `menu_icon`, `parent_id`, `urutan`, `is_active`, `created_at`) VALUES
(1, 'Dashboard', 'dashboard', 'fas fa-home', 0, 0, 'yes', '2026-05-13 11:32:33'),
(2, 'Users', 'user', 'fas fa-users', 4, 1, 'yes', '2026-05-13 11:32:33'),
(4, 'Settings', 'settings', 'fas fa-cog', 0, 11, 'yes', '2026-05-13 11:32:33'),
(13, 'Management Menu', 'menu', 'fas fa-users', 4, 2, 'yes', '2026-05-13 22:34:46'),
(14, 'Role Management', 'roles', 'fas fa-user-shield', 0, 13, 'yes', '2026-05-13 22:34:46'),
(15, 'Kelola Dokumens', 'documents', 'fas fa-book', 0, 3, 'yes', '2026-05-13 22:34:46'),
(17, 'Activity Logs', 'activitylogs', 'fas fa-history', 0, 13, 'yes', '2026-05-13 22:34:46'),
(22, 'Reports', 'reports', 'fas fa-chart-bar', 0, 12, 'yes', '2026-05-13 22:34:46'),
(26, 'RBAC Access', 'role', 'fas fa-user-lock', 4, 2, 'yes', '2026-05-13 23:41:21'),
(29, 'Kategori Dokumens', 'category', 'fa-solid fa-list-check', 0, 1, 'yes', '2026-05-14 13:16:07'),
(30, 'Dokumens', 'managementdokument', 'fa-solid fa-book', 0, 5, 'yes', '2026-05-14 15:40:18'),
(31, 'Management Ebook', 'ebook', 'fas fa-book-open', 4, 7, 'yes', '2026-05-15 02:41:59'),
(32, 'Ebooks', 'ebook', 'fa-solid fa-book', 0, 6, 'yes', '2026-05-15 02:48:00'),
(33, 'Management Ebook', 'managementebook', 'fas fa-book-open', 4, 8, 'yes', '2026-05-15 03:22:28'),
(34, 'Kelola Ebook', 'managementebook', 'fa-solid fa-file-pdf', 0, 4, 'yes', '2026-05-15 03:28:37'),
(35, 'Kategori Ebooks', 'ebookcategory', 'fa-solid fa-list-check', 0, 2, 'yes', '2026-05-15 11:20:47');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `role_target` varchar(50) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `role_target`, `title`, `message`, `link`, `type`, `is_read`, `created_at`) VALUES
(1, NULL, 'admin', 'User Baru', 'Zuwana Fatimah Dewi baru saja mendaftar', 'user', 'user', 1, '2026-05-17 13:30:12'),
(2, NULL, 'superadmin', 'User Baru', 'Zuwana Fatimah Dewi baru saja mendaftar', 'user', 'user', 1, '2026-05-17 13:30:12'),
(3, NULL, 'admin', 'User Baru', 'Aura Naylus Sava baru saja mendaftar', 'user', 'user', 1, '2026-05-17 13:34:20'),
(4, NULL, 'superadmin', 'User Baru', 'Aura Naylus Sava baru saja mendaftar', 'user', 'user', 1, '2026-05-17 13:34:20'),
(5, NULL, 'user', 'Dokumen Baru', 'AD/ART telah dipublish', 'managementdokument/3', 'document', 1, '2026-05-18 02:47:44'),
(6, NULL, 'user', 'Dokumen Baru', 'AD/ART telah dipublish', 'managementdokument/4', 'document', 1, '2026-05-18 02:51:56'),
(7, NULL, 'user', 'Dokumen Baru', 'AD/ART telah dipublish', 'managementdokument/5', 'document', 1, '2026-05-18 03:43:20'),
(12, NULL, 'user', 'Dokumen Baru', 'AD/ART Palang Merah Indonesia telah dipublish', 'managementdokument/9', 'managementdokument', 1, '2026-05-18 13:22:48'),
(13, NULL, 'user', 'Dokumen Baru', 'Pokok-Pokok Kepegawaian telah dipublish', 'managementdokument/10', 'managementdokument', 0, '2026-05-20 03:15:12'),
(14, NULL, 'user', 'Dokumen Baru', 'Pedoman Surat Menyurat telah dipublish', 'managementdokument/11', 'managementdokument', 0, '2026-05-20 03:21:18'),
(15, NULL, 'user', 'Ebook Baru', 'AD/ART Palang Merah Indonesia telah dipublish', 'ebook/3', 'ebook', 0, '2026-05-21 00:01:51'),
(16, NULL, 'user', 'Dokumen Baru', 'Surat Edaran Pedoman CID Pakaian Seragam telah dipublish', 'managementdokument/12', 'managementdokument', 0, '2026-05-25 06:54:36'),
(17, NULL, 'user', 'Dokumen Baru', 'Pedoman Penggunaan Identitas Organisasi Palang Merah Indonesia telah dipublish', 'managementdokument/13', 'managementdokument', 0, '2026-05-25 07:00:41'),
(18, NULL, 'user', 'Dokumen Baru', 'Pedoman Penggunaan Identitas Organisasi PMI telah dipublish', 'managementdokument/14', 'managementdokument', 0, '2026-05-25 07:09:40'),
(19, NULL, 'user', 'Dokumen Baru', 'Pedoman Seragam Palang Merah Indonesia telah dipublish', 'managementdokument/15', 'managementdokument', 0, '2026-05-25 07:13:25'),
(20, NULL, 'user', 'Dokumen Baru', 'PO Kode Perilaku telah dipublish', 'managementdokument/16', 'managementdokument', 0, '2026-06-05 05:27:37'),
(21, NULL, 'user', 'Dokumen Baru', 'Pelayanan telah dipublish', 'managementdokument/17', 'managementdokument', 0, '2026-06-05 05:32:16'),
(22, NULL, 'user', 'Dokumen Baru', 'SDM &amp; Pengembangannya telah dipublish', 'managementdokument/18', 'managementdokument', 0, '2026-06-05 05:35:35'),
(23, NULL, 'user', 'Dokumen Baru', 'Tata Kelola Keuangan Palang Merah Indonesia telah dipublish', 'managementdokument/19', 'managementdokument', 0, '2026-06-05 05:39:15'),
(24, NULL, 'user', 'Dokumen Baru', 'Perencanaan, Pelaporan, dan Evaluasi telah dipublish', 'managementdokument/20', 'managementdokument', 0, '2026-06-05 05:42:40'),
(25, NULL, 'user', 'Dokumen Baru', 'Kemitraan telah dipublish', 'managementdokument/21', 'managementdokument', 0, '2026-06-05 05:44:54'),
(26, NULL, 'user', 'Dokumen Baru', 'Pencitraan telah dipublish', 'managementdokument/22', 'managementdokument', 0, '2026-06-05 05:47:38'),
(27, NULL, 'user', 'Dokumen Baru', 'Pengelolaan Aset dan Logistik Palang Merah Indonesia telah dipublish', 'managementdokument/23', 'managementdokument', 0, '2026-06-05 05:50:25'),
(28, NULL, 'user', 'Dokumen Baru', 'Palang Merah Indonesia Tingkat Kecamatan telah dipublish', 'managementdokument/24', 'managementdokument', 0, '2026-06-05 05:52:40'),
(29, NULL, 'user', 'Dokumen Baru', 'Peraturan Organisasi Tentang Markas PMI  telah dipublish', 'managementdokument/25', 'managementdokument', 0, '2026-06-05 05:58:07'),
(30, NULL, 'user', 'Dokumen Baru', 'Kepengurusan Palang Merah Indonesia telah dipublish', 'managementdokument/26', 'managementdokument', 0, '2026-06-05 06:02:46'),
(31, NULL, 'user', 'Dokumen Baru', '092 SKEP Petunjuk Pelaksanaan BD[10835] telah dipublish', 'managementdokument/27', 'managementdokument', 0, '2026-06-05 06:16:36'),
(32, NULL, 'user', 'Dokumen Baru', 'Lampiran Keputusan petunjuk BD telah dipublish', 'managementdokument/28', 'managementdokument', 0, '2026-06-05 06:21:00'),
(33, NULL, 'user', 'Ebook Baru', 'Buku Referensi PMER telah dipublish', 'ebook/detail/4', 'ebook', 0, '2026-06-05 06:34:56'),
(34, NULL, 'user', 'Ebook Baru', 'Buku Referensi PMER telah dipublish', 'ebook/4', 'ebook', 0, '2026-06-05 06:35:58'),
(35, NULL, 'user', 'Ebook Baru', 'DAFTAR TILIK PEDOMAN KEAMANAN UNTUK PENUGASAN KOMPONEN PMI telah dipublish', 'ebook/detail/5', 'ebook', 0, '2026-06-05 06:41:47'),
(36, NULL, 'user', 'Ebook Baru', 'TANGGAP TANGKAS TANGGUH MENGHADAPI BENCANA telah dipublish', 'ebook/detail/6', 'ebook', 0, '2026-06-05 06:48:07'),
(37, NULL, 'user', 'Dokumen Baru', 'Kementrian Hukum dan Hak Asasi Manusia telah dipublish', 'managementdokument/29', 'managementdokument', 0, '2026-06-05 07:00:24'),
(38, NULL, 'user', 'Dokumen Baru', 'Juknis Pemberian Tanda Penghargaan Palang Merah Indonesia telah dipublish', 'managementdokument/30', 'managementdokument', 0, '2026-06-05 07:04:49'),
(39, NULL, 'user', 'Dokumen Baru', 'Keputusan Presiden Republik Indonesia Serikat telah dipublish', 'managementdokument/31', 'managementdokument', 0, '2026-06-05 07:14:18'),
(40, NULL, 'user', 'Ebook Baru', 'PANDUAN PENUGASAN PERSONEL PMI PADA MASA DARURAT telah dipublish', 'ebook/detail/7', 'ebook', 0, '2026-06-05 08:02:54'),
(41, NULL, 'user', 'Ebook Baru', 'PEDOMAN PELAPORAN PELAYANAN DARAH NASIONAL telah dipublish', 'ebook/detail/8', 'ebook', 0, '2026-06-05 08:07:13'),
(42, NULL, 'user', 'Dokumen Baru', 'Pedoman Surat Menyurat PMI telah dipublish', 'managementdokument/32', 'managementdokument', 0, '2026-06-08 03:38:19'),
(43, NULL, 'user', 'Dokumen Baru', 'Pengelolaan Keuangan Palang Merah Indonesia telah dipublish', 'managementdokument/33', 'managementdokument', 0, '2026-06-08 03:49:23'),
(44, NULL, 'user', 'Dokumen Baru', 'Pedoman Distribusi Bantuan Logistik dan Peralatan Penanggulangan Bencana telah dipublish', 'managementdokument/34', 'managementdokument', 0, '2026-06-08 03:56:25'),
(45, NULL, 'user', 'Dokumen Baru', 'Sistem Komando Penanganan Daarurat Bencana telah dipublish', 'managementdokument/35', 'managementdokument', 0, '2026-06-08 04:10:12'),
(46, NULL, 'user', 'Ebook Baru', 'Panduan Perencanaan dan Pelaporan telah dipublish', 'ebook/detail/9', 'ebook', 0, '2026-06-08 04:30:29'),
(47, NULL, 'user', 'Dokumen Baru', 'Penguatan Tata Kelola Keuangan dan Organisasi telah dipublish', 'managementdokument/36', 'managementdokument', 0, '2026-06-08 04:54:47'),
(48, NULL, 'user', 'Dokumen Baru', 'Piagam Komite Audit Palang Merah Indonesia telah dipublish', 'managementdokument/37', 'managementdokument', 0, '2026-06-08 05:17:15'),
(49, NULL, 'user', 'Dokumen Baru', 'Lembaga Pengembangan Pusat Air, Sanitasi, dan Lingkungan Palang Merah Indonesia telah dipublish', 'managementdokument/38', 'managementdokument', 0, '2026-06-08 05:24:54'),
(50, NULL, 'user', 'Dokumen Baru', 'Pengelolaan Keuangan Palang Merah Indonesia  telah dipublish', 'managementdokument/39', 'managementdokument', 0, '2026-06-08 05:38:43'),
(51, NULL, 'user', 'Dokumen Baru', 'Pengurus Pusat Palang Merah Indonesia telah dipublish', 'managementdokument/40', 'managementdokument', 0, '2026-06-08 05:48:14'),
(52, NULL, 'user', 'Dokumen Baru', 'Unit Donor Darah Palang Merah Indonesia telah dipublish', 'managementdokument/41', 'managementdokument', 0, '2026-06-08 05:52:51'),
(53, NULL, 'user', 'Dokumen Baru', 'Peraturan Pemerintah Undang-Undang telah dipublish', 'managementdokument/42', 'managementdokument', 0, '2026-06-08 05:59:36'),
(54, NULL, 'user', 'Dokumen Baru', 'Peraturan Pelaksanaan Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan  telah dipublish', 'managementdokument/43', 'managementdokument', 0, '2026-06-08 06:06:45'),
(55, NULL, 'user', 'Dokumen Baru', 'Gelar dan Tata Cara Penulisan Gelar di Perguruan Tinggi telah dipublish', 'managementdokument/44', 'managementdokument', 0, '2026-06-08 06:13:03'),
(56, NULL, 'user', 'Dokumen Baru', 'Undang-Undang Nomor 1 Tahun 2018 Tentang Kepalangmerahan  telah dipublish', 'managementdokument/45', 'managementdokument', 0, '2026-06-08 06:15:52'),
(57, NULL, 'user', 'Dokumen Baru', 'Sertifikat Merek PMI telah dipublish', 'managementdokument/46', 'managementdokument', 0, '2026-06-08 06:21:17'),
(58, NULL, 'user', 'Dokumen Baru', 'Sertifikat Merek-Kemnkumham telah dipublish', 'managementdokument/47', 'managementdokument', 0, '2026-06-08 06:24:37'),
(59, NULL, 'user', 'Dokumen Baru', 'Peraturan Kepegawaian telah dipublish', 'managementdokument/48', 'managementdokument', 0, '2026-06-08 06:28:37'),
(60, NULL, 'user', 'Dokumen Baru', 'Pedoman CID dan Pakaian Seragam PMI telah dipublish', 'managementdokument/49', 'managementdokument', 0, '2026-06-08 06:32:05'),
(61, NULL, 'user', 'Dokumen Baru', 'Penanggulangan Bencana telah dipublish', 'managementdokument/50', 'managementdokument', 0, '2026-06-08 06:37:31');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `otp_code` varchar(10) NOT NULL,
  `expired_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `otp_code`, `expired_at`, `created_at`) VALUES
(2, 'danangpriyono1978@gmail.com', '372672', '2026-05-16 10:14:47', '2026-05-16 02:59:47'),
(3, 'danang_ap@pmi.or.id', '509985', '2026-05-16 10:21:43', '2026-05-16 03:06:43');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'superadmin'),
(2, 'admin'),
(3, 'operator'),
(4, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `role_menu_access`
--

CREATE TABLE `role_menu_access` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_menu_access`
--

INSERT INTO `role_menu_access` (`id`, `role_id`, `menu_id`, `created_at`) VALUES
(50, 1, 1, '2026-05-14 12:47:31'),
(51, 1, 21, '2026-05-14 12:47:31'),
(52, 1, 4, '2026-05-14 12:47:31'),
(53, 1, 15, '2026-05-14 12:47:31'),
(54, 1, 17, '2026-05-14 12:47:31'),
(55, 1, 2, '2026-05-14 12:47:31'),
(56, 1, 26, '2026-05-14 12:47:31'),
(57, 1, 13, '2026-05-14 12:47:31'),
(58, 1, 28, '2026-05-14 12:54:00'),
(59, 1, 29, '2026-05-14 13:16:07'),
(60, 1, 30, '2026-05-14 15:40:18'),
(63, 1, 32, '2026-05-15 02:48:00'),
(64, 1, 34, '2026-05-15 03:28:37'),
(65, 4, 1, '2026-05-15 11:04:40'),
(66, 4, 30, '2026-05-15 11:04:40'),
(67, 4, 32, '2026-05-15 11:04:40'),
(71, 1, 35, '2026-05-15 11:20:47'),
(72, 2, 1, '2026-05-17 12:46:30'),
(73, 2, 29, '2026-05-17 12:46:30'),
(74, 2, 34, '2026-05-17 12:46:30'),
(75, 2, 30, '2026-05-17 12:46:30'),
(76, 2, 35, '2026-05-17 12:46:30'),
(77, 2, 32, '2026-05-17 12:46:30'),
(78, 2, 15, '2026-05-17 12:46:30'),
(79, 2, 17, '2026-05-17 12:46:30'),
(80, 2, 2, '2026-05-17 12:46:30'),
(81, 3, 29, '2026-05-17 16:01:24'),
(82, 3, 35, '2026-05-17 16:01:24'),
(83, 3, 15, '2026-05-17 16:01:24'),
(84, 3, 34, '2026-05-17 16:01:24'),
(85, 3, 30, '2026-05-17 16:01:24'),
(86, 3, 32, '2026-05-17 16:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(255) DEFAULT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'app_name', 'E-Library'),
(2, 'app_logo', 'logo.png'),
(3, 'app_favicon', 'favicon.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT 'default.png',
  `status` enum('active','inactive') DEFAULT 'inactive',
  `remember_token` varchar(255) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `fullname`, `username`, `email`, `password`, `photo`, `status`, `remember_token`, `last_login`, `created_at`) VALUES
(1, 1, 'Banq Toyib', 'admin', 'danangpriyono1978s@gmail.com', '$2y$10$sNaAa98d7fkDJDK6NDDvKeVNWrWs2G/BVYoAN5RtMqk8IIsktmw2y', '1779021811.jpg', 'active', NULL, '2026-11-03 08:41:20', '2026-05-13 11:21:08'),
(2, 4, 'INDRAWATI', 'user', 'ahmad_zahid@pmi.or.id', '$2y$10$w9xQn0Wn9IH1T6AusSLvkOpYPeidYmS.vn8qTdv7HMfGJJwWOOvSS', '1778886168.jpeg', 'active', NULL, '2026-05-18 20:24:49', '2026-05-14 15:56:31'),
(3, 4, 'Shakila', 'shakila', 'danangpriyono1978@gmail.com', '$2y$10$08TjSJLNk0o85FxwPreq2.S14Wb0UMLENSPaLXkKg/whOI4l26w4y', 'default.png', 'active', NULL, '2026-05-16 09:57:56', '2026-05-16 00:43:40'),
(4, 4, 'Salsa', 'salsa', 'danang_ap@pmi.or.id', '$2y$10$KX1qh9dClPDvjHWJ81eqHekXzkOJMBbMJY1qtHqIhIfXgxOITy.Wi', 'default.png', 'active', NULL, NULL, '2026-05-16 03:06:11'),
(5, 4, 'M. Nashir Jamaludin', 'Munaja', 'nashir_jamaludin@pmi.or.id', '$2y$10$.G/tXobBTgyaQhXGhB6BH.cAsojhzOR5IYRZrzu01U1Dr3/E3b0vG', 'default.png', 'active', NULL, NULL, '2026-05-17 10:17:41'),
(6, 3, 'Zuwana Fatimah Dewi', 'zuwana123', 'zuwanadewi@gmail.com', '$2y$10$iIc85d5zJXHZPCxOGIp7.OdXQP8uW7z9P8xypINtFBSABAwfC5Zsu', '1779071649.jpg', 'active', NULL, '2026-06-08 10:27:12', '2026-05-17 13:30:12'),
(7, 3, 'Aura Naylus Sava', 'naylussava', 'auranaylussava27@gmail.com', '$2y$10$9oKf.FVpfHj///IgUt7xVesrEw1EhxBYh.x1glmQVwyVYL9YUAinq', '1779071654.jpg', 'active', NULL, '2026-06-05 12:15:46', '2026-05-17 13:34:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ebooks`
--
ALTER TABLE `ebooks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ebook_categories`
--
ALTER TABLE `ebook_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `legal_categories`
--
ALTER TABLE `legal_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `legal_documents`
--
ALTER TABLE `legal_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_menu_access`
--
ALTER TABLE `role_menu_access`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=810;

--
-- AUTO_INCREMENT for table `ebooks`
--
ALTER TABLE `ebooks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ebook_categories`
--
ALTER TABLE `ebook_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `legal_categories`
--
ALTER TABLE `legal_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `legal_documents`
--
ALTER TABLE `legal_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role_menu_access`
--
ALTER TABLE `role_menu_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
