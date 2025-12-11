<?php
require_once __DIR__ . '/../../config/db.php';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Fetch all events
$stmt = $pdo->query("SELECT * FROM uap_events WHERE is_used = 1 ORDER BY created_at DESC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separate latest and others
$latest = $events[0] ?? null;
$others = array_slice($events, 1);
?>

<!-- Events Content - Self-contained with custom modal system -->
<div class="events-page-wrapper">
  <!-- Scoped CSS for events page only -->
  <style>
    .events-page-wrapper {
      font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
      width: 100vw;
      height: 100vh;
      overflow: hidden;
      background: #f8f9fa;
      margin: 0;
      padding: 0;
    }
    
    .events-page-wrapper * {
      box-sizing: border-box;
    }

    /* Main Layout */
    .events-container {
      height: 100vh;
      display: flex;
      overflow: hidden;
      background: #f8f9fa;
    }

    .left-col, .right-col {
      height: 100%;
    }

    /* Left side layout */
    .left-col {
      flex: 3;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      padding: 30px;
      background: rgba(255, 255, 255, 0.8);
    }

    .main-event {
      flex: 1.5;
      overflow: hidden;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      background: white;
      cursor: pointer;
    }

    .main-event:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .main-event img {
      width: 100%;
      height: 60%;
      object-fit: cover;
      border-radius: 16px 16px 0 0;
    }

    .main-event .card-body {
      height: 40%;
      overflow-y: auto;
      padding: 24px;
      display: flex;
      flex-direction: column;
    }

    .event-type-badge {
      background: linear-gradient(135deg, #004d00 0%, #006600 100%);
      color: white;
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      display: inline-block;
      margin-bottom: 12px;
      align-self: flex-start;
    }

    /* Tile grid below */
    .event-tiles {
      flex: 1;
      overflow-y: auto;
      margin-top: 24px;
    }

    .event-tiles img {
      width: 100%;
      height: 140px;
      object-fit: cover;
      border-radius: 12px 12px 0 0;
      transition: transform 0.3s ease;
    }

    .event-tiles .card {
      border-radius: 12px;
      overflow: hidden;
      transition: all 0.3s ease;
      background: white;
      cursor: pointer;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .event-tiles .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    .event-tiles .card:hover img {
      transform: scale(1.05);
    }

    .event-tiles .card-body {
      padding: 16px;
    }

    .event-tiles .card-title {
      font-weight: 600;
      margin-bottom: 8px;
      cursor: pointer;
      transition: color 0.2s ease;
      color: #004d00;
    }

    .event-tiles .card-title:hover {
      color: #006600;
    }

    /* Right side: scrollable list */
    .right-col {
      flex: 1;
      background: white;
      border-left: 1px solid rgba(0,0,0,0.05);
      padding: 30px;
      overflow-y: auto;
      box-shadow: -8px 0 25px rgba(0,0,0,0.04);
    }

    .event-list {
      border: none;
    }

    .event-list a {
      text-decoration: none;
      border-radius: 12px;
      margin-bottom: 8px;
      border: 1px solid rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      background: white;
      cursor: pointer;
    }

    .event-list .list-group-item:hover {
      background: linear-gradient(135deg, #f8fff8 0%, #f0f9f0 100%);
      border-color: #004d00;
      transform: translateX(4px);
      box-shadow: 0 4px 12px rgba(0, 77, 0, 0.1);
    }

    .event-list .list-group-item {
      padding: 16px 20px;
      border: none;
      margin-bottom: 8px;
    }

    .event-title {
      font-weight: 600;
      margin-bottom: 6px;
      cursor: pointer;
      transition: color 0.2s ease;
      line-height: 1.4;
      color: #004d00;
    }

    .event-title:hover {
      color: #006600;
    }

    .section-title {
      position: relative;
      padding-bottom: 12px;
      margin-bottom: 24px;
      font-weight: 700;
      color: #2c3e50;
    }

    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 3px;
      background: linear-gradient(90deg, #004d00, #006600);
      border-radius: 3px;
    }

    /* Custom modal solution */
    .events-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(8px);
      z-index: 9999;
      justify-content: center;
      align-items: center;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .events-modal.active {
      display: flex;
    }

    .events-modal-content {
      background: white;
      border-radius: 20px;
      max-width: 800px;
      width: 90%;
      max-height: 85vh;
      overflow-y: auto;
      box-shadow: 0 25px 50px rgba(0,0,0,0.2);
      animation: slideUp 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    @keyframes slideUp {
      from { 
        opacity: 0;
        transform: translateY(30px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }

    .modal-header {
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      border-bottom: 1px solid rgba(0,0,0,0.08);
      padding: 24px 30px 20px;
      border-radius: 20px 20px 0 0;
    }

    .modal-title {
      font-weight: 700;
      color: #2c3e50;
      line-height: 1.3;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      opacity: 0.7;
      transition: opacity 0.2s ease;
      color: #666;
    }

    .modal-close:hover {
      opacity: 1;
    }

    .modal-body {
      padding: 30px;
    }

    .modal-body img {
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      width: 100%;
      max-height: 400px;
      object-fit: cover;
    }

    .modal-footer {
      border-top: 1px solid rgba(0,0,0,0.08);
      padding: 20px 30px;
      background: #f8f9fa;
      border-radius: 0 0 20px 20px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #004d00, #006600);
      border: none;
      border-radius: 10px;
      padding: 10px 24px;
      font-weight: 600;
      transition: all 0.3s ease;
      color: white;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 15px rgba(0, 77, 0, 0.3);
    }

    /* Date styling */
    .date-badge {
      background: rgba(0, 77, 0, 0.1);
      color: #004d00;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.85em;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    /* Scrollbar styling */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(0,0,0,0.02);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: rgba(0,0,0,0.1);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: rgba(0,0,0,0.2);
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
      .events-container {
        flex-direction: column;
      }
      
      .left-col, .right-col {
        flex: none;
        height: 50%;
      }
      
      .right-col {
        border-left: none;
        border-top: 1px solid rgba(0,0,0,0.05);
      }
    }

    /* Empty state styling */
    .empty-state {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
      text-align: center;
      padding: 40px;
      color: #6c757d;
    }

    .empty-state i {
      opacity: 0.5;
      margin-bottom: 20px;
    }
  </style>

  <div class="events-container">
    <!-- Left column -->
    <div class="left-col">
      <?php if ($latest): ?>
        <div class="main-event mb-4" onclick="openEventModal(<?= $latest['id'] ?>)">
          <div class="card border-0 h-100">
            <img src="<?= htmlspecialchars($latest['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80') ?>" alt="<?= htmlspecialchars($latest['title']) ?>">
            <div class="card-body">
              <span class="event-type-badge"><?= htmlspecialchars($latest['type']) ?></span>
              <h3 class="event-title" onclick="openEventModal(<?= $latest['id'] ?>)"><?= htmlspecialchars($latest['title']) ?></h3>
              <div class="d-flex align-items-center mb-3">
                <span class="date-badge">
                  <i class="far fa-calendar me-1"></i>
                  <?= date('M d, Y', strtotime($latest['created_at'])) ?>
                </span>
              </div>
              <p class="text-muted mb-3 flex-grow-1"><?= nl2br(htmlspecialchars(substr($latest['content'], 0, 300))) ?>...</p>
              <button class="btn btn-primary align-self-start" onclick="event.stopPropagation(); openEventModal(<?= $latest['id'] ?>)">
                <i class="fas fa-calendar-alt me-2"></i>View Details
              </button>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="empty-state text-muted">
          <i class="fas fa-calendar-times fa-3x mb-3"></i>
          <h4>No events available</h4>
          <p>Check back later for upcoming events</p>
        </div>
      <?php endif; ?>

      <!-- Tiles -->
      <?php if (!empty($others)): ?>
      <div class="event-tiles">
        <h4 class="section-title">More Events</h4>
        <div class="row g-3">
          <?php foreach ($others as $event): ?>
            <div class="col-md-4 col-sm-6">
              <div class="card border-0 shadow-sm" onclick="openEventModal(<?= $event['id'] ?>)">
                <img src="<?= htmlspecialchars($event['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80') ?>" alt="<?= htmlspecialchars($event['title']) ?>">
                <div class="card-body">
                  <span class="event-type-badge" style="font-size: 0.65rem; padding: 4px 10px;">
                    <?= htmlspecialchars($event['type']) ?>
                  </span>
                  <h6 class="card-title"><?= htmlspecialchars($event['title']) ?></h6>
                  <div class="d-flex align-items-center text-muted">
                    <span class="date-badge" style="font-size: 0.75rem;">
                      <i class="far fa-calendar me-1 small"></i>
                      <?= date('M d, Y', strtotime($event['created_at'])) ?>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Right column -->
    <div class="right-col">
      <h4 class="section-title">All Events</h4>
      <div class="list-group event-list">
        <?php foreach ($events as $event): ?>
          <a href="#" class="list-group-item list-group-item-action" onclick="openEventModal(<?= $event['id'] ?>)">
            <div class="d-flex w-100 justify-content-between align-items-start">
              <div class="me-3 flex-grow-1">
                <p class="event-title mb-2"><?= htmlspecialchars($event['title']) ?></p>
                <div class="d-flex align-items-center text-muted">
                  <span class="date-badge">
                    <i class="far fa-calendar me-1 small"></i>
                    <?= date('M d, Y', strtotime($event['created_at'])) ?>
                  </span>
                </div>
              </div>
              <span class="event-type-badge" style="font-size: 0.65rem; padding: 4px 10px;">
                <?= htmlspecialchars($event['type']) ?>
              </span>
            </div>
          </a>
        <?php endforeach; ?>
        <?php if (empty($events)): ?>
          <div class="empty-state text-muted">
            <i class="fas fa-calendar-times fa-2x mb-3"></i>
            <p class="mb-0">No events to display</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Custom Modal -->
  <div id="eventsModal" class="events-modal">
    <div class="events-modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Event Details</h5>
        <button type="button" class="modal-close" onclick="closeEventModal()">×</button>
      </div>
      <div class="modal-body">
        <span class="event-type-badge" id="modalEventType"></span>
        <h4 class="mb-3" id="modalEventTitle"></h4>
        <img id="modalEventImage" class="img-fluid rounded mb-4" alt="">
        <div class="d-flex align-items-center mb-4">
          <span class="date-badge">
            <i class="far fa-calendar me-2"></i>
            <span id="modalEventDate"></span>
          </span>
        </div>
        <p class="text-muted lh-lg" id="modalEventContent"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="closeEventModal()">
          <i class="fas fa-times me-2"></i>Close
        </button>
      </div>
    </div>
  </div>

  <script>
    // Event data
    const events = <?= json_encode($events) ?>;

    function openEventModal(id) {
      const event = events.find(e => e.id == id);
      if (!event) return;

      // Stop slideshow when modal opens
      if (window.parent && window.parent.stopSlideshow) {
        window.parent.stopSlideshow();
      }

      // Populate modal content
      document.getElementById('modalEventType').textContent = event.type;
      document.getElementById('modalEventTitle').textContent = event.title;
      document.getElementById('modalEventImage').src = event.image || 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80';
      document.getElementById('modalEventImage').alt = event.title;
      document.getElementById('modalEventDate').textContent = new Date(event.created_at).toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
      });
      document.getElementById('modalEventContent').textContent = event.content;

      // Show modal
      document.getElementById('eventsModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeEventModal() {
      // Hide modal
      document.getElementById('eventsModal').classList.remove('active');
      document.body.style.overflow = '';

      // Restart slideshow when modal closes (if not paused)
      if (window.parent && window.parent.startSlideshow && !window.parent.paused) {
        window.parent.startSlideshow();
      }
    }

    // Close modal when clicking on backdrop
    document.getElementById('eventsModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeEventModal();
      }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && document.getElementById('eventsModal').classList.contains('active')) {
        closeEventModal();
      }
    });

    // Clean up any existing Bootstrap backdrops on load
    document.addEventListener('DOMContentLoaded', function() {
      const existingBackdrops = document.querySelectorAll('.modal-backdrop');
      existingBackdrops.forEach(backdrop => backdrop.remove());
      document.body.classList.remove('modal-open');
      document.body.style.overflow = '';
      document.body.style.paddingRight = '';
    });
  </script>
</div>