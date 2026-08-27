<div class="row">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-chart-bar me-2"></i> Reports Dashboard
                </h2>
                <p class="text-white-50 mb-0">
                    View complete farm analytics and statistics
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mt-4">
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Animals</p>
                        <h2 class="mb-0 text-dark"><?= $total_animals ?? 0 ?></h2>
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
                        <p class="text-muted mb-1">Total Revenue</p>
                        <h2 class="mb-0 text-success">PKR <?= number_format($total_revenue ?? 0) ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-money-bill-wave fa-2x text-success"></i>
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
                        <p class="text-muted mb-1">Total Expenses</p>
                        <h2 class="mb-0 text-danger">PKR <?= number_format($total_expenses ?? 0) ?></h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-money-bill-wave fa-2x text-danger"></i>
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
                        <h2 class="mb-0 text-<?= (($total_revenue ?? 0) - ($total_expenses ?? 0)) >= 0 ? 'success' : 'danger' ?>">
                            PKR <?= number_format(($total_revenue ?? 0) - ($total_expenses ?? 0)) ?>
                        </h2>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Overview -->
<div class="row mt-4">
    <div class="col-xl-6 col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Monthly Overview</h4>
                <p class="card-description">This month's performance</p>
                <div class="row">
                    <div class="col-6 text-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <h5 class="text-success mb-0">PKR <?= number_format($monthly_revenue ?? 0) ?></h5>
                            <small class="text-muted">Revenue</small>
                        </div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <h5 class="text-danger mb-0">PKR <?= number_format($monthly_expenses ?? 0) ?></h5>
                            <small class="text-muted">Expenses</small>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between">
                        <span class="text-dark">Profit Margin</span>
                        <span class="fw-bold <?= ($profit ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= ($monthly_revenue ?? 0) > 0 ? round((($profit ?? 0) / ($monthly_revenue ?? 1)) * 100, 2) : 0 ?>%
                        </span>
                    </div>
                    <div class="progress mt-1">
                        <div class="progress-bar bg-<?= ($profit ?? 0) >= 0 ? 'success' : 'danger' ?>" 
                             style="width: <?= ($monthly_revenue ?? 0) > 0 ? min((($profit ?? 0) / ($monthly_revenue ?? 1)) * 100, 100) : 0 ?>%">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Quick Stats</h4>
                <p class="card-description">Key metrics</p>
                <div class="row">
                    <div class="col-4 text-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                            <h5 class="text-primary mb-0"><?= $total_goats ?? 0 ?></h5>
                            <small class="text-muted">Goats</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="bg-success bg-opacity-10 p-2 rounded">
                            <h5 class="text-success mb-0"><?= $total_sheep ?? 0 ?></h5>
                            <small class="text-muted">Sheep</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                            <h5 class="text-warning mb-0"><?= $pregnant_animals ?? 0 ?></h5>
                            <small class="text-muted">Pregnant</small>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-4 text-center">
                        <div class="bg-info bg-opacity-10 p-2 rounded">
                            <h5 class="text-info mb-0"><?= $total_orders ?? 0 ?></h5>
                            <small class="text-muted">Orders</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="bg-danger bg-opacity-10 p-2 rounded">
                            <h5 class="text-danger mb-0"><?= $total_customers ?? 0 ?></h5>
                            <small class="text-muted">Customers</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="bg-secondary bg-opacity-10 p-2 rounded">
                            <h5 class="text-secondary mb-0"><?= $total_health ?? 0 ?></h5>
                            <small class="text-muted">Health Records</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Report Types -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Report Types</h4>
                <p class="card-description">Select a report to view detailed analytics</p>
                <div class="row">
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/daily') ?>" class="btn btn-primary w-100 py-3 mb-2 text-white">
                            <i class="fas fa-calendar-day d-block mb-1"></i>
                            <small>Daily Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/weekly') ?>" class="btn btn-info w-100 py-3 mb-2 text-white">
                            <i class="fas fa-calendar-week d-block mb-1"></i>
                            <small>Weekly Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/monthly') ?>" class="btn btn-warning w-100 py-3 mb-2 text-white">
                            <i class="fas fa-calendar-alt d-block mb-1"></i>
                            <small>Monthly Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/yearly') ?>" class="btn btn-success w-100 py-3 mb-2 text-white">
                            <i class="fas fa-calendar d-block mb-1"></i>
                            <small>Yearly Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/financial') ?>" class="btn btn-danger w-100 py-3 mb-2 text-white">
                            <i class="fas fa-file-invoice-dollar d-block mb-1"></i>
                            <small>Financial Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/animals') ?>" class="btn btn-secondary w-100 py-3 mb-2 text-white">
                            <i class="fas fa-paw d-block mb-1"></i>
                            <small>Animal Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/reports/sales') ?>" class="btn btn-dark w-100 py-3 mb-2 text-white">
                            <i class="fas fa-shopping-cart d-block mb-1"></i>
                            <small>Sales Report</small>
                        </a>
                    </div>
                    <div class="col-md-3 col-6">
                        <a href="<?= base_url('index.php/expenses/report') ?>" class="btn bg-purple w-100 py-3 mb-2 text-white" style="background-color: #7B20C7;">
                            <i class="fas fa-money-bill-wave d-block mb-1"></i>
                            <small>Expense Report</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-purple {
        background-color: #7B20C7 !important;
    }
    .text-dark {
        color: #1a1a2e !important;
    }
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
</style>