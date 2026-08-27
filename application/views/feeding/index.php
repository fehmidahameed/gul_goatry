<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Feeding Schedule</h4>
                        <p class="card-description">Manage animal feeding schedules</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/feeding/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Schedule
                        </a>
                        <a href="<?= base_url('index.php/feeding/today') ?>" class="btn btn-info">
                            <i class="fas fa-calendar-day"></i> Today's Feeding
                        </a>
                    </div>
                </div>
                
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
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Animal Type</th>
                                <th>Age Group</th>
                                <th>Feed Type</th>
                                <th>Quantity</th>
                                <th>Frequency</th>
                                <th>Time Slot</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($schedules)): ?>
                                <?php foreach($schedules as $schedule): ?>
                                    <tr>
                                        <td><?= $schedule->id ?></td>
                                        <td>
                                            <span class="badge badge-<?= $schedule->animal_type == 'goat' ? 'primary' : 'success' ?>">
                                                <?= ucfirst($schedule->animal_type) ?>
                                            </span>
                                        </td>
                                        <td><?= str_replace('/', ' / ', $schedule->age_group) ?></td>
                                        <td><strong><?= $schedule->feed_type ?></strong></td>
                                        <td><?= $schedule->quantity_kg ?> kg</td>
                                        <td><?= $schedule->frequency_per_day ?>x/day</td>
                                        <td><?= $schedule->time_slot ?? 'Flexible' ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/feeding/edit/'.$schedule->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/feeding/delete/'.$schedule->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-utensils fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No feeding schedules found</p>
                                        <a href="<?= base_url('index.php/feeding/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Schedule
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