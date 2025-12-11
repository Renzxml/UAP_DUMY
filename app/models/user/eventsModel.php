<?php

class eventsModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllEvents(){
        $sql = 'SELECT * FROM uap_events WHERE is_used = 1 ORDER BY created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Pagination methods
    public function getPaginatedEvents($limit, $offset) {
        $sql = 'SELECT * FROM uap_events WHERE is_used = 1 ORDER BY created_at DESC LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countEvents() {
        $sql = 'SELECT COUNT(*) FROM uap_events WHERE is_used = 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // ✅ Latest events for sidebar
    public function getLatestEvents($limit = 5) {
        $sql = 'SELECT * FROM uap_events WHERE is_used = 1 ORDER BY created_at DESC LIMIT :limit';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEventById(){
        // Your existing method
    }

    public function postEvents(){
        // Your existing method
    }
}