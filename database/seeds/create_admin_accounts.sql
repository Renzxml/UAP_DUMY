-- Seed: Create Admin and SuperAdmin Accounts
-- Description: Creates default admin accounts for testing and initial setup
-- Password for all accounts: password123

-- Insert SuperAdmin Account
INSERT INTO `uap_users` 
(`email`, `first_name`, `middle_name`, `last_name`, `password`, `role_id`, `is_active`, `status`, `activation_token`, `created_at`, `updated_at`) 
VALUES 
('superadmin@ucc.edu.ph', 'Super', 'Admin', 'User', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, 'approved', '', NOW(), NOW())
ON DUPLICATE KEY UPDATE 
email = email;

-- Insert Admin Account
INSERT INTO `uap_users` 
(`email`, `first_name`, `middle_name`, `last_name`, `password`, `role_id`, `is_active`, `status`, `activation_token`, `created_at`, `updated_at`) 
VALUES 
('admin@ucc.edu.ph', 'Admin', 'Staff', 'User', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, 'approved', '', NOW(), NOW())
ON DUPLICATE KEY UPDATE 
email = email;

-- Insert Additional Admin for Testing
INSERT INTO `uap_users` 
(`email`, `first_name`, `middle_name`, `last_name`, `password`, `role_id`, `is_active`, `status`, `activation_token`, `department`, `position`, `created_at`, `updated_at`) 
VALUES 
('staff@ucc.edu.ph', 'John', 'A.', 'Doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, 'approved', '', 'IT Department', 'System Administrator', NOW(), NOW())
ON DUPLICATE KEY UPDATE 
email = email;

-- Display created accounts
SELECT 
    'Admin Accounts Created' as message,
    email,
    CONCAT(first_name, ' ', last_name) as name,
    CASE 
        WHEN role_id = 1 THEN 'SuperAdmin'
        WHEN role_id = 2 THEN 'Admin'
        ELSE 'Unknown'
    END as role,
    'password123' as password
FROM uap_users 
WHERE role_id IN (1, 2)
ORDER BY role_id;
