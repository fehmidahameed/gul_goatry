<div class="row">
    <div class="col-12">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-calendar-alt me-2"></i> Monthly Report
                </h2>
                <p class="text-white-50 mb-0">
                    <?= date('F Y') ?> | Complete monthly overview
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
                        <p class="text-muted mb-1">Revenue</p>
                        <h3 class="text-success mb-0">PKR <?= number_format($monthly_revenue ?? 0) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-arrow-up fa-2x text-success"></i>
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
                        <p class="text-muted mb-1">Expenses</p>
                        <h3 class="text-danger mb-0">PKR <?= number_format($monthly_expenses ?? 0) ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-arrow-down fa-2x text-danger"></i>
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
                        <p class="text-muted mb-1">Profit</p>
                        <h3 class="text-<?= ($profit ?? 0) >= 0 ? 'success' : 'danger' ?> mb-0">
                            PKR <?= number_format($profit ?? 0) ?>
                        </h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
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
                        <p class="text-muted mb-1">Total Orders</p>
                        <h3 class="text-primary mb-0"><?= $total_orders ?? 0 ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Expense Breakdown -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Expense Breakdown by Category</h4>
                <p class="card-description">Monthly expense distribution</p>
                <?php if(!empty($expense_breakdown)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Count</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($expense_breakdown as $cat): ?>
                                    <tr>
                                        <td><?= ucfirst($cat->expense_category) ?></td>
                                        <td>PKR <?= number_format($cat->total, 2) ?></td>
                                        <td><?= $cat->count ?></td>
                                        <td>
                                            <?php $pct = ($monthly_expenses > 0) ? ($cat->total / $monthly_expenses) * 100 : 0; ?>
                                            <div class="progress" style="height:20px;">
                                                <div class="progress-bar bg-<?= match($cat->expense_category) {
                                                    'feed' => 'success',
                                                    'medical' => 'danger',
                                                    'equipment' => 'primary',
                                                    'staff' => 'info',
                                                    'transport' => 'warning',
                                                    'utilities' => 'secondary',
                                                    'maintenance' => 'dark',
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
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No expense data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>