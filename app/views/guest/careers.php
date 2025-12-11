<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Side -->
      <div class="col-lg-6 text-white mb-4 mb-lg-0">
        <h1 class="fw-bold">UCC Careers</h1>
        <p class="lead">
          Discover exciting career opportunities from our partner companies.<br>
          Connect with employers looking for talented UCC alumni.
        </p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="<?= BASE_URL ?>/?url=guest/login" class="btn btn-light fw-bold">
            👤 Alumni Login
          </a>
          <a href="<?= BASE_URL ?>/?url=guest/partnerLogin" class="btn btn-outline-light fw-bold">
            🏢 Partner Login
          </a>
          <a href="<?= BASE_URL ?>/?url=guest/applyPartner" class="btn fw-bold" style="background-color: #FF7F00; color: white;">
            🤝 Become a Partner
          </a>
        </div>
        <div class="mt-3 p-3 rounded" style="background-color: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
          <p class="mb-2"><strong>🎯 For Employers:</strong></p>
          <p class="mb-0 small">Partner with us to post job opportunities and connect with talented alumni. Get access to our exclusive partner portal with up to 3 job postings per month!</p>
        </div>
      </div>

      <!-- Right Side - Search & Filters -->
      <div class="col-lg-6">
        <div class="bg-white shadow rounded-4 p-4">
          <h4 class="fw-bold mb-3">
            <i class="bi bi-search"></i> Find Your Next Opportunity
          </h4>
          <form action="<?= BASE_URL ?>/?url=guest/careers" method="GET" id="jobSearchForm">
            <div class="mb-3">
              <input type="text" class="form-control rounded-pill" name="search" 
                     placeholder="Search by job title, company, or keyword" 
                     value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>

            <div class="row mb-3">
              <div class="col-md-6 mb-2 mb-md-0">
                <select class="form-select rounded-pill" name="employment_type">
                  <option value="">All Employment Types</option>
                  <option value="Full-time" <?= (isset($_GET['employment_type']) && $_GET['employment_type'] == 'Full-time') ? 'selected' : '' ?>>Full-time</option>
                  <option value="Part-time" <?= (isset($_GET['employment_type']) && $_GET['employment_type'] == 'Part-time') ? 'selected' : '' ?>>Part-time</option>
                  <option value="Contract" <?= (isset($_GET['employment_type']) && $_GET['employment_type'] == 'Contract') ? 'selected' : '' ?>>Contract</option>
                  <option value="Internship" <?= (isset($_GET['employment_type']) && $_GET['employment_type'] == 'Internship') ? 'selected' : '' ?>>Internship</option>
                </select>
              </div>
              <div class="col-md-6">
                <input type="text" class="form-control rounded-pill" name="location" 
                       placeholder="Location" 
                       value="<?= htmlspecialchars($_GET['location'] ?? '') ?>">
              </div>
            </div>

            <div class="mb-3">
              <select class="form-select rounded-pill" name="industry">
                <option value="">All Industries</option>
                <option value="IT" <?= (isset($_GET['industry']) && $_GET['industry'] == 'IT') ? 'selected' : '' ?>>Information Technology</option>
                <option value="Education" <?= (isset($_GET['industry']) && $_GET['industry'] == 'Education') ? 'selected' : '' ?>>Education</option>
                <option value="Healthcare" <?= (isset($_GET['industry']) && $_GET['industry'] == 'Healthcare') ? 'selected' : '' ?>>Healthcare</option>
                <option value="Finance" <?= (isset($_GET['industry']) && $_GET['industry'] == 'Finance') ? 'selected' : '' ?>>Finance</option>
                <option value="Engineering" <?= (isset($_GET['industry']) && $_GET['industry'] == 'Engineering') ? 'selected' : '' ?>>Engineering</option>
                <option value="Marketing" <?= (isset($_GET['industry']) && $_GET['industry'] == 'Marketing') ? 'selected' : '' ?>>Marketing</option>
                <option value="Other" <?= (isset($_GET['industry']) && $_GET['industry'] == 'Other') ? 'selected' : '' ?>>Other</option>
              </select>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn fw-bold rounded-pill flex-grow-1" style="background-color: #FF7F00; color: white;">
                <i class="bi bi-search"></i> Search Jobs
              </button>
              <a href="<?= BASE_URL ?>/?url=guest/careers" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-clockwise"></i> Clear
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Job Listings Section -->
<section class="py-5 bg-light">
  <div class="container">
    
    <!-- Results Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold mb-1">Available Positions</h3>
        <p class="text-muted mb-0">
          <?php if (isset($totalJobs)): ?>
            Showing <?= count($jobs) ?> of <?= $totalJobs ?> job<?= $totalJobs != 1 ? 's' : '' ?>
          <?php endif; ?>
        </p>
      </div>
    </div>

    <?php if (!empty($jobs)): ?>
      <div class="row g-4">
        <?php foreach ($jobs as $job): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0 hover-shadow" style="transition: all 0.3s;">
              <div class="card-body">
                <!-- Company Logo -->
                <div class="d-flex align-items-start mb-3">
                  <?php if (!empty($job['company_logo'])): ?>
                    <img src="<?= BASE_URL ?>uploads/partner_logos/<?= htmlspecialchars($job['company_logo']) ?>" 
                         alt="<?= htmlspecialchars($job['company_name']) ?>" 
                         class="rounded me-3" 
                         style="width: 50px; height: 50px; object-fit: contain;">
                  <?php else: ?>
                    <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-3" 
                         style="width: 50px; height: 50px; font-size: 24px; font-weight: bold;">
                      <?= strtoupper(substr($job['company_name'], 0, 1)) ?>
                    </div>
                  <?php endif; ?>
                  <div class="flex-grow-1">
                    <h5 class="card-title mb-1 fw-bold">
                      <?= htmlspecialchars($job['job_title']) ?>
                    </h5>
                    <p class="text-muted mb-0 small">
                      <?= htmlspecialchars($job['company_name']) ?>
                    </p>
                  </div>
                </div>

                <!-- Job Details -->
                <div class="mb-3">
                  <?php if (!empty($job['location'])): ?>
                    <span class="badge bg-light text-dark me-2 mb-2">
                      <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($job['location']) ?>
                    </span>
                  <?php endif; ?>
                  
                  <?php if (!empty($job['employment_type'])): ?>
                    <span class="badge bg-primary me-2 mb-2">
                      <?= htmlspecialchars($job['employment_type']) ?>
                    </span>
                  <?php endif; ?>
                  
                  <?php if (!empty($job['industry'])): ?>
                    <span class="badge bg-secondary me-2 mb-2">
                      <?= htmlspecialchars($job['industry']) ?>
                    </span>
                  <?php endif; ?>
                </div>

                <!-- Job Description Preview -->
                <p class="card-text text-muted small mb-3">
                  <?php 
                    $description = strip_tags($job['job_description']);
                    echo htmlspecialchars(substr($description, 0, 120)) . (strlen($description) > 120 ? '...' : '');
                  ?>
                </p>

                <!-- Footer -->
                <div class="d-flex justify-content-between align-items-center">
                  <small class="text-muted">
                    <i class="bi bi-calendar"></i> 
                    <?= date('M d, Y', strtotime($job['posted_date'])) ?>
                  </small>
                  <a href="<?= BASE_URL ?>/?url=guest/jobDetails&id=<?= $job['id'] ?>" 
                     class="btn btn-sm btn-outline-primary rounded-pill">
                    View Details <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
        <nav aria-label="Job listings pagination" class="mt-5">
          <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="<?= BASE_URL ?>/?url=guest/careers&page=<?= $page - 1 ?><?= !empty($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '' ?><?= !empty($_GET['employment_type']) ? '&employment_type=' . urlencode($_GET['employment_type']) : '' ?><?= !empty($_GET['location']) ? '&location=' . urlencode($_GET['location']) : '' ?><?= !empty($_GET['industry']) ? '&industry=' . urlencode($_GET['industry']) : '' ?>">
                  Previous
                </a>
              </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= BASE_URL ?>/?url=guest/careers&page=<?= $i ?><?= !empty($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '' ?><?= !empty($_GET['employment_type']) ? '&employment_type=' . urlencode($_GET['employment_type']) : '' ?><?= !empty($_GET['location']) ? '&location=' . urlencode($_GET['location']) : '' ?><?= !empty($_GET['industry']) ? '&industry=' . urlencode($_GET['industry']) : '' ?>">
                  <?= $i ?>
                </a>
              </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
              <li class="page-item">
                <a class="page-link" href="<?= BASE_URL ?>/?url=guest/careers&page=<?= $page + 1 ?><?= !empty($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '' ?><?= !empty($_GET['employment_type']) ? '&employment_type=' . urlencode($_GET['employment_type']) : '' ?><?= !empty($_GET['location']) ? '&location=' . urlencode($_GET['location']) : '' ?><?= !empty($_GET['industry']) ? '&industry=' . urlencode($_GET['industry']) : '' ?>">
                  Next
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      <?php endif; ?>

    <?php else: ?>
      <!-- No Jobs Found -->
      <div class="text-center py-5">
        <i class="bi bi-briefcase" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">No jobs found</h4>
        <p class="text-muted">Try adjusting your search filters or check back later for new opportunities.</p>
        <a href="<?= BASE_URL ?>/?url=guest/careers" class="btn btn-primary rounded-pill mt-3">
          <i class="bi bi-arrow-clockwise"></i> Clear Filters
        </a>
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- Call to Action Section -->
<section class="py-5" style="background-color: #f8f9fa;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <h3 class="fw-bold mb-2">Are you an employer?</h3>
        <p class="text-muted mb-0">
          Partner with UCC Alumni Portal to post job opportunities and connect with our talented alumni network.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="<?= BASE_URL ?>/?url=guest/applyPartner" class="btn btn-lg fw-bold rounded-pill" style="background-color: #FF7F00; color: white;">
          🤝 Become a Partner
        </a>
      </div>
    </div>
  </div>
</section>

<style>
.hover-shadow:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.card-title {
  color: #333;
  font-size: 1.1rem;
}

.badge {
  font-weight: 500;
  padding: 0.4em 0.8em;
}
</style>
