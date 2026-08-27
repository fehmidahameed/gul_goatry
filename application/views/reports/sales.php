<div class="row">
    <div class="col-12">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-shopping-cart me-2"></i> Sales Report
                </h2>
                <p class="text-white-50 mb-0">
                    Order and revenue analysis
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
                        <p class="text-muted mb-1">Total Orders</p>
                        <h2 class="mb-0"><?= $total_orders ?? 0 ?></h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-shopping-cart fa-2x text-primary"></i>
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
                        <h2 class="mb-0">PKR <?= number_format($total_revenue ?? 0) ?></h2>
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
                        <p class="text-muted mb-1">Monthly Revenue</p>
                        <h2 class="mb-0">PKR <?= number_format($monthly_revenue ?? 0) ?></h2>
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
                        <p class="text-muted mb-1">Avg Order Value</p>
                        <h2 class="mb-0">PKR <?= ($total_orders ?? 0) > 0 ? number_format(($total_revenue ?? 0) / ($total_orders ?? 1), 2) : 0 ?></h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-calculator fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Status -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Order Status</h4>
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
                            <?php $total_orders_status = array_sum($order_status_counts ?? []); ?>
                            <?php foreach($order_status_counts as $status => $count): ?>
                                <tr>
                                    <td><?= ucfirst($status) ?></td>
                                    <td><?= $count ?></td>
                                    <td>
                                        <?php $pct = $total_orders_status > 0 ? ($count / $total_orders_status) * 100 : 0; ?>
                                        <div class="progress" style="height:20px;">
                                            <div class="progress-bar bg-<?= match($status) {
                                                'delivered' => 'success',
                                                'processing' => 'warning',
                                                'pending' => 'secondary',
                                                'cancelled' => 'danger',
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
                <h4 class="card-title">Payment Status</h4>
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
                            <?php $total_payment = array_sum($payment_status_counts ?? []); ?>
                            <?php foreach($payment_status_counts as $status => $count): ?>
                                <tr>
                                    <td><?= ucfirst($status) ?></td>
                                    <td><?= $count ?></td>
                                    <td>
                                        <?php $pct = $total_payment > 0 ? ($count / $total_payment) * 100 : 0; ?>
                                        <div class="progress" style="height:20px;">
                                            <div class="progress-bar bg-<?= match($status) {
                                                'paid' => 'success',
                                                'partial' => 'warning',
                                                'pending' => 'danger',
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

<!-- Top Customers -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Top Customers</h4>
                <p class="card-description">Highest spending customers</p>
                <?php if(!empty($top_customers)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; ?>
                                <?php foreach($top_customers as $customer): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $customer->customer_name ?></td>
                                        <td><?= $customer->total_orders ?? 0 ?></td>
                                        <td>PKR <?= number_format($customer->total_spent ?? 0, 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No customer data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>