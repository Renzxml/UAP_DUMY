<div>
    <h2 class="text-2xl font-semibold mb-6">Community Management</h2>

    <!-- Tabs -->
    <div class="bg-green-100 text-green-800 p-4 rounded mb-6 flex space-x-4">
        <button onclick="showTab('alumni')" id="btn-alumni"
            class="tab-btn bg-green-600 text-white px-4 py-2 rounded">Alumni</button>
        <button onclick="showTab('jobs')" id="btn-jobs"
            class="tab-btn bg-green-600 text-white px-4 py-2 rounded">Jobs Request</button>
        <button onclick="showTab('events')" id="btn-events"
            class="tab-btn bg-green-600 text-white px-4 py-2 rounded">Events</button>
        <button onclick="showTab('Announcments')" id="btn-events"
            class="tab-btn bg-green-600 text-white px-4 py-2 rounded">Announcements</button>
    </div>

    <!-- Shared Section -->
    <div class="bg-white shadow rounded-lg p-6 flex flex-col items-start w-full">
        <div class="flex justify-between w-full mb-4">
            <div>
                <h3 id="section-title" class="text-lg font-semibold mb-2 text-left">Alumni</h3>
                <p id="section-desc" class="text-gray-600 text-left">Manage alumni members here.</p>
            </div>

            <!-- Add Event Button -->
            <button id="add-event-btn" onclick="openAddEventModal()" 
                class="hidden bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Add Event
            </button>
            
              <button id="add-announcement-btn" onclick="openAddAnnouncementModal()" 
                  class="hidden bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                  Add Announcement
              </button>
        </div>

        <input 
  type="text" 
  id="eventSearch" 
  placeholder="Search..." 
  class="mt-2 p-2 border border-gray-300 rounded w-full">


        <!-- Container -->
        <div id="content-container" class="mt-6 w-full">
            <!-- Default Alumni table -->
            <div id="table-view" class="overflow-x-auto">
                <table class="min-w-full bg-white text-left">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b text-left">Name</th>
                            <th class="py-2 px-4 border-b text-left">Status</th>
                            <th class="py-2 px-4 border-b text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <tr>
                            <td class="py-2 px-4 border-b">John Doe</td>
                            <td class="py-2 px-4 border-b">Active</td>
                            <td class="py-2 px-4 border-b">
                                <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Edit</button>
                                <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 ml-2">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Card view -->
            <div id="card-view" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Dynamic cards will appear here -->
            </div>
            
            <!-- Jobs Request Table -->
<div id="jobs-view" class="hidden overflow-x-auto">
    <table class="min-w-full bg-white text-left border">
        <thead class="bg-green-600 text-white">
            <tr>
                <th class="py-2 px-4 border-b">Company Name</th>
                <th class="py-2 px-4 border-b">Email</th>
                <th class="py-2 px-4 border-b">Contact Person</th>
                <th class="py-2 px-4 border-b">Field</th>
                <th class="py-2 px-4 border-b">Status</th>
                <th class="py-2 px-4 border-b text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($jobs)): ?>
                <?php foreach ($jobs as $job): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['company_name']) ?></td>
                        <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['company_email_address']) ?></td>
                        <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['contact_person']) ?></td>
                        <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['field_industry']) ?></td>
                        <td class="py-2 px-4 border-b font-semibold 
                            <?= $job['status'] === 'approved' ? 'text-green-600' : ($job['status'] === 'rejected' ? 'text-red-600' : 'text-yellow-600') ?>">
                            <?= ucfirst($job['status']) ?>
                        </td>
                      <td class="py-2 px-4 border-b text-center">
    <div class="flex justify-center items-center space-x-2">
        <?php if ($job['status'] === 'pending'): ?>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $job['id'] ?>">
                <button type="submit" name="approve_job"
                    class="bg-green-600 text-white p-2 rounded hover:bg-green-700"
                    title="Approve">
                    <i class="fas fa-check"></i>
                </button>
            </form>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $job['id'] ?>">
                <button type="submit" name="reject_job"
                    class="bg-red-600 text-white p-2 rounded hover:bg-red-700"
                    title="Reject">
                    <i class="fas fa-times"></i>
                </button>
            </form>
        <?php elseif ($job['status'] === 'approved'): ?>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $job['id'] ?>">
                <button type="submit" name="delete_job"
                    class="bg-gray-600 text-white p-2 rounded hover:bg-gray-700"
                    title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        <?php else: ?>
            <span class="text-gray-500">—</span>
        <?php endif; ?>
    </div>
</td>


                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="py-4 text-center text-gray-500">No job requests found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

        </div>
    </div>
</div>

<!-- Add Event Modal -->
<div id="addEventModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button onclick="closeAddEventModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">✖</button>
        <h3 class="text-lg font-semibold mb-4">Add New Event</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="add_event" value="1">
            <input type="text" name="title" placeholder="Event Title" class="mb-3 w-full p-2 border rounded" required>
            <textarea name="description" placeholder="Event Description" class="mb-3 w-full p-2 border rounded" required></textarea>
            <input type="file" name="image" class="mb-3 w-full border rounded" accept="image/*">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">Save</button>
        </form>

    </div>
</div>

<!-- Edit Event Modal -->
<div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" enctype="multipart/form-data" id="editEventForm">
        <input type="hidden" name="update_event" value="1">
        <input type="hidden" name="id" id="event_id">

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" id="event_title" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" id="event_content" class="form-control" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" name="type" id="event_type" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" id="event_image" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Announcement Modal -->
<div class="modal fade" id="editAnnouncementModal" tabindex="-1" aria-labelledby="editAnnouncementModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editAnnouncementModalLabel">Edit Announcement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" enctype="multipart/form-data" id="editAnnouncementForm">
        <input type="hidden" name="update_announcement" value="1">
        <input type="hidden" name="id" id="announcement_id">

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" id="announcement_title" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" id="announcement_content" class="form-control" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" id="announcement_image" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Announcement Modal -->
<div id="addAnnouncementModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
    <button onclick="closeAddAnnouncementModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">✖</button>
    <h3 class="text-lg font-semibold mb-4">Add New Announcement</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="add_announcement" value="1">
      <input type="text" name="title" placeholder="Announcement Title" class="mb-3 w-full p-2 border rounded" required>
      <textarea name="content" placeholder="Announcement Content" class="mb-3 w-full p-2 border rounded" required></textarea>
      <input type="file" name="image" class="mb-3 w-full border rounded" accept="image/*">
      <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-full">Save</button>
    </form>
  </div>
</div>

<!-- Alumni Details Modal -->
<div id="alumniDetailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeAlumniDetailsModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl">✖</button>
        
        <h3 class="text-2xl font-semibold mb-6 text-green-700">Alumni Details</h3>
        
        <div id="alumniDetailsContent" class="space-y-4">
            <!-- Profile Picture -->
            <div class="flex justify-center mb-6">
                <img id="modal-profile-picture" src="" class="w-32 h-32 rounded-full object-cover border-4 border-green-500" alt="Profile">
            </div>

            <!-- Personal Information -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg mb-3 text-gray-700">Personal Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm text-gray-600">Full Name</label>
                        <p id="modal-full-name" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Student Number</label>
                        <p id="modal-student-no" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Email</label>
                        <p id="modal-email" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Contact Number</label>
                        <p id="modal-contact-number" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Birthdate</label>
                        <p id="modal-birthdate" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Gender</label>
                        <p id="modal-gender" class="font-medium"></p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600">Address</label>
                        <p id="modal-address" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Emergency Contact</label>
                        <p id="modal-emergency-contact" class="font-medium"></p>
                    </div>
                </div>
            </div>

            <!-- Educational Information -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg mb-3 text-gray-700">Educational Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm text-gray-600">Course</label>
                        <p id="modal-course" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Year Graduated</label>
                        <p id="modal-year-graduated" class="font-medium"></p>
                    </div>
                </div>
            </div>

            <!-- Employment Information -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg mb-3 text-gray-700">Employment Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm text-gray-600">Employment Status</label>
                        <p id="modal-employment-status" class="font-medium capitalize"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Company Name</label>
                        <p id="modal-company-name" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Job Title</label>
                        <p id="modal-job-title" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Account Status</label>
                        <p id="modal-is-active" class="font-medium"></p>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-lg mb-3 text-gray-700">System Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm text-gray-600">Member Since</label>
                        <p id="modal-created-at" class="font-medium"></p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Last Updated</label>
                        <p id="modal-updated-at" class="font-medium"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="closeAlumniDetailsModal()" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Close
            </button>
        </div>
    </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
<script>
Swal.fire({
    title: "Success!",
    text: "<?= addslashes($_SESSION['success']) ?>",
    icon: "success",
    timer: 1500,
    showConfirmButton: false
});
</script>
<?php unset($_SESSION['success']); endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
<script>
Swal.fire({
    title: "Error!",
    text: "<?= addslashes($_SESSION['error']) ?>",
    icon: "error"
});
</script>
<?php unset($_SESSION['error']); endif; ?>

<!-- ✅ JS SECTION -->
<script>
// ==============================================
// EVENT MODAL OPENING (EDIT)
// ==============================================
function openEditEventModal(id, title, content, type, image) {
    const idInput = document.getElementById('event_id');
    const titleInput = document.getElementById('event_title');
    const contentInput = document.getElementById('event_content');
    const typeInput = document.getElementById('event_type');

    if (!idInput || !titleInput || !contentInput) {
        console.error('Modal elements not found.');
        return;
    }

    idInput.value = id;
    titleInput.value = title;
    contentInput.value = content;
    typeInput.value = type || '';

    const modal = new bootstrap.Modal(document.getElementById('editEventModal'));
    modal.show();
}

// ==============================================
// DYNAMIC CONTENT HANDLING
// ==============================================
const content = {
  alumni: { 
    title: "Alumni", 
    desc: "Manage alumni members here.", 
    type: "table",
    data: <?= json_encode($alumni ?? []) ?> // ✅ Add alumni data
  },
  jobs: { title: "Jobs Request", desc: "Manage job requests here.", type: "jobs" }, // ✅ Added
  Announcments: {
      title: "Announcements",
      desc: "Manage announcements here.",
      type: "card",
      cards: <?= json_encode($announcements) ?>
  },
  events: {
      title: "Events",
      desc: "Manage events here.",
      type: "card",
      cards: <?= json_encode($events) ?>
  }
};

function renderAnnouncementCards(cards) {
  const cardContainer = document.getElementById('card-view');

  if (!cards || cards.length === 0) {
    cardContainer.innerHTML = `
      <div class="col-span-full text-center text-gray-500 py-6">
        No announcements found.
      </div>
    `;
    return;
  }

  cardContainer.innerHTML = cards.map(card => `
    <div class="bg-white border rounded-lg shadow p-4 flex flex-col">
      <img src="${card.image || '/public/images/b&wucc.jpg'}" 
           class="rounded-lg mb-4 w-full h-48 object-cover">
      <h4 class="font-semibold text-lg mb-2">${card.title}</h4>
      <p class="text-gray-600 mb-4">${card.content}</p>
      <div class="mt-auto flex space-x-2">
        <button class="btn btn-warning btn-sm" 
          onclick="openEditAnnouncementModal('${card.id}', '${card.title.replace(/'/g, "\\'")}', '${card.content.replace(/'/g, "\\'")}', '${card.image}')">
          Edit
        </button>
        <button class="btn btn-danger btn-sm" onclick="deleteAnnouncement(${card.id})">
          Delete
        </button>
      </div>
    </div>
  `).join('');
}
 function openEditAnnouncementModal(id, title, content, image) {
  const idInput = document.getElementById('announcement_id');
  const titleInput = document.getElementById('announcement_title');
  const contentInput = document.getElementById('announcement_content');

  if (!idInput || !titleInput || !contentInput) {
    console.error('Announcement modal elements not found.');
    return;
  }

  idInput.value = id;
  titleInput.value = title;
  contentInput.value = content;

  const modal = new bootstrap.Modal(document.getElementById('editAnnouncementModal'));
  modal.show();
}
function deleteAnnouncement(id) {
  Swal.fire({
    title: "Are you sure?",
    text: "This announcement will be permanently deleted.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete it!"
  }).then((result) => {
    if (result.isConfirmed) {
      const formData = new FormData();
      formData.append('delete_announcement', '1');
      formData.append('id', id);

     fetch('?url=admin/community_management', {

        method: 'POST',
        body: formData
      })
      .then(response => {
        if (!response.ok) throw new Error('Network error');
        return response.text();
      })
      .then(() => {
        Swal.fire({
          title: "Deleted!",
          text: "The announcement has been deleted.",
          icon: "success",
          timer: 1500,
          showConfirmButton: false
        }).then(() => location.reload());
      })
      .catch(err => {
        Swal.fire({
          title: "Error!",
          text: "Something went wrong while deleting.",
          icon: "error"
        });
        console.error(err);
      });
    }
  });
}
function openAddAnnouncementModal() {
    document.getElementById('addAnnouncementModal').classList.remove('hidden');
}

function closeAddAnnouncementModal() {
    document.getElementById('addAnnouncementModal').classList.add('hidden');
}


function showTab(tabId) {
  const tab = content[tabId];
  document.getElementById('section-title').innerText = tab.title;
  document.getElementById('section-desc').innerText = tab.desc;

  // Show correct Add button for current tab
  const addEventBtn = document.getElementById('add-event-btn');
  const addAnnouncementBtn = document.getElementById('add-announcement-btn');

  addEventBtn.classList.toggle('hidden', tabId !== 'events');
  addAnnouncementBtn.classList.toggle('hidden', tabId !== 'Announcments');

  // Switch between table, card, and jobs views
  const tableView = document.getElementById('table-view');
  const cardView = document.getElementById('card-view');
  const jobsView = document.getElementById('jobs-view');

  // Hide all views first
  tableView.classList.add('hidden');
  cardView.classList.add('hidden');
  jobsView.classList.add('hidden');

  if (tabId === 'alumni') {
    // ✅ Show alumni table
    tableView.classList.remove('hidden');
    renderAlumniTable(tab.data);
  } else if (tabId === 'jobs') {
    jobsView.classList.remove('hidden');
  } else if (tabId === 'events') {
    cardView.classList.remove('hidden');
    renderEventCards(tab.cards);
  } else if (tabId === 'Announcments') {
    cardView.classList.remove('hidden');
    renderAnnouncementCards(tab.cards);
  }
}

function renderAlumniTable(alumni) {
    const tableBody = document.getElementById('table-body');
    
    if (!alumni || alumni.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="3" class="py-4 text-center text-gray-500">No approved alumni found.</td>
            </tr>
        `;
        return;
    }

    tableBody.innerHTML = alumni.map(alum => {
        // ✅ Ensure proper profile picture path
        let profilePic = alum.profile_picture || '/images/default_avatar.jpg';
        
        // If it's NOT the default avatar and doesn't have a path, add the uploads path
        if (profilePic !== '/images/default_avatar.jpg' && 
            !profilePic.startsWith('/') && 
            !profilePic.startsWith('http') &&
            profilePic.indexOf('uploads/') !== 0) {
            profilePic = '/uploads/profile_pictures/' + profilePic;
        }
        
        return `
        <tr class="hover:bg-gray-50">
            <td class="py-2 px-4 border-b">
                <div class="flex items-center space-x-3">
                    <img src="${profilePic}" 
                         class="w-10 h-10 rounded-full object-cover" 
                         alt="${alum.full_name}"
                         onerror="this.src='/images/default_avatar.jpg'">
                    <div>
                        <div class="font-semibold">${alum.full_name}</div>
                        <div class="text-sm text-gray-500">${alum.email}</div>
                        ${alum.company_name ? `<div class="text-sm text-gray-500">${alum.company_name} - ${alum.job_title || ''}</div>` : ''}
                    </div>
                </div>
            </td>
            <td class="py-2 px-4 border-b">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    alum.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                }">
                    ${alum.is_active ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td class="py-2 px-4 border-b">
                <button onclick="viewAlumniDetails(${alum.id})" 
                    class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                    View
                </button>
            </td>
        </tr>
    `;
    }).join('');
}
// View Alumni Details Function
async function viewAlumniDetails(id) {
    debugLog('Fetching alumni details for ID:', id);
    showDebugOverlay(`Loading alumni #${id}`);

    try {
        const response = await fetch(`?url=admin/community_management&action=get_alumni&id=${id}`);
        
        if (!response.ok) {
            throw new Error('Failed to fetch alumni details');
        }

        const alumni = await response.json();
        
        if (!alumni) {
            Swal.fire({
                title: "Error!",
                text: "Alumni not found",
                icon: "error"
            });
            return;
        }

        // ✅ Ensure proper profile picture path
        let profilePic = alumni.profile_picture || '/images/default_avatar.jpg';
        
        // If it's NOT the default avatar and doesn't have a path, add the uploads path
        if (profilePic !== '/images/default_avatar.jpg' && 
            !profilePic.startsWith('/') && 
            !profilePic.startsWith('http') &&
            profilePic.indexOf('uploads/') !== 0) {
            profilePic = '/uploads/profile_pictures/' + profilePic;
        }

        // Populate modal fields
        document.getElementById('modal-profile-picture').src = profilePic;
        document.getElementById('modal-profile-picture').onerror = function() {
            this.src = '/images/default_avatar.jpg';
        };
        
        document.getElementById('modal-full-name').textContent = 
            `${alumni.first_name} ${alumni.middle_name || ''} ${alumni.last_name}`.trim();
        document.getElementById('modal-student-no').textContent = alumni.student_no || 'N/A';
        document.getElementById('modal-email').textContent = alumni.email || 'N/A';
        document.getElementById('modal-contact-number').textContent = alumni.contact_number || 'N/A';
        document.getElementById('modal-birthdate').textContent = alumni.birthdate || 'N/A';
        document.getElementById('modal-gender').textContent = alumni.gender || 'N/A';
        document.getElementById('modal-address').textContent = alumni.address || 'N/A';
        document.getElementById('modal-emergency-contact').textContent = alumni.emergency_contact || 'N/A';
        document.getElementById('modal-course').textContent = alumni.course || 'N/A';
        document.getElementById('modal-year-graduated').textContent = alumni.year_graduated || 'N/A';
        document.getElementById('modal-employment-status').textContent = alumni.employment_status || 'N/A';
        document.getElementById('modal-company-name').textContent = alumni.company_name || 'N/A';
        document.getElementById('modal-job-title').textContent = alumni.job_title || 'N/A';
        
        // Status badge
        const isActive = alumni.is_active ? 'Active' : 'Inactive';
        const statusColor = alumni.is_active ? 'text-green-600' : 'text-red-600';
        document.getElementById('modal-is-active').textContent = isActive;
        document.getElementById('modal-is-active').className = `font-medium ${statusColor}`;
        
        // Format dates
        document.getElementById('modal-created-at').textContent = 
            alumni.created_at ? new Date(alumni.created_at).toLocaleDateString() : 'N/A';
        document.getElementById('modal-updated-at').textContent = 
            alumni.updated_at ? new Date(alumni.updated_at).toLocaleDateString() : 'N/A';

        // Show modal
        document.getElementById('alumniDetailsModal').classList.remove('hidden');
        debugLog('Alumni modal opened successfully');
        
    } catch (error) {
        console.error('Error fetching alumni details:', error);
        Swal.fire({
            title: "Error!",
            text: "Failed to load alumni details",
            icon: "error"
        });
    }
}
// Close Alumni Details Modal
function closeAlumniDetailsModal() {
    document.getElementById('alumniDetailsModal').classList.add('hidden');
    debugLog('Alumni modal closed');
}

// Close modal on outside click
document.addEventListener('click', (e) => {
    const modal = document.getElementById('alumniDetailsModal');
    if (e.target === modal) {
        closeAlumniDetailsModal();
    }
});

function renderEventCards(cards) {
    const cardContainer = document.getElementById('card-view');
    if (cards.length === 0) {
        cardContainer.innerHTML = `
            <div class="col-span-full text-center text-gray-500 py-6">
                No events found.
            </div>
        `;
        return;
    }

    cardContainer.innerHTML = cards.map(card => `
        <div class="bg-white border rounded-lg shadow p-4 flex flex-col">
            <img src="${card.image || '/public/images/b&wucc.jpg'}" class="rounded-lg mb-4 w-full h-48 object-cover">
            <h4 class="font-semibold text-lg mb-2">${card.title}</h4>
            <p class="text-gray-600 mb-4">${card.content}</p>
            <div class="mt-auto flex space-x-2">
                <button class="btn btn-warning btn-sm" 
                    onclick="openEditEventModal('${card.id}', '${card.title.replace(/'/g, "\\'")}', '${card.content.replace(/'/g, "\\'")}', '${card.type}', '${card.image}')">
                    Edit
                </button>
                <button class="btn btn-danger btn-sm" onclick="deleteEvent(${card.id})">
                    Delete
                </button>
            </div>
        </div>
    `).join('');
}


// Delete confirmation + POST request
function deleteEvent(id) {
    if (confirm("Are you sure you want to delete this event?")) {
        const formData = new FormData();
        formData.append('delete_event', '1');
        formData.append('id', id);

        fetch('?url=admin/community_management', {
            method: 'POST',
            body: formData
        })
        .then(() => location.reload())
        .catch(err => console.error('Delete failed:', err));
    }
}

function deleteEvent(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This event will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('delete_event', '1');
            formData.append('id', id);

            fetch('?url=admin/community_management', {

                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Network error');
                return response.text();
            })
            .then(() => {
                Swal.fire({
                    title: "Deleted!",
                    text: "The event has been deleted.",
                    icon: "success",
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            })
            .catch(err => {
                Swal.fire({
                    title: "Error!",
                    text: "Something went wrong while deleting.",
                    icon: "error"
                });
                console.error(err);
            });
        }
    });
}
function openAddEventModal() {
    document.getElementById('addEventModal').classList.remove('hidden');
}

function closeAddEventModal() {
    document.getElementById('addEventModal').classList.add('hidden');
}

// ==============================================
// SEARCH FUNCTION FOR EVENTS
// ==============================================
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('eventSearch');

    searchInput.addEventListener('input', () => {
        const query = searchInput.value.toLowerCase();
        const currentTab = document.getElementById('section-title').innerText.toLowerCase();

        if (currentTab === 'alumni') {
            // ✅ Search alumni
            const filteredAlumni = content.alumni.data.filter(alum => 
                alum.full_name.toLowerCase().includes(query) || 
                alum.email.toLowerCase().includes(query) ||
                (alum.company_name && alum.company_name.toLowerCase().includes(query))
            );
            renderAlumniTable(filteredAlumni);
        } else if (currentTab === 'events') {
            // Search events
            const filteredEvents = content.events.cards.filter(card => 
                card.title.toLowerCase().includes(query) || 
                card.content.toLowerCase().includes(query)
            );
            renderEventCards(filteredEvents);
        }
    });
});
// Default tab
document.addEventListener('DOMContentLoaded', () => showTab('alumni'));
// ==============================================
// DEBUGGER SECTION
// ==============================================

// Turn this ON to log everything
const DEBUG_MODE = true;

// Helper: styled console log
function debugLog(label, data = null) {
    if (!DEBUG_MODE) return;
    console.log(`%c[DEBUG] ${label}`, 'color: #16a34a; font-weight: bold;', data ?? '');
}

// Helper: on-screen debug box (optional visual)
function showDebugOverlay(message) {
    if (!DEBUG_MODE) return;
    let dbg = document.getElementById('debug-overlay');
    if (!dbg) {
        dbg = document.createElement('div');
        dbg.id = 'debug-overlay';
        dbg.style.position = 'fixed';
        dbg.style.bottom = '10px';
        dbg.style.right = '10px';
        dbg.style.background = 'rgba(0,0,0,0.8)';
        dbg.style.color = '#0f0';
        dbg.style.padding = '8px 12px';
        dbg.style.borderRadius = '8px';
        dbg.style.fontSize = '12px';
        dbg.style.zIndex = '9999';
        document.body.appendChild(dbg);
    }
    dbg.textContent = `[DEBUG] ${message}`;
    setTimeout(() => dbg.remove(), 3000);
}

// ==============================================
// DEBUG HOOKS
// ==============================================

document.addEventListener('DOMContentLoaded', () => {
    debugLog('Page loaded');
    debugLog('Loaded events data:', content.events.cards);

    // Hook up modal open/close tracking
    const addBtn = document.getElementById('add-event-btn');
    if (addBtn) {
        addBtn.addEventListener('click', () => {
            debugLog('Add Event button clicked');
            showDebugOverlay('Opening Add Event Modal');
        });
    }

    const form = document.querySelector('#addEventModal form');
    if (form) {
        form.addEventListener('submit', e => {
            debugLog('Add Event form submitted');
            showDebugOverlay('Submitting Add Event form...');
        });
    }
});

// Wrap tab switching for debugging
const originalShowTab = showTab;
showTab = function(tabId) {
    debugLog(`Switching to tab: ${tabId}`);
    showDebugOverlay(`Tab: ${tabId}`);
    originalShowTab(tabId);
};

// Wrap renderEventCards
const originalRenderEventCards = renderEventCards;
renderEventCards = function(cards) {
    debugLog('Rendering event cards count:', cards?.length ?? 0);
    if (cards?.length === 0) {
        showDebugOverlay('No event cards found');
    }
    originalRenderEventCards(cards);
};

</script>
