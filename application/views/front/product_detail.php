<!-- ===== PRODUCT DETAIL SECTION ===== -->
<section class="product-detail-section" style="padding: 60px 0;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('index.php/welcome') ?>" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none">Products</a></li>
                <li class="breadcrumb-item active"><?= $product->product_name ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-lg-5">
                <!-- ✅ FETCH PRODUCT IMAGE OR DEFAULT -->
                <div class="bg-light text-center p-4 rounded" style="min-height: 350px; display: flex; align-items: center; justify-content: center; position: relative;">
                    <?php 
                    // Check if image exists
                    $image_exists = !empty($product->image) && file_exists(FCPATH . 'uploads/' . $product->image);
                    ?>
                    
                    <?php if($image_exists): ?>
                        <img src="<?= base_url('uploads/' . $product->image) ?>" 
                             alt="<?= $product->product_name ?>" 
                             class="img-fluid rounded" 
                             style="max-height: 350px; object-fit: contain; width: 100%;">
                    <?php else: ?>
                        <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                             alt="Default Image" 
                             class="img-fluid rounded" 
                             style="max-height: 350px; object-fit: contain; width: 100%; opacity: 0.7;">
                        <div style="position: absolute; bottom: 20px; background: rgba(0,0,0,0.6); color: white; padding: 4px 16px; border-radius: 20px; font-size: 12px;">
                            <i class="fas fa-info-circle"></i> No Image Available
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-7">
                <h2 class="fw-bold"><?= $product->product_name ?></h2>
                <p class="text-muted small">SKU: <?= $product->sku ?? 'N/A' ?></p>
                
                <div class="d-flex align-items-center mb-3">
                    <span class="fs-3 fw-bold text-primary">PKR <?= number_format($product->price_per_unit, 2) ?></span>
                    <?php if($product->wholesale_price): ?>
                        <span class="text-muted ms-3"><strike>PKR <?= number_format($product->wholesale_price, 2) ?></strike></span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <span class="badge bg-<?= ($product->stock_quantity ?? 0) > 0 ? 'success' : 'danger' ?>">
                        <?= ($product->stock_quantity ?? 0) > 0 ? 'In Stock' : 'Out of Stock' ?>
                    </span>
                    <?php if($product->is_featured): ?>
                        <span class="badge bg-warning">Featured</span>
                    <?php endif; ?>
                </div>
                
                <p style="color: #555; line-height: 1.8;"><?= $product->description ?? 'No description available.' ?></p>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="bg-light p-3 rounded">
                            <small class="text-muted">Category</small>
                            <p class="fw-bold mb-0"><?= $product->category_name ?? 'N/A' ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light p-3 rounded">
                            <small class="text-muted">Unit</small>
                            <p class="fw-bold mb-0"><?= ucfirst($product->unit ?? 'N/A') ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="<?= base_url('index.php/welcome/products') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Products
                    </a>
                    <a href="<?= base_url('index.php/welcome/contact') ?>" class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i> Inquire Now
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if(!empty($related_products)): ?>
            <div class="mt-5">
                <h5 class="fw-bold mb-3">Related Products</h5>
                <div class="row">
                    <?php foreach($related_products as $related): ?>
                        <?php if($related->id != $product->id): ?>
                            <div class="col-lg-2 col-md-3 col-6 mb-3">
                                <div class="card text-center h-100 shadow-sm">
                                    <div class="card-body">
                                        <?php 
                                        $related_image_exists = !empty($related->image) && file_exists(FCPATH . 'uploads/' . $related->image);
                                        ?>
                                        <?php if($related_image_exists): ?>
                                            <img src="<?= base_url('uploads/' . $related->image) ?>" 
                                                 alt="<?= $related->product_name ?>" 
                                                 style="height: 60px; width: 100%; object-fit: contain; border-radius: 4px;">
                                        <?php else: ?>
                                            <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                                                 alt="Default Image" 
                                                 style="height: 60px; width: 100%; object-fit: contain; border-radius: 4px; opacity: 0.7;">
                                        <?php endif; ?>
                                        <small class="d-block mt-1 fw-bold"><?= $related->product_name ?></small>
                                        <small class="text-primary">PKR <?= number_format($related->price_per_unit, 2) ?></small>
                                        <a href="<?= base_url('index.php/welcome/product/'.$related->id) ?>" class="btn btn-sm btn-outline-primary w-100 mt-1">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.breadcrumb-item a {
    color: #4B49AC;
}
.breadcrumb-item.active {
    color: #6c757d;
}
</style>