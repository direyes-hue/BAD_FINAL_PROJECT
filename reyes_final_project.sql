-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2025 at 11:45 AM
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
-- Database: `reyes_final_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` bigint(20) UNSIGNED NOT NULL,
  `created_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `username`, `password_hash`, `role`, `created_date`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$aZvKK.fqKLwIGwqoEvNPVecAtw8D7cyBkTRpeVHJkC5WX3DZFf3Zy', 1, '2025-12-16', '2025-12-16 02:40:39', '2025-12-16 02:40:39'),
(2, 'john_manager', '$2y$12$TJhdK8hPKsmVN4gLM01mT.zK/ie7UHdskb8vxiBN2ditObvWooNbG', 2, '2025-12-16', '2025-12-16 02:40:40', '2025-12-16 02:40:40'),
(3, 'alice_sales', '$2y$12$bmBY03Dv2V1PemfJLF6QQeALTenebAQdWv1JwOD3FVEKlHhJwmGDO', 3, '2025-12-16', '2025-12-16 02:40:40', '2025-12-16 02:40:40'),
(4, 'bob_sales', '$2y$12$IIWZDWbAHJk2A/UI6uGZ8.p7uAT0aZnhTCrVMeK39MiZu8kET9MvK', 3, '2025-12-16', '2025-12-16 02:40:40', '2025-12-16 02:40:40'),
(5, 'carol_support', '$2y$12$XyCSLIGR15myscQqIkYUZONatR3r1hb/v./rCc7W9f2OyazWMybY2', 4, '2025-12-16', '2025-12-16 02:40:40', '2025-12-16 02:40:40'),
(6, 'david_analyst', '$2y$12$QttSfvce3qQ4QkWT879H.O2GI1SJk5udgtzL1SUiGqAxZds.q6iyG', 5, '2025-12-16', '2025-12-16 02:40:41', '2025-12-16 02:40:41');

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Enterprise Solutions', 'Large-scale business solutions for enterprise clients', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(2, 'Cloud Services', 'Cloud infrastructure and hosting services', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(4, 'Support Services', 'Technical support and maintenance services', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(5, 'Training', 'Employee training and development programs', '2025-12-16 02:40:41', '2025-12-16 02:40:41');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_info` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `status` enum('Active','Inactive','Pending') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `contact_info`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Acme Corporation', '(555) 123-4567', '123 Business Ave, New York, NY 10001', 'Active', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(2, 'TechStart Inc', '(555) 234-5678', '456 Innovation Blvd, San Francisco, CA 94105', 'Active', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(4, 'Finance Solutions Group', '(555) 456-7890', '321 Wall Street, Boston, MA 02101', 'Active', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(5, 'Retail Express', '(555) 567-8901', '654 Market Place, Atlanta, GA 30303', 'Inactive', '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(6, 'Manufacturing Plus', '(555) 678-9012', '987 Factory Lane, Detroit, MI 48201', 'Active', '2025-12-16 02:40:41', '2025-12-16 02:40:41');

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
-- Table structure for table `interaction_logs`
--

CREATE TABLE `interaction_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `notes` text NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interaction_logs`
--

INSERT INTO `interaction_logs` (`id`, `date`, `notes`, `customer_id`, `staff_id`, `created_at`, `updated_at`) VALUES
(1, '2025-12-10', 'Phone call with Acme Corp. Discussed their current challenges.', 1, 2, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(2, '2025-12-12', 'Email sent with service proposal and pricing details.', 2, 3, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(4, '2025-12-15', 'Follow-up email sent. Waiting for client response on contract.', 4, 3, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(6, '2025-12-16', 'Meeting notes documented for Manufacturing Plus review.', 6, 2, '2025-12-16 02:40:41', '2025-12-16 02:40:41');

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
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `notes` text NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_sr` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `date`, `notes`, `customer_id`, `assigned_sr`, `category_id`, `created_at`, `updated_at`) VALUES
(1, '2025-12-11', 'Initial contact made. Client interested in enterprise solutions.', 1, 'Alice Johnson', 1, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(2, '2025-12-13', 'Follow-up call scheduled. Discussed pricing options.', 2, 'Bob Williams', 2, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(4, '2025-12-15', 'Contract sent. Awaiting client review and approval.', 4, 'Bob Williams', 1, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(5, '2025-12-16', 'New lead from referral. Initial discovery call pending.', 5, 'Alice Johnson', 4, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(6, '2025-12-16', 'Cold outreach. High potential enterprise client.', 6, 'Bob Williams', 5, '2025-12-16 02:40:41', '2025-12-16 02:40:41');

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
(4, '2025_12_16_101838_create_system_roles_table', 1),
(5, '2025_12_16_101942_create_accounts_table', 1),
(6, '2025_12_16_101942_create_categories_table', 1),
(7, '2025_12_16_101943_create_customers_table', 1),
(8, '2025_12_16_101943_create_staff_table', 1),
(9, '2025_12_16_101944_create_interaction_logs_table', 1),
(10, '2025_12_16_101944_create_leads_table', 1);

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
('BfsVTVStgFhttRMiiGSv2trFpuIAd7Bt8pcYASrU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid1U1WHZESFFYd201SXNRZ3VweHV5QVloemlISDN1cEZQQlhzR0toWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jYXRlZ29yaWVzIjtzOjU6InJvdXRlIjtzOjE2OiJjYXRlZ29yaWVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765881870);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `account_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `role`, `email`, `account_id`, `created_at`, `updated_at`) VALUES
(1, 'John Smith', 'Manager', 'john.smith@company.com', 2, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(2, 'Alice Johnson', 'Sales Executive', 'alice.johnson@company.com', 3, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(3, 'Bob Williams', 'Sales Executive', 'bob.williams@company.com', 4, '2025-12-16 02:40:41', '2025-12-16 02:40:41'),
(5, 'David Miller', 'Analyst', 'david.miller@company.com', 6, '2025-12-16 02:40:41', '2025-12-16 02:40:41');

-- --------------------------------------------------------

--
-- Table structure for table `system_roles`
--

CREATE TABLE `system_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_roles`
--

INSERT INTO `system_roles` (`id`, `role_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'Full access to all system features and user management', '2025-12-16 02:40:39', '2025-12-16 02:40:39'),
(2, 'Manager', 'Can manage customers, leads, and staff reports', '2025-12-16 02:40:39', '2025-12-16 02:40:39'),
(3, 'Sales Executive', 'Can manage own leads and customer interactions', '2025-12-16 02:40:39', '2025-12-16 02:40:39'),
(4, 'Support Staff', 'Can log customer interactions and respond to inquiries', '2025-12-16 02:40:39', '2025-12-16 02:40:39'),
(5, 'Analyst', 'Can view reports and analyze customer data', '2025-12-16 02:40:39', '2025-12-16 02:40:39');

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
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `accounts_username_unique` (`username`),
  ADD KEY `accounts_role_foreign` (`role`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `interaction_logs`
--
ALTER TABLE `interaction_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interaction_logs_customer_id_foreign` (`customer_id`),
  ADD KEY `interaction_logs_staff_id_foreign` (`staff_id`);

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
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leads_customer_id_foreign` (`customer_id`),
  ADD KEY `leads_category_id_foreign` (`category_id`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_email_unique` (`email`),
  ADD KEY `staff_account_id_foreign` (`account_id`);

--
-- Indexes for table `system_roles`
--
ALTER TABLE `system_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `system_roles_role_name_unique` (`role_name`);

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
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interaction_logs`
--
ALTER TABLE `interaction_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `system_roles`
--
ALTER TABLE `system_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_role_foreign` FOREIGN KEY (`role`) REFERENCES `system_roles` (`id`);

--
-- Constraints for table `interaction_logs`
--
ALTER TABLE `interaction_logs`
  ADD CONSTRAINT `interaction_logs_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interaction_logs_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `leads_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
