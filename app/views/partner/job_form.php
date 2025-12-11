<?php
// Partner job form view (add/edit)
$isEdit = isset($job) && !empty($job);
$formTitle = $isEdit ? 'Edit Job Posting' : 'Post New Job';
$formAction = $isEdit ? BASE_URL . '/?url=partner/editJob&id=' . $job['id'] : BASE_URL . '/?url=partner/addJob';
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="partner-card">
            <div class="partner-card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="partner-card-title mb-0">
                        <i class="fas fa-<?= $isEdit ? 'edit' : 'plus-circle' ?> me-2"></i>
                        <?= $formTitle ?>
                    </h3>
                    <a href="<?= BASE_URL ?>/?url=partner/jobs" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back to Jobs
                    </a>
                </div>
            </div>

            <!-- Quota Info (only for add) -->
            <?php if (!$isEdit): ?>
                <div class="alert alert-<?= $quotaInfo['remaining'] > 0 ? 'info' : 'danger' ?> mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <div>
                            <strong>Monthly Quota:</strong> <?= $quotaInfo['posted'] ?> of <?= $quotaInfo['limit'] ?> jobs posted
                            <br>
                            <small>
                                <?php if ($quotaInfo['remaining'] > 0): ?>
                                    You have <strong><?= $quotaInfo['remaining'] ?></strong> job posting<?= $quotaInfo['remaining'] != 1 ? 's' : '' ?> remaining this month.
                                <?php else: ?>
                                    You've reached your monthly limit. Quota resets on <strong><?= $quotaInfo['next_reset'] ?></strong>.
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Job Form -->
            <form method="POST" action="<?= $formAction ?>" id="jobForm">
                <!-- Job Title -->
                <div class="mb-4">
                    <label for="job_title" class="form-label">
                        <i class="fas fa-briefcase text-primary me-1"></i>
                        Job Title <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control form-control-lg" 
                           id="job_title" 
                           name="job_title" 
                           value="<?= $isEdit ? htmlspecialchars($job['job_title']) : '' ?>"
                           placeholder="e.g. Senior Software Engineer"
                           required
                           maxlength="255">
                    <small class="text-muted">Enter a clear and descriptive job title</small>
                </div>

                <!-- Location -->
                <div class="mb-4">
                    <label for="location" class="form-label">
                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                        Location <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="location" 
                           name="location" 
                           value="<?= $isEdit ? htmlspecialchars($job['location']) : '' ?>"
                           placeholder="e.g. Manila, Philippines"
                           required
                           maxlength="255">
                </div>

                <!-- Employment Type and Salary Range -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="employment_type" class="form-label">
                            <i class="fas fa-clock text-info me-1"></i>
                            Employment Type <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="employment_type" name="employment_type" required>
                            <option value="">Select Type</option>
                            <option value="Full-time" <?= ($isEdit && $job['employment_type'] === 'Full-time') ? 'selected' : '' ?>>Full-time</option>
                            <option value="Part-time" <?= ($isEdit && $job['employment_type'] === 'Part-time') ? 'selected' : '' ?>>Part-time</option>
                            <option value="Contract" <?= ($isEdit && $job['employment_type'] === 'Contract') ? 'selected' : '' ?>>Contract</option>
                            <option value="Internship" <?= ($isEdit && $job['employment_type'] === 'Internship') ? 'selected' : '' ?>>Internship</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="salary_range" class="form-label">
                            <i class="fas fa-dollar-sign text-success me-1"></i>
                            Salary Range
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="salary_range" 
                               name="salary_range" 
                               value="<?= $isEdit ? htmlspecialchars($job['salary_range']) : '' ?>"
                               placeholder="e.g. ₱30,000 - ₱50,000"
                               maxlength="100">
                        <small class="text-muted">Optional</small>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="mb-4">
                    <label for="job_description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>
                        Job Description <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control" 
                              id="job_description" 
                              name="job_description" 
                              rows="8" 
                              required
                              placeholder="Describe the role, responsibilities, and what makes this opportunity great..."><?= $isEdit ? htmlspecialchars($job['job_description']) : '' ?></textarea>
                    <small class="text-muted">Provide a detailed description of the position</small>
                </div>

                <!-- Requirements -->
                <div class="mb-4">
                    <label for="requirements" class="form-label">
                        <i class="fas fa-list-check text-warning me-1"></i>
                        Requirements & Qualifications
                    </label>
                    <textarea class="form-control" 
                              id="requirements" 
                              name="requirements" 
                              rows="6"
                              placeholder="List the required skills, experience, education, etc..."><?= $isEdit ? htmlspecialchars($job['requirements']) : '' ?></textarea>
                    <small class="text-muted">Optional - List qualifications, skills, and experience needed</small>
                </div>

                <!-- Expiry Date -->
                <div class="mb-4">
                    <label for="expiry_date" class="form-label">
                        <i class="fas fa-calendar-times text-danger me-1"></i>
                        Expiry Date
                    </label>
                    <input type="date" 
                           class="form-control" 
                           id="expiry_date" 
                           name="expiry_date" 
                           value="<?= $isEdit && $job['expiry_date'] ? $job['expiry_date'] : '' ?>"
                           min="<?= date('Y-m-d') ?>">
                    <small class="text-muted">Optional - Job will automatically become inactive after this date</small>
                </div>

                <!-- Form Actions -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="<?= BASE_URL ?>/?url=partner/jobs" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-partner-primary btn-lg">
                        <i class="fas fa-<?= $isEdit ? 'save' : 'paper-plane' ?> me-2"></i>
                        <?= $isEdit ? 'Update Job' : 'Post Job' ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tips Card -->
        <div class="partner-card mt-4 bg-light">
            <h5 class="mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Tips for a Great Job Posting</h5>
            <ul class="mb-0">
                <li class="mb-2">
                    <strong>Be specific:</strong> Use clear job titles that accurately describe the role
                </li>
                <li class="mb-2">
                    <strong>Highlight benefits:</strong> Mention what makes your company a great place to work
                </li>
                <li class="mb-2">
                    <strong>List requirements:</strong> Be clear about must-have vs. nice-to-have qualifications
                </li>
                <li class="mb-2">
                    <strong>Include salary:</strong> Transparency helps attract the right candidates
                </li>
                <li>
                    <strong>Proofread:</strong> Check for spelling and grammar errors before posting
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
// Form validation
document.getElementById('jobForm')?.addEventListener('submit', function(e) {
    const jobTitle = document.getElementById('job_title').value.trim();
    const location = document.getElementById('location').value.trim();
    const employmentType = document.getElementById('employment_type').value;
    const jobDescription = document.getElementById('job_description').value.trim();
    
    if (!jobTitle || !location || !employmentType || !jobDescription) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Missing Required Fields',
            text: 'Please fill in all required fields marked with *',
            confirmButtonColor: '#198754'
        });
        return false;
    }
    
    if (jobDescription.length < 50) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Job Description Too Short',
            text: 'Please provide a more detailed job description (at least 50 characters)',
            confirmButtonColor: '#198754'
        });
        return false;
    }
});

// Character counter for description
document.getElementById('job_description')?.addEventListener('input', function(e) {
    const length = e.target.value.length;
    const minLength = 50;
    
    if (length < minLength) {
        e.target.classList.add('border-warning');
        e.target.classList.remove('border-success');
    } else {
        e.target.classList.add('border-success');
        e.target.classList.remove('border-warning');
    }
});

// Set minimum date for expiry
document.addEventListener('DOMContentLoaded', function() {
    const expiryDate = document.getElementById('expiry_date');
    if (expiryDate) {
        const today = new Date().toISOString().split('T')[0];
        expiryDate.setAttribute('min', today);
    }
});
</script>

<style>
.form-label {
    font-weight: 600;
    color: #2c3e50;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--partner-primary);
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

.form-control-lg {
    font-size: 1.1rem;
    font-weight: 500;
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.border-warning {
    border-color: #ffc107 !important;
}

.border-success {
    border-color: #198754 !important;
}

@media (max-width: 768px) {
    .partner-card {
        padding: 1rem;
    }
    
    .form-control-lg {
        font-size: 1rem;
    }
}
</style>
