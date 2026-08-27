<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title text-warning">Pending Orders</h4>
                        <p class="card-description">Orders awaiting processing</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/orders') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Orders
                        </a>
                    </div>
                </div>
                
                <?php if(empty($orders)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="text-success mt-2">No pending orders!</p>
                        <p class="text-muted">All orders are processed</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td><strong><?= $order->order_number ?></strong></td>
                                        <td><?= $order->customer_name ?></td>
                                        <td><?= date('d M Y', strtotime($order->order_date)) ?></td>
                                        <td>PKR <?= number_format($order->total_amount, 2) ?></td>
                                        <td>
                                            <span class="badge badge-<?= match($order->payment_status) {
                                                'paid' => 'success',
                                                'partial' => 'warning',
                                                'pending' => 'danger',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($order->payment_status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= match($order->order_status) {
                                                'delivered' => 'success',
                                                'processing' => 'warning',
                                                'pending' => 'secondary',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($order->order_status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/orders/view/'.$order->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/orders/update_status/'.$order->id.'/processing') ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-play"></i> Process
                                            </a>
                                        </td>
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