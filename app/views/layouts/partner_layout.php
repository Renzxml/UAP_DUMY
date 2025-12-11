<?php
// Default title
$title = isset($title) ? $title : 'Partner Portal';
$showFooter = isset($showFooter) ? $showFooter : false;

// Get partner info from session
$partnerId = SessionHelper::getUserId();
$partnerName = SessionHelper::getFirstName();

// Get quota info if not already set
if (!isset($quotaInfo)) {
    require_once __DIR__ . '/../../models/PartnerModel.php';
    $partnerModel = new PartnerModel($GLOBALS['pdo'] ?? $pdo);
    $quotaInfo = $partnerModel->getQuotaInfo($partnerId);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title) ?> - Partner Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="icon" href="<?= BASE_URL ?>/images/ucc_fav.ico" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Dynamic Theme CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.php">

    <style>
        :root {
            --partner-primary: #198754;
            --partner-secondary: #ff6600;
            --partner-dark: #2c3e50;
            --partner-light: #f8f9fa;
        }

        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .partner-navbar {
            background: linear-gradient(135deg, var(--partner-dark) 0%, var(--partner-primary) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 0.8rem 0;
        }

        .partner-navbar .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .partner-navbar .nav-link {
            color: rgba(255,255,255,0.9) !important;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .partner-navbar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white !important;
        }

        .partner-navbar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white !important;
        }

        /* Quota Indicator */
        .quota-indicator {
            background: rgba(255,255,255,0.15);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            color: white;
            font-size: 0.9rem;
            margin-right: 1rem;
        }

        .quota-indicator .quota-bar {
            width: 100px;
            height: 6px;
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
            overflow: hidden;
            margin-top: 4px;
        }

        .quota-indicator .quota-fill {
            height: 100%;
            background: var(--partner-secondary);
            transition: width 0.3s ease;
        }

        /* Main Container */
        .partner-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Cards */
        .partner-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .partner-card-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        .partner-card-title {
            color: var(--partner-dark);
            font-weight: 600;
            font-size: 1.3rem;
            margin: 0;
        }

        /* Buttons */
        .btn-partner-primary {
            background: var(--partner-primary);
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-partner-primary:hover {
            background: #157347;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25,135,84,0.3);
        }

        .btn-partner-secondary {
            background: var(--partner-secondary);
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-partner-secondary:hover {
            background: #e55a00;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255,102,0,0.3);
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .quota-indicator {
                display: none;
            }
            
            .partner-container {
                margin: 1rem auto;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg partner-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_URL ?>/?url=partner/dashboard">
                <i class="fas fa-handshake me-2"></i>Partner Portal
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#partnerNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="partnerNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : '' ?>" 
                           href="<?= BASE_URL ?>/?url=partner/dashboard">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'jobs') !== false) ? 'active' : '' ?>" 
                           href="<?= BASE_URL ?>/?url=partner/jobs">
                            <i class="fas fa-briefcase me-1"></i>My Jobs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'profile') !== false) ? 'active' : '' ?>" 
                           href="<?= BASE_URL ?>/?url=partner/profile">
                            <i class="fas fa-building me-1"></i>Profile
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <!-- Quota Indicator -->
                    <div class="quota-indicator d-none d-lg-block">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small>Monthly Quota</small>
                            <small><strong><?= $quotaInfo['posted'] ?>/<?= $quotaInfo['limit'] ?></strong></small>
                        </div>
                        <div class="quota-bar">
                            <div class="quota-fill" style="width: <?= ($quotaInfo['limit'] > 0) ? ($quotaInfo['posted'] / $quotaInfo['limit'] * 100) : 0 ?>%"></div>
                        </div>
                    </div>
                    
                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($partnerName) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/?url=partner/profile">
                                <i class="fas fa-user me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/?url=partner/logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="partner-container">
        <?php
        // Display success message
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
            echo $_SESSION['success'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
            unset($_SESSION['success']);
        }

        // Display error message
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            echo $_SESSION['error'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
            unset($_SESSION['error']);
        }

        // Include content
        if (isset($content) && file_exists($content)) {
            include $content;
        } else {
            echo "<div class='text-center text-muted py-5'>⚠ No content found.</div>";
        }
        ?>
    </div>

    <!-- Footer -->
    <?php if ($showFooter): ?>
    <footer class="mt-5 py-4 bg-white border-top">
        <div class="container text-center text-muted">
            <p class="mb-0">&copy; <?= date('Y') ?> UCC Alumni Portal - Partner Program</p>
        </div>
    </footer>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
