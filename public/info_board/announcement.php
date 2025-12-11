<?php
require_once __DIR__ . '/../../config/db.php';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Fetch all announcements
$stmt = $pdo->query("SELECT * FROM uap_announcements ORDER BY created_at DESC");
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separate latest and others
$latest = $announcements[0] ?? null;
$others = array_slice($announcements, 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Announcements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  /* Minimalist Design */
  .announcements-container {
    height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    margin: 0;
    padding: 0;
    overflow: hidden;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
  }

  .main-content {
    height: 100%;
    display: flex;
    overflow: hidden;
    gap: 0;
  }

  .left-col, .right-col {
    height: 100%;
  }

  /* Left side layout - Minimalist */
  .left-col {
    flex: 3;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    padding: 30px;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
  }

  .main-announcement {
    flex: 1.5;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: white;
    cursor: pointer;
  }

  .main-announcement:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
  }

  .main-announcement img {
    width: 100%;
    height: 60%;
    object-fit: cover;
    border-radius: 16px 16px 0 0;
  }

  .main-announcement .card-body {
    height: 40%;
    overflow-y: auto;
    padding: 24px;
    display: flex;
    flex-direction: column;
  }

  .main-announcement .card-body h3 {
    border-left: 4px solid #198754;
    padding-left: 16px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: color 0.2s ease;
  }

  .main-announcement .card-body h3:hover {
    color: #198754;
  }

  /* Tile grid below - Minimalist */
  .announcement-tiles {
    flex: 1;
    overflow-y: auto;
    margin-top: 24px;
  }

  .announcement-tiles img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 12px 12px 0 0;
    transition: transform 0.3s ease;
  }

  .announcement-tiles .card {
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background: white;
    cursor: pointer;
  }

  .announcement-tiles .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  }

  .announcement-tiles .card:hover img {
    transform: scale(1.05);
  }

  .announcement-tiles .card-body {
    padding: 16px;
  }

  .announcement-tiles .card-title {
    font-weight: 600;
    margin-bottom: 8px;
    cursor: pointer;
    transition: color 0.2s ease;
  }

  .announcement-tiles .card-title:hover {
    color: #198754;
  }

  /* Right side: scrollable list - Minimalist */
  .right-col {
    flex: 1;
    background: white;
    border-left: 1px solid rgba(0,0,0,0.05);
    padding: 30px;
    overflow-y: auto;
    box-shadow: -8px 0 25px rgba(0,0,0,0.04);
  }

  .announcement-list {
    border: none;
  }

  .announcement-list a {
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 8px;
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    background: white;
    cursor: pointer;
  }

  .announcement-list .list-group-item:hover {
    background: linear-gradient(135deg, #f8fff8 0%, #f0f9f0 100%);
    border-color: #198754;
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(25, 135, 84, 0.1);
  }

  .announcement-list .list-group-item {
    padding: 16px 20px;
    border: none;
    margin-bottom: 8px;
  }

  .announcement-title {
    font-weight: 600;
    margin-bottom: 6px;
    cursor: pointer;
    transition: color 0.2s ease;
    line-height: 1.4;
  }

  .announcement-title:hover {
    color: #198754;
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
    background: linear-gradient(90deg, #198754, #20c997);
    border-radius: 3px;
  }

  /* Custom modal solution - Minimalist */
  .custom-modal {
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

  .custom-modal.active {
    display: flex;
  }

  .custom-modal-content {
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

  .btn-close {
    opacity: 0.7;
    transition: opacity 0.2s ease;
  }

  .btn-close:hover {
    opacity: 1;
  }

  .modal-body {
    padding: 30px;
  }

  .modal-body img {
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  }

  .modal-footer {
    border-top: 1px solid rgba(0,0,0,0.08);
    padding: 20px 30px;
    background: #f8f9fa;
    border-radius: 0 0 20px 20px;
  }

  .btn-success {
    background: linear-gradient(135deg, #198754, #20c997);
    border: none;
    border-radius: 10px;
    padding: 10px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(25, 135, 84, 0.3);
  }

  /* Date styling */
  .date-badge {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  /* Scrollbar styling - Minimalist */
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
    .main-content {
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

  /* Text utilities */
  .text-muted {
    color: #6c757d !important;
  }

  .text-success {
    color: #198754 !important;
  }
</style>
</head>
<body>
<div class="announcements-container">
  <div class="main-content">
    <!-- Left column -->
    <div class="left-col">
      <?php if ($latest): ?>
        <div class="main-announcement mb-4" onclick="openCustomModal(<?= $latest['id'] ?>)">
          <div class="card border-0 h-100">
            <img src="<?= htmlspecialchars($latest['image'] ?: 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80') ?>" alt="<?= htmlspecialchars($latest['title']) ?>">
            <div class="card-body">
              <h3 class="fw-bold text-success" onclick="openCustomModal(<?= $latest['id'] ?>)"><?= htmlspecialchars($latest['title']) ?></h3>
              <div class="d-flex align-items-center mb-3">
                <span class="date-badge">
                  <i class="far fa-calendar me-1"></i>
                  <?= date('M d, Y', strtotime($latest['created_at'])) ?>
                </span>
              </div>
              <p class="text-muted mb-3 flex-grow-1"><?= nl2br(htmlspecialchars(substr($latest['content'], 0, 300))) ?>...</p>
              <button class="btn btn-success align-self-start" onclick="event.stopPropagation(); openCustomModal(<?= $latest['id'] ?>)">
                <i class="fas fa-book-open me-2"></i>Read More
              </button>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="empty-state text-muted">
          <i class="fas fa-bullhorn fa-3x mb-3"></i>
          <h4>No announcements available</h4>
          <p>Check back later for updates</p>
        </div>
      <?php endif; ?>

      <!-- Tiles -->
      <?php if (!empty($others)): ?>
      <div class="announcement-tiles">
        <h4 class="section-title">More Announcements</h4>
        <div class="row g-3">
          <?php foreach ($others as $a): ?>
            <div class="col-md-4 col-sm-6">
              <div class="card border-0 shadow-sm" onclick="openCustomModal(<?= $a['id'] ?>)">
                <img src="<?= htmlspecialchars($a['image'] ?: 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80') ?>" alt="<?= htmlspecialchars($a['title']) ?>">
                <div class="card-body">
                  <h6 class="card-title text-success" onclick="openCustomModal(<?= $a['id'] ?>)"><?= htmlspecialchars($a['title']) ?></h6>
                  <div class="d-flex align-items-center text-muted">
                    <span class="date-badge">
                      <i class="far fa-calendar me-1 small"></i>
                      <?= date('M d, Y', strtotime($a['created_at'])) ?>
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
      <h4 class="section-title">All Announcements</h4>
      <div class="list-group announcement-list">
        <?php foreach ($announcements as $post): ?>
          <a href="#" class="list-group-item list-group-item-action" onclick="openCustomModal(<?= $post['id'] ?>)">
            <div class="d-flex w-100 justify-content-between align-items-start">
              <div class="me-3 flex-grow-1">
                <p class="announcement-title text-success mb-2"><?= htmlspecialchars($post['title']) ?></p>
                <div class="d-flex align-items-center text-muted">
                  <span class="date-badge">
                    <i class="far fa-calendar me-1 small"></i>
                    <?= date('M d, Y', strtotime($post['created_at'])) ?>
                  </span>
                </div>
              </div>
              <i class="fas fa-chevron-right text-muted mt-2"></i>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Custom Modal -->
<div id="customModal" class="custom-modal">
  <div class="custom-modal-content">
    <div class="modal-header">
      <h5 class="modal-title fw-bold" id="modalTitle"></h5>
      <button type="button" class="btn-close" onclick="closeCustomModal()" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <img id="modalImage" class="img-fluid rounded mb-4" alt="">
      <div class="d-flex align-items-center mb-4">
        <span class="date-badge">
          <i class="far fa-calendar me-2"></i>
          <span id="modalDate"></span>
        </span>
      </div>
      <p class="text-muted lh-lg" id="modalContent"></p>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-success" onclick="closeCustomModal()">
        <i class="fas fa-times me-2"></i>Close
      </button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Announcement data
  const announcements = <?= json_encode($announcements) ?>;

  function openCustomModal(id) {
    const announcement = announcements.find(a => a.id == id);
    if (!announcement) return;

    // Stop slideshow when modal opens
    if (window.parent && window.parent.stopSlideshow) {
      window.parent.stopSlideshow();
    }

    // Populate modal content
    document.getElementById('modalTitle').textContent = announcement.title;
    document.getElementById('modalImage').src = announcement.image || 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80';
    document.getElementById('modalImage').alt = announcement.title;
    document.getElementById('modalDate').textContent = new Date(announcement.created_at).toLocaleDateString('en-US', { 
      year: 'numeric', 
      month: 'short', 
      day: 'numeric' 
    });
    document.getElementById('modalContent').textContent = announcement.content;

    // Show modal
    document.getElementById('customModal').classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeCustomModal() {
    // Hide modal
    document.getElementById('customModal').classList.remove('active');
    document.body.style.overflow = '';

    // Restart slideshow when modal closes (if not paused)
    if (window.parent && window.parent.startSlideshow && !window.parent.paused) {
      window.parent.startSlideshow();
    }
  }

  // Close modal when clicking on backdrop
  document.getElementById('customModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeCustomModal();
    }
  });

  // Close modal with Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('customModal').classList.contains('active')) {
      closeCustomModal();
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
</body>
</html>