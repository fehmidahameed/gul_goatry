<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Order Details</h4>
                        <p class="card-description">Order #<?= $order->order_number ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/orders/invoice/'.$order->id) ?>" class="btn btn-primary" target="_blank">
                            <i class="fas fa-file-invoice"></i> Invoice
                        </a>
                        <a href="<?= base_url('index.php/orders/edit/'.$order->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/orders') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Customer Information</h5>
                                <p><strong>Name:</strong> <?= $order->customer_name ?></p>
                                <p><strong>Phone:</strong> <?= $order->customer_phone ?? '-' ?></p>
                                <p><strong>Email:</strong> <?= $order->customer_email ?? '-' ?></p>
                                <p><strong>Address:</strong> <?= $order->customer_address ?? '-' ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-info">Order Information</h5>
                                <p><strong>Order Number:</strong> <?= $order->order_number ?></p>
                                <p><strong>Order Date:</strong> <?= date('d M Y H:i', strtotime($order->order_date)) ?></p>
                                <p><strong>Delivery Date:</strong> <?= $order->delivery_date ? date('d M Y', strtotime($order->delivery_date)) : '-' ?></p>
                                <p><strong>Created By:</strong> <?= $order->created_by_name ?? 'System' ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-success">Payment & Status</h5>
                                <p><strong>Payment Method:</strong> <?= ucfirst(str_replace('_', ' ', $order->payment_method)) ?></p>
                                <p><strong>Payment Status:</strong> 
                                    <span class="badge badge-<?= match($order->payment_status) {
                                        'paid' => 'success',
                                        'partial' => 'warning',
                                        'pending' => 'danger',
                                        default => 'secondary'
                                    } ?>">
                                        <?= ucfirst($order->payment_status) ?>
                                    </span>
                                </p>
                                <p><strong>Order Status:</strong> 
                                    <span class="badge badge-<?= match($order->order_status) {
                                        'delivered' => 'success',
                                        'processing' => 'warning',
                                        'pending' => 'secondary',
                                        'cancelled' => 'danger',
                                        default => 'secondary'
                                    } ?>">
                                        <?= ucfirst($order->order_status) ?>
                                    </span>
                                </p>
                                <?php if($order->order_status != 'delivered' && $order->order_status != 'cancelled'): ?>
                                    <div class="mt-2">
                                        <a href="<?= base_url('index.php/orders/update_status/'.$order->id.'/processing') ?>" class="btn btn-sm btn-warning">Processing</a>
                                        <a href="<?= base_url('index.php/orders/update_status/'.$order->id.'/delivered') ?>" class="btn btn-sm btn-success">Delivered</a>
                                        <a href="<?= base_url('index.php/orders/update_status/'.$order->id.'/cancelled') ?>" class="btn btn-sm btn-danger">Cancel</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Order Items</h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(!empty($order->items)): ?>
                                                <?php foreach($order->items as $item): ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= $item->product_name ?></strong>
                                                            <br>
                                                            <small class="text-muted">SKU: <?= $item->sku ?? '-' ?></small>
                                                        </td>
                                                        <td><?= $item->quantity ?></td>
                                                        <td>PKR <?= number_format($item->unit_price, 2) ?></td>
                                                        <td><strong>PKR <?= number_format($item->total_price, 2) ?></strong></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                                <td>PKR <?= number_format($order->subtotal, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Discount:</strong></td>
                                                <td>PKR <?= number_format($order->discount ?? 0, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                                <td>PKR <?= number_format($order->tax ?? 0, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
                                                <td><strong class="text-primary">PKR <?= number_format($order->total_amount, 2) ?></strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($order->notes): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-info">Notes</h5>
                                    <p><?= nl2br($order->notes) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>