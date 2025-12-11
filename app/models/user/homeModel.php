<?php

class homeModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getWelcomeMessage() {
        return "Welcome to our Alumni Portal!";
    }

    // ✅ Get all announcements
    public function getAllAnnouncements() {
        $sql = "SELECT * FROM uap_announcements ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get all events
    public function getAllEvents() {
        $sql = "SELECT * FROM uap_events ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
