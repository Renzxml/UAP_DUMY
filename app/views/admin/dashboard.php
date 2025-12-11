<div class="container-fluid px-4 py-4">
  <!-- 🔹 DASHBOARD CARDS -->
  <div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 dashboard-card" onclick="goToPage('?url=admin/community_management#users')">
        <div class="card-body text-center">
          <h5 class="card-title text-primary fw-semibold">Total Users</h5>
          <h3 class="fw-bold text-primary"><?= $totalUsers ?? 0 ?></h3>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 dashboard-card" onclick="goToPage('?url=admin/community_management#active')">
        <div class="card-body text-center">
          <h5 class="card-title text-success fw-semibold">Active Users</h5>
          <h3 class="fw-bold text-success"><?= $activeUsers ?? 0 ?></h3>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 dashboard-card" onclick="goToPage('?url=admin/community_management#inactive')">
        <div class="card-body text-center">
          <h5 class="card-title text-danger fw-semibold">Inactive Users</h5>
          <h3 class="fw-bold text-danger"><?= $inactiveUsers ?? 0 ?></h3>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 dashboard-card" onclick="goToPage('?url=admin/community_management#pending')">
        <div class="card-body text-center">
          <h5 class="card-title text-warning fw-semibold">Pending Users</h5>
          <h3 class="fw-bold text-warning"><?= $pendingUsers ?? 0 ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔹 USER CHARTS -->
  <div class="row g-4 mb-4">
    <!-- Users Overview -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm border-0 dashboard-card h-100" onclick="goToPage('?url=admin/community_management#users')">
        <div class="card-header bg-white fw-semibold">Users Overview <span class="float-end small text-muted">Click to manage</span></div>
        <div class="card-body p-3 chart-container">
          <canvas id="usersChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Monthly Growth -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm border-0 dashboard-card h-100" onclick="goToPage('?url=admin/community_management#users')">
        <div class="card-header bg-white fw-semibold">Monthly Growth <span class="float-end small text-muted">Click to manage</span></div>
        <div class="card-body p-3 chart-container">
          <canvas id="growthChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔹 OTHER CHARTS BELOW (balanced height) -->
  <div class="row g-4 mt-2">
    <!-- Events vs Announcements -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm border-0 dashboard-card h-100" onclick="goToPage('?url=admin/community_management#events')">
        <div class="card-header bg-white fw-semibold">Events vs Announcements <span class="float-end small text-muted">Click to manage</span></div>
        <div class="card-body p-3 chart-container">
          <canvas id="eventsChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Careers (Job Requests) -->
    <div class="col-12 col-lg-6">
      <div class="card shadow-sm border-0 dashboard-card h-100" onclick="goToPage('?url=admin/community_management#careers')">
        <div class="card-header bg-white fw-semibold">Careers (Job Requests) <span class="float-end small text-muted">Click to manage</span></div>
        <div class="card-body p-3 chart-container">
          <canvas id="careersChart"></canvas>
          <div class="mt-3 text-center small text-muted">
            <span class="me-3"><i class="bi bi-circle-fill text-success"></i> Approved</span>
            <span class="me-3"><i class="bi bi-circle-fill text-warning"></i> Pending</span>
            <span><i class="bi bi-circle-fill text-danger"></i> Rejected</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const activeVsInactive = <?= json_encode($activeVsInactive) ?>;
  const monthlyGrowth = <?= json_encode($monthlyGrowth) ?>;
  const eventsData = <?= json_encode($eventsVsAnnouncements ?? ['events' => 0, 'announcements' => 0]) ?>;
  const jobRequests = <?= json_encode($jobRequests ?? ['approved' => 0, 'pending' => 0, 'rejected' => 0]) ?>;

  function goToPage(url) {
    window.location.href = url;
  }

  // 🔵 Users Pie
  new Chart(document.getElementById('usersChart'), {
    type: 'pie',
    data: {
      labels: ['Active', 'Inactive', 'Pending'],
      datasets: [{
        data: [
          activeVsInactive.active,
          activeVsInactive.inactive,
          activeVsInactive.pending
        ],
        backgroundColor: ['#198754', '#dc3545', '#ffc107']
      }]
    },
    options: { responsive: true, maintainAspectRatio: false }
  });

  // 🟢 Growth Line
  new Chart(document.getElementById('growthChart'), {
    type: 'line',
    data: {
      labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
      datasets: [{
        label: 'New Users',
        data: monthlyGrowth,
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(13,110,253,0.2)',
        fill: true,
        tension: 0.3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { y: { beginAtZero: true } }
    }
  });

  // 🟣 Events vs Announcements
  new Chart(document.getElementById('eventsChart'), {
    type: 'bar',
    data: {
      labels: ['Events', 'Announcements'],
      datasets: [{
        label: 'Count',
        data: [eventsData.events, eventsData.announcements],
        backgroundColor: ['#6610f2', '#20c997']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { y: { beginAtZero: true } }
    }
  });

  // 🟠 Careers (Job Requests)
  new Chart(document.getElementById('careersChart'), {
    type: 'pie',
    data: {
      labels: ['Approved', 'Pending', 'Rejected'],
      datasets: [{
        data: [jobRequests.approved, jobRequests.pending, jobRequests.rejected],
        backgroundColor: ['#198754', '#ffc107', '#dc3545']
      }]
    },
    options: { responsive: true, maintainAspectRatio: false }
  });
</script>

<style>
  .dashboard-card {
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .dashboard-card:hover {
    transform: scale(1.02);
    box-shadow: 0 0 10px rgba(0,0,0,0.15);
  }
  .chart-container {
    position: relative;
    height: 320px; 
  }
  .text-muted i {
    font-size: 0.7rem;
  }
</style>
