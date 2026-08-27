<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Due for Delivery</h4>
                        <p class="card-description">Animals expected to deliver soon</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/breeding') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back to Breeding
                        </a>
                    </div>
                </div>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Female</th>
                                <th>Male</th>
                                <th>Mating Date</th>
                                <th>Expected Delivery</th>
                                <th>Days Left</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $record): ?>
                                    <?php
                                    $days_left = (strtotime($record->expected_delivery ?? 'now') - time()) / 86400;
                                    $is_urgent = $days_left < 7;
                                    ?>
                                    <tr class="<?= $is_urgent ? 'table-danger' : '' ?>">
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
                                            <strong><?= date('d M Y', strtotime($record->expected_delivery)) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge <?= $is_urgent ? 'badge-danger' : 'badge-warning' ?>">
                                                <?= round($days_left) ?> days
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $is_urgent ? 'danger' : 'warning' ?>">
                                                <?= $is_urgent ? 'Urgent' : 'Due Soon' ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/breeding/record_delivery/'.$record->id) ?>" class="btn btn-sm btn-success">
                                                <i class="fas fa-baby"></i> Record Delivery
                                            </a>
                                            <a href="<?= base_url('index.php/breeding/edit/'.$record->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x text-success"></i>
                                        <p class="text-success mt-2">No animals due for delivery</p>
                                        <p class="text-muted">All breeding records are up to date</p>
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