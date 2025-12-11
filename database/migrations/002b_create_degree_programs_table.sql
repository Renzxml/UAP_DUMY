-- Migration: Create degree programs table
-- Description: Reference table for all degree programs

CREATE TABLE IF NOT EXISTS `uap_degree_programs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `program_code` varchar(10) NOT NULL,
  `program_name` varchar(255) NOT NULL,
  `college` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `program_code` (`program_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default degree programs
INSERT INTO `uap_degree_programs` (`id`, `program_code`, `program_name`, `college`, `is_active`) VALUES
(1, 'BSCS', 'Bachelor of Science in Computer Science', 'College of Liberal Arts and Sciences', 1),
(2, 'BSIT', 'Bachelor of Science in Information Technology', 'College of Liberal Arts and Sciences', 1),
(3, 'BSB', 'Bachelor of Science in Business', 'College of Business and Accountancy', 1),
(4, 'BSBA', 'Bachelor of Science in Business Administration', 'College of Business and Accountancy', 1),
(5, 'BSED', 'Bachelor of Secondary Education', 'College of Education', 1),
(6, 'BEED', 'Bachelor of Elementary Education', 'College of Education', 1),
(7, 'BSENG', 'Bachelor of Science in Engineering', 'College of Engineering', 1),
(8, 'BSN', 'Bachelor of Science in Nursing', 'College of Nursing', 1),
(9, 'BSPSYCH', 'Bachelor of Science in Psychology', 'College of Liberal Arts and Sciences', 1),
(10, 'BSCRIM', 'Bachelor of Science in Criminology', 'College of Criminal Justice Education', 1),
(11, 'BSACC', 'Bachelor of Science in Accountancy', 'College of Business and Accountancy', 1),
(12, 'BSHM', 'Bachelor of Science in Hospitality Management', 'College of Business and Accountancy', 1),
(13, 'BSTM', 'Bachelor of Science in Tourism Management', 'College of Business and Accountancy', 1),
(14, 'AB', 'Bachelor of Arts', 'College of Liberal Arts and Sciences', 1),
(15, 'LLB', 'Bachelor of Laws', 'College of Law', 1);
