<?php

class aboutus_headsModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Fetch the University President
    public function getPresident() {
        $stmt = $this->pdo->prepare("
            SELECT * 
            FROM uap_executive_officials 
            WHERE Type = 'President' 
            LIMIT 1
        ");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Fetch all officials (excluding the President) in ASC order
public function getOfficials() {
    $stmt = $this->pdo->prepare("
        SELECT * 
        FROM uap_executive_officials 
        WHERE Type = 'Officials' 
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
