<?php
// Partner dashboard view
?>

<div class="row">
    <div class="col-12">
        <div class="partner-card">
            <h2 class="mb-3">
                <i class="fas fa-home text-success me-2"></i>
                Welcome back, <?= htmlspecialchars($partner['company_name']) ?>!
            </h2>
            <p class="text-muted mb-0">Manage your job postings and company profile from your dashboard.</p>
        </div>
    </div>
</div>

<!-- Quota Status Card -->
<div class="row">
    <div class="col-md-6 col-lg-4">
        <div class="partner-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Monthly Quota</h5>
            </div>
            
            <div class="quota-status mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Jobs Posted</span>
                    <strong class="<?= $quotaInfo['remaining'] > 0 ? 'text-success' : 'text-danger' ?>">
                        <?= $quotaInfo['posted'] ?> / <?= $quotaInfo['limit'] ?>
                    </strong>
                </div>
                
                <!-- Progress Bar -->
                <div class="progress" style="height: 12px; border-radius: 6px;">
                    <div class="progress-bar <?= $quotaInfo['remaining'] > 0 ? 'bg-success' : 'bg-danger' ?>" 
                         role="progressbar" 
                         style="width: <?= ($quotaInfo['limit'] > 0) ? ($quotaInfo['posted'] / $quotaInfo['limit'] * 100) : 0 ?>%"
                         aria-valuenow="<?= $quotaInfo['posted'] ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="<?= $quotaInfo['limit'] ?>">
                    </div>
                </div>
            </div>
            
            <div class="alert alert-<?= $quotaInfo['remaining'] > 0 ? 'info' : 'warning' ?> mb-3" style="font-size: 0.9rem;">
                <i class="fas fa-info-circle me-1"></i>
                <?php if ($quotaInfo['remaining'] > 0): ?>
                    You have <strong><?= $quotaInfo['remaining'] ?></strong> job posting<?= $quotaInfo['remaining'] != 1 ? 's' : '' ?> remaining this month.
                <?php else: ?>
                    You've reached your monthly limit. Quota resets on <strong><?= $quotaInfo['next_reset'] ?></strong>.
                <?php endif; ?>
            </div>
            
            <?php if ($quotaInfo['can_post']): ?>
                <a href="<?= BASE_URL ?>/?url=partner/addJob" class="btn btn-partner-primary w-100">
                    <i class="fas fa-plus-circle me-2"></i>Post New Job
                </a>
            <?php else: ?>
                <button class="btn btn-secondary w-100" disabled>
                    <i class="fas fa-ban me-2"></i>Quota Limit Reached
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Active Jobs Card -->
    <div class="col-md-6 col-lg-4">
        <div class="partner-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="fas fa-briefcase text-success me-2"></i>Active Jobs</h5>
            </div>
            
            <div class="text-center py-4">
                <h1 class="display-3 text-success mb-2"><?= $jobStats['active_jobs'] ?? 0 ?></h1>
                <p class="text-muted mb-0">Currently Active</p>
            </div>
            
            <div class="d-grid gap-2">
                <a href="<?= BASE_URL ?>/?url=partner/jobs" class="btn btn-outline-success">
                    <i class="fas fa-list me-2"></i>View All Jobs
                </a>
            </div>
        </div>
    </div>

    <!-- Total Views Card -->
    <div class="col-md-6 col-lg-4">
        <div class="partner-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="fas fa-eye text-info me-2"></i>Total Views</h5>
            </div>
            
            <div class="text-center py-4">
                <h1 class="display-3 text-info mb-2"><?= number_format($jobStats['total_views'] ?? 0) ?></h1>
                <p class="text-muted mb-0">All Time Views</p>
            </div>
            
            <div class="text-center">
                <small class="text-muted">
                    <i class="fas fa-chart-bar me-1"></i>
                    Across <?= $jobStats['total_jobs'] ?? 0 ?> job posting<?= ($jobStats['total_jobs'] ?? 0) != 1 ? 's' : '' ?>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="partner-card">
            <div class="partner-card-header">
                <h4 class="partner-card-title">
                    <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                </h4>
            </div>
            
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <a href="<?= BASE_URL ?>/?url=partner/addJob" 
                       class="btn btn-outline-success w-100 py-3 <?= !$quotaInfo['can_post'] ? 'disabled' : '' ?>">
                        <i class="fas fa-plus-circle fa-2x mb-2 d-block"></i>
                        <strong>Post New Job</strong>
                    </a>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <a href="<?= BASE_URL ?>/?url=partner/jobs" class="btn btn-outline-primary w-100 py-3">
                        <i class="fas fa-briefcase fa-2x mb-2 d-block"></i>
                        <strong>Manage Jobs</strong>
                    </a>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <a href="<?= BASE_URL ?>/?url=partner/profile" class="btn btn-outline-info w-100 py-3">
                        <i class="fas fa-building fa-2x mb-2 d-block"></i>
                        <strong>Edit Profile</strong>
                    </a>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <a href="<?= BASE_URL ?>/?url=guest/careers" class="btn btn-outline-secondary w-100 py-3" target="_blank">
                        <i class="fas fa-external-link-alt fa-2x mb-2 d-block"></i>
                        <strong>View Public Page</strong>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Jobs -->
<?php if (!empty($jobStats['total_jobs'])): ?>
<div class="row">
    <div class="col-12">
        <div class="partner-card">
            <div class="partner-card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="partner-card-title mb-0">
                        <i class="fas fa-clock text-primary me-2"></i>Recent Activity
                    </h4>
                    <a href="<?= BASE_URL ?>/?url=partner/jobs" class="btn btn-sm btn-outline-primary">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                You have <strong><?= $jobStats['total_jobs'] ?></strong> total job posting<?= $jobStats['total_jobs'] != 1 ? 's' : '' ?>, 
                with <strong><?= $jobStats['active_jobs'] ?></strong> currently active.
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Help Section -->
<div class="row">
    <div class="col-12">
        <div class="partner-card bg-light">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2"><i class="fas fa-question-circle text-primary me-2"></i>Need Help?</h5>
                    <p class="text-muted mb-0">
                        If you have any questions about posting jobs or managing your account, 
                        please contact our support team.
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="mailto:support@ucc-alumni.edu.ph" class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.quota-status {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
}

.btn-outline-success:hover,
.btn-outline-primary:hover,
.btn-outline-info:hover,
.btn-outline-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.partner-card {
    transition: all 0.3s ease;
}

.partner-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}
</style>
