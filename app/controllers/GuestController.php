<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/../models/guest/welcomeModel.php';
require_once __DIR__ . '/../models/guest/authModel.php';
require_once __DIR__ . '/../models/guest/eventsModel.php';
require_once __DIR__ . '/../models/guest/announcementsModel.php';
require_once __DIR__ . '/../models/guest/contactusModel.php';
require_once __DIR__ . '/../models/guest/aboutus_headsModel.php';
require_once __DIR__ . '/../models/guest/careersModel.php';
require_once __DIR__ . '/../models/partner/PartnerModel.php';
require_once __DIR__ . '/../models/partner/PartnerJobModel.php';

class GuestController {
    protected $pdo;
    protected $welcomeModel;
    protected $authModel;
    protected $eventsModel;
    protected $announcementsModel;
    protected $contactusModel;
    protected $aboutus_headsModel;
    protected $careersModel;
    protected $partnerModel;
    protected $partnerJobModel;

    public function __construct($pdo) {
        SessionHelper::startSession();
        $this->pdo = $pdo;
        $this->welcomeModel = new welcomeModel($pdo);
        $this->authModel = new authModel($pdo);
        $this->eventsModel = new eventsModel($pdo);
        $this->announcementsModel = new announcementsModel($pdo);
        $this->contactusModel = new contactusModel($pdo);
        $this->aboutus_headsModel = new aboutus_headsModel($pdo);
        $this->careersModel = new careersModel($pdo);
        $this->partnerModel = new PartnerModel($pdo);
        $this->partnerJobModel = new PartnerJobModel($pdo);
    }

    /**
     * Check if guest access is allowed (user must NOT be logged in)
     */
    protected function requireGuestAccess() {
        return SessionHelper::checkGuestAccess();
    }

    public function careers() {
        // Allow both guests and logged-in users to access careers
        $title = 'UCC Careers';
        $success = $error = '';

        // Get filter parameters
        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'employment_type' => $_GET['employment_type'] ?? '',
            'location' => trim($_GET['location'] ?? ''),
            'industry' => $_GET['industry'] ?? ''
        ];

        // Pagination
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 9; // Jobs per page
        $offset = ($page - 1) * $limit;

        // Get jobs based on filters
        if (!empty(array_filter($filters))) {
            $jobs = $this->partnerJobModel->searchJobs($filters, $limit, $offset);
        } else {
            $jobs = $this->partnerJobModel->getActiveJobs($limit, $offset);
        }

        // Get total count for pagination
        $totalJobs = $this->partnerJobModel->countActiveJobs();
        $totalPages = ceil($totalJobs / $limit);

        // Handle old career request form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'company_name'          => trim($_POST['company_name'] ?? ''),
                'company_email_address' => trim($_POST['company_email'] ?? ''),
                'contact_number'        => trim($_POST['contact_number'] ?? ''),
                'contact_person'        => trim($_POST['contact_person'] ?? ''),
                'company_type'          => $_POST['company_type'] ?? '',
                'field_industry'        => $_POST['field_industry'] ?? '',
                'message'               => trim($_POST['message'] ?? '')
            ];

            $validationErrors = $this->validateCareerData($data);

            if (!empty($validationErrors)) {
                $error = implode('<br>', $validationErrors);
            } else {
                try {
                    if ($this->careersModel->insertCareerRequest($data)) {
                        $success = "✅ Your request has been submitted successfully! Please wait for approval.";
                        $_POST = [];
                    } else {
                        $error = "There was an error submitting your request. Please try again.";
                    }
                } catch (Exception $e) {
                    $error = "Database error: Please try again later.";
                    error_log("Career submission error: " . $e->getMessage());
                }
            }
        }

        $content = __DIR__ . '/../views/guest/careers.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    /**
     * Display job details page
     */
    public function jobDetails() {
        // Get job ID from URL
        $jobId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($jobId === 0) {
            header('Location: ' . BASE_URL . '/?url=guest/careers');
            exit;
        }

        // Get job with partner info
        $job = $this->partnerJobModel->getJobWithPartnerInfo($jobId);

        if (!$job) {
            $_SESSION['error'] = 'Job not found or no longer available.';
            header('Location: ' . BASE_URL . '/?url=guest/careers');
            exit;
        }

        // Increment view count
        $this->partnerJobModel->incrementViewCount($jobId);

        $title = $job['job_title'] . ' - ' . $job['company_name'];
        $content = __DIR__ . '/../views/guest/job_details.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    private function validateCareerData($data) {
        $errors = [];

        if (empty($data['company_name'])) {
            $errors[] = "Company name is required.";
        }

        if (empty($data['company_email_address'])) {
            $errors[] = "Company email is required.";
        } elseif (!filter_var($data['company_email_address'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if (empty($data['contact_number'])) {
            $errors[] = "Contact number is required.";
        }

        if (empty($data['contact_person'])) {
            $errors[] = "Contact person is required.";
        }

        if (empty($data['company_type']) || $data['company_type'] === 'Select Company Type') {
            $errors[] = "Please select a company type.";
        }

        if (empty($data['field_industry']) || $data['field_industry'] === 'Select Company Field Industry') {
            $errors[] = "Please select a field industry.";
        }

        return $errors;
    }
    
    public function index() {
        $title = 'Welcome';
        $announcements = $this->welcomeModel->getLatestAnnouncements();
        $events = $this->welcomeModel->getEvents();
        $content = __DIR__ . '/../views/guest/welcome.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function welcome() {
        $title = 'Welcome';
        $announcements = $this->welcomeModel->getLatestAnnouncements();
        $events = $this->welcomeModel->getEvents();
        $content = __DIR__ . '/../views/guest/welcome.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function announcements() {
        // Allow both guests and logged-in users to access announcements
        $limit = 3;
        $page = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
        $offset = ($page - 1) * $limit;

        $announcements = $this->announcementsModel->getPaginatedAnnouncements($limit, $offset);
        $totalAnnouncements = $this->announcementsModel->countAnnouncements();
        $totalPages = ceil($totalAnnouncements / $limit);
        $latestPosts = $this->announcementsModel->getLatestPosts();

        $title = 'Announcements';
        $content = __DIR__ . '/../views/guest/announcements.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function about() {
        $title = 'Welcome';
        $content = __DIR__ . '/../views/guest/about.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function aboutus_heads() {
        // Allow both guests and logged-in users to access about us
        $president = $this->aboutus_headsModel->getPresident();
        $officials = $this->aboutus_headsModel->getOfficials();

        if ($president) {
            $president['image'] = !empty($president['image'])
                ? BASE_URL . 'officials/' . htmlspecialchars($president['image'])
                : BASE_URL . 'officials/default_avatar.jpg';
        }

        foreach ($officials as $key => $official) {
            $officials[$key]['image'] = !empty($official['image'])
                ? BASE_URL . 'officials/' . htmlspecialchars($official['image'])
                : BASE_URL . 'officials/default_avatar.jpg';
        }

        $title = 'University Officials';
        $content = __DIR__ . '/../views/guest/aboutus_heads.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function contactus() {
        // Allow both guests and logged-in users to access contact us
        $colleges = $this->contactusModel->getContactsByDirectory('college');
        $offices  = $this->contactusModel->getContactsByDirectory('office');

        $title = 'Contact Us';
        $content = __DIR__ . '/../views/guest/contactus.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function aboutusheads() {
        $title = 'About Us - University Heads';
        $content = __DIR__ . '/../views/guest/aboutus_heads.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function events() {
        // Allow both guests and logged-in users to access events
        $events = $this->eventsModel->getAllEvents();
        $title = "Events";
        $showFooter = true;
        $content = __DIR__ . '/../views/guest/events.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    protected function debugLog($message) {
        file_put_contents(__DIR__ . '/auth_debug.log', date('Y-m-d H:i:s') . " - $message\n", FILE_APPEND);
    }

    public function login() {
        // Restrict access to guest only (show logout confirmation if logged in)
        if (!$this->requireGuestAccess()) {
            return;
        }
        
        $title = "Login";
        $showFooter = false;
        $content = __DIR__ . '/../views/guest/login.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    public function login_ajax() {
        // Restrict access to guest only for login AJAX
        if (SessionHelper::isLoggedIn()) {
            $role = SessionHelper::getUserRole();
            $dashboardUrl = 'user/home';
            if ($role === 'superadmin') {
                $dashboardUrl = 'superadmin/dashboard';
            } elseif ($role === 'admin') {
                $dashboardUrl = 'admin/dashboard';
            }
            
            echo json_encode([
                'success' => false,
                'message' => 'You are already logged in. Please logout first to login again.',
                'redirect' => BASE_URL . '/?url=' . $dashboardUrl
            ]);
            exit;
        }

        header('Content-Type: application/json');

        $debug = [
            'raw_post' => $_POST,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        $this->debugLog("LOGIN AJAX: " . json_encode($debug));

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $error = '';

        $user = $this->authModel->login($email, $password, $error);

        if ($user) {
            // Block partners from logging in through main login
            if (isset($user['role']) && $user['role'] === 'partner') {
                $response = [
                    'success' => false,
                    'message' => '❌ Partners should use the Partner Login page. <a href="' . BASE_URL . '/?url=guest/partnerLogin" style="color: #FF7F00;">Click here</a>',
                    'debug' => $debug
                ];
                echo json_encode($response);
                exit;
            }

            // Set session using SessionHelper
            SessionHelper::setUserSession($user);
            
            // Determine redirect based on role hierarchy
            if ($user['role'] === 'superadmin') {
                $redirect = BASE_URL . '/?url=superadmin/dashboard';
            } elseif ($user['role'] === 'admin') {
                $redirect = BASE_URL . '/?url=admin/dashboard';
            } else {
                // Alumni
                $redirect = BASE_URL . '/?url=user/home';
            }

            $response = [
                'success' => true,
                'message' => 'Welcome, ' . $user['first_name'],
                'redirect' => $redirect,
                'debug' => $debug
            ];
        } else {
            $response = [
                'success' => false,
                'message' => $error,
                'debug' => $debug
            ];
        }

        echo json_encode($response);
        exit;
    }

    public function register_ajax() {
        // Restrict access to guest only for register AJAX
        if (SessionHelper::isLoggedIn()) {
            echo json_encode([
                'success' => false,
                'message' => 'You are already logged in. Please logout first to register a new account.',
                'redirect' => BASE_URL . '/?url=' . (SessionHelper::getUserRole() === 'admin' ? 'admin/dashboard' : 'user/home')
            ]);
            exit;
        }

        if (ob_get_level()) ob_clean();
        header('Content-Type: application/json');

        $debug = [
            'raw_post' => $_POST,
            'raw_files' => $_FILES,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        $this->debugLog("REGISTER AJAX: " . json_encode($debug));

        try {
            $data = array_merge($_POST, $_FILES);
            $result = $this->authModel->registerUser($data);
            $result['debug'] = $debug;

            echo json_encode($result);
            exit;

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Server error: '.$e->getMessage(),
                'debug' => $debug
            ]);
            exit;
        }
    }

    /**
     * Activation page - guest only
     */
    public function activate() {
        if (!$this->requireGuestAccess()) {
            return;
        }
        
        $title = 'Activate Account';
        $content = __DIR__ . '/../views/guest/activate.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    /**
     * Registration page - guest only
     */
    public function register() {
        if (!$this->requireGuestAccess()) {
            return;
        }
        
        $title = 'Register';
        $content = __DIR__ . '/../views/guest/register.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    // =============================================
    // PARTNER APPLICATION METHODS
    // =============================================

    /**
     * Display partner application form
     */
    public function applyPartner() {
        // Allow both guests and logged-in users to apply as partner
        $title = 'Apply as Partner';
        $content = __DIR__ . '/../views/guest/apply_partner.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    /**
     * Handle partner application submission
     */
    public function submitPartnerApplication() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=guest/applyPartner');
            exit;
        }

        try {
            // Collect form data
            $data = [
                'company_name' => trim($_POST['company_name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'contact_person' => trim($_POST['contact_person'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'company_type' => $_POST['company_type'] ?? '',
                'industry' => $_POST['industry'] ?? '',
                'website' => trim($_POST['website'] ?? ''),
                'company_description' => trim($_POST['company_description'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'message' => trim($_POST['message'] ?? '')
            ];

            // Validate required fields
            $validationErrors = $this->validatePartnerApplication($data);

            if (!empty($validationErrors)) {
                $_SESSION['error'] = implode('<br>', $validationErrors);
                header('Location: ' . BASE_URL . '/?url=guest/applyPartner');
                exit;
            }

            // Check for duplicate email
            $existingPartner = $this->partnerModel->getPartnerByEmail($data['email']);
            if ($existingPartner) {
                $_SESSION['error'] = 'A partner application with this email already exists. Please use a different email or contact support.';
                header('Location: ' . BASE_URL . '/?url=guest/applyPartner');
                exit;
            }

            // Register partner
            $result = $this->partnerModel->registerPartner($data);

            if ($result['success']) {
                // Send confirmation email
                $this->partnerModel->sendActivationEmail($result['partner_id'], 'confirmation');

                $_SESSION['success'] = '✅ Thank you for your application! We have received your partnership request and will review it within 3-5 business days. You will receive a confirmation email shortly.';
                
                // Clear form data
                unset($_POST);
                
                header('Location: ' . BASE_URL . '/?url=guest/applyPartner');
                exit;
            } else {
                $_SESSION['error'] = $result['message'] ?? 'Failed to submit application. Please try again.';
                header('Location: ' . BASE_URL . '/?url=guest/applyPartner');
                exit;
            }

        } catch (Exception $e) {
            error_log("Partner application error: " . $e->getMessage());
            $_SESSION['error'] = 'An error occurred while processing your application. Please try again later.';
            header('Location: ' . BASE_URL . '/?url=guest/applyPartner');
            exit;
        }
    }

    /**
     * Validate partner application data
     */
    private function validatePartnerApplication($data) {
        $errors = [];

        // Required fields validation
        if (empty($data['company_name'])) {
            $errors[] = "Company name is required.";
        } elseif (strlen($data['company_name']) > 255) {
            $errors[] = "Company name must be less than 255 characters.";
        }

        if (empty($data['email'])) {
            $errors[] = "Email address is required.";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if (empty($data['contact_person'])) {
            $errors[] = "Contact person name is required.";
        }

        if (empty($data['phone'])) {
            $errors[] = "Phone number is required.";
        } elseif (!preg_match('/^[\d\s\-\+\(\)]+$/', $data['phone'])) {
            $errors[] = "Please enter a valid phone number.";
        }

        if (empty($data['company_type'])) {
            $errors[] = "Please select a company type.";
        }

        if (empty($data['industry'])) {
            $errors[] = "Please select an industry.";
        }

        // Optional field validation
        if (!empty($data['website'])) {
            if (!filter_var($data['website'], FILTER_VALIDATE_URL)) {
                $errors[] = "Please enter a valid website URL.";
            }
        }

        if (!empty($data['company_description']) && strlen($data['company_description']) > 1000) {
            $errors[] = "Company description must be less than 1000 characters.";
        }

        // Terms acceptance
        if (!isset($_POST['terms']) || $_POST['terms'] !== 'on') {
            $errors[] = "You must agree to the terms and conditions.";
        }

        return $errors;
    }

    // =============================================
    // PARTNER LOGIN METHODS
    // =============================================

    /**
     * Display partner login page
     */
    public function partnerLogin() {
        // Restrict access to guest only
        if (!$this->requireGuestAccess()) {
            return;
        }
        
        $title = "Partner Login";
        $showFooter = false;
        $content = __DIR__ . '/../views/guest/partner_login.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }

    /**
     * Handle partner login submission
     */
    public function partnerLoginSubmit() {
        // Restrict access to guest only
        if (SessionHelper::isLoggedIn()) {
            $_SESSION['error'] = 'You are already logged in.';
            header('Location: ' . BASE_URL . '/?url=partner/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/?url=guest/partnerLogin');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = '';

        // Validate inputs
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all fields.';
            header('Location: ' . BASE_URL . '/?url=guest/partnerLogin');
            exit;
        }

        // Try to authenticate partner only
        $partner = $this->partnerModel->authenticatePartner($email, $password);

        if ($partner) {
            // Set session for partner
            SessionHelper::startSession();
            $_SESSION['user_id'] = $partner['id'];
            $_SESSION['partner_id'] = $partner['id'];
            $_SESSION['email'] = $partner['email'];
            $_SESSION['first_name'] = $partner['company_name'];
            $_SESSION['last_name'] = $partner['contact_person'];
            $_SESSION['role'] = 'partner';
            $_SESSION['logged_in'] = true;

            // Redirect to partner dashboard
            header('Location: ' . BASE_URL . '/?url=partner/dashboard');
            exit;
        } else {
            $_SESSION['error'] = '❌ Invalid email or password. Please make sure your partner account is approved.';
            header('Location: ' . BASE_URL . '/?url=guest/partnerLogin');
            exit;
        }
    }

    // =============================================
    // ALUMNI VERIFICATION METHODS
    // =============================================

    /**
     * Alumni account verification - set password after admin approval
     */
    public function verify() {
        $email = $_GET['email'] ?? null;
        $error = '';

        if (!$email) {
            $error = "Invalid or missing email link.";
            $title = 'Verify Your Account';
            $content = __DIR__ . '/../views/guest/verify_form.php';
            include __DIR__ . '/../views/layouts/guest_layout.php';
            return;
        }

        $user = $this->authModel->getUserByEmail($email);

        if (!$user) {
            $error = "User not found.";
            $title = 'Verify Your Account';
            $content = __DIR__ . '/../views/guest/verify_form.php';
            include __DIR__ . '/../views/layouts/guest_layout.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if ($password !== $confirm_password) {
                $error = "Passwords do not match.";
            } elseif (strlen($password) < 6) {
                $error = "Password must be at least 6 characters.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $this->authModel->activateAccount($email, $hashedPassword);

                $_SESSION['success'] = "Account activated successfully. You can now log in.";
                header("Location: " . BASE_URL . "/?url=guest/login");
                exit;
            }
        }

        $title = 'Verify Your Account';
        $content = __DIR__ . '/../views/guest/verify_form.php';
        include __DIR__ . '/../views/layouts/guest_layout.php';
    }
}