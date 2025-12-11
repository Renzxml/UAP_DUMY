<?php
// Dynamic theme CSS generator
header("Content-type: text/css; charset: UTF-8");

// Include database connection
require_once __DIR__ . '/../../config/db.php';

// Fetch theme settings
try {
    $stmt = $pdo->query("SELECT setting_name, setting_value FROM theme_settings");
    $settings = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_name']] = $row['setting_value'];
    }
} catch (Exception $e) {
    // Use defaults if table doesn't exist yet
    $settings = [
        'primary_color' => '#007bff',
        'secondary_color' => '#6c757d',
        'success_color' => '#28a745',
        'danger_color' => '#dc3545',
        'warning_color' => '#ffc107',
        'info_color' => '#17a2b8',
        'light_color' => '#f8f9fa',
        'dark_color' => '#343a40',
        'font_family' => 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif',
        'font_size_base' => '16px',
        'heading_font' => 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif',
        'sidebar_bg' => '#2c3e50',
        'sidebar_text' => '#ecf0f1',
        'navbar_bg' => '#ffffff',
        'navbar_text' => '#333333'
    ];
}

// Helper function to lighten/darken colors
function adjustBrightness($hex, $steps) {
    $steps = max(-255, min(255, $steps));
    $hex = str_replace('#', '', $hex);
    
    if (strlen($hex) == 3) {
        $hex = str_repeat(substr($hex, 0, 1), 2) . str_repeat(substr($hex, 1, 1), 2) . str_repeat(substr($hex, 2, 1), 2);
    }
    
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    $r = max(0, min(255, $r + $steps));
    $g = max(0, min(255, $g + $steps));
    $b = max(0, min(255, $b + $steps));
    
    return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT) . str_pad(dechex($g), 2, '0', STR_PAD_LEFT) . str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
}
?>

/* ========================================
   DYNAMIC THEME STYLES
   Generated from database settings
   ======================================== */

:root {
    /* Color Variables */
    --primary-color: <?= $settings['primary_color'] ?>;
    --secondary-color: <?= $settings['secondary_color'] ?>;
    --success-color: <?= $settings['success_color'] ?>;
    --danger-color: <?= $settings['danger_color'] ?>;
    --warning-color: <?= $settings['warning_color'] ?>;
    --info-color: <?= $settings['info_color'] ?>;
    --light-color: <?= $settings['light_color'] ?>;
    --dark-color: <?= $settings['dark_color'] ?>;
    
    /* Font Variables */
    --font-family: <?= $settings['font_family'] ?>;
    --font-size-base: <?= $settings['font_size_base'] ?>;
    --heading-font: <?= $settings['heading_font'] ?>;
    
    /* Layout Variables */
    --sidebar-bg: <?= $settings['sidebar_bg'] ?>;
    --sidebar-text: <?= $settings['sidebar_text'] ?>;
    --navbar-bg: <?= $settings['navbar_bg'] ?>;
    --navbar-text: <?= $settings['navbar_text'] ?>;
    
    /* Derived Colors */
    --primary-hover: <?= adjustBrightness($settings['primary_color'], -20) ?>;
    --success-hover: <?= adjustBrightness($settings['success_color'], -20) ?>;
    --danger-hover: <?= adjustBrightness($settings['danger_color'], -20) ?>;
    --warning-hover: <?= adjustBrightness($settings['warning_color'], -20) ?>;
}

/* Apply Font Settings */
body {
    font-family: var(--font-family) !important;
    font-size: var(--font-size-base) !important;
}

h1, h2, h3, h4, h5, h6 {
    font-family: var(--heading-font) !important;
}

/* Button Overrides */
.btn-primary {
    background-color: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
}

.btn-primary:hover {
    background-color: var(--primary-hover) !important;
    border-color: var(--primary-hover) !important;
}

.btn-success {
    background-color: var(--success-color) !important;
    border-color: var(--success-color) !important;
}

.btn-success:hover {
    background-color: var(--success-hover) !important;
    border-color: var(--success-hover) !important;
}

.btn-danger {
    background-color: var(--danger-color) !important;
    border-color: var(--danger-color) !important;
}

.btn-danger:hover {
    background-color: var(--danger-hover) !important;
    border-color: var(--danger-hover) !important;
}

.btn-warning {
    background-color: var(--warning-color) !important;
    border-color: var(--warning-color) !important;
}

.btn-warning:hover {
    background-color: var(--warning-hover) !important;
    border-color: var(--warning-hover) !important;
}

.btn-info {
    background-color: var(--info-color) !important;
    border-color: var(--info-color) !important;
}

/* Badge Overrides */
.badge.bg-primary {
    background-color: var(--primary-color) !important;
}

.badge.bg-success {
    background-color: var(--success-color) !important;
}

.badge.bg-danger {
    background-color: var(--danger-color) !important;
}

.badge.bg-warning {
    background-color: var(--warning-color) !important;
}

.badge.bg-info {
    background-color: var(--info-color) !important;
}

/* Alert Overrides */
.alert-primary {
    background-color: <?= adjustBrightness($settings['primary_color'], 180) ?> !important;
    border-color: var(--primary-color) !important;
    color: var(--primary-color) !important;
}

.alert-success {
    background-color: <?= adjustBrightness($settings['success_color'], 180) ?> !important;
    border-color: var(--success-color) !important;
    color: var(--success-color) !important;
}

.alert-danger {
    background-color: <?= adjustBrightness($settings['danger_color'], 180) ?> !important;
    border-color: var(--danger-color) !important;
    color: var(--danger-color) !important;
}

.alert-warning {
    background-color: <?= adjustBrightness($settings['warning_color'], 180) ?> !important;
    border-color: var(--warning-color) !important;
    color: var(--warning-color) !important;
}

/* Sidebar Styling */
.admin-sidebar,
.user-sidebar,
.sidebar {
    background-color: var(--sidebar-bg) !important;
    color: var(--sidebar-text) !important;
}

.admin-sidebar .nav-link,
.user-sidebar .nav-link,
.sidebar .nav-link {
    color: var(--sidebar-text) !important;
}

/* Navbar Styling */
.navbar,
.top-navbar {
    background-color: var(--navbar-bg) !important;
    color: var(--navbar-text) !important;
}

.navbar .nav-link,
.top-navbar .nav-link {
    color: var(--navbar-text) !important;
}

/* Card Header Colors */
.card-header.bg-primary {
    background-color: var(--primary-color) !important;
}

.card-header.bg-success {
    background-color: var(--success-color) !important;
}

.card-header.bg-info {
    background-color: var(--info-color) !important;
}

.card-header.bg-warning {
    background-color: var(--warning-color) !important;
}

.card-header.bg-danger {
    background-color: var(--danger-color) !important;
}

/* Text Colors */
.text-primary {
    color: var(--primary-color) !important;
}

.text-success {
    color: var(--success-color) !important;
}

.text-danger {
    color: var(--danger-color) !important;
}

.text-warning {
    color: var(--warning-color) !important;
}

.text-info {
    color: var(--info-color) !important;
}

/* Link Colors */
a {
    color: var(--primary-color);
}

a:hover {
    color: var(--primary-hover);
}

/* Form Controls */
.form-control:focus,
.form-select:focus {
    border-color: var(--primary-color) !important;
    box-shadow: 0 0 0 0.25rem <?= adjustBrightness($settings['primary_color'], 180) ?> !important;
}

/* Progress Bars */
.progress-bar {
    background-color: var(--primary-color) !important;
}

.progress-bar.bg-success {
    background-color: var(--success-color) !important;
}

.progress-bar.bg-danger {
    background-color: var(--danger-color) !important;
}

.progress-bar.bg-warning {
    background-color: var(--warning-color) !important;
}

.progress-bar.bg-info {
    background-color: var(--info-color) !important;
}
