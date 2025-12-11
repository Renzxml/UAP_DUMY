<?php if (isset($user) && !empty($user)): ?>
<div class="container-fluid py-3">
  <div class="profile-wrapper d-flex">
    <!-- Overlay for mobile -->
    <div id="profile-overlay" class="profile-overlay"></div>

  <!-- Sidebar -->
<div id="profile-sidebar" class="sidebar">
  <div class="text-center mb-3">
  <?php
$imagePath = !empty($user['profile_picture'])
    ? BASE_URL . '/uploads/profile_pictures/' . htmlspecialchars(basename($user['profile_picture']))
    : BASE_URL . '/images/default_avatar.jpg';
?>

<img 
    src="<?= $imagePath ?>" 
    alt="Profile Picture" 
    class="rounded-circle border border-success shadow-sm object-fit-cover"
    width="150" height="150"
    onerror="this.onerror=null; this.src='<?= BASE_URL . '/images/default_avatar.jpg' ?>'"
>

    <h5 class="mt-2"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h5>
  </div>

      <!-- Sidebar nav -->
      <ul class="nav flex-column" id="profileTabs" role="tablist">
        <li class="nav-item">
          <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#personal-info" type="button" role="tab">
            <i class="bi bi-person-fill"></i> Personal Information
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="records-tab" data-bs-toggle="tab" data-bs-target="#records" type="button" role="tab">
            <i class="bi bi-folder-fill"></i> Personal Records
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#job-history" type="button" role="tab">
            <i class="bi bi-clock-history"></i> Job History
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="id-tab" data-bs-toggle="tab" data-bs-target="#digital-id" type="button" role="tab">
            <i class="bi bi-credit-card-2-front-fill"></i> Digital ID
          </button>
        </li>
        <li class="nav-item mt-3">
    <button class="nav-link text-danger" id="logout-tab" type="button">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</li>

      </ul>
    </div>

    <!-- Main Content -->
    <div class="profile-container tab-content flex-grow-1" id="profileTabsContent">
      <!-- Header -->
      <div class="profile-header d-flex align-items-center border-bottom mb-3">
        <button id="sidebarToggle" class="btn btn-outline-success d-md-none me-2">
          <i class="bi bi-list"></i>
        </button>
        <h3 class="fw-bold mb-0">Profile</h3>
      </div>

      <!-- ================= TAB 1: Personal Information ================= -->
      <div class="tab-pane fade show active" id="personal-info" role="tabpanel" aria-labelledby="info-tab">
        <div class="profile-section">
          <h5 class="section-title mb-3">Personal Information</h5>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">First Name</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Middle Name</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['middle_name'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Last Name</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" readonly>
            </div>
            
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Gender</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['gender'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Birthdate</label>
              <input type="text" class="form-control"
                value="<?= !empty($user['birthdate']) ? date('F j, Y', strtotime($user['birthdate'])) : '' ?>"
                readonly>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Contact Number</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['contact_number'] ?? '') ?>" readonly>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Address</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['address'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Emergency Contact Person</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['contact_person'] ?? '') ?>" readonly>
            </div>
          </div>
          

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Emergency Contact Number</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['emergency_contact'] ?? '') ?>" readonly>
            </div>
            
            <div class="col-md-6 mb-3">
              <label class="form-label">Year Graduated</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['year_graduated'] ?? '') ?>" readonly>
            </div>
          </div>
          <div class="row">
  <div class="col-md-6 mb-3">
    <label class="form-label">Student Number</label>
    <input type="text" class="form-control" value="<?= htmlspecialchars($user['student_no'] ?? '') ?>" readonly>
  </div>
</div>


          <div class="mt-4 d-flex justify-content-end gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editPersonalInfoModal">
              <i class="bi bi-pencil-square me-1"></i> Update Personal Info
            </button>
          </div>
        </div>
      </div>

      <!-- ================= TAB 2: Personal Records ================= -->
      <div class="tab-pane fade" id="records" role="tabpanel" aria-labelledby="records-tab">
        <div class="profile-section">
          <h5 class="section-title mb-3">Personal Records</h5>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Course/Program</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['course'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Employment Status</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['employment_status'] ?? '') ?>" readonly>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Job Title</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['job_title'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Company Name</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>" readonly>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">City</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['city_name'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Industry</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['industry_name'] ?? '') ?>" readonly>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Job Field</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['job_field_name'] ?? '') ?>" readonly>
            </div>
          </div>
          <div class="mt-4 d-flex justify-content-end gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editPersonalRecordModal">
              <i class="bi bi-pencil-square me-1"></i> Update Personal Record
            </button>
          </div>
        </div>
      </div>

   <!-- ================= TAB 3: Job History ================= -->
<div class="tab-pane fade" id="job-history" role="tabpanel" aria-labelledby="history-tab">
  <div class="profile-section">
    <h5 class="section-title mb-3">Job History</h5>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div id="jobHistoryContainer">
      <?php if (!empty($jobHistory)): ?>
        <table class="table table-bordered align-middle">
          <thead class="table-success text-center">
            <tr>
              <th>Job Title</th>
              <th>Company</th>
              <th>City</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($jobHistory as $job): ?>
              <tr>
                <td><?= htmlspecialchars($job['job_title']) ?></td>
                <td><?= htmlspecialchars($job['company_name']) ?></td>
                <td><?= htmlspecialchars($job['city_name']) ?></td>
                <td>
                  <span class="badge <?= $job['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                    <?= $job['is_active'] ? 'Active' : 'Inactive' ?>
                  </span>
                </td>
                <td class="text-center">
                  <form method="POST" action="?url=user/toggleJobStatus" class="d-inline">
                    <input type="hidden" name="action" value="toggle_job">
                    <input type="hidden" name="job_id" value="<?= $job['history_jobs_id'] ?>">
                    <input type="hidden" name="current_status" value="<?= $job['is_active'] ?>">
                    <button type="submit" class="btn btn-sm <?= $job['is_active'] ? 'btn-warning' : 'btn-success' ?>">
                      <?= $job['is_active'] ? 'Set Inactive' : 'Set Active' ?>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="alert alert-info">No job history available yet.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

            <!-- ================= TAB 4: Digital ID ================= -->
<div class="tab-pane fade" id="digital-id">
    <div class="profile-section">
        <h5 class="section-title mb-3">Digital ID</h5>

        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="flip-card" id="digitalIdCard">
                    <div class="flip-card-inner">

                        <!-- Digital ID Front -->
                        <div class="flip-card-front">
                            <img src="<?= BASE_URL ?>/images/id_ucc_front.png" alt="Digital ID Front" class="img-fluid">
                            <div class="card-overlay">

                                <!-- ✅ Profile Picture -->
                                <div class="id-profile-pic">
                                    <?php
                                    $digitalIdProfilePicture = !empty($user['profile_picture']) 
                                        ? BASE_URL . '/uploads/profile_pictures/' . htmlspecialchars(basename($user['profile_picture'])) 
                                        : BASE_URL . '/images/default_avatar.jpg';
                                    ?>
                                    <img 
                                        src="<?= $digitalIdProfilePicture ?>"
                                        alt="Profile Picture" 
                                        class="img-fluid rounded"
                                        onerror="this.onerror=null; this.src='<?= BASE_URL . '/images/default_avatar.jpg' ?>'">
                                </div>

                                <!-- ✅ Front Fields -->
                                <div class="name-field">
                                    <strong>Name:</strong><br>
                                    <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                                </div>

                                <div class="alumniid-field">
                                    <?= htmlspecialchars($user['id'] ?? 'N/A') ?>
                                </div>

                                <div class="contact-field">
                                    <strong>Contact:</strong><br>
                                    <?= htmlspecialchars($user['contact_number'] ?? 'N/A') ?>
                                </div>

                                <div class="address-field">
                                    <strong>Address:</strong><br>
                                    <?= htmlspecialchars($user['address'] ?? 'N/A') ?>
                                </div>

                                <div class="dob-field">
                                    <strong>Birthdate:</strong><br>
                                    <?= htmlspecialchars($user['birthdate'] ?? 'N/A') ?>
                                </div>
                            </div>
                        </div>

                        <!-- Digital ID Back -->
                        <div class="flip-card-back">
                            <img src="<?= BASE_URL ?>/images/id_ucc_back.png" alt="Digital ID Back" class="img-fluid">
                            <div class="card-overlay">

                                <div class="gender-field">
                                    <strong>Gender:</strong><br>
                                    <?= htmlspecialchars($user['gender'] ?? 'N/A') ?>
                                </div>

                                <!-- ✅ Combined Emergency Section -->
                                <div class="emergency-name-field">
                                    <strong>In case of emergency:</strong><br>
                                    <?= htmlspecialchars($user['contact_person'] ?? 'N/A') ?>
                                </div>

                                <div class="emergency-number-field">
                                    <?= htmlspecialchars($user['emergency_contact'] ?? 'N/A') ?>
                                </div>

                                <div class="qr-field mt-2">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=210x210&data=<?= urlencode($user['email'] ?? '') ?>" 
                                         alt="QR Code" 
                                         class="img-fluid rounded">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-3">
                    <button id="btnFront" class="btn btn-success btn-lg rounded-pill px-5 fw-bold me-3" onclick="showFront()">Front</button>
                    <button id="btnBack" class="btn btn-outline-success btn-lg rounded-pill px-5 fw-bold" onclick="showBack()">Back</button>
                </div>
            </div>
        </div>
    </div>
</div>


            <!-- ================= PRIVACY MODAL ================= -->
            <div class="modal fade" id="privacyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content shadow-lg border-success border-2">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Reminder Privacy Notice & Consent</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>By filling out this form, you agree to the collection, processing, and storage of your personal information by the University of Caloocan City in accordance with the Data Privacy Act of 2012 (RA 10173).</p>
                            <p>Your data will be used solely for alumni tracking, communication, event invitations, and related purposes.</p>
                            <p>Select "Continue" to provide consent for data collection and use as stated. Choose "Discard" if you do not wish to proceed.</p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Discard</button>
                            <button class="btn btn-success" data-bs-dismiss="modal">Continue</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php include 'allmodals.php'; ?>

        </div>
    </div>
</div>

<!-- ================= SCRIPTS ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('profile-sidebar');
    const overlay = document.getElementById('profile-overlay');
    const toggleBtn = document.getElementById('sidebarToggle');
    const personalRecordsTab = document.querySelector('[data-bs-target="#records"]');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        });
    }

    if (personalRecordsTab) {
        personalRecordsTab.addEventListener('click', () => {
            const modal = new bootstrap.Modal(document.getElementById('privacyModal'));
            modal.show();
        });
    }

  });

</script>

<!-- ================= SWEETALERT + BOOTSTRAP ================= -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/digitalid.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const logoutBtn = document.getElementById('logout-tab');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of your account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // ✅ FIX: Use the correct router URL
                    window.location.href = '<?= BASE_URL ?>/?url=user/logout';
                }
            });
        });
    }
});
</script>

<style>
/* ✅ Profile picture inside ID (fixed sizing & positioning) */
.card-overlay .id-profile-pic {
    position: absolute;
    top: 100px;
    left: 20px;
    text-align: left;
    z-index: 2;
}

.card-overlay .id-profile-pic img {
    width: 180px;
    height: 200px;
    object-fit: cover;
    border: 2px solid #198754;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

/* ================= FRONT SIDE ================= */
.card-overlay .name-field {
    position: absolute;
    top: 110px;
    left: 206px;
    text-align: left;
}

.card-overlay .alumniid-field {
    position: absolute;
    top: 80px;
    left: 460px;
    text-align: left;
}

.card-overlay .contact-field {
    position: absolute;
    top: 160px;
    left: 206px;
    text-align: left;
}

.card-overlay .address-field {
    position: absolute;
    top: 200px;
    left: 206px;
    text-align: left;
    width: 300px; /* prevents line breaks */
}

.card-overlay .dob-field {
    position: absolute;
    top: 240px;
    left: 206px;
    text-align: left;
}

/* ================= BACK SIDE ================= */
.card-overlay .gender-field {
    position: absolute;
    top: 85px;
    left: 30px;
    text-align: left;
}

.card-overlay .emergency-name-field {
    position: absolute;
    top: 135px;
    left: 30px;
    text-align: left;
}

.card-overlay .emergency-number-field {
    position: absolute;
    top: 185px;
    left: 30px;
    text-align: left;
}

/* ================= QR Code ================= */
.card-overlay .qr-field {
    position: absolute;
    bottom: 35px;
    right: 10px;
}

.card-overlay .qr-field img {
    width: 210px;
    height: 215px;
    object-fit: contain;
}
</style>


<?php else: ?>
<div class="alert alert-warning text-center my-5">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    No user data found.
</div>
<?php endif; ?>