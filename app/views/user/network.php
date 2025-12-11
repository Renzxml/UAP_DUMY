<!-- network.php -->
<div class="network-page">
    <!-- Header -->
    <div class="network-header">
        <h3 class="fw-bold mb-0">Network Geo Job</h3>
        <div class="burger-menu" id="sidebarToggle">☰</div>
    </div>

    <!-- Tabs -->
    <div class="network-tabs">
        <button class="tab-btn active" data-tab="working">Currently Working</button>
        <button class="tab-btn" data-tab="type">Type of Work</button>
        <button class="tab-btn" data-tab="city">City</button>
        <button class="tab-btn" data-tab="unemployed">Unemployed</button>
        <button class="tab-btn" data-tab="all">All</button>
    </div>

    <!-- Body: Map + Sidebar -->
    <div class="network-body">
        <!-- Map -->
        <div class="network-map" id="mapCanvas"></div>

        <!-- Sidebar -->
        <div class="sidebar-panel" id="sidebar">
            <h5 class="fw-bold mb-3">Details</h5>
            <input type="text" class="search-network" placeholder="Search network..." />
            <div id="sidebar-info" class="mb-2 text-center text-muted small"></div>
            <div id="sidebar-content"></div>
        </div>
    </div>

    <div id="sidebar-overlay"></div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<style>
    /* Custom styles for the map legend */
    .legend {
        background: white;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        line-height: 18px;
        color: #555;
        max-height: 300px;
        overflow-y: auto;
    }
    
    .legend h4 {
        margin: 0 0 10px;
        font-size: 14px;
        font-weight: bold;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 5px;
    }
    
    .legend-icon {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        display: inline-block;
    }
    
    /* Sidebar list items with icons */
    .list-btn {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        border: none;
        background: none;
        border-bottom: 1px solid #eee;
        transition: background-color 0.2s;
    }
    
    .list-btn:hover {
        background-color: #f5f5f5;
    }
    
    .list-btn.highlight {
        background-color: #fff3cd;
        animation: pulse 1.2s ease-in-out;
    }
    
    @keyframes pulse {
        0% { background-color: #fff3cd; }
        50% { background-color: #ffeaa7; }
        100% { background-color: #fff3cd; }
    }
    
    .list-icon {
        width: 16px;
        height: 20px;
        margin-right: 10px;
        flex-shrink: 0;
    }
    
    .list-content {
        flex-grow: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .city-name {
        font-weight: 500;
    }
    
    .badge {
        background-color: #6c757d;
        color: white;
        padding: 3px 8px;
        border-radius: 10px;
        font-size: 12px;
    }
    
    /* Existing styles */
    .network-page {
        height: 100vh;
        display: flex;
        flex-direction: column;
    }
    
    .network-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    
    .network-tabs {
        display: flex;
        padding: 0 15px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        overflow-x: auto;
    }
    
    .tab-btn {
        padding: 10px 15px;
        border: none;
        background: none;
        border-bottom: 2px solid transparent;
        white-space: nowrap;
    }
    
    .tab-btn.active {
        border-bottom-color: #007bff;
        color: #007bff;
        font-weight: bold;
    }
    
    .network-body {
        display: flex;
        flex: 1;
        overflow: hidden;
    }
    
    .network-map {
        flex: 1;
        height: 100%;
    }
    
    .sidebar-panel {
        width: 300px;
        background-color: white;
        border-left: 1px solid #dee2e6;
        padding: 15px;
        overflow-y: auto;
        transition: transform 0.3s ease;
    }
    
    .search-network {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        margin-bottom: 15px;
    }
    
    .city-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .burger-menu {
        font-size: 24px;
        cursor: pointer;
    }
    
    #sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        display: none;
    }
    
    #sidebar-overlay.show {
        display: block;
    }
    
    @media (max-width: 768px) {
        .sidebar-panel {
            position: fixed;
            top: 0;
            right: 0;
            height: 100%;
            z-index: 1000;
            transform: translateX(100%);
        }
        
        .sidebar-panel.open {
            transform: translateX(0);
        }
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const data = {
        working: <?= json_encode($working_by_industry ?? []) ?>,
        type: <?= json_encode($type_of_work ?? []) ?>,
        city: <?= json_encode($city ?? []) ?>,
        unemployed: <?= json_encode($unemployed ?? 0) ?>,
        unemployed_by_city: <?= json_encode($unemployed_by_city ?? []) ?>,
        employed_total: <?= json_encode($employed_total ?? 0) ?>,
        all_coords: <?= json_encode($active_job_coords ?? []) ?>
    };

    // Map init
    const map = L.map('mapCanvas').setView([14.5995, 120.9842], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Color palette for different categories
    const colorPalette = [
        '#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd',
        '#8c564b', '#e377c2', '#7f7f7f', '#bcbd22', '#17becf',
        '#f39c12', '#16a085', '#2980b9', '#c0392b', '#9b59b6'
    ];
    
    function getColor(i) { 
        return colorPalette[i % colorPalette.length]; 
    }

    // Create custom pin icons with colors
    function createPinIcon(color, letter = '') {
        return L.divIcon({
            className: "custom-pin",
            html: `
                <div style="position: relative;">
                    <svg width="25" height="41" viewBox="0 0 25 41" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.5 0C5.596 0 0 5.596 0 12.5C0 21.5 12.5 41 12.5 41C12.5 41 25 21.5 25 12.5C25 5.596 19.404 0 12.5 0Z" fill="${color}"/>
                        <circle cx="12.5" cy="12.5" r="5.5" fill="white"/>
                    </svg>
                    <div style="position: absolute; top: 5px; left: 0; width: 100%; text-align: center; font-size: 10px; color: white; font-weight: bold; text-shadow: 1px 1px 1px rgba(0,0,0,0.5);">
                        ${letter}
                    </div>
                </div>
            `,
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });
    }

    // Create pin SVG for sidebar icons
    function createPinSvg(color, size = '16px') {
        return `
            <svg width="${size}" height="${size}" viewBox="0 0 25 41" style="margin-right: 8px;">
                <path d="M12.5 0C5.596 0 0 5.596 0 12.5C0 21.5 12.5 41 12.5 41C12.5 41 25 21.5 25 12.5C25 5.596 19.404 0 12.5 0Z" fill="${color}"/>
                <circle cx="12.5" cy="12.5" r="5.5" fill="white"/>
            </svg>
        `;
    }

    // marker storage - map uniqueKey -> marker
    const markers = {};
    // map list item identifier -> array of marker keys (so clicking a list opens its markers)
    const markerIndexMap = {};

    function makeMarkerKey(obj, fallbackIndex = null) {
        // prefer explicit id if provided, else lat/lng + optional fallback index
        if (obj && (obj.id || obj.user_id)) return `${obj.id || obj.user_id}`;
        if (obj && (obj.lat || obj.latitude) && (obj.lng || obj.longitude)) {
            return `${obj.lat??obj.latitude},${obj.lng??obj.longitude},${fallbackIndex ?? ''}`;
        }
        return `fallback-${fallbackIndex ?? Math.random()}`;
    }

    function addMarker(lat, lng, popupHtml, color, key, letter = '') {
        if (!lat || !lng) {
            lat = 14.5995; lng = 120.9842;
        }
        const markerKey = key || `${lat},${lng},${popupHtml}`;
        if (markers[markerKey]) return markers[markerKey];
        const marker = L.marker([parseFloat(lat), parseFloat(lng)], { 
            icon: createPinIcon(color, letter) 
        })
            .addTo(map)
            .bindPopup(popupHtml);
        markers[markerKey] = marker;
        return marker;
    }

    function clearMarkers() {
        Object.values(markers).forEach(m => map.removeLayer(m));
        for (const k in markers) delete markers[k];
        for (const k in markerIndexMap) delete markerIndexMap[k];
    }

    // UI refs
    const sidebarContent = document.getElementById('sidebar-content');
    const sidebarInfo = document.getElementById('sidebar-info');
    const searchInput = document.querySelector('.search-network');
    const tabs = document.querySelectorAll('.tab-btn');
    const burger = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    burger.addEventListener('click', () => { sidebar.classList.toggle('open'); overlay.classList.toggle('show'); });
    overlay.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.classList.remove('show'); });

    // Build lists with stable colors (use index)
    const workingList = (data.working || []).map((w, i) => ({
        name: w.industry_name,
        count: w.total_count,
        color: getColor(i),
        letter: w.industry_name ? w.industry_name.charAt(0).toUpperCase() : 'W',
        cities: w.locations || []
    }));

    const typeList = (data.type || []).map((t, i) => ({
        name: t.job_field_name,
        count: t.total_count,
        color: getColor(i),
        letter: t.job_field_name ? t.job_field_name.charAt(0).toUpperCase() : 'T',
        cities: t.locations || []
    }));

    const cityList = (data.city || []).map((c, i) => ({
        name: c.city || 'Metro Manila',
        count: c.alumni_count,
        lat: c.lat,
        lng: c.lng,
        color: getColor(i),
        letter: c.city ? c.city.charAt(0).toUpperCase() : 'C'
    }));

    const unemployedByCity = (data.unemployed_by_city || []).map((u,i) => ({
        name: u.city || 'Metro Manila',
        count: u.unemployed_count,
        lat: u.lat,
        lng: u.lng,
        color: getColor(i),
        letter: 'U'
    }));

    const employedTotal = data.employed_total || 0;
    const unemployedTotal = data.unemployed || 0;
    const allCoords = data.all_coords || [];

    // Legend HTML generator
    function renderLegend(list) {
        if (!list || !list.length) return '';
        return `
            <div class="legend">
                <h4>Legend</h4>
                ${list.map(l => `
                    <div class="legend-item">
                        <span class="legend-icon">${createPinSvg(l.color, '18px')}</span>
                        <span>${l.name}</span>
                    </div>
                `).join('')}
            </div>
        `;
    }

    // Render list helper (adds data-list-id attr)
    function renderList(list, tabName) {
        if (!list || !list.length) {
            sidebarContent.innerHTML = '<p class="text-center text-muted">No data available.</p>';
            return;
        }
        const html = ['<ul class="city-list">'];
        list.forEach((item, i) => {
            const listId = `${tabName}__${i}`;
            html.push(`
                <li>
                    <button class="list-btn" data-list-id="${listId}" data-tab="${tabName}" data-index="${i}">
                        ${createPinSvg(item.color, '16px')}
                        <div class="list-content">
                            <div>
                                <div class="city-name">${item.name}</div>
                                <small class="text-muted">${(item.cities && item.cities.length) ? item.cities.length + ' locations' : ''}</small>
                            </div>
                            <span class="badge">${item.count ?? 0}</span>
                        </div>
                    </button>
                </li>
            `);
        });
        html.push('</ul>');
        sidebarContent.innerHTML = html.join('') + renderLegend(list);
    }

    // Helper: open markers for a list id
    function openMarkersForListId(listId) {
        const markerKeys = markerIndexMap[listId] || [];
        if (!markerKeys.length) return;
        // open first marker and pan to it
        const mk = markerKeys[0];
        const marker = markers[mk];
        if (marker) {
            map.setView(marker.getLatLng(), 13, { animate: true });
            marker.openPopup();
        }
    }

    // Build each tab
    function showWorkingTab() {
        sidebarInfo.innerHTML = `<p class="text-center mb-2"><strong>${employedTotal}</strong> alumni are currently working.</p><small>Grouped by <strong>industry</strong>.</small>`;
        renderList(workingList, 'working');
        clearMarkers();

        workingList.forEach((industry, i) => {
            const listId = `working__${i}`;
            markerIndexMap[listId] = [];
            (industry.cities || []).forEach((c, j) => {
                // city item might contain lat/lng and optionally alumni array
                const lat = c.lat ?? c.latitude;
                const lng = c.lng ?? c.longitude;
                // create popup: show alumni names if provided (guard)
                let alumniInfo = '';
                if (c.alumni && Array.isArray(c.alumni) && c.alumni.length) {
                    alumniInfo = c.alumni.map(a => `<div>${a.name} — ${a.job_title ?? ''}</div>`).join('');
                } else {
                    alumniInfo = `<div>${c.alumni_name ?? 'Unknown'}</div>`;
                }
                const popup = `<strong>${industry.name}</strong><br>${c.city ?? c.city_name ?? ''}<br>${alumniInfo}`;
                const key = makeMarkerKey(c, `${i}-${j}`);
                addMarker(lat, lng, popup, industry.color, key, industry.letter);
                markerIndexMap[listId].push(key);
            });
        });
    }

    function showTypeTab() {
        sidebarInfo.innerHTML = `<p class="text-center mb-2">Job fields of employed alumni.</p><small>Grouped by <strong>type of work</strong>.</small>`;
        renderList(typeList, 'type');
        clearMarkers();

        typeList.forEach((jobType, i) => {
            const listId = `type__${i}`;
            markerIndexMap[listId] = [];
            (jobType.cities || []).forEach((c, j) => {
                const lat = c.lat ?? c.latitude;
                const lng = c.lng ?? c.longitude;
                const popup = `<strong>${jobType.name}</strong><br>${c.city ?? c.city_name ?? ''}<br><div>${c.alumni_name ?? 'Unknown'}</div>`;
                const key = makeMarkerKey(c, `${i}-${j}`);
                addMarker(lat, lng, popup, jobType.color, key, jobType.letter);
                markerIndexMap[listId].push(key);
            });
        });
    }

    function showCityTab() {
        sidebarInfo.innerHTML = '<small>Click a city to zoom on the map.</small>';
        renderList(cityList, 'city');
        clearMarkers();

        cityList.forEach((c, i) => {
            const listId = `city__${i}`;
            markerIndexMap[listId] = [];
            const popup = `<strong>${c.name}</strong><br>${c.count} employed alumni`;
            const key = makeMarkerKey(c, i);
            addMarker(c.lat, c.lng, popup, c.color, key, c.letter);
            markerIndexMap[listId].push(key);
            // optionally, add historical/all jobs in that city from allCoords
            allCoords.filter(job => (job.city_name ?? job.city) === c.name).forEach((job, k) => {
                const lat = job.lat ?? job.latitude;
                const lng = job.lng ?? job.longitude;
                const popup2 = `<strong>${job.alumni_name ?? 'Unknown'}</strong><br>${job.job_title ?? ''}`;
                const key2 = makeMarkerKey(job, `${i}-hist-${k}`);
                addMarker(lat, lng, popup2, c.color, key2, c.letter);
                markerIndexMap[listId].push(key2);
            });
        });
    }

    function showUnemployedTab() {
        sidebarInfo.innerHTML = `<p class="text-center mb-2"><strong>${unemployedTotal}</strong> alumni are <strong>unemployed</strong>.</p><small>Grouped by <strong>city</strong>.</small>`;
        renderList(unemployedByCity, 'unemployed');
        clearMarkers();

        unemployedByCity.forEach((c, i) => {
            const listId = `unemployed__${i}`;
            markerIndexMap[listId] = [];
            const popup = `<strong>${c.name}</strong><br>${c.count} unemployed alumni`;
            const key = makeMarkerKey(c, i);
            addMarker(c.lat, c.lng, popup, c.color, key, 'U');
            markerIndexMap[listId].push(key);
        });
    }

    function showAllTab() {
        const alumniSet = new Set(allCoords.map(job => job.user_id ?? job.id ?? job.alumni_id));
        sidebarInfo.innerHTML = `
            <p class="text-center mb-2">Found <strong>${allCoords.length}</strong> active job locations.</p>
            <p class="text-center mb-2">Total <strong>${alumniSet.size}</strong> alumni working.</p>
            <small>Each pin shows job details; click a pin to view the alumni.</small>
        `;
        sidebarContent.innerHTML = ''; // we'll show only legend here
        clearMarkers();

        // Group by job type for legend
        const jobTypes = {};
        allCoords.forEach((job, i) => {
            const jobType = job.job_field_name || job.industry_name || 'Other';
            if (!jobTypes[jobType]) {
                jobTypes[jobType] = {
                    name: jobType,
                    color: getColor(i),
                    letter: jobType.charAt(0).toUpperCase()
                };
            }
        });
        
        const legendList = Object.values(jobTypes);
        const legendHtml = `
            <div class="legend">
                <h4>Job Types</h4>
                ${legendList.map(item => `
                    <div class="legend-item">
                        <span class="legend-icon">${createPinSvg(item.color, '18px')}</span>
                        <span>${item.name}</span>
                    </div>
                `).join('')}
            </div>
        `;
        sidebarContent.innerHTML = legendHtml;

        allCoords.forEach((job, i) => {
            const lat = job.lat ?? job.latitude;
            const lng = job.lng ?? job.longitude;
            const jobType = job.job_field_name || job.industry_name || 'Other';
            const color = getColor(i);
            const letter = jobType.charAt(0).toUpperCase();
            const popup = `<strong>${job.alumni_name ?? 'Unknown Alumni'}</strong><br>${job.job_title ?? 'Job title hidden'}<br>${job.city_name ?? job.city ?? ''}<br><small>${jobType}</small>`;
            const key = makeMarkerKey(job, i);
            addMarker(lat, lng, popup, color, key, letter);
        });
    }

    // default
    showWorkingTab();
    // tab switching
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const which = tab.dataset.tab;
            if (which === 'working') showWorkingTab();
            else if (which === 'type') showTypeTab();
            else if (which === 'city') showCityTab();
            else if (which === 'unemployed') showUnemployedTab();
            else if (which === 'all') showAllTab();
        });
    });

    // list click -> open marker(s)
    sidebarContent.addEventListener('click', e => {
        const btn = e.target.closest('.list-btn');
        if (!btn) return;
        const listId = btn.dataset.listId;
        if (listId) openMarkersForListId(listId);
    });

    // search filter (works per active tab)
    searchInput.addEventListener('input', () => {
        const q = searchInput.value.toLowerCase();
        const activeTab = document.querySelector('.tab-btn.active').dataset.tab;
        if (activeTab === 'working') {
            const filtered = workingList.filter(i => i.name.toLowerCase().includes(q));
            renderList(filtered, 'working');
        } else if (activeTab === 'type') {
            const filtered = typeList.filter(i => i.name.toLowerCase().includes(q));
            renderList(filtered, 'type');
        } else if (activeTab === 'city') {
            const filtered = cityList.filter(i => i.name.toLowerCase().includes(q));
            renderList(filtered, 'city');
        } else if (activeTab === 'unemployed') {
            const filtered = unemployedByCity.filter(i => i.name.toLowerCase().includes(q));
            renderList(filtered, 'unemployed');
        }
    });

    // Highlight list item when marker is clicked
    function highlightListForMarkerKey(markerKey) {
        for (const listId in markerIndexMap) {
            if (markerIndexMap[listId].includes(markerKey)) {
                const btn = sidebarContent.querySelector(`[data-list-id="${listId}"]`);
                if (btn) {
                    btn.classList.add('highlight');
                    setTimeout(()=> btn.classList.remove('highlight'), 1200);
                }
            }
        }
    }
    
    // Attach marker click hooks
    setTimeout(() => {
        for (const key in markers) {
            const m = markers[key];
            if (m) {
                m.on('click', () => highlightListForMarkerKey(key));
            }
        }
    }, 500);

});
</script>