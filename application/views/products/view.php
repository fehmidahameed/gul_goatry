<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Product Details</h4>
                        <p class="card-description">Complete product information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/products/edit/'.$product->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/products') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product Image</h5>
                                <?php 
                                // ✅ Check if image exists using model method
                                $image_exists = $this->Product_model->product_has_image($product);
                                ?>
                                <?php if($image_exists): ?>
                                    <img src="<?= base_url('uploads/' . $product->image) ?>" 
                                         alt="<?= $product->product_name ?>" 
                                         style="width: 100%; max-height: 300px; object-fit: contain; border-radius: 8px; border: 1px solid #eee;">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                                         alt="Default Image" 
                                         style="width: 100%; max-height: 300px; object-fit: contain; border-radius: 8px; border: 1px solid #eee; opacity: 0.7;">
                                    <p class="text-muted mt-2"><i class="fas fa-info-circle"></i> No image uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">Product Information</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="35%"><strong>Product Name:</strong></td>
                                                <td><strong><?= $product->product_name ?></strong></td>
                                            </tr>
                                            <tr>
                                                <td><strong>SKU:</strong></td>
                                                <td><code><?= $product->sku ?? '-' ?></code></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Category:</strong></td>
                                                <td><?= $product->category_name ?? '-' ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Unit:</strong></td>
                                                <td><?= ucfirst($product->unit) ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Description:</strong></td>
                                                <td><?= $product->description ?? 'No description' ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Seasonal:</strong></td>
                                                <td><?= $product->seasonal ?? '-' ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status:</strong></td>
                                                <td>
                                                    <?php if($product->is_active == 1): ?>
                                                        <span class="badge bg-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Featured:</strong></td>
                                                <td>
                                                    <?php if($product->is_featured == 1): ?>
                                                        <span class="badge bg-warning">Featured</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">No</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title text-success">Pricing & Stock</h5>
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="35%"><strong>Price:</strong></td>
                                                <td><strong>PKR <?= number_format($product->price_per_unit, 2) ?></strong></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Wholesale Price:</strong></td>
                                                <td><?= $product->wholesale_price ? 'PKR ' . number_format($product->wholesale_price, 2) : '-' ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Cost Price:</strong></td>
                                                <td><?= $product->cost_price ? 'PKR ' . number_format($product->cost_price, 2) : '-' ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Stock Quantity:</strong></td>
                                                <td>
                                                    <?php if($product->stock_quantity <= 0): ?>
                                                        <span class="badge bg-danger">Out of Stock (<?= $product->stock_quantity ?>)</span>
                                                    <?php elseif($product->stock_quantity <= $product->min_stock_level): ?>
                                                        <span class="badge bg-warning">Low Stock (<?= $product->stock_quantity ?>)</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success"><?= $product->stock_quantity ?> in stock</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Min Stock Level:</strong></td>
                                                <td><?= $product->min_stock_level ?? 0 ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Stock Value:</strong></td>
                                                <td>PKR <?= number_format($product->stock_quantity * $product->cost_price, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Created:</strong></td>
                                                <td><?= date('d M Y H:i', strtotime($product->created_at)) ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Last Updated:</strong></td>
                                                <td><?= $product->updated_at ? date('d M Y H:i', strtotime($product->updated_at)) : 'Never' ?></td>
                                            </tr>
                                        </table>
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

<style>
.table-borderless td {
    padding: 8px 0;
}
.badge {
    padding: 5px 12px;
    font-size: 12px;
}
.card.bg-light {
    background-color: #f8f9fa !important;
}
</style>