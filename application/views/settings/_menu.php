<div class="card">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            <a href="<?= base_url('index.php/settings/general') ?>" class="list-group-item list-group-item-action <?= ($active_menu == 'general') ? 'active' : '' ?>">
                <i class="fas fa-sliders-h me-2"></i> 
                <div>
                    <div>General Settings</div>
                    <small class="text-muted">Farm name, address, contact</small>
                </div>
            </a>
            <a href="<?= base_url('index.php/settings/farm') ?>" class="list-group-item list-group-item-action <?= ($active_menu == 'farm') ? 'active' : '' ?>">
                <i class="fas fa-tractor me-2"></i>
                <div>
                    <div>Farm Settings</div>
                    <small class="text-muted">Description, license, tax</small>
                </div>
            </a>
            <a href="<?= base_url('index.php/settings/invoice') ?>" class="list-group-item list-group-item-action <?= ($active_menu == 'invoice') ? 'active' : '' ?>">
                <i class="fas fa-file-invoice me-2"></i>
                <div>
                    <div>Invoice Settings</div>
                    <small class="text-muted">Prefix, tax, terms</small>
                </div>
            </a>
            <a href="<?= base_url('index.php/settings/system') ?>" class="list-group-item list-group-item-action <?= ($active_menu == 'system') ? 'active' : '' ?>">
                <i class="fas fa-shield-alt me-2"></i>
                <div>
                    <div>System Settings</div>
                    <small class="text-muted">Security, maintenance</small>
                </div>
            </a>
            <a href="<?= base_url('index.php/settings/email') ?>" class="list-group-item list-group-item-action <?= ($active_menu == 'email') ? 'active' : '' ?>">
                <i class="fas fa-envelope me-2"></i>
                <div>
                    <div>Email Settings</div>
                    <small class="text-muted">SMTP, notifications</small>
                </div>
            </a>
            <a href="<?= base_url('index.php/settings/backup') ?>" class="list-group-item list-group-item-action <?= ($active_menu == 'backup') ? 'active' : '' ?>">
                <i class="fas fa-database me-2"></i>
                <div>
                    <div>Backup</div>
                    <small class="text-muted">Database backup</small>
                </div>
            </a>
        </div>
    </div>
</div>