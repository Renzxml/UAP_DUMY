<div class="bg-white shadow rounded-lg p-6 flex flex-col items-start w-full">
    <h3 id="section-title" class="text-lg font-semibold mb-4 text-left w-full">Analytics</h3>
    <p id="section-desc" class="text-gray-600 text-left w-full">View analytics and reports here.</p>

    <!--<input type="text" placeholder="Search..." class="mt-4 p-2 border border-gray-300 rounded w-full">-->

<!-- Metrics Cards Section -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 w-full mt-6">
    <!-- Total Users Card -->
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Users</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($totalUsers) ?></h3>
            </div>
            <div class="bg-blue-500 rounded-full p-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2">
            <span class="<?= $totalChange >= 0 ? 'text-green-600' : 'text-red-600' ?> text-sm font-semibold">
                <?= $totalChange >= 0 ? '↑' : '↓' ?> <?= abs($totalChange) ?>%
            </span>
            <span class="text-gray-500 text-xs ml-1">vs last period</span>
        </div>
    </div>

    <!-- Active Users Card -->
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Active Users</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($activeUsers) ?></h3>
            </div>
            <div class="bg-green-500 rounded-full p-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2">
            <span class="text-gray-600 text-sm">
                <?= $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0 ?>% of total users
            </span>
        </div>
    </div>

    <!-- Employed Alumni Card -->
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Employed Alumni</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($employmentStatus['employed']) ?></h3>
            </div>
            <div class="bg-purple-500 rounded-full p-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2">
            <span class="text-green-600 text-sm font-semibold">
                <?= $totalUsers > 0 ? round(($employmentStatus['employed'] / $totalUsers) * 100, 1) : 0 ?>%
            </span>
            <span class="text-gray-500 text-xs ml-1">employment rate</span>
        </div>
    </div>

    <!-- New Signups Card -->
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">New Signups (30d)</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($newSignups) ?></h3>
            </div>
            <div class="bg-orange-500 rounded-full p-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-2">
            <span class="<?= $newChange >= 0 ? 'text-green-600' : 'text-red-600' ?> text-sm font-semibold">
                <?= $newChange >= 0 ? '↑' : '↓' ?> <?= abs($newChange) ?>%
            </span>
            <span class="text-gray-500 text-xs ml-1">vs last month</span>
        </div>
    </div>
</div>

<!-- Additional Metrics Table -->
<div id="content-container" class="mt-6 w-full">
    <h4 class="text-md font-semibold mb-3">Detailed Metrics</h4>
    <div id="table-view" class="overflow-x-auto">
        <table class="min-w-full bg-white text-left border rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Metric</th>
                    <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Value</th>
                    <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Details</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">Inactive Users</td>
                    <td class="py-3 px-4 border-b font-semibold"><?= number_format($activeVsInactive['inactive_users']) ?></td>
                    <td class="py-3 px-4 border-b text-gray-600">
                        <?= $totalUsers > 0 ? round(($activeVsInactive['inactive_users'] / $totalUsers) * 100, 1) : 0 ?>% of total
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">Unemployed Alumni</td>
                    <td class="py-3 px-4 border-b font-semibold"><?= number_format($employmentStatus['unemployed']) ?></td>
                    <td class="py-3 px-4 border-b text-gray-600">
                        <?= $totalUsers > 0 ? round(($employmentStatus['unemployed'] / $totalUsers) * 100, 1) : 0 ?>% of total
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">Unspecified Employment</td>
                    <td class="py-3 px-4 border-b font-semibold"><?= number_format($employmentStatus['unspecified']) ?></td>
                    <td class="py-3 px-4 border-b text-gray-600">
                        <?= $totalUsers > 0 ? round(($employmentStatus['unspecified'] / $totalUsers) * 100, 1) : 0 ?>% haven't updated status
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">Top City</td>
                    <td class="py-3 px-4 border-b font-semibold">
                        <?= !empty($employmentByCity) ? $employmentByCity[0]['city_name'] : 'N/A' ?>
                    </td>
                    <td class="py-3 px-4 border-b text-gray-600">
                        <?= !empty($employmentByCity) ? number_format($employmentByCity[0]['employed_count']) . ' employed alumni' : 'No data' ?>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">Top Job Title</td>
                    <td class="py-3 px-4 border-b font-semibold">
                        <?= !empty($commonJobTitles) ? $commonJobTitles[0]['job_title'] : 'N/A' ?>
                    </td>
                    <td class="py-3 px-4 border-b text-gray-600">
                        <?= !empty($commonJobTitles) ? number_format($commonJobTitles[0]['total']) . ' alumni' : 'No data' ?>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">Total Cities</td>
                    <td class="py-3 px-4 border-b font-semibold"><?= count($employmentByCity) ?></td>
                    <td class="py-3 px-4 border-b text-gray-600">Cities with employed alumni</td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4">Unique Job Titles</td>
                    <td class="py-3 px-4 font-semibold"><?= count($commonJobTitles) ?></td>
                    <td class="py-3 px-4 text-gray-600">Different job positions reported</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
   <!-- Cards for Graphs and Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full mt-6">
    <!-- User Growth Chart -->
    <div class="bg-gray-50 rounded-lg shadow p-4 flex flex-col items-start">
        <h4 class="font-semibold mb-2">User Growth (All Time)</h4>
        <div class="w-full h-32">
            <canvas id="userGrowthChart"></canvas>
        </div>
    </div>
    
    <!-- Active vs Inactive Chart -->
    <div class="bg-gray-50 rounded-lg shadow p-4 flex flex-col items-start">
        <h4 class="font-semibold mb-2">Active vs Inactive Users</h4>
        <div class="w-full h-32">
            <canvas id="activeUsersChart"></canvas>
        </div>
    </div>

    <!-- 🎓 Graduation Year Distribution -->
    <div class="bg-gray-50 rounded-lg shadow p-4 flex flex-col items-start md:col-span-2">
        <h4 class="font-semibold mb-2">Graduation Year Distribution</h4>
        <div class="w-full h-48">
            <canvas id="graduationYearChart"></canvas>
        </div>
    </div>
    
    <!-- 👷 Employment Status Chart -->
    <div class="bg-gray-50 rounded-lg shadow p-4 flex flex-col items-start md:col-span-2">
        <h4 class="font-semibold mb-2">Employment Status Overview</h4>
        <div class="w-full h-48">
            <canvas id="employmentStatusChart"></canvas>
        </div>
        <p class="text-gray-600 text-sm mt-3">
            <strong>Note:</strong> "Unspecified" means the user is newly registered, the status is pending and not yet approved.
        </p>
    </div>
    
    <!-- 🏙️ Employment by City Chart -->
    <div class="bg-gray-50 rounded-lg shadow p-4 flex flex-col items-start md:col-span-2">
        <h4 class="font-semibold mb-2">Employment by City (Top 10)</h4>
        <div class="w-full h-48">
            <canvas id="employmentByCityChart"></canvas>
        </div>
        <p class="text-gray-600 text-sm mt-3">
            <strong>Note:</strong> Shows cities with the most employed alumni based on active job records.
        </p>
    </div>
    
    <!-- 💼 Common Job Titles Chart -->
    <div class="bg-gray-50 rounded-lg shadow p-4 flex flex-col items-start md:col-span-2">
        <h4 class="font-semibold mb-2">Most Common Job Titles (Top 10)</h4>
        <div class="w-full h-48">
            <canvas id="commonJobTitlesChart"></canvas>
        </div>
        <p class="text-gray-600 text-sm mt-3">
            <strong>Note:</strong> Shows the most frequently reported job titles among active employment records.
        </p>
    </div>
</div>


<!-- ✅ Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Convert PHP arrays to JS
// Convert PHP arrays to JS
const userGrowthData = <?= json_encode($userGrowth) ?>;
const activeVsInactive = <?= json_encode($activeVsInactive) ?>;
const graduationYears = <?= json_encode($graduationYears) ?>;
const employmentStatus = <?= json_encode($employmentStatus) ?>;
const employmentByCity = <?= json_encode($employmentByCity) ?>;
const commonJobTitles = <?= json_encode($commonJobTitles) ?>;
// User Growth Chart
const ctxGrowth = document.getElementById('userGrowthChart').getContext('2d');
new Chart(ctxGrowth, {
    type: 'line',
    data: {
        labels: userGrowthData.map(d => d.month),
        datasets: [{
            label: 'Total Users',
            data: userGrowthData.map(d => d.total),
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.2)',
            fill: true,
            tension: 0.3,
            borderWidth: 2
        }]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false,
        scales: { 
            y: { beginAtZero: true }
        },
        plugins: {
            legend: { display: false }
        }
    }
});

// Active vs Inactive Chart
const ctxActive = document.getElementById('activeUsersChart').getContext('2d');
new Chart(ctxActive, {
    type: 'doughnut',
    data: {
        labels: ['Active', 'Inactive'],
        datasets: [{
            data: [activeVsInactive.active_users, activeVsInactive.inactive_users],
            backgroundColor: ['#16a34a', '#dc2626']
        }]
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { position: 'bottom' }
        }
    }
});

// 🎓 Graduation Year Distribution Chart
const ctxGrad = document.getElementById('graduationYearChart').getContext('2d');
new Chart(ctxGrad, {
    type: 'bar',
    data: {
        labels: graduationYears.map(d => d.year),
        datasets: [{
            label: 'Graduates',
            data: graduationYears.map(d => d.total),
            backgroundColor: 'rgba(16, 185, 129, 0.6)',
            borderColor: '#10b981',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { 
                beginAtZero: true, 
                title: { display: true, text: 'Number of Graduates' }
            },
            x: { 
                title: { display: true, text: 'Year Graduated' }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});

// 👷 Employment Status Chart
const ctxEmployment = document.getElementById('employmentStatusChart').getContext('2d');
new Chart(ctxEmployment, {
    type: 'doughnut',
    data: {
        labels: ['Employed', 'Unemployed', 'Unspecified'],
        datasets: [{
            data: [
                employmentStatus.employed || 0,
                employmentStatus.unemployed || 0,
                employmentStatus.unspecified || 0
            ],
            backgroundColor: ['#16a34a', '#dc2626', '#9ca3af'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: (context) => {
                        const label = context.label || '';
                        const value = context.raw || 0;
                        const total = context.chart._metasets[0].total;
                        const percent = total ? ((value / total) * 100).toFixed(1) : 0;
                        return `${label}: ${value} (${percent}%)`;
                    }
                }
            }
        }
    }
});

// 🏙️ Employment by City Chart
const ctxCity = document.getElementById('employmentByCityChart').getContext('2d');
new Chart(ctxCity, {
    type: 'bar',
    data: {
        labels: employmentByCity.map(d => d.city_name),
        datasets: [{
            label: 'Employed Alumni',
            data: employmentByCity.map(d => d.employed_count),
            backgroundColor: 'rgba(59, 130, 246, 0.6)',
            borderColor: '#3b82f6',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        scales: {
            x: { 
                beginAtZero: true, 
                title: { display: true, text: 'Number of Employed Alumni' }
            },
            y: { 
                title: { display: true, text: 'City' }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});

// 💼 Common Job Titles Chart
const ctxJobTitles = document.getElementById('commonJobTitlesChart').getContext('2d');
new Chart(ctxJobTitles, {
    type: 'bar',
    data: {
        labels: commonJobTitles.map(d => d.job_title),
        datasets: [{
            label: 'Number of People',
            data: commonJobTitles.map(d => d.total),
            backgroundColor: 'rgba(168, 85, 247, 0.6)',
            borderColor: '#a855f7',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        scales: {
            x: { 
                beginAtZero: true, 
                title: { display: true, text: 'Number of Alumni' }
            },
            y: { 
                title: { display: true, text: 'Job Title' }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>