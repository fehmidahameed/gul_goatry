<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Category Details</h4>
                        <p class="card-description">Complete category information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/categories/edit/'.$category->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/categories') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Category Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Category Name:</strong></td>
                                        <td><strong><?= $category->category_name ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Icon:</strong></td>
                                        <td>
                                            <?php if($category->icon): ?>
                                                <i class="<?= $category->icon ?> fa-2x"></i>
                                                <span class="text-muted">(<?= $category->icon ?>)</span>
                                            <?php else: ?>
                                                <span class="text-muted">No icon set</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Description:</strong></td>
                                        <td><?= $category->description ?? 'No description' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <?php if($category->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Products:</strong></td>
                                        <td><span class="badge badge-info"><?= count($products ?? []) ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Created:</strong></td>
                                        <td><?= date('d M Y H:i', strtotime($category->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-success">Products in this Category</h5>
                                <?php if(!empty($products)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Stock</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($products as $product): ?>
                                                    <tr>
                                                        <td><?= $product->product_name ?></td>
                                                        <td>PKR <?= number_format($product->price_per_unit, 2) ?></td>
                                                        <td><?= $product->stock_quantity ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-box fa-2x text-muted"></i>
                                        <p class="text-muted mt-2">No products in this category</p>
                                        <a href="<?= base_url('index.php/products/add') ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-plus"></i> Add Product
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>