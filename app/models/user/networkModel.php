<?php
class NetworkModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Total employed alumni (distinct alumni with current jobs)
    public function getEmployedTotal() {
        $sql = "SELECT COUNT(DISTINCT a.id) AS employed_count
                FROM uap_alumni a
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status IN ('Employed (Full-time)', 'Employed (Part-time)', 'Self-employed')
                       OR cj.id IS NOT NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return $r ? (int)$r['employed_count'] : 0;
    }

    // Currently Working — group by industry
    public function getWorkingByIndustry() {
        $sql = "SELECT 
                    COALESCE(cj.industry,'Unknown Industry') AS industry_name,
                    a.id as alumni_id,
                    CONCAT_WS(' ', a.first_name, a.middle_name, a.last_name) AS alumni_name,
                    cj.company_address as city
                FROM uap_alumni a
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status IN ('Employed (Full-time)', 'Employed (Part-time)', 'Self-employed')
                       OR cj.id IS NOT NULL)
                  AND cj.industry IS NOT NULL
                ORDER BY cj.industry ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        $userTracker = [];

        foreach ($rows as $r) {
            $industry = $r['industry_name'];
            if (!isset($grouped[$industry])) {
                $grouped[$industry] = [
                    'industry_name' => $industry,
                    'total_count' => 0,
                    'locations' => []
                ];
            }

            // Count each alumni once per industry
            if (!isset($userTracker[$industry][$r['alumni_id']])) {
                $grouped[$industry]['total_count']++;
                $userTracker[$industry][$r['alumni_id']] = true;
            }

            $grouped[$industry]['locations'][] = [
                'lat' => 14.5995, // Default Manila coordinates
                'lng' => 120.9842,
                'city' => $r['city'] ?? 'Metro Manila',
                'alumni_name' => $r['alumni_name'] ?? 'Unknown Alumni'
            ];
        }

        return array_values($grouped);
    }

    // Type of Work — group by job title
    public function getTypeOfWork() {
        $sql = "SELECT 
                    COALESCE(cj.job_title,'Unknown Field') AS job_field_name,
                    a.id as alumni_id,
                    COALESCE(cj.job_title,'Job title hidden') AS job_title,
                    COALESCE(cj.company_address,'Metro Manila') AS city,
                    CONCAT_WS(' ', a.first_name, a.middle_name, a.last_name) AS alumni_name
                FROM uap_alumni a
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status IN ('Employed (Full-time)', 'Employed (Part-time)', 'Self-employed')
                       OR cj.id IS NOT NULL)
                  AND cj.job_title IS NOT NULL
                ORDER BY cj.job_title ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        $userTracker = [];

        foreach ($rows as $r) {
            $field = $r['job_field_name'];
            if (!isset($grouped[$field])) {
                $grouped[$field] = [
                    'job_field_name' => $field,
                    'total_count' => 0,
                    'locations' => []
                ];
            }

            if (!isset($userTracker[$field][$r['alumni_id']])) {
                $grouped[$field]['total_count']++;
                $userTracker[$field][$r['alumni_id']] = true;
            }

            $grouped[$field]['locations'][] = [
                'lat' => 14.5995, // Default Manila coordinates
                'lng' => 120.9842,
                'job_title' => $r['job_title'],
                'city' => $r['city'],
                'alumni_name' => $r['alumni_name'] ?? 'Unknown Alumni'
            ];
        }

        return array_values($grouped);
    }

    // City — city marker
    public function getCity() {
        // Aggregate city from company addresses
        $sql = "SELECT 
                    COALESCE(cj.company_address,'Metro Manila') AS city,
                    COUNT(DISTINCT a.id) AS alumni_count,
                    14.5995 AS lat,
                    120.9842 AS lng
                FROM uap_alumni a
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status IN ('Employed (Full-time)', 'Employed (Part-time)', 'Self-employed')
                       OR cj.id IS NOT NULL)
                GROUP BY cj.company_address
                ORDER BY alumni_count DESC, city ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Unemployed total
    public function getUnemployed() {
        $sql = "SELECT COUNT(DISTINCT a.id) AS unemployed_count
                FROM uap_alumni a
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status = 'Unemployed' 
                       OR es.employment_status IS NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        return $r ? (int)$r['unemployed_count'] : 0;
    }

    // Unemployed by city
    public function getUnemployedByCity() {
        $sql = "SELECT 
                    'Metro Manila' AS city,
                    COUNT(a.id) AS unemployed_count,
                    14.5995 AS lat,
                    120.9842 AS lng,
                    CONCAT_WS(' ', a.first_name, a.middle_name, a.last_name) AS alumni_name
                FROM uap_alumni a
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status = 'Unemployed' 
                       OR es.employment_status IS NULL)
                GROUP BY city
                ORDER BY unemployed_count DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // All active jobs — distinct alumni counted
    public function getAllActiveJobCoordinates() {
        $sql = "SELECT 
                    a.id as alumni_id,
                    14.5995 as latitude,
                    120.9842 as longitude,
                    COALESCE(cj.job_title,'Job title hidden') AS job_title,
                    COALESCE(cj.company_address,'Metro Manila') AS city_name,
                    CONCAT_WS(' ', a.first_name, a.middle_name, a.last_name) AS alumni_name
                FROM uap_alumni a
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                  AND (es.employment_status IN ('Employed (Full-time)', 'Employed (Part-time)', 'Self-employed')
                       OR cj.id IS NOT NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get detailed alumni data with all jobs for map popups
    public function getAllAlumniWithJobs() {
        $sql = "SELECT 
                    a.id AS alumni_id,
                    a.alumni_no,
                    CONCAT_WS(' ', a.first_name, a.middle_name, a.last_name) AS alumni_name,
                    a.email,
                    a.contact_number,
                    a.profile_picture,
                    ai.year_graduated,
                    dp.program_name as course,
                    es.employment_status,
                    cj.id AS job_id,
                    cj.job_title,
                    cj.company_name,
                    cj.company_address,
                    cj.industry,
                    cj.employment_type
                FROM uap_alumni a
                LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
                LEFT JOIN uap_degree_programs dp ON ai.degree_program_id = dp.id
                LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
                LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
                WHERE a.status = 'approved' 
                  AND a.is_active = 1
                ORDER BY a.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Group by alumni
        $alumni = [];
        $jobCounter = 0;
        foreach ($rows as $row) {
            $alumniId = $row['alumni_id'];
            if (!isset($alumni[$alumniId])) {
                $alumni[$alumniId] = [
                    'user_id' => $alumniId,
                    'alumni_no' => $row['alumni_no'],
                    'alumni_name' => $row['alumni_name'],
                    'email' => $row['email'],
                    'contact_number' => $row['contact_number'],
                    'course' => $row['course'],
                    'year_graduated' => $row['year_graduated'],
                    'employment_status' => $row['employment_status'] ?? 'Not specified',
                    'profile_picture' => $row['profile_picture'],
                    'jobs' => []
                ];
            }
            
            // Check if this row has job data
            if ($row['job_id'] && $row['job_title']) {
                $jobCounter++;
                $alumni[$alumniId]['jobs'][] = [
                    'job_id' => $jobCounter,
                    'job_title' => $row['job_title'],
                    'company_name' => $row['company_name'],
                    'latitude' => 14.5995, // Default Manila coordinates
                    'longitude' => 120.9842,
                    'is_active' => 1,
                    'city_name' => $row['company_address'] ?? 'Metro Manila',
                    'industry_name' => $row['industry'] ?? 'Unknown',
                    'job_field_name' => $row['employment_type'] ?? 'Unknown'
                ];
            }
        }

        return array_values($alumni);
    }
}
