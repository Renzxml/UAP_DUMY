<?php

class doc_requestModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllDocuments() {
        $sql = "SELECT * FROM uap_documents WHERE status = 'active' ORDER BY title";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentById($id) {
        $sql = "SELECT * FROM uap_documents WHERE id = :id AND status = 'active'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function searchDocuments($searchTerm) {
        $sql = "SELECT * FROM uap_documents 
                WHERE (title LIKE :search OR description LIKE :search OR category LIKE :search) 
                AND status = 'active' 
                ORDER BY title";
        $stmt = $this->pdo->prepare($sql);
        $searchTerm = '%' . $searchTerm . '%';
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentsByCategory($category) {
        $sql = "SELECT * FROM uap_documents 
                WHERE category = :category AND status = 'active' 
                ORDER BY title";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentCategories() {
        $sql = "SELECT DISTINCT category FROM uap_documents WHERE status = 'active' ORDER BY category";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function addDocument($title, $description, $category, $steps, $status = 'active') {
        $sql = "INSERT INTO uap_documents (title, description, category, steps, status, created_at) 
                VALUES (:title, :description, :category, :steps, :status, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':steps', $steps);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function updateDocument($id, $title, $description, $category, $steps, $status) {
        $sql = "UPDATE uap_documents SET 
                title = :title, 
                description = :description, 
                category = :category, 
                steps = :steps, 
                status = :status,
                updated_at = NOW()
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':steps', $steps);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function deleteDocument($id) {
        $sql = "UPDATE uap_documents SET status = 'deleted', updated_at = NOW() WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>