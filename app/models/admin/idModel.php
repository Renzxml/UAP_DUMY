<?php

class idModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getALLIDRequests() {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*,
                ai.degree_program_id,
                dp.program_name,
                dp.program_code,
                ai.year_graduated,
                ai.campus,
                ai.proof_document
            FROM uap_alumni a
            LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
            LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
            WHERE a.status = 'pending'
            ORDER BY a.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRequestById($id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    a.*,
                    ai.degree_program_id,
                    dp.program_name,
                    dp.program_code,
                    ai.year_graduated,
                    ai.campus,
                    ai.proof_document
                FROM uap_alumni a
                LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
                LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                WHERE a.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Database error: " . $e->getMessage());
        }
    }

    public function getBasicUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM uap_alumni WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function approveRequest($id) {
        // Approving alumni will trigger alumni_no generation
        $stmt = $this->pdo->prepare("UPDATE uap_alumni SET status = 'approved', is_active = 1 WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    public function deleteRequest($id) {
        // Delete alumni and cascade will remove related records
        $stmt = $this->pdo->prepare("DELETE FROM uap_alumni WHERE id = :id AND status = 'pending'");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}
