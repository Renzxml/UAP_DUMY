<?php

class analyticsModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ✅ Total users
    public function getTotalUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM uap_users");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // ✅ Active users
    public function getActiveUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM uap_users WHERE is_active = 1");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // ✅ New signups (e.g., in the last 30 days)
    public function getNewSignups() {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM uap_users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // ✅ User growth trend (last 6 months)
    // public function getUserGrowth() {
    //     $query = "
    //         SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS total
    //         FROM uap_users
    //         GROUP BY month
    //         ORDER BY month ASC
    //         LIMIT 6
    //     ";
    //     $stmt = $this->pdo->prepare($query);
    //     $stmt->execute();
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }
// ✅ User growth trend (ALL TIME - grouped by month)
public function getUserGrowth() {
    $query = "
        SELECT 
            DATE_FORMAT(created_at, '%b %Y') AS month,
            DATE_FORMAT(created_at, '%Y-%m') AS sort_month,
            COUNT(*) AS new_users
        FROM uap_users
        WHERE created_at IS NOT NULL
        GROUP BY sort_month
        ORDER BY sort_month ASC
    ";
    $stmt = $this->pdo->prepare($query);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate cumulative totals
    $cumulative = 0;
    $result = [];
    
    foreach ($data as $row) {
        $cumulative += (int)$row['new_users'];
        $result[] = [
            'month' => $row['month'],
            'sort_month' => $row['sort_month'],
            'total' => $cumulative
        ];
    }
    
    return $result;
}

// ✅ User growth trend (ALL TIME - new users per month)
// public function getUserGrowth() {
//     $query = "
//         SELECT 
//             DATE_FORMAT(created_at, '%b %Y') AS month,
//             DATE_FORMAT(created_at, '%Y-%m') AS sort_month,
//             COUNT(*) AS total
//         FROM uap_users
//         WHERE created_at IS NOT NULL
//         GROUP BY sort_month
//         ORDER BY sort_month ASC
//     ";
//     $stmt = $this->pdo->prepare($query);
//     $stmt->execute();
//     return $stmt->fetchAll(PDO::FETCH_ASSOC);
// }

    // ✅ Active vs Inactive breakdown
    public function getActiveVsInactive() {
        $query = "
            SELECT 
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_users,
                SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS inactive_users
            FROM uap_users
        ";
        $stmt = $this->pdo->query($query);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // ✅ Graduation year distribution
// ✅ Graduation year distribution (fills missing years)
public function getGraduationYears() {
    $query = "
        SELECT YEAR(year_graduated) AS year, COUNT(*) AS total
        FROM uap_users
        WHERE year_graduated IS NOT NULL
        GROUP BY year
        ORDER BY year ASC
    ";
    $stmt = $this->pdo->prepare($query);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($data)) return [];

    // Determine the year range
    $years = array_column($data, 'year');
    $minYear = min($years);
    $maxYear = max($years);

    // Fill missing years
    $completeData = [];
    for ($y = $minYear; $y <= $maxYear; $y++) {
        $found = array_filter($data, fn($d) => (int)$d['year'] === (int)$y);
        $total = $found ? array_values($found)[0]['total'] : 0;
        $completeData[] = ['year' => $y, 'total' => (int)$total];
    }

    return $completeData;
}

// ✅ Employment Status breakdown (employed, unemployed, unspecified)
public function getEmploymentStatus() {
    $query = "
        SELECT 
            SUM(CASE WHEN LOWER(employment_status) = 'employed' THEN 1 ELSE 0 END) AS employed,
            SUM(CASE WHEN LOWER(employment_status) = 'unemployed' THEN 1 ELSE 0 END) AS unemployed,
            SUM(CASE 
                    WHEN employment_status IS NULL 
                    OR TRIM(employment_status) = '' 
                    OR LOWER(employment_status) IN ('unspecified', 'n/a', 'none', 'unknown') 
                THEN 1 ELSE 0 
            END) AS unspecified
        FROM uap_users
    ";
    $stmt = $this->pdo->query($query);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// ✅ Employment by City
public function getEmploymentByCity() {
    $query = "
        SELECT 
            c.city_name,
            COUNT(DISTINCT hj.user_id) AS employed_count
        FROM uap_history_jobs hj
        INNER JOIN uap_city c ON hj.city_id = c.id
        WHERE hj.is_active = 1
        GROUP BY c.city_name
        ORDER BY employed_count DESC
        LIMIT 10
    ";
    $stmt = $this->pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ✅ Common Job Titles
public function getCommonJobTitles() {
    $query = "
        SELECT 
            job_title,
            COUNT(*) AS total
        FROM uap_history_jobs
        WHERE job_title IS NOT NULL 
        AND job_title != ''
        AND is_active = 1
        GROUP BY job_title
        ORDER BY total DESC
        LIMIT 10
    ";
    $stmt = $this->pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
