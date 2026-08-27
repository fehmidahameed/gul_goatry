<!-- ===== PRODUCTS SECTION ===== -->
<section class="products-section" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Products</h2>
            <p class="text-muted">Browse our premium farm products</p>
        </div>
        
        <!-- Category Filter -->
        <?php if(!empty($categories)): ?>
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <a href="<?= base_url('index.php/welcome/products') ?>" class="btn btn-outline-primary me-2 mb-2 <?= !isset($selected_category) ? 'active' : '' ?>">
                        All Products
                    </a>
                    <?php foreach($categories as $cat): ?>
                        <a href="<?= base_url('index.php/welcome/products?category='.$cat->id) ?>" 
                           class="btn btn-outline-primary me-2 mb-2 <?= (isset($selected_category) && $selected_category->id == $cat->id) ? 'active' : '' ?>">
                            <?= $cat->category_name ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Products Grid -->
        <div class="row">
            <?php if(!empty($products)): ?>
                <?php foreach($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm hover-card">
                            <div class="card-body text-center">
                                <!-- ✅ FETCH PRODUCT IMAGE OR DEFAULT -->
                                <?php 
                                // Check if image exists
                                $image_exists = !empty($product->image) && file_exists(FCPATH . 'uploads/' . $product->image);
                                ?>
                                
                                <?php if($image_exists): ?>
                                    <img src="<?= base_url('uploads/' . $product->image) ?>" 
                                         alt="<?= $product->product_name ?>" 
                                         class="img-fluid mb-2" 
                                         style="height: 120px; width: 100%; object-fit: contain; border-radius: 8px;">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/images/face2.jpg') ?>" 
                                         alt="Default Image" 
                                         class="img-fluid mb-2" 
                                         style="height: 120px; width: 100%; object-fit: contain; border-radius: 8px; opacity: 0.7;">
                                <?php endif; ?>
                                
                                <h6 class="mt-2 fw-bold"><?= $product->product_name ?></h6>
                                <p class="text-muted small"><?= substr($product->description ?? '', 0, 50) ?>...</p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fw-bold text-primary">
                                        PKR <?= number_format($product->price_per_unit, 2) ?>
                                    </span>
                                    <span class="badge bg-<?= ($product->stock_quantity ?? 0) > 0 ? 'success' : 'danger' ?>">
                                        <?= ($product->stock_quantity ?? 0) > 0 ? 'In Stock' : 'Out of Stock' ?>
                                    </span>
                                </div>
                                <a href="<?= base_url('index.php/welcome/product/'.$product->id) ?>" class="btn btn-primary btn-sm w-100 mt-2">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open" style="font-size: 60px; color: #ccc;"></i>
                    <p class="text-muted mt-3">No products found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
.hover-card {
    transition: transform 0.3s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}
.btn-outline-primary.active {
    background-color: #4B49AC;
    color: #fff;
}
</style>