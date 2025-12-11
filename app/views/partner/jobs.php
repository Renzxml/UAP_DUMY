<?php
// Partner job management view
?>

<div class="row">
    <div class="col-12">
        <div class="partner-card">
            <div class="partner-card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h3 class="partner-card-title mb-0">
                        <i class="fas fa-briefcase me-2"></i>My Job Postings
                    </h3>
                    
                    <?php if ($quotaInfo['can_post']): ?>
                        <a href="<?= BASE_URL ?>/?url=partner/addJob" class="btn btn-partner-primary">
                            <i class="fas fa-plus-circle me-2"></i>Post New Job
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled title="Monthly quota reached">
                            <i class="fas fa-ban me-2"></i>Quota Limit Reached
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quota Info -->
            <div class="alert alert-<?= $quotaInfo['remaining'] > 0 ? 'info' : 'warning' ?> mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Monthly Quota:</strong> <?= $quotaInfo['posted'] ?> of <?= $quotaInfo['limit'] ?> jobs posted
                        <?php if ($quotaInfo['remaining'] > 0): ?>
                            | <strong><?= $quotaInfo['remaining'] ?></strong> remaining
                        <?php else: ?>
                            | Resets on <strong><?= $quotaInfo['next_reset'] ?></strong>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 mt-2 mt-md-0">
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar <?= $quotaInfo['remaining'] > 0 ? 'bg-success' : 'bg-danger' ?>" 
                                 role="progressbar" 
                                 style="width: <?= ($quotaInfo['limit'] > 0) ? ($quotaInfo['posted'] / $quotaInfo['limit'] * 100) : 0 ?>%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchJobs" placeholder="Search jobs...">
                    </div>
                </div>
                <div class="col-md-3 mt-2 mt-md-0">
                    <select class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="expired">Expired</option>
                    </select>
                </div>
                <div class="col-md-3 mt-2 mt-md-0">
                    <select class="form-select" id="filterType">
                        <option value="">All Types</option>
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Contract">Contract</option>
                        <option value="Internship">Internship</option>
                    </select>
                </div>
            </div>

            <!-- Jobs Table -->
            <?php if (empty($jobs)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-briefcase fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No job postings yet</h5>
                    <p class="text-muted">Start by posting your first job opportunity!</p>
                    <?php if ($quotaInfo['can_post']): ?>
                        <a href="<?= BASE_URL ?>/?url=partner/addJob" class="btn btn-partner-primary mt-3">
                            <i class="fas fa-plus-circle me-2"></i>Post Your First Job
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="jobsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Job Title</th>
                                <th>Location</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Posted Date</th>
                                <th>Views</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <?php
                                // Check if expired
                                $isExpired = false;
                                if ($job['expiry_date'] && strtotime($job['expiry_date']) < time()) {
                                    $isExpired = true;
                                }
                                
                                // Status badge
                                $statusClass = 'secondary';
                                $statusText = $job['status'];
                                if ($isExpired) {
                                    $statusClass = 'danger';
                                    $statusText = 'expired';
                                } elseif ($job['status'] === 'active') {
                                    $statusClass = 'success';
                                } elseif ($job['status'] === 'inactive') {
                                    $statusClass = 'warning';
                                }
                                ?>
                                <tr data-status="<?= $statusText ?>" data-type="<?= htmlspecialchars($job['employment_type']) ?>">
                                    <td>
                                        <strong><?= htmlspecialchars($job['job_title']) ?></strong>
                                    </td>
                                    <td>
                                        <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                        <?= htmlspecialchars($job['location']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?= htmlspecialchars($job['employment_type']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>">
                                            <?= ucfirst($statusText) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('M d, Y', strtotime($job['posted_date'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <i class="fas fa-eye text-muted me-1"></i>
                                        <?= number_format($job['view_count']) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= BASE_URL ?>/?url=partner/editJob&id=<?= $job['id'] ?>" 
                                               class="btn btn-outline-primary" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <?php if ($job['status'] === 'active' && !$isExpired): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-warning" 
                                                        onclick="toggleJobStatus(<?= $job['id'] ?>, 'deactivate')"
                                                        title="Deactivate">
                                                    <i class="fas fa-pause"></i>
                                                </button>
                                            <?php elseif ($job['status'] === 'inactive' && !$isExpired): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-success" 
                                                        onclick="toggleJobStatus(<?= $job['id'] ?>, 'activate')"
                                                        title="Activate">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            <?php endif; ?>
                                            
                                            <a href="<?= BASE_URL ?>/?url=guest/careers" 
                                               class="btn btn-outline-secondary" 
                                               target="_blank"
                                               title="View Public">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Hidden form for status toggle -->
<form id="toggleStatusForm" method="POST" action="<?= BASE_URL ?>/?url=partner/toggleJobStatus" style="display: none;">
    <input type="hidden" name="job_id" id="toggleJobId">
    <input type="hidden" name="action" id="toggleAction">
</form>

<script>
// Search functionality
document.getElementById('searchJobs')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    filterJobs();
});

// Filter by status
document.getElementById('filterStatus')?.addEventListener('change', function() {
    filterJobs();
});

// Filter by type
document.getElementById('filterType')?.addEventListener('change', function() {
    filterJobs();
});

function filterJobs() {
    const searchTerm = document.getElementById('searchJobs')?.value.toLowerCase() || '';
    const statusFilter = document.getElementById('filterStatus')?.value || '';
    const typeFilter = document.getElementById('filterType')?.value || '';
    
    const rows = document.querySelectorAll('#jobsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const status = row.getAttribute('data-status');
        const type = row.getAttribute('data-type');
        
        const matchesSearch = text.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;
        const matchesType = !typeFilter || type === typeFilter;
        
        if (matchesSearch && matchesStatus && matchesType) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Toggle job status
function toggleJobStatus(jobId, action) {
    const actionText = action === 'deactivate' ? 'deactivate' : 'activate';
    
    Swal.fire({
        title: 'Confirm Action',
        text: `Are you sure you want to ${actionText} this job posting?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: action === 'deactivate' ? '#ffc107' : '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Yes, ${actionText} it`,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('toggleJobId').value = jobId;
            document.getElementById('toggleAction').value = action;
            document.getElementById('toggleStatusForm').submit();
        }
    });
}
</script>

<style>
.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    cursor: pointer;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}

.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.2rem 0.4rem;
        font-size: 0.75rem;
    }
}
</style>
