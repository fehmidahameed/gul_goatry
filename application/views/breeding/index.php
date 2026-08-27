<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Breeding Records</h4>
                        <p class="card-description">Manage all breeding records</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/breeding/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Breeding Record                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['total'] ?? 0 ?></h3>
                                <small class="text-white-50">Total</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['confirmed'] ?? 0 ?></h3>
                                <small class="text-white-50">Confirmed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['delivered'] ?? 0 ?></h3>
                                <small class="text-white-50">Delivered</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['failed'] ?? 0 ?></h3>
                                <small class="text-white-50">Failed</small>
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
                                <th>ID</th>
                                <th>Female</th>
                                <th>Male</th>
                                <th>Mating Date</th>
                                <th>Expected Delivery</th>
                                <th>Status</th>
                                <th>Offspring</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $record): ?>
                                    <tr>
                                        <td><?= $record->id ?></td>
                                        <td>
                                            <strong><?= $record->female_name ?? 'N/A' ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $record->female_tag ?? '' ?></small>
                                        </td>
                                        <td>
                                            <strong><?= $record->male_name ?? 'N/A' ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $record->male_tag ?? '' ?></small>
                                        </td>
                                        <td><?= date('d M Y', strtotime($record->mating_date)) ?></td>
                                        <td>
                                            <?= $record->expected_delivery ? date('d M Y', strtotime($record->expected_delivery)) : '-' ?>
                                            <?php if($record->expected_delivery && $record->pregnancy_status != 'delivered'): ?>
                                                <br>
                                                <small class="text-<?= (strtotime($record->expected_delivery) - time()) < 604800 ? 'danger' : 'warning' ?>">
                                                    <?= round((strtotime($record->expected_delivery) - time()) / 86400) ?> days left
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status_badge = match($record->pregnancy_status) {
                                                'confirmed' => 'badge-success',
                                                'suspected' => 'badge-warning',
                                                'delivered' => 'badge-info',
                                                'failed' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $status_badge ?>">
                                                <?= ucfirst($record->pregnancy_status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= $record->offspring_count ?? 0 ?>
                                            <?php if($record->offspring_count > 0): ?>
                                                <br>
                                                <small class="text-success"><?= $record->offspring_alive ?? 0 ?> alive</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if($record->pregnancy_status == 'confirmed' && !$record->actual_delivery): ?>
                                                <a href="<?= base_url('index.php/breeding/record_delivery/'.$record->id) ?>" class="btn btn-sm btn-success" title="Record Delivery">
                                                    <i class="fas fa-baby"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('index.php/breeding/edit/'.$record->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/breeding/delete/'.$record->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-heart fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No breeding records found</p>
                                        <a href="<?= base_url('index.php/breeding/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Record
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