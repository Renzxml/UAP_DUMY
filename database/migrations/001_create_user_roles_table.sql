-- Migration: Create user roles table
-- Description: Defines all user roles in the system

CREATE TABLE IF NOT EXISTS `uap_user_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  `role_description` varchar(255) DEFAULT NULL,
  `permissions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default roles
INSERT INTO `uap_user_roles` (`id`, `role_name`, `role_description`, `permissions`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'Full system access including theme management', '{\"manage_themes\": true, \"manage_users\": true, \"manage_content\": true, \"manage_settings\": true, \"view_reports\": true}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'admin', 'System data management', '{\"manage_users\": true, \"manage_content\": true, \"view_reports\": true, \"approve_alumni\": true}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 'alumni', 'Alumni users with alumni numbers', '{\"view_profile\": true, \"edit_profile\": true, \"view_events\": true, \"view_jobs\": true}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(4, 'guest', 'Limited access without account', '{\"view_public_content\": true}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(5, 'partner', 'External partners who can post job opportunities', '{\"post_jobs\": true, \"manage_own_jobs\": true}', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
