-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2026 at 10:43 AM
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
-- Database: `send_mail_10`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(2, 'cums', 'subbery@gmail.com', '01689966332211', '2026-02-22 12:21:48', '2026-02-22 12:31:07'),
(3, 'albert', 'albert@gmail.com', '+8801256878', '2026-02-22 12:39:31', '2026-02-22 12:40:52'),
(4, 'user', 'user@gmail.com', '+889546265422', '2026-02-22 12:41:08', '2026-02-22 12:41:08'),
(5, 'Oliver Smith', 'oliver.smith1@example.co.uk', '+44 7700 900001', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(6, 'Amelia Jones', 'amelia.jones2@example.co.uk', '+44 7700 900002', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(7, 'George Williams', 'george.williams3@example.co.uk', '+44 7700 900003', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(8, 'Isla Brown', 'isla.brown4@example.co.uk', '+44 7700 900004', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(9, 'Noah Taylor', 'noah.taylor5@example.co.uk', '+44 7700 900005', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(10, 'Olivia Davies', 'olivia.davies6@example.co.uk', '+44 7700 900006', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(11, 'Arthur Evans', 'arthur.evans7@example.co.uk', '+44 7700 90000', '2026-02-22 13:11:39', '2026-02-23 06:26:56'),
(12, 'Mia Wilson', 'mia.wilson8@example.co.uk', '+44 7700 900008', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(13, 'Harry Thomas', 'harry.thomas9@example.co.uk', '+44 7700 900009', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(14, 'Charlotte Roberts', 'charlotte.roberts10@example.co.uk', '+44 7700 900010', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(15, 'Leo Johnson', 'leo.johnson11@example.co.uk', '+44 7700 900011', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(16, 'Evelyn Lewis', 'evelyn.lewis12@example.co.uk', '+44 7700 900012', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(17, 'Freddie Walker', 'freddie.walker13@example.co.uk', '+44 7700 900013', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(18, 'Grace Robinson', 'grace.robinson14@example.co.uk', '+44 7700 900014', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(19, 'Oscar Wright', 'oscar.wright15@example.co.uk', '+44 7700 900015', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(20, 'Freya Thompson', 'freya.thompson16@example.co.uk', '+44 7700 900016', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(21, 'Archie Hall', 'archie.hall17@example.co.uk', '+44 7700 900017', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(22, 'Poppy White', 'poppy.white18@example.co.uk', '+44 7700 900018', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(23, 'Henry Martin', 'henry.martin19@example.co.uk', '+44 7700 900019', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(24, 'Florence Clark', 'florence.clark20@example.co.uk', '+44 7700 900020', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(25, 'Thomas Allen', 'thomas.allen21@example.co.uk', '+44 7700 900021', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(26, 'Alice King', 'alice.king22@example.co.uk', '+44 7700 900022', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(27, 'William Scott', 'william.scott23@example.co.uk', '+44 7700 900023', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(28, 'Sienna Green', 'sienna.green24@example.co.uk', '+44 7700 900024', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(29, 'James Baker', 'james.baker25@example.co.uk', '+44 7700 900025', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(30, 'Ruby Adams', 'ruby.adams26@example.co.uk', '+44 7700 900026', '2026-02-22 13:11:39', '2026-02-22 13:11:39'),
(33, 'Daniel Mitchell', 'daniel.mitchell29@example.co.uk', '+44 7700 900029', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(34, 'Eliza Carter', 'eliza.carter30@example.co.uk', '+44 7700 900030', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(35, 'Jack Roberts', 'jack.roberts31@example.co.uk', '+44 7700 900031', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(36, 'Lily Phillips', 'lily.phillips32@example.co.uk', '+44 7700 900032', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(37, 'Jacob Turner', 'jacob.turner33@example.co.uk', '+44 7700 900033', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(38, 'Emily Parker', 'emily.parker34@example.co.uk', '+44 7700 900034', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(39, 'Charlie Collins', 'charlie.collins35@example.co.uk', '+44 7700 900035', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(40, 'Ella Stewart', 'ella.stewart36@example.co.uk', '+44 7700 900036', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(41, 'Thomas Morris', 'thomas.morris37@example.co.uk', '+44 7700 900037', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(42, 'Evie Rogers', 'evie.rogers38@example.co.uk', '+44 7700 900038', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(43, 'Joseph Murphy', 'joseph.murphy39@example.co.uk', '+44 7700 900039', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(44, 'Isabella Cook', 'isabella.cook40@example.co.uk', '+44 7700 900040', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(45, 'Samuel Bell', 'samuel.bell41@example.co.uk', '+44 7700 900041', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(46, 'Sophie Ward', 'sophie.ward42@example.co.uk', '+44 7700 900042', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(47, 'David Cooper', 'david.cooper43@example.co.uk', '+44 7700 900043', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(48, 'Megan Richardson', 'megan.richardson44@example.co.uk', '+44 7700 900044', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(49, 'Luke Cox', 'luke.cox45@example.co.uk', '+44 7700 900045', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(50, 'Holly Howard', 'holly.howard46@example.co.uk', '+44 7700 900046', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(51, 'Matthew Webb', 'matthew.webb47@example.co.uk', '+44 7700 900047', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(52, 'Jessica Jenkins', 'jessica.jenkins48@example.co.uk', '+44 7700 900048', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(53, 'Andrew Perry', 'andrew.perry49@example.co.uk', '+44 7700 900049', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(54, 'Chloe Powell', 'chloe.powell50@example.co.uk', '+44 7700 900050', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(55, 'Benjamin Long', 'benjamin.long51@example.co.uk', '+44 7700 900051', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(56, 'Lucy Hughes', 'lucy.hughes52@example.co.uk', '+44 7700 900052', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(57, 'Callum Foster', 'callum.foster53@example.co.uk', '+44 7700 900053', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(58, 'Ellie Butler', 'ellie.butler54@example.co.uk', '+44 7700 900054', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(59, 'John Simmons', 'john.simmons55@example.co.uk', '+44 7700 900055', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(60, 'Imogen Morgan', 'imogen.morgan56@example.co.uk', '+44 7700 900056', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(61, 'Robert Harrison', 'robert.harrison57@example.co.uk', '+44 7700 900057', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(62, 'Daisy Campbell', 'daisy.campbell58@example.co.uk', '+44 7700 900058', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(63, 'Lewis Hamilton', 'lewis.hamilton59@example.co.uk', '+44 7700 900059', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(64, 'Phoebe Graham', 'phoebe.graham60@example.co.uk', '+44 7700 900060', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(65, 'Ryan Fisher', 'ryan.fisher61@example.co.uk', '+44 7700 900061', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(66, 'Millie Gibson', 'millie.gibson62@example.co.uk', '+44 7700 900062', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(67, 'Christopher Elliott', 'christopher.elliott63@example.co.uk', '+44 7700 900063', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(68, 'Georgia Murray', 'georgia.murray64@example.co.uk', '+44 7700 900064', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(69, 'Joshua Palmer', 'joshua.palmer65@example.co.uk', '+44 7700 900065', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(70, 'Lacey Hunter', 'lacey.hunter66@example.co.uk', '+44 7700 900066', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(71, 'Nathan Shaw', 'nathan.shaw67@example.co.uk', '+44 7700 900067', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(72, 'Amber Gordon', 'amber.gordon68@example.co.uk', '+44 7700 900068', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(73, 'Adam Davidson', 'adam.davidson69@example.co.uk', '+44 7700 900069', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(74, 'Rose Cunningham', 'rose.cunningham70@example.co.uk', '+44 7700 900070', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(75, 'Liam Robertson', 'liam.robertson71@example.co.uk', '+44 7700 900071', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(76, 'Ivy Hunter', 'ivy.hunter72@example.co.uk', '+44 7700 900072', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(77, 'Dylan Thomson', 'dylan.thomson73@example.co.uk', '+44 7700 900073', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(78, 'Scarlett Kerr', 'scarlett.kerr74@example.co.uk', '+44 7700 900074', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(79, 'Charles McDonald', 'charles.mcdonald75@example.co.uk', '+44 7700 900075', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(80, 'Alexandra Reid', 'alexandra.reid76@example.co.uk', '+44 7700 900076', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(81, 'Connor Clark', 'connor.clark77@example.co.uk', '+44 7700 900077', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(82, 'Madison Stewart', 'madison.stewart78@example.co.uk', '+44 7700 900078', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(83, 'Max Henderson', 'max.henderson79@example.co.uk', '+44 7700 900079', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(84, 'Summer Grant', 'summer.grant80@example.co.uk', '+44 7700 900080', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(85, 'Jake Ross', 'jake.ross81@example.co.uk', '+44 7700 900081', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(86, 'Maya Patterson', 'maya.patterson82@example.co.uk', '+44 7700 900082', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(87, 'Kyle Watson', 'kyle.watson83@example.co.uk', '+44 7700 900083', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(88, 'Evangeline Gray', 'evangeline.gray84@example.co.uk', '+44 7700 900084', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(89, 'Aaron McDonald', 'aaron.mcdonald85@example.co.uk', '+44 7700 900085', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(90, 'Sarah Wallace', 'sarah.wallace86@example.co.uk', '+44 7700 900086', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(91, 'Sean Wood', 'sean.wood87@example.co.uk', '+44 7700 900087', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(92, 'Courtney Hughes', 'courtney.hughes88@example.co.uk', '+44 7700 900088', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(93, 'Craig Ferguson', 'craig.ferguson89@example.co.uk', '+44 7700 900089', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(94, 'Jade Miller', 'jade.miller90@example.co.uk', '+44 7700 900090', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(95, 'Gavin Kelly', 'gavin.kelly91@example.co.uk', '+44 7700 900091', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(96, 'Paige Johnston', 'paige.johnston92@example.co.uk', '+44 7700 900092', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(97, 'Gordon Brown', 'gordon.brown93@example.co.uk', '+44 7700 900093', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(98, 'Molly Duncan', 'molly.duncan94@example.co.uk', '+44 7700 900094', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(99, 'Stuart Armstrong', 'stuart.armstrong95@example.co.uk', '+44 7700 900095', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(100, 'Katie Bell', 'katie.bell96@example.co.uk', '+44 7700 900096', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(101, 'Alan Mitchell', 'alan.mitchell97@example.co.uk', '+44 7700 900097', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(102, 'Emma Ross', 'emma.ross98@example.co.uk', '+44 7700 900098', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(103, 'Jamie MacDonald', 'jamie.macdonald99@example.co.uk', '+44 7700 900099', '2026-02-22 13:11:40', '2026-02-22 13:11:40'),
(104, 'Lauren Black', 'lauren.black100@example.co.uk', '+44 7700 900100', '2026-02-22 13:11:40', '2026-02-22 13:11:40');

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (`id`, `name`, `subject`, `body`, `thumbnail`, `created_at`, `updated_at`) VALUES
(1, 'Special Offer Campaign', 'Exclusive Offer Just for You', 'We’re excited to bring you an exclusive offer! For a limited time, enjoy a special discount on our services.\r\n\r\nUse promo code: 6jgpydD\r\nOffer valid until: 10/3/2026\r\n\r\nDon’t miss out on this opportunity. Grab the deal before it’s gone!\r\n\r\nBest wishes,\r\nMarketing Team', 'templates/UvWawgIGzhAaKulXzUEjABQDRYCqNS6VyTuYACVV.png', '2026-02-23 04:20:00', '2026-02-23 23:37:22'),
(3, 'Customer Follow-up Email', 'Thank You for Choosing Our Service', 'Thank you for choosing our service. We truly appreciate your trust in us.\r\n\r\nWe hope everything is going smoothly. If you have any questions, feedback, or need support, please feel free to contact us anytime. Our team is always ready to assist you.\r\n\r\nWe look forward to serving you again.\r\n\r\nBest regards,\r\nCustomer Support Team', 'templates/oW823kTKNBo8vXTFWdK7K41Qhd7HgpRHr7uXT6Vr.png', '2026-02-23 04:47:46', '2026-02-23 23:36:26'),
(5, 'Account Status Update', 'Important Update About Your Account', 'Hello {{name}},\r\n\r\nThis is to inform you that there has been an update to your account.\r\n\r\nIf you made this change, no further action is required. If you did not authorize this update, please contact our support team immediately.\r\n\r\nYour security is very important to us.\r\n\r\nSincerely,\r\nSecurity Team', NULL, '2026-02-23 23:18:35', '2026-02-23 23:18:35');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(7, '2026_02_22_172247_create_customers_table', 2),
(8, '2026_02_22_172452_create_email_templates_table', 2),
(9, '2026_02_23_110739_create_jobs_table', 3);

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
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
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
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'user', 'user@gmail.com', NULL, '$2y$12$37Coldlo2MZoZP3Kl7CFm.pL3r1ykhzYqNdMT6iwdVEEIIAQk/jEO', 'ejgSh53FIf9ZycirHRScWayfH7V5Ulqm2ytgsu8YYpTAcHqbINAT151NMaUi', '2026-02-22 00:40:33', '2026-02-22 00:40:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
