<div class="bg-white shadow rounded-lg p-6">
    <!-- Header with Back Button -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="text-2xl font-semibold">Partner Details</h3>
            <p class="text-gray-600">Complete information about <?= htmlspecialchars($partner['company_name']) ?></p>
        </div>
        <a href="?url=admin/partners" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Back to Partners
        </a>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        <?php
        $statusColors = [
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'approved' => 'bg-green-100 text-green-800 border-green-300',
            'rejected' => 'bg-red-100 text-red-800 border-red-300',
            'suspended' => 'bg-gray-100 text-gray-800 border-gray-300'
        ];
        $statusClass = $statusColors[$partner['status']] ?? 'bg-gray-100 text-gray-800';
        ?>
        <span class="inline-block px-4 py-2 rounded border-2 font-semibold <?= $statusClass ?>">
            Status: <?= ucfirst($partner['status']) ?>
        </span>
    </div>

    <!-- Company Information -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Left Column -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h4 class="font-semibold text-lg mb-4 border-b pb-2">Company Information</h4>
            <div class="space-y-3">
                <div>
                    <label class="text-sm font-medium text-gray-600">Company Name</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['company_name']) ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['email']) ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Contact Person</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['contact_person']) ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Contact Number</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['contact_number']) ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Company Type</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['company_type'] ?? 'N/A') ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Industry</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['industry'] ?? 'N/A') ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Website</label>
                    <p class="text-gray-900">
                        <?php if ($partner['website']): ?>
                            <a href="<?= htmlspecialchars($partner['website']) ?>" target="_blank" class="text-blue-600 hover:underline">
                                <?= htmlspecialchars($partner['website']) ?>
                            </a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Address</label>
                    <p class="text-gray-900"><?= htmlspecialchars($partner['address'] ?? 'N/A') ?></p>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-4">
            <!-- Statistics Card -->
            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="font-semibold text-lg mb-4 border-b border-blue-200 pb-2">Statistics</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-blue-600"><?= $statistics['total_jobs'] ?? 0 ?></p>
                        <p class="text-sm text-gray-600">Total Jobs</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-green-600"><?= $statistics['active_jobs'] ?? 0 ?></p>
                        <p class="text-sm text-gray-600">Active Jobs</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-orange-600"><?= $statistics['inactive_jobs'] ?? 0 ?></p>
                        <p class="text-sm text-gray-600">Inactive Jobs</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-purple-600"><?= $statistics['total_views'] ?? 0 ?></p>
                        <p class="text-sm text-gray-600">Total Views</p>
                    </div>
                </div>
            </div>

            <!-- Quota Information -->
            <div class="bg-green-50 rounded-lg p-4">
                <h4 class="font-semibold text-lg mb-4 border-b border-green-200 pb-2">Monthly Quota</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Quota Limit:</span>
                        <span class="font-semibold"><?= $quotaInfo['limit'] ?> jobs/month</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Posted This Month:</span>
                        <span class="font-semibold"><?= $quotaInfo['posted'] ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Remaining:</span>
                        <span class="font-semibold text-green-600"><?= $quotaInfo['remaining'] ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Next Reset:</span>
                        <span class="font-semibold"><?= $quotaInfo['next_reset'] ?></span>
                    </div>
                </div>
                
                <!-- Adjust Quota Button -->
                <?php if ($partner['status'] === 'approved'): ?>
                    <button onclick="openAdjustQuotaModal()" class="mt-4 w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Adjust Quota
                    </button>
                <?php endif; ?>
            </div>

            <!-- Dates -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-semibold text-lg mb-4 border-b pb-2">Important Dates</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Applied:</span>
                        <span class="font-semibold"><?= date('M d, Y', strtotime($partner['created_at'])) ?></span>
                    </div>
                    <?php if ($partner['approved_at']): ?>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Approved:</span>
                            <span class="font-semibold"><?= date('M d, Y', strtotime($partner['approved_at'])) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($statistics['last_posted']): ?>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Job Posted:</span>
                            <span class="font-semibold"><?= date('M d, Y', strtotime($statistics['last_posted'])) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Company Description -->
    <?php if ($partner['company_description']): ?>
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h4 class="font-semibold text-lg mb-2">Company Description</h4>
            <p class="text-gray-700"><?= nl2br(htmlspecialchars($partner['company_description'])) ?></p>
        </div>
    <?php endif; ?>

    <!-- Management Actions -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <h4 class="font-semibold text-lg mb-3">Management Actions</h4>
        <div class="flex gap-3 flex-wrap">
            <?php if ($partner['status'] === 'pending'): ?>
                <button onclick="approvePartner(<?= $partner['id'] ?>)" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Approve Partner
                </button>
                <button onclick="rejectPartner(<?= $partner['id'] ?>)" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Reject Application
                </button>
            <?php elseif ($partner['status'] === 'approved'): ?>
                <button onclick="suspendPartner(<?= $partner['id'] ?>)" class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">
                    Suspend Partner
                </button>
            <?php elseif ($partner['status'] === 'suspended'): ?>
                <button onclick="reactivatePartner(<?= $partner['id'] ?>)" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Reactivate Partner
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Job Postings -->
    <div class="mb-6">
        <h4 class="font-semibold text-lg mb-4">Job Postings</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 border-b text-left">Job Title</th>
                        <th class="py-2 px-4 border-b text-left">Location</th>
                        <th class="py-2 px-4 border-b text-left">Employment Type</th>
                        <th class="py-2 px-4 border-b text-left">Status</th>
                        <th class="py-2 px-4 border-b text-left">Posted Date</th>
                        <th class="py-2 px-4 border-b text-left">Views</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($jobs) > 0): ?>
                        <?php foreach ($jobs as $job): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['job_title']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['location'] ?? 'N/A') ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($job['employment_type'] ?? 'N/A') ?></td>
                                <td class="py-2 px-4 border-b">
                                    <?php
                                    $jobStatusColors = [
                                        'active' => 'text-green-600 bg-green-100',
                                        'inactive' => 'text-gray-600 bg-gray-100',
                                        'expired' => 'text-red-600 bg-red-100'
                                    ];
                                    $jobStatusClass = $jobStatusColors[$job['status']] ?? 'text-gray-600';
                                    ?>
                                    <span class="px-2 py-1 rounded text-xs font-semibold <?= $jobStatusClass ?>">
                                        <?= ucfirst($job['status']) ?>
                                    </span>
                                </td>
                                <td class="py-2 px-4 border-b"><?= date('M d, Y', strtotime($job['posted_date'])) ?></td>
                                <td class="py-2 px-4 border-b"><?= $job['view_count'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">No job postings yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Activity Log -->
    <?php if (!empty($activityLog)): ?>
        <div>
            <h4 class="font-semibold text-lg mb-4">Recent Activity</h4>
            <div class="bg-gray-50 rounded-lg p-4 max-h-96 overflow-y-auto">
                <div class="space-y-3">
                    <?php foreach ($activityLog as $activity): ?>
                        <div class="flex items-start gap-3 border-b border-gray-200 pb-2">
                            <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium"><?= htmlspecialchars($activity['activity_type']) ?></p>
                                <?php if ($activity['activity_description']): ?>
                                    <p class="text-xs text-gray-600"><?= htmlspecialchars($activity['activity_description']) ?></p>
                                <?php endif; ?>
                                <p class="text-xs text-gray-500"><?= date('M d, Y H:i', strtotime($activity['created_at'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Adjust Quota Modal -->
<div id="adjustQuotaModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 text-2xl" onclick="closeAdjustQuotaModal()">&times;</button>
        <h3 class="text-lg font-semibold mb-4">Adjust Monthly Quota</h3>
        
        <form method="post" action="?url=admin/adjustQuota">
            <input type="hidden" name="partner_id" value="<?= $partner['id'] ?>">
            
            <div class="mb-4">
                <label for="new_quota" class="block text-sm font-medium text-gray-700 mb-2">New Monthly Quota</label>
                <input type="number" name="new_quota" id="new_quota" min="0" max="100" 
                    value="<?= $quotaInfo['limit'] ?>" required
                    class="w-full border border-gray-300 rounded p-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                <p class="text-xs text-gray-500 mt-1">Current quota: <?= $quotaInfo['limit'] ?> jobs/month</p>
            </div>
            
            <div class="bg-blue-50 border border-blue-200 rounded p-3 mb-4">
                <p class="text-sm text-blue-800">
                    <strong>Note:</strong> This will adjust the quota limit for the current month and future months.
                </p>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400" onclick="closeAdjustQuotaModal()">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update Quota</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAdjustQuotaModal() {
    const modal = document.getElementById('adjustQuotaModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAdjustQuotaModal() {
    const modal = document.getElementById('adjustQuotaModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function approvePartner(partnerId) {
    window.location.href = `?url=admin/partners`;
}

function rejectPartner(partnerId) {
    window.location.href = `?url=admin/partners`;
}

function suspendPartner(partnerId) {
    Swal.fire({
        title: 'Suspend Partner?',
        text: "This will deactivate all their active job postings.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f97316',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, suspend'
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
