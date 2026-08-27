<div class="row">
    <div class="col-md-3">
        <?php $this->load->view('settings/_menu'); ?>
    </div>
    <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Database Backup</h4>
                <p class="card-description">Manage database backups</p>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-database fa-4x text-white mb-3"></i>
                                <h4 class="text-white">Create Backup</h4>
                                <p class="text-white-50">Download complete database backup</p>
                                <a href="<?= base_url('index.php/settings/download_backup') ?>" class="btn btn-light text-primary">
                                    <i class="fas fa-download"></i> Download Backup
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-upload fa-4x text-white mb-3"></i>
                                <h4 class="text-white">Restore Backup</h4>
                                <p class="text-white-50">Upload backup file to restore</p>
                                <form action="#" method="post" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <input type="file" class="form-control" name="backup_file" accept=".sql,.zip">
                                    </div>
                                    <button type="submit" class="btn btn-light text-success">
                                        <i class="fas fa-upload"></i> Restore
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Note:</strong> Database backup includes all farm data including animals, products, orders, and user information.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>