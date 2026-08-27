<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Expense Management</h4>
                        <p class="card-description">Manage farm expenses</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/expenses/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Expense
                        </a>
                        <a href="<?= base_url('index.php/expenses/report') ?>" class="btn btn-info">
                            <i class="fas fa-chart-bar"></i> Report
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">PKR <?= number_format($total_expenses ?? 0) ?></h3>
                                <small class="text-white-50">Total Expenses</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">PKR <?= number_format($monthly_expenses ?? 0) ?></h3>
                                <small class="text-white-50">This Month</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($expenses ?? []) ?></h3>
                                <small class="text-white-50">Total Records</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($categories ?? []) ?></h3>
                                <small class="text-white-50">Categories</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Category Quick Filters -->
                <div class="mt-3">
                    <h5>Quick Filters</h5>
                    <?php foreach($categories as $cat): ?>
                        <a href="<?= base_url('index.php/expenses/category/'.$cat) ?>" class="btn btn-sm btn-outline-secondary m-1">
                            <?= ucfirst($cat) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Vendor</th>
                                <th>Recorded By</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($expenses)): ?>
                                <?php foreach($expenses as $expense): ?>
                                    <tr>
                                        <td><?= $expense->id ?></td>
                                        <td>
                                            <span class="badge badge-<?= match($expense->expense_category) {
                                                'feed' => 'success',
                                                'medical' => 'danger',
                                                'equipment' => 'primary',
                                                'staff' => 'info',
                                                'transport' => 'warning',
                                                'utilities' => 'secondary',
                                                'maintenance' => 'dark',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($expense->expense_category) ?>
                                            </span>
                                        </td>
                                        <td><?= $expense->description ?></td>
                                        <td><strong class="text-danger">PKR <?= number_format($expense->amount, 2) ?></strong></td>
                                        <td><?= date('d M Y', strtotime($expense->expense_date)) ?></td>
                                        <td><?= $expense->vendor ?? '-' ?></td>
                                        <td><?= $expense->recorded_by_name ?? 'System' ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/expenses/edit/'.$expense->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/expenses/delete/'.$expense->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-money-bill-wave fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No expenses found</p>
                                        <a href="<?= base_url('index.php/expenses/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Expense
                                        </a>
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