<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title text-warning">Low Stock Products</h4>
                        <p class="card-description">Products that need restocking</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/products/stock') ?>" class="btn btn-primary">
                            <i class="fas fa-boxes"></i> Manage Stock
                        </a>
                        <a href="<?= base_url('index.php/products') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <?php if(empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="text-success mt-2">All products are well stocked!</p>
                        <p class="text-muted">No low stock alerts</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong><?= count($products) ?></strong> products need attention!
                    </div>
                    
                    <div class="table-responsive mt-3">
                        <table class="table table-striped table-warning">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Min Level</th>
                                    <th>Deficit</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($products as $product): ?>
                                    <tr>
                                        <td><strong><?= $product->product_name ?></strong></td>
                                        <td><?= $product->category_name ?? '-' ?></td>
                                        <td class="text-danger fw-bold"><?= $product->stock_quantity ?></td>
                                        <td><?= $product->min_stock_level ?></td>
                                        <td>
                                            <span class="badge bg-danger">
                                                <?= $product->min_stock_level - $product->stock_quantity ?> units
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/products/edit/'.$product->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="<?= base_url('index.php/products/stock') ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-boxes"></i> Stock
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
.table-warning {
    border-left: 4px solid #ffc107;
}
.badge {
    padding: 5px 10px;
    font-size: 11px;
}
</style>