<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Stock Management</h4>
                        <p class="card-description">Manage product inventory</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/products') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back to Products
                        </a>
                    </div>
                </div>
                
                <!-- Low Stock Warning -->
                <?php if(!empty($low_stock)): ?>
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong><?= count($low_stock) ?></strong> products are running low on stock!
                        <a href="<?= base_url('index.php/products/low-stock') ?>" class="alert-link">View now</a>
                    </div>
                <?php endif; ?>
                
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
                                <th>Product</th>
                                <th>Current Stock</th>
                                <th>Min Level</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($products)): ?>
                                <?php foreach($products as $product): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $product->product_name ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $product->category_name ?? '' ?></small>
                                        </td>
                                        <td>
                                            <strong><?= $product->stock_quantity ?></strong>
                                        </td>
                                        <td><?= $product->min_stock_level ?></td>
                                        <td>
                                            <?php if($product->stock_quantity <= 0): ?>
                                                <span class="badge bg-danger">Out of Stock</span>
                                            <?php elseif($product->stock_quantity <= $product->min_stock_level): ?>
                                                <span class="badge bg-warning">Low Stock</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">In Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <form method="post" action="<?= base_url('index.php/products/update_stock') ?>" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                                <div class="input-group input-group-sm" style="width: 200px;">
                                                    <input type="number" name="quantity" class="form-control" placeholder="Qty" required>
                                                    <select name="type" class="form-select" style="width: 80px;">
                                                        <option value="add">+ Add</option>
                                                        <option value="remove">- Remove</option>
                                                        <option value="set">= Set</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-save"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-box fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No products found</p>
                                        <a href="<?= base_url('index.php/products/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add Product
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

<style>
.input-group-sm .form-control {
    font-size: 12px;
}
.badge {
    padding: 5px 10px;
    font-size: 11px;
}
</style>