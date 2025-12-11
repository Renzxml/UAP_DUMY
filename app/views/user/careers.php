<?php
// ===== Pagination Logic =====
$itemsPerPage = 6; // number of cards per page
$totalItems = count($career);
$totalPages = ceil($totalItems / $itemsPerPage);
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$startIndex = ($currentPage - 1) * $itemsPerPage;
$paginatedCareers = array_slice($career, $startIndex, $itemsPerPage);
?>

<div class="container my-5">
  <h2 class="fw-bold mb-4">Careers</h2>

  <!-- Tabs -->
  <ul class="nav nav-tabs mb-4" id="careerTabs">
    <li class="nav-item">
      <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#openings"> 
        <i class="bi bi-briefcase-fill"></i> Job Offers
      </button>
    </li>
  </ul>

  <!-- Tab Content -->
  <div class="tab-content">
    <!-- Open Positions -->
    <div class="tab-pane fade show active" id="openings">
      <div class="row g-4">
        <?php if (!empty($paginatedCareers)): ?>
          <?php foreach ($paginatedCareers as $careers): ?>
            <div class="col-md-4">
              <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title text-success">
                    <?= htmlspecialchars($careers['company_name']) ?>
                  </h5>
                  <p class="card-text text-muted mb-2">
                    <strong>Type:</strong> <?= htmlspecialchars($careers['company_type']) ?><br>
                    <strong>Industry:</strong> <?= htmlspecialchars($careers['field_industry']) ?>
                  </p>
                  <p class="card-text small text-secondary">
                    <?= nl2br(htmlspecialchars($careers['message'])) ?>
                  </p>
                  <div class="mt-auto">
                    <button 
                      class="btn btn-outline-success w-100"
                      data-bs-toggle="modal"
                      data-bs-target="#careerModal<?= $careers['id'] ?>">
                      <i class="bi bi-eye-fill"></i> View Details
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Modal for Each Career -->
            <div class="modal fade" id="careerModal<?= $careers['id'] ?>" tabindex="-1" aria-labelledby="careerModalLabel<?= $careers['id'] ?>" aria-hidden="true" data-bs-backdrop="false">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="careerModalLabel<?= $careers['id'] ?>">
                      <?= htmlspecialchars($careers['company_name']) ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p><strong>Contact Person:</strong> <?= htmlspecialchars($careers['contact_person']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($careers['company_email_address']) ?></p>
                    <p><strong>Contact Number:</strong> <?= htmlspecialchars($careers['contact_number']) ?></p>
                    <p><strong>Company Type:</strong> <?= htmlspecialchars($careers['company_type']) ?></p>
                    <p><strong>Industry:</strong> <?= htmlspecialchars($careers['field_industry']) ?></p>
                    <hr>
                    <h6 class="fw-bold">Job Description</h6>
                    <p><?= nl2br(htmlspecialchars($careers['message'])) ?></p>

                    <?php if (!empty($careers['comment'])): ?>
                      <hr>
                      <h6 class="fw-bold text-success">Admin Comment</h6>
                      <p class="fst-italic"><?= nl2br(htmlspecialchars($careers['comment'])) ?></p>
                    <?php endif; ?>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-success">Add Resume</button>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted text-center">No job offers available at the moment.</p>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
          <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                <a class="page-link" href="?url=user/careers&page=<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
