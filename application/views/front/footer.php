<!-- ===== FOOTER ===== -->
<footer class="footer" style="background: #1a1a2e; color: rgba(255,255,255,0.8); padding: 60px 0 0;">
    <div class="container">
        <div class="row">
            <!-- About -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h4 class="text-white mb-3">
                    <i class="fas fa-tractor text-primary"></i> 
                    <?= $this->Settings_model->get_setting('farm_name') ?? 'GUL GOATRY FARMING' ?>
                </h4>
                <p style="color: rgba(255,255,255,0.6); line-height: 1.8;">
                    GUL GOATRY FARMING is a premium goat and sheep farming enterprise 
                    dedicated to providing high-quality products including fresh milk, 
                    meat, wool, and breeding stock.
                </p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3" style="opacity:0.6;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3" style="opacity:0.6;"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3" style="opacity:0.6;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white" style="opacity:0.6;"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="text-white mb-3">Quick Links</h5>
                <ul class="list-unstyled" style="color: rgba(255,255,255,0.6);">
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">Home</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/about') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">About Us</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">Products</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/animals') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">Animals</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/contact') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">Contact</a></li>
                </ul>
            </div>
            
            <!-- Products -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-white mb-3">Our Products</h5>
                <ul class="list-unstyled" style="color: rgba(255,255,255,0.6);">
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">🥛 Fresh Milk</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">🧀 Cheese & Yogurt</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">🥩 Meat & Mutton</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">🧶 Wool & Fiber</a></li>
                    <li class="mb-2"><a href="<?= base_url('index.php/welcome/products') ?>" class="text-decoration-none" style="color: rgba(255,255,255,0.6);">🐑 Livestock</a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-white mb-3">Get In Touch</h5>
                <ul class="list-unstyled" style="color: rgba(255,255,255,0.6);">
                    <li class="mb-3">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                        <?= $this->Settings_model->get_setting('farm_address') ?? '123 Farm Road, Punjab, Pakistan' ?>
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-phone text-primary me-2"></i>
                        <?= $this->Settings_model->get_setting('farm_phone') ?? '+92 300 0000000' ?>
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-envelope text-primary me-2"></i>
                        <?= $this->Settings_model->get_setting('farm_email') ?? 'info@gulgoatry.com' ?>
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-clock text-primary me-2"></i>
                        Mon-Sat: 8:00 AM - 6:00 PM
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-top border-secondary pt-4 mt-3" style="border-color: rgba(255,255,255,0.1) !important;">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <small style="color: rgba(255,255,255,0.4);">
                        Copyright &copy; <?= date('Y') ?> 
                        <strong class="text-white"><?= $this->Settings_model->get_setting('farm_name') ?? 'GUL GOATRY FARMING' ?></strong>. 
                        All rights reserved.
                    </small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small style="color: rgba(255,255,255,0.4);">
                        <i class="fas fa-code"></i> with <i class="fas fa-heart text-danger"></i> by 
                        <?= $this->Settings_model->get_setting('farm_name') ?? 'GUL FARM' ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto close alerts
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        });
    }, 5000);
</script>

</body>
</html>