<?php
// Partner profile view
?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="partner-card">
            <div class="partner-card-header">
                <h3 class="partner-card-title">
                    <i class="fas fa-building me-2"></i>Company Profile
                </h3>
            </div>

            <!-- Profile Form -->
            <form method="POST" action="<?= BASE_URL ?>/?url=partner/profile" enctype="multipart/form-data" id="profileForm">
                
                <!-- Company Logo Section -->
                <div class="row mb-4">
                    <div class="col-md-3 text-center">
                        <div class="logo-preview mb-3">
                            <?php if (!empty($partner['company_logo'])): ?>
                                <img src="<?= BASE_URL ?>/uploads/partner_logos/<?= htmlspecialchars($partner['company_logo']) ?>" 
                                     alt="Company Logo" 
                                     class="img-fluid rounded"
                                     id="logoPreview"
                                     style="max-height: 150px;">
                            <?php else: ?>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="height: 150px;"
                                     id="logoPreview">
                                    <i class="fas fa-building fa-4x text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-2">
                            <label for="company_logo" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-upload me-1"></i>Upload Logo
                            </label>
                            <input type="file" 
                                   class="d-none" 
                                   id="company_logo" 
                                   name="company_logo" 
                                   accept="image/*"
                                   onchange="previewLogo(this)">
                        </div>
                        <small class="text-muted">Max 2MB, JPG/PNG</small>
                    </div>

                    <div class="col-md-9">
                        <!-- Company Name -->
                        <div class="mb-3">
                            <label for="company_name" class="form-label">
                                <i class="fas fa-building text-primary me-1"></i>
                                Company Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="company_name" 
                                   name="company_name" 
                                   value="<?= htmlspecialchars($partner['company_name']) ?>"
                                   required
                                   maxlength="255">
                        </div>

                        <!-- Contact Person -->
                        <div class="mb-3">
                            <label for="contact_person" class="form-label">
                                <i class="fas fa-user text-info me-1"></i>
                                Contact Person <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="contact_person" 
                                   name="contact_person" 
                                   value="<?= htmlspecialchars($partner['contact_person']) ?>"
                                   required
                                   maxlength="255">
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Contact Information -->
                <h5 class="mb-3"><i class="fas fa-address-card text-success me-2"></i>Contact Information</h5>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope text-danger me-1"></i>
                            Email Address
                        </label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               value="<?= htmlspecialchars($partner['email']) ?>"
                               disabled
                               readonly>
                        <small class="text-muted">Email cannot be changed. Contact support if needed.</small>
                    </div>
                    <div class="col-md-6">
                        <label for="contact_number" class="form-label">
                            <i class="fas fa-phone text-success me-1"></i>
                            Contact Number <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="contact_number" 
                               name="contact_number" 
                               value="<?= htmlspecialchars($partner['contact_number']) ?>"
                               required
                               maxlength="50">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="website" class="form-label">
                        <i class="fas fa-globe text-info me-1"></i>
                        Website
                    </label>
                    <input type="url" 
                           class="form-control" 
                           id="website" 
                           name="website" 
                           value="<?= htmlspecialchars($partner['website'] ?? '') ?>"
                           placeholder="https://www.example.com"
                           maxlength="255">
                </div>

                <hr class="my-4">

                <!-- Company Details -->
                <h5 class="mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Company Details</h5>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="company_type" class="form-label">
                            <i class="fas fa-tag text-warning me-1"></i>
                            Company Type
                        </label>
                        <select class="form-select" id="company_type" name="company_type">
                            <option value="">Select Type</option>
                            <option value="Corporation" <?= ($partner['company_type'] === 'Corporation') ? 'selected' : '' ?>>Corporation</option>
                            <option value="Partnership" <?= ($partner['company_type'] === 'Partnership') ? 'selected' : '' ?>>Partnership</option>
                            <option value="Sole Proprietorship" <?= ($partner['company_type'] === 'Sole Proprietorship') ? 'selected' : '' ?>>Sole Proprietorship</option>
                            <option value="Non-Profit" <?= ($partner['company_type'] === 'Non-Profit') ? 'selected' : '' ?>>Non-Profit</option>
                            <option value="Government" <?= ($partner['company_type'] === 'Government') ? 'selected' : '' ?>>Government</option>
                            <option value="Other" <?= ($partner['company_type'] === 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="industry" class="form-label">
                            <i class="fas fa-industry text-secondary me-1"></i>
                            Industry
                        </label>
                        <select class="form-select" id="industry" name="industry">
                            <option value="">Select Industry</option>
                            <option value="Technology" <?= ($partner['industry'] === 'Technology') ? 'selected' : '' ?>>Technology</option>
                            <option value="Healthcare" <?= ($partner['industry'] === 'Healthcare') ? 'selected' : '' ?>>Healthcare</option>
                            <option value="Education" <?= ($partner['industry'] === 'Education') ? 'selected' : '' ?>>Education</option>
                            <option value="Finance" <?= ($partner['industry'] === 'Finance') ? 'selected' : '' ?>>Finance</option>
                            <option value="Manufacturing" <?= ($partner['industry'] === 'Manufacturing') ? 'selected' : '' ?>>Manufacturing</option>
                            <option value="Retail" <?= ($partner['industry'] === 'Retail') ? 'selected' : '' ?>>Retail</option>
                            <option value="Hospitality" <?= ($partner['industry'] === 'Hospitality') ? 'selected' : '' ?>>Hospitality</option>
                            <option value="Construction" <?= ($partner['industry'] === 'Construction') ? 'selected' : '' ?>>Construction</option>
                            <option value="Transportation" <?= ($partner['industry'] === 'Transportation') ? 'selected' : '' ?>>Transportation</option>
                            <option value="Other" <?= ($partner['industry'] === 'Other') ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="company_description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>
                        Company Description
                    </label>
                    <textarea class="form-control" 
                              id="company_description" 
                              name="company_description" 
                              rows="5"
                              maxlength="1000"
                              placeholder="Tell us about your company, mission, and culture..."><?= htmlspecialchars($partner['company_description'] ?? '') ?></textarea>
                    <small class="text-muted">This will be displayed on your job postings</small>
                </div>

                <div class="mb-4">
                    <label for="address" class="form-label">
                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                        Address
                    </label>
                    <textarea class="form-control" 
                              id="address" 
                              name="address" 
                              rows="3"
                              placeholder="Company address..."><?= htmlspecialchars($partner['address'] ?? '') ?></textarea>
                </div>

                <hr class="my-4">

                <!-- Account Information (Read-only) -->
                <h5 class="mb-3"><i class="fas fa-shield-alt text-success me-2"></i>Account Information</h5>
                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <div>
                            <?php
                            $statusClass = 'secondary';
                            if ($partner['status'] === 'approved') $statusClass = 'success';
                            elseif ($partner['status'] === 'pending') $statusClass = 'warning';
                            elseif ($partner['status'] === 'rejected') $statusClass = 'danger';
                            ?>
                            <span class="badge bg-<?= $statusClass ?> fs-6">
                                <?= ucfirst($partner['status']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Member Since</label>
                        <div class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('F j, Y', strtotime($partner['created_at'])) ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Last Updated</label>
                        <div class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            <?= date('M j, Y g:i A', strtotime($partner['updated_at'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="<?= BASE_URL ?>/?url=partner/dashboard" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                    <button type="submit" class="btn btn-partner-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Card -->
        <div class="partner-card mt-4 bg-light">
            <h5 class="mb-3"><i class="fas fa-question-circle text-info me-2"></i>Need Help?</h5>
            <p class="mb-2">
                <strong>Can't change your email?</strong> For security reasons, email addresses cannot be changed directly. 
                Please contact our support team if you need to update your email.
            </p>
            <p class="mb-0">
                <strong>Profile visibility:</strong> Your company information will be displayed on all your active job postings.
            </p>
        </div>
    </div>
</div>

<script>
// Logo preview
function previewLogo(input) {
    if (input.files && input.files[0]) {
        // Check file size (2MB max)
        if (input.files[0].size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File Too Large',
                text: 'Please select an image smaller than 2MB',
                confirmButtonColor: '#198754'
            });
            input.value = '';
            return;
        }

        // Check file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(input.files[0].type)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid File Type',
                text: 'Please select a JPG or PNG image',
                confirmButtonColor: '#198754'
            });
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('logoPreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Logo Preview" class="img-fluid rounded" style="max-height: 150px;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation
document.getElementById('profileForm')?.addEventListener('submit', function(e) {
    const companyName = document.getElementById('company_name').value.trim();
    const contactPerson = document.getElementById('contact_person').value.trim();
    const contactNumber = document.getElementById('contact_number').value.trim();
    
    if (!companyName || !contactPerson || !contactNumber) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Missing Required Fields',
            text: 'Please fill in all required fields marked with *',
            confirmButtonColor: '#198754'
        });
        return false;
    }
    
    // Validate phone number format
    const phoneRegex = /^[\d\s\-\+\(\)]+$/;
    if (!phoneRegex.test(contactNumber)) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Invalid Phone Number',
            text: 'Please enter a valid phone number',
            confirmButtonColor: '#198754'
        });
        return false;
    }
    
    // Validate website URL if provided
    const website = document.getElementById('website').value.trim();
    if (website) {
        try {
            new URL(website);
        } catch {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Invalid Website URL',
                text: 'Please enter a valid website URL (e.g., https://www.example.com)',
                confirmButtonColor: '#198754'
            });
            return false;
        }
    }
});

// Character counter for description
document.getElementById('company_description')?.addEventListener('input', function(e) {
    const length = e.target.value.length;
    const maxLength = 1000;
    
    if (length > maxLength * 0.9) {
        e.target.classList.add('border-warning');
    } else {
        e.target.classList.remove('border-warning');
    }
});
</script>

<style>
.logo-preview {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    background: #f8f9fa;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
}

.form-control:disabled,
.form-control[readonly] {
    background-color: #e9ecef;
    cursor: not-allowed;
}

.badge.fs-6 {
    padding: 0.5rem 1rem;
}

@media (max-width: 768px) {
    .partner-card {
        padding: 1rem;
    }
}
</style>
