<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);

ini_set('log_errors', 1);      // log errors to PHP error log
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php'; // Adjust path as needed


require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/../models/admin/dashboardModel.php';
require_once __DIR__ . '/../models/admin/alumniModel.php';
require_once __DIR__ . '/../models/admin/adminModel.php';
require_once __DIR__ . '/../models/admin/analyticsModel.php';
require_once __DIR__ . '/../models/admin/idModel.php';
require_once __DIR__ . '/../models/admin/aboutModel.php';
require_once __DIR__ . '/../models/admin/communityModel.php';
require_once __DIR__ . '/../models/partner/PartnerModel.php';
require_once __DIR__ . '/../models/partner/PartnerJobModel.php';



class adminController {
    protected $pdo;
    protected $dashboardModel;
    protected $alumniModel;
    protected $adminModel;
    protected $analyticsModel;
    protected $idModel;
    protected $aboutModel;
    protected $communityModel;
    protected $partnerModel;
    protected $partnerJobModel;

    public function __construct($pdo) {
        SessionHelper::startSession();
        SessionHelper::requireAuth(['admin', 'superadmin']); // Allow admin and superadmin
        $this->pdo = $pdo;                     // store PDO
        $this->dashboardModel = new dashboardModel($pdo); // pass PDO to model
        $this->alumniModel = new alumniModel($pdo);
        $this->adminModel = new adminModel($pdo);
        $this->analyticsModel = new analyticsModel($pdo);
        $this->idModel = new idModel($pdo);
        $this->aboutModel = new aboutModel($pdo);
        $this->communityModel = new communityModel($pdo);
        $this->partnerModel = new PartnerModel($pdo);
        $this->partnerJobModel = new PartnerJobModel($pdo);
    }


    public function index() {
        $title = 'Dashboard';
    
        // ✅ Correct full path to the view file
        $content = __DIR__ . '/../views/admin/dashboard.php';

        // ✅ Load layout
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }
    
    // ✅ Add this logout method
    public function logout() {
        // Destroy all session data
        $_SESSION = array();
        
        // If it's desired to kill the session, also delete the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Finally, destroy the session
        session_destroy();
        
        // Redirect to login page or home page
        header("Location: " . BASE_URL . "/?url=guest/login");
        exit();
    }

    public function dashboard() {
        $title = 'Dashboard';
    
        // ✅ Fetch from model
        $totalUsers = $this->dashboardModel->getTotalUsers();
        $activeUsers = $this->dashboardModel->getActiveUsers();
        $inactiveUsers = $this->dashboardModel->getInactiveUsers();
        $pendingUsers = $this->dashboardModel->getPendingUsers();
        $activeVsInactive = $this->dashboardModel->getActiveVsInactive();
        $monthlyGrowth = $this->dashboardModel->getMonthlyGrowth();
        // ✅ Events & Announcements
            $eventsVsAnnouncements = $this->dashboardModel->getEventsVsAnnouncements();
    
            // ✅ Careers / Job Requests
            $jobRequests = $this->dashboardModel->getJobRequests();
        // ✅ Pass to view
        $content = __DIR__ . '/../views/admin/dashboard.php';
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }


    public function alumni() {
        $title = 'login';

        // ✅ Correct full path to the view file
        $content = __DIR__ . '/../views/admin/alumni.php';

        // ✅ Load layout
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }

public function analytics() {
    $title = 'Analytics';
    
    // ✅ Fetch existing data
    $totalUsers = $this->analyticsModel->getTotalUsers();
    $activeUsers = $this->analyticsModel->getActiveUsers();
    $newSignups = $this->analyticsModel->getNewSignups();
    $userGrowth = $this->analyticsModel->getUserGrowth();
    $activeVsInactive = $this->analyticsModel->getActiveVsInactive();
    $graduationYears = $this->analyticsModel->getGraduationYears();
    $employmentStatus = $this->analyticsModel->getEmploymentStatus();
    
    // ✅ NEW: Fetch employment by city and job titles
    $employmentByCity = $this->analyticsModel->getEmploymentByCity();
    $commonJobTitles = $this->analyticsModel->getCommonJobTitles();
    
    // ✅ Calculate changes (existing code)
    $previousMonth = $userGrowth[count($userGrowth) - 2]['total'] ?? 0;
    $currentMonth = $userGrowth[count($userGrowth) - 1]['total'] ?? 0;
    $totalChange = ($previousMonth > 0)
        ? round((($currentMonth - $previousMonth) / $previousMonth) * 100, 2)
        : 0;
    
    $previousActive = $activeVsInactive['inactive_users'] ?? 0;
    $currentActive = $activeVsInactive['active_users'] ?? 0;
    $activeChange = ($previousActive + $currentActive > 0)
        ? round(($currentActive / ($previousActive + $currentActive)) * 100, 2)
        : 0;
    
    $newChange = ($previousMonth > 0)
        ? round((($newSignups - ($previousMonth * 0.8)) / ($previousMonth * 0.8)) * 100, 2)
        : 0;
    
    // ✅ Pass all data including new analytics
    $analyticsData = compact(
        'totalUsers',
        'activeUsers',
        'newSignups',
        'userGrowth',
        'activeVsInactive',
        'graduationYears',
        'employmentStatus',
        'employmentByCity',      // ✅ NEW
        'commonJobTitles',        // ✅ NEW
        'totalChange',
        'activeChange',
        'newChange'
    );
    
    extract($analyticsData);
    $content = __DIR__ . '/../views/admin/analytics.php';
    include __DIR__ . '/../views/layouts/admin_layout.php';
}


public function admin_about_management()
{
    $title = 'About Management';
    $aboutModel = new aboutModel($this->pdo);

    // ============================
    // 🛑 Handle DELETE (AJAX)
    // ============================
    if (isset($_POST['action']) && $_POST['action'] === 'deleteOfficial') {
        $id = $_POST['id'] ?? null;

        header('Content-Type: application/json');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Missing ID']);
            exit;
        }

        try {
            $stmt = $this->pdo->prepare("DELETE FROM uap_executive_officials WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ============================
    // 1️⃣ Handle Add / Update (AJAX)
    // ============================
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
        header('Content-Type: application/json'); // for fetch()

        try {
            $id = $_POST['id'] ?? null;
            $first_name = trim($_POST['first_name']);
            $last_name = trim($_POST['last_name']);
            $middle_name = trim($_POST['middle_name'] ?? '');
            $suffix = trim($_POST['suffix'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $type = trim($_POST['Type']);
            $positions = trim($_POST['positions']);

            // Handle image upload
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $targetDir = realpath(__DIR__ . '/../../public/officials/');
                if (!$targetDir) {
                    $targetDir = __DIR__ . '/../../public/officials/';
                    mkdir($targetDir, 0777, true);
                }
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $targetDir . '/' . $imageName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    throw new Exception("Failed to upload image.");
                }

                $imagePath = 'officials/' . $imageName;
            }

            // ✅ UPDATE MODE
            if (!empty($id)) {
                $sql = "UPDATE uap_executive_officials 
                        SET first_name=?, last_name=?, middle_name=?, suffix=?, email=?, description=?, Type=?, positions=?";
                $params = [$first_name, $last_name, $middle_name, $suffix, $email, $description, $type, $positions];

                if ($imagePath) {
                    $sql .= ", image=?";
                    $params[] = $imagePath;
                }

                $sql .= " WHERE id=?";
                $params[] = $id;

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
            } 
            // ✅ INSERT MODE
            else {
                $stmt = $this->pdo->prepare("
                    INSERT INTO uap_executive_officials 
                    (first_name, last_name, middle_name, suffix, email, description, Type, positions, image)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $first_name, $last_name, $middle_name, $suffix,
                    $email, $description, $type, $positions, $imagePath
                ]);
            }

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
// 🟡 Add / Update Contact
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'saveContact') {
    header('Content-Type: application/json');

    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $directory = trim($_POST['directory']);

    try {
        if (empty($name) || empty($email) || empty($directory)) {
            throw new Exception('All fields are required.');
        }

        if ($id) {
            $aboutModel->updateContact($id, $name, $email, $directory);
        } else {
            $aboutModel->insertContact($name, $email, $directory);
        }

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// 🟥 Delete Contact
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'deleteContact') {
    header('Content-Type: application/json');

    $id = $_POST['id'] ?? null;
    try {
        if (!$id) throw new Exception('Missing ID.');
        $aboutModel->deleteContact($id);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// 📥 Fetch Contacts
$contacts = $aboutModel->getAllContacts();

    // ============================
    // 2️⃣ Fetch all officials
    // ============================
    $officials = $aboutModel->getAllOfficials();

    // ============================
    // 3️⃣ Load the view
    // ============================
    $content = __DIR__ . '/../views/admin/admin_about_management.php';
    include __DIR__ . '/../views/layouts/admin_layout.php';
}



public function community_management() {
    $title = 'Community Management';
    
    // ✅ Handle update request directly from this controller
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_event'])) {
        $id = $_POST['id'] ?? null;
        $titleInput = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $imagePath = null;

        // ✅ Handle image upload if a new one was selected
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../../public/uploads/events/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = '/uploads/events/' . $fileName;
            }
        }

        // ✅ Perform update via model
        $updated = $this->communityModel->updateEvent($id, $titleInput, $content, $type, $imagePath);

        // ✅ Feedback message
        if ($updated) {
            $_SESSION['success'] = "Event updated successfully!";
        } else {
            $_SESSION['error'] = "No changes made or update failed.";
        }

        // ✅ Redirect to prevent form resubmission
        header("Location: /alumni/public/?url=admin/community_management");
        exit;
    }
// ✅ Handle delete request directly from this controller
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_event'])) {
    $id = $_POST['id'] ?? null;

    if ($id) {
        $deleted = $this->communityModel->deleteEvent($id);
        if ($deleted) {
            $_SESSION['success'] = "Event deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete event.";
        }
    }

    header("Location: /alumni/public/?url=admin/community_management");
    exit;
}

// ✅ Handle add event request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $titleInput = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imagePath = null;

    // ✅ Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../../public/uploads/events/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = '/uploads/events/' . $fileName;
        }
    }

    // ✅ Insert new event
    $added = $this->communityModel->addEvent($titleInput, $description, $imagePath);

    if ($added) {
        $_SESSION['success'] = "Event added successfully!";
    } else {
        $_SESSION['error'] = "Failed to add event.";
    }

    header("Location: /alumni/public/?url=admin/community_management");
    exit;
}
// ✅ Handle add announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_announcement'])) {
    $titleInput = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $imagePath = null;

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../../public/uploads/announcements/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = '/uploads/announcements/' . $fileName;
        }
    }

    $added = $this->communityModel->addAnnouncement($titleInput, $content, $imagePath);
    $_SESSION[$added ? 'success' : 'error'] = $added ? "Announcement added successfully!" : "Failed to add announcement.";
    header("Location: /alumni/public/?url=admin/community_management");
    exit;
}

// ✅ Handle update announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_announcement'])) {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $imagePath = null;

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../../public/uploads/announcements/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = '/uploads/announcements/' . $fileName;
        }
    }

    $updated = $this->communityModel->updateAnnouncement($id, $title, $content, $imagePath);
    $_SESSION[$updated ? 'success' : 'error'] = $updated ? "Announcement updated successfully!" : "Failed to update announcement.";
    header("Location: /alumni/public/?url=admin/community_management");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_announcement'])) {
    $id = $_POST['id'] ?? null;
    if ($id) {
        $deleted = $this->communityModel->deleteAnnouncement($id);
        $_SESSION[$deleted ? 'success' : 'error'] =
            $deleted ? "Announcement deleted successfully!" : "Failed to delete announcement.";
    }
    header("Location: ?url=admin/community_management");
    exit;
}
// ✅ Handle job request actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Approve job
    if (isset($_POST['approve_job'])) {
        $id = $_POST['id'];
        $updated = $this->communityModel->updateJobStatus($id, 'approved');
        $_SESSION[$updated ? 'success' : 'error'] = $updated ? "Job approved successfully!" : "Failed to approve job.";
        header("Location: ?url=admin/community_management");
        exit;
    }

    // Reject job
    if (isset($_POST['reject_job'])) {
        $id = $_POST['id'];
        $updated = $this->communityModel->updateJobStatus($id, 'rejected');
        $_SESSION[$updated ? 'success' : 'error'] = $updated ? "Job rejected successfully!" : "Failed to reject job.";
        header("Location: ?url=admin/community_management");
        exit;
    }

    // Delete approved job
    if (isset($_POST['delete_job'])) {
        $id = $_POST['id'];
        $deleted = $this->communityModel->deleteJob($id);
        $_SESSION[$deleted ? 'success' : 'error'] = $deleted ? "Job deleted successfully!" : "Failed to delete job.";
        header("Location: ?url=admin/community_management");
        exit;
    }
}

// ✅ Handle AJAX request for alumni details
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_alumni') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $alumni = $this->communityModel->getAlumniById($id);
        header('Content-Type: application/json');
        echo json_encode($alumni);
        exit;
    }
}


$jobs = $this->communityModel->getJobRequests();
$events = $this->communityModel->getEvents();
$announcements = $this->communityModel->getAnnouncements();
$alumni = $this->communityModel->getApprovedAlumni(); // ✅ Add this line

$content = __DIR__ . '/../views/admin/community_management.php';
include __DIR__ . '/../views/layouts/admin_layout.php';

}

    public function ID_request()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // ✅ APPROVE REQUEST
                if (isset($_POST['approve'])) {
                    $id = $_POST['approve'];

                    // Approve the alumni account (set status to 'approved')
                    $this->alumniModel->approveAlumni($id);

                    // Get user details for email sending
                    $user = $this->idModel->getBasicUserById($id);

                    if ($user && !empty($user['email'])) {

                        // Generate verification link (guest/verify instead of user/verify)
                        $activation_link = BASE_URL . "/?url=guest/verify&email=" . urlencode($user['email']);
                        $first_name = htmlspecialchars($user['first_name']);
                        $last_name = htmlspecialchars($user['last_name']);

                        // Render email template
                        ob_start();
                        include __DIR__ . '/../views/email_templates/account_verified.php';
                        $emailBody = ob_get_clean();

                        try {
                            $config = include __DIR__ . '/../../config/email.php';
                            $mail = new PHPMailer(true);

                            // SMTP config
                            $mail->isSMTP();
                            $mail->Host       = $config['host'];
                            $mail->SMTPAuth   = true;
                            $mail->Username   = $config['username'];
                            $mail->Password   = $config['password'];
                            $mail->SMTPSecure = $config['smtp_secure'];
                            $mail->Port       = $config['port'];

                            // Sender and recipient
                            $mail->setFrom($config['from_email'], $config['from_name']);
                            $mail->addAddress($user['email'], "$first_name $last_name");

                            // Email body
                            $mail->isHTML(true);
                            $mail->Subject = "Your UCC Alumni Account Has Been Approved";
                            $mail->Body    = $emailBody;

                            if ($mail->send()) {
                                $_SESSION['success'] = "✅ Verification email sent successfully to {$user['email']}.";
                            } else {
                                $_SESSION['error'] = "❌ Mailer Error: " . $mail->ErrorInfo;
                            }

                        } catch (Exception $e) {
                            $_SESSION['error'] = "Email sending failed: " . $e->getMessage();
                        }

                    } else {
                        $_SESSION['error'] = "⚠️ User not found or missing email.";
                    }

                    header("Location: " . BASE_URL . "/?url=admin/id_request");
                    exit;
                }

                // ✅ DELETE REQUEST
                if (isset($_POST['delete'])) {
                    $id = $_POST['delete'];
                    $this->idModel->deleteRequest($id);
                    $_SESSION['success'] = "🗑️ ID request deleted successfully.";
                    header("Location: " . BASE_URL . "/?url=admin/id_request");
                    exit;
                }

            } catch (Exception $e) {
                $_SESSION['error'] = "Error processing ID request: " . $e->getMessage();
                header("Location: " . BASE_URL . "/?url=admin/id_request");
                exit;
            }
        }

        // ✅ NORMAL PAGE LOAD
        $title = 'ID Request';
        $requests = $this->idModel->getAllIDRequests();
        $content = __DIR__ . '/../views/admin/ID_request.php';
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }








    // --------------------
    // Admin Management
    // --------------------
    public function admin_management() {
        $title = 'Admin Management';

        $admins = $this->adminModel->getAdmins();

        // ✅ Correct full path to the view file
        $content = __DIR__ . '/../views/admin/admin_management.php';

        // ✅ Load layout
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }

    public function add_admin_ajax() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => '❌ Method not allowed']);
            exit;
        }

        $first_name = trim($_POST['first_name'] ?? '');
        $last_name  = trim($_POST['last_name'] ?? '');
        $email      = trim($_POST['email'] ?? '');

        $adminModel = new adminModel($this->pdo);

        try {
            // 1. Generate token
            $token = bin2hex(random_bytes(16));

            // 2. Insert admin
            $adminId = $adminModel->addAdmin($first_name, $last_name, $email, $token);

            // 3. Prepare email (won't break if it fails)
            $emailMessage = '';
            try {
                // Load config
                $config = include __DIR__ . '/../../config/email.php';

                // Activation link
                $activation_link = "http://localhost/alumni/public/?url=admin/activate&token=" . urlencode($token);

                // Load email template
                ob_start();
                include __DIR__ . '/../views/email_templates/admin_invitation.php';
                $body = ob_get_clean();

                $mail = new PHPMailer(true);

                // Enable SMTP debug (writes to log)
                $mail->SMTPDebug = 0;
                $mail->isSMTP();
                $mail->Host       = $config['host'];
                $mail->SMTPAuth   = true;
                $mail->Username   = $config['username'];
                $mail->Password   = $config['password'];
                $mail->SMTPSecure = $config['smtp_secure'];
                $mail->Port       = $config['port'];

                $mail->setFrom($config['from_email'], $config['from_name']);
                $mail->addAddress($email, "$first_name $last_name");
                $mail->isHTML(true);
                $mail->Subject = 'Admin Invitation - UCC Alumni Portal';
                $mail->Body    = $body;

                $mail->send();
                $emailMessage = ' Invitation email sent!';

            } catch (\PHPMailer\PHPMailer\Exception $e) {
                $emailMessage = ' ❌ PHPMailer failed: ' . $e->getMessage();
            } catch (\Exception $e) {
                $emailMessage = ' ❌ Unexpected email error: ' . $e->getMessage();
            }

            // 4. Return JSON success
            echo json_encode([
                'status' => 'success',
                'message' => 'Admin added successfully!' . $emailMessage,
                'admin' => [
                    'id' => $adminId,
                    'first_name' => $first_name,
                    'last_name'  => $last_name,
                    'email'      => $email
                ]
            ]);
            exit;

        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => '❌ Database error: ' . $e->getMessage()]);
            exit;
        } catch (\Exception $e) {
            echo json_encode(['status' => 'error', 'message' => '❌ Unexpected error: ' . $e->getMessage()]);
            exit;
        }
    }

    public function activate() {
        $token = $_GET['token'] ?? null;
        if (!$token) {
            echo "Invalid activation link.";
            exit;
        }

        $adminModel = new adminModel($this->pdo);
        $admin = $adminModel->getAdminByToken($token);

        if (!$admin) {
            echo "Invalid or expired activation link.";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            include __DIR__ . '/../views/admin/admin_activate_form.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = trim($_POST['password'] ?? '');
            $confirm  = trim($_POST['confirm_password'] ?? '');

            if (empty($password) || $password !== $confirm) {
                $error = "Passwords are required and must match.";
                include __DIR__ . '/../views/admin/admin_activate_form.php';
                exit;
            }

            try {
                $adminModel->activateAdmin($admin, $password);
                echo "Your account has been activated successfully! You can now log in.";
            } catch (PDOException $e) {
                echo "Error activating account: " . $e->getMessage();
            }

            exit;
        }
    }




    public function delete_admin() {
        $id = $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            $_SESSION['error'] = "❌ Invalid admin ID.";
            header("Location: ?url=admin/admin_management");
            exit;
        }

        // Optional: prevent self-deletion
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $id) {
            $_SESSION['error'] = "❌ You cannot delete your own account.";
            header("Location: ?url=admin/admin_management");
            exit;
        }

        try {
            $adminModel = new adminModel($this->pdo);
            $deleted = $adminModel->deleteAdminById($id);

            if ($deleted > 0) {
                $_SESSION['success'] = "Admin deleted successfully.";
            } else {
                $_SESSION['error'] = "Admin not found or already deleted.";
            }

        } catch (PDOException $e) {
            $_SESSION['error'] = "Failed to delete admin: " . $e->getMessage();
        }

        header("Location: ?url=admin/admin_management");
        exit;
    }





    public function support_request() {
        $title = 'Support';

        // ✅ Correct full path to the view file
        $content = __DIR__ . '/../views/admin/support_request.php';

        // ✅ Load layout
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }
    
    public function docRequest() {
        $documents = $this->model->getAllDocuments();
        $categories = $this->model->getCategories();
        
        require 'views/admin/doc_request.php';
    }

    public function addDocument() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'category' => $_POST['category'],
                'steps' => $_POST['steps'],
                'status' => $_POST['status'] ?? 'active'
            ];

            $result = $this->model->addDocument($data);
            
            if ($result) {
                $_SESSION['message'] = 'Document added successfully!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Error adding document!';
                $_SESSION['message_type'] = 'error';
            }
            
            header('Location: /admin/doc-request');
            exit;
        }
    }

    public function updateDocument() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $data = [
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'category' => $_POST['category'],
                'steps' => $_POST['steps'],
                'status' => $_POST['status']
            ];

            $result = $this->model->updateDocument($id, $data);
            
            if ($result) {
                $_SESSION['message'] = 'Document updated successfully!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Error updating document!';
                $_SESSION['message_type'] = 'error';
            }
            
            header('Location: /admin/doc-request');
            exit;
        }
    }

    public function deleteDocument() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $result = $this->model->deleteDocument($id);
            
            if ($result) {
                $_SESSION['message'] = 'Document deleted successfully!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Error deleting document!';
                $_SESSION['message_type'] = 'error';
            }
            
            header('Location: /admin/doc-request');
            exit;
        }
    }

    public function getDocument() {
        $id = $_GET['id'] ?? 0;
        $document = $this->model->getDocumentById($id);
        
        if ($document) {
            echo json_encode([
                'success' => true,
                'document' => $document
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }
    }

    // ============================
    // Partner Management Methods
    // ============================

    /**
     * Display all partners with filtering
     */
    public function partners() {
        $title = 'Partner Management';
        
        // Get filter parameters
        $statusFilter = $_GET['status'] ?? null;
        $searchTerm = $_GET['search'] ?? null;
        
        // Get partners based on filters
        if ($searchTerm) {
            $partners = $this->partnerModel->searchPartners($searchTerm);
        } elseif ($statusFilter) {
            $partners = $this->partnerModel->getAllPartners($statusFilter);
        } else {
            $partners = $this->partnerModel->getAllPartners();
        }
        
        // Load view
        $content = __DIR__ . '/../views/admin/partners.php';
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }

    /**
     * Approve a partner application
     */
    public function approvePartner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        $partnerId = $_POST['partner_id'] ?? null;
        $notes = $_POST['notes'] ?? '';

        if (!$partnerId) {
            $_SESSION['error'] = 'Invalid partner ID';
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        try {
            $adminId = SessionHelper::getUserId();
            
            // Update partner status to approved
            $result = $this->partnerModel->updatePartnerStatus($partnerId, 'approved', $adminId);
            
            if ($result) {
                $_SESSION['success'] = 'Partner approved successfully! Credentials have been sent via email.';
            } else {
                $_SESSION['error'] = 'Failed to approve partner';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error approving partner: ' . $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/?url=admin/partners');
        exit;
    }

    /**
     * Reject a partner application
     */
    public function rejectPartner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        $partnerId = $_POST['partner_id'] ?? null;
        $reason = $_POST['rejection_reason'] ?? 'Application did not meet our partnership criteria';

        if (!$partnerId) {
            $_SESSION['error'] = 'Invalid partner ID';
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        try {
            $adminId = SessionHelper::getUserId();
            
            // Update partner status to rejected
            $result = $this->partnerModel->updatePartnerStatus($partnerId, 'rejected', $adminId);
            
            if ($result) {
                // Send rejection email with reason
                $this->partnerModel->sendRejectionEmail($partnerId, $reason);
                $_SESSION['success'] = 'Partner application rejected. Notification email sent.';
            } else {
                $_SESSION['error'] = 'Failed to reject partner';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error rejecting partner: ' . $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/?url=admin/partners');
        exit;
    }

    /**
     * Suspend a partner
     */
    public function suspendPartner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        $partnerId = $_POST['partner_id'] ?? null;

        if (!$partnerId) {
            $_SESSION['error'] = 'Invalid partner ID';
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        try {
            $adminId = SessionHelper::getUserId();
            
            // Update partner status to suspended
            $result = $this->partnerModel->updatePartnerStatus($partnerId, 'suspended', $adminId);
            
            if ($result) {
                // Deactivate all partner's jobs
                $jobs = $this->partnerJobModel->getJobsByPartnerId($partnerId);
                foreach ($jobs as $job) {
                    if ($job['status'] === 'active') {
                        $this->partnerJobModel->deactivateJob($job['id'], $partnerId);
                    }
                }
                
                $_SESSION['success'] = 'Partner suspended successfully. All active jobs have been deactivated.';
            } else {
                $_SESSION['error'] = 'Failed to suspend partner';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error suspending partner: ' . $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/?url=admin/partners');
        exit;
    }

    /**
     * Reactivate a suspended partner
     */
    public function reactivatePartner() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        $partnerId = $_POST['partner_id'] ?? null;

        if (!$partnerId) {
            $_SESSION['error'] = 'Invalid partner ID';
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        try {
            $adminId = SessionHelper::getUserId();
            
            // Update partner status to approved
            $result = $this->partnerModel->updatePartnerStatus($partnerId, 'approved', $adminId);
            
            if ($result) {
                $_SESSION['success'] = 'Partner reactivated successfully.';
            } else {
                $_SESSION['error'] = 'Failed to reactivate partner';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error reactivating partner: ' . $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/?url=admin/partners');
        exit;
    }

    /**
     * View partner details
     */
    public function partnerDetails() {
        $title = 'Partner Details';
        
        $partnerId = $_GET['id'] ?? null;
        
        if (!$partnerId) {
            $_SESSION['error'] = 'Invalid partner ID';
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        // Get partner information
        $partner = $this->partnerModel->getPartnerById($partnerId);
        
        if (!$partner) {
            $_SESSION['error'] = 'Partner not found';
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        // Get partner's jobs
        $jobs = $this->partnerJobModel->getJobsByPartnerId($partnerId);
        
        // Get partner statistics
        $statistics = $this->partnerModel->getPartnerStatistics($partnerId);
        
        // Get quota information
        $quotaInfo = $this->partnerModel->getQuotaInfo($partnerId);
        
        // Get activity log
        $activityLog = $this->partnerModel->getActivityLog($partnerId, 20);
        
        // Load view
        $content = __DIR__ . '/../views/admin/partner_details.php';
        include __DIR__ . '/../views/layouts/admin_layout.php';
    }

    /**
     * Adjust partner quota
     */
    public function adjustQuota() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=admin/partners');
            exit;
        }

        $partnerId = $_POST['partner_id'] ?? null;
        $newQuota = $_POST['new_quota'] ?? null;

        if (!$partnerId || !is_numeric($newQuota) || $newQuota < 0) {
            $_SESSION['error'] = 'Invalid partner ID or quota value';
            header('Location: ' . BASE_URL . '/?url=admin/partnerDetails&id=' . $partnerId);
            exit;
        }

        try {
            $result = $this->partnerModel->adjustQuotaLimit($partnerId, (int)$newQuota);
            
            if ($result) {
                $_SESSION['success'] = "Partner quota adjusted to {$newQuota} jobs per month.";
            } else {
                $_SESSION['error'] = 'Failed to adjust quota';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error adjusting quota: ' . $e->getMessage();
        }

        header('Location: ' . BASE_URL . '/?url=admin/partnerDetails&id=' . $partnerId);
        exit;
    }

    /**
     * AJAX endpoint to get partner details for approval modal
     */
    public function getPartnerDetails() {
        header('Content-Type: application/json');
        
        $partnerId = $_GET['id'] ?? null;
        
        if (!$partnerId) {
            echo json_encode(['success' => false, 'message' => 'Invalid partner ID']);
            exit;
        }

        try {
            $partner = $this->partnerModel->getPartnerById($partnerId);
            
            if ($partner) {
                echo json_encode(['success' => true, 'partner' => $partner]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Partner not found']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        
        exit;
    }

}