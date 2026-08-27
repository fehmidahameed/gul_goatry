<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title"><?= ucfirst($category) ?> Expenses</h4>
                        <p class="card-description">Filtered by <?= $category ?> category</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/expenses') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Expenses
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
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
                                        <td><?= $expense->description ?></td>
                                        <td><strong class="text-danger">PKR <?= number_format($expense->amount, 2) ?></strong></td>
                                        <td><?= date('d M Y', strtotime($expense->expense_date)) ?></td>
                                        <td><?= $expense->vendor ?? '-' ?></td>
                                        <td><?= $expense->recorded_by_name ?? 'System' ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/expenses/edit/'.$expense->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/expenses/delete/'.$expense->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-money-bill-wave fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No expenses found in this category</p>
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