<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Pending Follow-ups</h4>
                <p class="card-description">Health records that need follow-up attention</p>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Animal</th>
                                <th>Condition</th>
                                <th>Follow-up Date</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $record): ?>
                                    <?php
                                    $today = time();
                                    $follow_up = strtotime($record->follow_up_date ?? 'now');
                                    $days_left = ceil(($follow_up - $today) / 86400);
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= $record->animal_name ?? 'N/A' ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $record->tag_number ?? '' ?></small>
                                        </td>
                                        <td><?= $record->condition ?></td>
                                        <td>
                                            <?= date('d M Y', strtotime($record->follow_up_date)) ?>
                                            <br>
                                            <small class="<?= $days_left < 0 ? 'text-danger' : 'text-warning' ?>">
                                                <?php if($days_left < 0): ?>
                                                    Overdue by <?= abs($days_left) ?> days
                                                <?php elseif($days_left == 0): ?>
                                                    Due today!
                                                <?php else: ?>
                                                    <?= $days_left ?> days left
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if($days_left < 0): ?>
                                                <span class="badge badge-danger">Overdue</span>
                                            <?php elseif($days_left <= 2): ?>
                                                <span class="badge badge-warning">Urgent</span>
                                            <?php else: ?>
                                                <span class="badge badge-info">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/health/edit/'.$record->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/health/mark_recovered/'.$record->id) ?>" class="btn btn-sm btn-success" title="Mark Recovered">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x text-success"></i>
                                        <p class="text-success mt-2">No pending follow-ups</p>
                                        <p class="text-muted">All health records are up to date</p>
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