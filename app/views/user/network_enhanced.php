<!-- Enhanced Network Geo Map -->
<div class="network-enhanced">
    <!-- Header with Filters -->
    <div class="network-header">
        <div class="header-left">
            <h3 class="fw-bold mb-0"><i class="fas fa-map-marked-alt"></i> Alumni Network Map</h3>
            <p class="text-muted small mb-0">Interactive geographic visualization of alumni employment</p>
        </div>
        <div class="header-right">
            <button class="btn btn-sm btn-outline-primary" id="toggleSidebar">
                <i class="fas fa-bars"></i> Filters
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="network-content">
        <!-- Sidebar with Filters -->
        <div class="network-sidebar" id="networkSidebar">
            <div class="sidebar-header">
                <h5 class="mb-0"><i class="fas fa-filter"></i> Filters</h5>
                <button class="btn-close-sidebar" id="closeSidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Search -->
            <div class="filter-section">
                <input type="text" class="form-control" id="searchAlumni" placeholder="Search alumni, company, job...">
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">
                    <i class="fas fa-globe"></i> All <span class="badge" id="badge-all">0</span>
                </button>
                <button class="filter-tab" data-filter="industry">
                    <i class="fas fa-industry"></i> Industry <span class="badge" id="badge-industry">0</span>
                </button>
                <button class="filter-tab" data-filter="job-field">
                    <i class="fas fa-briefcase"></i> Job Field <span class="badge" id="badge-job-field">0</span>
                </button>
                <button class="filter-tab" data-filter="city">
                    <i class="fas fa-city"></i> City <span class="badge" id="badge-city">0</span>
                </button>
                <button class="filter-tab" data-filter="unemployed">
                    <i class="fas fa-user-slash"></i> Unemployed <span class="badge" id="badge-unemployed">0</span>
                </button>
            </div>

            <!-- Filter Content -->
            <div class="filter-content" id="filterContent">
                <!-- Dynamic content will be loaded here -->
            </div>
        </div>

        <!-- Map Container -->
        <div class="network-map-container">
            <div id="mapCanvas" class="enhanced-map"></div>
            
            <!-- Map Controls -->
            <div class="map-controls">
                <button class="map-control-btn" id="resetView" title="Reset View">
                    <i class="fas fa-home"></i>
                </button>
                <button class="map-control-btn" id="toggleClusters" title="Toggle Clustering">
                    <i class="fas fa-layer-group"></i>
                </button>
            </div>
        </div>

        <!-- Alumni Detail Panel (Right Side) -->
        <div class="alumni-detail-panel" id="alumniDetailPanel">
            <div class="panel-header">
                <h5 class="mb-0"><i class="fas fa-user-circle"></i> Alumni Profile</h5>
                <button class="btn-close-panel" id="closeDetailPanel">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="panel-body" id="alumniPanelBody">
                <!-- Dynamic content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<style>
.network-enhanced {
    height: calc(100vh - 60px);
    display: flex;
    flex-direction: column;
    background: #f8f9fa;
}

.network-header {
    background: white;
    padding: 1rem 1.5rem;
    border-bottom: 2px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.network-content {
    flex: 1;
    display: flex;
    overflow: hidden;
}

.network-sidebar {
    width: 350px;
    background: white;
    border-right: 1px solid #dee2e6;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
}

.sidebar-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-close-sidebar {
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: #6c757d;
    display: none;
}

.filter-section {
    padding: 1rem 1.5rem;
}

.filter-tabs {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0 1rem;
}

.filter-tab {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1rem;
    border: none;
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    text-align: left;
}

.filter-tab:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.filter-tab.active {
    background: var(--primary-color, #667eea);
    color: white;
}

.filter-tab i {
    margin-right: 0.5rem;
}

.filter-tab .badge {
    background: rgba(255,255,255,0.3);
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
}

.filter-tab.active .badge {
    background: rgba(255,255,255,0.4);
}

.filter-content {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
}

.filter-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.filter-item:hover {
    border-color: var(--primary-color, #667eea);
    box-shadow: 0 2px 8px rgba(102,126,234,0.15);
    transform: translateY(-2px);
}

.filter-item.selected {
    border-color: var(--primary-color, #667eea);
    background: var(--light-color, #f0f3ff);
}

.filter-item-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.filter-item-content {
    flex: 1;
}

.filter-item-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.filter-item-subtitle {
    font-size: 0.85rem;
    color: #6c757d;
}

.filter-item-count {
    background: var(--primary-color, #667eea);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 600;
}

.network-map-container {
    flex: 1;
    position: relative;
}

.enhanced-map {
    width: 100%;
    height: 100%;
}

.map-controls {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    z-index: 1000;
}

.map-control-btn {
    width: 40px;
    height: 40px;
    background: white;
    border: 2px solid rgba(0,0,0,0.2);
    border-radius: 4px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: all 0.2s;
}

.map-control-btn:hover {
    background: var(--primary-color, #667eea);
    color: white;
    border-color: var(--primary-color, #667eea);
}

/* Custom Marker Styles */
.custom-marker {
    background: white;
    border: 3px solid;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    cursor: pointer;
    transition: all 0.2s;
}

.custom-marker:hover {
    transform: scale(1.2);
    z-index: 1000 !important;
}

/* Popup Styles */
.leaflet-popup-content-wrapper {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.alumni-popup {
    min-width: 280px;
}

.alumni-popup-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
}

.alumni-popup-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #667eea;
}

.alumni-popup-info h6 {
    margin: 0;
    font-weight: 600;
    color: #2d3748;
}

.alumni-popup-info p {
    margin: 0.25rem 0 0 0;
    font-size: 0.85rem;
    color: #6c757d;
}

.alumni-popup-jobs {
    margin-top: 1rem;
}

.alumni-popup-job {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 0.5rem;
}

.alumni-popup-job-title {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.alumni-popup-job-company {
    font-size: 0.9rem;
    color: #667eea;
    margin-bottom: 0.25rem;
}

.alumni-popup-job-details {
    font-size: 0.85rem;
    color: #6c757d;
}

.alumni-popup-footer {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
    text-align: center;
}

.btn-view-profile {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 0.5rem 1.5rem;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-view-profile:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102,126,234,0.4);
}

/* Alumni Detail Panel (Right Side) */
.alumni-detail-panel {
    position: absolute;
    right: 0;
    top: 0;
    width: 400px;
    height: 100%;
    background: white;
    box-shadow: -2px 0 10px rgba(0,0,0,0.1);
    transform: translateX(100%);
    transition: transform 0.3s ease;
    z-index: 1002;
    display: flex;
    flex-direction: column;
}

.alumni-detail-panel.open {
    transform: translateX(0);
}

.panel-header {
    padding: 1.5rem;
    border-bottom: 2px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--primary-color, #667eea);
    color: white;
}

.panel-header h5 {
    color: white;
}

.btn-close-panel {
    background: rgba(255,255,255,0.2);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.btn-close-panel:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

.panel-body {
    flex: 1;
    overflow-y: auto;
    padding: 1.5rem;
}

.panel-profile-header {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #e9ecef;
}

.panel-profile-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--primary-color, #667eea);
    margin-bottom: 1rem;
}

.panel-profile-name {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.5rem;
}

.panel-profile-course {
    color: #6c757d;
    font-size: 0.95rem;
}

.panel-info-section {
    margin-bottom: 2rem;
}

.panel-info-section h6 {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.panel-info-item {
    display: flex;
    align-items: start;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 8px;
}

.panel-info-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--primary-color, #667eea);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.panel-info-content {
    flex: 1;
}

.panel-info-label {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.panel-info-value {
    font-weight: 500;
    color: #2d3748;
}

.panel-job-card {
    padding: 1rem;
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    margin-bottom: 1rem;
    transition: all 0.2s;
}

.panel-job-card:hover {
    border-color: var(--primary-color, #667eea);
    box-shadow: 0 2px 8px rgba(102,126,234,0.15);
}

.panel-job-card.active {
    border-color: var(--success-color, #28a745);
    background: #f0fff4;
}

.panel-job-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 0.75rem;
}

.panel-job-title {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.panel-job-company {
    color: var(--primary-color, #667eea);
    font-size: 0.95rem;
}

.panel-job-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.panel-job-badge.active {
    background: var(--success-color, #28a745);
    color: white;
}

.panel-job-badge.past {
    background: var(--secondary-color, #6c757d);
    color: white;
}

.panel-job-details {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    font-size: 0.85rem;
    color: #6c757d;
}

.panel-job-detail {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

/* Responsive */
@media (max-width: 768px) {
    .network-sidebar {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        z-index: 1001;
        transform: translateX(-100%);
    }
    
    .network-sidebar.open {
        transform: translateX(0);
    }
    
    .btn-close-sidebar {
        display: block;
    }
    
    .alumni-detail-panel {
        width: 100%;
        max-width: 400px;
    }
    
    .sidebar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        display: none;
    }
    
    .sidebar-overlay.show {
        display: block;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data from PHP
    const alumniData = <?= json_encode($all_alumni_with_jobs ?? []) ?>;
    const workingByIndustry = <?= json_encode($working_by_industry ?? []) ?>;
    const typeOfWork = <?= json_encode($type_of_work ?? []) ?>;
    const cityData = <?= json_encode($city ?? []) ?>;
    const unemployedByCity = <?= json_encode($unemployed_by_city ?? []) ?>;
    const employedTotal = <?= json_encode($employed_total ?? 0) ?>;
    const unemployedTotal = <?= json_encode($unemployed ?? 0) ?>;

    // Initialize map
    const map = L.map('mapCanvas').setView([14.5995, 120.9842], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    // Marker cluster group
    const markers = L.markerClusterGroup({
        chunkedLoading: true,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true
    });
    map.addLayer(markers);

    // Color schemes
    const colorSchemes = {
        industry: ['#667eea', '#764ba2', '#f093fb', '#4facfe', '#43e97b'],
        jobField: ['#fa709a', '#fee140', '#30cfd0', '#a8edea', '#fed6e3'],
        city: ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f7b731', '#5f27cd'],
        unemployed: ['#ee5a6f', '#c44569', '#f8b500', '#f5cd79', '#778beb'],
        all: ['#667eea']
    };

    let currentFilter = 'all';
    let selectedItems = new Set();
    let allMarkers = [];

    // UI Elements
    const sidebar = document.getElementById('networkSidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    const filterTabs = document.querySelectorAll('.filter-tab');
    const filterContent = document.getElementById('filterContent');
    const searchInput = document.getElementById('searchAlumni');
    const resetViewBtn = document.getElementById('resetView');
    const toggleClustersBtn = document.getElementById('toggleClusters');

    // Toggle sidebar
    toggleBtn.addEventListener('click', () => sidebar.classList.add('open'));
    closeBtn.addEventListener('click', () => sidebar.classList.remove('open'));

    // Filter tab switching
    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentFilter = tab.dataset.filter;
            selectedItems.clear();
            renderFilterContent();
            updateMap();
        });
    });

    // Reset view
    resetViewBtn.addEventListener('click', () => {
        map.setView([14.5995, 120.9842], 11);
    });

    // Toggle clusters
    let clustersEnabled = true;
    toggleClustersBtn.addEventListener('click', () => {
        clustersEnabled = !clustersEnabled;
        if (clustersEnabled) {
            map.addLayer(markers);
            toggleClustersBtn.innerHTML = '<i class="fas fa-layer-group"></i>';
        } else {
            map.removeLayer(markers);
            allMarkers.forEach(m => m.addTo(map));
            toggleClustersBtn.innerHTML = '<i class="fas fa-th"></i>';
        }
    });

    // Search functionality
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        filterMarkers(query);
    });

    // Create custom marker icon
    function createMarkerIcon(color, label = '') {
        return L.divIcon({
            className: 'custom-marker',
            html: `<div style="background: white; border-color: ${color}; color: ${color};">${label}</div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -18]
        });
    }

    // Create alumni popup content
    function createAlumniPopup(alumni) {
        const activeJobs = alumni.jobs.filter(j => j.is_active == 1);
        const recentJobs = alumni.jobs.filter(j => j.is_active == 0).slice(0, 2);
        const profilePic = alumni.profile_picture 
            ? `<?= BASE_URL ?>/uploads/profile_pictures/${alumni.profile_picture}`
            : `<?= BASE_URL ?>/images/default_avatar.jpg`;

        let html = `
            <div class="alumni-popup">
                <div class="alumni-popup-header">
                    <img src="${profilePic}" alt="${alumni.alumni_name}" class="alumni-popup-avatar" 
                         onerror="this.src='<?= BASE_URL ?>/images/default_avatar.jpg'">
                    <div class="alumni-popup-info">
                        <h6>${alumni.alumni_name}</h6>
                        <p><i class="fas fa-graduation-cap"></i> ${alumni.course || 'N/A'} '${alumni.year_graduated || 'N/A'}</p>
                    </div>
                </div>
        `;

        if (activeJobs.length > 0) {
            html += '<div class="alumni-popup-jobs"><strong>Current Position:</strong>';
            activeJobs.forEach(job => {
                html += `
                    <div class="alumni-popup-job">
                        <div class="alumni-popup-job-title">${job.job_title || 'Position not specified'}</div>
                        <div class="alumni-popup-job-company"><i class="fas fa-building"></i> ${job.company_name || 'Company not specified'}</div>
                        <div class="alumni-popup-job-details">
                            <i class="fas fa-map-marker-alt"></i> ${job.city_name || 'Location not specified'} | 
                            <i class="fas fa-industry"></i> ${job.industry_name || 'N/A'}
                        </div>
                    </div>
                `;
            });
            html += '</div>';
        }

        if (recentJobs.length > 0) {
            html += '<div class="alumni-popup-jobs"><strong>Recent Positions:</strong>';
            recentJobs.forEach(job => {
                html += `
                    <div class="alumni-popup-job">
                        <div class="alumni-popup-job-title">${job.job_title || 'Position not specified'}</div>
                        <div class="alumni-popup-job-company">${job.company_name || 'Company not specified'}</div>
                    </div>
                `;
            });
            html += '</div>';
        }

        html += `
                <div class="alumni-popup-footer">
                    <button class="btn-view-profile" onclick="viewAlumniProfile(${alumni.user_id})">
                        <i class="fas fa-user"></i> View Full Profile
                    </button>
                </div>
            </div>
        `;

        return html;
    }

    // Render filter content based on current filter
    function renderFilterContent() {
        let html = '';
        let items = [];

        switch(currentFilter) {
            case 'industry':
                items = workingByIndustry.map((item, i) => ({
                    id: `industry-${i}`,
                    title: item.industry_name,
                    subtitle: `${item.total_count} alumni`,
                    count: item.total_count,
                    color: colorSchemes.industry[i % colorSchemes.industry.length],
                    icon: 'fa-industry',
                    data: item
                }));
                break;

            case 'job-field':
                items = typeOfWork.map((item, i) => ({
                    id: `jobfield-${i}`,
                    title: item.job_field_name,
                    subtitle: `${item.total_count} alumni`,
                    count: item.total_count,
                    color: colorSchemes.jobField[i % colorSchemes.jobField.length],
                    icon: 'fa-briefcase',
                    data: item
                }));
                break;

            case 'city':
                items = cityData.map((item, i) => ({
                    id: `city-${i}`,
                    title: item.city,
                    subtitle: `${item.alumni_count} alumni`,
                    count: item.alumni_count,
                    color: colorSchemes.city[i % colorSchemes.city.length],
                    icon: 'fa-city',
                    data: item
                }));
                break;

            case 'unemployed':
                items = unemployedByCity.map((item, i) => ({
                    id: `unemployed-${i}`,
                    title: item.city,
                    subtitle: `${item.unemployed_count} unemployed`,
                    count: item.unemployed_count,
                    color: colorSchemes.unemployed[i % colorSchemes.unemployed.length],
                    icon: 'fa-user-slash',
                    data: item
                }));
                break;

            case 'all':
                html = `
                    <div class="text-center p-4">
                        <h4>${employedTotal + unemployedTotal}</h4>
                        <p class="text-muted">Total Alumni</p>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <h5 class="text-success">${employedTotal}</h5>
                                <small>Employed</small>
                            </div>
                            <div class="col-6">
                                <h5 class="text-danger">${unemployedTotal}</h5>
                                <small>Unemployed</small>
                            </div>
                        </div>
                    </div>
                `;
                filterContent.innerHTML = html;
                return;
        }

        // Render items
        items.forEach(item => {
            html += `
                <div class="filter-item" data-id="${item.id}" data-filter="${currentFilter}">
                    <div class="filter-item-icon" style="background: ${item.color}20; color: ${item.color};">
                        <i class="fas ${item.icon}"></i>
                    </div>
                    <div class="filter-item-content">
                        <div class="filter-item-title">${item.title}</div>
                        <div class="filter-item-subtitle">${item.subtitle}</div>
                    </div>
                    <div class="filter-item-count">${item.count}</div>
                </div>
            `;
        });

        filterContent.innerHTML = html;

        // Add click handlers
        document.querySelectorAll('.filter-item').forEach(item => {
            item.addEventListener('click', () => {
                const id = item.dataset.id;
                if (selectedItems.has(id)) {
                    selectedItems.delete(id);
                    item.classList.remove('selected');
                } else {
                    selectedItems.add(id);
                    item.classList.add('selected');
                }
                updateMap();
            });
        });

        // Update badges
        document.getElementById('badge-all').textContent = employedTotal + unemployedTotal;
        document.getElementById('badge-industry').textContent = workingByIndustry.length;
        document.getElementById('badge-job-field').textContent = typeOfWork.length;
        document.getElementById('badge-city').textContent = cityData.length;
        document.getElementById('badge-unemployed').textContent = unemployedTotal;
    }

    // Update map based on current filter
    function updateMap() {
        // Clear existing markers
        markers.clearLayers();
        allMarkers = [];

        if (currentFilter === 'all' || selectedItems.size === 0) {
            // Show all alumni
            alumniData.forEach(alumni => {
                alumni.jobs.filter(j => j.is_active == 1 && j.latitude && j.longitude).forEach(job => {
                    const marker = L.marker([job.latitude, job.longitude], {
                        icon: createMarkerIcon(colorSchemes.all[0], alumni.alumni_name.charAt(0))
                    }).bindPopup(createAlumniPopup(alumni));
                    
                    markers.addLayer(marker);
                    allMarkers.push(marker);
                });
            });
        } else {
            // Show filtered markers
            // Implementation depends on selected filter
            // This is a simplified version
            alumniData.forEach(alumni => {
                alumni.jobs.filter(j => j.is_active == 1 && j.latitude && j.longitude).forEach(job => {
                    const marker = L.marker([job.latitude, job.longitude], {
                        icon: createMarkerIcon(colorSchemes[currentFilter][0], alumni.alumni_name.charAt(0))
                    }).bindPopup(createAlumniPopup(alumni));
                    
                    markers.addLayer(marker);
                    allMarkers.push(marker);
                });
            });
        }
    }

    // Filter markers by search query
    function filterMarkers(query) {
        if (!query) {
            updateMap();
            return;
        }

        markers.clearLayers();
        allMarkers = [];

        alumniData.forEach(alumni => {
            const matchesSearch = 
                alumni.alumni_name.toLowerCase().includes(query) ||
                alumni.course?.toLowerCase().includes(query) ||
                alumni.jobs.some(j => 
                    j.job_title?.toLowerCase().includes(query) ||
                    j.company_name?.toLowerCase().includes(query) ||
                    j.city_name?.toLowerCase().includes(query)
                );

            if (matchesSearch) {
                alumni.jobs.filter(j => j.is_active == 1 && j.latitude && j.longitude).forEach(job => {
                    const marker = L.marker([job.latitude, job.longitude], {
                        icon: createMarkerIcon(colorSchemes.all[0], alumni.alumni_name.charAt(0))
                    }).bindPopup(createAlumniPopup(alumni));
                    
                    markers.addLayer(marker);
                    allMarkers.push(marker);
                });
            }
        });
    }

    // View alumni profile in side panel
    window.viewAlumniProfile = function(userId) {
        const alumni = alumniData.find(a => a.user_id == userId);
        if (!alumni) return;

        // Show side panel with full profile
        const panel = document.getElementById('alumniDetailPanel');
        document.getElementById('alumniPanelBody').innerHTML = createFullProfileHTML(alumni);
        panel.classList.add('open');
    };

    // Close detail panel
    document.getElementById('closeDetailPanel').addEventListener('click', () => {
        document.getElementById('alumniDetailPanel').classList.remove('open');
    });

    // Create full profile HTML for side panel
    function createFullProfileHTML(alumni) {
        const profilePic = alumni.profile_picture 
            ? `<?= BASE_URL ?>/uploads/profile_pictures/${alumni.profile_picture}`
            : `<?= BASE_URL ?>/images/default_avatar.jpg`;

        let html = `
            <div class="panel-profile-header">
                <img src="${profilePic}" alt="${alumni.alumni_name}" 
                     class="panel-profile-avatar"
                     onerror="this.src='<?= BASE_URL ?>/images/default_avatar.jpg'">
                <div class="panel-profile-name">${alumni.alumni_name}</div>
                <div class="panel-profile-course">${alumni.course || 'N/A'} - Class of ${alumni.year_graduated || 'N/A'}</div>
            </div>

            <div class="panel-info-section">
                <h6><i class="fas fa-address-card"></i> Contact Information</h6>
                <div class="panel-info-item">
                    <div class="panel-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="panel-info-content">
                        <div class="panel-info-label">Email</div>
                        <div class="panel-info-value">${alumni.email || 'Not provided'}</div>
                    </div>
                </div>
                <div class="panel-info-item">
                    <div class="panel-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="panel-info-content">
                        <div class="panel-info-label">Contact Number</div>
                        <div class="panel-info-value">${alumni.contact_number || 'Not provided'}</div>
                    </div>
                </div>
            </div>

            <div class="panel-info-section">
                <h6><i class="fas fa-briefcase"></i> Employment History</h6>
        `;

        if (alumni.jobs.length > 0) {
            alumni.jobs.forEach(job => {
                const isActive = job.is_active == 1;
                html += `
                    <div class="panel-job-card ${isActive ? 'active' : ''}">
                        <div class="panel-job-header">
                            <div>
                                <div class="panel-job-title">${job.job_title || 'Position not specified'}</div>
                                <div class="panel-job-company">${job.company_name || 'Company not specified'}</div>
                            </div>
                            <span class="panel-job-badge ${isActive ? 'active' : 'past'}">
                                ${isActive ? 'Current' : 'Past'}
                            </span>
                        </div>
                        <div class="panel-job-details">
                            <div class="panel-job-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>${job.city_name || 'N/A'}</span>
                            </div>
                            <div class="panel-job-detail">
                                <i class="fas fa-industry"></i>
                                <span>${job.industry_name || 'N/A'}</span>
                            </div>
                            <div class="panel-job-detail">
                                <i class="fas fa-briefcase"></i>
                                <span>${job.job_field_name || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                `;
            });
        } else {
            html += '<p class="text-muted text-center">No employment history available</p>';
        }

        html += '</div>';

        return html;
    }

    // Initialize
    renderFilterContent();
    updateMap();
});
</script>
