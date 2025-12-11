<?php

class announcementModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

        // ✅ Fetch all announcements
    public function getAllAnnouncements() {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_announcements WHERE is_used = 1 ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Fetch top 5 trending posts
    public function getTrendingPosts() {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_announcements ORDER BY views DESC, created_at DESC LIMIT 5");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getLatestPosts() {
        $stmt = $this->pdo->query("SELECT * FROM uap_announcements ORDER BY created_at DESC LIMIT 5");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaginatedAnnouncements($limit, $offset)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_announcements ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAnnouncements()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM uap_announcements");
        return (int)$stmt->fetchColumn();
    }

}
