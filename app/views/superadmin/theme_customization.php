<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-3">
                <i class="fas fa-palette"></i> Theme Customization
            </h1>
            <p class="text-muted">Customize colors and fonts for the entire system</p>
        </div>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/?url=superadmin/theme_customization">
        <div class="row">
            <!-- Color Settings -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-fill-drip"></i> Color Settings
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Primary Color</label>
                                <input type="color" class="form-control form-control-color" name="primary_color" 
                                       value="<?= htmlspecialchars($themeSettings['primary_color'] ?? '#007bff') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Secondary Color</label>
                                <input type="color" class="form-control form-control-color" name="secondary_color" 
                                       value="<?= htmlspecialchars($themeSettings['secondary_color'] ?? '#6c757d') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Success Color</label>
                                <input type="color" class="form-control form-control-color" name="success_color" 
                                       value="<?= htmlspecialchars($themeSettings['success_color'] ?? '#28a745') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Danger Color</label>
                                <input type="color" class="form-control form-control-color" name="danger_color" 
                                       value="<?= htmlspecialchars($themeSettings['danger_color'] ?? '#dc3545') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Warning Color</label>
                                <input type="color" class="form-control form-control-color" name="warning_color" 
                                       value="<?= htmlspecialchars($themeSettings['warning_color'] ?? '#ffc107') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Info Color</label>
                                <input type="color" class="form-control form-control-color" name="info_color" 
                                       value="<?= htmlspecialchars($themeSettings['info_color'] ?? '#17a2b8') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Light Color</label>
                                <input type="color" class="form-control form-control-color" name="light_color" 
                                       value="<?= htmlspecialchars($themeSettings['light_color'] ?? '#f8f9fa') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Dark Color</label>
                                <input type="color" class="form-control form-control-color" name="dark_color" 
                                       value="<?= htmlspecialchars($themeSettings['dark_color'] ?? '#343a40') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Layout Colors -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-layer-group"></i> Layout Colors
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Sidebar Background</label>
                                <input type="color" class="form-control form-control-color" name="sidebar_bg" 
                                       value="<?= htmlspecialchars($themeSettings['sidebar_bg'] ?? '#2c3e50') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sidebar Text</label>
                                <input type="color" class="form-control form-control-color" name="sidebar_text" 
                                       value="<?= htmlspecialchars($themeSettings['sidebar_text'] ?? '#ecf0f1') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Navbar Background</label>
                                <input type="color" class="form-control form-control-color" name="navbar_bg" 
                                       value="<?= htmlspecialchars($themeSettings['navbar_bg'] ?? '#ffffff') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Navbar Text</label>
                                <input type="color" class="form-control form-control-color" name="navbar_text" 
                                       value="<?= htmlspecialchars($themeSettings['navbar_text'] ?? '#333333') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Font Settings -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-font"></i> Font Settings
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Body Font Family</label>
                            <select class="form-select" name="font_family">
                                <option value="Segoe UI, Tahoma, Geneva, Verdana, sans-serif" <?= ($themeSettings['font_family'] ?? '') === 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif' ? 'selected' : '' ?>>Segoe UI</option>
                                <option value="Arial, Helvetica, sans-serif" <?= ($themeSettings['font_family'] ?? '') === 'Arial, Helvetica, sans-serif' ? 'selected' : '' ?>>Arial</option>
                                <option value="Georgia, serif" <?= ($themeSettings['font_family'] ?? '') === 'Georgia, serif' ? 'selected' : '' ?>>Georgia</option>
                                <option value="'Times New Roman', Times, serif" <?= ($themeSettings['font_family'] ?? '') === "'Times New Roman', Times, serif" ? 'selected' : '' ?>>Times New Roman</option>
                                <option value="'Courier New', Courier, monospace" <?= ($themeSettings['font_family'] ?? '') === "'Courier New', Courier, monospace" ? 'selected' : '' ?>>Courier New</option>
                                <option value="'Roboto', sans-serif" <?= ($themeSettings['font_family'] ?? '') === "'Roboto', sans-serif" ? 'selected' : '' ?>>Roboto</option>
                                <option value="'Open Sans', sans-serif" <?= ($themeSettings['font_family'] ?? '') === "'Open Sans', sans-serif" ? 'selected' : '' ?>>Open Sans</option>
                                <option value="'Lato', sans-serif" <?= ($themeSettings['font_family'] ?? '') === "'Lato', sans-serif" ? 'selected' : '' ?>>Lato</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Heading Font Family</label>
                            <select class="form-select" name="heading_font">
                                <option value="Segoe UI, Tahoma, Geneva, Verdana, sans-serif" <?= ($themeSettings['heading_font'] ?? '') === 'Segoe UI, Tahoma, Geneva, Verdana, sans-serif' ? 'selected' : '' ?>>Segoe UI</option>
                                <option value="Arial, Helvetica, sans-serif" <?= ($themeSettings['heading_font'] ?? '') === 'Arial, Helvetica, sans-serif' ? 'selected' : '' ?>>Arial</option>
                                <option value="Georgia, serif" <?= ($themeSettings['heading_font'] ?? '') === 'Georgia, serif' ? 'selected' : '' ?>>Georgia</option>
                                <option value="'Times New Roman', Times, serif" <?= ($themeSettings['heading_font'] ?? '') === "'Times New Roman', Times, serif" ? 'selected' : '' ?>>Times New Roman</option>
                                <option value="'Roboto', sans-serif" <?= ($themeSettings['heading_font'] ?? '') === "'Roboto', sans-serif" ? 'selected' : '' ?>>Roboto</option>
                                <option value="'Open Sans', sans-serif" <?= ($themeSettings['heading_font'] ?? '') === "'Open Sans', sans-serif" ? 'selected' : '' ?>>Open Sans</option>
                                <option value="'Lato', sans-serif" <?= ($themeSettings['heading_font'] ?? '') === "'Lato', sans-serif" ? 'selected' : '' ?>>Lato</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Base Font Size</label>
                            <select class="form-select" name="font_size_base">
                                <option value="14px" <?= ($themeSettings['font_size_base'] ?? '') === '14px' ? 'selected' : '' ?>>14px (Small)</option>
                                <option value="16px" <?= ($themeSettings['font_size_base'] ?? '') === '16px' ? 'selected' : '' ?>>16px (Default)</option>
                                <option value="18px" <?= ($themeSettings['font_size_base'] ?? '') === '18px' ? 'selected' : '' ?>>18px (Large)</option>
                                <option value="20px" <?= ($themeSettings['font_size_base'] ?? '') === '20px' ? 'selected' : '' ?>>20px (Extra Large)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <a href="<?= BASE_URL ?>/?url=superadmin/reset_theme" 
                               class="btn btn-warning"
                               onclick="return confirm('Are you sure you want to reset to default theme?')">
                                <i class="fas fa-undo"></i> Reset to Defaults
                            </a>
                            <a href="<?= BASE_URL ?>/?url=superadmin/dashboard" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.form-control-color {
    width: 100%;
    height: 50px;
    cursor: pointer;
}
</style>
