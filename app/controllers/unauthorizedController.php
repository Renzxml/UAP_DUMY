<?php
// controllers/UnauthorizedController.php

require_once __DIR__ . '/session_helper.php';

class unauthorizedController {
    protected $pdo;

    public function __construct($pdo) {
        SessionHelper::startSession();
        $this->pdo = $pdo;
    }

    public function index() {
        $this->unauthorized();
    }

    public function unauthorized() {
        $title = 'Unauthorized Access';
        
        // Get user info if logged in
        $userName = SessionHelper::getUserName();
        $userRole = SessionHelper::getUserRole();
        $isLoggedIn = SessionHelper::isLoggedIn();

        $content = __DIR__ . '/../views/unauthorized/unauthorized.php';
        include __DIR__ . '/../views/layouts/unauthorized_layout.php';
    }

    /**
     * AJAX response for unauthorized access
     */
    public function unauthorized_ajax() {
        header('Content-Type: application/json');
        
        $response = [
            'success' => false,
            'message' => 'Unauthorized access',
            'redirect' => BASE_URL . '/?url=unauthorized'
        ];
        
        echo json_encode($response);
        exit;
    }

    /**
     * Show access denied page for specific role restrictions
     */
    public function access_denied() {
        $title = 'Access Denied';
        
        $requiredRole = $_GET['required_role'] ?? '';
        $currentRole = SessionHelper::getUserRole();
        $userName = SessionHelper::getUserName();

        $content = __DIR__ . '/../views/unauthorized/access_denied.php';
        include __DIR__ . '/../views/layouts/unauthorized_layout.php';
    }

    /**
     * Show session expired page
     */
    public function session_expired() {
        $title = 'Session Expired';
        
        $content = __DIR__ . '/../views/unauthorized/session_expired.php';
        include __DIR__ . '/../views/layouts/unauthorized_layout.php';
    }
}