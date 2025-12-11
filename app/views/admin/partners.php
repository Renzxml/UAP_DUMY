<div class="bg-white shadow rounded-lg p-6 flex flex-col items-start w-full">
    <h3 id="section-title" class="text-lg font-semibold mb-4 text-left w-full">Partner Management</h3>
    <p id="section-desc" class="text-gray-600 text-left w-full">Manage partner applications and accounts here.</p>

    <!-- Filters -->
    <div class="flex gap-4 mt-4 w-full">
        <div class="flex-1">
            <input type="text" id="searchInput" placeholder="Search partners..." 
                class="p-2 border border-gray-300 rounded w-full focus:ring-2 focus:ring-green-500 focus:outline-none">
        </div>
        <div>
            <select id="statusFilter" class="p-2 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="">All Status</option>
                <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'selected' : '' ?>>Pending</option>
                <option value="approved" <?= (isset($_GET['status']) && $_GET['status'] === 'approved') ? 'selected' : '' ?>>Approved</option>
                <option value="rejected" <?= (isset($_GET['status']) && $_GET['status'] === 'rejected') ? 'selected' : '' ?>>Rejected</option>
                <option value="suspended" <?= (isset($_GET['status']) && $_GET['status'] === 'suspended') ? 'selected' : '' ?>>Suspended</option>
            </select>
        </div>
    </div>

    <!-- Partners Table -->
    <div id="content-container" class="mt-6 w-full">
        <div id="table-view" class="overflow-x-auto">
            <table class="min-w-full bg-white text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border-b">Company Name</th>
                        <th class="py-2 px-4 border-b">Email</th>
                        <th class="py-2 px-4 border-b">Contact Person</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Applied Date</th>
                        <th class="py-2 px-4 border-b">Jobs Count</th>
                        <th class="py-2 px-4 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php if (count($partners) > 0): ?>
                        <?php foreach ($partners as $partner): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-2 px-4 border-b">
                                    <?= htmlspecialchars($partner['company_name']) ?>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <?= htmlspecialchars($partner['email']) ?>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <?= htmlspecialchars($partner['contact_person']) ?>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <?php
                                    $statusColors = [
                                        'pending' => 'text-yellow-600 bg-yellow-100',
                                        'approved' => 'text-green-600 bg-green-100',
                                        'rejected' => 'text-red-600 bg-red-100',
                                        'suspended' => 'text-gray-600 bg-gray-100'
                                    ];
                                    $statusClass = $statusColors[$partner['status']] ?? 'text-gray-600';
                                    ?>
                                    <span class="px-2 py-1 rounded text-xs font-semibold <?= $statusClass ?>">
                                        <?= ucfirst($partner['status']) ?>
                                    </span>
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <?= date('M d, Y', strtotime($partner['created_at'])) ?>
                                </td>
                                <td class="py-2 px-4 border-b text-center">
                                    <?= $partner['total_jobs'] ?? 0 ?> (<?= $partner['active_jobs'] ?? 0 ?> active)
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <div class="flex gap-2">
                                        <button 
                                            class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm"
                                            onclick="viewPartnerDetails(<?= $partner['id'] ?>)">
                                            View
                                        </button>
                                        
                                        <?php if ($partner['status'] === 'pending'): ?>
                                            <button 
                                                class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm"
                                                onclick="openApprovalModal(<?= $partner['id'] ?>)">
                                                Approve
                                            </button>
                                            <button 
                                                class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm"
                                                onclick="openRejectionModal(<?= $partner['id'] ?>)">
                                                Reject
                                            </button>
                                        <?php elseif ($partner['status'] === 'approved'): ?>
                                            <button 
                                                class="bg-orange-600 text-white px-3 py-1 rounded hover:bg-orange-700 text-sm"
                                                onclick="suspendPartner(<?= $partner['id'] ?>)">
                                                Suspend
                                            </button>
                                        <?php elseif ($partner['status'] === 'suspended'): ?>
                                            <button 
                                                class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm"
                                                onclick="reactivatePartner(<?= $partner['id'] ?>)">
                                                Reactivate
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">No partners found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Approval Modal -->
<div id="approvalModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative max-h-[90vh] overflow-y-auto">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 text-2xl" onclick="closeApprovalModal()">&times;</button>
        <h3 class="text-lg font-semibold mb-4">Approve Partner Application</h3>
        
        <div id="partnerDetailsContainer" class="mb-4">
            <p class="text-gray-500">Loading partner details...</p>
        </div>
        
        <form id="approvalForm" method="post" action="?url=admin/approvePartner">
            <input type="hidden" name="partner_id" id="approval_partner_id">
            
            <div class="mb-3">
                <label for="approval_notes" class="block text-sm font-medium text-gray-700">Admin Notes (Optional)</label>
                <textarea name="notes" id="approval_notes" rows="3" 
                    class="mt-1 block w-full border border-gray-300 rounded p-2"
                    placeholder="Internal notes about this approval..."></textarea>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded p-3 mb-4">
                <p class="text-sm text-yellow-800">
                    <strong>Note:</strong> Approving this partner will:
                </p>
                <ul class="list-disc list-inside text-sm text-yellow-700 mt-2">
                    <li>Generate login credentials</li>
                    <li>Send approval email with credentials</li>
                    <li>Grant access to partner portal</li>
                    <li>Allow posting up to 3 jobs per month</li>
                </ul>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400" onclick="closeApprovalModal()">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Approve Partner</button>
            </div>
        </form>
    </div>
</div>

<!-- Rejection Modal -->
<div id="rejectionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 text-2xl" onclick="closeRejectionModal()">&times;</button>
        <h3 class="text-lg font-semibold mb-4">Reject Partner Application</h3>
        
        <form id="rejectionForm" method="post" action="?url=admin/rejectPartner">
            <input type="hidden" name="partner_id" id="rejection_partner_id">
            
            <div class="mb-3">
                <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Rejection Reason *</label>
                <textarea name="rejection_reason" id="rejection_reason" rows="4" required
                    class="mt-1 block w-full border border-gray-300 rounded p-2"
                    placeholder="Please provide a reason for rejection..."></textarea>
                <p class="text-xs text-gray-500 mt-1">This reason will be sent to the applicant via email.</p>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400" onclick="closeRejectionModal()">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Reject Application</button>
            </div>
        </form>
    </div>
</div>

<script>
// Search functionality
document.getElementById("searchInput").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll("#table-body tr").forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});

// Status filter
document.getElementById("statusFilter").addEventListener("change", function () {
    const status = this.value;
    if (status) {
        window.location.href = `?url=admin/partners&status=${status}`;
    } else {
        window.location.href = `?url=admin/partners`;
    }
});

// View partner details
function viewPartnerDetails(id) {
    window.location.href = `?url=admin/partnerDetails&id=${id}`;
}

// Open approval modal
function openApprovalModal(partnerId) {
    document.getElementById('approval_partner_id').value = partnerId;
    
    // Fetch partner details
    fetch(`?url=admin/getPartnerDetails&id=${partnerId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const partner = data.partner;
                document.getElementById('partnerDetailsContainer').innerHTML = `
                    <div class="bg-gray-50 rounded p-4">
                        <h4 class="font-semibold mb-2">Partner Information</h4>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div><strong>Company:</strong> ${partner.company_name}</div>
                            <div><strong>Email:</strong> ${partner.email}</div>
                            <div><strong>Contact Person:</strong> ${partner.contact_person}</div>
                            <div><strong>Phone:</strong> ${partner.contact_number}</div>
                            <div><strong>Company Type:</strong> ${partner.company_type || 'N/A'}</div>
                            <div><strong>Industry:</strong> ${partner.industry || 'N/A'}</div>
                        </div>
                        ${partner.company_description ? `
                            <div class="mt-2">
                                <strong>Description:</strong>
                                <p class="text-gray-600">${partner.company_description}</p>
                            </div>
                        ` : ''}
                    </div>
                `;
            } else {
                document.getElementById('partnerDetailsContainer').innerHTML = `
                    <p class="text-red-500">Failed to load partner details</p>
                `;
            }
        })
        .catch(err => {
            console.error(err);
            document.getElementById('partnerDetailsContainer').innerHTML = `
                <p class="text-red-500">Error loading partner details</p>
            `;
        });
    
    const modal = document.getElementById('approvalModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeApprovalModal() {
    const modal = document.getElementById('approvalModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Open rejection modal
function openRejectionModal(partnerId) {
    document.getElementById('rejection_partner_id').value = partnerId;
    const modal = document.getElementById('rejectionModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeRejectionModal() {
    const modal = document.getElementById('rejectionModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Suspend partner
function suspendPartner(partnerId) {
    Swal.fire({
        title: 'Suspend Partner?',
        text: "This will deactivate all their active job postings. They won't be able to log in.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f97316',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, suspend partner'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '?url=admin/suspendPartner';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'partner_id';
            input.value = partnerId;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Reactivate partner
function reactivatePartner(partnerId) {
    Swal.fire({
        title: 'Reactivate Partner?',
        text: "This will restore their access to the partner portal.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, reactivate'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '?url=admin/reactivatePartner';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'partner_id';
            input.value = partnerId;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Show success/error messages
<?php if (isset($_SESSION['success'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '<?= $_SESSION['success'] ?>',
        timer: 3000,
        showConfirmButton: false
    });
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '<?= $_SESSION['error'] ?>',
        timer: 3000,
        showConfirmButton: false
    });
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
</script>
