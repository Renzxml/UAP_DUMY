<div class="bg-white shadow rounded-lg p-6 flex flex-col items-start w-full">
    <h3 id="section-title" class="text-lg font-semibold mb-4 text-left w-full">Admin Management</h3>
    <p id="section-desc" class="text-gray-600 text-left w-full">Manage Admin accounts here.</p>

     <button 
        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm"
        onclick="openAddAdminModal()">
        Add Admin
    </button>
    <!-- Search -->
    <input type="text" id="searchInput" placeholder="Search admin..." 
        class="mt-4 p-2 border border-gray-300 rounded w-full focus:ring-2 focus:ring-green-500 focus:outline-none">

    <!-- Dynamic Table -->
    <div id="content-container" class="mt-6 w-full">
        <div id="table-view" class="overflow-x-auto">
            <table class="min-w-full bg-white text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border-b">Name</th>
                        <th class="py-2 px-4 border-b">Email</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (count($admins) > 0): ?>
                        <?php foreach ($admins as $admin): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-2 px-4 border-b">
                                    <?= htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']) ?>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <?= htmlspecialchars($admin['email']) ?>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <?php if ($admin['is_active']): ?>
                                        <span class="text-green-600 font-semibold">Active</span>
                                    <?php else: ?>
                                        <span class="text-red-600 font-semibold">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <button 
                                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm"
                                        onclick="editAdmin(<?= $admin['id'] ?>)">
                                        Edit
                                    </button>
                                    <button 
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 ml-2 text-sm"
                                        onclick="deleteAdmin(<?= $admin['id'] ?>)">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-gray-500">No admins found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Optional Card View (future expansion) -->
        <div id="card-view" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    </div>
</div>



<!-- ================= ADD ADMIN MODAL ================= -->
<div id="addAdminModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-800" onclick="closeAddAdminModal()">&times;</button>
        <h3 class="text-lg font-semibold mb-4">Add New Admin</h3>
        <div id="addAdminMessage" class="text-sm mb-3"></div>
        <form id="addAdminForm" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                <input type="text" name="first_name" id="first_name" required class="mt-1 block w-full border border-gray-300 rounded p-2">
            </div>
            <div class="mb-3">
                <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                <input type="text" name="last_name" id="last_name" required class="mt-1 block w-full border border-gray-300 rounded p-2">
            </div>
            <div class="mb-3">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" required class="mt-1 block w-full border border-gray-300 rounded p-2">
            </div>
            <div class="flex justify-end">
                <button type="button" class="mr-2 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400" onclick="closeAddAdminModal()">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add Admin</button>
            </div>
        </form>
    </div>
</div>
<script>
 // 🔍 Simple search
document.getElementById("searchInput").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll("#table-body tr").forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});

// 🛠 Placeholder JS handlers with SweetAlert
function editAdmin(id) {
    // Example: Replace with modal or redirect
    Swal.fire({
        icon: 'info',
        title: 'Edit Admin',
        text: `Edit admin with ID: ${id}`,
    });
}

function deleteAdmin(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `?url=admin/delete_admin&id=${id}`;
        }
    });
}

// ✅ Modal control
function openAddAdminModal() {
    const modal = document.getElementById('addAdminModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAddAdminModal() {
    const modal = document.getElementById('addAdminModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// ✅ Add Admin form submission via AJAX with SweetAlert
const addAdminForm = document.getElementById("addAdminForm");

if (addAdminForm) {
    addAdminForm.addEventListener("submit", function (e) {
    e.preventDefault(); // prevent default form submit
    const formData = new FormData(addAdminForm);

    // ✅ Ask confirmation first
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to add this admin?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, add admin!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // ✅ If confirmed, proceed with AJAX
            fetch("?url=admin/add_admin_ajax", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    const tableBody = document.getElementById("table-body");
                    const newRow = document.createElement("tr");
                    newRow.classList.add("hover:bg-gray-50", "transition");
                    newRow.innerHTML = `
                        <td class="py-2 px-4 border-b">${data.admin.first_name} ${data.admin.last_name}</td>
                        <td class="py-2 px-4 border-b">${data.admin.email}</td>
                        <td class="py-2 px-4 border-b"><span class="text-red-600 font-semibold">Inactive</span></td>
                        <td class="py-2 px-4 border-b">
                            <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm" onclick="editAdmin(${data.admin.id})">Edit</button>
                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 ml-2 text-sm" onclick="deleteAdmin(${data.admin.id})">Delete</button>
                        </td>
                    `;
                    tableBody.prepend(newRow);

                    Swal.fire({
                        icon: 'success',
                        title: 'Admin Added!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    addAdminForm.reset();
                    closeAddAdminModal();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: data.message
                    });
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Could not connect to server, try again.'
                });
            });
        }
    });
});
}
</script>

