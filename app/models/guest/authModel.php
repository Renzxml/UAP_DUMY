<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

class authModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo; // PDO instance
    }

    function sendEmailWithConfig($to, $subject, $body, $config) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $config['username'];
            $mail->Password   = $config['password'];
            $mail->SMTPSecure = $config['encryption'];
            $mail->Port       = $config['port'];

            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            return $mail->send();
        } catch (Exception $e) {
            $this->debugLog("PHPMailer Error: " . $mail->ErrorInfo);
            return false;
        }
    }


    /** ======================
 *  LOGIN - Handles Admin, SuperAdmin, Alumni, and Partner logins
 *  ====================== */
public function login($email, $password, &$error) {
    // Try uap_users table first (Admin & SuperAdmin only)
    $userSql = "
        SELECT 
            u.id,
            u.email,
            u.password,
            u.first_name,
            u.last_name,
            u.is_active,
            u.role_id,
            r.role_name
        FROM uap_users u
        LEFT JOIN uap_user_roles r ON u.role_id = r.id
        WHERE u.email = :email
        LIMIT 1
    ";

    $stmt = $this->pdo->prepare($userSql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Verify password
        if (!password_verify($password, $user['password'])) {
            $error = "❌ Invalid password.";
            return false;
        }

        // Check if active
        if ((int)$user['is_active'] !== 1) {
            $error = "❌ Account not active. Please contact admin.";
            return false;
        }

        // Determine role from role_name
        $roleName = strtolower($user['role_name'] ?? '');
        if ($roleName === 'superadmin') {
            $user['role'] = 'superadmin';
        } elseif ($roleName === 'admin') {
            $user['role'] = 'admin';
        } else {
            $error = "❌ Invalid user role.";
            return false;
        }

        return $user;
    }

    // Try uap_alumni table (Alumni users)
    $alumniSql = "
        SELECT 
            a.id,
            a.email,
            a.password,
            a.first_name,
            a.last_name,
            a.alumni_no,
            a.student_no,
            a.status,
            a.is_active,
            a.role_id,
            r.role_name
        FROM uap_alumni a
        LEFT JOIN uap_user_roles r ON a.role_id = r.id
        WHERE a.email = :email
        LIMIT 1
    ";

    $stmt = $this->pdo->prepare($alumniSql);
    $stmt->execute([':email' => $email]);
    $alumni = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($alumni) {
        // Verify password
        if (!password_verify($password, $alumni['password'])) {
            $error = "❌ Invalid password.";
            return false;
        }

        // Check if approved
        if ($alumni['status'] !== 'approved') {
            $error = "❌ Your alumni account is pending approval. Please wait for admin verification.";
            return false;
        }

        // Check if active
        if ((int)$alumni['is_active'] !== 1) {
            $error = "❌ Account not active. Please contact admin.";
            return false;
        }

        $alumni['role'] = 'alumni';
        return $alumni;
    }

    // Try uap_partners table (Partner users)
    $partnerSql = "
        SELECT 
            p.id,
            p.email,
            p.password,
            p.company_name as first_name,
            p.contact_person as last_name,
            p.status,
            p.role_id,
            r.role_name
        FROM uap_partners p
        LEFT JOIN uap_user_roles r ON p.role_id = r.id
        WHERE p.email = :email
        LIMIT 1
    ";

    $stmt = $this->pdo->prepare($partnerSql);
    $stmt->execute([':email' => $email]);
    $partner = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($partner) {
        // Verify password
        if (!password_verify($password, $partner['password'])) {
            $error = "❌ Invalid password.";
            return false;
        }

        // Check if approved
        if ($partner['status'] !== 'approved') {
            $error = "❌ Your partner account is not approved yet. Please wait for admin approval.";
            return false;
        }

        $partner['role'] = 'partner';
        $partner['is_active'] = 1;
        return $partner;
    }

    // No user found in any table
    $error = "❌ Email not found.";
    return false;
}


    public function registerUser($data) {
        // Generate activation token
        $activationToken = bin2hex(random_bytes(16));

        // Trim and sanitize inputs
        $first_name = trim($data['first_name'] ?? '');
        $middle_name = trim($data['middle_name'] ?? '');
        $last_name  = trim($data['last_name'] ?? '');
        $email      = trim($data['email'] ?? '');
        $contact    = trim($data['contact_number'] ?? '');
        $student_no = trim($data['student_no'] ?? '');
        $year_graduated = trim($data['year_graduated'] ?? '');
        $campus = trim($data['campus'] ?? 'Biglang Awa Campus');

        // Handle file upload for 'proof'
        $proofFileName = null;
        if (!empty($data['proof']['tmp_name']) && is_uploaded_file($data['proof']['tmp_name'])) {
            $uploadDir = __DIR__ . '/../../uploads/proofs/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $proofFileName = uniqid() . '_' . basename($data['proof']['name']);
            $targetPath = $uploadDir . $proofFileName;

            if (!move_uploaded_file($data['proof']['tmp_name'], $targetPath)) {
                return ["success" => false, "message" => "❌ Failed to upload proof file."];
            }
        } else {
            return ["success" => false, "message" => "❌ Proof file is required."];
        }

        // Check for duplicate email in alumni table
        $check = $this->pdo->prepare("SELECT id FROM uap_alumni WHERE email = :email");
        $check->execute([':email' => $email]);
        if ($check->fetch(PDO::FETCH_ASSOC)) {
            return ["success" => false, "message" => "❌ Email already exists."];
        }

        // Check for duplicate student number
        $checkStudent = $this->pdo->prepare("SELECT id FROM uap_alumni WHERE student_no = :student_no");
        $checkStudent->execute([':student_no' => $student_no]);
        if ($checkStudent->fetch(PDO::FETCH_ASSOC)) {
            return ["success" => false, "message" => "❌ Student number already exists."];
        }

        // Insert alumni
        try {
            $this->pdo->beginTransaction();

            // Insert into uap_alumni table (role_id 3 = alumni)
            $sql = "INSERT INTO uap_alumni 
                (student_no, email, first_name, middle_name, last_name, contact_number, 
                 activation_token, status, is_active, role_id, created_at)
                VALUES 
                (:student_no, :email, :first_name, :middle_name, :last_name, :contact_number, 
                 :activation_token, 'pending', 0, 3, NOW())";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':student_no' => $student_no,
                ':email' => $email,
                ':first_name' => $first_name,
                ':middle_name' => $middle_name,
                ':last_name' => $last_name,
                ':contact_number' => $contact,
                ':activation_token' => $activationToken
            ]);

            $alumniId = $this->pdo->lastInsertId();

            // Insert into uap_academic_info table
            // Note: degree_program_id should come from form, defaulting to 2 (BSIT) if not provided
            $degree_program_id = !empty($data['degree_program_id']) ? (int)$data['degree_program_id'] : 2;
            
            $academicSql = "INSERT INTO uap_academic_info 
                (alumni_id, degree_program_id, year_graduated, campus, proof_document, created_at)
                VALUES 
                (:alumni_id, :degree_program_id, :year_graduated, :campus, :proof_document, NOW())";

            $academicStmt = $this->pdo->prepare($academicSql);
            $academicStmt->execute([
                ':alumni_id' => $alumniId,
                ':degree_program_id' => $degree_program_id,
                ':year_graduated' => $year_graduated,
                ':campus' => $campus,
                ':proof_document' => $proofFileName
            ]);

            $this->pdo->commit();

            // Send registration email
            $this->sendRegistrationEmail($email, $first_name, $activationToken);

            return ["success" => true, "message" => "✅ Registration successful. Please wait for admin approval."];

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return ["success" => false, "message" => "❌ Registration failed: " . $e->getMessage()];
        }
    }

    protected function renderEmailTemplate($templatePath, $data = []) {
        // Extract array keys as variables
        extract($data);

        // Start output buffering
        ob_start();

        // Include the template file
        include __DIR__ . "/../../views/email_templates/{$templatePath}.php";

        // Get content and clean buffer
        $content = ob_get_clean();

        return $content;
    }

    protected function sendRegistrationEmail($toEmail, $firstName, $activationToken = null) {
          $this->debugLog("Email send asdasdasdas: ");
        try {
            $message = $this->renderEmailTemplate('registration_successful', ['firstName' => $firstName, 'activationToken' => $activationToken]);

            // Load config correctly
            $config = include __DIR__ . '/../../../config/email.php';

            $sent = $this->sendEmailWithConfig($toEmail, "Welcome to Alumni Portal - Registration Successful", $message, $config);


            return $sent;

        } catch (Exception $e) {
            $this->debugLog("Email send failed: " . $e->getMessage());
            return false;
        }
    }

    public function getUserByEmail($email)
    {
        // Check alumni table first
        $stmt = $this->pdo->prepare("SELECT * FROM uap_alumni WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $user['user_type'] = 'alumni';
            return $user;
        }
        
        // Check users table (admin/superadmin)
        $stmt = $this->pdo->prepare("SELECT * FROM uap_users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $user['user_type'] = 'user';
            return $user;
        }
        
        // Check partners table
        $stmt = $this->pdo->prepare("SELECT * FROM uap_partners WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $user['user_type'] = 'partner';
            return $user;
        }
        
        return false;
    }

    public function activateAccount($email, $password)
    {
        // Activate alumni account - set password for approved accounts
        // Status should already be 'approved' by admin before they get the verification email
        $stmt = $this->pdo->prepare("
            UPDATE uap_alumni 
            SET password = ?, is_active = 1 
            WHERE email = ? AND status = 'approved'
        ");
        return $stmt->execute([$password, $email]);
    }



    protected function debugLog($message) {
        $logFile = __DIR__ . '/debug.log';
        file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $message . PHP_EOL, FILE_APPEND);
    }




}
