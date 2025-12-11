<?php
class AdminDocGuideModel {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getAllDocuments() {
        $query = "SELECT * FROM documents ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentById($id) {
        $query = "SELECT * FROM documents WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addDocument($data) {
        $query = "INSERT INTO documents (title, description, category, steps, status, created_at) 
                 VALUES (:title, :description, :category, :steps, :status, NOW())";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }

    public function updateDocument($id, $data) {
        $query = "UPDATE documents SET 
                 title = :title, 
                 description = :description, 
                 category = :category, 
                 steps = :steps, 
                 status = :status,
                 updated_at = NOW()
                 WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function deleteDocument($id) {
        $query = "UPDATE documents SET status = 'deleted', updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getCategories() {
        $query = "SELECT DISTINCT category FROM documents WHERE status != 'deleted' ORDER BY category";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>