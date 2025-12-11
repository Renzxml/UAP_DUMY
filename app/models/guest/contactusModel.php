<?php
class contactusModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Fetch contacts by directory type (college or office)
    public function getContactsByDirectory($directory) {
        $stmt = $this->pdo->prepare("SELECT name, email FROM uap_contacts WHERE directory = ?");
        $stmt->execute([$directory]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
