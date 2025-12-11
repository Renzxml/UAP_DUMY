<?php
/**
 * Script to export current database to alumni.sql
 * Run this from command line: php config/create_alumni_sql.php
 */

// Database configuration
$host = 'localhost';
$dbname = 'alumni-dumy';  // Change to your database name
$user = 'root';
$pass = '';

$outputFile = __DIR__ . '/alumni.sql';

try {
    // Execute mysqldump
    $command = sprintf(
        'mysqldump --host=%s --user=%s --password=%s --routines --triggers --events %s > %s',
        escapeshellarg($host),
        escapeshellarg($user),
        escapeshellarg($pass),
        escapeshellarg($dbname),
        escapeshellarg($outputFile)
    );
    
    echo "Exporting database...\n";
    exec($command, $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "✅ Database exported successfully to: {$outputFile}\n";
        echo "File size: " . number_format(filesize($outputFile)) . " bytes\n";
    } else {
        echo "❌ Export failed with code: {$returnCode}\n";
        echo "Output: " . implode("\n", $output) . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
