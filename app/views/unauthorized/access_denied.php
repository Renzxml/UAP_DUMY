<?php
$requiredRole = $_GET['required_role'] ?? '';
$currentRole = SessionHelper::getUserRole();
$userName = SessionHelper::getUserName();
$previousPage = $_SERVER['HTTP_REFERER'] ?? '';
?>

<!-- Icon -->
<div class="icon-wrapper" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24);">
    <i class="fas fa-user-lock fa-3x text-white"></i>
</div>

<!-- Title -->
<h1 class="card-title h2 mb-3 text-dark">Access Denied</h1>

<!-- Message -->
<div class="mb-4">
    <p class="lead text-muted">
        Hello <strong class="text-dark"><?= htmlspecialchars($userName) ?></strong>!
    </p>
    <p class="text-muted">
        This page requires <strong class="text-capitalize"><?= htmlspecialchars($requiredRole) ?></strong> privileges.
    </p>
    <div class="alert alert-warning mt-3">
        <small>
            <i class="fas fa-shield-alt me-1"></i>
            <strong>Your Role:</strong> 
            <span class="text-capitalize badge bg-secondary"><?= htmlspecialchars($currentRole) ?></span>
        </small>
    </div>
</div>

<!-- Rest of the content similar to unauthorized.php but tailored for access denied -->