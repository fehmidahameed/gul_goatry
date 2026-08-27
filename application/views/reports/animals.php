<div class="row">
    <div class="col-12">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-paw me-2"></i> Animal Report
                </h2>
                <p class="text-white-50 mb-0">
                    Livestock statistics and analysis
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Animals</p>
                        <h2 class="mb-0"><?= ($goats ?? 0) + ($sheep ?? 0) ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-paw fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Goats</p>
                        <h2 class="mb-0"><?= $goats ?? 0 ?></h2>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-goat fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Sheep</p>
                        <h2 class="mb-0"><?= $sheep ?? 0 ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-sheep fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Breeding Records</p>
                        <h2 class="mb-0"><?= $breeding_stats['total'] ?? 0 ?></h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-heart fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Breakdown -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Status Breakdown</h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total_status = array_sum($status_counts ?? []); ?>
                            <?php foreach($status_counts as $status => $count): ?>
                                <tr>
                                    <td><?= ucfirst($status) ?></td>
                                    <td><?= $count ?></td>
                                    <td>
                                        <?php $pct = $total_status > 0 ? ($count / $total_status) * 100 : 0; ?>
                                        <div class="progress" style="height:20px;">
                                            <div class="progress-bar bg-<?= match($status) {
                                                'active' => 'success',
                                                'pregnant' => 'warning',
                                                'lactating' => 'info',
                                                'sold' => 'secondary',
                                                'deceased' => 'danger',
                                                default => 'secondary'
                                            } ?>" style="width: <?= $pct ?>%;">
                                                <?= number_format($pct, 1) ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Health Status</h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Health</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total_health = array_sum($health_counts ?? []); ?>
                            <?php foreach($health_counts as $health => $count): ?>
                                <tr>
                                    <td><?= ucfirst($health) ?></td>
                                    <td><?= $count ?></td>
                                    <td>
                                        <?php $pct = $total_health > 0 ? ($count / $total_health) * 100 : 0; ?>
                                        <div class="progress" style="height:20px;">
                                            <div class="progress-bar bg-<?= match($health) {
                                                'healthy' => 'success',
                                                'sick' => 'danger',
                                                'treatment' => 'warning',
                                                'quarantine' => 'secondary',
                                                default => 'secondary'
                                            } ?>" style="width: <?= $pct ?>%;">
                                                <?= number_format($pct, 1) ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Breeding Stats -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Breeding Statistics</h4>
                <div class="row">
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <h4 class="text-primary mb-0"><?= $breeding_stats['total'] ?? 0 ?></h4>
                            <small class="text-muted">Total Records</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <h4 class="text-success mb-0"><?= $breeding_stats['confirmed'] ?? 0 ?></h4>
                            <small class="text-muted">Confirmed</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <h4 class="text-info mb-0"><?= $breeding_stats['delivered'] ?? 0 ?></h4>
                            <small class="text-muted">Delivered</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <h4 class="text-danger mb-0"><?= $breeding_stats['failed'] ?? 0 ?></h4>
                            <small class="text-muted">Failed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>