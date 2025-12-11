<?php
// ------------------------------------
// Error Handling Setup
// ------------------------------------

// ✅ Show full errors in localhost only
$isLocal = in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1']);

if ($isLocal) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

// ✅ Log errors (always)
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

// ✅ Global Exception Handler
set_exception_handler(function ($e) use ($isLocal) {
    http_response_code(500);

    if ($isLocal) {
        echo "<h1>🚨 Exception Caught</h1>";
        echo "<p><b>Message:</b> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><b>File:</b> " . htmlspecialchars($e->getFile()) . " (Line " . $e->getLine() . ")</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        echo "<h1>🚨 Something went wrong</h1><p>Please contact the administrator.</p>";
    }
    exit;
});

// ✅ Convert PHP warnings/notices into exceptions
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) return;
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// ------------------------------------
// Start Session
// ------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------
// Database Connection
// ------------------------------------
require_once __DIR__ . '/../config/db.php';

// ------------------------------------
// Constants & Configuration
// ------------------------------------
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));
}

// ------------------------------------
// Autoload Models & Controllers
// ------------------------------------
spl_autoload_register(function ($class) {
    $directories = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/helpers/',
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    
    // Try with different naming conventions
    $alternatives = [
        $class,
        str_replace('Controller', '', $class),
        str_replace('Model', '', $class)
    ];
    
    foreach ($alternatives as $altClass) {
        foreach ($directories as $dir) {
            $file = $dir . $altClass . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
});

// ------------------------------------
// Session Helper
// ------------------------------------
if (file_exists(__DIR__ . '/../app/controllers/session_helper.php')) {
    require_once __DIR__ . '/../app/controllers/session_helper.php';
}

// ------------------------------------
// Routing System
// ------------------------------------

// ✅ Handle AJAX requests first
if ($_POST['action'] ?? '' === 'toggle_job') {
    $request = 'user/toggleJobStatus';
} else {
    $request = $_GET['url'] ?? 'guest/index'; // ✅ default: guest homepage
}

$params = explode('/', trim($request, '/'));
$controllerPart = $params[0] ?? 'guest';
$methodPart = $params[1] ?? 'index';

// ✅ Controller Mapping for better routing
$controllerMap = [
    'superadmin' => 'SuperAdminController',
    'admin' => 'AdminController',
    'user' => 'UserController', 
    'guest' => 'GuestController',
    'unauthorized' => 'unauthorizedController',
    'login' => 'GuestController',
    'register' => 'GuestController',
    'logout' => 'logoutController', // Default to UserController, will handle in method
];

// ✅ Determine controller name
$controllerName = $controllerMap[$controllerPart] ?? ucfirst($controllerPart) . 'Controller';
$method = $methodPart;

// ✅ Special case: handle logout based on current user role
if ($controllerPart === 'logout') {
    // Check session to determine which controller handles logout
    if (session_status() !== PHP_SESSION_NONE && isset($_SESSION['role'])) {
        $role = $_SESSION['role'];
        if ($role === 'superadmin') {
            $controllerName = 'SuperAdminController';
        } elseif ($role === 'admin') {
            $controllerName = 'AdminController';
        } else {
            $controllerName = 'UserController';
        }
    } else {
        $controllerName = 'UserController'; // Default
    }
    $method = 'logout';
}

// ✅ Validate Controller File
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    if ($isLocal) {
        die("❌ 404 Controller file not found: <b>$controllerFile</b>");
    } else {
        // Redirect to custom 404 page or show generic error
        header("Location: " . BASE_URL . "/?url=unauthorized");
        exit;
    }
}

// ✅ Require Controller
require_once $controllerFile;

// ✅ Validate Controller Class
if (!class_exists($controllerName)) {
    http_response_code(500);
    if ($isLocal) {
        die("❌ 500 Controller class not defined: <b>$controllerName</b>");
    } else {
        header("Location: " . BASE_URL . "/?url=unauthorized");
        exit;
    }
}

try {
    // ✅ Instantiate Controller with PDO
    $controller = new $controllerName($pdo);

    // ✅ Validate Method
    if (!method_exists($controller, $method)) {
        http_response_code(404);
        if ($isLocal) {
            die("❌ 404 Method <b>$method</b> not found in <b>$controllerName</b>.");
        } else {
            header("Location: " . BASE_URL . "/?url=unauthorized");
            exit;
        }
    }

    // ✅ Handle method parameters
    $methodParams = array_slice($params, 2);
    
    // ✅ Call the Method
    call_user_func_array([$controller, $method], $methodParams);

} catch (Exception $e) {
    // Handle controller instantiation or method execution errors
    http_response_code(500);
    
    if ($isLocal) {
        echo "<h1>🚨 Controller Error</h1>";
        echo "<p><b>Controller:</b> $controllerName</p>";
        echo "<p><b>Method:</b> $method</p>";
        echo "<p><b>Error:</b> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        error_log("Router Error: " . $e->getMessage());
        header("Location: " . BASE_URL . "/?url=unauthorized");
    }
    exit;
}