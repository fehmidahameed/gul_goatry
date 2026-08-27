<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Expense Report</h4>
                        <p class="card-description">Expense analytics and summary</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/expenses') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <!-- Summary Cards -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body p-3 text-center">
                                <h4 class="text-white mb-0">PKR <?= number_format($total ?? 0) ?></h4>
                                <small class="text-white-50">Total Expenses</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h4 class="text-white mb-0">PKR <?= number_format($monthly ?? 0) ?></h4>
                                <small class="text-white-50">This Month</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h4 class="text-white mb-0">PKR <?= number_format($last_30_days ?? 0) ?></h4>
                                <small class="text-white-50">Last 30 Days</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h4 class="text-white mb-0"><?= count($category_totals ?? []) ?></h4>
                                <small class="text-white-50">Categories</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Category Breakdown -->
                <h5 class="mt-4">Category Breakdown</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Total Amount</th>
                                <th>Count</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($category_totals)): ?>
                                <?php foreach($category_totals as $cat): ?>
                                    <tr>
                                        <td>
                                            <span class="badge badge-<?= match($cat->expense_category) {
                                                'feed' => 'success',
                                                'medical' => 'danger',
                                                'equipment' => 'primary',
                                                'staff' => 'info',
                                                'transport' => 'warning',
                                                'utilities' => 'secondary',
                                                'maintenance' => 'dark',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($cat->expense_category) ?>
                                            </span>
                                        </td>
                                        <td><strong>PKR <?= number_format($cat->total, 2) ?></strong></td>
                                        <td><?= $cat->count ?></td>
                                        <td>
                                            <?php 
                                            $percentage = ($total > 0) ? ($cat->total / $total) * 100 : 0;
                                            ?>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-<?= match($cat->expense_category) {
                                                    'feed' => 'success',
                                                    'medical' => 'danger',
                                                    'equipment' => 'primary',
                                                    'staff' => 'info',
                                                    'transport' => 'warning',
                                                    'utilities' => 'secondary',
                                                    'maintenance' => 'dark',
                                                    default => 'secondary'
                                                } ?>" style="width: <?= $percentage ?>%;">
                                                    <?= number_format($percentage, 1) ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-3">
                                        <p class="text-muted">No expense data available</p>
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