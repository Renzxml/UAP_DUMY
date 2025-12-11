<?php
$previousPage = $_SERVER['HTTP_REFERER'] ?? '';
?>

<!-- Icon -->
<div class="icon-wrapper" style="background: linear-gradient(135deg, #74b9ff, #0984e3);">
    <i class="fas fa-clock fa-3x text-white"></i>
</div>

<!-- Title -->
<h1 class="card-title h2 mb-3 text-dark">Session Expired</h1>

<!-- Message -->
<div class="mb-4">
    <p class="lead text-muted">
        Your session has expired due to inactivity.
    </p>
    <p class="text-muted">
        For security reasons, please login again to continue.
    </p>
</div>

<!-- Action Buttons -->
<div class="d-grid gap-2 d-md-flex justify-content-center flex-wrap">
    <a href="<?= BASE_URL ?>/?url=guest/login" 
       class="btn btn-primary btn-lg px-4 mb-2">
        <i class="fas fa-sign-in-alt me-2"></i>Login Again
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
</div>

<!-- Security Notice -->
<div class="mt-4">
    <div class="alert alert-info">
        <small>
            <i class="fas fa-shield-alt me-1"></i>
            <strong>Security Notice:</strong> Sessions automatically expire after a period of inactivity to protect your account.
        </small>
    </div>
</div>