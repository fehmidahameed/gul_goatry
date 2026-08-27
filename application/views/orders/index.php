<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Order Management</h4>
                        <p class="card-description">Manage customer orders</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/orders/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> New Order
                        </a>
                        <a href="<?= base_url('index.php/orders/pending') ?>" class="btn btn-warning">
                            <i class="fas fa-clock"></i> Pending
                        </a>
                        <a href="<?= base_url('index.php/orders/today') ?>" class="btn btn-info">
                            <i class="fas fa-calendar-day"></i> Today
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['total'] ?? 0 ?></h3>
                                <small class="text-white-50">Total Orders</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['pending'] ?? 0 ?></h3>
                                <small class="text-white-50">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['processing'] ?? 0 ?></h3>
                                <small class="text-white-50">Processing</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['delivered'] ?? 0 ?></h3>
                                <small class="text-white-50">Delivered</small>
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
                            <?php if(!empty($orders)): ?>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td><strong><?= $order->order_number ?></strong></td>
                                        <td>
                                            <strong><?= $order->customer_name ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $order->customer_phone ?? '' ?></small>
                                        </td>
                                        <td><?= date('d M Y', strtotime($order->order_date)) ?></td>
                                        <td><strong>PKR <?= number_format($order->total_amount, 2) ?></strong></td>
                                        <td>
                                            <?php
                                            $payment_badge = match($order->payment_status) {
                                                'paid' => 'badge-success',
                                                'partial' => 'badge-warning',
                                                'pending' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $payment_badge ?>">
                                                <?= ucfirst($order->payment_status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $status_badge = match($order->order_status) {
                                                'delivered' => 'badge-success',
                                                'processing' => 'badge-warning',
                                                'pending' => 'badge-secondary',
                                                'cancelled' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $status_badge ?>">
                                                <?= ucfirst($order->order_status) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/orders/view/'.$order->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/orders/invoice/'.$order->id) ?>" class="btn btn-sm btn-primary" title="Invoice" target="_blank">
                                                <i class="fas fa-file-invoice"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/orders/edit/'.$order->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/orders/delete/'.$order->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-shopping-cart fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No orders found</p>
                                        <a href="<?= base_url('index.php/orders/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Create First Order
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