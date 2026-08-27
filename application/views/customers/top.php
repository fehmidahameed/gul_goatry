<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title text-warning">🏆 Top Customers</h4>
                        <p class="card-description">Highest spending customers</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/customers') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Customers
                        </a>
                    </div>
                </div>
                
                <?php if(empty($customers)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No customers found</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                    <th>Average</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $rank = 1; ?>
                                <?php foreach($customers as $customer): ?>
                                    <tr>
                                        <td>
                                            <?php if($rank == 1): ?>
                                                <span class="badge badge-warning">🥇 <?= $rank ?></span>
                                            <?php elseif($rank == 2): ?>
                                                <span class="badge badge-secondary">🥈 <?= $rank ?></span>
                                            <?php elseif($rank == 3): ?>
                                                <span class="badge badge-danger">🥉 <?= $rank ?></span>
                                            <?php else: ?>
                                                <span class="badge badge-info">#<?= $rank ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?= $customer->customer_name ?></strong></td>
                                        <td><?= $customer->phone ?? '-' ?></td>
                                        <td><span class="badge badge-info"><?= $customer->total_orders ?? 0 ?></span></td>
                                        <td><strong class="text-primary">PKR <?= number_format($customer->total_spent ?? 0, 2) ?></strong></td>
                                        <td>
                                            <?php 
                                            $avg = ($customer->total_orders ?? 0) > 0 
                                                ? ($customer->total_spent ?? 0) / ($customer->total_orders ?? 0) 
                                                : 0;
                                            ?>
                                            PKR <?= number_format($avg, 2) ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/customers/view/'.$customer->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/orders/add') ?>" class="btn btn-sm btn-success">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $rank++; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>