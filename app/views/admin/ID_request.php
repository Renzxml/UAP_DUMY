<div>
    <!-- Shared Section -->
    <div class="bg-white shadow rounded-lg p-6 flex flex-col items-start w-full">
        <h3 id="section-title" class="text-lg font-semibold mb-4 text-left w-full">ID Request</h3>
        <p id="section-desc" class="text-gray-600 text-left w-full">Manage ID Requests here.</p>

        <input type="text" placeholder="Search..." class="mt-4 p-2 border border-gray-300 rounded w-full" id="search-input">

        <!-- Container that switches between table and cards -->
        <div id="content-container" class="mt-6 w-full">
            <!-- Table View -->
            <div id="table-view" class="overflow-x-auto">
                <table class="min-w-full bg-white text-left">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b text-left">Name</th>
                            <th class="py-2 px-4 border-b text-left">Contact Info</th>
                            <th class="py-2 px-4 border-b text-left">Status</th>
                            <th class="py-2 px-4 border-b text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php if (!empty($requests)): ?>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td class="py-2 px-4 border-b">
                                        <div class="flex items-center">
                                            <?php if (!empty($request['profile_picture'])): ?>
                                                <img src="<?= htmlspecialchars($request['profile_picture']) ?>" alt="Profile" class="w-8 h-8 rounded-full mr-2">
                                            <?php else: ?>
                                                <span class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center mr-2">
                                                    <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10 10a4 4 0 100-8 4 4 0 000 8zm0 2c-5 0-8 2.5-8 5v1a1 1 0 001 1h14a1 1 0 001-1v-1c0-2.5-3-5-8-5z"/>
                                                    </svg>
                                                </span>
                                            <?php endif; ?>
                                            <?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?>
                                        </div>
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        <div>
                                            <div><?= htmlspecialchars($request['contact_number']) ?></div>
                                            <div><?= htmlspecialchars($request['email']) ?></div>
                                        </div>
                                    </td>
                                    <td class="py-2 px-4 border-b"><?= htmlspecialchars($request['status']) ?></td>
                                    <td class="py-2 px-4 border-b">
                                        <button
                                            class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700"
                                            onclick='openModal(<?= json_encode([
                                                "id" => $request["id"],
                                                "first_name" => $request["first_name"],
                                                "last_name" => $request["last_name"],
                                                "email" => $request["email"],
                                                "contact_number" => $request["contact_number"],
                                                "status" => $request["status"]
                                            ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                        >View</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="py-2 px-4 border-b text-center text-gray-500">No ID requests found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="view-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
        <h4 class="text-xl font-semibold mb-4" id="modal-name"></h4>
        <div class="mb-2"><strong>Email:</strong> <span id="modal-email"></span></div>
        <div class="mb-2"><strong>Contact Number:</strong> <span id="modal-contact"></span></div>
        <div class="mb-2"><strong>Status:</strong> <span id="modal-status"></span></div>
        <div class="flex justify-end mt-6 space-x-2">
            <form id="approve-form" method="POST">
                <input type="hidden" name="approve" id="approve-id">
                <button type="submit"
                    class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Approve</button>
            </form>

            <form id="delete-form" method="POST">
                <input type="hidden" name="delete" id="delete-id">
                <button type="submit"
                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
            </form>

            <button onclick="closeModal()"
                class="bg-gray-400 text-white px-3 py-1 rounded hover:bg-gray-500">Close</button>
        </div>
    </div>
</div>

<script>
function openModal(request) {
    document.getElementById('modal-name').textContent = request.first_name + ' ' + request.last_name;
    document.getElementById('modal-email').textContent = request.email;
    document.getElementById('modal-contact').textContent = request.contact_number;
    document.getElementById('modal-status').textContent = request.status;

    // ✅ Assign ID values to hidden inputs instead of buttons
    document.getElementById('approve-id').value = request.id;
    document.getElementById('delete-id').value = request.id;

    document.getElementById('view-modal').classList.remove('hidden');
}

</script>
