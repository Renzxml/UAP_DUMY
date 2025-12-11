<!-- Fade Animation -->
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
  animation: fadeIn 0.2s ease-out;
}
</style>
<div>
  <h2 class="text-2xl font-semibold mb-6">About Management</h2>

  <!-- Tabs -->
  <div class="bg-green-100 text-green-800 p-4 rounded mb-6 flex space-x-4">
    <button onclick="showTab('Officials')" id="btn-Officials"
      class="tab-btn bg-green-600 text-white px-4 py-2 rounded">University Officials</button>
    <button onclick="showTab('Contacts')" id="btn-Contacts"
      class="tab-btn bg-green-600 text-white px-4 py-2 rounded">Contact Us</button>
  </div>

  <!-- Shared Section -->
  <div class="bg-white shadow rounded-lg p-6 flex flex-col items-start w-full">
    <div class="flex justify-between items-center w-full">
      <div>
        <h3 id="section-title" class="text-lg font-semibold mb-1">University Officials</h3>
        <p id="section-desc" class="text-gray-600">Manage University Officials here.</p>
      </div>

      <!-- Add button -->
      <button id="openModalBtn"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
        + Add Official
      </button>
    </div>

    <!-- Dynamic Content Section -->
    <div id="dynamicContent" class="mt-10 w-full">
      <!-- Officials Table (default) -->
      <h3 class="text-xl font-semibold text-gray-800 mb-4">University Officials</h3>
      <table class="w-full border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <thead class="bg-green-100 text-green-800 text-sm uppercase tracking-wide">
          <tr>
            <th class="py-3 px-4 text-left">Photo</th>
            <th class="py-3 px-4 text-left">Name</th>
            <th class="py-3 px-4 text-left">Position</th>
            <th class="py-3 px-4 text-left">Type</th>
            <th class="py-3 px-4 text-left">Action</th>
          </tr>
        </thead>
        <tbody id="officialsTableBody" class="text-gray-700 text-base divide-y divide-gray-100"></tbody>
      </table>
    </div>
  </div>

  <!-- ADD OFFICIAL MODAL -->
  <div id="addOfficialModal"
    class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative animate-fadeIn">
      <button id="closeModalBtn"
        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>

      <h2 class="text-xl font-semibold mb-4">Add University Official</h2>

        <form id="addOfficialForm" id="" method="POST" enctype="multipart/form-data" class="space-y-4">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input type="text" name="first_name" class="mt-1 w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                <input type="text" name="last_name" class="mt-1 w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Middle Name</label>
                <input type="text" name="middle_name" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Suffix</label>
                <input type="text" name="suffix" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <!-- <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div> -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="3"
                class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Type</label>
                <select name="Type" class="mt-1 w-full border rounded-lg px-3 py-2" required>
                <option value="">Select Type</option>
                <option value="President">President</option>
                <option value="Officials">Officials</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Position</label>
                <input type="text" name="positions" placeholder="e.g. Vice President for Academic Affairs"
                class="mt-1 w-full border rounded-lg px-3 py-2" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Profile Image</label>
                <input type="file" name="image" accept="image/*"
                class="mt-1 w-full border rounded-lg px-3 py-2" required>
            </div>
            </div>

            <div class="pt-4 flex justify-end">
            <button type="button" id="cancelModalBtn"
                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 mr-2">Cancel</button>
            <button type="submit"
                class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">Add Official</button>
            </div>
        </form>
    </div>
  </div>

  <!-- EDIT OFFICIAL MODAL -->
  <div id="editOfficialModal"
    class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative animate-fadeIn">
      <button id="closeEditModalBtn"
        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>

      <h2 class="text-xl font-semibold mb-4">Edit Official</h2>
      <form id="editOfficialForm" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="id" id="edit-id">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">First Name</label>
            <input type="text" name="first_name" class="mt-1 w-full border rounded-lg px-3 py-2" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Last Name</label>
            <input type="text" name="last_name" class="mt-1 w-full border rounded-lg px-3 py-2" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Middle Name</label>
            <input type="text" name="middle_name" class="mt-1 w-full border rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Suffix</label>
            <input type="text" name="suffix" class="mt-1 w-full border rounded-lg px-3 py-2">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" class="mt-1 w-full border rounded-lg px-3 py-2">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="3"
              class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Type</label>
            <select name="Type" class="mt-1 w-full border rounded-lg px-3 py-2" required>
              <option value="">Select Type</option>
              <option value="President">President</option>
              <option value="Officials">Officials</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Position</label>
            <input type="text" name="positions" placeholder="e.g. Vice President for Academic Affairs"
              class="mt-1 w-full border rounded-lg px-3 py-2" required>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Profile Image</label>
            <input type="file" name="image" accept="image/*"
              class="mt-1 w-full border rounded-lg px-3 py-2">
          </div>
        </div>
        <div class="pt-4 flex justify-end">
          <button type="button" id="cancelEditModalBtn"
            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 mr-2">Cancel</button>
          <button type="submit"
            class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- CONTACT MODAL (Add/Edit) -->
<div id="contactModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
    <button onclick="closeContactModal()" class="absolute top-3 right-3 text-gray-400 text-2xl">&times;</button>
    <h2 class="text-xl font-semibold mb-4" id="contactModalTitle">Add Contact</h2>
    <form id="contactForm">
      <input type="hidden" name="id" id="contact-id">
      <input type="hidden" name="action" value="saveContact">

      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" class="w-full border rounded-lg px-3 py-2" required>
      </div>

      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" class="w-full border rounded-lg px-3 py-2" required>
      </div>

      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">Directory</label>
        <select name="directory" class="w-full border rounded-lg px-3 py-2" required>
          <option value="">Select Directory</option>
          <option value="college">College</option>
          <option value="office">Office</option>
        </select>
      </div>

      <div class="flex justify-end space-x-2">
        <button type="button" onclick="closeContactModal()" class="bg-gray-300 px-4 py-2 rounded">Cancel</button>
        <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded">Save</button>
      </div>
    </form>
  </div>
</div>


<script>
/* ---------- CONFIG ---------- */
const baseURL = "<?= BASE_URL ?>";   // make this global so every function can use it
const officialsData = <?php echo json_encode($officials ?? []); ?>;
const contactsData = <?php echo json_encode($contacts ?? []); ?>;
const ITEMS_PER_PAGE = 5;
let currentPage = 1;

/* ---------- CONTENT ---------- */
const content = {
  Officials: {
    title: "University Officials",
    desc: "Manage University Officials here.",
    type: "table",
    rows: `
      <h3 class='text-xl font-semibold text-gray-800 mb-4'>University Officials</h3>
      <table class='w-full border border-gray-200 rounded-lg shadow-sm overflow-hidden'>
        <thead class='bg-green-100 text-green-800 text-sm uppercase tracking-wide'>
          <tr>
            <th class='py-3 px-4 text-left'>Photo</th>
            <th class='py-3 px-4 text-left'>Name</th>
            <th class='py-3 px-4 text-left'>Position</th>
            <th class='py-3 px-4 text-left'>Type</th>
            <th class='py-3 px-4 text-left'>Action</th>
          </tr>
        </thead>
        <tbody id='officialsTableBody' class='text-gray-700 text-base divide-y divide-gray-100'></tbody>
      </table>`
  },

  Contacts: {
    title: "Contact Us",
    desc: "Manage Contact Us here.",
    type: "table",
    rows: `
      <div class='flex justify-between items-center mb-4'>
        <h3 class='text-xl font-semibold text-gray-800'>Contact Directory</h3>
        <button onclick='openContactModal()' class='bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700'>
          + Add Contact
        </button>
      </div>
      <table class='w-full border border-gray-200 rounded-lg shadow-sm overflow-hidden'>
        <thead class='bg-green-100 text-green-800 text-sm uppercase tracking-wide'>
          <tr>
            <th class='py-3 px-4 text-left'>Name</th>
            <th class='py-3 px-4 text-left'>Email</th>
            <th class='py-3 px-4 text-left'>Directory</th>
            <th class='py-3 px-4 text-left'>Action</th>
          </tr>
        </thead>
        <tbody id='contactsTableBody' class='text-gray-700 text-base divide-y divide-gray-100'></tbody>
      </table>
    `
  }
};
function renderContacts() {
  const tableBody = document.querySelector("#contactsTableBody"); // adjust ID if different
  if (!tableBody) return;

  tableBody.innerHTML = "";

  if (!Array.isArray(contactsData) || contactsData.length === 0) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="5" class="text-center text-gray-500 py-3">No contacts found.</td>
      </tr>`;
    return;
  }

  contactsData.forEach((contact) => {
    if (!contact || !contact.id) return; // prevent undefined entries

    const row = document.createElement("tr");
    row.innerHTML = `
      <td class="px-4 py-2">${contact.name ?? ""}</td>
      <td class="px-4 py-2">${contact.email ?? ""}</td>
      <td class="px-4 py-2 capitalize">${contact.directory ?? ""}</td>
      <td class="px-4 py-2 flex space-x-2">
        <button class="editContactBtn bg-yellow-500 text-white px-3 py-1 rounded" data-id="${contact.id}">Edit</button>
        <button class="deleteContactBtn bg-red-500 text-white px-3 py-1 rounded" data-id="${contact.id}">Delete</button>
      </td>
    `;
    tableBody.appendChild(row);
  });

  attachEditContactListeners();
  attachDeleteContactListeners();
}

document.getElementById("contactForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const form = e.currentTarget;
  const formData = new FormData(form);

  // 🔸 Important: add the required action
  formData.append("action", "saveContact");

  const isEdit = formData.get("id") !== "";
  const confirmText = isEdit ? "update this contact?" : "add this contact?";

  const confirmAction = await Swal.fire({
    title: isEdit ? "Update Contact?" : "Add Contact?",
    text: `Are you sure you want to ${confirmText}`,
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#16a34a",
    cancelButtonColor: "#6b7280",
    confirmButtonText: "Yes",
    cancelButtonText: "Cancel",
  });

  if (!confirmAction.isConfirmed) return;

  try {
    const resp = await fetch(`${baseURL}/?url=admin/admin_about_management`, {
      method: "POST",
      body: formData
    });

    const result = await resp.json();
    if (result.success) {
      if (isEdit) {
        const idx = contactsData.findIndex(c => String(c.id) === String(formData.get("id")));
        if (idx !== -1) {
          contactsData[idx].name = formData.get("name");
          contactsData[idx].email = formData.get("email");
          contactsData[idx].directory = formData.get("directory");
        }
      } else {
        // you can also push result.data if your backend returns it
        contactsData.push({
          id: result.id ?? Date.now(), // fallback for display
          name: formData.get("name"),
          email: formData.get("email"),
          directory: formData.get("directory")
        });
      }

      renderContacts();
      closeContactModal();
      Swal.fire({ icon: "success", title: "Success", text: isEdit ? "Contact updated." : "Contact added." });
    } else {
      Swal.fire({ icon: "error", title: "Failed", text: result.message ?? "Unable to save contact." });
    }
  } catch (err) {
    console.error("Save error:", err);
    Swal.fire({ icon: "error", title: "Error", text: "An error occurred while saving." });
  }
});

/* ---------- DELETE CONTACT (ALREADY RENDERED) ---------- */
function attachDeleteContactListeners() {
  document.querySelectorAll(".deleteContactBtn").forEach(button => {
    button.addEventListener("click", async (e) => {
      const id = e.currentTarget.dataset.id;

      const confirmDelete = await Swal.fire({
        title: "Delete Contact?",
        text: "This will permanently remove the contact.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Yes, delete",
      });

      if (!confirmDelete.isConfirmed) return;

      try {
        const resp = await fetch(`${baseURL}/?url=admin/admin_about_management`, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `action=deleteContact&id=${encodeURIComponent(id)}`
        });

        const result = await resp.json();
        if (result.success) {
          const idx = contactsData.findIndex(c => String(c.id) === String(id));
          if (idx !== -1) contactsData.splice(idx, 1);
          renderContacts();

          Swal.fire({ icon: "success", title: "Deleted", text: "Contact removed successfully." });
        } else {
          Swal.fire({ icon: "error", title: "Failed", text: "Failed to delete contact." });
        }
      } catch (err) {
        console.error("Delete error:", err);
        Swal.fire({ icon: "error", title: "Error", text: "An error occurred while deleting." });
      }
    });
  });
}
/* ---------- EDIT CONTACT BUTTON ---------- */
function attachEditContactListeners() {
  document.querySelectorAll(".editContactBtn").forEach(btn => {
    btn.addEventListener("click", () => {
      const contact = contactsData.find(c => c.id == btn.dataset.id);
      if (contact) openContactModal(contact);
    });
  });
}
/* ---------- RENDER / PAGINATION ---------- */
function renderOfficials(page = 1) {
  const tableBody = document.getElementById("officialsTableBody");
  if (!tableBody) return;
  tableBody.innerHTML = "";

  const sortedData = [...officialsData].sort((a, b) =>
    a.Type === "President" ? -1 : b.Type === "President" ? 1 : 0
  );

  const totalItems = sortedData.length;
  const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE) || 1;
  if (page < 1) page = 1;
  if (page > totalPages) page = totalPages;
  currentPage = page;

  const startIndex = (page - 1) * ITEMS_PER_PAGE;
  const pageData = sortedData.slice(startIndex, startIndex + ITEMS_PER_PAGE);

  pageData.forEach(person => {
    const fullName = `${person.first_name ?? ''} ${person.middle_name ? person.middle_name.charAt(0) + '.' : ''} ${person.last_name ?? ''} ${person.suffix ?? ''}`.trim();
    const imagePath = person.image 
      ? `${baseURL}/${person.image}` 
      : `${baseURL}/officials/default_avatar.jpg`;

    const row = document.createElement("tr");
    row.classList.add("border-b", "hover:bg-gray-50");
    row.innerHTML = `
      <td class="p-3">
        <img src="${imagePath}" alt="${fullName}" class="w-14 h-14 rounded-full object-cover border">
      </td>
      <td class="p-3 font-medium">${fullName}</td>
      <td class="p-3">${person.positions ?? ''}</td>
      <td class="p-3">${person.Type ?? ''}</td>
      <td class="p-3 flex space-x-2">
        <button class="editBtn bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600" data-id="${person.id}">Edit</button>
        <button class="deleteBtn bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700" data-id="${person.id}">Delete</button>
      </td>`;
    tableBody.appendChild(row);
  });

  attachEditListeners();
  attachDeleteListeners();
  renderPaginationControls(totalPages);
}

/* ---------- DELETE (with SweetAlert2) ---------- */
function attachDeleteListeners() {
  document.querySelectorAll(".deleteBtn").forEach(button => {
    button.addEventListener("click", async (e) => {
      const id = e.currentTarget.dataset.id;
      if (!id) {
        Swal.fire({
          icon: "error",
          title: "Missing ID",
          text: "Unable to delete. Missing ID.",
        });
        return;
      }

      const confirmDelete = await Swal.fire({
        title: "Are you sure?",
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Yes, delete it",
        cancelButtonText: "Cancel"
      });

      if (!confirmDelete.isConfirmed) return;

      try {
        const resp = await fetch(`${baseURL}/?url=admin/admin_about_management`, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `action=deleteOfficial&id=${encodeURIComponent(id)}`
        });

        const result = await resp.json();
        if (result.success) {
          const idx = officialsData.findIndex(p => String(p.id) === String(id));
          if (idx !== -1) officialsData.splice(idx, 1);
          renderOfficials(currentPage);

          Swal.fire({
            icon: "success",
            title: "Deleted!",
            text: "The official has been removed successfully.",
            confirmButtonColor: "#16a34a"
          });
        } else {
          Swal.fire({
            icon: "error",
            title: "Failed",
            text: "Failed to delete official.",
            confirmButtonColor: "#d33"
          });
        }
      } catch (err) {
        console.error("Delete error:", err);
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "An error occurred while deleting.",
          confirmButtonColor: "#d33"
        });
      }
    });
  });
}


/* ---------- EDIT LISTENERS ---------- */
function attachEditListeners() {
  document.querySelectorAll(".editBtn").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.id;
      const person = officialsData.find(p => p.id == id);
      if (!person) return;

      document.getElementById("edit-id").value = person.id;
      document.querySelector("#editOfficialModal [name='first_name']").value = person.first_name ?? '';
      document.querySelector("#editOfficialModal [name='last_name']").value = person.last_name ?? '';
      document.querySelector("#editOfficialModal [name='middle_name']").value = person.middle_name ?? '';
      document.querySelector("#editOfficialModal [name='suffix']").value = person.suffix ?? '';
      document.querySelector("#editOfficialModal [name='email']").value = person.email ?? '';
      document.querySelector("#editOfficialModal [name='description']").value = person.description ?? '';
      document.querySelector("#editOfficialModal [name='Type']").value = person.Type ?? '';
      document.querySelector("#editOfficialModal [name='positions']").value = person.positions ?? '';

      document.getElementById("editOfficialModal").classList.remove("hidden");
    });
  });
}

/* ---------- ADD OFFICIAL FORM (SweetAlert Confirmation) ---------- */
const addForm = document.getElementById("addOfficialForm");
if (addForm) {
  addForm.addEventListener("submit", async (e) => {
    e.preventDefault(); // 🛑 Prevents default form submit
    const formData = new FormData(addForm);

    // 🟡 Confirm before adding
    const confirmAdd = await Swal.fire({
      title: "Add Official?",
      text: "Are you sure you want to add this official?",
      icon: "question",
      showCancelButton: true,
      confirmButtonColor: "#16a34a",
      cancelButtonColor: "#6b7280",
      confirmButtonText: "Yes, add it",
      cancelButtonText: "Cancel"
    });

    if (!confirmAdd.isConfirmed) return;

    try {
      const resp = await fetch(`${baseURL}/?url=admin/admin_about_management`, {
        method: "POST",
        body: formData
      });

      const result = await resp.json();

      if (result.success) {
        Swal.fire({
          icon: "success",
          title: "Official Added",
          text: "The official has been added successfully.",
          confirmButtonColor: "#16a34a"
        }).then(() => {
          document.getElementById('addOfficialModal').classList.add('hidden');
          window.location.reload(); // or re-render without reload
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Failed",
          text: result.message ?? "Failed to add official. Please try again.",
          confirmButtonColor: "#d33"
        });
      }
    } catch (err) {
      console.error("Add error:", err);
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "An error occurred while adding.",
        confirmButtonColor: "#d33"
      });
    }
  });
}


/* ---------- ✅ SAVE CHANGES (EDIT FORM SUBMIT with confirmation) ---------- */
document.getElementById("editOfficialForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const form = e.currentTarget;
  const formData = new FormData(form);

  // 🟡 Confirm before saving
  const confirmSave = await Swal.fire({
    title: "Save changes?",
    text: "Are you sure you want to update this official's details?",
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#16a34a",
    cancelButtonColor: "#6b7280",
    confirmButtonText: "Yes, save it",
    cancelButtonText: "Cancel"
  });

  if (!confirmSave.isConfirmed) return;

  try {
    const resp = await fetch(`${baseURL}/?url=admin/admin_about_management`, {
      method: "POST",
      body: formData
    });

    const result = await resp.json();

    if (result.success) {
      Swal.fire({
        icon: "success",
        title: "Changes Saved",
        text: "Official details updated successfully.",
        confirmButtonColor: "#16a34a"
      }).then(() => {
        document.getElementById('editOfficialModal').classList.add('hidden');
        window.location.reload();
      });
    } else {
      Swal.fire({
        icon: "error",
        title: "Update Failed",
        text: "Please check your input or server logs.",
        confirmButtonColor: "#d33"
      });
    }
  } catch (err) {
    console.error("Update error:", err);
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "An error occurred while updating.",
      confirmButtonColor: "#d33"
    });
  }
});


/* ---------- PAGINATION CONTROLS ---------- */
function renderPaginationControls(totalPages) {
  const containerId = "paginationControls";
  let paginationContainer = document.getElementById(containerId);

  if (!paginationContainer) {
    paginationContainer = document.createElement("div");
    paginationContainer.id = containerId;
    paginationContainer.className = "flex justify-center items-center space-x-2 mt-4";
    document.getElementById("dynamicContent").appendChild(paginationContainer);
  }

  paginationContainer.innerHTML = "";

  const prevBtn = document.createElement("button");
  prevBtn.textContent = "Prev";
  prevBtn.className = "px-3 py-1 bg-gray-200 rounded hover:bg-gray-300";
  prevBtn.disabled = currentPage === 1;
  prevBtn.onclick = () => {
    if (currentPage > 1) {
      currentPage--;
      renderOfficials(currentPage);
    }
  };
  paginationContainer.appendChild(prevBtn);

  for (let i = 1; i <= totalPages; i++) {
    const pageBtn = document.createElement("button");
    pageBtn.textContent = i;
    pageBtn.className = `px-3 py-1 rounded ${i === currentPage ? "bg-green-600 text-white" : "bg-gray-200 hover:bg-gray-300"}`;
    pageBtn.onclick = () => {
      currentPage = i;
      renderOfficials(currentPage);
    };
    paginationContainer.appendChild(pageBtn);
  }

  const nextBtn = document.createElement("button");
  nextBtn.textContent = "Next";
  nextBtn.className = "px-3 py-1 bg-gray-200 rounded hover:bg-gray-300";
  nextBtn.disabled = currentPage === totalPages;
  nextBtn.onclick = () => {
    if (currentPage < totalPages) {
      currentPage++;
      renderOfficials(currentPage);
    }
  };
  paginationContainer.appendChild(nextBtn);
}

/* ---------- TAB SWITCH & INIT ---------- */
function showTab(tab) {
  const data = content[tab];
  document.getElementById("section-title").textContent = data.title;
  document.getElementById("section-desc").textContent = data.desc;
  document.getElementById("dynamicContent").innerHTML = data.rows;

  if (tab === "Officials") {
    document.getElementById("openModalBtn").classList.remove("hidden");
    renderOfficials(currentPage);
  } else {
    document.getElementById("openModalBtn").classList.add("hidden");
  }

  if (tab === "Contacts") {
    renderContacts();
  }
}

/* ---------- CONTACT MODAL HANDLERS ---------- */
function openContactModal(contact = null) {
  const modal = document.getElementById("contactModal");
  const form = document.getElementById("contactForm");

  form.reset();
  document.getElementById("contact-id").value = contact ? contact.id : "";
  document.getElementById("contactModalTitle").textContent = contact ? "Edit Contact" : "Add Contact";
  form.querySelector("[name='name']").value = contact ? contact.name : "";
  form.querySelector("[name='email']").value = contact ? contact.email : "";
  form.querySelector("[name='directory']").value = contact ? contact.directory : "";

  modal.classList.remove("hidden");
}

function closeContactModal() {
  document.getElementById("contactModal").classList.add("hidden");
}

/* init */
renderOfficials();

/* modal controls */
const modal = document.getElementById('addOfficialModal');
document.getElementById('openModalBtn').addEventListener('click', () => modal.classList.remove('hidden'));
document.getElementById('closeModalBtn').addEventListener('click', () => modal.classList.add('hidden'));
document.getElementById('cancelModalBtn').addEventListener('click', () => modal.classList.add('hidden'));

const editModal = document.getElementById('editOfficialModal');
document.getElementById('closeEditModalBtn').addEventListener('click', () => editModal.classList.add('hidden'));
document.getElementById('cancelEditModalBtn').addEventListener('click', () => editModal.classList.add('hidden'));
</script>
<script>
const CONTACTS_PER_PAGE = 5;
let contactsCurrentPage = 1;

function renderContacts(page = 1) {
  const tableBody = document.querySelector("#contactsTableBody");
  if (!tableBody) return;

  tableBody.innerHTML = "";

  const totalContacts = contactsData.length;
  const totalPages = Math.ceil(totalContacts / CONTACTS_PER_PAGE) || 1;
  if (page < 1) page = 1;
  if (page > totalPages) page = totalPages;
  contactsCurrentPage = page;

  const startIndex = (page - 1) * CONTACTS_PER_PAGE;
  const pageData = contactsData.slice(startIndex, startIndex + CONTACTS_PER_PAGE);

  if (pageData.length === 0) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="4" class="text-center text-gray-500 py-3">No contacts found.</td>
      </tr>`;
    renderContactsPagination(totalPages);
    return;
  }

  pageData.forEach((contact) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td class="px-4 py-2">${contact.name ?? ""}</td>
      <td class="px-4 py-2">${contact.email ?? ""}</td>
      <td class="px-4 py-2 capitalize">${contact.directory ?? ""}</td>
      <td class="px-4 py-2 flex space-x-2">
        <button class="editContactBtn bg-yellow-500 text-white px-3 py-1 rounded" data-id="${contact.id}">Edit</button>
        <button class="deleteContactBtn bg-red-500 text-white px-3 py-1 rounded" data-id="${contact.id}">Delete</button>
      </td>
    `;
    tableBody.appendChild(row);
  });

  attachEditContactListeners();
  attachDeleteContactListeners();
  renderContactsPagination(totalPages);
}

function renderContactsPagination(totalPages) {
  let paginationContainer = document.getElementById("contactsPaginationControls");
  if (!paginationContainer) {
    paginationContainer = document.createElement("div");
    paginationContainer.id = "contactsPaginationControls";
    paginationContainer.className = "flex justify-center items-center space-x-2 mt-4";
    document.querySelector("#dynamicContent").appendChild(paginationContainer);
  }

  paginationContainer.innerHTML = "";

  // Prev Button
  const prevBtn = document.createElement("button");
  prevBtn.textContent = "Prev";
  prevBtn.className = "px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50";
  prevBtn.disabled = contactsCurrentPage === 1;
  prevBtn.onclick = () => {
    if (contactsCurrentPage > 1) {
      contactsCurrentPage--;
      renderContacts(contactsCurrentPage);
    }
  };
  paginationContainer.appendChild(prevBtn);

  // Page Buttons
  for (let i = 1; i <= totalPages; i++) {
    const btn = document.createElement("button");
    btn.textContent = i;
    btn.className = `px-3 py-1 rounded ${i === contactsCurrentPage ? "bg-green-600 text-white" : "bg-gray-200 hover:bg-gray-300"}`;
    btn.onclick = () => {
      contactsCurrentPage = i;
      renderContacts(i);
    };
    paginationContainer.appendChild(btn);
  }

  // Next Button
  const nextBtn = document.createElement("button");
  nextBtn.textContent = "Next";
  nextBtn.className = "px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 disabled:opacity-50";
  nextBtn.disabled = contactsCurrentPage === totalPages;
  nextBtn.onclick = () => {
    if (contactsCurrentPage < totalPages) {
      contactsCurrentPage++;
      renderContacts(contactsCurrentPage);
    }
  };
  paginationContainer.appendChild(nextBtn);
}
</script>
