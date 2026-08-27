<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Customer Details</h4>
                        <p class="card-description">Complete customer information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/customers/edit/'.$customer->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/customers') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Customer Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="35%"><strong>Customer Name:</strong></td>
                                        <td><strong><?= $customer->customer_name ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td><?= $customer->phone ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><?= $customer->email ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Address:</strong></td>
                                        <td><?= $customer->address ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Registered:</strong></td>
                                        <td><?= date('d M Y H:i', strtotime($customer->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-success">Purchase History</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="45%"><strong>Total Orders:</strong></td>
                                        <td><span class="badge badge-info"><?= $customer->total_orders ?? 0 ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Spent:</strong></td>
                                        <td><strong class="text-primary">PKR <?= number_format($customer->total_spent ?? 0, 2) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Average Order:</strong></td>
                                        <td>
                                            <?php 
                                            $avg = ($customer->total_orders ?? 0) > 0 
                                                ? ($customer->total_spent ?? 0) / ($customer->total_orders ?? 0) 
                                                : 0;
                                            ?>
                                            PKR <?= number_format($avg, 2) ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-info">Quick Actions</h5>
                                <div class="row">
                                    <div class="col-md-3 col-6">
                                        <a href="<?= base_url('index.php/orders/add') ?>" class="btn btn-primary w-100 mb-2">
                                            <i class="fas fa-shopping-cart"></i> New Order
                                        </a>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <a href="<?= base_url('index.php/customers/edit/'.$customer->id) ?>" class="btn btn-warning w-100 mb-2">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <a href="<?= base_url('index.php/orders?customer='.$customer->id) ?>" class="btn btn-info w-100 mb-2">
                                            <i class="fas fa-list"></i> View Orders
                                        </a>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <a href="<?= base_url('index.php/customers/delete/'.$customer->id) ?>" class="btn btn-danger w-100 mb-2" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>