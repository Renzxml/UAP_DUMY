<div class="d-flex flex-column h-100">
  <!-- Logo -->
  <div class="sidebar-header p-3 text-center border-bottom">
    <img src="<?= BASE_URL ?>/images/logo.png" alt="UCC Logo" style="max-width: 60px;">
    <h5 class="mt-2 mb-0 text-white">
      <i class="fas fa-crown text-warning"></i> SuperAdmin
    </h5>
  </div>

  <!-- Navigation -->
  <nav class="flex-grow-1 p-3">
    <ul class="nav flex-column">
      <li class="nav-item mb-2">
        <a href="<?= BASE_URL ?>/?url=superadmin/dashboard" class="nav-link text-white">
          <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="<?= BASE_URL ?>/?url=superadmin/theme_customization" class="nav-link text-white">
          <i class="fas fa-palette me-2"></i> Theme Customization
        </a>
      </li>
      
      <hr class="text-white-50">
      
      <li class="nav-item mb-2">
        <a href="<?= BASE_URL ?>/?url=admin/dashboard" class="nav-link text-white-50">
          <i class="fas fa-user-shield me-2"></i> Admin Panel
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="<?= BASE_URL ?>/?url=user/home" class="nav-link text-white-50">
          <i class="fas fa-user me-2"></i> User View
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="<?= BASE_URL ?>/?url=guest/welcome" class="nav-link text-white-50">
          <i class="fas fa-home me-2"></i> Guest View
        </a>
      </li>
    </ul>
  </nav>

  <!-- User Info & Logout -->
  <div class="sidebar-footer p-3 border-top">
    <div class="d-flex align-items-center mb-2">
      <div class="flex-shrink-0">
        <i class="fas fa-user-circle fa-2x text-white"></i>
      </div>
      <div class="flex-grow-1 ms-2">
        <div class="text-white small"><?= htmlspecialchars(SessionHelper::getUserName()) ?></div>
        <div class="text-white-50 small">SuperAdmin</div>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/?url=superadmin/logout" class="btn btn-danger btn-sm w-100">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</div>

<style>
.admin-sidebar {
  width: 250px;
  background: var(--sidebar-bg, #2c3e50);
  color: var(--sidebar-text, #ecf0f1);
  min-height: 100vh;
}

.admin-sidebar .nav-link {
  border-radius: 5px;
  transition: all 0.3s;
}

.admin-sidebar .nav-link:hover {
  background: rgba(255, 255, 255, 0.1);
  transform: translateX(5px);
}

.admin-sidebar .nav-link.active {
  background: rgba(255, 255, 255, 0.2);
}
</style>
