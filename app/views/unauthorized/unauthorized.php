<?php
$isLoggedIn = SessionHelper::isLoggedIn();
$userName = SessionHelper::getUserName();
$userRole = SessionHelper::getUserRole();
$previousPage = $_SERVER['HTTP_REFERER'] ?? '';
?>

<!-- Icon -->
<div class="icon-wrapper">
    <i class="fas fa-exclamation-triangle fa-3x text-white"></i>
</div>

<!-- Title -->
<h1 class="card-title h2 mb-3 text-dark">Access Unauthorized</h1>

<!-- Message -->
<div class="mb-4">
    <?php if ($isLoggedIn): ?>
        <p class="lead text-muted">
            Hello <strong class="text-dark"><?= htmlspecialchars($userName) ?></strong>!
        </p>
        <p class="text-muted">
            Your account role (<span class="text-capitalize badge bg-warning text-dark"><?= htmlspecialchars($userRole) ?></span>) 
            does not have permission to access this page.
        </p>
    <?php else: ?>
        <p class="lead text-muted">
            You need to be logged in to access this page.
        </p>
    <?php endif; ?>
</div>

<!-- Action Buttons -->
<div class="d-grid gap-2 d-md-flex justify-content-center flex-wrap">
    <?php if ($isLoggedIn): ?>
        <!-- Logged in user options -->
        <?php
        $dashboardUrl = 'user/home';
        if ($userRole === 'superadmin') {
            $dashboardUrl = 'superadmin/dashboard';
        } elseif ($userRole === 'admin') {
            $dashboardUrl = 'admin/dashboard';
        }
        ?>
        <a href="<?= BASE_URL ?>/?url=<?= $dashboardUrl ?>" 
           class="btn btn-primary btn-lg px-4 mb-2">
            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
        </a>
        
        <?php if (!empty($previousPage) && strpos($previousPage, BASE_URL) !== false): ?>
            <a href="<?= htmlspecialchars($previousPage) ?>" 
               class="btn btn-outline-secondary btn-lg px-4 mb-2">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </a>
        <?php else: ?>
            <button onclick="window.history.back()" 
                    class="btn btn-outline-secondary btn-lg px-4 mb-2">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </button>
        <?php endif; ?>
        
        <a href="<?= BASE_URL ?>" 
           class="btn btn-outline-info btn-lg px-4 mb-2">
            <i class="fas fa-home me-2"></i>Home Page
        </a>
        
        <a href="<?= BASE_URL ?>/?url=logout" 
           class="btn btn-outline-danger btn-lg px-4 mb-2">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </a>
        
    <?php else: ?>
        <!-- Guest user options -->
        <a href="<?= BASE_URL ?>/?url=guest/login" 
           class="btn btn-primary btn-lg px-4 mb-2">
            <i class="fas fa-sign-in-alt me-2"></i>Login
        </a>
        
        <?php if (!empty($previousPage) && strpos($previousPage, BASE_URL) !== false): ?>
            <a href="<?= htmlspecialchars($previousPage) ?>" 
               class="btn btn-outline-secondary btn-lg px-4 mb-2">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </a>
        <?php else: ?>
            <button onclick="window.history.back()" 
                    class="btn btn-outline-secondary btn-lg px-4 mb-2">
                <i class="fas fa-arrow-left me-2"></i>Go Back
            </button>
        <?php endif; ?>
        
        <a href="<?= BASE_URL ?>" 
           class="btn btn-outline-info btn-lg px-4 mb-2">
            <i class="fas fa-home me-2"></i>Home Page
        </a>
    <?php endif; ?>
</div>

<!-- Quick Links for SuperAdmin -->
<?php if ($isLoggedIn && $userRole === 'superadmin'): ?>
<div class="mt-4">
    <hr>
    <h6 class="text-muted mb-3">Quick SuperAdmin Links</h6>
    <div class="quick-links d-flex flex-wrap justify-content-center">
        <a href="<?= BASE_URL ?>/?url=superadmin/dashboard" class="btn btn-sm btn-outline-warning">
            <i class="fas fa-crown me-1"></i>Dashboard
        </a>
        <a href="<?= BASE_URL ?>/?url=superadmin/theme_customization" class="btn btn-sm btn-outline-warning">
            <i class="fas fa-palette me-1"></i>Theme
        </a>
        <a href="<?= BASE_URL ?>/?url=admin/dashboard" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-user-shield me-1"></i>Admin Panel
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Quick Links for Admin -->
<?php if ($isLoggedIn && $userRole === 'admin'): ?>
<div class="mt-4">
    <hr>
    <h6 class="text-muted mb-3">Quick Admin Links</h6>
    <div class="quick-links d-flex flex-wrap justify-content-center">
        <a href="<?= BASE_URL ?>/?url=admin/dashboard" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-gauge me-1"></i>Dashboard
        </a>
        <a href="<?= BASE_URL ?>/?url=admin/id_request" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-id-card me-1"></i>ID Requests
        </a>
        <a href="<?= BASE_URL ?>/?url=admin/community_management" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-people-group me-1"></i>Community
        </a>
        <a href="<?= BASE_URL ?>/?url=admin/analytics" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-chart-line me-1"></i>Analytics
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Quick Links for Alumni/User -->
<?php if ($isLoggedIn && ($userRole === 'alumni' || $userRole === 'user')): ?>
<div class="mt-4">
    <hr>
    <h6 class="text-muted mb-3">Quick User Links</h6>
    <div class="quick-links d-flex flex-wrap justify-content-center">
        <a href="<?= BASE_URL ?>/?url=user/home" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-home me-1"></i>Home
        </a>
        <a href="<?= BASE_URL ?>/?url=user/profile" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-user me-1"></i>Profile
        </a>
        <a href="<?= BASE_URL ?>/?url=user/events" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-calendar me-1"></i>Events
        </a>
        <a href="<?= BASE_URL ?>/?url=user/announcements" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-bullhorn me-1"></i>Announcements
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Additional Help -->
<div class="mt-4">
    <p class="text-muted small">
        <i class="fas fa-info-circle me-1"></i>
        If you believe this is an error, please contact the administrator.
    </p>
</div>