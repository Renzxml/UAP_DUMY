<?php

class dashboardModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ✅ USERS
    public function getTotalUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM uap_users");
        return (int) $stmt->fetchColumn();
    }

    public function getActiveUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM uap_users WHERE is_active = 1");
        return (int) $stmt->fetchColumn();
    }

    public function getInactiveUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM uap_users WHERE is_active = 0");
        return (int) $stmt->fetchColumn();
    }

    public function getPendingUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM uap_users WHERE status = 'pending' OR status = 'unverified'");
        return (int) $stmt->fetchColumn();
    }

    public function getActiveVsInactive() {
        $stmt = $this->pdo->query("
            SELECT 
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS inactive,
                SUM(CASE WHEN status = 'pending' OR status = 'unverified' THEN 1 ELSE 0 END) AS pending
            FROM uap_users
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getMonthlyGrowth() {
        $stmt = $this->pdo->query("
            SELECT MONTH(created_at) AS month, COUNT(*) AS total 
            FROM uap_users 
            WHERE YEAR(created_at) = YEAR(CURDATE()) 
            GROUP BY MONTH(created_at)
            ORDER BY month ASC
        ");

        $data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        $growth = [];
        for ($m = 1; $m <= 12; $m++) {
            $growth[] = isset($data[$m]) ? (int)$data[$m] : 0;
        }

        return $growth;
    }

    // ✅ EVENTS & ANNOUNCEMENTS
    public function getEventsVsAnnouncements() {
        $stmt = $this->pdo->query("
            SELECT 
                (SELECT COUNT(*) FROM uap_events WHERE is_used = 1) AS events,
                (SELECT COUNT(*) FROM uap_announcements WHERE is_used = 1) AS announcements
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ CAREERS / JOB REQUESTS
    public function getJobRequests() {
        $stmt = $this->pdo->query("
            SELECT 
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected
            FROM uap_careers
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
