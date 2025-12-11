<?php
/**
 * Migration Runner
 * Runs all database migrations in order
 * 
 * Usage: php database/run_migrations.php
 */

// Load database configuration
require_once __DIR__ . '/../config/db.php';

// Migration files in order
$migrations = [
    '001_create_user_roles_table.sql',
    '002_create_alumni_table.sql',
    '002b_create_degree_programs_table.sql',
    '003_create_academic_info_table.sql',
    '004_create_employment_tables.sql',
    '005_create_alumni_number_system.sql',
    '006_create_alumni_procedures.sql',
    '007_create_alumni_trigger.sql',
    '008_create_users_table.sql',
    '009_create_partners_tables.sql',
    '010_create_content_tables.sql',
    '011_create_system_tables.sql',
    '012_create_views.sql',
];

echo "===========================================\n";
echo "  Alumni Portal - Database Migration\n";
echo "===========================================\n\n";

try {
    // Connect to database - USING VARIABLES FROM YOUR db.php
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_MULTI_STATEMENTS => true
        ]
    );
    
    echo "✓ Connected to database: $db_name\n\n";
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($migrations as $index => $migration) {
        $number = $index + 1;
        $filePath = __DIR__ . '/migrations/' . $migration;
        
        echo "[$number/" . count($migrations) . "] Running: $migration\n";
        
        if (!file_exists($filePath)) {
            echo "    ✗ File not found!\n\n";
            $errorCount++;
            continue;
        }
        
        try {
            $sql = file_get_contents($filePath);
            
            // Check if file contains DELIMITER (procedures/triggers/functions)
            if (stripos($sql, 'DELIMITER') !== false) {
                // Remove DELIMITER commands and split by $$
                $sql = str_replace(['DELIMITER $$', 'DELIMITER ;'], '', $sql);
                
                // Split by $$ and execute each part
                $statements = explode('$$', $sql);
                
                foreach ($statements as $statement) {
                    $statement = trim($statement);
                    if (!empty($statement)) {
                        $pdo->exec($statement);
                    }
                }
            } else {
                // Regular SQL - execute directly
                $pdo->exec($sql);
            }
            
            echo "    ✓ Success\n\n";
            $successCount++;
            
        } catch (PDOException $e) {
            echo "    ✗ Error: " . $e->getMessage() . "\n\n";
            $errorCount++;
            
            // Ask if user wants to continue
            echo "    Continue with remaining migrations? (y/n): ";
            $handle = fopen("php://stdin", "r");
            $line = fgets($handle);
            fclose($handle);
            
            if (trim(strtolower($line)) !== 'y') {
                echo "\n    Migration stopped by user.\n";
                break;
            }
            echo "\n";
        }
    }
    
    echo "===========================================\n";
    echo "  Migration Complete\n";
    echo "===========================================\n";
    echo "  Success: $successCount\n";
    echo "  Errors:  $errorCount\n";
    echo "===========================================\n\n";
    
    if ($errorCount === 0) {
        echo "✓ All migrations completed successfully!\n\n";
        
        // Verify installation
        echo "Verifying installation...\n";
        
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "  Tables created: " . count($tables) . "\n";
        
        $procedures = $pdo->query("SHOW PROCEDURE STATUS WHERE Db = DATABASE()")->fetchAll();
        echo "  Procedures created: " . count($procedures) . "\n";
        
        $functions = $pdo->query("SHOW FUNCTION STATUS WHERE Db = DATABASE()")->fetchAll();
        echo "  Functions created: " . count($functions) . "\n";
        
        $triggers = $pdo->query("SHOW TRIGGERS")->fetchAll();
        echo "  Triggers created: " . count($triggers) . "\n";
        
        $views = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'VIEW'")->fetchAll();
        echo "  Views created: " . count($views) . "\n\n";
        
        echo "✓ Database is ready to use!\n";
    } else {
        echo "⚠ Some migrations failed. Please check the errors above.\n";
    }
    
} catch (PDOException $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}