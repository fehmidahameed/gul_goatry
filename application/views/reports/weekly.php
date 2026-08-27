<div class="row">
    <div class="col-12">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-calendar-week me-2"></i> Weekly Report
                </h2>
                <p class="text-white-50 mb-0">
                    <?= date('M d, Y', strtotime('-7 days')) ?> - <?= date('M d, Y') ?>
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
                        <p class="text-muted mb-1">Total Orders</p>
                        <h2 class="mb-0"><?= $weekly_orders ?? 0 ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-shopping-cart fa-2x text-primary"></i>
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
                        <p class="text-muted mb-1">Weekly Revenue</p>
                        <h2 class="mb-0">PKR <?= number_format($weekly_revenue ?? 0) ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-money-bill-wave fa-2x text-success"></i>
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
                        <p class="text-muted mb-1">Weekly Expenses</p>
                        <h2 class="mb-0">PKR <?= number_format($weekly_expenses ?? 0) ?></h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-money-bill-wave fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Breakdown -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Daily Breakdown</h4>
                <p class="card-description">Revenue and orders by day</p>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($daily_data as $day): ?>
                                <tr>
                                    <td><?= date('M d, Y', strtotime($day['date'])) ?></td>
                                    <td><?= date('l', strtotime($day['date'])) ?></td>
                                    <td><?= $day['orders'] ?></td>
                                    <td>PKR <?= number_format($day['revenue'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>