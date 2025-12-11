<?php
$userName = SessionHelper::getUserName();
$userRole = SessionHelper::getUserRole();
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-sign-out-alt fa-4x text-warning"></i>
                    </div>
                    
                    <h2 class="card-title mb-3">Confirm Logout</h2>
                    
                    <p class="text-muted mb-4">
                        Are you sure you want to logout, 
                        <strong><?= htmlspecialchars($userName) ?></strong>?
                    </p>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                        <a href="<?= BASE_URL ?>/?url=logout" 
                           class="btn btn-danger btn-lg px-4">
                            <i class="fas fa-sign-out-alt me-2"></i>Yes, Logout
                        </a>
                        
                        <button onclick="window.history.back()" 
                                class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>