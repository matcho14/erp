-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2026 at 01:51 PM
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
-- Database: `erp_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_en` varchar(255) DEFAULT NULL,
  `type` enum('asset','liability','equity','revenue','expense') NOT NULL,
  `nature` enum('debit','credit') NOT NULL,
  `level` enum('main','sub','detail') NOT NULL DEFAULT 'detail',
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `allow_posting` tinyint(1) NOT NULL DEFAULT 1,
  `opening_balance` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `balance_side` enum('debit','credit') NOT NULL DEFAULT 'debit',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `code`, `name`, `name_en`, `type`, `nature`, `level`, `parent_id`, `is_active`, `allow_posting`, `opening_balance`, `balance_side`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1', 'الأصول', NULL, 'asset', 'debit', 'main', NULL, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(2, '1-1', 'الأصول المتداولة', NULL, 'asset', 'debit', 'sub', 1, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(3, '1-1-1', 'الخزينة النقدية', NULL, 'asset', 'debit', 'detail', 2, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(4, '1-1-2', 'البنوك', NULL, 'asset', 'debit', 'sub', 2, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(5, '1-1-2-1', 'البنك الأهلي', NULL, 'asset', 'debit', 'detail', 4, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(6, '1-1-2-2', 'بنك مصر', NULL, 'asset', 'debit', 'detail', 4, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(7, '1-1-3', 'العملاء والمدينون', NULL, 'asset', 'debit', 'sub', 2, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(8, '1-1-3-1', 'العملاء', NULL, 'asset', 'debit', 'detail', 7, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(9, '1-1-3-2', 'أوراق القبض', NULL, 'asset', 'debit', 'detail', 7, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(10, '1-1-4', 'المخزون', NULL, 'asset', 'debit', 'sub', 2, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(11, '1-1-4-1', 'مخزون البضاعة', NULL, 'asset', 'debit', 'detail', 10, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(12, '1-1-5', 'مصروفات مدفوعة مقدماً', NULL, 'asset', 'debit', 'detail', 2, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(13, '1-1-6', 'ضريبة القيمة المضافة المدفوعة', NULL, 'asset', 'debit', 'detail', 2, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(14, '1-2', 'الأصول غير المتداولة', NULL, 'asset', 'debit', 'sub', 1, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(15, '1-2-1', 'الأصول الثابتة', NULL, 'asset', 'debit', 'sub', 14, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(16, '1-2-1-1', 'الأراضي', NULL, 'asset', 'debit', 'detail', 15, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(17, '1-2-1-2', 'المباني والإنشاءات', NULL, 'asset', 'debit', 'detail', 15, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(18, '1-2-1-3', 'الآلات والمعدات', NULL, 'asset', 'debit', 'detail', 15, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(19, '1-2-1-4', 'السيارات ووسائل النقل', NULL, 'asset', 'debit', 'detail', 15, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(20, '1-2-1-5', 'الأثاث والتجهيزات', NULL, 'asset', 'debit', 'detail', 15, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(21, '1-2-1-6', 'أجهزة الحاسب الآلي', NULL, 'asset', 'debit', 'detail', 15, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(22, '1-2-2', 'مجمع إهلاك الأصول الثابتة', NULL, 'asset', 'credit', 'sub', 14, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(23, '1-2-2-1', 'مجمع إهلاك المباني', NULL, 'asset', 'credit', 'detail', 22, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(24, '1-2-2-2', 'مجمع إهلاك الآلات والمعدات', NULL, 'asset', 'credit', 'detail', 22, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(25, '1-2-2-3', 'مجمع إهلاك السيارات', NULL, 'asset', 'credit', 'detail', 22, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(26, '1-2-2-4', 'مجمع إهلاك الأثاث', NULL, 'asset', 'credit', 'detail', 22, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(27, '1-2-2-5', 'مجمع إهلاك أجهزة الحاسب', NULL, 'asset', 'credit', 'detail', 22, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(28, '2', 'الخصوم', NULL, 'liability', 'credit', 'main', NULL, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(29, '2-1', 'الخصوم المتداولة', NULL, 'liability', 'credit', 'sub', 28, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(30, '2-1-1', 'الموردون والدائنون', NULL, 'liability', 'credit', 'sub', 29, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(31, '2-1-1-1', 'الموردون', NULL, 'liability', 'credit', 'detail', 30, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(32, '2-1-1-2', 'أوراق الدفع', NULL, 'liability', 'credit', 'detail', 30, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(33, '2-1-2', 'ضريبة القيمة المضافة المحصلة', NULL, 'liability', 'credit', 'detail', 29, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(34, '2-1-3', 'ضرائب الدخل المستحقة', NULL, 'liability', 'credit', 'detail', 29, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(35, '2-1-4', 'مصروفات مستحقة', NULL, 'liability', 'credit', 'detail', 29, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(36, '2-1-5', 'إيرادات مقدمة', NULL, 'liability', 'credit', 'detail', 29, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(37, '2-2', 'الخصوم طويلة الأجل', NULL, 'liability', 'credit', 'sub', 28, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08', NULL),
(38, '2-2-1', 'القروض طويلة الأجل', NULL, 'liability', 'credit', 'detail', 37, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(39, '2-2-2', 'التزامات التأجير التمويلي', NULL, 'liability', 'credit', 'detail', 37, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(40, '3', 'حقوق الملكية', NULL, 'equity', 'credit', 'main', NULL, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(41, '3-1', 'رأس المال', NULL, 'equity', 'credit', 'detail', 40, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(42, '3-2', 'الأرباح المحتجزة', NULL, 'equity', 'credit', 'detail', 40, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(43, '3-3', 'صافي الربح / الخسارة', NULL, 'equity', 'credit', 'detail', 40, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(44, '3-4', 'الاحتياطيات', NULL, 'equity', 'credit', 'detail', 40, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(45, '4', 'الإيرادات', NULL, 'revenue', 'credit', 'main', NULL, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(46, '4-1', 'إيرادات المبيعات', NULL, 'revenue', 'credit', 'sub', 45, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(47, '4-1-1', 'المبيعات', NULL, 'revenue', 'credit', 'detail', 46, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(48, '4-1-2', 'مرتجعات المبيعات', NULL, 'revenue', 'debit', 'detail', 46, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(49, '4-1-3', 'خصومات المبيعات', NULL, 'revenue', 'debit', 'detail', 46, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(50, '4-2', 'إيرادات أخرى', NULL, 'revenue', 'credit', 'sub', 45, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(51, '4-2-1', 'إيرادات أرباح استثمارات', NULL, 'revenue', 'credit', 'detail', 50, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(52, '4-2-2', 'فوائد دائنة', NULL, 'revenue', 'credit', 'detail', 50, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(53, '4-2-3', 'إيرادات أخرى متنوعة', NULL, 'revenue', 'credit', 'detail', 50, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(54, '5', 'المصروفات', NULL, 'expense', 'debit', 'main', NULL, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(55, '5-1', 'تكلفة البضاعة المباعة', NULL, 'expense', 'debit', 'sub', 54, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(56, '5-1-1', 'تكلفة البضاعة المباعة', NULL, 'expense', 'debit', 'detail', 55, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(57, '5-1-2', 'مشتريات البضاعة', NULL, 'expense', 'debit', 'detail', 55, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(58, '5-1-3', 'مرتجعات المشتريات', NULL, 'expense', 'credit', 'detail', 55, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(59, '5-2', 'المصروفات التشغيلية', NULL, 'expense', 'debit', 'sub', 54, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(60, '5-2-1', 'الرواتب والأجور', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(61, '5-2-2', 'الإيجارات', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(62, '5-2-3', 'الكهرباء والمياه', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(63, '5-2-4', 'الاتصالات والإنترنت', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(64, '5-2-5', 'مصروفات النقل والمواصلات', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(65, '5-2-6', 'مصروفات الإهلاك', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(66, '5-2-7', 'التأمينات والرسوم', NULL, 'expense', 'debit', 'detail', 59, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(67, '5-3', 'المصروفات الإدارية والعمومية', NULL, 'expense', 'debit', 'sub', 54, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(68, '5-3-1', 'مصروفات إدارية متنوعة', NULL, 'expense', 'debit', 'detail', 67, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(69, '5-3-2', 'مصروفات قرطاسية ومكتبية', NULL, 'expense', 'debit', 'detail', 67, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(70, '5-3-3', 'مصروفات الضيافة والترفيه', NULL, 'expense', 'debit', 'detail', 67, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(71, '5-4', 'المصروفات التمويلية', NULL, 'expense', 'debit', 'sub', 54, 1, 0, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(72, '5-4-1', 'فوائد القروض والبنوك', NULL, 'expense', 'debit', 'detail', 71, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL),
(73, '5-4-2', 'عمولات بنكية', NULL, 'expense', 'debit', 'detail', 71, 1, 1, 0.0000, 'debit', NULL, '2026-04-20 16:49:09', '2026-04-20 16:49:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `iban` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'EGP',
  `opening_balance` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `current_balance` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `type` enum('bank','cash') NOT NULL DEFAULT 'bank',
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('customer','supplier','both') NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `commercial_name` varchar(255) DEFAULT NULL,
  `tax_number` varchar(255) DEFAULT NULL,
  `commercial_register` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'مصر',
  `credit_limit` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `credit_days` int(11) NOT NULL DEFAULT 0,
  `opening_balance` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `opening_balance_type` enum('debit','credit') NOT NULL DEFAULT 'debit',
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `expense_date` date NOT NULL,
  `amount` decimal(18,4) NOT NULL,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL,
  `bank_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('draft','posted','cancelled') NOT NULL DEFAULT 'draft',
  `journal_entry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `receipt_image` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `fiscal_years`
--

CREATE TABLE `fiscal_years` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('open','closed') NOT NULL DEFAULT 'open',
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fiscal_years`
--

INSERT INTO `fiscal_years` (`id`, `name`, `start_date`, `end_date`, `status`, `is_current`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'السنة المالية 2025', '2025-01-01', '2025-12-31', 'closed', 0, NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08'),
(2, 'السنة المالية 2026', '2026-01-01', '2026-12-31', 'open', 1, NULL, '2026-04-20 16:49:08', '2026-04-20 16:49:08');

-- --------------------------------------------------------

--
-- Table structure for table `fixed_assets`
--

CREATE TABLE `fixed_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('land','buildings','machinery','vehicles','furniture','computers','other') NOT NULL,
  `purchase_date` date NOT NULL,
  `purchase_cost` decimal(18,4) NOT NULL,
  `salvage_value` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `useful_life_years` int(11) NOT NULL,
  `depreciation_method` enum('straight_line','declining_balance') NOT NULL DEFAULT 'straight_line',
  `depreciation_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `accumulated_depreciation` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `net_book_value` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `status` enum('active','disposed','under_maintenance') NOT NULL DEFAULT 'active',
  `disposal_date` date DEFAULT NULL,
  `disposal_value` decimal(18,4) DEFAULT NULL,
  `asset_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `depreciation_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accumulated_dep_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `journal_entries`
--

CREATE TABLE `journal_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `entry_date` date NOT NULL,
  `description` varchar(255) NOT NULL,
  `type` enum('manual','sales_invoice','purchase_invoice','payment','opening','depreciation','adjustment') NOT NULL DEFAULT 'manual',
  `status` enum('draft','posted','reversed') NOT NULL DEFAULT 'draft',
  `fiscal_year_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `posted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `posted_at` timestamp NULL DEFAULT NULL,
  `source_type` varchar(255) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `journal_entry_lines`
--

CREATE TABLE `journal_entry_lines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `journal_entry_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `debit` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `credit` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `description` varchar(255) DEFAULT NULL,
  `contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(4, '2026_04_20_183836_create_accounts_table', 1),
(5, '2026_04_20_183837_create_fiscal_years_table', 1),
(6, '2026_04_20_183838_create_journal_entries_table', 1),
(7, '2026_04_20_183838_create_journal_entry_lines_table', 1),
(8, '2026_04_20_183839_create_contacts_table', 1),
(9, '2026_04_20_183840_create_product_categories_table', 1),
(10, '2026_04_20_183840_create_warehouses_table', 1),
(11, '2026_04_20_183841_create_products_table', 1),
(12, '2026_04_20_183842_create_purchase_orders_table', 1),
(13, '2026_04_20_183843_create_purchase_invoices_table', 1),
(14, '2026_04_20_183843_create_purchase_order_items_table', 1),
(15, '2026_04_20_183844_create_purchase_invoice_items_table', 1),
(16, '2026_04_20_183845_create_sales_orders_table', 1),
(17, '2026_04_20_183846_create_sales_invoices_table', 1),
(18, '2026_04_20_183846_create_sales_order_items_table', 1),
(19, '2026_04_20_183847_create_sales_invoice_items_table', 1),
(20, '2026_04_20_183848_create_fixed_assets_table', 1),
(21, '2026_04_20_183848_create_stock_movements_table', 1),
(22, '2026_04_20_183849_create_bank_accounts_table', 1),
(23, '2026_04_20_183850_create_payment_vouchers_table', 1),
(24, '2026_04_20_183851_create_expense_categories_table', 1),
(25, '2026_04_20_183851_create_expenses_table', 1),
(26, '2026_04_20_183852_create_taxes_table', 1),
(27, '2026_04_20_183853_add_fields_to_users_table', 1);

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
-- Table structure for table `payment_vouchers`
--

CREATE TABLE `payment_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `type` enum('receipt','payment') NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(18,4) NOT NULL,
  `payment_method` enum('cash','bank_transfer','cheque','other') NOT NULL DEFAULT 'cash',
  `bank_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cheque_number` varchar(255) DEFAULT NULL,
  `cheque_date` date DEFAULT NULL,
  `contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `source_type` varchar(255) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('draft','posted','cancelled') NOT NULL DEFAULT 'draft',
  `journal_entry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `name_en` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` enum('product','service') NOT NULL DEFAULT 'product',
  `unit` varchar(255) NOT NULL,
  `cost_price` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `selling_price` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `current_stock` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `min_stock` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `max_stock` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `inventory_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sales_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cogs_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tax_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `track_inventory` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_invoices`
--

CREATE TABLE `purchase_invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `supplier_invoice_number` varchar(255) DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `warehouse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('draft','posted','partial_paid','paid','cancelled') NOT NULL DEFAULT 'draft',
  `subtotal` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `paid_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `remaining_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `currency` varchar(255) NOT NULL DEFAULT 'EGP',
  `journal_entry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_invoice_items`
--

CREATE TABLE `purchase_invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_invoice_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `quantity` decimal(18,4) NOT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `unit_price` decimal(18,4) NOT NULL,
  `discount_percent` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_date` date NOT NULL,
  `expected_date` date DEFAULT NULL,
  `status` enum('draft','sent','partial','received','cancelled') NOT NULL DEFAULT 'draft',
  `subtotal` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `currency` varchar(255) NOT NULL DEFAULT 'EGP',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `quantity` decimal(18,4) NOT NULL,
  `received_quantity` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `unit_price` decimal(18,4) NOT NULL,
  `discount_percent` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_invoices`
--

CREATE TABLE `sales_invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `warehouse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `type` enum('invoice','credit_note') NOT NULL DEFAULT 'invoice',
  `status` enum('draft','posted','partial_paid','paid','cancelled') NOT NULL DEFAULT 'draft',
  `subtotal` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `paid_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `remaining_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `currency` varchar(255) NOT NULL DEFAULT 'EGP',
  `journal_entry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_invoice_items`
--

CREATE TABLE `sales_invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_invoice_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `quantity` decimal(18,4) NOT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `unit_price` decimal(18,4) NOT NULL,
  `cost_price` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `discount_percent` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_orders`
--

CREATE TABLE `sales_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_date` date NOT NULL,
  `expected_date` date DEFAULT NULL,
  `status` enum('draft','confirmed','partial','delivered','cancelled') NOT NULL DEFAULT 'draft',
  `subtotal` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `currency` varchar(255) NOT NULL DEFAULT 'EGP',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales_order_items`
--

CREATE TABLE `sales_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `quantity` decimal(18,4) NOT NULL,
  `delivered_quantity` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `unit_price` decimal(18,4) NOT NULL,
  `discount_percent` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `discount_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `tax_rate` decimal(8,4) NOT NULL DEFAULT 0.0000,
  `tax_amount` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total` decimal(18,4) NOT NULL,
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
('oHXF9mwZLQVjTjEufpfRtKLHvw8OWgmAQ5AGGg57', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiY3EwTlhmM24yaDZnd1NDTkdWa3FSWUd2MmRmc3Zyd1hzY0RFRXNkbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1776714625),
('ZjFrgE9Wb5NXjVoZLmCv2EBK9XmlteHzYFvQ77zD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWmVpTDdIcDk3eHVaZ2J1WDRiQlNhVnU3WUNQME5PN3dZRU1WcXRVNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1776711996);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference` varchar(255) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('purchase_in','sales_out','purchase_return','sales_return','transfer_in','transfer_out','adjustment_in','adjustment_out','opening') NOT NULL,
  `quantity` decimal(18,4) NOT NULL,
  `unit_cost` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `total_cost` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `quantity_before` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `quantity_after` decimal(18,4) NOT NULL DEFAULT 0.0000,
  `movement_date` date NOT NULL,
  `source_type` varchar(255) DEFAULT NULL,
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `taxes`
--

CREATE TABLE `taxes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `rate` decimal(8,4) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `applies_to` enum('sales','purchases','both') NOT NULL DEFAULT 'both',
  `sales_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` enum('superadmin','admin','accountant','sales','purchases','warehouse') NOT NULL DEFAULT 'accountant',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `avatar` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `is_active`, `avatar`, `job_title`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'مدير النظام', 'matcho1419@gmail.com', '01000000000', 'superadmin', 1, NULL, 'مدير النظام', NULL, '$2y$12$CX6kISLdCnX7xC64rAGqieOYPDRnItVLHNyM9Uew0FzPGtW4rkdt2', 'hJf8mfNixfrT6SpbDvvl3ox9Mdy97BuEoN5gr6gW1DWNIj0Q9oWw2bvKv16H', '2026-04-20 16:49:08', '2026-04-20 17:04:12');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `manager_name` varchar(255) DEFAULT NULL,
  `account_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_code_unique` (`code`),
  ADD KEY `accounts_parent_id_foreign` (`parent_id`),
  ADD KEY `accounts_type_is_active_index` (`type`,`is_active`);

--
-- Indexes for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bank_accounts_account_id_foreign` (`account_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contacts_code_unique` (`code`),
  ADD KEY `contacts_account_id_foreign` (`account_id`),
  ADD KEY `contacts_type_is_active_index` (`type`,`is_active`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expenses_reference_unique` (`reference`),
  ADD KEY `expenses_category_id_foreign` (`category_id`),
  ADD KEY `expenses_bank_account_id_foreign` (`bank_account_id`),
  ADD KEY `expenses_created_by_foreign` (`created_by`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expense_categories_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fixed_assets`
--
ALTER TABLE `fixed_assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fixed_assets_code_unique` (`code`),
  ADD KEY `fixed_assets_created_by_foreign` (`created_by`);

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
-- Indexes for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `journal_entries_reference_unique` (`reference`),
  ADD KEY `journal_entries_source_type_source_id_index` (`source_type`,`source_id`),
  ADD KEY `journal_entries_fiscal_year_id_foreign` (`fiscal_year_id`),
  ADD KEY `journal_entries_created_by_foreign` (`created_by`),
  ADD KEY `journal_entries_posted_by_foreign` (`posted_by`),
  ADD KEY `journal_entries_entry_date_status_index` (`entry_date`,`status`);

--
-- Indexes for table `journal_entry_lines`
--
ALTER TABLE `journal_entry_lines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `journal_entry_lines_account_id_foreign` (`account_id`),
  ADD KEY `journal_entry_lines_journal_entry_id_account_id_index` (`journal_entry_id`,`account_id`);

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
-- Indexes for table `payment_vouchers`
--
ALTER TABLE `payment_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_vouchers_reference_unique` (`reference`),
  ADD KEY `payment_vouchers_source_type_source_id_index` (`source_type`,`source_id`),
  ADD KEY `payment_vouchers_bank_account_id_foreign` (`bank_account_id`),
  ADD KEY `payment_vouchers_contact_id_foreign` (`contact_id`),
  ADD KEY `payment_vouchers_journal_entry_id_foreign` (`journal_entry_id`),
  ADD KEY `payment_vouchers_created_by_foreign` (`created_by`),
  ADD KEY `payment_vouchers_type_payment_date_status_index` (`type`,`payment_date`,`status`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_code_unique` (`code`),
  ADD UNIQUE KEY `products_barcode_unique` (`barcode`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_categories_code_unique` (`code`),
  ADD KEY `product_categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_invoices_reference_unique` (`reference`),
  ADD KEY `purchase_invoices_supplier_id_foreign` (`supplier_id`),
  ADD KEY `purchase_invoices_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `purchase_invoices_journal_entry_id_foreign` (`journal_entry_id`),
  ADD KEY `purchase_invoices_created_by_foreign` (`created_by`);

--
-- Indexes for table `purchase_invoice_items`
--
ALTER TABLE `purchase_invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_invoice_items_purchase_invoice_id_foreign` (`purchase_invoice_id`),
  ADD KEY `purchase_invoice_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purchase_orders_reference_unique` (`reference`),
  ADD KEY `purchase_orders_supplier_id_foreign` (`supplier_id`),
  ADD KEY `purchase_orders_created_by_foreign` (`created_by`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_order_items_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `purchase_order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `sales_invoices`
--
ALTER TABLE `sales_invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_invoices_reference_unique` (`reference`),
  ADD KEY `sales_invoices_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_invoices_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `sales_invoices_journal_entry_id_foreign` (`journal_entry_id`),
  ADD KEY `sales_invoices_created_by_foreign` (`created_by`);

--
-- Indexes for table `sales_invoice_items`
--
ALTER TABLE `sales_invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_invoice_items_sales_invoice_id_foreign` (`sales_invoice_id`),
  ADD KEY `sales_invoice_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_orders_reference_unique` (`reference`),
  ADD KEY `sales_orders_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_orders_created_by_foreign` (`created_by`);

--
-- Indexes for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_order_items_sales_order_id_foreign` (`sales_order_id`),
  ADD KEY `sales_order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stock_movements_reference_unique` (`reference`),
  ADD KEY `stock_movements_source_type_source_id_index` (`source_type`,`source_id`),
  ADD KEY `stock_movements_warehouse_id_foreign` (`warehouse_id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `stock_movements_product_id_warehouse_id_movement_date_index` (`product_id`,`warehouse_id`,`movement_date`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warehouses_code_unique` (`code`),
  ADD KEY `warehouses_account_id_foreign` (`account_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fixed_assets`
--
ALTER TABLE `fixed_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `journal_entries`
--
ALTER TABLE `journal_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `journal_entry_lines`
--
ALTER TABLE `journal_entry_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `payment_vouchers`
--
ALTER TABLE `payment_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_invoice_items`
--
ALTER TABLE `purchase_invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_invoices`
--
ALTER TABLE `sales_invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_invoice_items`
--
ALTER TABLE `sales_invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_orders`
--
ALTER TABLE `sales_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD CONSTRAINT `bank_accounts_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`),
  ADD CONSTRAINT `expenses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`),
  ADD CONSTRAINT `expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `fixed_assets`
--
ALTER TABLE `fixed_assets`
  ADD CONSTRAINT `fixed_assets_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD CONSTRAINT `journal_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `journal_entries_fiscal_year_id_foreign` FOREIGN KEY (`fiscal_year_id`) REFERENCES `fiscal_years` (`id`),
  ADD CONSTRAINT `journal_entries_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `journal_entry_lines`
--
ALTER TABLE `journal_entry_lines`
  ADD CONSTRAINT `journal_entry_lines_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`),
  ADD CONSTRAINT `journal_entry_lines_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_vouchers`
--
ALTER TABLE `payment_vouchers`
  ADD CONSTRAINT `payment_vouchers_bank_account_id_foreign` FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts` (`id`),
  ADD CONSTRAINT `payment_vouchers_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`),
  ADD CONSTRAINT `payment_vouchers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `payment_vouchers_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `product_categories` (`id`);

--
-- Constraints for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  ADD CONSTRAINT `purchase_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchase_invoices_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`),
  ADD CONSTRAINT `purchase_invoices_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`),
  ADD CONSTRAINT `purchase_invoices_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `contacts` (`id`);

--
-- Constraints for table `purchase_invoice_items`
--
ALTER TABLE `purchase_invoice_items`
  ADD CONSTRAINT `purchase_invoice_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `purchase_invoice_items_purchase_invoice_id_foreign` FOREIGN KEY (`purchase_invoice_id`) REFERENCES `purchase_invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `contacts` (`id`);

--
-- Constraints for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD CONSTRAINT `purchase_order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `purchase_order_items_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales_invoices`
--
ALTER TABLE `sales_invoices`
  ADD CONSTRAINT `sales_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `contacts` (`id`),
  ADD CONSTRAINT `sales_invoices_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`),
  ADD CONSTRAINT `sales_invoices_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`);

--
-- Constraints for table `sales_invoice_items`
--
ALTER TABLE `sales_invoice_items`
  ADD CONSTRAINT `sales_invoice_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sales_invoice_items_sales_invoice_id_foreign` FOREIGN KEY (`sales_invoice_id`) REFERENCES `sales_invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales_orders`
--
ALTER TABLE `sales_orders`
  ADD CONSTRAINT `sales_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `sales_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `contacts` (`id`);

--
-- Constraints for table `sales_order_items`
--
ALTER TABLE `sales_order_items`
  ADD CONSTRAINT `sales_order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sales_order_items_sales_order_id_foreign` FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `stock_movements_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`);

--
-- Constraints for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD CONSTRAINT `warehouses_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
