<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title"><?= ucfirst($type) ?> Feeding Schedule</h4>
                        <p class="card-description">Filtered by <?= $type ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/feeding') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back to Schedules
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Age Group</th>
                                <th>Feed Type</th>
                                <th>Quantity</th>
                                <th>Frequency</th>
                                <th>Time Slot</th>
                                <th>Instructions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($schedules)): ?>
                                <?php foreach($schedules as $schedule): ?>
                                    <tr>
                                        <td><?= str_replace('/', ' / ', $schedule->age_group) ?></td>
                                        <td><strong><?= $schedule->feed_type ?></strong></td>
                                        <td><?= $schedule->quantity_kg ?> kg</td>
                                        <td><?= $schedule->frequency_per_day ?>x/day</td>
                                        <td><?= $schedule->time_slot ?? 'Flexible' ?></td>
                                        <td><?= $schedule->instructions ?? '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-utensils fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No feeding schedules for <?= ucfirst($type) ?></p>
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