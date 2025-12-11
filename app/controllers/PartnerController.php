<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/../models/partner/PartnerModel.php';
require_once __DIR__ . '/../models/partner/PartnerJobModel.php';

class PartnerController {
    protected $pdo;
    protected $partnerModel;
    protected $partnerJobModel;
    protected $partnerId;

    public function __construct($pdo) {
        SessionHelper::startSession();
        
        // Check if partner is logged in
        if (!SessionHelper::isLoggedIn() || SessionHelper::getUserRole() !== 'partner') {
            $_SESSION['error'] = 'Please login as a partner to access this page.';
            header("Location: " . BASE_URL . "/?url=guest/login");
            exit();
        }

        $this->pdo = $pdo;
        $this->partnerModel = new PartnerModel($pdo);
        $this->partnerJobModel = new PartnerJobModel($pdo);
        
        // Get partner ID from session
        $this->partnerId = SessionHelper::getUserId();
        
        // Verify partner exists and is approved
        $partner = $this->partnerModel->getPartnerById($this->partnerId);
        if (!$partner || $partner['status'] !== 'approved') {
            $_SESSION['error'] = 'Your partner account is not approved yet.';
            SessionHelper::destroySession();
            header("Location: " . BASE_URL . "/?url=guest/login");
            exit();
        }
    }

    /**
     * Partner dashboard
     */
    public function dashboard() {
        $title = 'Partner Dashboard';
        
        // Get partner info
        $partner = $this->partnerModel->getPartnerById($this->partnerId);
        
        // Get quota info
        $quotaInfo = $this->partnerModel->getQuotaInfo($this->partnerId);
        
        // Get job statistics
        $jobStats = $this->partnerJobModel->getPartnerJobStats($this->partnerId);
        
        $content = __DIR__ . '/../views/partner/dashboard.php';
        include __DIR__ . '/../views/layouts/partner_layout.php';
    }

    /**
     * View all partner jobs
     */
    public function jobs() {
        $title = 'My Job Postings';
        
        // Get partner info
        $partner = $this->partnerModel->getPartnerById($this->partnerId);
        
        // Get all jobs
        $jobs = $this->partnerJobModel->getJobsByPartnerId($this->partnerId);
        
        // Get quota info
        $quotaInfo = $this->partnerModel->getQuotaInfo($this->partnerId);
        
        $content = __DIR__ . '/../views/partner/jobs.php';
        include __DIR__ . '/../views/layouts/partner_layout.php';
    }

    /**
     * Add new job form
     */
    public function addJob() {
        $title = 'Post New Job';
        
        // Get partner info
        $partner = $this->partnerModel->getPartnerById($this->partnerId);
        
        // Get quota info
        $quotaInfo = $this->partnerModel->getQuotaInfo($this->partnerId);
        
        // Check if can post
        if (!$quotaInfo['can_post']) {
            $_SESSION['error'] = 'You have reached your monthly job posting limit. Quota resets on ' . $quotaInfo['next_reset'];
            header("Location: " . BASE_URL . "/?url=partner/jobs");
            exit();
        }
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAddJob();
            return;
        }
        
        $content = __DIR__ . '/../views/partner/job_form.php';
        include __DIR__ . '/../views/layouts/partner_layout.php';
    }

    /**
     * Handle add job form submission
     */
    private function handleAddJob() {
        try {
            // Validate input
            $data = [
                'job_title' => trim($_POST['job_title'] ?? ''),
                'job_description' => trim($_POST['job_description'] ?? ''),
                'requirements' => trim($_POST['requirements'] ?? ''),
                'salary_range' => trim($_POST['salary_range'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'employment_type' => $_POST['employment_type'] ?? '',
                'expiry_date' => $_POST['expiry_date'] ?? null
            ];

            // Validate required fields
            $errors = [];
            if (empty($data['job_title'])) {
                $errors[] = 'Job title is required';
            }
            if (empty($data['job_description'])) {
                $errors[] = 'Job description is required';
            }
            if (empty($data['location'])) {
                $errors[] = 'Location is required';
            }
            if (empty($data['employment_type'])) {
                $errors[] = 'Employment type is required';
            }

            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                header("Location: " . BASE_URL . "/?url=partner/addJob");
                exit();
            }

            // Create job
            $result = $this->partnerJobModel->createJob($this->partnerId, $data);

            if ($result['success']) {
                $_SESSION['success'] = '✅ Job posted successfully!';
                header("Location: " . BASE_URL . "/?url=partner/jobs");
            } else {
                $_SESSION['error'] = $result['message'];
                header("Location: " . BASE_URL . "/?url=partner/addJob");
            }
            exit();

        } catch (Exception $e) {
            error_log("Add job error: " . $e->getMessage());
            $_SESSION['error'] = 'An error occurred while posting the job.';
            header("Location: " . BASE_URL . "/?url=partner/addJob");
            exit();
        }
    }

    /**
     * Edit job form
     */
    public function editJob() {
        $jobId = $_GET['id'] ?? 0;
        
        if (!$jobId) {
            $_SESSION['error'] = 'Invalid job ID';
            header("Location: " . BASE_URL . "/?url=partner/jobs");
            exit();
        }

        // Get job
        $job = $this->partnerJobModel->getJobById($jobId);
        
        // Verify job belongs to partner
        if (!$job || $job['partner_id'] != $this->partnerId) {
            $_SESSION['error'] = 'Job not found or access denied';
            header("Location: " . BASE_URL . "/?url=partner/jobs");
            exit();
        }

        $title = 'Edit Job';
        
        // Get partner info
        $partner = $this->partnerModel->getPartnerById($this->partnerId);
        
        // Get quota info
        $quotaInfo = $this->partnerModel->getQuotaInfo($this->partnerId);
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleEditJob($jobId);
            return;
        }
        
        $content = __DIR__ . '/../views/partner/job_form.php';
        include __DIR__ . '/../views/layouts/partner_layout.php';
    }

    /**
     * Handle edit job form submission
     */
    private function handleEditJob($jobId) {
        try {
            // Validate input
            $data = [
                'job_title' => trim($_POST['job_title'] ?? ''),
                'job_description' => trim($_POST['job_description'] ?? ''),
                'requirements' => trim($_POST['requirements'] ?? ''),
                'salary_range' => trim($_POST['salary_range'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'employment_type' => $_POST['employment_type'] ?? '',
                'expiry_date' => $_POST['expiry_date'] ?? null
            ];

            // Validate required fields
            $errors = [];
            if (empty($data['job_title'])) {
                $errors[] = 'Job title is required';
            }
            if (empty($data['job_description'])) {
                $errors[] = 'Job description is required';
            }
            if (empty($data['location'])) {
                $errors[] = 'Location is required';
            }
            if (empty($data['employment_type'])) {
                $errors[] = 'Employment type is required';
            }

            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                header("Location: " . BASE_URL . "/?url=partner/editJob&id=" . $jobId);
                exit();
            }

            // Update job
            $success = $this->partnerJobModel->updateJob($jobId, $this->partnerId, $data);

            if ($success) {
                $_SESSION['success'] = '✅ Job updated successfully!';
                header("Location: " . BASE_URL . "/?url=partner/jobs");
            } else {
                $_SESSION['error'] = 'Failed to update job';
                header("Location: " . BASE_URL . "/?url=partner/editJob&id=" . $jobId);
            }
            exit();

        } catch (Exception $e) {
            error_log("Edit job error: " . $e->getMessage());
            $_SESSION['error'] = 'An error occurred while updating the job.';
            header("Location: " . BASE_URL . "/?url=partner/editJob&id=" . $jobId);
            exit();
        }
    }

    /**
     * Deactivate/Activate job
     */
    public function toggleJobStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/?url=partner/jobs");
            exit();
        }

        $jobId = $_POST['job_id'] ?? 0;
        $action = $_POST['action'] ?? '';

        if (!$jobId || !in_array($action, ['deactivate', 'activate'])) {
            $_SESSION['error'] = 'Invalid request';
            header("Location: " . BASE_URL . "/?url=partner/jobs");
            exit();
        }

        try {
            if ($action === 'deactivate') {
                $success = $this->partnerJobModel->deactivateJob($jobId, $this->partnerId);
                $message = 'Job deactivated successfully';
            } else {
                $success = $this->partnerJobModel->activateJob($jobId, $this->partnerId);
                $message = 'Job activated successfully';
            }

            if ($success) {
                $_SESSION['success'] = '✅ ' . $message;
            } else {
                $_SESSION['error'] = 'Failed to update job status';
            }

        } catch (Exception $e) {
            error_log("Toggle job status error: " . $e->getMessage());
            $_SESSION['error'] = 'An error occurred';
        }

        header("Location: " . BASE_URL . "/?url=partner/jobs");
        exit();
    }

    /**
     * Partner profile page
     */
    public function profile() {
        $title = 'Company Profile';
        
        // Get partner info
        $partner = $this->partnerModel->getPartnerById($this->partnerId);
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleUpdateProfile();
            return;
        }
        
        $content = __DIR__ . '/../views/partner/profile.php';
        include __DIR__ . '/../views/layouts/partner_layout.php';
    }

    /**
     * Handle profile update
     */
    private function handleUpdateProfile() {
        try {
            $data = [
                'company_name' => trim($_POST['company_name'] ?? ''),
                'contact_person' => trim($_POST['contact_person'] ?? ''),
                'contact_number' => trim($_POST['contact_number'] ?? ''),
                'company_type' => $_POST['company_type'] ?? '',
                'industry' => $_POST['industry'] ?? '',
                'company_description' => trim($_POST['company_description'] ?? ''),
                'website' => trim($_POST['website'] ?? ''),
                'address' => trim($_POST['address'] ?? '')
            ];

            // Handle logo upload
            if (isset($_FILES['company_logo']) && $_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/partner_logos/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileExt = pathinfo($_FILES['company_logo']['name'], PATHINFO_EXTENSION);
                $newFileName = 'partner_' . $this->partnerId . '_' . time() . '.' . $fileExt;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($_FILES['company_logo']['tmp_name'], $destPath)) {
                    $this->partnerModel->updatePartnerLogo($this->partnerId, $newFileName);
                }
            }

            // Update profile
            $success = $this->partnerModel->updatePartnerProfile($this->partnerId, $data);

            if ($success) {
                $_SESSION['success'] = '✅ Profile updated successfully!';
            } else {
                $_SESSION['error'] = 'No changes were made to your profile';
            }

        } catch (Exception $e) {
            error_log("Update profile error: " . $e->getMessage());
            $_SESSION['error'] = 'An error occurred while updating your profile';
        }

        header("Location: " . BASE_URL . "/?url=partner/profile");
        exit();
    }

    /**
     * Logout
     */
    public function logout() {
        SessionHelper::destroySession();
        header("Location: " . BASE_URL . "/?url=guest/login");
        exit();
    }
}
