<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Edit Product</h4>
                        <p class="card-description">Update product details</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/products') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back to Products
                        </a>
                    </div>
                </div>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= validation_errors() ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?= $this->session->flashdata('warning') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- ✅ FIXED: Use base_url() to avoid double index.php -->
                <?= form_open_multipart(base_url('index.php/products/edit/'.$product->id), ['class' => 'forms-sample']) ?>
                    
                    <!-- ✅ CSRF Protection -->
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="row">
                        <!-- Left Column - Product Details -->
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_name">Product Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Enter product name" value="<?= set_value('product_name', $product->product_name) ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sku">SKU</label>
                                        <input type="text" class="form-control" id="sku" name="sku" placeholder="SKU" value="<?= $product->sku ?>" readonly>
                                        <small class="text-muted">SKU cannot be changed</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Product description"><?= set_value('description', $product->description) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="category_id">Category <span class="text-danger">*</span></label>
                                        <select class="form-control" id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            <?php if(!empty($categories)): ?>
                                                <?php foreach($categories as $category): ?>
                                                    <option value="<?= $category->id ?>" <?= set_select('category_id', $category->id, $product->category_id == $category->id) ?>>
                                                        <?= $category->category_name ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="unit">Unit <span class="text-danger">*</span></label>
                                        <select class="form-control" id="unit" name="unit" required>
                                            <option value="">Select Unit</option>
                                            <?php foreach($units as $unit): ?>
                                                <option value="<?= $unit ?>" <?= set_select('unit', $unit, $product->unit == $unit) ?>>
                                                    <?= ucfirst($unit) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="seasonal">Seasonal</label>
                                        <input type="text" class="form-control" id="seasonal" name="seasonal" placeholder="e.g., Summer, Winter" value="<?= set_value('seasonal', $product->seasonal) ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="price_per_unit">Price (PKR) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" id="price_per_unit" name="price_per_unit" placeholder="0.00" value="<?= set_value('price_per_unit', $product->price_per_unit) ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="wholesale_price">Wholesale Price (PKR)</label>
                                        <input type="number" step="0.01" class="form-control" id="wholesale_price" name="wholesale_price" placeholder="0.00" value="<?= set_value('wholesale_price', $product->wholesale_price) ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cost_price">Cost Price (PKR)</label>
                                        <input type="number" step="0.01" class="form-control" id="cost_price" name="cost_price" placeholder="0.00" value="<?= set_value('cost_price', $product->cost_price) ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="stock_quantity">Stock Quantity</label>
                                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" placeholder="0" value="<?= $product->stock_quantity ?>" readonly>
                                        <small class="text-muted">Update stock from <a href="<?= base_url('index.php/products/stock') ?>">Stock Management</a></small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="min_stock_level">Min Stock Level</label>
                                        <input type="number" class="form-control" id="min_stock_level" name="min_stock_level" placeholder="0" value="<?= set_value('min_stock_level', $product->min_stock_level) ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="is_active">Status</label>
                                        <select class="form-control" id="is_active" name="is_active">
                                            <option value="1" <?= set_select('is_active', '1', $product->is_active == 1) ?>>Active</option>
                                            <option value="0" <?= set_select('is_active', '0', $product->is_active == 0) ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" <?= set_checkbox('is_featured', '1', $product->is_featured == 1) ?>>
                                    <label class="form-check-label" for="is_featured">
                                        <i class="fas fa-star text-warning"></i> Featured Product
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Column - Image Upload -->
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-image text-primary"></i> Product Image
                                    </h5>
                                    
                                    <!-- Current Image Preview -->
                                    <div class="text-center mb-3">
                                        <div id="imagePreview" style="width: 100%; height: 220px; background: #e9ecef; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; overflow: hidden; position: relative;">
                                            <?php 
                                            $image_exists = !empty($product->image) && file_exists(FCPATH . 'uploads/' . $product->image);
                                            ?>
                                            <?php if($image_exists): ?>
                                                <img src="<?= base_url('uploads/' . $product->image) ?>" 
                                                     alt="<?= $product->product_name ?>" 
                                                     style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;"
                                                     id="currentImage">
                                            <?php else: ?>
                                                <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                                                     alt="Default Image" 
                                                     style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px; opacity: 0.8;"
                                                     id="defaultImage">
                                                <div style="position: absolute; bottom: 10px; background: rgba(0,0,0,0.6); color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px;">
                                                    <i class="fas fa-info-circle"></i> No Image
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="image">Upload New Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                        <small class="text-muted">Allowed: JPG, JPEG, PNG, GIF, WEBP (Max 2MB)</small>
                                    </div>
                                    
                                    <div class="mt-2 d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-warning btn-sm" onclick="removeImage()">
                                            <i class="fas fa-times"></i> Remove Image
                                        </button>
                                        <?php if(!empty($product->image)): ?>
                                            <a href="<?= base_url('index.php/products/delete-image/'.$product->id) ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this image?')">
                                                <i class="fas fa-trash"></i> Delete Image
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <input type="hidden" id="remove_image_flag" name="remove_image" value="0">
                                    
                                    <div class="mt-3">
                                        <div class="alert alert-info small">
                                            <i class="fas fa-info-circle"></i> 
                                            <strong>Tips:</strong>
                                            <ul class="mb-0 mt-1">
                                                <li>Recommended size: 800x800px</li>
                                                <li>Square images work best</li>
                                                <li>Max file size: 2MB</li>
                                                <li>Uploading a new image will replace the current one</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-save"></i> Update Product
                            </button>
                            <a href="<?= base_url('index.php/products') ?>" class="btn btn-light">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    var preview = document.getElementById('imagePreview');
    var removeFlag = document.getElementById('remove_image_flag');
    
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;">';
            preview.style.border = '2px solid #28a745';
            removeFlag.value = '0';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    var preview = document.getElementById('imagePreview');
    var removeFlag = document.getElementById('remove_image_flag');
    
    var defaultImage = '<?= base_url('assets/images/face2.jpg') ?>';
    preview.innerHTML = '<img src="' + defaultImage + '" alt="Default Image" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px; opacity: 0.8;"><div style="position: absolute; bottom: 10px; background: rgba(0,0,0,0.6); color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px;"><i class="fas fa-info-circle"></i> No Image</div>';
    preview.style.border = '2px dashed #dee2e6';
    document.getElementById('image').value = '';
    removeFlag.value = '1';
}
</script>

<style>
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    font-weight: 500;
    font-size: 14px;
    color: #333;
}
.form-control:focus {
    border-color: #4B49AC;
    box-shadow: 0 0 0 0.2rem rgba(75, 73, 172, 0.25);
}
#imagePreview {
    transition: all 0.3s ease;
    position: relative;
}
.alert-info ul {
    padding-left: 18px;
}
.alert-info ul li {
    margin-bottom: 2px;
}
.card.bg-light {
    background-color: #f8f9fa !important;
}
.d-flex.gap-2 {
    gap: 8px;
}
</style>