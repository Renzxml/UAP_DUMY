<?php

class themeModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get all theme settings
     */
    public function getAllSettings() {
        $stmt = $this->pdo->query("SELECT * FROM theme_settings ORDER BY setting_name");
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_name']] = $row['setting_value'];
        }
        return $settings;
    }

    /**
     * Get a specific setting
     */
    public function getSetting($name) {
        $stmt = $this->pdo->prepare("SELECT setting_value FROM theme_settings WHERE setting_name = ?");
        $stmt->execute([$name]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['setting_value'] : null;
    }

    /**
     * Update a theme setting
     */
    public function updateSetting($name, $value, $userId) {
        $stmt = $this->pdo->prepare("
            INSERT INTO theme_settings (setting_name, setting_value, updated_by) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                setting_value = VALUES(setting_value),
                updated_by = VALUES(updated_by),
                updated_at = CURRENT_TIMESTAMP
        ");
        return $stmt->execute([$name, $value, $userId]);
    }

    /**
     * Update multiple settings at once
     */
    public function updateMultipleSettings($settings, $userId) {
        $this->pdo->beginTransaction();
        try {
            foreach ($settings as $name => $value) {
                $this->updateSetting($name, $value, $userId);
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Reset to default theme
     */
    public function resetToDefaults($userId) {
        $defaults = [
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
        
        return $this->updateMultipleSettings($defaults, $userId);
    }

    /**
     * Get theme history
     */
    public function getThemeHistory($limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT ts.*, u.first_name, u.last_name, u.email
            FROM theme_settings ts
            LEFT JOIN users u ON ts.updated_by = u.id
            ORDER BY ts.updated_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
