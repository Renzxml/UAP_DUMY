<?php
// ------------------------------------
// Error handling setup
// ------------------------------------

// Show errors during development (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Log errors (always useful)
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

// Global exception handler
set_exception_handler(function ($e) {
    http_response_code(500);

    // Always show full error while debugging
    echo "<h1>🚨 Exception Caught</h1>";
    echo "<p><b>Message:</b> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><b>File:</b> " . htmlspecialchars($e->getFile()) . " (Line " . $e->getLine() . ")</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    exit; // prevent further output
});


// Convert PHP errors/notices into exceptions
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// ------------------------------------
// Session
// ------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------
// Database connection
// ------------------------------------
require_once __DIR__ . '/../config/db.php';

// ------------------------------------
// Autoload models & controllers
// ------------------------------------
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// ------------------------------------
// Routing
// ------------------------------------
$request = $_GET['url'] ?? 'home/index';
$params = explode('/', trim($request, '/'));
$controllerName = ucfirst($params[0]) . 'Controller';
$method = $params[1] ?? 'index';

// Check if controller file exists
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerFile)) {
    http_response_code(404);
    die("❌ 404 Controller <b>$controllerName</b> not found.");
}

// Load controller class
require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(404);
    die("❌ 404 Controller class <b>$controllerName</b> not defined.");
}

// Instantiate controller (pass $pdo)
$controller = new $controllerName($pdo);

// Check if method exists
if (!method_exists($controller, $method)) {
    http_response_code(404);
    die("❌ 404 Method <b>$method</b> not found in <b>$controllerName</b>.");
}

// Call the controller method with remaining params
call_user_func_array([$controller, $method], array_slice($params, 2));
