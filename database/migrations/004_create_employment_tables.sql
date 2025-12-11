-- Migration: Create employment status and current jobs tables
-- Description: Stores alumni employment information

-- Employment Status Table
CREATE TABLE IF NOT EXISTS `uap_employment_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `alumni_id` int(11) NOT NULL,
  `employment_status` enum('Employed (Full-time)','Employed (Part-time)','Self-employed','Unemployed (Looking for work)','Unemployed (Not looking for work)','Other') NOT NULL,
  `other_status` varchar(255) DEFAULT NULL,
  `job_search_start` date DEFAULT NULL,
  `first_job_duration` enum('Less than 1 month','1 to 6 months','7 to 12 months','More than 1 year') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `alumni_id` (`alumni_id`),
  CONSTRAINT `uap_employment_status_ibfk_1` FOREIGN KEY (`alumni_id`) REFERENCES `uap_alumni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Current Jobs Table
CREATE TABLE IF NOT EXISTS `uap_current_jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `alumni_id` int(11) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `company_address` text DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `employment_type` enum('Permanent/Regular','Contractual/Fixed Term','Casual/Job Order') DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `job_relation` enum('Directly Related','Somewhat Related','Not Related') DEFAULT NULL,
  `monthly_salary` enum('Below ₱15,000','₱15,000 to ₱25,000','₱25,001 to ₱45,000','₱45,001 to ₱65,000','Above ₱65,000') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `alumni_id` (`alumni_id`),
  CONSTRAINT `uap_current_jobs_ibfk_1` FOREIGN KEY (`alumni_id`) REFERENCES `uap_alumni` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
