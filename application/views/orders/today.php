<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Today's Orders</h4>
                        <p class="card-description"><?= date('l, F d, Y') ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/orders') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Orders
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-4 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($orders ?? []) ?></h3>
                                <small class="text-white-50">Total Orders</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">
                                    <?= array_sum(array_column($orders ?? [], 'total_amount')) ?>
                                </h3>
                                <small class="text-white-50">Total Revenue</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">
                                    <?= count(array_filter($orders ?? [], function($o) { return $o->order_status == 'delivered'; })) ?>
                                </h3>
                                <small class="text-white-50">Delivered</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if(empty($orders)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No orders today</p>
                        <a href="<?= base_url('index.php/orders/add') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Create Order
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Time</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td><strong><?= $order->order_number ?></strong></td>
                                        <td><?= $order->customer_name ?></td>
                                        <td><?= date('h:i A', strtotime($order->order_date)) ?></td>
                                        <td>PKR <?= number_format($order->total_amount, 2) ?></td>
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