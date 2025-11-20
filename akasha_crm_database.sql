-- Akasha CRM Database Export
-- Generated: 2025-11-20 05:42:27
-- Fixed: Correct table drop order for foreign key constraints

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Drop all tables first (in correct order - child tables before parent tables)
DROP TABLE IF EXISTS `lead_status_history`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `manager_broker_assignments`;
DROP TABLE IF EXISTS `broker_employees`;
DROP TABLE IF EXISTS `brokers`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

-- Table structure for table `users`
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `role` enum('admin','manager','broker','crm') NOT NULL DEFAULT 'crm',
  `assigned_by` bigint(20) unsigned DEFAULT NULL,
  `broker_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`),
  KEY `users_assigned_by_foreign` (`assigned_by`),
  KEY `users_broker_id_foreign` (`broker_id`),
  CONSTRAINT `users_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `brokers`
CREATE TABLE `brokers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `registration_type` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `account_details` text DEFAULT NULL,
  `gst` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `rera_reg_no` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `brokers_user_id_foreign` (`user_id`),
  KEY `brokers_verified_by_foreign` (`verified_by`),
  KEY `brokers_verification_status_index` (`verification_status`),
  CONSTRAINT `brokers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `brokers_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `broker_employees`
CREATE TABLE `broker_employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `broker_id` bigint(20) unsigned NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `employee_number` varchar(255) DEFAULT NULL,
  `employee_pin` varchar(10) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `broker_employees_user_id_foreign` (`user_id`),
  KEY `broker_employees_broker_id_index` (`broker_id`),
  CONSTRAINT `broker_employees_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `broker_employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `customers`
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `registration_type` varchar(255) DEFAULT NULL,
  `is_direct_visit` tinyint(1) NOT NULL DEFAULT 0,
  `assigned_manager_id` bigint(20) unsigned DEFAULT NULL,
  `direct_visit_source` varchar(255) DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_contact_number` varchar(20) NOT NULL,
  `phone_normalized` varchar(20) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `current_living_city` varchar(255) DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `preferred_size` varchar(255) DEFAULT NULL,
  `client_budget` decimal(15,2) DEFAULT NULL,
  `finalize_time_period` varchar(255) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `broker_id` bigint(20) unsigned DEFAULT NULL,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `submitted_by` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `is_duplicate` tinyint(1) NOT NULL DEFAULT 0,
  `duplicate_of_lead_id` bigint(20) unsigned DEFAULT NULL,
  `duplicate_checked_at` timestamp NULL DEFAULT NULL,
  `lockin_start` timestamp NULL DEFAULT NULL,
  `lockin_end` timestamp NULL DEFAULT NULL,
  `is_expired` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_broker_id_foreign` (`broker_id`),
  KEY `customers_employee_id_foreign` (`employee_id`),
  KEY `customers_submitted_by_foreign` (`submitted_by`),
  KEY `customers_assigned_manager_id_foreign` (`assigned_manager_id`),
  KEY `customers_duplicate_of_lead_id_foreign` (`duplicate_of_lead_id`),
  KEY `customers_status_index` (`status`),
  KEY `customers_is_duplicate_index` (`is_duplicate`),
  KEY `customers_is_direct_visit_index` (`is_direct_visit`),
  KEY `customers_phone_normalized_index` (`phone_normalized`),
  CONSTRAINT `customers_assigned_manager_id_foreign` FOREIGN KEY (`assigned_manager_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `customers_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `customers_duplicate_of_lead_id_foreign` FOREIGN KEY (`duplicate_of_lead_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `customers_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `broker_employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `customers_submitted_by_foreign` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `lead_status_history`
CREATE TABLE `lead_status_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lead_status_history_created_by_foreign` (`created_by`),
  KEY `lead_status_history_customer_id_index` (`customer_id`),
  KEY `lead_status_history_status_index` (`status`),
  CONSTRAINT `lead_status_history_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lead_status_history_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `manager_broker_assignments`
CREATE TABLE `manager_broker_assignments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `broker_id` bigint(20) unsigned NOT NULL,
  `manager_id` bigint(20) unsigned NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `manager_broker_assignments_broker_id_manager_id_unique` (`broker_id`,`manager_id`),
  KEY `manager_broker_assignments_manager_id_index` (`manager_id`),
  CONSTRAINT `manager_broker_assignments_broker_id_foreign` FOREIGN KEY (`broker_id`) REFERENCES `brokers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `manager_broker_assignments_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `migrations`
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations`
INSERT INTO `migrations` VALUES
('1', '2024_01_01_000001_create_users_table', '1'),
('2', '2024_01_01_000002_create_brokers_table', '1'),
('3', '2024_01_01_000003_create_broker_employees_table', '1'),
('4', '2024_01_01_000004_create_customers_table', '1'),
('5', '2024_01_01_000005_create_lead_status_history_table', '1'),
('6', '2024_01_01_000006_create_manager_broker_assignments_table', '1'),
('7', '2024_01_01_000007_add_foreign_keys_to_users_table', '1');

-- Dumping data for table `users`
INSERT INTO `users` VALUES
('1', 'admin', '9999999999', '1234', 'admin', NULL, NULL, '1', '2025-11-20 05:42:16', '2025-11-20 05:42:16');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
