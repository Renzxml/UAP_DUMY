<?php
// Detect environment automatically
$isLocal = isset($_SERVER['HTTP_HOST']) && in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']);

// For CLI scripts, check if we're running locally
if (php_sapi_name() === 'cli') {
    // Running from command line - assume local environment
    $isLocal = true;
}

// Localhost credentials
if ($isLocal) {
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "alumni-dumy";
    if (!defined('BASE_URL')) {
        define('BASE_URL', 'http://localhost/alumniportal/public');
    }
} else {
    // Hosting credentials
    $db_host = "localhost";
    $db_user = "u204929357_alumni";
    $db_pass = "1|kXGSMh";
    $db_name = "u204929357_alumni_link";
    if (!defined('BASE_URL')) {
        define('BASE_URL', 'https://alumniportal.ucc.bsit4c.com');
    }
}

// Define constants for scripts
define('DB_HOST', $db_host);
define('DB_USER', $db_user);
define('DB_PASS', $db_pass);
define('DB_NAME', $db_name);

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}
