-- Migration: Create database views
-- Description: Useful views for reporting and data access

-- View: Active Partner Jobs
CREATE OR REPLACE VIEW `v_active_partner_jobs` AS
SELECT 
    `j`.`id` AS `id`,
    `j`.`partner_id` AS `partner_id`,
    `j`.`job_title` AS `job_title`,
    `j`.`job_description` AS `job_description`,
    `j`.`requirements` AS `requirements`,
    `j`.`salary_range` AS `salary_range`,
    `j`.`location` AS `location`,
    `j`.`employment_type` AS `employment_type`,
    `j`.`status` AS `status`,
    `j`.`view_count` AS `view_count`,
    `j`.`posted_date` AS `posted_date`,
    `j`.`expiry_date` AS `expiry_date`,
    `j`.`created_at` AS `created_at`,
    `j`.`updated_at` AS `updated_at`,
    `p`.`company_name` AS `company_name`,
    `p`.`company_logo` AS `company_logo`,
    `p`.`company_description` AS `company_description`,
    `p`.`website` AS `website`,
    `p`.`industry` AS `industry`,
    `p`.`contact_person` AS `contact_person`,
    `p`.`contact_number` AS `contact_number`,
    `p`.`email` AS `email`
FROM (`uap_partner_jobs` `j` 
JOIN `uap_partners` `p` ON(`j`.`partner_id` = `p`.`id`))
WHERE `j`.`status` = 'active' 
  AND `p`.`status` = 'approved' 
  AND (`j`.`expiry_date` IS NULL OR `j`.`expiry_date` >= CURDATE());

-- View: Admin Dashboard
CREATE OR REPLACE VIEW `v_admin_dashboard` AS
SELECT 
    `a`.`id` AS `id`,
    `a`.`alumni_no` AS `alumni_no`,
    `a`.`student_no` AS `student_no`,
    CONCAT(`a`.`first_name`, ' ', `a`.`last_name`) AS `full_name`,
    `a`.`email` AS `email`,
    `r`.`role_name` AS `role_name`,
    `a`.`status` AS `status`,
    `dp`.`program_name` AS `degree_program`,
    `dp`.`program_code` AS `program_code`,
    `ai`.`year_graduated` AS `year_graduated`,
    `es`.`employment_status` AS `employment_status`,
    `cj`.`company_name` AS `company_name`,
    `cj`.`job_title` AS `job_title`,
    `a`.`created_at` AS `created_at`
FROM (((((`uap_alumni` `a` 
LEFT JOIN `uap_user_roles` `r` ON(`a`.`role_id` = `r`.`id`)) 
LEFT JOIN `uap_academic_info` `ai` ON(`a`.`id` = `ai`.`alumni_id`))
LEFT JOIN `uap_degree_programs` `dp` ON(`ai`.`degree_program_id` = `dp`.`id`))
LEFT JOIN `uap_employment_status` `es` ON(`a`.`id` = `es`.`alumni_id`)) 
LEFT JOIN `uap_current_jobs` `cj` ON(`a`.`id` = `cj`.`alumni_id`));

-- View: Alumni Directory
CREATE OR REPLACE VIEW `v_alumni_directory` AS
SELECT 
    `a`.`alumni_no` AS `alumni_no`,
    CONCAT(`a`.`first_name`, ' ', `a`.`last_name`) AS `full_name`,
    `dp`.`program_name` AS `degree_program`,
    `dp`.`program_code` AS `program_code`,
    `ai`.`year_graduated` AS `year_graduated`,
    `cj`.`company_name` AS `company_name`,
    `cj`.`job_title` AS `job_title`
FROM (((`uap_alumni` `a` 
LEFT JOIN `uap_academic_info` `ai` ON(`a`.`id` = `ai`.`alumni_id`))
LEFT JOIN `uap_degree_programs` `dp` ON(`ai`.`degree_program_id` = `dp`.`id`))
LEFT JOIN `uap_current_jobs` `cj` ON(`a`.`id` = `cj`.`alumni_id`))
WHERE `a`.`status` = 'approved' 
  AND `a`.`is_active` = 1;

-- View: Partner Statistics
CREATE OR REPLACE VIEW `v_partner_statistics` AS
SELECT 
    `p`.`id` AS `id`,
    `p`.`company_name` AS `company_name`,
    `p`.`status` AS `status`,
    COUNT(`j`.`id`) AS `total_jobs`,
    SUM(CASE WHEN `j`.`status` = 'active' THEN 1 ELSE 0 END) AS `active_jobs`,
    SUM(CASE WHEN `j`.`status` = 'inactive' THEN 1 ELSE 0 END) AS `inactive_jobs`,
    SUM(`j`.`view_count`) AS `total_views`,
    MAX(`j`.`posted_date`) AS `last_job_date`
FROM (`uap_partners` `p` 
LEFT JOIN `uap_partner_jobs` `j` ON(`p`.`id` = `j`.`partner_id`))
GROUP BY `p`.`id`, `p`.`company_name`, `p`.`status`;
