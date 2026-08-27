<div class="row">
    <div class="col-12">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-calendar me-2"></i> Yearly Report
                </h2>
                <p class="text-white-50 mb-0">
                    <?= $year ?? date('Y') ?> | Complete yearly overview
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-xl-4 col-lg-4 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Revenue</p>
                        <h3 class="text-success mb-0">PKR <?= number_format($total_revenue ?? 0) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-arrow-up fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Expenses</p>
                        <h3 class="text-danger mb-0">PKR <?= number_format($total_expenses ?? 0) ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-arrow-down fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Profit</p>
                        <h3 class="text-<?= ($total_profit ?? 0) >= 0 ? 'success' : 'danger' ?> mb-0">
                            PKR <?= number_format($total_profit ?? 0) ?>
                        </h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Breakdown -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Monthly Breakdown</h4>
                <p class="card-description">Revenue and expenses by month</p>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Revenue</th>
                                <th>Expenses</th>
                                <th>Profit</th>
                                <th>Margin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($monthly_data as $month): ?>
                                <tr>
                                    <td><strong><?= $month['month'] ?></strong></td>
                                    <td class="text-success">PKR <?= number_format($month['revenue'], 2) ?></td>
                                    <td class="text-danger">PKR <?= number_format($month['expenses'], 2) ?></td>
                                    <td class="text-<?= $month['profit'] >= 0 ? 'success' : 'danger' ?>">
                                        PKR <?= number_format($month['profit'], 2) ?>
                                    </td>
                                    <td>
                                        <?php $margin = $month['revenue'] > 0 ? ($month['profit'] / $month['revenue']) * 100 : 0; ?>
                                        <span class="badge bg-<?= $margin >= 20 ? 'success' : ($margin >= 10 ? 'warning' : 'danger') ?>">
                                            <?= number_format($margin, 1) ?>%
                                        </span>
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