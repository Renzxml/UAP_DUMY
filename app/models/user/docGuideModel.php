<?php
class DocGuideModel {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getAllDocuments() {
        $query = "SELECT * FROM uap_documents WHERE status = 'active' ORDER BY title";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentById($id) {
        $query = "SELECT * FROM uap_documents WHERE id = :id AND status = 'active'";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function searchDocuments($searchTerm) {
        $query = "SELECT * FROM uap_documents 
                 WHERE (title LIKE :search OR description LIKE :search OR category LIKE :search) 
                 AND status = 'active' 
                 ORDER BY title";
        $stmt = $this->db->prepare($query);
        $searchTerm = '%' . $searchTerm . '%';
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentsByCategory($category) {
        $query = "SELECT * FROM uap_documents 
                 WHERE category = :category AND status = 'active' 
                 ORDER BY title";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>