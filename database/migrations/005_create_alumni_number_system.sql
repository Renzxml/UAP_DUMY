-- Migration: Create alumni number generation system
-- Description: Counter table, stored procedures, functions, and triggers

-- Alumni Number Counter Table
CREATE TABLE IF NOT EXISTS `uap_alumni_no_counter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year_graduated` year(4) NOT NULL,
  `degree_program_id` int(11) NOT NULL,
  `counter` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_year_degree` (`year_graduated`,`degree_program_id`),
  KEY `degree_program_id` (`degree_program_id`),
  CONSTRAINT `uap_alumni_no_counter_ibfk_1` FOREIGN KEY (`degree_program_id`) REFERENCES `uap_degree_programs` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
