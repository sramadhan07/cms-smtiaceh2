-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Des 2026 pada 06.12
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `cms_smtiaceh`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'login_failed', 'auth', 'Login gagal untuk: adadawda', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 03:07:26'),
(2, NULL, 'login_failed', 'auth', 'Login gagal untuk: superadmin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 03:07:47'),
(3, NULL, 'login_failed', 'auth', 'Login gagal untuk: superadmin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 03:08:58'),
(4, 1, 'login', 'auth', 'Login berhasil', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 03:12:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-12-08-095113', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1796723696, 1),
(2, '2026-12-08-095214', 'App\\Database\\Migrations\\CreatePermissionsTable', 'default', 'App', 1796723696, 1),
(3, '2026-12-08-095216', 'App\\Database\\Migrations\\CreateRolesTable', 'default', 'App', 1796724214, 2),
(4, '2026-12-08-095315', 'App\\Database\\Migrations\\CreatePermissionsTable', 'default', 'App', 1796724214, 2),
(5, '2026-12-08-095317', 'App\\Database\\Migrations\\CreateUserRolesTable', 'default', 'App', 1796724214, 2),
(6, '2026-12-08-095414', 'App\\Database\\Migrations\\CreateRolePermissionsTable', 'default', 'App', 1796724214, 2),
(7, '2026-12-08-095708', 'App\\Database\\Migrations\\CreateActivityLogsTable', 'default', 'App', 1796724214, 2),
(8, '2026-12-08-100630', 'App\\Database\\Migrations\\CreateSettingsTable', 'default', 'App', 1796724487, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pages`
--

CREATE TABLE `pages` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `content` longtext DEFAULT NULL,
  `parent_id` int(11) UNSIGNED DEFAULT NULL,
  `template` varchar(50) NOT NULL DEFAULT 'default',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `author_id` int(11) UNSIGNED DEFAULT NULL,
  `trashed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) UNSIGNED NOT NULL,
  `module` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `module`, `name`, `slug`, `description`) VALUES
(1, 'dashboard', 'View dashboard', 'dashboard.view', NULL),
(2, 'dashboard', 'Create dashboard', 'dashboard.create', NULL),
(3, 'dashboard', 'Edit dashboard', 'dashboard.edit', NULL),
(4, 'dashboard', 'Delete dashboard', 'dashboard.delete', NULL),
(5, 'dashboard', 'Publish dashboard', 'dashboard.publish', NULL),
(6, 'dashboard', 'Approve dashboard', 'dashboard.approve', NULL),
(7, 'dashboard', 'Export dashboard', 'dashboard.export', NULL),
(8, 'dashboard', 'Manage dashboard', 'dashboard.manage', NULL),
(9, 'posts', 'View posts', 'posts.view', NULL),
(10, 'posts', 'Create posts', 'posts.create', NULL),
(11, 'posts', 'Edit posts', 'posts.edit', NULL),
(12, 'posts', 'Delete posts', 'posts.delete', NULL),
(13, 'posts', 'Publish posts', 'posts.publish', NULL),
(14, 'posts', 'Approve posts', 'posts.approve', NULL),
(15, 'posts', 'Export posts', 'posts.export', NULL),
(16, 'posts', 'Manage posts', 'posts.manage', NULL),
(17, 'pages', 'View pages', 'pages.view', NULL),
(18, 'pages', 'Create pages', 'pages.create', NULL),
(19, 'pages', 'Edit pages', 'pages.edit', NULL),
(20, 'pages', 'Delete pages', 'pages.delete', NULL),
(21, 'pages', 'Publish pages', 'pages.publish', NULL),
(22, 'pages', 'Approve pages', 'pages.approve', NULL),
(23, 'pages', 'Export pages', 'pages.export', NULL),
(24, 'pages', 'Manage pages', 'pages.manage', NULL),
(25, 'announcements', 'View announcements', 'announcements.view', NULL),
(26, 'announcements', 'Create announcements', 'announcements.create', NULL),
(27, 'announcements', 'Edit announcements', 'announcements.edit', NULL),
(28, 'announcements', 'Delete announcements', 'announcements.delete', NULL),
(29, 'announcements', 'Publish announcements', 'announcements.publish', NULL),
(30, 'announcements', 'Approve announcements', 'announcements.approve', NULL),
(31, 'announcements', 'Export announcements', 'announcements.export', NULL),
(32, 'announcements', 'Manage announcements', 'announcements.manage', NULL),
(33, 'events', 'View events', 'events.view', NULL),
(34, 'events', 'Create events', 'events.create', NULL),
(35, 'events', 'Edit events', 'events.edit', NULL),
(36, 'events', 'Delete events', 'events.delete', NULL),
(37, 'events', 'Publish events', 'events.publish', NULL),
(38, 'events', 'Approve events', 'events.approve', NULL),
(39, 'events', 'Export events', 'events.export', NULL),
(40, 'events', 'Manage events', 'events.manage', NULL),
(41, 'achievements', 'View achievements', 'achievements.view', NULL),
(42, 'achievements', 'Create achievements', 'achievements.create', NULL),
(43, 'achievements', 'Edit achievements', 'achievements.edit', NULL),
(44, 'achievements', 'Delete achievements', 'achievements.delete', NULL),
(45, 'achievements', 'Publish achievements', 'achievements.publish', NULL),
(46, 'achievements', 'Approve achievements', 'achievements.approve', NULL),
(47, 'achievements', 'Export achievements', 'achievements.export', NULL),
(48, 'achievements', 'Manage achievements', 'achievements.manage', NULL),
(49, 'media', 'View media', 'media.view', NULL),
(50, 'media', 'Create media', 'media.create', NULL),
(51, 'media', 'Edit media', 'media.edit', NULL),
(52, 'media', 'Delete media', 'media.delete', NULL),
(53, 'media', 'Publish media', 'media.publish', NULL),
(54, 'media', 'Approve media', 'media.approve', NULL),
(55, 'media', 'Export media', 'media.export', NULL),
(56, 'media', 'Manage media', 'media.manage', NULL),
(57, 'school_profile', 'View school_profile', 'school_profile.view', NULL),
(58, 'school_profile', 'Create school_profile', 'school_profile.create', NULL),
(59, 'school_profile', 'Edit school_profile', 'school_profile.edit', NULL),
(60, 'school_profile', 'Delete school_profile', 'school_profile.delete', NULL),
(61, 'school_profile', 'Publish school_profile', 'school_profile.publish', NULL),
(62, 'school_profile', 'Approve school_profile', 'school_profile.approve', NULL),
(63, 'school_profile', 'Export school_profile', 'school_profile.export', NULL),
(64, 'school_profile', 'Manage school_profile', 'school_profile.manage', NULL),
(65, 'appearance', 'View appearance', 'appearance.view', NULL),
(66, 'appearance', 'Create appearance', 'appearance.create', NULL),
(67, 'appearance', 'Edit appearance', 'appearance.edit', NULL),
(68, 'appearance', 'Delete appearance', 'appearance.delete', NULL),
(69, 'appearance', 'Publish appearance', 'appearance.publish', NULL),
(70, 'appearance', 'Approve appearance', 'appearance.approve', NULL),
(71, 'appearance', 'Export appearance', 'appearance.export', NULL),
(72, 'appearance', 'Manage appearance', 'appearance.manage', NULL),
(73, 'navigation', 'View navigation', 'navigation.view', NULL),
(74, 'navigation', 'Create navigation', 'navigation.create', NULL),
(75, 'navigation', 'Edit navigation', 'navigation.edit', NULL),
(76, 'navigation', 'Delete navigation', 'navigation.delete', NULL),
(77, 'navigation', 'Publish navigation', 'navigation.publish', NULL),
(78, 'navigation', 'Approve navigation', 'navigation.approve', NULL),
(79, 'navigation', 'Export navigation', 'navigation.export', NULL),
(80, 'navigation', 'Manage navigation', 'navigation.manage', NULL),
(81, 'services', 'View services', 'services.view', NULL),
(82, 'services', 'Create services', 'services.create', NULL),
(83, 'services', 'Edit services', 'services.edit', NULL),
(84, 'services', 'Delete services', 'services.delete', NULL),
(85, 'services', 'Publish services', 'services.publish', NULL),
(86, 'services', 'Approve services', 'services.approve', NULL),
(87, 'services', 'Export services', 'services.export', NULL),
(88, 'services', 'Manage services', 'services.manage', NULL),
(89, 'ppid', 'View ppid', 'ppid.view', NULL),
(90, 'ppid', 'Create ppid', 'ppid.create', NULL),
(91, 'ppid', 'Edit ppid', 'ppid.edit', NULL),
(92, 'ppid', 'Delete ppid', 'ppid.delete', NULL),
(93, 'ppid', 'Publish ppid', 'ppid.publish', NULL),
(94, 'ppid', 'Approve ppid', 'ppid.approve', NULL),
(95, 'ppid', 'Export ppid', 'ppid.export', NULL),
(96, 'ppid', 'Manage ppid', 'ppid.manage', NULL),
(97, 'seo', 'View seo', 'seo.view', NULL),
(98, 'seo', 'Create seo', 'seo.create', NULL),
(99, 'seo', 'Edit seo', 'seo.edit', NULL),
(100, 'seo', 'Delete seo', 'seo.delete', NULL),
(101, 'seo', 'Publish seo', 'seo.publish', NULL),
(102, 'seo', 'Approve seo', 'seo.approve', NULL),
(103, 'seo', 'Export seo', 'seo.export', NULL),
(104, 'seo', 'Manage seo', 'seo.manage', NULL),
(105, 'statistics', 'View statistics', 'statistics.view', NULL),
(106, 'statistics', 'Create statistics', 'statistics.create', NULL),
(107, 'statistics', 'Edit statistics', 'statistics.edit', NULL),
(108, 'statistics', 'Delete statistics', 'statistics.delete', NULL),
(109, 'statistics', 'Publish statistics', 'statistics.publish', NULL),
(110, 'statistics', 'Approve statistics', 'statistics.approve', NULL),
(111, 'statistics', 'Export statistics', 'statistics.export', NULL),
(112, 'statistics', 'Manage statistics', 'statistics.manage', NULL),
(113, 'users', 'View users', 'users.view', NULL),
(114, 'users', 'Create users', 'users.create', NULL),
(115, 'users', 'Edit users', 'users.edit', NULL),
(116, 'users', 'Delete users', 'users.delete', NULL),
(117, 'users', 'Publish users', 'users.publish', NULL),
(118, 'users', 'Approve users', 'users.approve', NULL),
(119, 'users', 'Export users', 'users.export', NULL),
(120, 'users', 'Manage users', 'users.manage', NULL),
(121, 'notifications', 'View notifications', 'notifications.view', NULL),
(122, 'notifications', 'Create notifications', 'notifications.create', NULL),
(123, 'notifications', 'Edit notifications', 'notifications.edit', NULL),
(124, 'notifications', 'Delete notifications', 'notifications.delete', NULL),
(125, 'notifications', 'Publish notifications', 'notifications.publish', NULL),
(126, 'notifications', 'Approve notifications', 'notifications.approve', NULL),
(127, 'notifications', 'Export notifications', 'notifications.export', NULL),
(128, 'notifications', 'Manage notifications', 'notifications.manage', NULL),
(129, 'logs', 'View logs', 'logs.view', NULL),
(130, 'logs', 'Create logs', 'logs.create', NULL),
(131, 'logs', 'Edit logs', 'logs.edit', NULL),
(132, 'logs', 'Delete logs', 'logs.delete', NULL),
(133, 'logs', 'Publish logs', 'logs.publish', NULL),
(134, 'logs', 'Approve logs', 'logs.approve', NULL),
(135, 'logs', 'Export logs', 'logs.export', NULL),
(136, 'logs', 'Manage logs', 'logs.manage', NULL),
(137, 'backup', 'View backup', 'backup.view', NULL),
(138, 'backup', 'Create backup', 'backup.create', NULL),
(139, 'backup', 'Edit backup', 'backup.edit', NULL),
(140, 'backup', 'Delete backup', 'backup.delete', NULL),
(141, 'backup', 'Publish backup', 'backup.publish', NULL),
(142, 'backup', 'Approve backup', 'backup.approve', NULL),
(143, 'backup', 'Export backup', 'backup.export', NULL),
(144, 'backup', 'Manage backup', 'backup.manage', NULL),
(145, 'settings', 'View settings', 'settings.view', NULL),
(146, 'settings', 'Create settings', 'settings.create', NULL),
(147, 'settings', 'Edit settings', 'settings.edit', NULL),
(148, 'settings', 'Delete settings', 'settings.delete', NULL),
(149, 'settings', 'Publish settings', 'settings.publish', NULL),
(150, 'settings', 'Approve settings', 'settings.approve', NULL),
(151, 'settings', 'Export settings', 'settings.export', NULL),
(152, 'settings', 'Manage settings', 'settings.manage', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `posts`
--

CREATE TABLE `posts` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `category_id` int(11) UNSIGNED DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `author_id` int(11) UNSIGNED DEFAULT NULL,
  `trashed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super-admin', 'Akses seluruh sistem', '2026-12-09 03:12:16', '2026-12-09 03:12:16'),
(3, 'Pengelola / Editor', 'editor', 'Mengelola, menyunting, dan menerbitkan konten website', '2026-12-09 03:12:16', '2026-12-09 03:12:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) UNSIGNED NOT NULL,
  `permission_id` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(1, 32),
(1, 33),
(1, 34),
(1, 35),
(1, 36),
(1, 37),
(1, 38),
(1, 39),
(1, 40),
(1, 41),
(1, 42),
(1, 43),
(1, 44),
(1, 45),
(1, 46),
(1, 47),
(1, 48),
(1, 49),
(1, 50),
(1, 51),
(1, 52),
(1, 53),
(1, 54),
(1, 55),
(1, 56),
(1, 57),
(1, 58),
(1, 59),
(1, 60),
(1, 61),
(1, 62),
(1, 63),
(1, 64),
(1, 65),
(1, 66),
(1, 67),
(1, 68),
(1, 69),
(1, 70),
(1, 71),
(1, 72),
(1, 73),
(1, 74),
(1, 75),
(1, 76),
(1, 77),
(1, 78),
(1, 79),
(1, 80),
(1, 81),
(1, 82),
(1, 83),
(1, 84),
(1, 85),
(1, 86),
(1, 87),
(1, 88),
(1, 89),
(1, 90),
(1, 91),
(1, 92),
(1, 93),
(1, 94),
(1, 95),
(1, 96),
(1, 97),
(1, 98),
(1, 99),
(1, 100),
(1, 101),
(1, 102),
(1, 103),
(1, 104),
(1, 105),
(1, 106),
(1, 107),
(1, 108),
(1, 109),
(1, 110),
(1, 111),
(1, 112),
(1, 113),
(1, 114),
(1, 115),
(1, 116),
(1, 117),
(1, 118),
(1, 119),
(1, 120),
(1, 121),
(1, 122),
(1, 123),
(1, 124),
(1, 125),
(1, 126),
(1, 127),
(1, 128),
(1, 129),
(1, 130),
(1, 131),
(1, 132),
(1, 133),
(1, 134),
(1, 135),
(1, 136),
(1, 137),
(1, 138),
(1, 139),
(1, 140),
(1, 141),
(1, 142),
(1, 143),
(1, 144),
(1, 145),
(1, 146),
(1, 147),
(1, 148),
(1, 149),
(1, 150),
(1, 151),
(1, 152),
(3, 1),
(3, 9),
(3, 10),
(3, 11),
(3, 12),
(3, 13),
(3, 17),
(3, 18),
(3, 19),
(3, 20),
(3, 21),
(3, 25),
(3, 26),
(3, 27),
(3, 28),
(3, 29),
(3, 33),
(3, 34),
(3, 35),
(3, 36),
(3, 37),
(3, 41),
(3, 42),
(3, 43),
(3, 44),
(3, 45),
(3, 49),
(3, 50),
(3, 51),
(3, 52),
(3, 53),
(3, 57),
(3, 58),
(3, 59),
(3, 60),
(3, 61),
(3, 73),
(3, 74),
(3, 75),
(3, 76),
(3, 77),
(3, 81),
(3, 82),
(3, 83),
(3, 84),
(3, 85),
(3, 89),
(3, 90),
(3, 91),
(3, 92),
(3, 93),
(3, 97),
(3, 98),
(3, 99),
(3, 100),
(3, 101),
(3, 105),
(3, 121);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) UNSIGNED NOT NULL,
  `setting_group` varchar(50) NOT NULL DEFAULT 'general',
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password_hash`, `photo`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin', 'admin@smtiaceh.local', '$2y$12$w6m4SbE2n01Vo83xWs.Qre83xBktvMFpdu7MASBXPV0nbZ0SQF6iS', NULL, 'active', '2026-12-09 03:12:49', '2026-12-09 03:12:16', '2026-12-09 03:12:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(11) UNSIGNED NOT NULL,
  `role_id` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(1, 1);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `status` (`status`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `module` (`module`);

--
-- Indeks untuk tabel `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `status` (`status`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `user_roles_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT untuk tabel `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Ketidakleluasaan untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
