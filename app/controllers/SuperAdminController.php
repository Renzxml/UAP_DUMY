<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/../models/superadmin/themeModel.php';

class SuperAdminController {
    protected $pdo;
    protected $themeModel;

    public function __construct($pdo) {
        SessionHelper::startSession();
        SessionHelper::requireAuth(['superadmin']);
        $this->pdo = $pdo;
        $this->themeModel = new themeModel($pdo);
    }

    public function index() {
        header("Location: " . BASE_URL . "/?url=superadmin/dashboard");
        exit();
    }

    public function dashboard() {
        $title = 'SuperAdmin Dashboard';
        $content = __DIR__ . '/../views/superadmin/dashboard.php';
        include __DIR__ . '/../views/layouts/superadmin_layout.php';
    }

    public function theme_customization() {
        $title = 'Theme Customization';
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $settings = [
                    'primary_color' => $_POST['primary_color'] ?? '#007bff',
                    'secondary_color' => $_POST['secondary_color'] ?? '#6c757d',
                    'success_color' => $_POST['success_color'] ?? '#28a745',
                    'danger_color' => $_POST['danger_color'] ?? '#dc3545',
                    'warning_color' => $_POST['warning_color'] ?? '#ffc107',
                    'info_color' => $_POST['info_color'] ?? '#17a2b8',
                    'light_color' => $_POST['light_color'] ?? '#f8f9fa',
                    'dark_color' => $_POST['dark_color'] ?? '#343a40',
                    'font_family' => $_POST['font_family'] ?? 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif',
                    'font_size_base' => $_POST['font_size_base'] ?? '16px',
                    'heading_font' => $_POST['heading_font'] ?? 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif',
                    'sidebar_bg' => $_POST['sidebar_bg'] ?? '#2c3e50',
                    'sidebar_text' => $_POST['sidebar_text'] ?? '#ecf0f1',
                    'navbar_bg' => $_POST['navbar_bg'] ?? '#ffffff',
                    'navbar_text' => $_POST['navbar_text'] ?? '#333333'
                ];

                $this->themeModel->updateMultipleSettings($settings, SessionHelper::getUserId());
                $_SESSION['success'] = 'Theme settings updated successfully!';
                
            } catch (Exception $e) {
                $_SESSION['error'] = 'Failed to update theme: ' . $e->getMessage();
            }
            
            header("Location: " . BASE_URL . "/?url=superadmin/theme_customization");
            exit();
        }

        // Get current settings
        $themeSettings = $this->themeModel->getAllSettings();
        
        $content = __DIR__ . '/../views/superadmin/theme_customization.php';
        include __DIR__ . '/../views/layouts/superadmin_layout.php';
    }

    public function reset_theme() {
        try {
            $this->themeModel->resetToDefaults(SessionHelper::getUserId());
            $_SESSION['success'] = 'Theme reset to defaults successfully!';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to reset theme: ' . $e->getMessage();
        }
        
        header("Location: " . BASE_URL . "/?url=superadmin/theme_customization");
        exit();
    }

    public function logout() {
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        header("Location: " . BASE_URL . "/?url=guest/login");
        exit();
    }
}
