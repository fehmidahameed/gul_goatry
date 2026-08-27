<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Product Management</h4>
                        <p class="card-description">Manage all products</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/products/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Product
                        </a>
                        <a href="<?= base_url('index.php/products/stock') ?>" class="btn btn-info">
                            <i class="fas fa-boxes"></i> Stock
                        </a>
                        <a href="<?= base_url('index.php/products/export') ?>" class="btn btn-secondary">
                            <i class="fas fa-file-export"></i> Export
                        </a>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['total'] ?? 0 ?></h3>
                                <small class="text-white-50">Total Products</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['active'] ?? 0 ?></h3>
                                <small class="text-white-50">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['low_stock'] ?? 0 ?></h3>
                                <small class="text-white-50">Low Stock</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($categories ?? []) ?></h3>
                                <small class="text-white-50">Categories</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Low Stock Alert -->
                <?php if(($low_stock_count ?? 0) > 0): ?>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong><?= $low_stock_count ?></strong> products are running low on stock!
                        <a href="<?= base_url('index.php/products/low-stock') ?>" class="alert-link">View now</a>
                    </div>
                <?php endif; ?>
                
                <!-- Flash Messages -->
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
                
                <?php if($this->session->flashdata('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?= $this->session->flashdata('warning') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Search and Filter -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <form action="<?= base_url('index.php/products/search') ?>" method="get" class="d-flex">
                            <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= $this->input->get('q') ?? '' ?>">
                            <button type="submit" class="btn btn-primary ms-2">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <select class="form-select d-inline-block w-auto" onchange="location = this.value;">
                            <option value="<?= base_url('index.php/products') ?>">All Categories</option>
                            <?php if(!empty($categories)): ?>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= base_url('index.php/products/category/' . $cat->id) ?>" <?= ($current_category ?? '') == $cat->id ? 'selected' : '' ?>>
                                        <?= $cat->category_name ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        
                        <select class="form-select d-inline-block w-auto ms-2" onchange="location = this.value;">
                            <option value="<?= base_url('index.php/products?sort=id_desc') ?>">Sort by: Newest</option>
                            <option value="<?= base_url('index.php/products?sort=name_asc') ?>" <?= ($current_sort ?? '') == 'name_asc' ? 'selected' : '' ?>>Name A-Z</option>
                            <option value="<?= base_url('index.php/products?sort=name_desc') ?>" <?= ($current_sort ?? '') == 'name_desc' ? 'selected' : '' ?>>Name Z-A</option>
                            <option value="<?= base_url('index.php/products?sort=price_asc') ?>" <?= ($current_sort ?? '') == 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="<?= base_url('index.php/products?sort=price_desc') ?>" <?= ($current_sort ?? '') == 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="<?= base_url('index.php/products?sort=stock_asc') ?>" <?= ($current_sort ?? '') == 'stock_asc' ? 'selected' : '' ?>>Stock: Low to High</option>
                            <option value="<?= base_url('index.php/products?sort=stock_desc') ?>" <?= ($current_sort ?? '') == 'stock_desc' ? 'selected' : '' ?>>Stock: High to Low</option>
                        </select>
                    </div>
                </div>
                
                <!-- Products Table -->
                <div class="table-responsive mt-3">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAll" onchange="toggleAllCheckboxes(this)">
                                </th>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>SKU</th>
                                <th>Unit</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($products)): ?>
                                <?php foreach($products as $product): ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="product-checkbox" name="product_ids[]" value="<?= $product->id ?>">
                                        </td>
                                        <td><?= $product->id ?></td>
                                        <td>
                                            <?php 
                                            $image_exists = !empty($product->image) && file_exists(FCPATH . 'uploads/' . $product->image);
                                            ?>
                                            <?php if($image_exists): ?>
                                                <img src="<?= base_url('uploads/' . $product->image) ?>" 
                                                     alt="<?= $product->product_name ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                                            <?php else: ?>
                                                <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                                                     alt="Default Image" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; opacity: 0.7;">
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($product->product_name) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= character_limiter($product->description ?? '', 30) ?></small>
                                        </td>
                                        <td><?= $product->category_name ?? '-' ?></td>
                                        <td><code><?= $product->sku ?? '-' ?></code></td>
                                        <td><?= ucfirst($product->unit ?? '-') ?></td>
                                        <td><strong>PKR <?= number_format($product->price_per_unit, 2) ?></strong></td>
                                        <td>
                                            <?php if($product->stock_quantity <= 0): ?>
                                                <span class="badge bg-danger"><?= $product->stock_quantity ?></span>
                                            <?php elseif($product->stock_quantity <= $product->min_stock_level): ?>
                                                <span class="badge bg-warning text-dark"><?= $product->stock_quantity ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?= $product->stock_quantity ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($product->is_active == 1): ?>
                                                <span class="badge bg-success">Active</span>
                                                <?php if($product->is_featured == 1): ?>
                                                    <span class="badge bg-primary"><i class="fas fa-star"></i></span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center" style="min-width: 200px; white-space: nowrap;">
                                            <!-- View Button -->
                                            <a href="<?= base_url('index.php/products/view/'.$product->id) ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="View Product">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Edit Button -->
                                            <a href="<?= base_url('index.php/products/edit/'.$product->id) ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit Product">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- Toggle Status Button -->
                                            <a href="<?= base_url('index.php/products/toggle-status/'.$product->id) ?>" 
                                               class="btn btn-sm <?= $product->is_active ? 'btn-secondary' : 'btn-success' ?>" 
                                               title="<?= $product->is_active ? 'Deactivate' : 'Activate' ?>"
                                               onclick="return confirm('Are you sure you want to <?= $product->is_active ? 'deactivate' : 'activate' ?> this product?')">
                                                <i class="fas <?= $product->is_active ? 'fa-pause' : 'fa-play' ?>"></i>
                                            </a>
                                            
                                            <!-- Delete Button -->
                                            <a href="<?= base_url('index.php/products/delete/'.$product->id) ?>" 
                                               class="btn btn-sm btn-danger" 
                                               title="Delete Product" 
                                               onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone!')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            
                                            <!-- Duplicate Button -->
                                            <a href="<?= base_url('index.php/products/duplicate/'.$product->id) ?>" 
                                               class="btn btn-sm btn-secondary" 
                                               title="Duplicate Product"
                                               onclick="return confirm('Duplicate this product?')">
                                                <i class="fas fa-copy"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center py-5">
                                        <i class="fas fa-box fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No products found</p>
                                        <a href="<?= base_url('index.php/products/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Product
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if(isset($pagination) && !empty($pagination)): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <?= $pagination ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Bulk Actions -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <form action="<?= base_url('index.php/products/bulk-delete') ?>" method="post" onsubmit="return confirmBulkDelete()" id="bulkDeleteForm">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <input type="hidden" name="product_ids[]" id="selectedProducts" value="">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return submitBulkAction()">
                                <i class="fas fa-trash"></i> Delete Selected
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            Total Products: <?= count($products ?? []) ?>
                            <?php if(isset($stats['total']) && $stats['total'] > count($products ?? [])): ?>
                                | Showing <?= count($products ?? []) ?> of <?= $stats['total'] ?>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle all checkboxes
function toggleAllCheckboxes(source) {
    var checkboxes = document.querySelectorAll('.product-checkbox');
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = source.checked;
    }
}

// Submit bulk action
function submitBulkAction() {
    var checkboxes = document.querySelectorAll('.product-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one product.');
        return false;
    }
    
    var selectedIds = [];
    for (var i = 0; i < checkboxes.length; i++) {
        selectedIds.push(checkboxes[i].value);
    }
    
    document.getElementById('selectedProducts').value = selectedIds.join(',');
    
    return confirm('Are you sure you want to delete ' + selectedIds.length + ' products?');
}

// Confirm bulk delete
function confirmBulkDelete() {
    var checkboxes = document.querySelectorAll('.product-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one product.');
        return false;
    }
    return confirm('Are you sure you want to delete ' + checkboxes.length + ' products?');
}

// Individual checkbox change - update select all
document.addEventListener('DOMContentLoaded', function() {
    var checkboxes = document.querySelectorAll('.product-checkbox');
    var selectAll = document.getElementById('selectAll');
    
    if (checkboxes.length > 0 && selectAll) {
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].addEventListener('change', function() {
                var allChecked = true;
                for (var j = 0; j < checkboxes.length; j++) {
                    if (!checkboxes[j].checked) {
                        allChecked = false;
                        break;
                    }
                }
                selectAll.checked = allChecked;
            });
        }
    }
});
</script>

<style>
.table td {
    vertical-align: middle;
}
.badge {
    padding: 5px 10px;
    font-size: 11px;
}
.btn-sm {
    padding: 3px 8px;
    margin: 0 2px;
}
.card-body .card {
    border-radius: 8px;
    border: none;
}
.alert {
    border-radius: 8px;
}
.form-select.d-inline-block {
    width: auto !important;
    display: inline-block !important;
}
.text-end .form-select {
    margin-left: 5px;
}
.btn-group-sm .btn {
    margin: 0 2px;
}
</style>