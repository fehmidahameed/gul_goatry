<div class="row">
    <div class="col-12">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h2 class="text-white mb-2">
                    <i class="fas fa-file-invoice-dollar me-2"></i> Financial Report
                </h2>
                <p class="text-white-50 mb-0">
                    Complete financial analysis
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
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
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
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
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
    <div class="col-xl-3 col-lg-6 col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Profit Margin</p>
                        <h3 class="text-<?= ($total_revenue ?? 0) > 0 && (($total_profit ?? 0) / ($total_revenue ?? 1)) * 100 >= 20 ? 'success' : 'danger' ?> mb-0">
                            <?= ($total_revenue ?? 0) > 0 ? number_format((($total_profit ?? 0) / ($total_revenue ?? 1)) * 100, 1) : 0 ?>%
                        </h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-percent fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Revenue Summary</h4>
                <table class="table">
                    <tr>
                        <td>Today</td>
                        <td class="text-success fw-bold">PKR <?= number_format($today_revenue ?? 0, 2) ?></td>
                    </tr>
                    <tr>
                        <td>This Month</td>
                        <td class="text-success fw-bold">PKR <?= number_format($monthly_revenue ?? 0, 2) ?></td>
                    </tr>
                    <tr>
                        <td>This Year</td>
                        <td class="text-success fw-bold">PKR <?= number_format($yearly_revenue ?? 0, 2) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td class="text-success fw-bold">PKR <?= number_format($total_revenue ?? 0, 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Expense Summary</h4>
                <table class="table">
                    <tr>
                        <td>Today</td>
                        <td class="text-danger fw-bold">PKR <?= number_format($today_expenses ?? 0, 2) ?></td>
                    </tr>
                    <tr>
                        <td>This Month</td>
                        <td class="text-danger fw-bold">PKR <?= number_format($monthly_expenses ?? 0, 2) ?></td>
                    </tr>
                    <tr>
                        <td>This Year</td>
                        <td class="text-danger fw-bold">PKR <?= number_format($yearly_expenses ?? 0, 2) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td class="text-danger fw-bold">PKR <?= number_format($total_expenses ?? 0, 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Expense Breakdown -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Expense Breakdown by Category</h4>
                <?php if(!empty($expense_breakdown)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($expense_breakdown as $cat): ?>
                                    <tr>
                                        <td><?= ucfirst($cat->expense_category) ?></td>
                                        <td>PKR <?= number_format($cat->total, 2) ?></td>
                                        <td>
                                            <?php $pct = ($total_expenses > 0) ? ($cat->total / $total_expenses) * 100 : 0; ?>
                                            <?= number_format($pct, 1) ?>%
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