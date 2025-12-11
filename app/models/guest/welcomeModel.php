<?php

class welcomeModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getLatestAnnouncements($limit = 3) {
        $stmt = $this->pdo->prepare("
            SELECT id, title, content, image, created_at 
            FROM uap_announcements
            WHERE is_used = '1'
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEvents() {
        $stmt = $this->pdo->prepare("
            SELECT id, title, content, image, created_at
            FROM uap_events
            ORDER BY created_at DESC
            LIMIT 5
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}
