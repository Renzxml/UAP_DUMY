<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-3">
                <i class="fas fa-crown text-warning"></i> SuperAdmin Dashboard
            </h1>
            <p class="text-muted">Welcome, <?= htmlspecialchars(SessionHelper::getUserName()) ?>! You have full system control.</p>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-palette fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted">Theme</h6>
                            <h4 class="mb-0">Customization</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="<?= BASE_URL ?>/?url=superadmin/theme_customization" class="btn btn-sm btn-primary w-100">
                        <i class="fas fa-edit"></i> Customize
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-users-cog fa-2x text-success"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted">System</h6>
                            <h4 class="mb-0">Management</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="<?= BASE_URL ?>/?url=admin/dashboard" class="btn btn-sm btn-success w-100">
                        <i class="fas fa-cog"></i> Admin Panel
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-database fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted">Database</h6>
                            <h4 class="mb-0">Status</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <span class="badge bg-success w-100">
                        <i class="fas fa-check-circle"></i> Connected
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-shield-alt fa-2x text-warning"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted">Security</h6>
                            <h4 class="mb-0">Level</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <span class="badge bg-warning w-100">
                        <i class="fas fa-crown"></i> SuperAdmin
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="<?= BASE_URL ?>/?url=superadmin/theme_customization" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-paint-brush fa-2x d-block mb-2"></i>
                                Customize Theme
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?= BASE_URL ?>/?url=admin/dashboard" class="btn btn-outline-success w-100 py-3">
                                <i class="fas fa-user-shield fa-2x d-block mb-2"></i>
                                Admin Dashboard
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="<?= BASE_URL ?>/?url=user/home" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-user fa-2x d-block mb-2"></i>
                                User View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
