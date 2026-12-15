-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 05:48 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lfs_exam`
--

-- --------------------------------------------------------

--
-- Table structure for table `exam01_names`
--

CREATE TABLE `exam01_names` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_month` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam01_names`
--

INSERT INTO `exam01_names` (`id`, `name`, `description`, `exam_month`, `exam_year`, `order_index`, `is_optional`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'First Term Exam', 'First terminal examination', NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'Mid Term Exam', 'Mid terminal examination', NULL, NULL, 2, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(3, 'Third Term Exam', 'Third terminal examination', NULL, NULL, 3, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `exam02_types`
--

CREATE TABLE `exam02_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam02_types`
--

INSERT INTO `exam02_types` (`id`, `name`, `description`, `order_index`, `is_optional`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'Summative', 'Summative examination', 1, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'Formative', 'Formative examination', 2, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `exam03_parts`
--

CREATE TABLE `exam03_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam03_parts`
--

INSERT INTO `exam03_parts` (`id`, `name`, `description`, `order_index`, `is_optional`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'P1', 'First part of exam', 1, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'P2', 'Second part of exam', 2, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `exam04_modes`
--

CREATE TABLE `exam04_modes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam04_modes`
--

INSERT INTO `exam04_modes` (`id`, `name`, `description`, `order_index`, `is_optional`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'Written', 'Written exam mode', 1, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'Oral', 'Oral exam mode', 2, 0, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `exam05_details`
--

CREATE TABLE `exam05_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `myclass_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_name_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_type_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_part_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_mode_id` int(10) UNSIGNED DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam05_details`
--

INSERT INTO `exam05_details` (`id`, `name`, `description`, `myclass_id`, `exam_name_id`, `exam_type_id`, `exam_part_id`, `exam_mode_id`, `order_index`, `is_optional`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, '', '', 1, 1, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:55:11', '2026-12-14 06:55:11'),
(2, '', '', 1, 1, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:55:11', '2026-12-14 06:55:11'),
(3, '', '', 1, 2, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:55:11', '2026-12-14 06:55:11'),
(4, '', '', 1, 2, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:55:11', '2026-12-14 06:55:11'),
(5, '', '', 1, 3, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:55:11', '2026-12-14 06:55:11'),
(6, '', '', 1, 3, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:55:11', '2026-12-14 06:55:11'),
(7, '', '', 2, 1, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:07', '2026-12-14 06:57:07'),
(8, '', '', 2, 1, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:07', '2026-12-14 06:57:07'),
(9, '', '', 2, 2, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:07', '2026-12-14 06:57:07'),
(10, '', '', 2, 2, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:07', '2026-12-14 06:57:07'),
(11, '', '', 2, 3, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:07', '2026-12-14 06:57:07'),
(12, '', '', 2, 3, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:07', '2026-12-14 06:57:07'),
(13, '', '', 3, 1, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:11', '2026-12-14 06:57:11'),
(14, '', '', 3, 1, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:11', '2026-12-14 06:57:11'),
(15, '', '', 3, 2, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:11', '2026-12-14 06:57:11'),
(16, '', '', 3, 2, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:11', '2026-12-14 06:57:11'),
(17, '', '', 3, 3, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:11', '2026-12-14 06:57:11'),
(18, '', '', 3, 3, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:11', '2026-12-14 06:57:11'),
(19, '', '', 4, 1, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:14', '2026-12-14 06:57:14'),
(20, '', '', 4, 1, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:14', '2026-12-14 06:57:14'),
(21, '', '', 4, 2, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:14', '2026-12-14 06:57:14'),
(22, '', '', 4, 2, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:14', '2026-12-14 06:57:14'),
(23, '', '', 4, 3, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:14', '2026-12-14 06:57:14'),
(24, '', '', 4, 3, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:14', '2026-12-14 06:57:14'),
(25, '', '', 5, 1, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:16', '2026-12-14 06:57:16'),
(26, '', '', 5, 1, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:16', '2026-12-14 06:57:16'),
(27, '', '', 5, 2, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:16', '2026-12-14 06:57:16'),
(28, '', '', 5, 2, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:16', '2026-12-14 06:57:16'),
(29, '', '', 5, 3, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:16', '2026-12-14 06:57:16'),
(30, '', '', 5, 3, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:16', '2026-12-14 06:57:16'),
(31, '', '', 6, 1, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:18', '2026-12-14 06:57:18'),
(32, '', '', 6, 1, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:18', '2026-12-14 06:57:18'),
(33, '', '', 6, 2, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:18', '2026-12-14 06:57:18'),
(34, '', '', 6, 2, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:18', '2026-12-14 06:57:18'),
(35, '', '', 6, 3, 1, 1, 1, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:18', '2026-12-14 06:57:18'),
(36, '', '', 6, 3, 1, 2, 2, 0, 0, 1, NULL, NULL, NULL, 1, 0, '', '', '2026-12-14 06:57:18', '2026-12-14 06:57:18');

-- --------------------------------------------------------

--
-- Table structure for table `exam06_class_subjects`
--

CREATE TABLE `exam06_class_subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_detail_id` int(10) UNSIGNED DEFAULT NULL,
  `myclass_id` int(10) UNSIGNED DEFAULT NULL,
  `myclass_section_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject_id` int(10) UNSIGNED DEFAULT NULL,
  `full_marks` int(10) UNSIGNED DEFAULT NULL,
  `pass_marks` int(10) UNSIGNED DEFAULT NULL,
  `time_in_minutes` int(10) UNSIGNED DEFAULT NULL,
  `is_additional` tinyint(1) DEFAULT 0,
  `is_combined` tinyint(1) DEFAULT 0,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `exam_weightage` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam06_class_subjects`
--

INSERT INTO `exam06_class_subjects` (`id`, `name`, `description`, `exam_detail_id`, `myclass_id`, `myclass_section_id`, `subject_id`, `full_marks`, `pass_marks`, `time_in_minutes`, `is_additional`, `is_combined`, `order_index`, `is_optional`, `exam_weightage`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'Physical Education - ', 'Mapping for Physical Education', 1, 1, NULL, 9, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(2, 'Physical Education - ', 'Mapping for Physical Education', 2, 1, NULL, 9, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(3, 'Physical Education - ', 'Mapping for Physical Education', 3, 1, NULL, 9, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(4, 'Physical Education - ', 'Mapping for Physical Education', 4, 1, NULL, 9, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(5, 'Physical Education - ', 'Mapping for Physical Education', 5, 1, NULL, 9, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(6, 'Physical Education - ', 'Mapping for Physical Education', 6, 1, NULL, 9, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(7, 'Drawing - ', 'Mapping for Drawing', 1, 1, NULL, 10, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(8, 'Drawing - ', 'Mapping for Drawing', 2, 1, NULL, 10, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(9, 'Drawing - ', 'Mapping for Drawing', 3, 1, NULL, 10, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(10, 'Drawing - ', 'Mapping for Drawing', 4, 1, NULL, 10, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(11, 'Drawing - ', 'Mapping for Drawing', 5, 1, NULL, 10, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(12, 'Drawing - ', 'Mapping for Drawing', 6, 1, NULL, 10, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(13, 'Bengali - ', 'Mapping for Bengali', 1, 1, NULL, 1, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(14, 'Bengali - ', 'Mapping for Bengali', 2, 1, NULL, 1, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(15, 'Bengali - ', 'Mapping for Bengali', 3, 1, NULL, 1, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(16, 'Bengali - ', 'Mapping for Bengali', 4, 1, NULL, 1, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(17, 'Bengali - ', 'Mapping for Bengali', 5, 1, NULL, 1, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(18, 'Bengali - ', 'Mapping for Bengali', 6, 1, NULL, 1, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(19, 'English - ', 'Mapping for English', 1, 1, NULL, 2, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(20, 'English - ', 'Mapping for English', 2, 1, NULL, 2, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(21, 'English - ', 'Mapping for English', 3, 1, NULL, 2, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(22, 'English - ', 'Mapping for English', 4, 1, NULL, 2, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(23, 'English - ', 'Mapping for English', 5, 1, NULL, 2, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(24, 'English - ', 'Mapping for English', 6, 1, NULL, 2, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(25, 'Mathematics - ', 'Mapping for Mathematics', 1, 1, NULL, 3, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(26, 'Mathematics - ', 'Mapping for Mathematics', 2, 1, NULL, 3, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(27, 'Mathematics - ', 'Mapping for Mathematics', 3, 1, NULL, 3, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(28, 'Mathematics - ', 'Mapping for Mathematics', 4, 1, NULL, 3, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(29, 'Mathematics - ', 'Mapping for Mathematics', 5, 1, NULL, 3, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(30, 'Mathematics - ', 'Mapping for Mathematics', 6, 1, NULL, 3, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 06:59:57', '2026-12-14 06:59:57'),
(31, 'Physical Education - ', 'Mapping for Physical Education', 7, 2, NULL, 9, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(32, 'Physical Education - ', 'Mapping for Physical Education', 8, 2, NULL, 9, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(33, 'Physical Education - ', 'Mapping for Physical Education', 9, 2, NULL, 9, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(34, 'Physical Education - ', 'Mapping for Physical Education', 10, 2, NULL, 9, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(35, 'Physical Education - ', 'Mapping for Physical Education', 11, 2, NULL, 9, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(36, 'Physical Education - ', 'Mapping for Physical Education', 12, 2, NULL, 9, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(37, 'Drawing - ', 'Mapping for Drawing', 7, 2, NULL, 10, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(38, 'Drawing - ', 'Mapping for Drawing', 8, 2, NULL, 10, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(39, 'Drawing - ', 'Mapping for Drawing', 9, 2, NULL, 10, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(40, 'Drawing - ', 'Mapping for Drawing', 10, 2, NULL, 10, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(41, 'Drawing - ', 'Mapping for Drawing', 11, 2, NULL, 10, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(42, 'Drawing - ', 'Mapping for Drawing', 12, 2, NULL, 10, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(43, 'English - ', 'Mapping for English', 7, 2, NULL, 2, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(44, 'English - ', 'Mapping for English', 8, 2, NULL, 2, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(45, 'English - ', 'Mapping for English', 9, 2, NULL, 2, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(46, 'English - ', 'Mapping for English', 10, 2, NULL, 2, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(47, 'English - ', 'Mapping for English', 11, 2, NULL, 2, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(48, 'English - ', 'Mapping for English', 12, 2, NULL, 2, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(49, 'Mathematics - ', 'Mapping for Mathematics', 7, 2, NULL, 3, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(50, 'Mathematics - ', 'Mapping for Mathematics', 8, 2, NULL, 3, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(51, 'Mathematics - ', 'Mapping for Mathematics', 9, 2, NULL, 3, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(52, 'Mathematics - ', 'Mapping for Mathematics', 10, 2, NULL, 3, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(53, 'Mathematics - ', 'Mapping for Mathematics', 11, 2, NULL, 3, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(54, 'Mathematics - ', 'Mapping for Mathematics', 12, 2, NULL, 3, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(55, 'General Knowledge - ', 'Mapping for General Knowledge', 7, 2, NULL, 4, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(56, 'General Knowledge - ', 'Mapping for General Knowledge', 8, 2, NULL, 4, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(57, 'General Knowledge - ', 'Mapping for General Knowledge', 9, 2, NULL, 4, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(58, 'General Knowledge - ', 'Mapping for General Knowledge', 10, 2, NULL, 4, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(59, 'General Knowledge - ', 'Mapping for General Knowledge', 11, 2, NULL, 4, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(60, 'General Knowledge - ', 'Mapping for General Knowledge', 12, 2, NULL, 4, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(61, 'Bengali - ', 'Mapping for Bengali', 7, 2, NULL, 1, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(62, 'Bengali - ', 'Mapping for Bengali', 8, 2, NULL, 1, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(63, 'Bengali - ', 'Mapping for Bengali', 9, 2, NULL, 1, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(64, 'Bengali - ', 'Mapping for Bengali', 10, 2, NULL, 1, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(65, 'Bengali - ', 'Mapping for Bengali', 11, 2, NULL, 1, 40, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04'),
(66, 'Bengali - ', 'Mapping for Bengali', 12, 2, NULL, 1, 10, NULL, NULL, 0, 0, NULL, 0, NULL, NULL, NULL, 4, NULL, 1, 0, NULL, NULL, '2026-12-14 07:04:04', '2026-12-14 07:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `exam07_ansscr_dists`
--

CREATE TABLE `exam07_ansscr_dists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_detail_id` int(10) UNSIGNED DEFAULT NULL,
  `myclass_section_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_class_subject_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam08_grades`
--

CREATE TABLE `exam08_grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_type_id` int(11) DEFAULT NULL,
  `min_mark_percentage` double(5,2) DEFAULT NULL,
  `max_mark_percentage` double(5,2) DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam09_schedule_rooms`
--

CREATE TABLE `exam09_schedule_rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_detail_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_class_subject_id` int(10) UNSIGNED DEFAULT NULL,
  `room_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `teacher1_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher2_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher3_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher4_id` int(10) UNSIGNED DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam10_marks_entries`
--

CREATE TABLE `exam10_marks_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_detail_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_class_subject_id` int(10) UNSIGNED DEFAULT NULL,
  `myclass_section_id` int(10) UNSIGNED DEFAULT NULL,
  `studentcr_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_marks` decimal(8,2) DEFAULT NULL,
  `grade_id` int(11) DEFAULT NULL,
  `is_absent` tinyint(1) NOT NULL DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam10_marks_entries`
--

INSERT INTO `exam10_marks_entries` (`id`, `name`, `description`, `exam_detail_id`, `exam_class_subject_id`, `myclass_section_id`, `studentcr_id`, `exam_marks`, `grade_id`, `is_absent`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 1, 13, 1, 1, '40.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(2, NULL, NULL, 1, 7, 1, 1, '38.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(3, NULL, NULL, 1, 19, 1, 1, '39.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(4, NULL, NULL, 1, 25, 1, 1, '40.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(5, NULL, NULL, 1, 1, 1, 1, '36.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(6, NULL, NULL, 2, 13, 1, 1, '10.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(7, NULL, NULL, 2, 7, 1, 1, '8.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(8, NULL, NULL, 2, 19, 1, 1, '9.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(9, NULL, NULL, 2, 25, 1, 1, '9.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(10, NULL, NULL, 2, 1, 1, 1, '9.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(11, NULL, NULL, 1, 13, 1, 2, '36.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(12, NULL, NULL, 1, 7, 1, 2, '38.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(13, NULL, NULL, 1, 19, 1, 2, '-99.00', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(14, NULL, NULL, 1, 25, 1, 2, '35.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(15, NULL, NULL, 1, 1, 1, 2, '37.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(16, NULL, NULL, 2, 13, 1, 2, '8.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(17, NULL, NULL, 2, 7, 1, 2, '10.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(18, NULL, NULL, 2, 19, 1, 2, '8.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(19, NULL, NULL, 2, 25, 1, 2, '-99.00', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(20, NULL, NULL, 2, 1, 1, 2, '6.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 08:07:16', '2026-12-14 08:07:16'),
(21, NULL, NULL, 3, 15, 1, 1, '32.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(22, NULL, NULL, 3, 9, 1, 1, '33.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(23, NULL, NULL, 3, 21, 1, 1, '-99.00', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(24, NULL, NULL, 3, 27, 1, 1, '38.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(25, NULL, NULL, 3, 3, 1, 1, '40.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(26, NULL, NULL, 4, 15, 1, 1, '10.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(27, NULL, NULL, 4, 9, 1, 1, '8.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(28, NULL, NULL, 4, 21, 1, 1, '10.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(29, NULL, NULL, 4, 27, 1, 1, '9.00', 6, 0, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10'),
(30, NULL, NULL, 4, 3, 1, 1, '-99.00', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, 'active', '', '2026-12-14 09:15:10', '2026-12-14 09:15:10');

-- --------------------------------------------------------

--
-- Table structure for table `exam11_question_papers`
--

CREATE TABLE `exam11_question_papers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exam_detail_id` int(10) UNSIGNED DEFAULT NULL,
  `exam_class_subject_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `is_submitted` tinyint(1) DEFAULT 0,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fee_particulars`
--

CREATE TABLE `fee_particulars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_06_22_151005_create_notices_table', 1),
(6, '2024_06_25_133932_create_roles_table', 1),
(7, '2024_08_18_131554_create_teachers_table', 1),
(8, '2024_08_19_043016_create_schools_table', 1),
(9, '2024_08_19_043104_create_sessions_table', 1),
(10, '2025_01_13_100000_add_status_to_users_table', 1),
(11, '2025_02_16_064857_create_fee_particulars_table', 1),
(12, '2025_02_17_175430_create_myclasses_table', 1),
(13, '2025_02_17_175811_create_sections_table', 1),
(14, '2025_02_17_175958_create_myclass_sections_table', 1),
(15, '2025_02_17_182839_create_session_event_categories_table', 1),
(16, '2025_02_17_182941_create_session_events_table', 1),
(17, '2025_02_17_183204_create_session_event_schedules_table', 1),
(18, '2025_02_17_190028_create_studentdbs_table', 1),
(19, '2025_02_17_190306_create_studentcrs_table', 1),
(20, '2025_06_23_184547_create_exam01_names_table', 1),
(21, '2025_06_24_004628_create_exam02_types_table', 1),
(22, '2025_06_24_004722_create_exam03_parts_table', 1),
(23, '2025_06_24_005021_create_exam04_modes_table', 1),
(24, '2025_06_24_005049_create_exam05_details_table', 1),
(25, '2025_06_24_015033_create_exam06_class_subjects_table', 1),
(26, '2025_06_24_015159_create_exam07_ansscr_dists_table', 1),
(27, '2025_06_24_015162_create_exam08_grades_table', 1),
(28, '2025_06_24_015750_create_exam09_schedule_rooms_table', 1),
(29, '2025_06_24_015939_create_exam10_marks_entries_table', 1),
(30, '2025_06_24_020117_create_exam11_question_papers_table', 1),
(31, '2025_08_02_025121_create_subjects_table', 1),
(32, '2025_08_02_025439_create_subject_types_table', 1),
(33, '2025_08_03_133128_create_myclass_subjects_table', 1),
(34, '2025_08_03_133129_create_subject_teacher_table', 1),
(35, '2026_01_25_133430_add_code_column_to_schools_table', 1),
(36, '2026_12_07_194849_add_myclass_section_id_to_exam06_class_subjects_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `myclasses`
--

CREATE TABLE `myclasses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `myclasses`
--

INSERT INTO `myclasses` (`id`, `name`, `description`, `order_index`, `code`, `school_id`, `session_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'KG-A', 'First Class', 1, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'KG-B', 'Second Class', 2, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(3, 'ONE', 'Second Class', 3, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(4, 'TWO', 'Second Class', 4, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(5, 'THREE', 'Second Class', 5, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(6, 'FOUR', 'Second Class', 6, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `myclass_sections`
--

CREATE TABLE `myclass_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `myclass_id` int(10) UNSIGNED DEFAULT NULL,
  `section_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `room_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `myclass_sections`
--

INSERT INTO `myclass_sections` (`id`, `name`, `description`, `order_index`, `myclass_id`, `section_id`, `school_id`, `session_id`, `teacher_id`, `room_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'KG-A - A', NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:40:41', '2026-12-14 06:40:41'),
(2, 'KG-B - A', NULL, NULL, 2, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:40:42', '2026-12-14 06:40:42'),
(3, 'ONE - A', NULL, NULL, 3, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:40:43', '2026-12-14 06:40:43'),
(4, 'TWO - A', NULL, NULL, 4, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:40:43', '2026-12-14 06:40:43'),
(5, 'THREE - A', NULL, NULL, 5, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:40:44', '2026-12-14 06:40:44'),
(6, 'FOUR - A', NULL, NULL, 6, 1, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:40:44', '2026-12-14 06:40:44');

-- --------------------------------------------------------

--
-- Table structure for table `myclass_subjects`
--

CREATE TABLE `myclass_subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `is_optional` tinyint(1) DEFAULT 0,
  `myclass_id` int(10) UNSIGNED DEFAULT NULL,
  `subject_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `myclass_subjects`
--

INSERT INTO `myclass_subjects` (`id`, `name`, `description`, `order_index`, `is_optional`, `myclass_id`, `subject_id`, `session_id`, `school_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'KG-A - Bengali', NULL, NULL, 0, 1, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:04', '2026-12-14 06:47:04'),
(2, 'KG-A - English', NULL, NULL, 0, 1, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:11', '2026-12-14 06:47:11'),
(3, 'KG-A - Drawing', NULL, NULL, 0, 1, 10, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:12', '2026-12-14 06:47:12'),
(4, 'KG-A - Mathematics', NULL, NULL, 0, 1, 3, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:21', '2026-12-14 06:47:21'),
(5, 'KG-A - Physical Education', NULL, NULL, 0, 1, 9, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:28', '2026-12-14 06:47:28'),
(6, 'KG-B - Bengali', NULL, NULL, 0, 2, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:33', '2026-12-14 06:47:33'),
(7, 'KG-B - English', NULL, NULL, 0, 2, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:33', '2026-12-14 06:47:33'),
(8, 'KG-B - Mathematics', NULL, NULL, 0, 2, 3, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:34', '2026-12-14 06:47:34'),
(9, 'KG-B - General Knowledge', NULL, NULL, 0, 2, 4, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:35', '2026-12-14 06:47:35'),
(10, 'KG-B - Physical Education', NULL, NULL, 0, 2, 9, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:36', '2026-12-14 06:47:36'),
(11, 'KG-B - Drawing', NULL, NULL, 0, 2, 10, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:37', '2026-12-14 06:47:37'),
(12, 'ONE - Bengali', NULL, NULL, 0, 3, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:43', '2026-12-14 06:47:43'),
(13, 'ONE - English', NULL, NULL, 0, 3, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:44', '2026-12-14 06:47:44'),
(14, 'ONE - Mathematics', NULL, NULL, 0, 3, 3, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:44', '2026-12-14 06:47:44'),
(15, 'ONE - General Knowledge', NULL, NULL, 0, 3, 4, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:45', '2026-12-14 06:47:45'),
(16, 'ONE - Physical Education', NULL, NULL, 0, 3, 9, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:46', '2026-12-14 06:47:46'),
(17, 'ONE - Drawing', NULL, NULL, 0, 3, 10, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:47', '2026-12-14 06:47:47'),
(18, 'TWO - Bengali', NULL, NULL, 0, 4, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:56', '2026-12-14 06:47:56'),
(19, 'TWO - English', NULL, NULL, 0, 4, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:57', '2026-12-14 06:47:57'),
(20, 'TWO - Mathematics', NULL, NULL, 0, 4, 3, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:58', '2026-12-14 06:47:58'),
(21, 'TWO - General Knowledge', NULL, NULL, 0, 4, 4, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:47:59', '2026-12-14 06:47:59'),
(22, 'TWO - Computer', NULL, NULL, 0, 4, 8, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:01', '2026-12-14 06:48:01'),
(23, 'TWO - Physical Education', NULL, NULL, 0, 4, 9, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:02', '2026-12-14 06:48:02'),
(24, 'TWO - Drawing', NULL, NULL, 0, 4, 10, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:05', '2026-12-14 06:48:05'),
(25, 'TWO - Three in One', NULL, NULL, 0, 4, 5, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:06', '2026-12-14 06:48:06'),
(26, 'THREE - Bengali', NULL, NULL, 0, 5, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:20', '2026-12-14 06:48:20'),
(27, 'THREE - English', NULL, NULL, 0, 5, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:20', '2026-12-14 06:48:20'),
(28, 'THREE - Mathematics', NULL, NULL, 0, 5, 3, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:21', '2026-12-14 06:48:21'),
(29, 'THREE - General Knowledge', NULL, NULL, 0, 5, 4, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:48:23', '2026-12-14 06:48:23'),
(30, 'THREE - History', NULL, NULL, 0, 5, 7, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:07', '2026-12-14 06:49:07'),
(31, 'THREE - Computer', NULL, NULL, 0, 5, 8, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:09', '2026-12-14 06:49:09'),
(32, 'THREE - Physical Education', NULL, NULL, 0, 5, 9, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:10', '2026-12-14 06:49:10'),
(33, 'THREE - Drawing', NULL, NULL, 0, 5, 10, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:15', '2026-12-14 06:49:15'),
(34, 'FOUR - Bengali', NULL, NULL, 0, 6, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:34', '2026-12-14 06:49:34'),
(35, 'FOUR - English', NULL, NULL, 0, 6, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:35', '2026-12-14 06:49:35'),
(36, 'FOUR - Mathematics', NULL, NULL, 0, 6, 3, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:35', '2026-12-14 06:49:35'),
(37, 'FOUR - General Knowledge', NULL, NULL, 0, 6, 4, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:49:36', '2026-12-14 06:49:36'),
(38, 'FOUR - History', NULL, NULL, 0, 6, 7, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:50:11', '2026-12-14 06:50:11'),
(39, 'FOUR - Computer', NULL, NULL, 0, 6, 8, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:50:12', '2026-12-14 06:50:12'),
(40, 'FOUR - Physical Education', NULL, NULL, 0, 6, 9, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:50:13', '2026-12-14 06:50:13'),
(41, 'FOUR - Drawing', NULL, NULL, 0, 6, 10, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:50:13', '2026-12-14 06:50:13'),
(42, 'FOUR - Environment', NULL, NULL, 0, 6, 6, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:50:34', '2026-12-14 06:50:34');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dop` date NOT NULL,
  `doe` date NOT NULL,
  `fileaddr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'User', NULL, NULL, NULL),
(2, 'SubAdmin', NULL, NULL, NULL),
(3, 'Office', NULL, NULL, NULL),
(4, 'Admin', NULL, NULL, NULL),
(5, 'SuperAdmin', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vill` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `po` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ps` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dist` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `index` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hscode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disecode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estd` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_finalized` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `session_id`, `name`, `code`, `details`, `vill`, `po`, `ps`, `pin`, `dist`, `index`, `hscode`, `disecode`, `estd`, `status`, `remark`, `is_active`, `is_finalized`, `created_at`, `updated_at`) VALUES
(1, 1, 'Green Vally Nursary School', '1977', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `name`, `description`, `order_index`, `code`, `school_id`, `session_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'A', 'Section A', 1, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'B', 'Section B', 2, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stdate` date NOT NULL,
  `entdate` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prev_session_id` int(11) DEFAULT NULL,
  `next_session_id` int(11) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_finalized` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `name`, `details`, `code`, `stdate`, `entdate`, `status`, `remark`, `prev_session_id`, `next_session_id`, `school_id`, `is_active`, `is_finalized`, `created_at`, `updated_at`) VALUES
(1, '2026', NULL, NULL, '2026-01-01', '2026-12-31', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `session_events`
--

CREATE TABLE `session_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `session_event_category_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `session_event_categories`
--

CREATE TABLE `session_event_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `session_event_schedules`
--

CREATE TABLE `session_event_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `session_event_id` int(10) UNSIGNED DEFAULT NULL,
  `session_event_category_id` int(10) UNSIGNED DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `studentcrs`
--

CREATE TABLE `studentcrs` (
  `id` int(10) UNSIGNED NOT NULL,
  `studentdb_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `myclass_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `roll_no` int(11) NOT NULL,
  `result` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `crstatus` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_class_id` int(11) DEFAULT NULL,
  `next_section_id` int(11) DEFAULT NULL,
  `next_session_id` int(11) DEFAULT NULL,
  `next_studentcr_id` int(11) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `studentcrs`
--

INSERT INTO `studentcrs` (`id`, `studentdb_id`, `session_id`, `myclass_id`, `section_id`, `roll_no`, `result`, `description`, `crstatus`, `next_class_id`, `next_section_id`, `next_session_id`, `next_studentcr_id`, `school_id`, `created_at`, `updated_at`) VALUES
(1, 8, 1, 1, 1, 1, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(2, 9, 1, 1, 1, 2, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(3, 10, 1, 1, 1, 3, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(4, 11, 1, 1, 1, 4, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(5, 12, 1, 1, 1, 5, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(6, 13, 1, 1, 1, 6, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(7, 14, 1, 1, 1, 7, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(8, 15, 1, 1, 1, 8, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(9, 16, 1, 1, 1, 9, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(10, 17, 1, 1, 1, 10, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(11, 18, 1, 1, 1, 11, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(12, 19, 1, 1, 1, 12, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(13, 20, 1, 1, 1, 13, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(14, 21, 1, 1, 1, 14, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(15, 22, 1, 1, 1, 15, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(16, 23, 1, 1, 1, 16, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(17, 24, 1, 1, 1, 17, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(18, 25, 1, 1, 1, 18, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(19, 26, 1, 1, 1, 19, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(20, 27, 1, 1, 1, 20, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(21, 28, 1, 1, 1, 21, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(22, 29, 1, 1, 1, 22, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(23, 30, 1, 1, 1, 23, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(24, 31, 1, 1, 1, 24, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(25, 32, 1, 1, 1, 25, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(26, 33, 1, 1, 1, 26, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(27, 34, 1, 1, 1, 27, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(28, 35, 1, 1, 1, 28, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(29, 36, 1, 1, 1, 29, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(30, 37, 1, 1, 1, 30, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(31, 38, 1, 1, 1, 31, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(32, 39, 1, 1, 1, 32, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(33, 40, 1, 1, 1, 33, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(34, 41, 1, 1, 1, 34, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(35, 42, 1, 1, 1, 35, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(36, 43, 1, 1, 1, 36, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(37, 44, 1, 1, 1, 37, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(38, 45, 1, 1, 1, 38, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(39, 46, 1, 1, 1, 39, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(40, 47, 1, 1, 1, 40, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(41, 48, 1, 1, 1, 41, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:18', '2026-12-14 07:15:18'),
(42, 49, 1, 2, 1, 1, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(43, 50, 1, 2, 1, 2, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(44, 51, 1, 2, 1, 3, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(45, 52, 1, 2, 1, 4, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(46, 53, 1, 2, 1, 5, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(47, 54, 1, 2, 1, 6, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(48, 55, 1, 2, 1, 7, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(49, 56, 1, 2, 1, 8, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(50, 57, 1, 2, 1, 9, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(51, 58, 1, 2, 1, 10, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(52, 59, 1, 2, 1, 11, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(53, 60, 1, 2, 1, 12, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(54, 61, 1, 2, 1, 13, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(55, 62, 1, 2, 1, 14, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(56, 63, 1, 2, 1, 15, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(57, 64, 1, 2, 1, 16, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(58, 65, 1, 2, 1, 17, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(59, 66, 1, 2, 1, 18, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(60, 67, 1, 2, 1, 19, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(61, 68, 1, 2, 1, 20, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(62, 69, 1, 2, 1, 21, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(63, 70, 1, 2, 1, 22, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(64, 71, 1, 2, 1, 23, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(65, 72, 1, 2, 1, 24, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(66, 73, 1, 2, 1, 25, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(67, 74, 1, 2, 1, 26, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(68, 75, 1, 2, 1, 27, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(69, 76, 1, 2, 1, 28, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(70, 77, 1, 2, 1, 29, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(71, 78, 1, 2, 1, 30, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(72, 79, 1, 2, 1, 31, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(73, 80, 1, 2, 1, 32, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(74, 81, 1, 2, 1, 33, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(75, 82, 1, 2, 1, 34, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(76, 83, 1, 2, 1, 35, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(77, 84, 1, 2, 1, 36, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(78, 85, 1, 2, 1, 37, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53'),
(79, 86, 1, 2, 1, 38, NULL, NULL, 'active', NULL, NULL, NULL, NULL, 1, '2026-12-14 07:15:53', '2026-12-14 07:15:53');

-- --------------------------------------------------------

--
-- Table structure for table `studentdbs`
--

CREATE TABLE `studentdbs` (
  `id` int(10) UNSIGNED NOT NULL,
  `studentid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uuid_auto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admBookNo` int(10) UNSIGNED DEFAULT NULL,
  `admSlNo` int(10) UNSIGNED DEFAULT NULL,
  `admDate` date DEFAULT NULL,
  `prCls` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prSch` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adhaar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fadhaar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `madhaar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `vill1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vill2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `post` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pstn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dist` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobl1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobl2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ssex` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_grp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phch` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `relg` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cste` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `natn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accNo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `micr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bnnm` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brnm` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stclass_id` int(11) DEFAULT NULL,
  `stsection_id` int(11) DEFAULT NULL,
  `session_id` int(11) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `streason` int(11) DEFAULT NULL,
  `enclass_id` int(11) DEFAULT NULL,
  `ensection_id` int(11) DEFAULT NULL,
  `ensession_id` int(11) DEFAULT NULL,
  `enreason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_ref_profile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_ref_brthcrt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img_ref_adhaar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `crstatus` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `studentdbs`
--

INSERT INTO `studentdbs` (`id`, `studentid`, `uuid_auto`, `admBookNo`, `admSlNo`, `admDate`, `prCls`, `prSch`, `name`, `adhaar`, `fname`, `fadhaar`, `mname`, `madhaar`, `dob`, `vill1`, `vill2`, `post`, `pstn`, `dist`, `pin`, `state`, `mobl1`, `mobl2`, `ssex`, `blood_grp`, `phch`, `relg`, `cste`, `natn`, `accNo`, `ifsc`, `micr`, `bnnm`, `brnm`, `stclass_id`, `stsection_id`, `session_id`, `school_id`, `streason`, `enclass_id`, `ensection_id`, `ensession_id`, `enreason`, `img_ref_profile`, `img_ref_brthcrt`, `img_ref_adhaar`, `user_id`, `crstatus`, `remarks`, `created_at`, `updated_at`) VALUES
(8, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'TANIYA KHATUN', NULL, 'ANARUL ISLAM', NULL, 'MORIYOM KHATUN', NULL, '2020-12-12', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7699179572', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 1', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(9, NULL, NULL, NULL, 2, NULL, NULL, NULL, 'NUSRAT JAHAN', NULL, 'MD CHANDRUL ISLAM', NULL, 'ASMINA KHATUN', NULL, '2020-09-17', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7602939622', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 2', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(10, NULL, NULL, NULL, 3, NULL, NULL, NULL, 'HADISA KHATUN', NULL, 'MD HASIBUL SK', NULL, 'NURUNNESHA KHATUN', NULL, '2021-11-20', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7364001507', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 3', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(11, NULL, NULL, NULL, 4, NULL, NULL, NULL, 'RIMI MANDAL', NULL, 'RAJESH KUMAR MANDAL', NULL, 'DEBIKA MANDAL', NULL, '2021-04-01', 'BAUSMARI', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9382497416', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 4', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(12, NULL, NULL, NULL, 5, NULL, NULL, NULL, 'NUMAN SK', NULL, 'ASIKUL SK', NULL, 'ENBANU KHATUN', NULL, '2020-07-14', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8857944813', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 5', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(13, NULL, NULL, NULL, 6, NULL, NULL, NULL, 'ALIMA KHATUN', NULL, 'MD ALMIN HOSSAIN', NULL, 'MIRA KHATUN', NULL, '2021-08-21', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7583911559', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 6', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(14, NULL, NULL, NULL, 7, NULL, NULL, NULL, 'AFRIN', NULL, 'ANGUR ALI', NULL, 'SAIMA PARVIN', NULL, '2021-07-01', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8167791405', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 7', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(15, NULL, NULL, NULL, 8, NULL, NULL, NULL, 'ABDULLA SK', NULL, 'MUSTAKIM SK', NULL, 'NASIRA KHATUN', NULL, '2021-05-16', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7872455306', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 8', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(16, NULL, NULL, NULL, 9, NULL, NULL, NULL, 'ROHID SK', NULL, 'SUMON ALI', NULL, 'RABIYA BIBI', NULL, '2020-12-21', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8967659622', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 9', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(17, NULL, NULL, NULL, 10, NULL, NULL, NULL, 'SUMAIYA SULTANA', NULL, 'SAFIKUL ISLAM', NULL, 'SATHI KHATUN', NULL, '2021-02-11', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9645055275', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 10', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(18, NULL, NULL, NULL, 11, NULL, NULL, NULL, 'FAHMIDA FAIZA', NULL, 'MD HAJEKUL SK', NULL, 'JANNATUN FERDOUS', NULL, '2022-05-03', 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '7076096396', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 11', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(19, NULL, NULL, NULL, 12, NULL, NULL, NULL, 'ROHAN SK', NULL, 'MD SAMIM SK', NULL, 'ADINA BIBI', NULL, '2019-05-17', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6289400348', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 12', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(20, NULL, NULL, NULL, 13, NULL, NULL, NULL, 'RAHUL SK', NULL, 'MD SAMIM SK', NULL, 'ADINA BIBI', NULL, '2020-11-28', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6289400348', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 13', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(21, NULL, NULL, NULL, 14, NULL, NULL, NULL, 'RUPAION MONDAL', NULL, 'RUPCHAND MANDAL', NULL, 'KAKOLI MANDAL', NULL, '2017-11-29', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8927457942', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 14', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(22, NULL, NULL, NULL, 15, NULL, NULL, NULL, 'SAINA KHATUN', NULL, 'SAMAUN SK', NULL, 'RUPA BIBI', NULL, '2020-12-17', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8250114464', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 15', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(23, NULL, '4bdde930-0512-4c63-a374-2e966254fe07', NULL, 16, NULL, NULL, NULL, 'NAIRA KHATUN ', NULL, '', NULL, '', NULL, '2019-12-16', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8116178838', NULL, 'Female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 16', '2026-12-09 17:21:00', '2026-12-10 10:47:47'),
(24, NULL, NULL, NULL, 17, NULL, NULL, NULL, 'NURJAHAN KHATUN', NULL, 'MD AMIN SK', NULL, 'FENSI KHATUN', NULL, '2019-11-24', 'ASHARIADAHA P', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '9339402096', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 17', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(25, NULL, NULL, NULL, 18, NULL, NULL, NULL, 'SWEETY MANDAL', NULL, 'SATYEN MANDAL', NULL, 'AMINA MANDAL', NULL, '2022-05-27', 'BAUSMARI', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8927736522', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 18', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(26, NULL, NULL, NULL, 19, NULL, NULL, NULL, 'UMMI BARAKA', NULL, 'MD AJAHARUDDIN', NULL, 'BILKIS BIBI', NULL, '2021-05-29', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8116439199', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 19', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(27, NULL, NULL, NULL, 20, NULL, NULL, NULL, 'ADITI DAS', NULL, 'BIKRAM KUMAR DAS', NULL, 'RADHA RABIDAS', NULL, '2021-01-27', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9134282184', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 20', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(28, NULL, NULL, NULL, 21, NULL, NULL, NULL, 'RAJIB MANDAL', NULL, 'GOBARDHAN MANDAL', NULL, 'RINKU MANDAL', NULL, '2020-06-27', 'BAUSMARI', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6297801393', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 21', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(29, NULL, NULL, NULL, 22, NULL, NULL, NULL, 'JUNAID ALI', NULL, 'MURTUJA ALI', NULL, 'SAJIDA KHATUN', NULL, '2020-07-12', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8653132728', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 22', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(30, NULL, NULL, NULL, 23, NULL, NULL, NULL, 'MD FIHAN', NULL, 'MD MOZAMMEL HOQUE', NULL, 'ASRAFUNNESHA', NULL, '2022-01-18', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8649872664', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 23', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(31, NULL, 'fc0ffe05-68d1-41db-b7eb-2bc90fb14007', NULL, 24, NULL, NULL, NULL, 'UMME SALMA ', NULL, '', NULL, '', NULL, '2022-12-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '', NULL, 'Female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 24', '2026-12-09 17:21:00', '2026-12-10 10:49:05'),
(32, NULL, NULL, NULL, 25, NULL, NULL, NULL, 'RAHAT HOSSAIN', NULL, 'MD SHAH NOWAJ HOSSAIN', NULL, 'MST RIMA KLHATUN', NULL, '2021-10-19', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7585019678', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 25', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(33, NULL, NULL, NULL, 26, NULL, NULL, NULL, 'MD JIHAN', NULL, 'MD ARIFUJJAMAN', NULL, 'JINNATUN NNESHA', NULL, '2021-11-06', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7047011845', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 26', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(34, NULL, NULL, NULL, 27, NULL, NULL, NULL, 'DISHA KHATUN', NULL, 'MIR KASHEM', NULL, 'MINARA KHATUN', NULL, '2021-05-14', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8918902241', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 27', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(35, NULL, NULL, NULL, 28, NULL, NULL, NULL, 'MAMONI KHATUN', NULL, 'MASUM SK', NULL, 'MALA KHATUN', NULL, '2019-04-26', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8167201299', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 28', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(36, NULL, NULL, NULL, 29, NULL, NULL, NULL, 'RISHIKESH SAHA', NULL, 'UJJAL KUMAR SAHA', NULL, 'BULTI SAHA', NULL, '2020-12-26', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8250013940', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 29', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(37, NULL, NULL, NULL, 30, NULL, NULL, NULL, 'ARJU KHATUN', NULL, NULL, NULL, 'PAROS KHATUN', NULL, '2022-07-03', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9832780683', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 30', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(38, NULL, NULL, NULL, 31, NULL, NULL, NULL, 'ANUCH MONDAL', NULL, 'MONOJ KUMAR MONDAL', NULL, 'MOUSUMI MONDAL', NULL, '2025-08-13', 'BAUSMARI', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8436066528', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 31', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(39, NULL, NULL, NULL, 32, NULL, NULL, NULL, 'ANISH YEASIR', NULL, 'MD KADER ALI', NULL, 'SABINA KHATUN', NULL, '2021-01-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8944845811', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 32', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(40, NULL, 'a34d0006-5e14-4f44-88c4-d0d1d3c1f0f5', NULL, 33, NULL, NULL, NULL, 'EHEMAD REJA ', NULL, '', NULL, '', NULL, '2022-04-23', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '', NULL, 'Female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 33', '2026-12-09 17:21:00', '2026-12-10 10:50:25'),
(41, NULL, NULL, NULL, 34, NULL, NULL, NULL, 'AFRIDI AHAMMED', NULL, 'RUBEL SK', NULL, 'SAHENUR BIBI', NULL, '2018-11-09', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8172016192', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 34', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(42, NULL, NULL, NULL, 35, NULL, NULL, NULL, 'PRATYUSHA MANDAL', NULL, 'GANESHCHANDRA MANDAL', NULL, 'BULTI MONDAL', NULL, '2021-03-07', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9733812253', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 35', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(43, NULL, NULL, NULL, 36, NULL, NULL, NULL, 'SIMRAN AKTAR', NULL, 'SAINUL ISLAM', NULL, 'MST REJINA KHATUN', NULL, '2020-10-06', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9732726733', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 36', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(44, NULL, NULL, NULL, 37, NULL, NULL, NULL, 'DIPTA MANDAL', NULL, 'DIPAK CHANDRA MANDAL', NULL, 'PUJA MANDAL', NULL, '2021-08-26', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8972733332', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 37', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(45, NULL, NULL, NULL, 38, NULL, NULL, NULL, 'MOUMITA MANDAL', NULL, 'MANGAL MANDAL', NULL, 'RIYA MANDAL', NULL, '2021-08-11', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9641462789', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 38', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(46, NULL, NULL, NULL, 39, NULL, NULL, NULL, 'ANU MANDAL', NULL, 'SUFAL MANDAL', NULL, NULL, NULL, '2021-11-30', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8116498884', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 39', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(47, NULL, NULL, NULL, 40, NULL, NULL, NULL, 'FARHANA TANJA', NULL, 'RANI SK', NULL, 'NAJIRA KHATUN', NULL, '2021-06-14', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7810831362', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 40', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(48, NULL, NULL, NULL, 41, NULL, NULL, NULL, 'RUKSAR KHATUN', NULL, 'IRFAN SEKH', NULL, 'HALIMA KHATUN', NULL, '2021-12-19', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9662011203', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 41', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(49, NULL, NULL, NULL, 42, NULL, NULL, NULL, 'RAHIL SK', NULL, 'HABU SK', NULL, 'RINA KHATUN', NULL, '2019-07-10', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9932982339', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 1', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(50, NULL, NULL, NULL, 43, NULL, NULL, NULL, 'RAIHAN ALI', NULL, 'RAJ BAHADUR', NULL, 'AMBIA KHATUN', NULL, '2020-09-29', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8167065382', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 2', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(51, NULL, NULL, NULL, 44, NULL, NULL, NULL, 'MEHEK ISLAM', NULL, 'MD SAMIRUL ISLAM', NULL, 'SAIRA BIBI', NULL, '2020-06-05', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7076713143', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 3', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(52, NULL, NULL, NULL, 45, NULL, NULL, NULL, 'SINTHIA JAMAN', NULL, 'SAMRAT ALI', NULL, 'FERDOUSA KHATUN', NULL, '2019-10-28', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7602020687', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 4', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(53, NULL, NULL, NULL, 46, NULL, NULL, NULL, 'INTIAJ', NULL, 'MD ANIKUL HOQUE', NULL, 'SOMINA KHATUN', NULL, '2019-12-18', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8535827015', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 5', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(54, NULL, NULL, NULL, 47, NULL, NULL, NULL, 'ANJUM SULTANA', NULL, 'ABDUR RAKIB', NULL, 'ASMA KHATUN', NULL, '2020-10-19', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8346818299', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 6', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(55, NULL, NULL, NULL, 48, NULL, NULL, NULL, 'HADISA KHATUN', NULL, 'SAFIK SK', NULL, 'MOUSUMI KHATUN', NULL, '2019-09-25', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9883254542', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 7', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(56, NULL, NULL, NULL, 49, NULL, NULL, NULL, 'TANBIR', NULL, 'ASRAFIL HOQUE', NULL, 'KAMRUNNESHA', NULL, '2020-05-10', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9093983865', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 8', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(57, NULL, NULL, NULL, 50, NULL, NULL, NULL, 'YEAS', NULL, 'AJEMA KHATUN', NULL, 'SURAMIN SK', NULL, '2020-04-30', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7477571138', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 9', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(58, NULL, NULL, NULL, 51, NULL, NULL, NULL, 'ISHAAQ AMAN', NULL, 'MD IBRAHIM', NULL, 'NUMERA YEASMIN', NULL, '2020-10-07', 'ASHARIADAHA', NULL, 'ASHARIDAHA', 'LALGOLA', 'MSD', '742148', NULL, '9733390852', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 10', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(59, NULL, NULL, NULL, 52, NULL, NULL, NULL, 'MOHAMMAD MAHIM SEKH', NULL, 'MD MAMUN SK', NULL, 'MST RUHUMA KLHATUN', NULL, '2019-08-30', 'ASHARIADAHA', NULL, 'ASHARIDAHA', 'LALGOLA', 'MSD', '742148', NULL, '8159848506', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 11', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(60, NULL, NULL, NULL, 53, NULL, NULL, NULL, 'RAIMA KHATUN', NULL, 'RABIUL ISLAM', NULL, 'RAHIMA BIBI', NULL, '2019-08-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7029462048', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 12', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(61, NULL, NULL, NULL, 54, NULL, NULL, NULL, 'ARIYAN SK', NULL, 'HELAL SK', NULL, 'REXONA KHATUN', NULL, '2019-12-10', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8172015058', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 13', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(62, NULL, NULL, NULL, 55, NULL, NULL, NULL, 'SUJON MANDAL', NULL, 'SAMAR MANDAL', NULL, 'DIPALI MANDAL', NULL, NULL, 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6297078047', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 14, Raw DOB: 26/18/2018', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(63, NULL, NULL, NULL, 56, NULL, NULL, NULL, 'TANISHA KHATUN', NULL, 'MD AJRAUL HOQUE', NULL, 'RUPALI BIBI', NULL, '2019-12-13', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8609714235', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 15', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(64, NULL, NULL, NULL, 57, NULL, NULL, NULL, 'MARJINA KHATUN', NULL, 'MAJRUL ISLAM', NULL, 'SUBARNA KHATUN', NULL, '2021-04-20', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8597743215', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 16', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(65, NULL, NULL, NULL, 58, NULL, NULL, NULL, 'RAJ SK', NULL, 'MILAN SK', NULL, 'MST RUPA KHATUN', NULL, '2020-11-17', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7427906827', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 17', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(66, NULL, NULL, NULL, 59, NULL, NULL, NULL, 'PRIYOM MONDAL', NULL, 'PROSHANTA MONDAL', NULL, 'SUDIPTA MONDAL', NULL, '2021-02-20', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8001583506', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 18', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(67, NULL, NULL, NULL, 60, NULL, NULL, NULL, 'SAKIB SK', NULL, 'PINTU SK', NULL, 'SULTANA KHATUN', NULL, '2021-09-04', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9344168432', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 19', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(68, NULL, NULL, NULL, 61, NULL, NULL, NULL, 'ALISHA KHATUN', NULL, 'ALI HOSSAIN', NULL, 'NASRIN KHATUN', NULL, '2017-08-24', 'SANTALPARA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '8927835528', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 20', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(69, NULL, NULL, NULL, 62, NULL, NULL, NULL, 'MIJAN SK', NULL, 'JALAL SK', NULL, 'SUKHEDA KHATUN', NULL, '2019-08-28', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7585842248', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 21', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(70, NULL, NULL, NULL, 63, NULL, NULL, NULL, 'GOLAM ROSUL', NULL, 'ASRAUL HOQUE', NULL, 'SINARA KHATUN', NULL, '2020-01-02', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7584965640', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 22', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(71, NULL, NULL, NULL, 64, NULL, NULL, NULL, 'ARIP SK', NULL, 'RUBEL', NULL, 'ARBINA KHATUN', NULL, '2020-08-09', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7557007392', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 23', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(72, NULL, NULL, NULL, 65, NULL, NULL, NULL, 'SARIKA KHATUN', NULL, 'SALAM', NULL, 'ASKURA KHATUN', NULL, '2020-03-08', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8016571606', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 24', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(73, NULL, NULL, NULL, 66, NULL, NULL, NULL, 'RAJDEEP MANDAL', NULL, 'BHAKTI MANDAL', NULL, 'PUSPO MANDAL', NULL, '2018-06-23', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9363273764', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 25', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(74, NULL, NULL, NULL, 67, NULL, NULL, NULL, 'ABU SUFIAN', NULL, 'MD JAMIRUL ISLAM', NULL, 'SAKILA KHATUN', NULL, '2021-04-24', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9674025488', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 26', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(75, NULL, NULL, NULL, 68, NULL, NULL, NULL, 'ABDULLA ANSARY', NULL, 'NAJRUL ISLAM', NULL, 'REBA KHATUN', NULL, '2019-07-14', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7602278223', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 27', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(76, NULL, NULL, NULL, 69, NULL, NULL, NULL, 'INAIYA AYAT', NULL, 'GOLAM AMIN', NULL, 'SAMIMA AKTAR', NULL, NULL, 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7001570591', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 28', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(77, NULL, NULL, NULL, 70, NULL, NULL, NULL, 'ASGAR ALI', NULL, 'MD DINU SK', NULL, 'JULEKHA KHATUN', NULL, '2020-04-18', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8945084393', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 29', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(78, NULL, NULL, NULL, 71, NULL, NULL, NULL, 'ALLAREKHA', NULL, 'TARIKUL ISLAM', NULL, 'ANGURA BIBI', NULL, NULL, 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7319168710', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 30', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(79, NULL, NULL, NULL, 72, NULL, NULL, NULL, 'FARUK SK', NULL, 'RAKESH SK', NULL, 'MINA KHATUN BIBI', NULL, '2017-12-31', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8015026295', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 31', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(80, NULL, NULL, NULL, 73, NULL, NULL, NULL, 'ISMAIL SK', NULL, 'KADER SK', NULL, 'AFROJA KHATUN', NULL, '2020-02-26', 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '7001360887', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 32', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(81, NULL, NULL, NULL, 74, NULL, NULL, NULL, 'ROHAN SK', NULL, 'SAHIDUL ISLAM', NULL, 'NASRIN PARVIN', NULL, '2020-02-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8670111522', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 33', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(82, NULL, NULL, NULL, 75, NULL, NULL, NULL, 'SIMRIT MANDAL', NULL, 'SUJIT KUMAR MANDAL', NULL, 'SANCHITA MONDAL', NULL, '2022-02-01', 'BAUSMARI', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7063360781', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 34', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(83, NULL, NULL, NULL, 76, NULL, NULL, NULL, 'JESHIKA SABNAM', NULL, 'JESHIKA SABNAM', NULL, 'TUSHAR AHAMMED', NULL, '2020-10-06', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8967659883', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 35', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(84, NULL, NULL, NULL, 77, NULL, NULL, NULL, 'SRUTI HOSSAIN', NULL, 'MD SADDAM HOSSAIN', NULL, 'ISMOTARA', NULL, NULL, 'ASHARIADAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '9641317436', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 36', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(85, NULL, NULL, NULL, 78, NULL, NULL, NULL, 'HADISHA KHATUN', NULL, 'APEL HOQUE', NULL, 'RUKSONA KHATUN', NULL, '2018-12-30', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7602937211', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 37', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(86, NULL, NULL, NULL, 79, NULL, NULL, NULL, 'JUNAID ALAM', NULL, 'BIPLAB SK', NULL, 'MST DILRUBA KHATUN', NULL, '2019-11-08', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8670813742', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 38', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(87, NULL, NULL, NULL, 80, NULL, NULL, NULL, 'MEHEK ISLAM', NULL, 'JAHIDUL ISLAM', NULL, 'MOUSUMI KHATUN', NULL, '2018-12-18', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7872870076', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 1', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(88, NULL, NULL, NULL, 81, NULL, NULL, NULL, 'SAMIYA TOUFIK', NULL, 'MD TOUFIK KIBRIA', NULL, 'SALEMA KHATUN', NULL, '2019-02-10', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9732486467', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 2', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(89, NULL, NULL, NULL, 82, NULL, NULL, NULL, 'AFRID RAHMAN', NULL, 'ALMASUR RAHMAN', NULL, 'FAHMIDA YEASMIN', NULL, '2019-07-15', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9733984246', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 3', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(90, NULL, NULL, NULL, 83, NULL, NULL, NULL, 'NISHAT TASNIM', NULL, 'MEHEDI HASAN', NULL, 'JINNATUNNESHA', NULL, '2019-04-03', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9002727412', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 4', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(91, NULL, NULL, NULL, 84, NULL, NULL, NULL, 'MINHAJ ISLAM', NULL, 'JIARUL ISLAM', NULL, 'MARJINA BIBI', NULL, '2019-04-30', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9832298927', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 5', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(92, NULL, NULL, NULL, 85, NULL, NULL, NULL, 'FARHA AKTAR', NULL, 'SAMIRUL ISLAM', NULL, 'TASLIMA NASRIN', NULL, '2019-01-30', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6230050597', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 6', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(93, NULL, NULL, NULL, 86, NULL, NULL, NULL, 'FARHAD SK', NULL, 'MD SARIKUL ISLAM', NULL, 'GOLENUR BIBI', NULL, '2018-02-22', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9641661140', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 7', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(94, NULL, NULL, NULL, 87, NULL, NULL, NULL, 'NISHAT HOSSAIN', NULL, 'MD JOBIR HOSSAIN', NULL, 'RUBINA KHATUN', NULL, '2019-07-08', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8101810618', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 8', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(95, NULL, NULL, NULL, 88, NULL, NULL, NULL, 'JAVED HOSSAIN', NULL, 'ANIKUL HOSSAIN', NULL, 'MERUNA KHATUN', NULL, '2019-05-05', 'BHAGAWANPUR', NULL, 'SABDALPUR', 'LALGOLA', 'MSD', '742148', NULL, '8972513741', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 9', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(96, NULL, NULL, NULL, 89, NULL, NULL, NULL, 'DIYA MANDAL', NULL, 'ADHIR MONDAL', NULL, 'MANASI MONDAL', NULL, '2019-07-27', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8597582955', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 10', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(97, NULL, NULL, NULL, 90, NULL, NULL, NULL, 'RIYA SHIL', NULL, 'PALASH KR SHIL', NULL, 'DIPIKA SHIL', NULL, '2019-12-12', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9609930596', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 11', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(98, NULL, NULL, NULL, 91, NULL, NULL, NULL, 'FARIHA', NULL, 'MD GOLAM KIBRIA', NULL, 'TUMPA KHATUN', NULL, '2019-03-09', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6294494380', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 12', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(99, NULL, NULL, NULL, 92, NULL, NULL, NULL, 'MD JAKRIA ISLAM', NULL, 'MD RAFIKUL ISLAM', NULL, 'JAHANARA KHATUN', NULL, '2017-06-21', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9083415209', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 13', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(100, NULL, NULL, NULL, 93, NULL, NULL, NULL, 'FORID HOSSAIN', NULL, 'SAHADATHOSSAIN', NULL, 'JIBONNESHA', NULL, '2019-09-03', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9134571763', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 14', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(101, NULL, NULL, NULL, 94, NULL, NULL, NULL, 'ASTHIK MANDAL', NULL, 'PRADIP MANDAL', NULL, 'CHAINA SINGHA', NULL, '2018-04-15', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9905408142', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 15', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(102, NULL, NULL, NULL, 95, NULL, NULL, NULL, 'KUSH MONDAL', NULL, 'BIKASH MONDAL', NULL, 'DEBASHRI MONDAL', NULL, '2017-08-14', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7797092771', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 16', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(103, NULL, NULL, NULL, 96, NULL, NULL, NULL, 'HADISA KHATUN', NULL, 'ALAMIN SK', NULL, 'TASMIRA BIBI', NULL, '2018-09-05', 'ASHARIADAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '9163392535', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 17', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(104, NULL, NULL, NULL, 97, NULL, NULL, NULL, 'LAB MANDAL', NULL, 'BIKASH MONDAL', NULL, 'DEBASHRI MONDAL', NULL, '2017-08-14', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7797092771', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 18', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(105, NULL, NULL, NULL, 98, NULL, NULL, NULL, 'JIBRAN HOSSAIN', NULL, 'MD FIROJ HOSSAIN', NULL, 'KULSUM KHATUN', NULL, '2019-02-17', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8927731015', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 19', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(106, NULL, NULL, NULL, 99, NULL, NULL, NULL, 'TANBIR SEKH', NULL, 'TARIKUL ISLAM', NULL, 'SAKILA KHATUN', NULL, '2017-09-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7318687885', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 20', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(107, NULL, NULL, NULL, 100, NULL, NULL, NULL, 'SAMRIN BAHARUDDIN', NULL, 'MD ISMAIL HOQUE', NULL, 'MST DULOVE KHATUN', NULL, '2019-07-10', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8609129117', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 21', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(108, NULL, NULL, NULL, 101, NULL, NULL, NULL, 'IBRAHIM SEKH', NULL, 'LAYEB SK', NULL, 'NASIMA KHATUN BIBI', NULL, '2018-04-09', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7319307594', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 22', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(109, NULL, NULL, NULL, 102, NULL, NULL, NULL, 'AZAAD ANSARY', NULL, 'HAJEKUL', NULL, 'SAFINA KHATUN', NULL, '2019-10-22', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6289319962', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 23', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(110, NULL, NULL, NULL, 103, NULL, NULL, NULL, 'JANNATUN KHATUN', NULL, 'PINTU SK', NULL, 'SULTANA KHATUN', NULL, '2018-11-24', 'SANTALPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9344168432', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 24', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(111, NULL, NULL, NULL, 104, NULL, NULL, NULL, 'BARSHA MANDAL', NULL, 'GOBORDHAN MANDAL', NULL, 'RINKU MANDAL', NULL, '2018-01-04', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6297801393', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 25', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(112, NULL, NULL, NULL, 105, NULL, NULL, NULL, 'RUBINA KHATUN', NULL, 'RUBEL', NULL, 'ARBINA KHATUN', NULL, '2019-03-24', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6282059237', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 26', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(113, NULL, NULL, NULL, 106, NULL, NULL, NULL, 'SARFARAJ', NULL, 'MD HASAN ALI', NULL, 'SAYEMA KHATUN', NULL, NULL, 'ASHARIADAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '8946092686', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 27, Raw DOB: 2018', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(114, NULL, NULL, NULL, 107, NULL, NULL, NULL, 'IMAM HASAN', NULL, 'MD MANIRUL ISLAM', NULL, 'SWEETY KHATUN', NULL, '2018-05-30', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8016626994', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 28', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(115, NULL, NULL, NULL, 108, NULL, NULL, NULL, 'SUNNAT SK', NULL, 'MOHOROM ALI', NULL, 'MOMOTA KHATUN', NULL, '2017-09-06', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8945517814', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 29', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(116, NULL, NULL, NULL, 109, NULL, NULL, NULL, 'MAHAMMAD JUNAID HOSSAIN', NULL, 'KALIMUDDIN', NULL, 'SIKHA KHATUN', NULL, '2018-03-20', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7709926922', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 30', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(117, NULL, NULL, NULL, 110, NULL, NULL, NULL, 'ROHIT SEIKH', NULL, 'OSMAN ALI', NULL, 'RAHIMA BIBI', NULL, '2018-12-02', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8343080447', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 31', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(118, NULL, NULL, NULL, 111, NULL, NULL, NULL, 'TAMIM SK', NULL, 'YOUSOF NOBI', NULL, 'NIRMALA KHATUN', NULL, '2018-10-21', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8514940865', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 32', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(119, NULL, NULL, NULL, 112, NULL, NULL, NULL, 'MEHER ALI', NULL, 'FARUK SK', NULL, 'SAIRA KHATUN', NULL, '2018-10-22', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6290286976', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 33', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(120, NULL, NULL, NULL, 113, NULL, NULL, NULL, 'FARHAJ SK', NULL, 'MURAD HOSSAIN', NULL, 'SUKILA KHATUN', NULL, '2019-01-21', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8167060239', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 34', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(121, NULL, NULL, NULL, 114, NULL, NULL, NULL, 'SAFIULLAH SK', NULL, 'JIARUL SEKH', NULL, 'SAMIMA KHATUN', NULL, '2017-06-20', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7864936148', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 35', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(122, NULL, NULL, NULL, 115, NULL, NULL, NULL, 'MD SAKIBUL ISLAM', NULL, 'MD AMINUL ISLAM', NULL, 'RUKSENA KHATUN', NULL, '2019-05-13', 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '7602739028', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 36', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(123, NULL, NULL, NULL, 116, NULL, NULL, NULL, 'JANNAT FARHANA', NULL, 'ABDUL AZIM', NULL, 'SUMAIYA KHATUN', NULL, '2019-07-14', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9635293618', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 37', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(124, NULL, NULL, NULL, 117, NULL, NULL, NULL, 'IBRAHIM SK', NULL, 'TAJRUL HOQUE', NULL, 'CHAINTARA KHATUN', NULL, NULL, 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9134599471', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 38, Raw DOB: 02/0/2019', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(125, NULL, NULL, NULL, 118, NULL, NULL, NULL, 'PROTIK MONDAL', NULL, 'TAPOS KUMAR MONDAL', NULL, 'NISHITA MANDAL', NULL, '2018-11-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9679215021', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 1', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(126, NULL, NULL, NULL, 119, NULL, NULL, NULL, 'SIMRIN SULTANA', NULL, 'HIRAN SK', NULL, 'REBEKA KHATUN', NULL, '2018-09-25', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8653132026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 2', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(127, NULL, NULL, NULL, 120, NULL, NULL, NULL, 'JOBA MONDAL', NULL, 'RUPCHAND MANDAL', NULL, 'KAKOLI MANDAL', NULL, '2017-11-29', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8927457942', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 3', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(128, NULL, NULL, NULL, 121, NULL, NULL, NULL, 'ARMINA KHATUN', NULL, 'MD HASAN ALI', NULL, 'SAYEMA BIBI', NULL, '2016-06-18', 'ASHARIADAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '8609016165', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 4', '2026-12-09 17:21:00', '2026-12-09 17:21:00');
INSERT INTO `studentdbs` (`id`, `studentid`, `uuid_auto`, `admBookNo`, `admSlNo`, `admDate`, `prCls`, `prSch`, `name`, `adhaar`, `fname`, `fadhaar`, `mname`, `madhaar`, `dob`, `vill1`, `vill2`, `post`, `pstn`, `dist`, `pin`, `state`, `mobl1`, `mobl2`, `ssex`, `blood_grp`, `phch`, `relg`, `cste`, `natn`, `accNo`, `ifsc`, `micr`, `bnnm`, `brnm`, `stclass_id`, `stsection_id`, `session_id`, `school_id`, `streason`, `enclass_id`, `ensection_id`, `ensession_id`, `enreason`, `img_ref_profile`, `img_ref_brthcrt`, `img_ref_adhaar`, `user_id`, `crstatus`, `remarks`, `created_at`, `updated_at`) VALUES
(129, NULL, NULL, NULL, 122, NULL, NULL, NULL, 'MRINMOY SAHA', NULL, 'MANIK SAHA', NULL, 'RAKHI SAHA', NULL, '2018-07-15', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9732891885', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 5', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(130, NULL, NULL, NULL, 123, NULL, NULL, NULL, 'RIDOY SK', NULL, 'SABIR HOSSAIN', NULL, 'SABINA HOSSAIN', NULL, '2013-11-28', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9733718576', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 6', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(131, NULL, NULL, NULL, 124, NULL, NULL, NULL, 'SORIF SK', NULL, 'MELLAL HOQUE', NULL, 'RESMINA KHATUN', NULL, '2016-12-31', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8583978173', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 7', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(132, NULL, NULL, NULL, 125, NULL, NULL, NULL, 'TAMANNA ANSARY', NULL, 'LUTFAR RAHMAN', NULL, 'SULTANA KHATUN', NULL, '2018-07-26', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8670472574', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 8', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(133, NULL, NULL, NULL, 126, NULL, NULL, NULL, 'SUMON MONDAL', NULL, 'SAMIR MANDAL', NULL, 'DIPALI MANDAL', NULL, '2017-01-06', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '6297078047', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 9', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(134, NULL, NULL, NULL, 127, NULL, NULL, NULL, 'SABANA KHATUN', NULL, 'MUKTAR ALI', NULL, 'SULTANA KHATUN', NULL, '2017-04-07', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7047011638', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 10', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(135, NULL, NULL, NULL, 128, NULL, NULL, NULL, 'SUMI MONDAL', NULL, 'SUNIL MONDAL', NULL, 'SUCHITRA MONDAL', NULL, '2018-11-17', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8101499212', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 11', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(136, NULL, NULL, NULL, 129, NULL, NULL, NULL, 'TANBIR SK', NULL, 'HASIBUL SK', NULL, 'RASHIDA KHATUN', NULL, '2018-12-04', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8710045608', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 12', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(137, NULL, NULL, NULL, 130, NULL, NULL, NULL, 'SOURAV MANDAL', NULL, 'PANDIT MONDAL', NULL, 'RINKI MONDAL', NULL, '2017-01-04', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7029832032', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 13', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(138, NULL, NULL, NULL, 131, NULL, NULL, NULL, 'MUSKAN', NULL, 'MD MOZZAMMEL HOQUE', NULL, 'ASRAFUNNESHA', NULL, '2019-01-17', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8649872664', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 14', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(139, NULL, NULL, NULL, 132, NULL, NULL, NULL, 'ROHAN SK', NULL, 'HALIM SK', NULL, 'JANNATUN BAKIYA', NULL, NULL, 'ASHARIADAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '7584920979', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 15', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(140, NULL, NULL, NULL, 133, NULL, NULL, NULL, 'IRTIKA RAHMAN', NULL, 'MD INAMUR RAHMAN', NULL, 'RESHMA KHATUN', NULL, '2017-09-20', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8972073133', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 1', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(141, NULL, NULL, NULL, 134, NULL, NULL, NULL, 'YEASIR ARAFAT', NULL, 'MD MITHUN ALI', NULL, 'SABANA YEASMIN', NULL, '2018-03-16', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8972656699', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 2', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(142, NULL, NULL, NULL, 135, NULL, NULL, NULL, 'SARFARAJ ALI', NULL, 'MD ISMAIL HOQUE', NULL, 'MST DULOVE KHATUN', NULL, '2015-06-15', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8609129117', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 3', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(143, NULL, NULL, NULL, 136, NULL, NULL, NULL, 'TAMANNA PARVIN', NULL, 'MD ABDUL GONI', NULL, 'TAMIATUNNESHA', NULL, '2018-02-03', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9679414146', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 4', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(144, NULL, NULL, NULL, 137, NULL, NULL, NULL, 'ALIYA KHATUN', NULL, 'MD AMINUL ISLAM', NULL, 'RUKSENA KHATUN', NULL, '2017-08-02', 'ASHARIADAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '7602739028', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 5', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(145, NULL, NULL, NULL, 138, NULL, NULL, NULL, 'JERIN SULTANA', NULL, 'MANUYAR HOSSAIN', NULL, 'RINA KHATUN', NULL, '2017-07-22', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9635694276', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 6', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(146, NULL, NULL, NULL, 139, NULL, NULL, NULL, 'SIMRAN KHATUN', NULL, 'KABIRUL ISLAM', NULL, 'SIKHA BIBI', NULL, '2018-01-24', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7077930153', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 7', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(147, NULL, NULL, NULL, 140, NULL, NULL, NULL, 'NASHIB SEKH', NULL, 'ASRAFIL HOQUE', NULL, 'KAMRUNNESHA', NULL, '2017-11-14', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7005412717', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 8', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(148, NULL, NULL, NULL, 141, NULL, NULL, NULL, 'HALIMA KHATUN', NULL, 'KABIRUL ISLAM', NULL, 'SIKHA BIBI', NULL, '2018-01-24', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7077930153', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 9', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(149, NULL, NULL, NULL, 142, NULL, NULL, NULL, 'TANIYA SULTANA', NULL, 'HIRAN SK', NULL, 'REBEKA KHATUN', NULL, NULL, 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8653132026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 10', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(150, NULL, NULL, NULL, 143, NULL, NULL, NULL, 'ALIYA GULJAR', NULL, 'ABDUL MOMIN', NULL, 'KHADIJA KHATUN', NULL, '2017-12-21', 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '8967388467', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 11', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(151, NULL, NULL, NULL, 144, NULL, NULL, NULL, 'TAMIM HASAN', NULL, 'MD ABDUL GONI', NULL, 'TAMIATUNNESHA', NULL, '2018-02-03', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9679414146', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 12', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(152, NULL, NULL, NULL, 145, NULL, NULL, NULL, 'RIMI MONDAL', NULL, 'BISWAJIT MONDAL', NULL, 'CHANCHALA MANDAL', NULL, '2018-11-02', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9002653225', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 13', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(153, NULL, NULL, NULL, 146, NULL, NULL, NULL, 'KHUSI MONDAL', NULL, 'SUSHANTA MONDAL', NULL, 'FAHMIDA YEASMIN', NULL, NULL, 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9635085165', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 14, Raw DOB: 29/08/20107', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(154, NULL, NULL, NULL, 147, NULL, NULL, NULL, 'RONO MONDAL', NULL, 'BHIM MANDAL', NULL, 'JOYTSNA MONDAL', NULL, '2017-04-20', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9933090492', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 15', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(155, NULL, NULL, NULL, 148, NULL, NULL, NULL, 'ASIYA KHATUN', NULL, 'MD ALAMIN SK', NULL, 'TOHOMINA BIBI', NULL, '2017-03-12', 'ASHARIDAHA', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '7001330125', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 16', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(156, NULL, NULL, NULL, 149, NULL, NULL, NULL, 'AIMIN', NULL, 'MD ALMIN HOQUE', NULL, 'SULTANA KHATUN', NULL, NULL, 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '9679030402', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 17', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(157, NULL, NULL, NULL, 150, NULL, NULL, NULL, 'ISMAIL', NULL, 'ABU HENA', NULL, 'SIRINA KHATUN', NULL, '2017-11-28', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8609411419', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 18', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(158, NULL, NULL, NULL, 151, NULL, NULL, NULL, 'AHNAF ABID', NULL, 'MD AFGAN ALI', NULL, 'MST NASIMA KHATUN', NULL, '2017-09-28', 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '8327573041', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 19', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(159, NULL, NULL, NULL, 152, NULL, NULL, NULL, 'SARMIN SULTANA', NULL, 'SURAMIN SK', NULL, 'AJEMA KHATUN', NULL, '2017-06-12', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8670860500', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 20', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(160, NULL, NULL, NULL, 153, NULL, NULL, NULL, 'MUNTASHIR RAHMAN', NULL, 'MUSTAFIZUR RAHMAN', NULL, 'NABANITA DUTTA', NULL, '2016-04-15', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9002256124', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 1', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(161, NULL, NULL, NULL, 154, NULL, NULL, NULL, 'RANBIR', NULL, 'BAJLUR RAHMAN', NULL, 'MAJKURA KHATUN', NULL, '2016-12-11', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8972706781', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 2', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(162, NULL, NULL, NULL, 155, NULL, NULL, NULL, 'ARPAN MONDAL', NULL, 'ADHIR MONDAL', NULL, 'MANASI MONDAL', NULL, '2016-02-19', 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8597582955', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 3', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(163, NULL, NULL, NULL, 156, NULL, NULL, NULL, 'TANIA KHATUN', NULL, 'TAHIR HOSSAIN', NULL, 'ASRAFUNNESHA KHATUN', NULL, '2016-09-30', 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '7001855529', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 4', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(164, NULL, NULL, NULL, 157, NULL, NULL, NULL, 'SHAHRUK NAWAJ', NULL, 'NABI SK', NULL, 'TASMIRA BIBI', NULL, NULL, 'MANIKCHAK', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9800415447', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 5', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(165, NULL, NULL, NULL, 158, NULL, NULL, NULL, 'NOURIN HASAN', NULL, 'MD NIJAMUDDIN', NULL, 'ARIFA KHATUN', NULL, '2016-04-06', 'KAHARPARA', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9547179177', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 6', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(166, NULL, NULL, NULL, 159, NULL, NULL, NULL, 'OWNG MONDAL', NULL, 'MONOJ KUMAR MONDAL', NULL, 'MOUSUMI MONDAL', NULL, '2017-01-01', 'BAUSMARI', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '8436066528', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 7', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(167, NULL, NULL, NULL, 160, NULL, NULL, NULL, 'AROJIT MONDAL', NULL, NULL, NULL, NULL, NULL, NULL, 'BAUSMARY', NULL, 'MANIKCHAK', 'LALGOLA', 'MSD', '742148', NULL, '9800964510', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 8', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(168, NULL, NULL, NULL, 161, NULL, NULL, NULL, 'ROUSANARA KHATUN', NULL, 'ABDUL RAHIM', NULL, 'MERINA KHATUN', NULL, '2016-05-07', 'SABDALPUR', NULL, 'ASHARIADAHA', 'LALGOLA', 'MSD', '742148', NULL, '8159999780', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 9', '2026-12-09 17:21:00', '2026-12-09 17:21:00'),
(169, NULL, NULL, NULL, 162, NULL, NULL, NULL, 'NAFISA SULTANA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 1, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'Roll No: 10', '2026-12-09 17:21:00', '2026-12-09 17:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `subject_type_id` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `description`, `order_index`, `subject_type_id`, `school_id`, `session_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'Bengali', 'English subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'English', 'English subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(3, 'Mathematics', 'Mathematics subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(4, 'General Knowledge', 'General Knowledge subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(5, 'Three in One', 'Three in One subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(6, 'Environment', 'Environment subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(7, 'History', 'History subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(8, 'Computer', 'Computer subject', NULL, 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(9, 'Physical Education', 'Physical Education subject', NULL, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(10, 'Drawing', 'Drawing subject', NULL, 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `subject_teacher`
--

CREATE TABLE `subject_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subject_types`
--

CREATE TABLE `subject_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` int(10) UNSIGNED DEFAULT NULL,
  `school_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` int(10) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `approved_by` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_finalized` tinyint(1) DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subject_types`
--

INSERT INTO `subject_types` (`id`, `name`, `description`, `order_index`, `school_id`, `session_id`, `user_id`, `approved_by`, `is_active`, `is_finalized`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'Written', 'Written subjects', 1, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(2, 'Oral', 'Oral subjects', 2, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 06:15:56', '2026-12-14 06:15:56'),
(3, 'Summative', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 08:09:45', '2026-12-14 08:09:45'),
(4, 'Formative', NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, NULL, NULL, '2026-12-14 08:09:45', '2026-12-14 08:09:45');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nickName` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobno` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `desig` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hqual` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `train_qual` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `extra_qual` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `main_subject_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prev_session_pk` int(11) DEFAULT NULL,
  `img_ref` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `session_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `nickName`, `mobno`, `desig`, `hqual`, `train_qual`, `extra_qual`, `main_subject_id`, `notes`, `prev_session_pk`, `img_ref`, `status`, `remark`, `user_id`, `is_active`, `session_id`, `school_id`, `created_at`, `updated_at`) VALUES
(1, 'SuperAdmin Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 0, 0, NULL, NULL),
(2, 'Admin Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 0, 0, NULL, NULL),
(3, 'Office Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, 0, 0, NULL, NULL),
(4, 'SubAdmin Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 1, 0, 0, NULL, NULL),
(5, 'User Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, 0, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` int(11) NOT NULL DEFAULT 0,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `teacher_id` int(11) NOT NULL DEFAULT 0,
  `studentdb_id` int(11) NOT NULL DEFAULT 0,
  `is_requested` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `google_id`, `remember_token`, `role_id`, `status`, `teacher_id`, `studentdb_id`, `is_requested`, `created_at`, `updated_at`) VALUES
(1, 'User', 'user@gmail.com', '2024-09-03 15:20:23', '$2y$10$4I/GqH1X6xaHOsaz6IaFSOQWGD1Z3rdIR9SVmFgcV43Y4UNqwaSuq', NULL, NULL, 1, 'active', 5, 0, 0, '2024-06-25 01:25:42', '2024-09-18 17:50:37'),
(2, 'Sub Admin', 'subadmin@gmail.com', '2024-09-22 15:20:18', '$2y$10$xWBR2C70wr16W8fafFcJyubTs67NqEhWLKGjeycBmuONYzegtw59e', NULL, NULL, 2, 'active', 4, 0, 0, '2024-06-25 01:26:13', '2024-06-25 01:26:13'),
(3, 'Office Staff', 'office@gmail.com', '2024-09-12 02:57:29', '$2y$10$Q/4X2YbvQ7YYrCNFaEKpxuX4ONaflkCJQYc0JgH75C3c4MrnXsPiq', NULL, '5usAMiOUDBeBXpsy9QBsZSEpNN6SlfiSgDTzyztjznaDpnku6K5f3IqyDs7X', 3, 'active', 3, 0, 0, '2024-06-25 01:26:49', '2024-09-12 09:33:25'),
(4, 'Admin', 'admin@gmail.com', '2024-09-23 15:20:02', '$2y$10$RyE2pp17XVshwHlqHzJSN.jiHAFqrX1aqIydx2zaW/7eYrdGDwoxy', NULL, 'I8nC62oQAmNr9ppsVmSSkBuFsqOMhdw4T6R8IsF6D5V1JH7DUvmpFZ15FzJW', 4, 'active', 2, 0, 0, '2024-06-25 01:27:21', '2024-06-25 01:27:21'),
(5, 'Super Admin', 'supadmin@gmail.com', '2024-09-23 15:20:02', '$2y$10$RyE2pp17XVshwHlqHzJSN.jiHAFqrX1aqIydx2zaW/7eYrdGDwoxy', NULL, 'WMptTtuOrpyyGXf1HZAuhQfj23saCMeRZglmDZlEOfOUWoOIgwMEB2ONvtw9', 5, 'active', 1, 0, 0, '2024-06-25 01:27:21', '2024-06-25 01:27:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `exam01_names`
--
ALTER TABLE `exam01_names`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam02_types`
--
ALTER TABLE `exam02_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam03_parts`
--
ALTER TABLE `exam03_parts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam04_modes`
--
ALTER TABLE `exam04_modes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam05_details`
--
ALTER TABLE `exam05_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam06_class_subjects`
--
ALTER TABLE `exam06_class_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam06_class_subjects_myclass_section_id_foreign` (`myclass_section_id`);

--
-- Indexes for table `exam07_ansscr_dists`
--
ALTER TABLE `exam07_ansscr_dists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam08_grades`
--
ALTER TABLE `exam08_grades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam09_schedule_rooms`
--
ALTER TABLE `exam09_schedule_rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam10_marks_entries`
--
ALTER TABLE `exam10_marks_entries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam11_question_papers`
--
ALTER TABLE `exam11_question_papers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fee_particulars`
--
ALTER TABLE `fee_particulars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `myclasses`
--
ALTER TABLE `myclasses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `myclass_sections`
--
ALTER TABLE `myclass_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `myclass_subjects`
--
ALTER TABLE `myclass_subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session_events`
--
ALTER TABLE `session_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session_event_categories`
--
ALTER TABLE `session_event_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session_event_schedules`
--
ALTER TABLE `session_event_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentcrs`
--
ALTER TABLE `studentcrs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentdbs`
--
ALTER TABLE `studentdbs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subject_types`
--
ALTER TABLE `subject_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `exam01_names`
--
ALTER TABLE `exam01_names`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam02_types`
--
ALTER TABLE `exam02_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam03_parts`
--
ALTER TABLE `exam03_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam04_modes`
--
ALTER TABLE `exam04_modes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam05_details`
--
ALTER TABLE `exam05_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `exam06_class_subjects`
--
ALTER TABLE `exam06_class_subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `exam07_ansscr_dists`
--
ALTER TABLE `exam07_ansscr_dists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam08_grades`
--
ALTER TABLE `exam08_grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam09_schedule_rooms`
--
ALTER TABLE `exam09_schedule_rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam10_marks_entries`
--
ALTER TABLE `exam10_marks_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `exam11_question_papers`
--
ALTER TABLE `exam11_question_papers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_particulars`
--
ALTER TABLE `fee_particulars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `myclasses`
--
ALTER TABLE `myclasses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `myclass_sections`
--
ALTER TABLE `myclass_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `myclass_subjects`
--
ALTER TABLE `myclass_subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `session_events`
--
ALTER TABLE `session_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `session_event_categories`
--
ALTER TABLE `session_event_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `session_event_schedules`
--
ALTER TABLE `session_event_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `studentcrs`
--
ALTER TABLE `studentcrs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `studentdbs`
--
ALTER TABLE `studentdbs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subject_types`
--
ALTER TABLE `subject_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `exam06_class_subjects`
--
ALTER TABLE `exam06_class_subjects`
  ADD CONSTRAINT `exam06_class_subjects_myclass_section_id_foreign` FOREIGN KEY (`myclass_section_id`) REFERENCES `myclass_sections` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
