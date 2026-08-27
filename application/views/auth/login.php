<!-- ===== LOGIN SECTION ===== -->
<section class="login-section" style="padding: 80px 0; background: #f8f9fa; min-height: calc(100vh - 200px);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-sm" style="border-radius: 15px; border: none;">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div style="width: 70px; height: 70px; background: rgba(75, 73, 172, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                <i class="fas fa-user-lock" style="font-size: 30px; color: #4B49AC;"></i>
                            </div>
                            <h4 class="fw-bold">Welcome Back!</h4>
                            <p class="text-muted small">Sign in to your account</p>
                        </div>

                        <!-- Demo Credentials -->
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i> 
                            <strong>Demo Credentials:</strong><br>
                            <span class="fw-bold">Email:</span> admin@gulgoatry.com<br>
                            <span class="fw-bold">Password:</span> password
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>

                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?= form_open('login', ['class' => 'mt-3']) ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" class="form-control border-start-0" id="email" name="email" 
                                           placeholder="admin@gulgoatry.com" value="<?= set_value('email', 'admin@gulgoatry.com') ?>" required>
                                </div>
                                <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" class="form-control border-start-0" id="password" 
                                           name="password" placeholder="Enter password" value="admin123" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label small" for="remember">Remember me</label>
                                </div>
                                <a href="<?= base_url('forgot-password') ?>" class="small text-primary text-decoration-none">
                                    Forgot password?
                                </a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius: 10px;">
                                <i class="fas fa-sign-in-alt me-2"></i> Sign In
                            </button>
                        <?= form_close() ?>

                        <div class="text-center mt-3">
                            <p class="text-muted small mb-0">
                                Don't have an account? 
                                <a href="<?= base_url('register') ?>" class="text-primary fw-semibold text-decoration-none">Register</a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <p class="text-muted small">
                        <i class="fas fa-shield-alt me-1"></i> Secure login with SSL encryption
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .form-control:focus {
        border-color: #4B49AC;
        box-shadow: 0 0 0 3px rgba(75, 73, 172, 0.1);
    }
    .input-group-text {
        background: #f8f9fa;
    }
    .form-control {
        padding: 10px 15px;
    }
    .alert-info {
        background: #e8eaf6;
        color: #1a1a2e;
        border: none;
    }
    .alert-info .btn-close {
        filter: invert(0.2);
    }
</style>

<script>
    // Toggle password visibility
    document.getElementById('togglePassword')?.addEventListener('click', function() {
        var password = document.getElementById('password');
        var icon = this.querySelector('i');
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Auto close alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { 
                alert.remove(); 
            }, 500);
        });
    }, 5000);
</script>