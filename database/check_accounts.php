<?php
/**
 * Check Accounts - Diagnostic Tool
 * Checks what accounts exist in the database
 */

require_once __DIR__ . '/../config/db.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "===========================================\n";
    echo "  Account Diagnostic Tool\n";
    echo "===========================================\n\n";
    
    // Check uap_users (Admin/SuperAdmin)
    echo "📋 Checking uap_users table (Admin/SuperAdmin):\n";
    echo "-------------------------------------------\n";
    $users = $pdo->query("
        SELECT 
            u.id,
            u.email,
            u.first_name,
            u.last_name,
            u.role_id,
            r.role_name,
            u.is_active,
            u.password IS NOT NULL as has_password,
            LENGTH(u.password) as password_length
        FROM uap_users u
        LEFT JOIN uap_user_roles r ON u.role_id = r.id
        ORDER BY u.role_id
    ")->fetchAll();
    
    if (empty($users)) {
        echo "  ⚠ No users found in uap_users table!\n";
    } else {
        foreach ($users as $user) {
            echo "\n  ID: {$user['id']}\n";
            echo "  Email: {$user['email']}\n";
            echo "  Name: {$user['first_name']} {$user['last_name']}\n";
            echo "  Role: {$user['role_name']} (ID: {$user['role_id']})\n";
            echo "  Active: " . ($user['is_active'] ? 'Yes' : 'No') . "\n";
            echo "  Has Password: " . ($user['has_password'] ? 'Yes' : 'No') . "\n";
            echo "  Password Length: {$user['password_length']}\n";
        }
    }
    
    // Check uap_alumni
    echo "\n\n📋 Checking uap_alumni table:\n";
    echo "-------------------------------------------\n";
    $alumni = $pdo->query("
        SELECT 
            a.id,
            a.email,
            a.first_name,
            a.last_name,
            a.alumni_no,
            a.status,
            a.is_active,
            a.password IS NOT NULL as has_password,
            LENGTH(a.password) as password_length
        FROM uap_alumni a
        LIMIT 5
    ")->fetchAll();
    
    if (empty($alumni)) {
        echo "  ⚠ No alumni found in uap_alumni table!\n";
    } else {
        echo "  Found " . count($alumni) . " alumni (showing first 5):\n";
        foreach ($alumni as $alum) {
            echo "\n  ID: {$alum['id']}\n";
            echo "  Email: {$alum['email']}\n";
            echo "  Name: {$alum['first_name']} {$alum['last_name']}\n";
            echo "  Alumni No: " . ($alum['alumni_no'] ?? 'Not assigned') . "\n";
            echo "  Status: {$alum['status']}\n";
            echo "  Active: " . ($alum['is_active'] ? 'Yes' : 'No') . "\n";
            echo "  Has Password: " . ($alum['has_password'] ? 'Yes' : 'No') . "\n";
        }
    }
    
    // Check uap_partners
    echo "\n\n📋 Checking uap_partners table:\n";
    echo "-------------------------------------------\n";
    $partners = $pdo->query("
        SELECT COUNT(*) as count FROM uap_partners
    ")->fetch();
    echo "  Found {$partners['count']} partners\n";
    
    // Test password verification
    echo "\n\n🔐 Testing Password Hash:\n";
    echo "-------------------------------------------\n";
    $testPassword = 'password123';
    $testHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    $verified = password_verify($testPassword, $testHash);
    echo "  Password: $testPassword\n";
    echo "  Hash: $testHash\n";
    echo "  Verification: " . ($verified ? '✓ PASS' : '✗ FAIL') . "\n";
    
    // Try to login with admin credentials
    echo "\n\n🔑 Testing Admin Login:\n";
    echo "-------------------------------------------\n";
    $testEmail = 'admin@ucc.edu.ph';
    $stmt = $pdo->prepare("
        SELECT 
            u.email,
            u.password,
            u.is_active,
            u.role_id,
            r.role_name
        FROM uap_users u
        LEFT JOIN uap_user_roles r ON u.role_id = r.id
        WHERE u.email = ?
    ");
    $stmt->execute([$testEmail]);
    $testUser = $stmt->fetch();
    
    if ($testUser) {
        echo "  ✓ User found: {$testUser['email']}\n";
        echo "  Role: {$testUser['role_name']}\n";
        echo "  Active: " . ($testUser['is_active'] ? 'Yes' : 'No') . "\n";
        $passCheck = password_verify($testPassword, $testUser['password']);
        echo "  Password Check: " . ($passCheck ? '✓ PASS' : '✗ FAIL') . "\n";
        
        if (!$passCheck) {
            echo "\n  ⚠ Password mismatch! Stored hash:\n";
            echo "  {$testUser['password']}\n";
        }
    } else {
        echo "  ✗ User not found: $testEmail\n";
    }
    
    echo "\n===========================================\n\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
