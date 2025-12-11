<?php
/**
 * Partner Model
 * Handles partner registration, approval, and management
 */

class PartnerModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Register a new partner application
     * @param array $data Partner registration data
     * @return array Success/error response
     */
    public function registerPartner($data) {
        try {
            // Validate required fields
            $required = ['company_name', 'email', 'contact_person', 'contact_number'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    return ['success' => false, 'message' => "Field {$field} is required"];
                }
            }

            // Check for duplicate email
            $check = $this->pdo->prepare("SELECT id FROM uap_partners WHERE email = ?");
            $check->execute([$data['email']]);
            if ($check->fetch()) {
                return ['success' => false, 'message' => 'Email already registered'];
            }

            // Generate activation token
            $activationToken = bin2hex(random_bytes(16));

            // Insert partner
            $sql = "INSERT INTO uap_partners 
                    (company_name, email, contact_person, contact_number, 
                     company_type, industry, company_description, activation_token, 
                     status, role_id, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 5, NOW())";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $data['company_name'],
                $data['email'],
                $data['contact_person'],
                $data['contact_number'],
                $data['company_type'] ?? null,
                $data['industry'] ?? null,
                $data['company_description'] ?? null,
                $activationToken
            ]);

            $partnerId = $this->pdo->lastInsertId();

            // Send application confirmation email
            $this->sendApplicationConfirmation($partnerId);

            return [
                'success' => true,
                'message' => 'Partner application submitted successfully',
                'partner_id' => $partnerId,
                'activation_token' => $activationToken
            ];

        } catch (PDOException $e) {
            error_log("Partner registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }

    /**
     * Get partner by ID
     * @param int $id Partner ID
     * @return array|false Partner data or false
     */
    public function getPartnerById($id) {
        $sql = "SELECT p.*, r.role_name
                FROM uap_partners p
                LEFT JOIN uap_user_roles r ON p.role_id = r.id
                WHERE p.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get partner by email
     * @param string $email Partner email
     * @return array|false Partner data or false
     */
    public function getPartnerByEmail($email) {
        $sql = "SELECT p.*, r.role_name
                FROM uap_partners p
                LEFT JOIN uap_user_roles r ON p.role_id = r.id
                WHERE p.email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all partners with optional status filter
     * @param string|null $status Filter by status
     * @return array List of partners
     */
    public function getAllPartners($status = null) {
        $sql = "SELECT p.*, 
                       r.role_name,
                       (SELECT COUNT(*) FROM uap_partner_jobs WHERE partner_id = p.id) as total_jobs,
                       (SELECT COUNT(*) FROM uap_partner_jobs WHERE partner_id = p.id AND status = 'active') as active_jobs
                FROM uap_partners p
                LEFT JOIN uap_user_roles r ON p.role_id = r.id";
        
        if ($status) {
            $sql .= " WHERE p.status = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$status]);
        } else {
            $sql .= " ORDER BY p.created_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update partner status (approve, reject, suspend)
     * @param int $partnerId Partner ID
     * @param string $status New status
     * @param int $approvedBy Admin ID who approved
     * @return bool Success
     */
    public function updatePartnerStatus($partnerId, $status, $approvedBy = null) {
        try {
            $sql = "UPDATE uap_partners 
                    SET status = ?, 
                        approved_by = ?,
                        approved_at = ?,
                        updated_at = NOW()
                    WHERE id = ?";
            
            $approvedAt = ($status === 'approved') ? date('Y-m-d H:i:s') : null;
            
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([$status, $approvedBy, $approvedAt, $partnerId]);
            
            // Send appropriate email based on status
            if ($result) {
                if ($status === 'approved') {
                    $credentials = $this->generatePartnerCredentials($partnerId);
                    if ($credentials['success']) {
                        $this->sendActivationEmail($partnerId, $credentials['password']);
                    }
                } elseif ($status === 'rejected') {
                    $this->sendRejectionEmail($partnerId);
                }
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log("Update partner status error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update partner profile
     * @param int $partnerId Partner ID
     * @param array $data Profile data
     * @return bool Success
     */
    public function updatePartnerProfile($partnerId, $data) {
        try {
            $sql = "UPDATE uap_partners 
                    SET company_name = ?,
                        contact_person = ?,
                        contact_number = ?,
                        company_type = ?,
                        industry = ?,
                        company_description = ?,
                        website = ?,
                        address = ?,
                        updated_at = NOW()
                    WHERE id = ?";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $data['company_name'] ?? '',
                $data['contact_person'] ?? '',
                $data['contact_number'] ?? '',
                $data['company_type'] ?? null,
                $data['industry'] ?? null,
                $data['company_description'] ?? null,
                $data['website'] ?? null,
                $data['address'] ?? null,
                $partnerId
            ]);
        } catch (PDOException $e) {
            error_log("Update partner profile error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update partner logo
     * @param int $partnerId Partner ID
     * @param string $logoPath Path to logo file
     * @return bool Success
     */
    public function updatePartnerLogo($partnerId, $logoPath) {
        try {
            $sql = "UPDATE uap_partners SET company_logo = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$logoPath, $partnerId]);
        } catch (PDOException $e) {
            error_log("Update partner logo error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Set partner password (for approval)
     * @param int $partnerId Partner ID
     * @param string $password Plain text password
     * @return bool Success
     */
    public function setPartnerPassword($partnerId, $password) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE uap_partners SET password = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$hashedPassword, $partnerId]);
        } catch (PDOException $e) {
            error_log("Set partner password error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get partner statistics
     * @param int $partnerId Partner ID
     * @return array Statistics
     */
    public function getPartnerStatistics($partnerId) {
        $sql = "SELECT 
                    COUNT(DISTINCT pj.id) as total_jobs,
                    COUNT(DISTINCT CASE WHEN pj.status = 'active' THEN pj.id END) as active_jobs,
                    COUNT(DISTINCT CASE WHEN pj.status = 'inactive' THEN pj.id END) as inactive_jobs,
                    SUM(pj.view_count) as total_views,
                    MAX(pj.posted_date) as last_posted
                FROM uap_partner_jobs pj
                WHERE pj.partner_id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$partnerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Log partner activity
     * @param int $partnerId Partner ID
     * @param string $activityType Type of activity
     * @param string $description Activity description
     * @param string $ipAddress IP address
     * @return bool Success
     */
    public function logActivity($partnerId, $activityType, $description = null, $ipAddress = null) {
        try {
            $sql = "INSERT INTO uap_partner_activity_log 
                    (partner_id, activity_type, activity_description, ip_address, created_at)
                    VALUES (?, ?, ?, ?, NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$partnerId, $activityType, $description, $ipAddress]);
        } catch (PDOException $e) {
            error_log("Log partner activity error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get partner activity log
     * @param int $partnerId Partner ID
     * @param int $limit Number of records to return
     * @return array Activity log
     */
    public function getActivityLog($partnerId, $limit = 50) {
        $sql = "SELECT * FROM uap_partner_activity_log
                WHERE partner_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$partnerId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Delete partner (soft delete by setting status to rejected)
     * @param int $partnerId Partner ID
     * @return bool Success
     */
    public function deletePartner($partnerId) {
        return $this->updatePartnerStatus($partnerId, 'rejected');
    }

    /**
     * Search partners
     * @param string $search Search term
     * @return array Matching partners
     */
    public function searchPartners($search) {
        $sql = "SELECT p.*, r.role_name
                FROM uap_partners p
                LEFT JOIN uap_user_roles r ON p.role_id = r.id
                WHERE p.company_name LIKE ? 
                   OR p.email LIKE ?
                   OR p.contact_person LIKE ?
                ORDER BY p.created_at DESC";
        
        $searchTerm = "%{$search}%";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get remaining monthly quota for partner
     * @param int $partnerId Partner ID
     * @return int Remaining quota
     */
    public function getRemainingQuota($partnerId) {
        try {
            $limit = $this->getQuotaLimit($partnerId);
            $posted = $this->getMonthlyJobsPosted($partnerId);
            return max(0, $limit - $posted);
        } catch (PDOException $e) {
            error_log("Get remaining quota error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get monthly jobs posted count
     * @param int $partnerId Partner ID
     * @return int Number of jobs posted this month
     */
    public function getMonthlyJobsPosted($partnerId) {
        try {
            $currentMonth = date('Y-m');
            $sql = "SELECT jobs_posted FROM uap_partner_quota 
                    WHERE partner_id = ? AND month_year = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$partnerId, $currentMonth]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)($result['jobs_posted'] ?? 0);
        } catch (PDOException $e) {
            error_log("Get monthly jobs posted error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Increment quota (called when job is posted)
     * @param int $partnerId Partner ID
     * @return bool Success
     */
    public function incrementQuota($partnerId) {
        try {
            $currentMonth = date('Y-m');
            
            // Insert or update quota record
            $sql = "INSERT INTO uap_partner_quota (partner_id, month_year, jobs_posted, quota_limit)
                    VALUES (?, ?, 1, 3)
                    ON DUPLICATE KEY UPDATE 
                        jobs_posted = jobs_posted + 1,
                        updated_at = NOW()";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$partnerId, $currentMonth]);
        } catch (PDOException $e) {
            error_log("Increment quota error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Reset monthly quota for all partners (for cron job)
     * @return array Result message
     */
    public function resetMonthlyQuota() {
        try {
            $currentMonth = date('Y-m');
            
            // Get all approved partners
            $partners = $this->getAllPartners('approved');
            $resetCount = 0;
            
            foreach ($partners as $partner) {
                // Create new quota record for current month
                $sql = "INSERT INTO uap_partner_quota (partner_id, month_year, jobs_posted, quota_limit)
                        VALUES (?, ?, 0, 3)
                        ON DUPLICATE KEY UPDATE 
                            jobs_posted = 0,
                            updated_at = NOW()";
                
                $stmt = $this->pdo->prepare($sql);
                if ($stmt->execute([$partner['id'], $currentMonth])) {
                    $resetCount++;
                }
            }
            
            return [
                'success' => true,
                'message' => "Successfully reset quota for {$resetCount} partners",
                'partners_reset' => $resetCount
            ];
        } catch (PDOException $e) {
            error_log("Reset monthly quota error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to reset quotas: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check if partner can post a job
     * @param int $partnerId Partner ID
     * @return bool Can post
     */
    public function canPostJob($partnerId) {
        // Check if partner is approved
        $partner = $this->getPartnerById($partnerId);
        if (!$partner || $partner['status'] !== 'approved') {
            return false;
        }
        
        // Check quota
        $remaining = $this->getRemainingQuota($partnerId);
        return $remaining > 0;
    }

    /**
     * Get quota limit for partner
     * @param int $partnerId Partner ID
     * @return int Quota limit
     */
    public function getQuotaLimit($partnerId) {
        try {
            $currentMonth = date('Y-m');
            $sql = "SELECT quota_limit FROM uap_partner_quota 
                    WHERE partner_id = ? AND month_year = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$partnerId, $currentMonth]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)($result['quota_limit'] ?? 3); // Default 3
        } catch (PDOException $e) {
            error_log("Get quota limit error: " . $e->getMessage());
            return 3; // Default
        }
    }

    /**
     * Adjust partner quota limit (admin function)
     * @param int $partnerId Partner ID
     * @param int $newLimit New quota limit
     * @return bool Success
     */
    public function adjustQuotaLimit($partnerId, $newLimit) {
        try {
            $currentMonth = date('Y-m');
            
            // Insert or update quota record
            $sql = "INSERT INTO uap_partner_quota (partner_id, month_year, quota_limit, jobs_posted)
                    VALUES (?, ?, ?, 0)
                    ON DUPLICATE KEY UPDATE quota_limit = ?, updated_at = NOW()";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$partnerId, $currentMonth, $newLimit, $newLimit]);
        } catch (PDOException $e) {
            error_log("Adjust quota limit error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get quota information for partner
     * @param int $partnerId Partner ID
     * @return array Quota information
     */
    public function getQuotaInfo($partnerId) {
        $limit = $this->getQuotaLimit($partnerId);
        $posted = $this->getMonthlyJobsPosted($partnerId);
        $remaining = $this->getRemainingQuota($partnerId);
        
        // Calculate next reset date (first day of next month)
        $nextReset = date('F 1, Y', strtotime('first day of next month'));
        
        return [
            'limit' => $limit,
            'posted' => $posted,
            'remaining' => $remaining,
            'next_reset' => $nextReset,
            'can_post' => $this->canPostJob($partnerId)
        ];
    }

    /**
     * Authenticate partner login
     * @param string $email Partner email
     * @param string $password Partner password
     * @return array|false Partner data or false
     */
    public function authenticatePartner($email, $password) {
        try {
            $partner = $this->getPartnerByEmail($email);
            
            if (!$partner) {
                return false;
            }
            
            // Check if partner is approved
            if ($partner['status'] !== 'approved') {
                return false;
            }
            
            // Verify password
            if (!password_verify($password, $partner['password'])) {
                return false;
            }
            
            // Log login activity
            $this->logActivity($partner['id'], 'login', 'Partner logged in', $_SERVER['REMOTE_ADDR'] ?? null);
            
            return $partner;
        } catch (PDOException $e) {
            error_log("Partner authentication error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate partner credentials (for approval)
     * @param int $partnerId Partner ID
     * @return array Credentials (email and generated password)
     */
    public function generatePartnerCredentials($partnerId) {
        try {
            $partner = $this->getPartnerById($partnerId);
            
            if (!$partner) {
                return ['success' => false, 'message' => 'Partner not found'];
            }
            
            // Generate random password
            $password = $this->generateRandomPassword();
            
            // Set password
            if (!$this->setPartnerPassword($partnerId, $password)) {
                return ['success' => false, 'message' => 'Failed to set password'];
            }
            
            return [
                'success' => true,
                'email' => $partner['email'],
                'password' => $password,
                'company_name' => $partner['company_name']
            ];
        } catch (Exception $e) {
            error_log("Generate partner credentials error: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Generate random password
     * @param int $length Password length
     * @return string Generated password
     */
    private function generateRandomPassword($length = 12) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%';
        $password = '';
        $charLength = strlen($chars);
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $charLength - 1)];
        }
        
        return $password;
    }

    /**
     * Send activation email (for approved partners)
     * @param int $partnerId Partner ID
     * @param string $password Generated password
     * @return bool Success
     */
    public function sendActivationEmail($partnerId, $password) {
        try {
            $partner = $this->getPartnerById($partnerId);
            
            if (!$partner) {
                return false;
            }
            
            // Load email configuration
            $config = $this->getEmailConfig();
            
            // Render email template
            $emailData = [
                'contact_person' => $partner['contact_person'],
                'company_name' => $partner['company_name'],
                'email' => $partner['email'],
                'password' => $password,
                'portal_url' => $this->getBaseUrl() . '/partner/login'
            ];
            
            $message = $this->renderEmailTemplate('partner_approved', $emailData);
            
            // Send email
            return $this->sendEmail(
                $partner['email'],
                'Welcome to UCC Alumni Partner Program',
                $message,
                $config
            );
        } catch (Exception $e) {
            error_log("Send activation email error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send application confirmation email
     * @param int $partnerId Partner ID
     * @return bool Success
     */
    public function sendApplicationConfirmation($partnerId) {
        try {
            $partner = $this->getPartnerById($partnerId);
            
            if (!$partner) {
                return false;
            }
            
            $config = $this->getEmailConfig();
            
            $emailData = [
                'contact_person' => $partner['contact_person'],
                'company_name' => $partner['company_name'],
                'email' => $partner['email'],
                'date' => date('F j, Y')
            ];
            
            $message = $this->renderEmailTemplate('partner_application_confirmation', $emailData);
            
            return $this->sendEmail(
                $partner['email'],
                'Partner Application Received - UCC Alumni Portal',
                $message,
                $config
            );
        } catch (Exception $e) {
            error_log("Send application confirmation error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send rejection email
     * @param int $partnerId Partner ID
     * @param string $reason Rejection reason
     * @return bool Success
     */
    public function sendRejectionEmail($partnerId, $reason = '') {
        try {
            $partner = $this->getPartnerById($partnerId);
            
            if (!$partner) {
                return false;
            }
            
            $config = $this->getEmailConfig();
            
            $emailData = [
                'contact_person' => $partner['contact_person'],
                'company_name' => $partner['company_name'],
                'rejection_reason' => $reason ?: 'Application did not meet our partnership criteria',
                'admin_email' => $config['from_email'] ?? 'admin@ucc-alumni.edu.ph'
            ];
            
            $message = $this->renderEmailTemplate('partner_rejected', $emailData);
            
            return $this->sendEmail(
                $partner['email'],
                'Partner Application Update - UCC Alumni Portal',
                $message,
                $config
            );
        } catch (Exception $e) {
            error_log("Send rejection email error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Render email template
     * @param string $templateName Template file name
     * @param array $data Template data
     * @return string Rendered HTML
     */
    private function renderEmailTemplate($templateName, $data = []) {
        $templatePath = __DIR__ . "/../views/email_templates/{$templateName}.php";
        
        if (!file_exists($templatePath)) {
            // Fallback to simple template
            return $this->createSimpleEmailTemplate($data);
        }
        
        extract($data);
        ob_start();
        include $templatePath;
        return ob_get_clean();
    }

    /**
     * Create simple email template as fallback
     * @param array $data Template data
     * @return string Simple HTML email
     */
    private function createSimpleEmailTemplate($data) {
        $contactPerson = $data['contact_person'] ?? 'Partner';
        $companyName = $data['company_name'] ?? 'Company';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UCC Alumni Portal</h1>
                </div>
                <div class='content'>
                    <h2>Hello {$contactPerson},</h2>
                    <p>This is a notification from UCC Alumni Portal regarding your partner application for {$companyName}.</p>
                    <p>Please check the portal for more details.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " UCC Alumni Portal. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Send email using PHPMailer
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param array $config Email configuration
     * @return bool Success
     */
    private function sendEmail($to, $subject, $body, $config) {
        // Check if PHPMailer is available
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            error_log("PHPMailer not found, using fallback mail() function");
            return $this->sendEmailFallback($to, $subject, $body, $config);
        }
        
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            $mail->isSMTP();
            $mail->Host = $config['host'] ?? 'localhost';
            $mail->SMTPAuth = $config['smtp_auth'] ?? true;
            $mail->Username = $config['username'] ?? '';
            $mail->Password = $config['password'] ?? '';
            $mail->SMTPSecure = $config['encryption'] ?? 'tls';
            $mail->Port = $config['port'] ?? 587;
            
            $mail->setFrom($config['from_email'] ?? 'noreply@ucc-alumni.edu.ph', 
                          $config['from_name'] ?? 'UCC Alumni Portal');
            $mail->addAddress($to);
            
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            
            return $mail->send();
        } catch (Exception $e) {
            error_log("PHPMailer Error: " . ($mail->ErrorInfo ?? $e->getMessage()));
            
            // Fallback to basic mail function
            return $this->sendEmailFallback($to, $subject, $body, $config);
        }
    }

    /**
     * Fallback email function using PHP's mail()
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param array $config Email configuration
     * @return bool Success
     */
    private function sendEmailFallback($to, $subject, $body, $config) {
        $from = $config['from_email'] ?? 'noreply@ucc-alumni.edu.ph';
        $fromName = $config['from_name'] ?? 'UCC Alumni Portal';
        
        $headers = "From: {$fromName} <{$from}>\r\n";
        $headers .= "Reply-To: {$from}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        return mail($to, $subject, $body, $headers);
    }

    /**
     * Get email configuration
     * @return array Email config
     */
    private function getEmailConfig() {
        $configPath = __DIR__ . '/../../config/email.php';
        
        if (file_exists($configPath)) {
            return include $configPath;
        }
        
        // Return default config if file doesn't exist
        return [
            'host' => 'localhost',
            'smtp_auth' => false,
            'username' => '',
            'password' => '',
            'encryption' => 'tls',
            'port' => 587,
            'from_email' => 'noreply@ucc-alumni.edu.ph',
            'from_name' => 'UCC Alumni Portal'
        ];
    }

    /**
     * Get base URL for email links
     * @return string Base URL
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return "{$protocol}://{$host}";
    }
}