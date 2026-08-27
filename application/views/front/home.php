<!-- ===== HERO SECTION ===== -->
<section class="hero" style="background: linear-gradient(135deg, #1a1a2e 0%, #4B49AC 50%, #7B20C7 100%); padding: 100px 0; color: #fff;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">
                    Premium Goat & Sheep<br>
                    <span style="color: #ffd700;">Farming Excellence</span>
                </h1>
                <p class="lead" style="opacity:0.9; font-size: 18px;">
                    Experience the finest quality products from our ethically 
                    raised goats and sheep. Fresh milk, premium meat, and pure wool.
                </p>
                <div class="mt-4">
                    <a href="<?= base_url('index.php/welcome/products') ?>" class="btn btn-light btn-lg me-2">
                        <i class="fas fa-shopping-bag"></i> Shop Now
                    </a>
                    <a href="<?= base_url('index.php/welcome/about') ?>" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
                <div class="mt-4">
                    <span class="me-4"><i class="fas fa-check-circle text-success"></i> 100% Organic</span>
                    <span class="me-4"><i class="fas fa-check-circle text-success"></i> Farm Fresh</span>
                    <span><i class="fas fa-check-circle text-success"></i> Ethical Farming</span>
                </div>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <i class="fas fa-tractor" style="font-size: 200px; opacity:0.3;"></i>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATS SECTION ===== -->
<section class="stats" style="background: #fff; padding: 40px 0; border-bottom: 1px solid #eee;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6">
                <h2 class="fw-bold" style="color: #4B49AC;"><?= $total_animals ?? 0 ?>+</h2>
                <p class="text-muted">Total Animals</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="fw-bold" style="color: #4B49AC;"><?= $total_goats ?? 0 ?>+</h2>
                <p class="text-muted">Goats</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="fw-bold" style="color: #4B49AC;"><?= $total_sheep ?? 0 ?>+</h2>
                <p class="text-muted">Sheep</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="fw-bold" style="color: #4B49AC;"><?= count($categories ?? []) ?></h2>
                <p class="text-muted">Product Categories</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="featured-products" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Featured Products</h2>
            <p class="text-muted">Discover our premium farm products</p>
        </div>
        
        <div class="row">
            <?php if(!empty($featured_products)): ?>
                <?php foreach($featured_products as $product): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm hover-card">
                            <div class="card-body text-center">
                                <div class="bg-light rounded-circle p-3 d-inline-block mb-3">
                                    <i class="fas fa-box" style="font-size: 40px; color: #4B49AC;"></i>
                                </div>
                                <h5 class="card-title fw-bold"><?= $product->product_name ?></h5>
                                <p class="card-text text-muted small"><?= substr($product->description ?? '', 0, 80) ?>...</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fw-bold text-primary fs-5">
                                        <?= $currency ?? 'PKR' ?> <?= number_format($product->price_per_unit, 2) ?>
                                    </span>
                                    <span class="badge bg-<?= ($product->stock_quantity ?? 0) > 0 ? 'success' : 'danger' ?>">
                                        <?= ($product->stock_quantity ?? 0) > 0 ? 'In Stock' : 'Out of Stock' ?>
                                    </span>
                                </div>
                                <a href="<?= base_url('index.php/welcome/product/'.$product->id) ?>" class="btn btn-primary btn-sm w-100 mt-3">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open" style="font-size: 60px; color: #ddd;"></i>
                    <p class="text-muted mt-3">No featured products available</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if(!empty($featured_products)): ?>
            <div class="text-center mt-4">
                <a href="<?= base_url('index.php/welcome/products') ?>" class="btn btn-outline-primary">
                    View All Products <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== CATEGORIES ===== -->
<section class="categories" style="padding: 60px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Product Categories</h2>
            <p class="text-muted">Browse our products by category</p>
        </div>
        
        <div class="row">
            <?php if(!empty($categories)): ?>
                <?php foreach($categories as $category): ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-3">
                        <a href="<?= base_url('index.php/welcome/products?category='.$category->id) ?>" 
                           class="text-decoration-none">
                            <div class="card text-center h-100 shadow-sm hover-card">
                                <div class="card-body py-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-2">
                                        <i class="<?= $category->icon ?? 'fas fa-tag' ?>" style="font-size: 28px; color: #4B49AC;"></i>
                                    </div>
                                    <h6 class="mt-2 text-dark fw-bold"><?= $category->category_name ?></h6>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-tags" style="font-size: 60px; color: #ddd;"></i>
                    <p class="text-muted mt-3">No categories available</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== WHY CHOOSE US ===== -->
<section class="why-choose-us" style="padding: 60px 0; background: #1a1a2e; color: #fff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-white">Why Choose Us</h2>
            <p style="color: rgba(255,255,255,0.6);">We are committed to quality and excellence</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3 col-6 text-center">
                <div class="bg-white bg-opacity-10 p-4 rounded-3">
                    <i class="fas fa-leaf" style="font-size: 40px; color: #ffd700;"></i>
                    <h6 class="mt-3 text-white fw-bold">100% Organic</h6>
                    <small style="color: rgba(255,255,255,0.5);">Pure and natural products</small>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="bg-white bg-opacity-10 p-4 rounded-3">
                    <i class="fas fa-tractor" style="font-size: 40px; color: #ffd700;"></i>
                    <h6 class="mt-3 text-white fw-bold">Farm Fresh</h6>
                    <small style="color: rgba(255,255,255,0.5);">Direct from farm to table</small>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="bg-white bg-opacity-10 p-4 rounded-3">
                    <i class="fas fa-heart" style="font-size: 40px; color: #ffd700;"></i>
                    <h6 class="mt-3 text-white fw-bold">Ethical Farming</h6>
                    <small style="color: rgba(255,255,255,0.5);">Humane and sustainable</small>
                </div>
            </div>
            <div class="col-md-3 col-6 text-center">
                <div class="bg-white bg-opacity-10 p-4 rounded-3">
                    <i class="fas fa-certificate" style="font-size: 40px; color: #ffd700;"></i>
                    <h6 class="mt-3 text-white fw-bold">Quality Guaranteed</h6>
                    <small style="color: rgba(255,255,255,0.5);">Premium quality products</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonials" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Customers Say</h2>
            <p class="text-muted">Real reviews from real customers</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <p class="mt-3" style="color: #555; line-height: 1.6;">
                            "The best goat milk I have ever tasted! Fresh, creamy, and absolutely delicious. 
                            Highly recommend GUL GOATRY FARMING to everyone."
                        </p>
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="text-white fw-bold">AK</span>
                            </div>
                            <div class="ms-3 text-start">
                                <h6 class="mb-0 fw-bold">Ahmed Khan</h6>
                                <small class="text-muted">Lahore, Pakistan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <p class="mt-3" style="color: #555; line-height: 1.6;">
                            "Premium quality meat and excellent customer service. The lamb chops are 
                            incredibly tender and flavorful. Will definitely order again!"
                        </p>
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="text-white fw-bold">FA</span>
                            </div>
                            <div class="ms-3 text-start">
                                <h6 class="mb-0 fw-bold">Fatima Ali</h6>
                                <small class="text-muted">Karachi, Pakistan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <p class="mt-3" style="color: #555; line-height: 1.6;">
                            "I purchased breeding stock from GUL GOATRY FARMING and I'm extremely satisfied. 
                            The animals are healthy, well-maintained, and the service was excellent."
                        </p>
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="text-white fw-bold">MU</span>
                            </div>
                            <div class="ms-3 text-start">
                                <h6 class="mb-0 fw-bold">Muhammad Usman</h6>
                                <small class="text-muted">Islamabad, Pakistan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== NEWSLETTER SECTION ===== -->
<section class="newsletter" style="padding: 60px 0; background: linear-gradient(135deg, #1a1a2e 0%, #4B49AC 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="text-white fw-bold">Subscribe to Our Newsletter</h3>
                <p style="color: rgba(255,255,255,0.7);">
                    Get the latest updates on our products, farm news, and special offers.
                </p>
            </div>
            <div class="col-lg-6">
                <form action="#" method="post" class="d-flex gap-2">
                    <input type="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-light btn-lg fw-bold">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}
</style>