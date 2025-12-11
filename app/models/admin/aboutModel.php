<?php
class aboutModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Fetch all officials
    public function getAllOfficials() {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_executive_officials ORDER BY 
            CASE WHEN Type = 'President' THEN 1 ELSE 2 END, id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllContacts() {
    $stmt = $this->pdo->prepare("SELECT * FROM uap_contacts ORDER BY directory, name ASC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function insertContact($name, $email, $directory) {
    $stmt = $this->pdo->prepare("INSERT INTO uap_contacts (name, email, directory) VALUES (?, ?, ?)");
    return $stmt->execute([$name, $email, $directory]);
}

public function updateContact($id, $name, $email, $directory) {
    $stmt = $this->pdo->prepare("UPDATE uap_contacts SET name = ?, email = ?, directory = ? WHERE id = ?");
    return $stmt->execute([$name, $email, $directory, $id]);
}

public function deleteContact($id) {
    $stmt = $this->pdo->prepare("DELETE FROM uap_contacts WHERE id = ?");
    return $stmt->execute([$id]);
}

}
