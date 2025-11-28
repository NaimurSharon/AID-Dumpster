CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_es` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` enum('home','security','chefs','wellness','events','gifting','assistance','transport','concierge') NOT NULL,
  `price_type` enum('fixed','hourly') NOT NULL DEFAULT 'fixed',
  `base_price` decimal(10,2) NOT NULL,
  `hourly_rate` decimal(10,2) DEFAULT NULL,
  `min_duration` int DEFAULT NULL COMMENT 'in minutes',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
