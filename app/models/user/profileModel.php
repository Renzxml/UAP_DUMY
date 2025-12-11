<?php

class profileModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // 🔹 Get single alumni by ID (with academic info, employment status, and current job)
    public function getUserById($id) {
        $sql = "SELECT 
                    a.*,
                    ai.degree_program_id,
                    dp.program_name as degree_program,
                    dp.program_code,
                    ai.year_graduated,
                    ai.campus,
                    ai.proof_document,
                    es.employment_status,
                    es.other_status,
                    cj.company_name,
                    cj.company_address,
                    cj.job_title,
                    cj.employment_type,
                    cj.industry,
                    cj.job_relation,
                    cj.monthly_salary
                FROM uap_alumni a
                LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
                LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                WHERE a.id = :id
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 🔹 Update PERSONAL INFO (alumni table)
    public function updatePersonalInfo($id, $data, $profile_picture = null) {
        $params = [
            ':first_name'        => $data['first_name'] ?? '',
            ':middle_name'       => $data['middle_name'] ?? '',
            ':last_name'         => $data['last_name'] ?? '',
            ':email'             => $data['email'] ?? '',
            ':contact_number'    => $data['contact_number'] ?? '',
            ':birthdate'         => $data['birthdate'] ?? null,
            ':gender'            => $data['gender'] ?? null,
            ':civil_status'      => $data['civil_status'] ?? null,
            ':emergency_contact' => $data['emergency_contact'] ?? '',
            ':current_address'   => $data['address'] ?? '',
            ':id'                => $id
        ];

        $profilePicSQL = '';
        if ($profile_picture) {
            $profilePicSQL = ', profile_picture = :profile_picture';
            $params[':profile_picture'] = $profile_picture;
        }

        $sql = "UPDATE uap_alumni 
                SET first_name = :first_name,
                    middle_name = :middle_name,
                    last_name = :last_name,
                    email = :email,
                    contact_number = :contact_number,
                    birthdate = :birthdate,
                    gender = :gender,
                    civil_status = :civil_status,
                    emergency_contact = :emergency_contact,
                    current_address = :current_address
                    $profilePicSQL,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    // 🔹 Update EMPLOYMENT STATUS and CURRENT JOB
    public function updatePersonalRecord($id, $data) {
        try {
            $this->pdo->beginTransaction();
            
            // Update or insert employment status
            $empSql = "INSERT INTO uap_employment_status 
                        (alumni_id, employment_status, other_status, updated_at)
                       VALUES (:alumni_id, :employment_status, :other_status, NOW())
                       ON DUPLICATE KEY UPDATE 
                        employment_status = :employment_status,
                        other_status = :other_status,
                        updated_at = NOW()";
            
            $empStmt = $this->pdo->prepare($empSql);
            $empStmt->execute([
                ':alumni_id' => $id,
                ':employment_status' => $data['employment_status'] ?? 'Unemployed (Not looking for work)',
                ':other_status' => $data['other_status'] ?? null
            ]);
            
            // Update or insert current job if employed
            if (!empty($data['company_name']) || !empty($data['job_title'])) {
                $jobSql = "INSERT INTO uap_current_jobs 
                            (alumni_id, company_name, company_address, job_title, 
                             employment_type, industry, job_relation, monthly_salary, updated_at)
                           VALUES (:alumni_id, :company_name, :company_address, :job_title,
                                   :employment_type, :industry, :job_relation, :monthly_salary, NOW())
                           ON DUPLICATE KEY UPDATE 
                            company_name = :company_name,
                            company_address = :company_address,
                            job_title = :job_title,
                            employment_type = :employment_type,
                            industry = :industry,
                            job_relation = :job_relation,
                            monthly_salary = :monthly_salary,
                            updated_at = NOW()";
                
                $jobStmt = $this->pdo->prepare($jobSql);
                $jobStmt->execute([
                    ':alumni_id' => $id,
                    ':company_name' => $data['company_name'] ?? '',
                    ':company_address' => $data['company_address'] ?? null,
                    ':job_title' => $data['job_title'] ?? '',
                    ':employment_type' => $data['employment_type'] ?? null,
                    ':industry' => $data['industry'] ?? null,
                    ':job_relation' => $data['job_relation'] ?? null,
                    ':monthly_salary' => $data['monthly_salary'] ?? null
                ]);
            }
            
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Update personal record error: " . $e->getMessage());
            return false;
        }
    }

    // 🔹 Get current job information (returns single record)
    public function getJobHistory($userId) {
        $sql = "SELECT cj.* 
                FROM uap_current_jobs cj
                WHERE cj.alumni_id = :user_id
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Return as array for compatibility
        return $result ? [$result] : [];
    }

    // 🔹 Get employment status
    public function getEmploymentStatus($userId) {
        $sql = "SELECT * FROM uap_employment_status WHERE alumni_id = :user_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 🔹 Get current job
    public function getCurrentJob($userId) {
        $sql = "SELECT * FROM uap_current_jobs WHERE alumni_id = :user_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 🔹 Get academic info
    public function getAcademicInfo($userId) {
        $sql = "SELECT * FROM uap_academic_info WHERE alumni_id = :user_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 🔹 Update academic info
    public function updateAcademicInfo($userId, $data) {
        try {
            $sql = "UPDATE uap_academic_info 
                    SET degree_program_id = :degree_program_id,
                        year_graduated = :year_graduated,
                        campus = :campus,
                        updated_at = NOW()
                    WHERE alumni_id = :alumni_id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':degree_program_id' => $data['degree_program_id'] ?? 2, // Default to BSIT
                ':year_graduated' => $data['year_graduated'] ?? null,
                ':campus' => $data['campus'] ?? 'Biglang Awa Campus',
                ':alumni_id' => $userId
            ]);
        } catch (PDOException $e) {
            error_log("Update academic info error: " . $e->getMessage());
            return false;
        }
    }
    
    // 🔹 Get all cities (for dropdown)
    public function getAllCities() {
        // Return default cities since we don't have a cities table
        return [
            ['id' => 1, 'city_name' => 'Metro Manila'],
            ['id' => 2, 'city_name' => 'Quezon City'],
            ['id' => 3, 'city_name' => 'Caloocan City'],
            ['id' => 4, 'city_name' => 'Malabon City'],
            ['id' => 5, 'city_name' => 'Valenzuela City']
        ];
    }
    
    // 🔹 Get all industries (for dropdown)
    public function getAllIndustries() {
        // Return common industries
        return [
            ['id' => 1, 'industry_name' => 'Information Technology'],
            ['id' => 2, 'industry_name' => 'Business Process Outsourcing'],
            ['id' => 3, 'industry_name' => 'Education'],
            ['id' => 4, 'industry_name' => 'Healthcare'],
            ['id' => 5, 'industry_name' => 'Finance'],
            ['id' => 6, 'industry_name' => 'Manufacturing'],
            ['id' => 7, 'industry_name' => 'Retail'],
            ['id' => 8, 'industry_name' => 'Government'],
            ['id' => 9, 'industry_name' => 'Other']
        ];
    }
    
    // 🔹 Get all job fields (for dropdown)
    public function getAllJobFields() {
        // Return common job fields
        return [
            ['id' => 1, 'job_field_name' => 'Software Development'],
            ['id' => 2, 'job_field_name' => 'Network Administration'],
            ['id' => 3, 'job_field_name' => 'Database Administration'],
            ['id' => 4, 'job_field_name' => 'Web Development'],
            ['id' => 5, 'job_field_name' => 'IT Support'],
            ['id' => 6, 'job_field_name' => 'Business Analysis'],
            ['id' => 7, 'job_field_name' => 'Project Management'],
            ['id' => 8, 'job_field_name' => 'Quality Assurance'],
            ['id' => 9, 'job_field_name' => 'Other']
        ];
    }
    
    // 🔹 Toggle job status (for job history)
    public function toggleJobStatus($jobId, $newStatus) {
        try {
            $sql = "UPDATE uap_current_jobs 
                    SET is_active = :status,
                        updated_at = NOW()
                    WHERE id = :job_id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':status' => $newStatus,
                ':job_id' => $jobId
            ]);
        } catch (PDOException $e) {
            error_log("Toggle job status error: " . $e->getMessage());
            return false;
        }
    }

}
