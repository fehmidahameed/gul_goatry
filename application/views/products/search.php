<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Search Results</h4>
                        <p class="card-description">Products matching "<strong><?= htmlspecialchars($keyword) ?></strong>"</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/products') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back to Products
                        </a>
                    </div>
                </div>
                
                <?php if(empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No products found matching "<strong><?= htmlspecialchars($keyword) ?></strong>"</p>
                        <a href="<?= base_url('index.php/products') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Products
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> 
                        Found <strong><?= count($products) ?></strong> product(s) matching your search.
                    </div>
                    
                    <div class="table-responsive mt-3">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($products as $product): ?>
                                    <tr>
                                        <td><?= $product->id ?></td>
                                        <td>
                                            <?php 
                                            // ✅ Check if image exists using model method
                                            $image_exists = $this->Product_model->product_has_image($product);
                                            ?>
                                            <?php if($image_exists): ?>
                                                <img src="<?= base_url('uploads/' . $product->image) ?>" 
                                                     alt="<?= $product->product_name ?>" 
                                                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid #eee;">
                                            <?php else: ?>
                                                <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                                                     alt="Default Image" 
                                                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid #eee; opacity: 0.7;">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($product->product_name) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $product->sku ?? '-' ?></small>
                                        </td>
                                        <td><?= $product->category_name ?? '-' ?></td>
                                        <td>PKR <?= number_format($product->price_per_unit, 2) ?></td>
                                        <td>
                                            <?php if($product->stock_quantity <= 0): ?>
                                                <span class="badge bg-danger"><?= $product->stock_quantity ?></span>
                                            <?php elseif($product->stock_quantity <= $product->min_stock_level): ?>
                                                <span class="badge bg-warning"><?= $product->stock_quantity ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?= $product->stock_quantity ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($product->is_active == 1): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/products/view/'.$product->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/products/edit/'.$product->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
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

<style>
.badge {
    padding: 5px 10px;
    font-size: 11px;
}
</style>