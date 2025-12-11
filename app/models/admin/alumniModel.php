<?php
/**
 * Alumni Model (Admin)
 * Handles admin operations for alumni management
 */

class alumniModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get all alumni with their academic and employment info
     */
    public function getAllAlumni($status = null) {
        $sql = "SELECT 
                    a.*,
                    ai.degree_program_id,
                    dp.program_name,
                    dp.program_code,
                    ai.year_graduated,
                    ai.campus,
                    es.employment_status,
                    cj.company_name,
                    cj.job_title
                FROM uap_alumni a
                LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
                LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id";
        
        if ($status) {
            $sql .= " WHERE a.status = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$status]);
        } else {
            $sql .= " ORDER BY a.created_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get alumni by ID
     */
    public function getAlumniById($id) {
        $sql = "SELECT 
                    a.*,
                    ai.degree_program_id,
                    dp.program_name,
                    dp.program_code,
                    ai.year_graduated,
                    ai.campus,
                    ai.proof_document,
                    es.employment_status,
                    cj.company_name,
                    cj.job_title
                FROM uap_alumni a
                LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
                LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                WHERE a.id = ?
                LIMIT 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Approve alumni (triggers alumni number generation)
     */
    public function approveAlumni($id) {
        try {
            $sql = "UPDATE uap_alumni SET status = 'approved', is_active = 1, updated_at = NOW() WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Approve alumni error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Reject alumni
     */
    public function rejectAlumni($id) {
        try {
            $sql = "UPDATE uap_alumni SET status = 'rejected', updated_at = NOW() WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Reject alumni error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Search alumni
     */
    public function searchAlumni($search) {
        $sql = "SELECT 
                    a.*,
                    ai.degree_program_id,
                    dp.program_name,
                    dp.program_code,
                    ai.year_graduated
                FROM uap_alumni a
                LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
                LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                WHERE a.alumni_no LIKE ?
                   OR a.student_no LIKE ?
                   OR a.first_name LIKE ?
                   OR a.last_name LIKE ?
                   OR a.email LIKE ?
                ORDER BY a.alumni_no DESC
                LIMIT 50";
        
        $searchTerm = "%{$search}%";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get alumni statistics
     */
    public function getAlumniStats() {
        $sql = "SELECT 
                    COUNT(*) as total_alumni,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                    SUM(CASE WHEN alumni_no IS NOT NULL THEN 1 ELSE 0 END) as with_alumni_no
                FROM uap_alumni";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get alumni by year and degree
     */
    public function getAlumniByYearAndDegree($year, $degreeId = null) {
        $sql = "SELECT 
                    a.*,
                    dp.program_name,
                    dp.program_code,
                    ai.year_graduated
                FROM uap_alumni a
                JOIN uap_academic_info ai ON a.id = ai.alumni_id
                JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                WHERE ai.year_graduated = ?";
        
        $params = [$year];
        
        if ($degreeId) {
            $sql .= " AND ai.degree_program_id = ?";
            $params[] = $degreeId;
        }
        
        $sql .= " ORDER BY a.alumni_no";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Delete alumni
     */
    public function deleteAlumni($id) {
        try {
            $sql = "DELETE FROM uap_alumni WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Delete alumni error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update alumni information
     */
    public function updateAlumni($id, $data) {
        try {
            $sql = "UPDATE uap_alumni 
                    SET first_name = ?,
                        middle_name = ?,
                        last_name = ?,
                        email = ?,
                        contact_number = ?,
                        updated_at = NOW()
                    WHERE id = ?";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $data['first_name'],
                $data['middle_name'],
                $data['last_name'],
                $data['email'],
                $data['contact_number'],
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Update alumni error: " . $e->getMessage());
            return false;
        }
    }
}
