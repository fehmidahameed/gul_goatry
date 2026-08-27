<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Customer Management</h4>
                        <p class="card-description">Manage all customers</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/customers/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Customer
                        </a>
                        <a href="<?= base_url('index.php/customers/top') ?>" class="btn btn-info">
                            <i class="fas fa-trophy"></i> Top Customers
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-4 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($customers ?? []) ?></h3>
                                <small class="text-white-50">Total Customers</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">
                                    <?= count(array_filter($customers ?? [], function($c) { return ($c->total_orders ?? 0) > 0; })) ?>
                                </h3>
                                <small class="text-white-50">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">
                                    <?= count(array_filter($customers ?? [], function($c) { return ($c->total_orders ?? 0) == 0; })) ?>
                                </h3>
                                <small class="text-white-50">New</small>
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
                
                <!-- Top Customers -->
                <?php if(!empty($top_customers)): ?>
                    <div class="mt-3">
                        <h5 class="text-warning">🏆 Top Customers</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Orders</th>
                                        <th>Total Spent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach($top_customers as $customer): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><strong><?= $customer->customer_name ?></strong></td>
                                            <td><?= $customer->total_orders ?? 0 ?></td>
                                            <td>PKR <?= number_format($customer->total_spent ?? 0, 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- All Customers -->
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($customers)): ?>
                                <?php foreach($customers as $customer): ?>
                                    <tr>
                                        <td><?= $customer->id ?></td>
                                        <td><strong><?= $customer->customer_name ?></strong></td>
                                        <td><?= $customer->phone ?? '-' ?></td>
                                        <td><?= $customer->email ?? '-' ?></td>
                                        <td>
                                            <span class="badge badge-info"><?= $customer->total_orders ?? 0 ?></span>
                                        </td>
                                        <td>PKR <?= number_format($customer->total_spent ?? 0, 2) ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/customers/view/'.$customer->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/customers/edit/'.$customer->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/customers/delete/'.$customer->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this customer?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No customers found</p>
                                        <a href="<?= base_url('index.php/customers/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Customer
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