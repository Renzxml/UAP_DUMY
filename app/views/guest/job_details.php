<!-- Job Details Hero -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
              <a href="<?= BASE_URL ?>/?url=guest/careers" class="text-white">
                <i class="bi bi-arrow-left"></i> Back to Jobs
              </a>
            </li>
          </ol>
        </nav>
        
        <div class="d-flex align-items-start text-white">
          <?php if (!empty($job['company_logo'])): ?>
            <img src="<?= BASE_URL ?>uploads/partner_logos/<?= htmlspecialchars($job['company_logo']) ?>" 
                 alt="<?= htmlspecialchars($job['company_name']) ?>" 
                 class="rounded bg-white p-2 me-4" 
                 style="width: 80px; height: 80px; object-fit: contain;">
          <?php else: ?>
            <div class="bg-white text-primary rounded d-flex align-items-center justify-content-center me-4" 
                 style="width: 80px; height: 80px; font-size: 36px; font-weight: bold;">
              <?= strtoupper(substr($job['company_name'], 0, 1)) ?>
            </div>
          <?php endif; ?>
          
          <div class="flex-grow-1">
            <h1 class="fw-bold mb-2"><?= htmlspecialchars($job['job_title']) ?></h1>
            <h5 class="mb-3"><?= htmlspecialchars($job['company_name']) ?></h5>
            
            <div class="d-flex flex-wrap gap-2">
              <?php if (!empty($job['location'])): ?>
                <span class="badge bg-white text-dark">
                  <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($job['location']) ?>
                </span>
              <?php endif; ?>
              
              <?php if (!empty($job['employment_type'])): ?>
                <span class="badge bg-white text-dark">
                  <i class="bi bi-briefcase"></i> <?= htmlspecialchars($job['employment_type']) ?>
                </span>
              <?php endif; ?>
              
              <?php if (!empty($job['salary_range'])): ?>
                <span class="badge bg-white text-dark">
                  <i class="bi bi-cash"></i> <?= htmlspecialchars($job['salary_range']) ?>
                </span>
              <?php endif; ?>
              
              <span class="badge bg-white text-dark">
                <i class="bi bi-calendar"></i> Posted <?= date('M d, Y', strtotime($job['posted_date'])) ?>
              </span>
              
              <span class="badge bg-white text-dark">
                <i class="bi bi-eye"></i> <?= number_format($job['view_count']) ?> views
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Job Content -->
<section class="py-5">
  <div class="container">
    <div class="row">
      
      <!-- Main Content -->
      <div class="col-lg-8">
        
        <!-- Job Description -->
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body p-4">
            <h4 class="fw-bold mb-3">
              <i class="bi bi-file-text text-primary"></i> Job Description
            </h4>
            <div class="job-content">
              <?= $job['job_description'] ?>
            </div>
          </div>
        </div>

        <!-- Requirements -->
        <?php if (!empty($job['requirements'])): ?>
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
              <h4 class="fw-bold mb-3">
                <i class="bi bi-list-check text-primary"></i> Requirements
              </h4>
              <div class="job-content">
                <?= $job['requirements'] ?>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- About Company -->
        <?php if (!empty($job['company_description'])): ?>
          <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
              <h4 class="fw-bold mb-3">
                <i class="bi bi-building text-primary"></i> About <?= htmlspecialchars($job['company_name']) ?>
              </h4>
              <p class="text-muted">
                <?= nl2br(htmlspecialchars($job['company_description'])) ?>
              </p>
              
              <?php if (!empty($job['website'])): ?>
                <a href="<?= htmlspecialchars($job['website']) ?>" 
                   target="_blank" 
                   class="btn btn-outline-primary btn-sm rounded-pill mt-2">
                  <i class="bi bi-globe"></i> Visit Website
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        
        <!-- Apply Now Card -->
        <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 20px;">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Apply for this position</h5>
            
            <?php if (isset($_SESSION['user_id'])): ?>
              <!-- Logged in user -->
              <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                To apply, please contact the company directly using the information below.
              </div>
            <?php else: ?>
              <!-- Guest user -->
              <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> 
                Please <a href="<?= BASE_URL ?>/?url=guest/login" class="alert-link">login</a> to view full contact details.
              </div>
            <?php endif; ?>

            <hr>

            <h6 class="fw-bold mb-3">Contact Information</h6>
            
            <?php if (!empty($job['contact_number'])): ?>
              <div class="mb-3">
                <small class="text-muted d-block">Phone</small>
                <strong>
                  <i class="bi bi-telephone"></i> 
                  <?php if (isset($_SESSION['user_id'])): ?>
                    <?= htmlspecialchars($job['contact_number']) ?>
                  <?php else: ?>
                    <span class="text-muted">Login to view</span>
                  <?php endif; ?>
                </strong>
              </div>
            <?php endif; ?>

            <?php if (!empty($job['address'])): ?>
              <div class="mb-3">
                <small class="text-muted d-block">Address</small>
                <strong>
                  <i class="bi bi-geo-alt"></i> 
                  <?= htmlspecialchars($job['address']) ?>
                </strong>
              </div>
            <?php endif; ?>

            <?php if (!empty($job['industry'])): ?>
              <div class="mb-3">
                <small class="text-muted d-block">Industry</small>
                <strong>
                  <i class="bi bi-building"></i> 
                  <?= htmlspecialchars($job['industry']) ?>
                </strong>
              </div>
            <?php endif; ?>

            <?php if (!empty($job['expiry_date'])): ?>
              <div class="mb-3">
                <small class="text-muted d-block">Application Deadline</small>
                <strong class="text-danger">
                  <i class="bi bi-calendar-x"></i> 
                  <?= date('M d, Y', strtotime($job['expiry_date'])) ?>
                </strong>
              </div>
            <?php endif; ?>

            <?php if (!isset($_SESSION['user_id'])): ?>
              <a href="<?= BASE_URL ?>/?url=guest/login" 
                 class="btn btn-primary w-100 rounded-pill fw-bold mt-3">
                <i class="bi bi-box-arrow-in-right"></i> Login to Apply
              </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Share Card -->
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Share this job</h6>
            <div class="d-flex gap-2">
              <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(BASE_URL . '/?url=guest/jobDetails&id=' . $job['id']) ?>" 
                 target="_blank" 
                 class="btn btn-outline-primary btn-sm flex-grow-1">
                <i class="bi bi-facebook"></i>
              </a>
              <a href="https://twitter.com/intent/tweet?url=<?= urlencode(BASE_URL . '/?url=guest/jobDetails&id=' . $job['id']) ?>&text=<?= urlencode($job['job_title'] . ' at ' . $job['company_name']) ?>" 
                 target="_blank" 
                 class="btn btn-outline-info btn-sm flex-grow-1">
                <i class="bi bi-twitter"></i>
              </a>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(BASE_URL . '/?url=guest/jobDetails&id=' . $job['id']) ?>" 
                 target="_blank" 
                 class="btn btn-outline-primary btn-sm flex-grow-1">
                <i class="bi bi-linkedin"></i>
              </a>
              <button onclick="copyJobLink()" 
                      class="btn btn-outline-secondary btn-sm flex-grow-1" 
                      title="Copy link">
                <i class="bi bi-link-45deg"></i>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- Similar Jobs Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h4 class="fw-bold mb-4">More opportunities from <?= htmlspecialchars($job['company_name']) ?></h4>
    <p class="text-muted">
      <a href="<?= BASE_URL ?>/?url=guest/careers" class="text-decoration-none">
        View all available positions <i class="bi bi-arrow-right"></i>
      </a>
    </p>
  </div>
</section>

<style>
.job-content {
  line-height: 1.8;
  color: #555;
}

.job-content ul, .job-content ol {
  padding-left: 1.5rem;
  margin-bottom: 1rem;
}

.job-content li {
  margin-bottom: 0.5rem;
}

.job-content h1, .job-content h2, .job-content h3, 
.job-content h4, .job-content h5, .job-content h6 {
  margin-top: 1.5rem;
  margin-bottom: 1rem;
  font-weight: 600;
}

.job-content p {
  margin-bottom: 1rem;
}

.breadcrumb {
  background: transparent;
  padding: 0;
  margin: 0;
}

.breadcrumb-item a {
  text-decoration: none;
}

.breadcrumb-item a:hover {
  text-decoration: underline;
}
</style>

<script>
function copyJobLink() {
  const url = window.location.href;
  navigator.clipboard.writeText(url).then(() => {
    alert('Job link copied to clipboard!');
  }).catch(err => {
    console.error('Failed to copy: ', err);
  });
}
</script>
