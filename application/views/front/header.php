<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? $this->Settings_model->get_setting('farm_name') ?? 'GUL GOATRY FARMING' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ===== RESET & BASE ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8f9fa;
            color: #333;
        }
        
        /* ===== TOP BAR ===== */
        .top-bar {
            background: #1a1a2e;
            padding: 8px 0;
            color: #fff;
            font-size: 13px;
        }
        .top-bar a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s;
        }
        .top-bar a:hover { color: #fff; }
        .top-bar .social-icons a {
            margin-left: 12px;
            font-size: 14px;
        }
        
        /* ===== HEADER ===== */
        .main-header {
            background: #fff;
            padding: 15px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .main-header .logo h2 {
            font-weight: 800;
            color: #1a1a2e;
            margin: 0;
        }
        .main-header .logo h2 span { color: #4B49AC; }
        .main-header .logo small {
            display: block;
            font-size: 11px;
            color: #999;
            letter-spacing: 1px;
        }
        .main-header .logo a {
            text-decoration: none;
        }
        
        /* ===== NAVIGATION ===== */
        .main-nav .nav-link {
            color: #333;
            font-weight: 500;
            padding: 8px 18px;
            border-radius: 8px;
            transition: all 0.3s;
            position: relative;
        }
        .main-nav .nav-link:hover,
        .main-nav .nav-link.active {
            color: #4B49AC;
            background: rgba(75, 73, 172, 0.08);
        }
        .main-nav .nav-link .badge {
            position: absolute;
            top: -5px;
            right: 5px;
            background: #ff4757;
            color: #fff;
            font-size: 9px;
            padding: 2px 6px;
            border-radius: 50%;
        }
        
        /* ===== LOGIN BUTTON ===== */
        .login-btn {
            background: #4B49AC;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .login-btn:hover {
            background: #3d3b8a;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(75, 73, 172, 0.3);
        }
        .login-btn i {
            margin-right: 6px;
        }
        
        /* ===== USER DROPDOWN ===== */
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            background: none;
            border: none;
            color: #333;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .user-dropdown .dropdown-toggle:hover {
            background: rgba(75, 73, 172, 0.08);
        }
        .user-dropdown .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #4B49AC;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .user-dropdown .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            padding: 10px 0;
        }
        .user-dropdown .dropdown-item {
            padding: 8px 20px;
            transition: all 0.3s;
        }
        .user-dropdown .dropdown-item:hover {
            background: rgba(75, 73, 172, 0.08);
            color: #4B49AC;
        }
        .user-dropdown .dropdown-item i {
            width: 20px;
            margin-right: 8px;
        }
        .user-dropdown .dropdown-item.text-danger:hover {
            background: #fee;
            color: #dc3545;
        }
        
        /* ===== MOBILE TOGGLE ===== */
        .navbar-toggler {
            border: none;
            padding: 5px;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .main-nav {
                padding: 15px 0;
            }
            .main-nav .nav-link {
                padding: 10px 15px;
            }
            .top-bar .text-end {
                text-align: center !important;
                margin-top: 5px;
            }
        }
        @media (max-width: 576px) {
            .main-header .logo h2 { font-size: 20px; }
            .top-bar { font-size: 11px; }
        }
    </style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="top-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <i class="fas fa-phone me-2"></i> 
                <a href="tel:<?= $this->Settings_model->get_setting('farm_phone') ?? '+923000000000' ?>">
                    <?= $this->Settings_model->get_setting('farm_phone') ?? '+92 300 0000000' ?>
                </a>
                <span class="mx-2">|</span>
                <i class="fas fa-envelope me-2"></i> 
                <a href="mailto:<?= $this->Settings_model->get_setting('farm_email') ?? 'info@gulgoatry.com' ?>">
                    <?= $this->Settings_model->get_setting('farm_email') ?? 'info@gulgoatry.com' ?>
                </a>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="me-3"><i class="fas fa-clock me-1"></i> Mon-Sat: 8:00 AM - 6:00 PM</span>
                <div class="social-icons d-inline">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== MAIN HEADER ===== -->
<header class="main-header">
    <div class="container">
        <div class="row align-items-center">
            <!-- Logo -->
            <div class="col-6 col-lg-3">
                <div class="logo">
                    <a href="<?= base_url('index.php/welcome') ?>">
                        <h2><i class="fas fa-tractor" style="color:#4B49AC;"></i> GUL<span>FARM</span></h2>
                        <small>🐐 Goatry &amp; Sheep Farming</small>
                    </a>
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="col-lg-6 d-none d-lg-block">
                <nav class="main-nav">
                    <ul class="nav justify-content-center">
                        <li class="nav-item">
                            <a class="nav-link <?= ($page ?? '') == 'home' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome') ?>">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page ?? '') == 'about' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/about') ?>">
                                <i class="fas fa-info-circle"></i> About
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page ?? '') == 'products' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/products') ?>">
                                <i class="fas fa-boxes"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page ?? '') == 'animals' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/animals') ?>">
                                <i class="fas fa-paw"></i> Animals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page ?? '') == 'contact' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/contact') ?>">
                                <i class="fas fa-envelope"></i> Contact
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <!-- Right Section -->
            <div class="col-6 col-lg-3 text-end">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <!-- Search -->
                    <form action="<?= base_url('index.php/welcome/search') ?>" method="get" class="d-none d-md-block">
                        <div class="input-group" style="width: 180px;">
                            <input type="text" class="form-control form-control-sm" name="q" placeholder="Search..." style="border-radius:20px 0 0 20px;">
                            <button class="btn btn-primary btn-sm" type="submit" style="border-radius:0 20px 20px 0;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                    
                    <!-- Login / User -->
                    <?php if($this->session->userdata('logged_in')): ?>
                        <div class="user-dropdown dropdown">
                            <button class="dropdown-toggle" data-bs-toggle="dropdown">
                                <div class="avatar">
                                    <?= strtoupper(substr($this->session->userdata('full_name') ?? 'U', 0, 1)) ?>
                                </div>
                                <span class="d-none d-md-inline"><?= $this->session->userdata('full_name') ?? 'User' ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= base_url('index.php/dashboard') ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('index.php/users/profile') ?>"><i class="fas fa-user"></i> Profile</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('index.php/users/change-password') ?>"><i class="fas fa-key"></i> Change Password</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('index.php/logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('index.php/login') ?>" class="login-btn">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    <?php endif; ?>
                    
                    <!-- Mobile Toggle -->
                    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div class="collapse" id="mobileNav">
            <nav class="main-nav mt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') == 'home' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome') ?>">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') == 'about' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/about') ?>">
                            <i class="fas fa-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') == 'products' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/products') ?>">
                            <i class="fas fa-boxes"></i> Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') == 'animals' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/animals') ?>">
                            <i class="fas fa-paw"></i> Animals
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page ?? '') == 'contact' ? 'active' : '' ?>" href="<?= base_url('index.php/welcome/contact') ?>">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="<?= base_url('index.php/welcome/search') ?>" method="get" class="mt-2">
                            <div class="input-group">
                                <input type="text" class="form-control" name="q" placeholder="Search...">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </li>
                    <li class="nav-item mt-2">
                        <?php if($this->session->userdata('logged_in')): ?>
                            <a href="<?= base_url('index.php/dashboard') ?>" class="btn btn-primary w-100">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('index.php/login') ?>" class="btn btn-primary w-100">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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