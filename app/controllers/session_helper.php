<?php
// controllers/session_helper.php

class SessionHelper {
    
    /**
     * Start session if not already started
     */
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            // Prevent session fixation attacks
            ini_set('session.use_strict_mode', 1);
            session_start();
            
            // Regenerate session ID to prevent fixation
            if (empty($_SESSION['created'])) {
                session_regenerate_id(true);
                $_SESSION['created'] = time();
            }
        }
    }

    /**
     * Set user session data securely
     */
    public static function setUserSession($userData) {
        self::startSession();
        
        // Clear existing session data
        $_SESSION = array();
        
        // Set user session data
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['email'] = $userData['email'];
        $_SESSION['first_name'] = $userData['first_name'] ?? $userData['company_name'] ?? 'User';
        $_SESSION['last_name'] = $userData['last_name'] ?? '';
        
        // Determine role based on role from authModel
        if (isset($userData['role'])) {
            $_SESSION['role'] = $userData['role'];
        } else {
            // Fallback for legacy compatibility
            if (isset($userData['is_superadmin']) && $userData['is_superadmin'] == 1) {
                $_SESSION['role'] = 'superadmin';
            } elseif (isset($userData['is_admin']) && $userData['is_admin'] == 1) {
                $_SESSION['role'] = 'admin';
            } elseif (isset($userData['role_id']) && $userData['role_id'] == 5) {
                $_SESSION['role'] = 'partner';
            } elseif (isset($userData['role_id']) && $userData['role_id'] == 3) {
                $_SESSION['role'] = 'alumni';
            } else {
                $_SESSION['role'] = 'alumni'; // Default to alumni for regular users
            }
        }
        
        // Store alumni_no if available
        if (isset($userData['alumni_no'])) {
            $_SESSION['alumni_no'] = $userData['alumni_no'];
        }
        
        // Store partner_id if partner
        if ($_SESSION['role'] === 'partner') {
            $_SESSION['partner_id'] = $userData['id'];
        }
        
        $_SESSION['logged_in'] = true;
        $_SESSION['session_start'] = time();
        
        // Regenerate session ID after login
        session_regenerate_id(true);
    }

    /**
     * Check if user is logged in and session is not expired
     */
    public static function isLoggedIn() {
        self::startSession();
        
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            return false;
        }
        
        // Optional: Check session expiration (e.g., 2 hours)
        $maxSessionTime = 2 * 60 * 60; // 2 hours in seconds
        if (isset($_SESSION['session_start']) && (time() - $_SESSION['session_start']) > $maxSessionTime) {
            self::destroySession();
            return false;
        }
        
        return true;
    }

    /**
     * Get user role
     */
    public static function getUserRole() {
        self::startSession();
        return $_SESSION['role'] ?? null;
    }

    /**
     * Get user ID
     */
    public static function getUserId() {
        self::startSession();
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get user email
     */
    public static function getUserEmail() {
        self::startSession();
        return $_SESSION['email'] ?? null;
    }

    /**
     * Get full user name
     */
    public static function getUserName() {
        self::startSession();
        return trim(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? ''));
    }

    /**
     * Get first name
     */
    public static function getFirstName() {
        self::startSession();
        return $_SESSION['first_name'] ?? null;
    }

    /**
     * Get last name
     */
    public static function getLastName() {
        self::startSession();
        return $_SESSION['last_name'] ?? null;
    }

    /**
     * Destroy session securely
     */
    // In session_helper.php
    public static function destroySession() {
        self::startSession();
        
        // Clear all session variables
        $_SESSION = array();
        
        // Delete session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), 
                '', 
                time() - 42000,
                $params["path"], 
                $params["domain"], 
                $params["secure"], 
                $params["httponly"]
            );
        }
        
        // Destroy session
        if (session_destroy()) {
            error_log("SessionHelper: Session destroyed successfully");
        } else {
            error_log("SessionHelper: Failed to destroy session");
        }
    }

    /**
     * Require authentication and specific roles
     */
    public static function requireAuth($allowedRoles = []) {
        self::startSession();
        
        if (!self::isLoggedIn()) {
            // Store intended URL for redirect after login
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            header("Location: " . BASE_URL . "/?url=guest/login");
            exit();
        }

        if (!empty($allowedRoles) && !in_array(self::getUserRole(), $allowedRoles)) {
            header("Location: " . BASE_URL . "/?url=unauthorized");
            exit();
        }
    }

    /**
     * Redirect if already logged in
     */
    public static function redirectIfLoggedIn($redirectUrl = '') {
        self::startSession();
        
        if (self::isLoggedIn()) {
            if (empty($redirectUrl)) {
                $role = self::getUserRole();
                switch ($role) {
                    case 'superadmin':
                        $redirectUrl = BASE_URL . "/?url=superadmin/dashboard";
                        break;
                    case 'admin':
                        $redirectUrl = BASE_URL . "/?url=admin/dashboard";
                        break;
                    case 'partner':
                        $redirectUrl = BASE_URL . "/?url=partner/dashboard";
                        break;
                    case 'alumni':
                    case 'user': // Legacy support
                        $redirectUrl = BASE_URL . "/?url=user/home";
                        break;
                    default:
                        $redirectUrl = BASE_URL . "/?url=guest/welcome";
                }
            }
            header("Location: " . $redirectUrl);
            exit();
        }
    }

    /**
     * Check if user is logged in and show logout confirmation for guest pages
     * Returns true if user should be allowed to access guest page, false otherwise
     */
    public static function checkGuestAccess() {
        self::startSession();
        
        if (self::isLoggedIn()) {
            // Store the intended guest URL in session for potential redirect after logout
            $currentUrl = $_SERVER['REQUEST_URI'];
            $_SESSION['intended_guest_url'] = $currentUrl;
            
            // Show SweetAlert confirmation
            self::showLogoutConfirmation();
            return false;
        }
        return true;
    }

    /**
     * Show SweetAlert confirmation for logout
     */
    private static function showLogoutConfirmation() {
        // Sanitize and validate the redirect URL
        $intendedUrl = $_SESSION['intended_guest_url'] ?? '';
        $logoutUrl = BASE_URL . "/?url=logout&redirect=" . urlencode($intendedUrl);
        
        $userRole = self::getUserRole();
        $userName = self::getUserName();
        
        // Escape output for security
        $escapedUserName = htmlspecialchars($userName, ENT_QUOTES, 'UTF-8');
        $escapedUserRole = htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8');
        
        // Check if request is AJAX
        if (self::isAjaxRequest()) {
            self::sendAjaxLogoutResponse();
            exit;
        }
        
        // Output the confirmation page
        self::outputLogoutConfirmationHTML($escapedUserName, $escapedUserRole, $logoutUrl);
        exit();
    }

    /**
     * Check if request is AJAX
     */
    private static function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Send AJAX response for logout confirmation
     */
    private static function sendAjaxLogoutResponse() {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'requires_logout' => true,
            'message' => 'You are already logged in. Please logout to access this page.',
            'logout_url' => BASE_URL . "/?url=logout&redirect=" . urlencode($_SESSION['intended_guest_url'] ?? ''),
            'dashboard_url' => self::getDashboardRedirectURL()
        ]);
        exit;
    }

    /**
     * Output HTML for logout confirmation
     */
    private static function outputLogoutConfirmationHTML($userName, $userRole, $logoutUrl) {
        $dashboardUrl = self::getDashboardRedirectURL();
        
        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Restricted</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .loading {
            text-align: center;
            padding: 50px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="loading">
        <i class="fas fa-spinner fa-spin fa-2x"></i>
        <p>Loading confirmation...</p>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Already Logged In',
                html: `
                    <div style="text-align: left;">
                        <p>You are currently logged in as <strong>{$userName}</strong> (<span style="text-transform: capitalize;">{$userRole}</span>).</p>
                        <p>To access this guest page, you need to logout first.</p>
                        <p style="color: #666; font-size: 14px; margin-top: 15px;">
                            <i class="fas fa-info-circle"></i> If you cancel, you'll be redirected to your dashboard.
                        </p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel',
                background: '#fff',
                allowOutsideClick: false,
                allowEscapeKey: false,
                customClass: {
                    popup: 'animated bounceIn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // User wants to logout
                    window.location.href = '{$logoutUrl}';
                } else {
                    // User cancels - redirect to dashboard
                    window.location.href = '{$dashboardUrl}';
                }
            });
        });
    </script>
</body>
</html>
HTML;
    }

    /**
     * Get dashboard redirect URL based on user role
     */
    private static function getDashboardRedirectURL() {
        $role = self::getUserRole();
        switch ($role) {
            case 'superadmin':
                return BASE_URL . "/?url=superadmin/dashboard";
            case 'admin':
                return BASE_URL . "/?url=admin/dashboard";
            case 'partner':
                return BASE_URL . "/?url=partner/dashboard";
            case 'alumni':
            case 'user': // Legacy support
                return BASE_URL . "/?url=user/home";
            default:
                return BASE_URL . "/?url=guest/welcome";
        }
    }

    /**
     * Handle logout with redirect to intended guest page
     */
    public static function logoutWithRedirect($redirectUrl = '') {
        self::destroySession();
        
        // Validate and sanitize redirect URL
        if (!empty($redirectUrl)) {
            // Basic validation to prevent open redirects
            $parsedUrl = parse_url($redirectUrl);
            if (isset($parsedUrl['host'])) {
                // External URL, redirect to home instead
                header("Location: " . BASE_URL . "/?url=guest/login");
            } else {
                // Internal URL, allow redirect
                header("Location: " . $redirectUrl);
            }
        } else {
            header("Location: " . BASE_URL . "/?url=guest/login");
        }
        exit();
    }

    /**
     * Get intended URL after login
     */
    public static function getIntendedUrl() {
        self::startSession();
        $intendedUrl = $_SESSION['intended_url'] ?? '';
        unset($_SESSION['intended_url']);
        return $intendedUrl;
    }

    /**
     * Clear intended URL
     */
    public static function clearIntendedUrl() {
        self::startSession();
        unset($_SESSION['intended_url']);
    }
}