<!-- ===== SEARCH RESULTS ===== -->
<section class="search-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-4">
            <h4 class="fw-bold">Search Results for: "<?= $keyword ?? '' ?>"</h4>
            <p class="text-muted"><?= count($products ?? []) ?> products found</p>
        </div>
        
        <div class="row">
            <?php if(!empty($products)): ?>
                <?php foreach($products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-box" style="font-size: 40px; color: #4B49AC;"></i>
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
                    <i class="fas fa-search" style="font-size: 60px; color: #ccc;"></i>
                    <p class="text-muted mt-3">No products found for "<?= $keyword ?? '' ?>"</p>
                    <a href="<?= base_url('index.php/welcome/products') ?>" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i> Browse All Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>