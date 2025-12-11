<?php
/**
 * Reset Admin Passwords
 * Generates fresh password hashes and updates admin accounts
 */

require_once __DIR__ . '/../config/db.php';

echo "===========================================\n";
echo "  Reset Admin Passwords\n";
echo "===========================================\n\n";

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✓ Connected to database: " . DB_NAME . "\n\n";
    
    // Generate fresh password hash
    $password = 'password123';
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    
    echo "Generating fresh password hash...\n";
    echo "Password: $password\n";
    echo "New Hash: $newHash\n\n";
    
    // Test the new hash immediately
    $testVerify = password_verify($password, $newHash);
    echo "Verification Test: " . ($testVerify ? '✓ PASS' : '✗ FAIL') . "\n\n";
    
    if (!$testVerify) {
        die("✗ Error: Fresh hash verification failed! Something is wrong with PHP password functions.\n");
    }
    
    // Update all admin accounts
    echo "Updating admin accounts...\n";
    
    $updateSql = "UPDATE uap_users SET password = ? WHERE role_id IN (1, 2)";
    $stmt = $pdo->prepare($updateSql);
    $stmt->execute([$newHash]);
    
    $updated = $stmt->rowCount();
    echo "✓ Updated $updated admin accounts\n\n";
    
    // Verify the update
    echo "Verifying updated accounts...\n";
    echo "-------------------------------------------\n";
    
    $accounts = $pdo->query("
        SELECT 
            email,
            CONCAT(first_name, ' ', last_name) as name,
            password,
            CASE 
                WHEN role_id = 1 THEN 'SuperAdmin'
                WHEN role_id = 2 THEN 'Admin'
            END as role
        FROM uap_users 
        WHERE role_id IN (1, 2)
        ORDER BY role_id
    ")->fetchAll();
    
    foreach ($accounts as $account) {
        $verify = password_verify($password, $account['password']);
        echo "\n{$account['role']}: {$account['email']}\n";
        echo "  Name: {$account['name']}\n";
        echo "  Password: $password\n";
        echo "  Verification: " . ($verify ? '✓ PASS' : '✗ FAIL') . "\n";
    }
    
    echo "\n===========================================\n";
    echo "  Password Reset Complete!\n";
    echo "===========================================\n\n";
    
    echo "You can now login with:\n";
    echo "  Email: superadmin@ucc.edu.ph\n";
    echo "  Email: admin@ucc.edu.ph\n";
    echo "  Email: staff@ucc.edu.ph\n";
    echo "  Password: password123\n\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
