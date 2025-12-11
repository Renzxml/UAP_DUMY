<?php
/**
 * Data Migration Script
 * Migrates existing alumni from uap_users to uap_alumni
 * 
 * Usage: php database/migrate_existing_data.php
 */

// Load database configuration
require_once __DIR__ . '/../config/db.php';

echo "===========================================\n";
echo "  Alumni Data Migration\n";
echo "===========================================\n\n";

try {
    // Connect to database
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "✓ Connected to database: " . DB_NAME . "\n\n";
    
    // Check if there are users to migrate
    $checkSql = "SELECT COUNT(*) as count FROM uap_users WHERE role_id = 3 OR role_id IS NULL";
    $count = $pdo->query($checkSql)->fetch()['count'];
    
    if ($count == 0) {
        echo "No alumni users found in uap_users table.\n";
        echo "Migration not needed.\n";
        exit(0);
    }
    
    echo "Found $count potential alumni users to migrate.\n";
    echo "Starting migration...\n\n";
    
    $pdo->beginTransaction();
    
    // Get all users that should be alumni (role_id = 3 or NULL, excluding admins)
    $usersSql = "SELECT * FROM uap_users 
                 WHERE (role_id = 3 OR role_id IS NULL) 
                 AND COALESCE(is_admin, 0) = 0 
                 AND COALESCE(is_superadmin, 0) = 0";
    $users = $pdo->query($usersSql)->fetchAll();
    
    $migrated = 0;
    $skipped = 0;
    $errors = 0;
    
    foreach ($users as $user) {
        try {
            // Check if already exists in alumni table
            $checkAlumni = $pdo->prepare("SELECT id FROM uap_alumni WHERE email = ? OR student_no = ?");
            $checkAlumni->execute([$user['email'], $user['student_no']]);
            
            if ($checkAlumni->fetch()) {
                echo "  ⊘ Skipped: {$user['email']} (already exists in alumni table)\n";
                $skipped++;
                continue;
            }
            
            // Insert into uap_alumni
            $insertAlumni = "INSERT INTO uap_alumni 
                (student_no, email, first_name, middle_name, last_name, 
                 birthdate, gender, contact_number, current_address, 
                 emergency_contact, profile_picture, password, 
                 status, activation_token, role_id, is_active, created_at, updated_at)
                VALUES 
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 3, 1, ?, ?)";
            
            $stmt = $pdo->prepare($insertAlumni);
            $stmt->execute([
                $user['student_no'] ?? 'TEMP' . time() . rand(1000, 9999),
                $user['email'],
                $user['first_name'],
                $user['middle_name'],
                $user['last_name'],
                $user['birthdate'],
                $user['gender'],
                $user['contact_number'],
                $user['address'],
                $user['emergency_contact'],
                $user['profile_picture'] ?? '/images/default_avatar.jpg',
                $user['password'],
                $user['status'] ?? 'approved',
                $user['activation_token'] ?? bin2hex(random_bytes(16)),
                $user['created_at'] ?? date('Y-m-d H:i:s'),
                $user['updated_at'] ?? date('Y-m-d H:i:s')
            ]);
            
            $alumniId = $pdo->lastInsertId();
            
            // Try to create academic info if we have course/year data
            if (!empty($user['course']) || !empty($user['year_graduated'])) {
                // Try to match course to degree program
                $degreeId = 2; // Default to BSIT
                
                if (!empty($user['course'])) {
                    $courseLookup = $pdo->prepare("SELECT id FROM uap_degree_programs 
                                                   WHERE program_name LIKE ? 
                                                   OR program_code LIKE ? 
                                                   LIMIT 1");
                    $courseLookup->execute([
                        '%' . $user['course'] . '%',
                        '%' . $user['course'] . '%'
                    ]);
                    $degreeMatch = $courseLookup->fetch();
                    if ($degreeMatch) {
                        $degreeId = $degreeMatch['id'];
                    }
                }
                
                $insertAcademic = "INSERT INTO uap_academic_info 
                    (alumni_id, degree_program_id, year_graduated, campus, created_at)
                    VALUES (?, ?, ?, 'Biglang Awa Campus', NOW())";
                
                $academicStmt = $pdo->prepare($insertAcademic);
                $academicStmt->execute([
                    $alumniId,
                    $degreeId,
                    $user['year_graduated'] ?? date('Y')
                ]);
            }
            
            // Create employment status if available
            if (!empty($user['employment_status'])) {
                $insertEmployment = "INSERT INTO uap_employment_status 
                    (alumni_id, employment_status, created_at)
                    VALUES (?, ?, NOW())";
                
                $empStmt = $pdo->prepare($insertEmployment);
                $empStmt->execute([
                    $alumniId,
                    $user['employment_status']
                ]);
            }
            
            // Create current job if available
            if (!empty($user['company_name']) || !empty($user['job_title'])) {
                $insertJob = "INSERT INTO uap_current_jobs 
                    (alumni_id, company_name, job_title, created_at)
                    VALUES (?, ?, ?, NOW())";
                
                $jobStmt = $pdo->prepare($insertJob);
                $jobStmt->execute([
                    $alumniId,
                    $user['company_name'] ?? '',
                    $user['job_title'] ?? ''
                ]);
            }
            
            echo "  ✓ Migrated: {$user['email']}\n";
            $migrated++;
            
        } catch (PDOException $e) {
            echo "  ✗ Error migrating {$user['email']}: " . $e->getMessage() . "\n";
            $errors++;
        }
    }
    
    $pdo->commit();
    
    echo "\n===========================================\n";
    echo "  Migration Complete\n";
    echo "===========================================\n";
    echo "  Migrated: $migrated\n";
    echo "  Skipped:  $skipped\n";
    echo "  Errors:   $errors\n";
    echo "===========================================\n\n";
    
    if ($migrated > 0) {
        echo "✓ Alumni data successfully migrated!\n";
        echo "\nNote: Original data in uap_users table is preserved.\n";
        echo "You can now login with your alumni accounts.\n\n";
        
        // Ask if user wants to generate alumni numbers
        echo "Generate alumni numbers for migrated alumni? (y/n): ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        fclose($handle);
        
        if (trim(strtolower($line)) === 'y') {
            echo "\nGenerating alumni numbers...\n";
            $pdo->query("CALL manual_generate_alumni_numbers()");
            echo "✓ Alumni numbers generated!\n";
        }
    }
    
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "✗ Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
