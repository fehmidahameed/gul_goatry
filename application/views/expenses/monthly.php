<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Monthly Expenses</h4>
                        <p class="card-description"><?= date('F Y') ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/expenses') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <?php if(empty($expenses)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="text-success mt-2">No expenses for this month!</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Vendor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($expenses as $expense): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($expense->expense_date)) ?></td>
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
                                        <td><?= $expense->vendor ?? '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>