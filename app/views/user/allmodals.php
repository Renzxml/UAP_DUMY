<?php if (isset($user) && !empty($user)): ?>

<!-- ================= EDIT PERSONAL INFO MODAL ================= -->
<div class="modal fade" id="editPersonalInfoModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-success border-2">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Edit Personal Information</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="personalInfoForm" action="?url=user/updatePersonalInfo" method="POST" enctype="multipart/form-data">
                <div class="modal-body" style="max-height:70vh; overflow-y:auto;">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                    <!-- Profile Picture Upload -->
                    <div class="mb-4">
  <div class="d-flex flex-column align-items-center justify-content-center">
    <?php 
    $modalProfilePicture = !empty($user['profile_picture']) 
        ? BASE_URL . '/uploads/profile_pictures/' . htmlspecialchars(basename($user['profile_picture'])) 
        : BASE_URL . '/images/default_avatar.jpg'; 
    ?>
    <img 
        id="previewImage"
        src="<?= $modalProfilePicture ?>" 
        alt="Profile Picture"
        class="rounded-circle border border-success shadow-sm object-fit-cover"
        width="120" height="120"
        onerror="this.onerror=null; this.src='<?= BASE_URL . '/images/default_avatar.jpg' ?>'"
    />

    <div class="mt-3 w-75 text-center">
        <label for="profile_picture" class="form-label fw-bold text-success">Change Profile Picture</label>
        <input 
            type="file" class="form-control text-center" name="profile_picture" id="profile_picture"
            accept="image/*"
            onchange="previewProfilePicture(event)"
        >
    </div>
  </div>
</div>


                    <hr>

                    <!-- Personal Information Fields -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Middle Name</label>
                            <input type="text" class="form-control" name="middle_name" value="<?= htmlspecialchars($user['middle_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender">
                                <option value="Male" <?= ($user['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= ($user['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Birthdate</label>
                            <input type="date" class="form-control" name="birthdate" value="<?= htmlspecialchars($user['birthdate'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact_number" value="<?= htmlspecialchars($user['contact_number'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Emergency Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" value="<?= htmlspecialchars($user['contact_person'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Emergency Contact Number</label>
                            <input type="text" class="form-control" name="emergency_contact" value="<?= htmlspecialchars($user['emergency_contact'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year Graduated</label>
                            <input type="text" class="form-control" name="year_graduated" value="<?= htmlspecialchars($user['year_graduated'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Number</label>
                            <input type="text" class="form-control" name="student_no" value="<?= htmlspecialchars($user['student_no'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= EDIT PERSONAL RECORD MODAL ================= -->
<div class="modal fade" id="editPersonalRecordModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-success border-2">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Edit Personal Record</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="personalRecordForm" action="?url=user/updatePersonalRecord" method="POST">
                <div class="modal-body" style="max-height:70vh; overflow-y:auto;">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course</label>
                            <input type="text" class="form-control" name="course" value="<?= htmlspecialchars($user['course'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employment Status</label>
                            <select name="employment_status" class="form-select">
                                <option value="">-- Select Status --</option>
                                <option value="Employed" <?= ($user['employment_status'] ?? '') === 'Employed' ? 'selected' : '' ?>>Employed</option>
                                <option value="Unemployed" <?= ($user['employment_status'] ?? '') === 'Unemployed' ? 'selected' : '' ?>>Unemployed</option>
                                <option value="Unspecified" <?= ($user['employment_status'] ?? '') === 'Unspecified' ? 'selected' : '' ?>>Unspecified</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Job Title</label>
                            <input type="text" class="form-control" name="job_title" value="<?= htmlspecialchars($user['job_title'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" name="company_name" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City</label>
                            <select name="city_id" class="form-select" id="city_id">
                                <option value="">-- Select City --</option>
                                <?php foreach($cities as $city): ?>
                                    <option value="<?= $city['id'] ?>" <?= ($user['city_id'] ?? '') == $city['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($city['city_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Industry</label>
                            <select name="industry_id" class="form-select">
                                <option value="">-- Select Industry --</option>
                                <?php foreach($industries as $industry): ?>
                                    <option value="<?= $industry['id'] ?>" <?= ($user['industry_id'] ?? '') == $industry['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($industry['industry_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Job Field</label>
                            <select name="job_field_id" class="form-select">
                                <option value="">-- Select Job Field --</option>
                                <?php foreach($jobFields as $job): ?>
                                    <option value="<?= $job['id'] ?>" <?= ($user['job_field_id'] ?? '') == $job['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($job['job_field_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Map Section -->
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Set Job Location (Click on the map)</label>
                            <div id="jobMap" style="height: 300px; border-radius: 10px; border: 2px solid #198754;"></div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" class="form-control" name="latitude" id="latitude" value="<?= htmlspecialchars($user['latitude'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" class="form-control" name="longitude" id="longitude" value="<?= htmlspecialchars($user['longitude'] ?? '') ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================== LEAFLET JS + SWEETALERT ================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
let map, marker;

// Preview uploaded profile picture
function previewProfilePicture(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Map initialization
document.getElementById('editPersonalRecordModal').addEventListener('shown.bs.modal', function () {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const defaultLat = parseFloat(latInput.value) || 14.5995;
    const defaultLng = parseFloat(lngInput.value) || 120.9842;

    if (map) map.remove();

    map = L.map('jobMap').setView([defaultLat, defaultLng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    marker = L.marker([defaultLat, defaultLng]).addTo(map);

    map.on('click', e => {
        const { lat, lng } = e.latlng;
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
        marker.setLatLng([lat, lng]);
    });

    setTimeout(() => map.invalidateSize(), 300);
});

// Cleanup map on close
document.getElementById('editPersonalRecordModal').addEventListener('hidden.bs.modal', function () {
    if (map) {
        setTimeout(() => { map.remove(); map = null; }, 100);
    }
});

// Update map when city changes
document.getElementById('city_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const lat = parseFloat(selectedOption.getAttribute('data-lat'));
    const lng = parseFloat(selectedOption.getAttribute('data-lng'));
    if (!isNaN(lat) && !isNaN(lng) && map) {
        map.setView([lat, lng], 12);
        marker.setLatLng([lat, lng]);
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
    }
});


</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

  // ✅ For Personal Info Update
  const personalInfoForm = document.querySelector('#editPersonalInfoModal form');
  if (personalInfoForm) {
    personalInfoForm.addEventListener('submit', function(e) {
      e.preventDefault();

      Swal.fire({
        title: 'Save changes?',
        text: 'Your personal information will be updated.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, update it',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          personalInfoForm.submit();
        }
      });
    });
  }

  // ✅ For Personal Record Update
  const personalRecordForm = document.querySelector('#editPersonalRecordModal form');
  if (personalRecordForm) {
    personalRecordForm.addEventListener('submit', function(e) {
      e.preventDefault();

      Swal.fire({
        title: 'Save changes?',
        text: 'Your personal record will be updated.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, save',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          personalRecordForm.submit();
        }
      });
    });
  }

});
</script>




<?php endif; ?>
