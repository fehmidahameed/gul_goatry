<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Supplier Management</h4>
                        <p class="card-description">Manage all suppliers</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/suppliers/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Supplier
                        </a>
                        <a href="<?= base_url('index.php/suppliers/top') ?>" class="btn btn-info">
                            <i class="fas fa-star"></i> Top Rated
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-4 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $total_suppliers ?? 0 ?></h3>
                                <small class="text-white-50">Total Suppliers</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $active_suppliers ?? 0 ?></h3>
                                <small class="text-white-50">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($supply_types ?? []) ?></h3>
                                <small class="text-white-50">Types</small>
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
                
                <!-- Quick Filters -->
                <div class="mt-3">
                    <h5>Filter by Type</h5>
                    <?php foreach($supply_types as $type): ?>
                        <a href="<?= base_url('index.php/suppliers/type/'.$type) ?>" class="btn btn-sm btn-outline-secondary m-1">
                            <?= ucfirst($type) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Supplier</th>
                                <th>Contact Person</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($suppliers)): ?>
                                <?php foreach($suppliers as $supplier): ?>
                                    <tr>
                                        <td><?= $supplier->id ?></td>
                                        <td><strong><?= $supplier->supplier_name ?></strong></td>
                                        <td><?= $supplier->contact_person ?? '-' ?></td>
                                        <td><?= $supplier->phone ?? '-' ?></td>
                                        <td>
                                            <span class="badge badge-<?= match($supplier->supply_type) {
                                                'feed' => 'success',
                                                'medicine' => 'danger',
                                                'equipment' => 'primary',
                                                'animals' => 'warning',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($supplier->supply_type) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if($supplier->rating): ?>
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?= $i <= $supplier->rating ? 'text-warning' : 'text-muted' ?>"></i>
                                                <?php endfor; ?>
                                            <?php else: ?>
                                                <span class="text-muted">No rating</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($supplier->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/suppliers/view/'.$supplier->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/suppliers/edit/'.$supplier->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/suppliers/delete/'.$supplier->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-truck fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No suppliers found</p>
                                        <a href="<?= base_url('index.php/suppliers/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Supplier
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