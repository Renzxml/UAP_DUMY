<?php
/**
 * Partner Job Model
 * Handles partner job posting operations
 */

class PartnerJobModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Create a new job posting
     * @param int $partnerId Partner ID
     * @param array $data Job data
     * @return array Success/error response
     */
    public function createJob($partnerId, $data) {
        try {
            // Validate partner can post
            require_once __DIR__ . '/PartnerModel.php';
            $partnerModel = new PartnerModel($this->pdo);
            
            if (!$partnerModel->canPostJob($partnerId)) {
                return ['success' => false, 'message' => 'Monthly quota exceeded or partner not approved'];
            }

            // Insert job
            $sql = "INSERT INTO uap_partner_jobs 
                    (partner_id, job_title, job_description, requirements, 
                     salary_range, location, employment_type, expiry_date, 
                     status, posted_date, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', CURDATE(), NOW())";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $partnerId,
                $data['job_title'],
                $data['job_description'],
                $data['requirements'] ?? null,
                $data['salary_range'] ?? null,
                $data['location'] ?? null,
                $data['employment_type'] ?? null,
                $data['expiry_date'] ?? null
            ]);

            $jobId = $this->pdo->lastInsertId();

            // Increment quota
            $partnerModel->incrementQuota($partnerId);

            return [
                'success' => true,
                'message' => 'Job posted successfully',
                'job_id' => $jobId
            ];

        } catch (PDOException $e) {
            error_log("Create job error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to create job: ' . $e->getMessage()];
        }
    }

    /**
     * Get job by ID
     * @param int $jobId Job ID
     * @return array|false Job data or false
     */
    public function getJobById($jobId) {
        $sql = "SELECT pj.*, p.company_name, p.company_logo, p.website
                FROM uap_partner_jobs pj
                LEFT JOIN uap_partners p ON pj.partner_id = p.id
                WHERE pj.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$jobId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all jobs by partner ID
     * @param int $partnerId Partner ID
     * @return array List of jobs
     */
    public function getJobsByPartnerId($partnerId) {
        $sql = "SELECT * FROM uap_partner_jobs 
                WHERE partner_id = ? 
                ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$partnerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update job
     * @param int $jobId Job ID
     * @param int $partnerId Partner ID (for authorization)
     * @param array $data Job data
     * @return bool Success
     */
    public function updateJob($jobId, $partnerId, $data) {
        try {
            // Verify job belongs to partner
            $job = $this->getJobById($jobId);
            if (!$job || $job['partner_id'] != $partnerId) {
                return false;
            }

            $sql = "UPDATE uap_partner_jobs 
                    SET job_title = ?,
                        job_description = ?,
                        requirements = ?,
                        salary_range = ?,
                        location = ?,
                        employment_type = ?,
                        expiry_date = ?,
                        updated_at = NOW()
                    WHERE id = ? AND partner_id = ?";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $data['job_title'],
                $data['job_description'],
                $data['requirements'] ?? null,
                $data['salary_range'] ?? null,
                $data['location'] ?? null,
                $data['employment_type'] ?? null,
                $data['expiry_date'] ?? null,
                $jobId,
                $partnerId
            ]);
        } catch (PDOException $e) {
            error_log("Update job error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Deactivate job
     * @param int $jobId Job ID
     * @param int $partnerId Partner ID (for authorization)
     * @return bool Success
     */
    public function deactivateJob($jobId, $partnerId) {
        try {
            $sql = "UPDATE uap_partner_jobs 
                    SET status = 'inactive', updated_at = NOW()
                    WHERE id = ? AND partner_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$jobId, $partnerId]);
        } catch (PDOException $e) {
            error_log("Deactivate job error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Activate job
     * @param int $jobId Job ID
     * @param int $partnerId Partner ID (for authorization)
     * @return bool Success
     */
    public function activateJob($jobId, $partnerId) {
        try {
            $sql = "UPDATE uap_partner_jobs 
                    SET status = 'active', updated_at = NOW()
                    WHERE id = ? AND partner_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$jobId, $partnerId]);
        } catch (PDOException $e) {
            error_log("Activate job error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Increment view count
     * @param int $jobId Job ID
     * @return bool Success
     */
    public function incrementViewCount($jobId) {
        try {
            $sql = "UPDATE uap_partner_jobs 
                    SET view_count = view_count + 1 
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$jobId]);
        } catch (PDOException $e) {
            error_log("Increment view count error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get active jobs for public display
     * @param int $limit Number of jobs to return
     * @param int $offset Offset for pagination
     * @return array List of active jobs
     */
    public function getActiveJobs($limit = 10, $offset = 0) {
        // Cast to integers to avoid SQL syntax errors
        $limit = (int)$limit;
        $offset = (int)$offset;
        
        $sql = "SELECT pj.*, p.company_name, p.company_logo, p.industry
                FROM uap_partner_jobs pj
                INNER JOIN uap_partners p ON pj.partner_id = p.id
                WHERE pj.status = 'active' 
                  AND p.status = 'approved'
                  AND (pj.expiry_date IS NULL OR pj.expiry_date >= CURDATE())
                ORDER BY pj.posted_date DESC
                LIMIT $limit OFFSET $offset";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Search jobs with filters
     * @param array $filters Search filters
     * @param int $limit Number of jobs to return
     * @param int $offset Offset for pagination
     * @return array List of matching jobs
     */
    public function searchJobs($filters = [], $limit = 10, $offset = 0) {
        // Cast to integers to avoid SQL syntax errors
        $limit = (int)$limit;
        $offset = (int)$offset;
        
        $sql = "SELECT pj.*, p.company_name, p.company_logo, p.industry
                FROM uap_partner_jobs pj
                INNER JOIN uap_partners p ON pj.partner_id = p.id
                WHERE pj.status = 'active' 
                  AND p.status = 'approved'
                  AND (pj.expiry_date IS NULL OR pj.expiry_date >= CURDATE())";
        
        $params = [];

        // Add search term
        if (!empty($filters['search'])) {
            $sql .= " AND (pj.job_title LIKE ? OR pj.job_description LIKE ? OR p.company_name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Add employment type filter
        if (!empty($filters['employment_type'])) {
            $sql .= " AND pj.employment_type = ?";
            $params[] = $filters['employment_type'];
        }

        // Add location filter
        if (!empty($filters['location'])) {
            $sql .= " AND pj.location LIKE ?";
            $params[] = "%{$filters['location']}%";
        }

        // Add industry filter
        if (!empty($filters['industry'])) {
            $sql .= " AND p.industry = ?";
            $params[] = $filters['industry'];
        }

        $sql .= " ORDER BY pj.posted_date DESC LIMIT $limit OFFSET $offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get job with partner info for details page
     * @param int $jobId Job ID
     * @return array|false Job with partner info or false
     */
    public function getJobWithPartnerInfo($jobId) {
        $sql = "SELECT pj.*, 
                       p.company_name, p.company_logo, p.company_description,
                       p.website, p.industry, p.address, p.contact_number
                FROM uap_partner_jobs pj
                INNER JOIN uap_partners p ON pj.partner_id = p.id
                WHERE pj.id = ? 
                  AND pj.status = 'active'
                  AND p.status = 'approved'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$jobId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Count total active jobs
     * @return int Total count
     */
    public function countActiveJobs() {
        $sql = "SELECT COUNT(*) as total
                FROM uap_partner_jobs pj
                INNER JOIN uap_partners p ON pj.partner_id = p.id
                WHERE pj.status = 'active' 
                  AND p.status = 'approved'
                  AND (pj.expiry_date IS NULL OR pj.expiry_date >= CURDATE())";
        
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    /**
     * Get partner job statistics
     * @param int $partnerId Partner ID
     * @return array Statistics
     */
    public function getPartnerJobStats($partnerId) {
        $sql = "SELECT 
                    COUNT(*) as total_jobs,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_jobs,
                    SUM(view_count) as total_views
                FROM uap_partner_jobs
                WHERE partner_id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$partnerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
