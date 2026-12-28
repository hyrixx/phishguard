-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2026 at 09:24 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `phishguard`
--

-- --------------------------------------------------------

--
-- Table structure for table `attempts`
--

CREATE TABLE `attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `score` tinyint(3) UNSIGNED NOT NULL,
  `total` tinyint(3) UNSIGNED NOT NULL,
  `risk_level` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attempt_answers`
--

CREATE TABLE `attempt_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `scenario_id` bigint(20) UNSIGNED NOT NULL,
  `chosen_scam` tinyint(1) NOT NULL,
  `correct` tinyint(1) NOT NULL,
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
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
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
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `title`, `body`, `created_at`, `updated_at`) VALUES
(1, 'Never share your PIN or OTP', 'Your PIN, CVV and one-time passwords (OTP) are for you only.\nNo bank employee, delivery agent or \'support\' person will ever need them.\nIf someone asks, it is a scam, even if they know your name or account number.', '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(2, 'Check the link before you trust it', 'Look at the full address, not just the logo.\nWatch for strange endings (.xyz, .top), extra words (nbe-login) and shortened links (bit.ly).\nA padlock (https) alone does not prove a site is real, but no padlock is a red flag.\nType your bank\'s address yourself or use the official app.', '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(3, 'Beware of urgency and free money', 'Scammers want you to act before you think: \'within 24 hours\', \'account suspended\', \'you won a prize\'.\nStop, breathe and verify through an official channel.\nReal prizes never ask you to pay a fee first.', '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(4, 'What to do if you were scammed', 'Call your bank right away using the number on your card or official app.\nAsk them to block your card or wallet and change your PIN and passwords.\nKeep screenshots of the messages and report the number or website.\nDo not be embarrassed. Fast action limits the damage.', '2026-12-28 18:22:47', '2026-12-28 18:22:47');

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
(4, '0001_01_01_000003_create_phishguard_tables', 1);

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
-- Table structure for table `scenarios`
--

CREATE TABLE `scenarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('sms','email','website','call') NOT NULL,
  `title` varchar(255) NOT NULL,
  `sender` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `is_scam` tinyint(1) NOT NULL,
  `explanation` text NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scenarios`
--

INSERT INTO `scenarios` (`id`, `type`, `title`, `sender`, `url`, `content`, `is_scam`, `explanation`, `active`, `created_at`, `updated_at`) VALUES
(1, 'sms', 'Account suspension SMS', 'NBE-Alert', NULL, 'Dear customer, your account will be SUSPENDED within 24 hours. Verify your PIN now: bit.ly/nbe-verify', 1, 'Banks never ask for your PIN by SMS. The message creates panic (24 hours) and uses a shortened link that hides the real destination.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(2, 'sms', 'Card purchase alert', 'CIB', NULL, 'Card ending 4821 was used for EGP 350.00 at CARREFOUR. If this was not you, call the number on the back of your card.', 0, 'This is a normal transaction alert. It has no link and asks for no personal data. It only tells you to use the official number on your card.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(3, 'website', 'Bank sign-in', NULL, 'https://nbe-egypt-login.com/signin', 'National Bank of Egypt. Enter your card number, PIN and OTP to continue.', 1, 'The domain is not the bank\'s real domain, and no real bank login asks for your PIN and OTP together. Always type the bank address yourself.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(4, 'website', 'Internet banking', NULL, 'https://www.nbe.com.eg/', 'Internet banking login. Enter your username and password. We will never ask for your PIN or OTP on this page.', 0, 'The domain is the official one, the connection uses https, and the page only asks for normal login details.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(5, 'call', 'Bank security department call', 'Unknown number', NULL, 'Hello, I am from the bank\'s security department. We sent you a code by SMS. Please read it to me so I can cancel a suspicious transfer.', 1, 'The OTP protects YOU. No bank employee needs it. Scammers trigger a real OTP and ask you to read it so they can approve their own transaction.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(6, 'call', 'Automated statement reminder', 'Your bank (automated)', NULL, 'This is an automated reminder: your monthly credit card statement is now available in the mobile app. We never ask for your PIN or OTP by phone.', 0, 'It asks for nothing and points you to the official app. It is an information-only reminder.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(7, 'email', 'Urgent: account locked', 'support@banquemisr-secure.net', NULL, 'Your account has been locked.\nOpen the attached form, fill in your card number, PIN and CVV, and send it back within 12 hours.', 1, 'The sender domain imitates a bank, there is an attachment asking for sensitive data, and a short deadline pushes you to act without thinking.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(8, 'email', 'Monthly e-statement', 'statements@yourbank.com.eg', NULL, 'Your January e-statement is ready.\nLog in to the official mobile app to view it. We will never ask for your password or PIN by email.', 0, 'No link, no attachment and no request for secrets. It simply directs you to the official app.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(9, 'sms', 'You won 5,000 EGP', 'VF-Cash', NULL, 'Congratulations! You won 5,000 EGP. Send a 50 EGP fee to 0100 000 0000 to claim your prize.', 1, 'Real prizes never require you to pay a fee first. This is an advance-fee scam.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(10, 'sms', 'Money sent by mistake', '+20 100 123 4567', NULL, 'Hi, I sent you 2,000 EGP by mistake. Please send it back to this number urgently, thanks!', 1, 'Check your own balance first. Scammers use fake \"mistake\" messages to make you send real money. Ask your bank to handle genuine reversals.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(11, 'website', 'Cashback offer page', NULL, 'http://instapay-rewards.xyz', 'Get 200 EGP cashback today! Enter your wallet number and PIN to receive it.', 1, 'The page uses http (no secure padlock), a strange .xyz domain, and asks for your PIN to give you money, which is backwards.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(12, 'website', 'Central Bank of Egypt', NULL, 'https://www.cbe.org.eg/', 'Central Bank of Egypt. Public information, publications and statistics. No login is required.', 0, 'It is an official government domain with https, and it asks you for no personal or financial secrets.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(13, 'call', 'Delivery company call', 'Unknown number', NULL, 'Your package is stuck at customs. To release it, give me your card number and CVV to pay a 30 EGP fee.', 1, 'Delivery fees never need your CVV over the phone. Never give card details to someone who called you.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(14, 'email', 'Work-from-home job offer', 'hr@jobs-egypt-offers.com', NULL, 'Earn 10,000 EGP per week from home!\nTo activate your account, first send a 300 EGP registration fee by mobile wallet.', 1, 'Legitimate employers do not charge you to start work. Easy high pay plus an upfront fee is a classic job scam.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(15, 'sms', 'Your one-time password', 'Vodafone', NULL, 'Your OTP is 482915. Do not share it with anyone, even Vodafone staff.', 0, 'This is safe ONLY if you just requested a code yourself. It warns you not to share it. If you did not request it, ignore it and secure your account.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47'),
(16, 'sms', 'Package redelivery link', '+20 111 765 4321', NULL, 'Your package could not be delivered. Reschedule here: egypt-post-track.top/x9', 1, 'It is a surprise message with an unofficial link. Postal services do not send unknown .top links. Track parcels from the official app or site.', 1, '2026-12-28 18:22:47', '2026-12-28 18:22:47');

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
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `points` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `points`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@phishguard.test', NULL, '$2y$12$NWyFdkEKAv4vEu/EtU4A4.bD4d4.OiE.fhy0A3PZtvjH.AwaPO37a', 'admin', 0, NULL, '2026-12-28 18:22:47', '2026-12-28 18:22:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attempts`
--
ALTER TABLE `attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attempts_user_id_foreign` (`user_id`);

--
-- Indexes for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attempt_answers_attempt_id_foreign` (`attempt_id`),
  ADD KEY `attempt_answers_scenario_id_foreign` (`scenario_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `scenarios`
--
ALTER TABLE `scenarios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `attempts`
--
ALTER TABLE `attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `scenarios`
--
ALTER TABLE `scenarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attempts`
--
ALTER TABLE `attempts`
  ADD CONSTRAINT `attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  ADD CONSTRAINT `attempt_answers_attempt_id_foreign` FOREIGN KEY (`attempt_id`) REFERENCES `attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attempt_answers_scenario_id_foreign` FOREIGN KEY (`scenario_id`) REFERENCES `scenarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
