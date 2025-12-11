<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/../models/user/homeModel.php';
require_once __DIR__ . '/../models/user/announcementModel.php';
require_once __DIR__ . '/../models/user/careersModel.php';
require_once __DIR__ . '/../models/user/networkModel.php';
require_once __DIR__ . '/../models/user/messagingModel.php';
require_once __DIR__ . '/../models/user/eventsModel.php';
require_once __DIR__ . '/../models/user/profileModel.php';
require_once __DIR__ . '/../models/user/communityModel.php';
require_once __DIR__ . '/../models/user/doc_requestModel.php';
require_once __DIR__ . '/../models/guest/authModel.php';

class userController {
    protected $pdo;
    protected $homeModel;
    protected $announcementModel;
    protected $careersModel;
    protected $networkModel;
    protected $messagingModel;
    protected $eventsModel;
    protected $profileModel;
    protected $communityModel;
    protected $doc_requestModel;
    protected $authModel;

    public function __construct($pdo) {
        SessionHelper::startSession();
        SessionHelper::requireAuth(['alumni', 'user']); // Support both alumni and legacy 'user' role
        $this->pdo = $pdo;
        $this->homeModel = new homeModel($pdo);
        $this->announcementModel = new announcementModel($pdo);
        $this->careersModel = new careersModel($pdo);
        $this->networkModel = new networkModel($pdo);
        $this->messagingModel = new messagingModel($pdo);
        $this->eventsModel = new eventsModel($pdo);
        $this->profileModel = new profileModel($pdo);
        $this->communityModel = new communityModel($pdo);
        $this->doc_requestModel = new doc_requestModel($pdo);
        $this->authModel = new authModel($pdo);
    }
    
    public function test() {
        $testFile = __DIR__ . '/test_write.txt';
        if (file_put_contents($testFile, "Test write at: " . date('Y-m-d H:i:s'))) {
            echo "✅ File writing works! Check: " . $testFile;
        } else {
            echo "❌ Cannot write to file. Check permissions.";
        }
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

    public function index() {
        $title = 'Welcome';
        $content = __DIR__ . '/../views/user/home.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function home() {
        $title = 'Welcome';
        $announcements = $this->homeModel->getAllAnnouncements();
        $events = $this->homeModel->getAllEvents();
        $content = __DIR__ . '/../views/user/home.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function careers() {
        $title = 'Careers';
        $career = $this->careersModel->getAllCareers();
        $content = __DIR__ . '/../views/user/careers.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }
    
    public function doc_request() {
        $title = 'Document Request';
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? 'all';
        
        // USING doc_requestModel
        if (!empty($search)) {
            $documents = $this->doc_requestModel->searchDocuments($search);
        } elseif ($category !== 'all') {
            $documents = $this->doc_requestModel->getDocumentsByCategory($category);
        } else {
            $documents = $this->doc_requestModel->getAllDocuments();
        }

        $categories = ['Academic Records', 'Certificates', 'Other Documents'];
        
        $content = __DIR__ . '/../views/user/doc_request.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function getDocumentDetails() {
        $id = $_GET['id'] ?? 0;
        // USING doc_requestModel
        $document = $this->doc_requestModel->getDocumentById($id);
        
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

    public function network() {
        $title = 'Geo Network';
    
        $working_by_industry   = $this->networkModel->getWorkingByIndustry();
        $type_of_work          = $this->networkModel->getTypeOfWork();
        $city                  = $this->networkModel->getCity();
        $unemployed            = $this->networkModel->getUnemployed();
        $unemployed_by_city    = $this->networkModel->getUnemployedByCity();
        $employed_total        = $this->networkModel->getEmployedTotal();
        $active_job_coords     = $this->networkModel->getAllActiveJobCoordinates();
        $all_alumni_with_jobs  = $this->networkModel->getAllAlumniWithJobs();
    
        // Use enhanced view
        $content = __DIR__ . '/../views/user/network_enhanced.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function messaging() {
        $title = 'Careers';
        $content = __DIR__ . '/../views/user/messaging.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

public function events() {
    // --- Pagination setup ---
    $limit = 6; // 6 events per page (2 rows of 3 columns)
    $page = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
    $offset = ($page - 1) * $limit;

    // Fetch events for current page
    $events = $this->eventsModel->getPaginatedEvents($limit, $offset);

    // Get total events for pagination links
    $totalEvents = $this->eventsModel->countEvents();
    $totalPages = ceil($totalEvents / $limit);

    // Latest events for sidebar
    $latestEvents = $this->eventsModel->getLatestEvents(5);

    $title = 'Events';
    $content = __DIR__ . '/../views/user/events.php';
    include __DIR__ . '/../views/layouts/user_layout.php';
}

    public function profile() {
        $title = 'User Profile';
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (empty($_SESSION['user_id'])) {
            header("Location: ?url=guest/login");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $user = $this->profileModel->getUserById($userId);
        $cities = $this->profileModel->getAllCities();
        $industries = $this->profileModel->getAllIndustries();
        $jobFields = $this->profileModel->getAllJobFields();
        $jobHistory = $this->profileModel->getJobHistory($userId);
        
        if (!$user) {
            echo "<div class='alert alert-warning'>No user data found for ID $userId</div>";
            return;
        }

        $content = __DIR__ . '/../views/user/profile.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function updatePersonalInfo() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $userId = $_POST['id'];
            $profile_picture = null;

            $uploadDir = __DIR__ . '/../../public/uploads/profile_pictures/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
                $fileName = $_FILES['profile_picture']['name'];
                $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = 'profile_' . $userId . '_' . time() . '.' . $fileExt;

                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $profile_picture = $newFileName;
                }
            }

            $success = $this->profileModel->updatePersonalInfo($userId, $_POST, $profile_picture);

            if ($success) {
                $_SESSION['success'] = "Personal information updated successfully!";
            } else {
                $_SESSION['error'] = "No changes were made to your profile.";
            }

            header('Location: /alumni/public/?url=user/profile');
            exit;
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
            exit;
        }
    }

    public function updatePersonalRecord() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $userId = $_POST['id'];

            $success = $this->profileModel->updatePersonalRecord($userId, $_POST);

            if ($success) {
                $_SESSION['success'] = "Personal record updated successfully! Check your Job History for the new entry.";
            } else {
                $_SESSION['error'] = "No changes were made to your personal record.";
            }

            header('Location: /alumni/public/?url=user/profile');
            exit;
        }
    }

    public function toggleJobStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_job') {
            if (session_status() === PHP_SESSION_NONE) session_start();
            
            $jobId = (int)($_POST['job_id'] ?? 0);
            $currentStatus = (int)($_POST['current_status'] ?? 0);
            $newStatus = $currentStatus ? 0 : 1;
            $userId = $_SESSION['user_id'];

            if ($jobId <= 0) {
                $_SESSION['error'] = 'Invalid job ID';
                header('Location: /alumni/public/?url=user/profile');
                exit;
            }

            $success = $this->profileModel->toggleJobStatus($jobId, $newStatus);

            if ($success) {
                $_SESSION['success'] = "Job status updated successfully!";
            } else {
                $_SESSION['error'] = "Failed to update job status.";
            }

            header('Location: /alumni/public/?url=user/profile');
            exit;
        }
    }

    public function community() {
        $title = 'Community';

        $posts = $this->communityModel->getAllPosts();
        $chapters = $this->communityModel->getAllChapters();

        foreach ($posts as &$post) {
            $post['like_count'] = $this->communityModel->getLikeCount($post['id']);
            $post['comment_count'] = $this->communityModel->getCommentCount($post['id']);
            $post['user_liked'] = isset($_SESSION['user_id'])
                ? $this->communityModel->userLiked($post['id'], $_SESSION['user_id'])
                : false;
        }

        $content = __DIR__ . '/../views/user/community.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function chapter() {
        $title = 'Chapter';

        $chapterId = $_GET['id'] ?? null;
        if (!$chapterId) {
            header("Location: " . BASE_URL . "/?url=user/community");
            exit;
        }

        $chapter = $this->communityModel->getChapterById($chapterId);

        if (!$chapter) {
            $_SESSION['error'] = 'Chapter not found.';
            header("Location: " . BASE_URL . "/?url=user/community");
            exit;
        }

        $chapterPosts = $this->communityModel->getPostsByChapter($chapterId);
        $chapters = $this->communityModel->getAllChapters();

        foreach ($chapterPosts as &$post) {
            $post['like_count'] = $this->communityModel->getLikeCount($post['id']);
            $post['comment_count'] = $this->communityModel->getCommentCount($post['id']);
        }

        $content = __DIR__ . '/../views/user/chapter.php';
        include __DIR__ . '/../views/layouts/user_layout.php';
    }

    public function getComments() {
        header('Content-Type: application/json');
        $communityModel = new CommunityModel($this->pdo);

        $postId = $_GET['post_id'] ?? null;
        if (!$postId) {
            echo json_encode(['error' => 'Missing post_id']);
            return;
        }

        $comments = $communityModel->getComments($postId);
        echo json_encode($comments);
    }

    public function addComment() {
        header('Content-Type: application/json');
        $communityModel = new CommunityModel($this->pdo);

        $postId = $_POST['post_id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;
        $content = $_POST['content'] ?? '';

        if (!$postId || !$userId || trim($content) === '') {
            echo json_encode(['error' => 'Invalid input']);
            return;
        }

        $comments = $communityModel->addComment($postId, $userId, $content);
        echo json_encode($comments);
    }

    public function getCommentCount() {
        header('Content-Type: application/json');
        $communityModel = new CommunityModel($this->pdo);

        $postId = $_GET['post_id'] ?? null;
        if (!$postId) {
            echo json_encode(['error' => 'Missing post_id']);
            return;
        }

        $count = $communityModel->getCommentCount($postId);
        echo json_encode(['count' => $count]);
    }
public function announcement() {
    // --- Pagination setup ---
    $limit = 3; // 3 announcements per page
    $page = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
    $offset = ($page - 1) * $limit;

    $announcementModel = new announcementModel($this->pdo);
    
    // Fetch announcements for current page
    $announcements = $announcementModel->getPaginatedAnnouncements($limit, $offset);

    // Get total announcements for pagination links
    $totalAnnouncements = $announcementModel->countAnnouncements();
    $totalPages = ceil($totalAnnouncements / $limit);

    // Latest posts (right side) - use the dedicated method
    $latestPosts = $announcementModel->getLatestPosts();

    $title = 'Announcements';
    $content = __DIR__ . '/../views/user/announcement.php';
    include __DIR__ . '/../views/layouts/user_layout.php';
}

    // REMOVED DUPLICATE doc_request() METHOD - USE docRequest() INSTEAD
}