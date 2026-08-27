<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Health Records</h4>
                        <p class="card-description">Manage animal health records</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/health/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Health Record
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($records ?? []) ?></h3>
                                <small class="text-white-50">Total Records</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($pending_followups ?? []) ?></h3>
                                <small class="text-white-50">Pending Follow-ups</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count(array_filter($records ?? [], function($r) { return $r->recovered == 1; })) ?></h3>
                                <small class="text-white-50">Recovered</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count(array_filter($records ?? [], function($r) { return $r->recovered == 0 && strtotime($r->record_date) < strtotime('-7 days'); })) ?></h3>
                                <small class="text-white-50">Critical</small>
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
                
                <!-- Pending Follow-ups Alert -->
                <?php if(!empty($pending_followups)): ?>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-clock"></i> 
                        <strong><?= count($pending_followups) ?></strong> health records need follow-up!
                        <a href="<?= base_url('index.php/health/follow-up') ?>" class="alert-link">View now</a>
                    </div>
                <?php endif; ?>
                
                <!-- Table -->
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Animal</th>
                                <th>Condition</th>
                                <th>Date</th>
                                <th>Vet</th>
                                <th>Cost</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $record): ?>
                                    <tr>
                                        <td><?= $record->id ?></td>
                                        <td>
                                            <strong><?= $record->animal_name ?? 'N/A' ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $record->tag_number ?? '' ?></small>
                                        </td>
                                        <td><?= $record->condition ?></td>
                                        <td><?= date('d M Y', strtotime($record->record_date)) ?></td>
                                        <td><?= $record->vet_name ?? '-' ?></td>
                                        <td><?= $record->cost ? 'PKR ' . number_format($record->cost, 2) : '-' ?></td>
                                        <td>
                                            <?php if($record->recovered == 1): ?>
                                                <span class="badge badge-success">Recovered</span>
                                            <?php elseif(strtotime($record->follow_up_date ?? 'now') < time()): ?>
                                                <span class="badge badge-danger">Overdue</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Treatment</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/health/edit/'.$record->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/health/delete/'.$record->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php if($record->recovered == 0): ?>
                                                <a href="<?= base_url('index.php/health/mark_recovered/'.$record->id) ?>" class="btn btn-sm btn-success" title="Mark Recovered">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-notes-medical fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No health records found</p>
                                        <a href="<?= base_url('index.php/health/add') ?>" class="btn btn-primary btn-sm">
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