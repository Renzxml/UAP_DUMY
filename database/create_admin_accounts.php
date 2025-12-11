<?php
/**
 * Create Admin Accounts
 * Creates default admin and superadmin accounts for testing
 * 
 * Usage: php database/create_admin_accounts.php
 */

// Load database configuration
$configFile = __DIR__ . '/../config/db.php';

if (file_exists($configFile)) {
    echo "✓ Found config file: " . $configFile . "\n";
    
    // Include the config file
    require_once $configFile;
    
    // Debug: Check what constants/variables are available
    echo "Checking database configuration...\n";
    
    // Try different possible configurations
    if (defined('DB_HOST')) {
        echo "✓ Using constants (DB_HOST, etc.)\n";
        $db_host = DB_HOST;
        $db_name = DB_NAME;
        $db_user = DB_USER;
        $db_pass = DB_PASS;
    } elseif (isset($db_config) && is_array($db_config)) {
        echo "✓ Using \$db_config array\n";
        $db_host = $db_config['host'] ?? 'localhost';
        $db_name = $db_config['database'] ?? $db_config['dbname'] ?? 'alumni-dumy';
        $db_user = $db_config['username'] ?? $db_config['user'] ?? 'root';
        $db_pass = $db_config['password'] ?? $db_config['pass'] ?? '';
    } else {
        echo "⚠ Config loaded but no constants found. Using defaults.\n";
        $db_host = 'localhost';
        $db_name = 'alumni-dumy'; // Correct database name
        $db_user = 'root';
        $db_pass = '';
    }
} else {
    echo "⚠ Config file not found. Using default database configuration.\n";
    $db_host = 'localhost';
    $db_name = 'alumni-dumy'; // Correct database name
    $db_user = 'root';
    $db_pass = '';
}

echo "===========================================\n";
echo "  Create Admin Accounts\n";
echo "===========================================\n\n";

echo "Database Configuration:\n";
echo "  Host: $db_host\n";
echo "  Database: $db_name\n";
echo "  Username: $db_user\n";
echo "  Password: " . str_repeat('*', strlen($db_pass)) . "\n\n";

try {
    // Connect to database
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "✓ Connected to database: $db_name\n\n";
    
    // Check if uap_users table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'uap_users'")->fetchAll();
    if (empty($tables)) {
        echo "❌ Table 'uap_users' does not exist in database '$db_name'\n";
        echo "Please run the database migrations first.\n";
        exit(1);
    }
    
    echo "✓ Table 'uap_users' exists\n";
    
    // Password: password123
    $hashedPassword = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    
    // Create SuperAdmin
    echo "Creating SuperAdmin account...\n";
    $superadminSql = "INSERT INTO uap_users 
        (email, first_name, middle_name, last_name, password, role_id, is_active, status, activation_token, created_at, updated_at) 
        VALUES 
        ('superadmin@ucc.edu.ph', 'Super', 'Admin', 'User', ?, 1, 1, 'approved', '', NOW(), NOW())
        ON DUPLICATE KEY UPDATE 
        password = VALUES(password), updated_at = NOW()";
    
    $stmt = $pdo->prepare($superadminSql);
    $stmt->execute([$hashedPassword]);
    echo "  ✓ SuperAdmin: superadmin@ucc.edu.ph\n";
    
    // Create Admin
    echo "Creating Admin account...\n";
    $adminSql = "INSERT INTO uap_users 
        (email, first_name, middle_name, last_name, password, role_id, is_active, status, activation_token, created_at, updated_at) 
        VALUES 
        ('admin@ucc.edu.ph', 'Admin', 'Staff', 'User', ?, 2, 1, 'approved', '', NOW(), NOW())
        ON DUPLICATE KEY UPDATE 
        password = VALUES(password), updated_at = NOW()";
    
    $stmt = $pdo->prepare($adminSql);
    $stmt->execute([$hashedPassword]);
    echo "  ✓ Admin: admin@ucc.edu.ph\n";
    
    // Create Additional Admin
    echo "Creating Additional Admin account...\n";
    $staffSql = "INSERT INTO uap_users 
        (email, first_name, middle_name, last_name, password, role_id, is_active, status, activation_token, department, position, created_at, updated_at) 
        VALUES 
        ('staff@ucc.edu.ph', 'John', 'A.', 'Doe', ?, 2, 1, 'approved', '', 'IT Department', 'System Administrator', NOW(), NOW())
        ON DUPLICATE KEY UPDATE 
        password = VALUES(password), updated_at = NOW()";
    
    $stmt = $pdo->prepare($staffSql);
    $stmt->execute([$hashedPassword]);
    echo "  ✓ Staff Admin: staff@ucc.edu.ph\n";
    
    echo "\n===========================================\n";
    echo "  Accounts Created Successfully!\n";
    echo "===========================================\n\n";
    
    // Display account information
    echo "Login Credentials:\n";
    echo "-------------------------------------------\n";
    
    $accounts = $pdo->query("
        SELECT 
            email,
            CONCAT(first_name, ' ', last_name) as name,
            CASE 
                WHEN role_id = 1 THEN 'SuperAdmin'
                WHEN role_id = 2 THEN 'Admin'
                ELSE 'Unknown'
            END as role
        FROM uap_users 
        WHERE role_id IN (1, 2)
        ORDER BY role_id
    ")->fetchAll();
    
    foreach ($accounts as $account) {
        echo "\n{$account['role']}:\n";
        echo "  Email:    {$account['email']}\n";
        echo "  Name:     {$account['name']}\n";
        echo "  Password: password123\n";
    }
    
    echo "\n-------------------------------------------\n";
    echo "\n✓ You can now login with these accounts!\n";
    echo "  Login URL: http://localhost/alumniportal/?url=guest/login\n\n";
    
} catch (PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n";
    
    if ($e->getCode() == 1049) {
        echo "The database 'alumni-dumy' doesn't exist. Let's create it...\n\n";
        
        // Try to create the database
        try {
            $pdo = new PDO(
                "mysql:host=$db_host;charset=utf8mb4",
                $db_user,
                $db_pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
            
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            echo "✓ Database '$db_name' created successfully!\n";
            echo "Please run the database migrations first, then run this script again.\n";
            
        } catch (PDOException $createError) {
            echo "❌ Failed to create database: " . $createError->getMessage() . "\n";
            echo "Please create the database manually:\n";
            echo "1. Open phpMyAdmin (http://localhost/phpmyadmin)\n";
            echo "2. Create database: 'alumni-dumy'\n";
            echo "3. Run the database migrations\n";
            echo "4. Run this script again\n";
        }
    } else {
        echo "Please check your database configuration and ensure:\n";
        echo "1. The database '$db_name' exists\n";
        echo "2. The user has proper permissions\n";
        echo "3. MySQL server is running\n";
    }
    exit(1);
}