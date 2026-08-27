<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Pregnant Animals</h4>
                        <p class="card-description">All confirmed pregnant animals</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/breeding') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back to Breeding
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Female</th>
                                <th>Male</th>
                                <th>Mating Date</th>
                                <th>Expected Delivery</th>
                                <th>Days Left</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $record): ?>
                                    <?php
                                    $days_left = (strtotime($record->expected_delivery ?? 'now') - time()) / 86400;
                                    ?>
                                    <tr>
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
                                            <span class="badge <?= $days_left < 7 ? 'badge-danger' : 'badge-warning' ?>">
                                                <?= round($days_left) ?> days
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
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-heart fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No pregnant animals</p>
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