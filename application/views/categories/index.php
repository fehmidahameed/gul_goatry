<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Product Categories</h4>
                        <p class="card-description">Manage product categories</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/categories/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Category
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-4 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($categories ?? []) ?></h3>
                                <small class="text-white-50">Total Categories</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">
                                    <?= count(array_filter($categories ?? [], function($c) { return $c->is_active == 1; })) ?>
                                </h3>
                                <small class="text-white-50">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0">
                                    <?= array_sum(array_column($categories ?? [], 'product_count')) ?>
                                </h3>
                                <small class="text-white-50">Total Products</small>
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
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Icon</th>
                                <th>Description</th>
                                <th>Products</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($categories)): ?>
                                <?php foreach($categories as $category): ?>
                                    <tr>
                                        <td><?= $category->id ?></td>
                                        <td><strong><?= $category->category_name ?></strong></td>
                                        <td>
                                            <?php if($category->icon): ?>
                                                <i class="<?= $category->icon ?> fa-2x"></i>
                                            <?php else: ?>
                                                <span class="text-muted">No icon</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $category->description ?? '-' ?></td>
                                        <td>
                                            <span class="badge badge-info"><?= $category->product_count ?? 0 ?></span>
                                        </td>
                                        <td>
                                            <?php if($category->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/categories/view/'.$category->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/categories/edit/'.$category->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/categories/toggle_status/'.$category->id) ?>" class="btn btn-sm <?= $category->is_active == 1 ? 'btn-secondary' : 'btn-success' ?>" title="Toggle Status">
                                                <i class="fas <?= $category->is_active == 1 ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/categories/delete/'.$category->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this category?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-tags fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No categories found</p>
                                        <a href="<?= base_url('index.php/categories/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Category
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