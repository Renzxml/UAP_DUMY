-- Migration: Create academic info table
-- Description: Stores alumni academic information

CREATE TABLE IF NOT EXISTS `uap_academic_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `alumni_id` int(11) NOT NULL,
  `degree_program_id` int(11) NOT NULL,
  `year_graduated` year(4) NOT NULL,
  `campus` enum('Biglang Awa Campus','Congressional Extension','Camarin Extension','Sangandaan Campus','Tandang Sora') NOT NULL,
  `proof_document` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `alumni_id` (`alumni_id`),
  KEY `degree_program_id` (`degree_program_id`),
  KEY `idx_academic_alumni_id` (`alumni_id`),
  CONSTRAINT `uap_academic_info_ibfk_1` FOREIGN KEY (`alumni_id`) REFERENCES `uap_alumni` (`id`) ON DELETE CASCADE,
  CONSTRAINT `uap_academic_info_ibfk_2` FOREIGN KEY (`degree_program_id`) REFERENCES `uap_degree_programs` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
