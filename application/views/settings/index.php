<div class="row">
    <!-- Sidebar Menu -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-primary">
                    <i class="fas fa-cog me-2"></i> Settings Menu
                </h5>
                <hr>
                <div class="list-group list-group-flush">
                    <a href="<?= base_url('index.php/settings') ?>" class="list-group-item list-group-item-action active">
                        <i class="fas fa-th-large me-2"></i> Dashboard
                    </a>
                    <a href="<?= base_url('index.php/settings/general') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-sliders-h me-2"></i> General
                        <small class="d-block text-muted">Farm name, address, contact</small>
                    </a>
                    <a href="<?= base_url('index.php/settings/farm') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-tractor me-2"></i> Farm
                        <small class="d-block text-muted">Description, license, tax</small>
                    </a>
                    <a href="<?= base_url('index.php/settings/invoice') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-file-invoice me-2"></i> Invoice
                        <small class="d-block text-muted">Prefix, tax, terms</small>
                    </a>
                    <a href="<?= base_url('index.php/settings/system') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-shield-alt me-2"></i> System
                        <small class="d-block text-muted">Security, maintenance</small>
                    </a>
                    <a href="<?= base_url('index.php/settings/email') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-envelope me-2"></i> Email
                        <small class="d-block text-muted">SMTP, notifications</small>
                    </a>
                    <a href="<?= base_url('index.php/settings/backup') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-database me-2"></i> Backup
                        <small class="d-block text-muted">Database backup</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
        <!-- Header -->
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="text-white mb-1">
                            <i class="fas fa-cog me-2"></i> System Settings
                        </h2>
                        <p class="text-white-50 mb-0">
                            <i class="fas fa-info-circle me-1"></i> Configure and manage your farm management system
                        </p>
                    </div>
                    <div class="col-md-4 text-end d-none d-md-block">
                        <i class="fas fa-tools fa-4x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Cards -->
        <div class="row mt-4">
            <!-- General Settings -->
            <div class="col-xl-6 col-lg-6 col-md-12 grid-margin stretch-card">
                <div class="card card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-primary mb-2">Basic</span>
                                <h5 class="card-title mb-1">General Settings</h5>
                                <p class="card-description text-muted small">Farm name, address, contact information</p>
                            </div>
                            <div class="icon-box bg-primary-soft">
                                <i class="fas fa-sliders-h fa-2x text-primary"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-check-circle text-success me-1"></i> 6 settings</span>
                                <span><i class="fas fa-edit text-warning me-1"></i> Configurable</span>
                            </div>
                            <a href="<?= base_url('index.php/settings/general') ?>" class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-arrow-right me-1"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Farm Settings -->
            <div class="col-xl-6 col-lg-6 col-md-12 grid-margin stretch-card">
                <div class="card card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-info mb-2">Farm</span>
                                <h5 class="card-title mb-1">Farm Settings</h5>
                                <p class="card-description text-muted small">Description, license, tax ID</p>
                            </div>
                            <div class="icon-box bg-info-soft">
                                <i class="fas fa-tractor fa-2x text-info"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-check-circle text-success me-1"></i> 4 settings</span>
                                <span><i class="fas fa-edit text-warning me-1"></i> Configurable</span>
                            </div>
                            <a href="<?= base_url('index.php/settings/farm') ?>" class="btn btn-info w-100 mt-3 text-white">
                                <i class="fas fa-arrow-right me-1"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Settings -->
            <div class="col-xl-6 col-lg-6 col-md-12 grid-margin stretch-card">
                <div class="card card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-success mb-2">Billing</span>
                                <h5 class="card-title mb-1">Invoice Settings</h5>
                                <p class="card-description text-muted small">Prefix, tax rate, terms</p>
                            </div>
                            <div class="icon-box bg-success-soft">
                                <i class="fas fa-file-invoice fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-check-circle text-success me-1"></i> 4 settings</span>
                                <span><i class="fas fa-edit text-warning me-1"></i> Configurable</span>
                            </div>
                            <a href="<?= base_url('index.php/settings/invoice') ?>" class="btn btn-success w-100 mt-3 text-white">
                                <i class="fas fa-arrow-right me-1"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Settings -->
            <div class="col-xl-6 col-lg-6 col-md-12 grid-margin stretch-card">
                <div class="card card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-danger mb-2">Security</span>
                                <h5 class="card-title mb-1">System Settings</h5>
                                <p class="card-description text-muted small">Maintenance, registration, security</p>
                            </div>
                            <div class="icon-box bg-danger-soft">
                                <i class="fas fa-shield-alt fa-2x text-danger"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-check-circle text-success me-1"></i> 6 settings</span>
                                <span><i class="fas fa-edit text-warning me-1"></i> Configurable</span>
                            </div>
                            <a href="<?= base_url('index.php/settings/system') ?>" class="btn btn-danger w-100 mt-3 text-white">
                                <i class="fas fa-arrow-right me-1"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Settings -->
            <div class="col-xl-6 col-lg-6 col-md-12 grid-margin stretch-card">
                <div class="card card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-warning mb-2">Communication</span>
                                <h5 class="card-title mb-1">Email Settings</h5>
                                <p class="card-description text-muted small">SMTP, protocol, notifications</p>
                            </div>
                            <div class="icon-box bg-warning-soft">
                                <i class="fas fa-envelope fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-check-circle text-success me-1"></i> 7 settings</span>
                                <span><i class="fas fa-edit text-warning me-1"></i> Configurable</span>
                            </div>
                            <a href="<?= base_url('index.php/settings/email') ?>" class="btn btn-warning w-100 mt-3 text-white">
                                <i class="fas fa-arrow-right me-1"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Backup -->
            <div class="col-xl-6 col-lg-6 col-md-12 grid-margin stretch-card">
                <div class="card card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge badge-secondary mb-2">Maintenance</span>
                                <h5 class="card-title mb-1">Backup</h5>
                                <p class="card-description text-muted small">Database backup and restore</p>
                            </div>
                            <div class="icon-box bg-secondary-soft">
                                <i class="fas fa-database fa-2x text-secondary"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-check-circle text-success me-1"></i> 2 options</span>
                                <span><i class="fas fa-download text-info me-1"></i> Download</span>
                            </div>
                            <a href="<?= base_url('index.php/settings/backup') ?>" class="btn btn-secondary w-100 mt-3 text-white">
                                <i class="fas fa-arrow-right me-1"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Styles */
.card-hover {
    transition: all 0.3s ease;
    border: 1px solid #eef0f3;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border-color: #4B49AC;
}

.icon-box {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-primary-soft { background: #e8eaf6; }
.bg-info-soft { background: #e3f2fd; }
.bg-success-soft { background: #e8f5e9; }
.bg-danger-soft { background: #fce4ec; }
.bg-warning-soft { background: #fff3e0; }
.bg-secondary-soft { background: #f5f5f5; }

.list-group-item {
    border: none;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 2px;
    transition: all 0.3s;
}
.list-group-item:hover {
    background: #f0f2ff;
}
.list-group-item.active {
    background: #4B49AC;
    color: #fff;
}
.list-group-item.active .text-muted {
    color: rgba(255,255,255,0.7) !important;
}
.list-group-item small {
    font-size: 11px;
}
</style>