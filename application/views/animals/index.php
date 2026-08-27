<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Animal Management</h4>
                        <p class="card-description">Manage all livestock on your farm</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/animals/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Animal
                        </a>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mt-3">
                    <div class="col-md-2 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['total'] ?? 0 ?></h3>
                                <small class="text-white-50">Total</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['goats'] ?? 0 ?></h3>
                                <small class="text-white-50">Goats</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['sheep'] ?? 0 ?></h3>
                                <small class="text-white-50">Sheep</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['pregnant'] ?? 0 ?></h3>
                                <small class="text-white-50">Pregnant</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['lactating'] ?? 0 ?></h3>
                                <small class="text-white-50">Lactating</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['active'] ?? 0 ?></h3>
                                <small class="text-white-50">Active</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Alerts -->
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
                
                <!-- Table -->
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tag #</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Gender</th>
                                <th>Breed</th>
                                <th>Status</th>
                                <th>Health</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($animals)): ?>
                                <?php foreach($animals as $animal): ?>
                                    <tr>
                                        <td><strong><?= $animal->tag_number ?></strong></td>
                                        <td><?= $animal->name ?? '-' ?></td>
                                        <td>
                                            <?php if($animal->type == 'goat'): ?>
                                                <span class="badge badge-primary">Goat</span>
                                            <?php else: ?>
                                                <span class="badge badge-success">Sheep</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($animal->gender == 'male'): ?>
                                                <span class="badge badge-info">Male</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Female</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $animal->breed ?? '-' ?></td>
                                        <td>
                                            <?php
                                            $status_badge = match($animal->status) {
                                                'active' => 'badge-success',
                                                'pregnant' => 'badge-warning',
                                                'lactating' => 'badge-info',
                                                'sold' => 'badge-secondary',
                                                'deceased' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $status_badge ?>">
                                                <?= ucfirst($animal->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $health_badge = match($animal->health_status) {
                                                'healthy' => 'badge-success',
                                                'sick' => 'badge-danger',
                                                'treatment' => 'badge-warning',
                                                'quarantine' => 'badge-secondary',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $health_badge ?>">
                                                <?= ucfirst($animal->health_status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/animals/view/'.$animal->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/animals/edit/'.$animal->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/animals/delete/'.$animal->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this animal?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-paw fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No animals found</p>
                                        <a href="<?= base_url('index.php/animals/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Animal
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>