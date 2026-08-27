<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h3><i class="fas fa-tractor"></i> GUL FARM</h3>
        <small>Goatry &amp; Sheep Farming</small>
    </div>
    
    <nav class="sidebar-menu">
        <!-- ===== MAIN ===== -->
        <div class="menu-label">Main</div>
        <div class="menu-item">
            <a class="<?= (uri_string() == 'dashboard' || uri_string() == '') ? 'active' : '' ?>" href="<?= base_url('index.php/dashboard') ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </div>
        
        <!-- ===== FARM MANAGEMENT ===== -->
        <div class="menu-label">Farm Management</div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'animals') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/animals') ?>">
                <i class="fas fa-paw"></i> Animals
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'breeding') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/breeding') ?>">
                <i class="fas fa-heart"></i> Breeding
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'health') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/health') ?>">
                <i class="fas fa-stethoscope"></i> Health Records
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'feeding') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/feeding') ?>">
                <i class="fas fa-utensils"></i> Feeding Schedule
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'tasks') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/tasks') ?>">
                <i class="fas fa-tasks"></i> Tasks
            </a>
        </div>
        
        <!-- ===== PRODUCTS & SALES ===== -->
        <div class="menu-label">Products &amp; Sales</div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'categories') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/categories') ?>">
                <i class="fas fa-tags"></i> Categories
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'products') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/products') ?>">
                <i class="fas fa-boxes"></i> Products
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'orders') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/orders') ?>">
                <i class="fas fa-shopping-cart"></i> Orders
                <span class="badge">3</span>
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'customers') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/customers') ?>">
                <i class="fas fa-users"></i> Customers
            </a>
        </div>
        
        <!-- ===== FINANCE ===== -->
        <div class="menu-label">Finance</div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'expenses') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/expenses') ?>">
                <i class="fas fa-money-bill-wave"></i> Expenses
            </a>
        </div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'suppliers') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/suppliers') ?>">
                <i class="fas fa-truck"></i> Suppliers
            </a>
        </div>
        
        <!-- ===== REPORTS ===== -->
        <div class="menu-label">Reports</div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'reports') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/reports') ?>">
                <i class="fas fa-chart-bar"></i> All Reports
            </a>
        </div>
        
        <!-- ===== MANAGEMENT ===== -->
        <div class="menu-label">Management</div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'users') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/users') ?>">
                <i class="fas fa-user-cog"></i> Users
            </a>
        </div>
        
        <!-- ===== SETTINGS ===== -->
        <div class="menu-label">Settings</div>
        <div class="menu-item">
            <a class="<?= (strpos(uri_string(), 'settings') !== false) ? 'active' : '' ?>" href="<?= base_url('index.php/settings') ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </div>
        
        <!-- ===== ACCOUNT ===== -->
        <div class="menu-label">Account</div>
        <div class="menu-item">
            <a href="<?= base_url('index.php/users/profile') ?>">
                <i class="fas fa-user"></i> Profile
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('index.php/users/change-password') ?>">
                <i class="fas fa-key"></i> Change Password
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('index.php/logout') ?>">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>
</aside>
<!-- Sidebar ends -->

<!-- Main Content -->
<main class="main-content">
    <!-- Top Header -->
    <header class="top-header">
        <div class="left">
            <button class="toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h4>
                <?= isset($page_title) ? $page_title : 'Dashboard' ?>
                <small><?= isset($page_subtitle) ? $page_subtitle : '' ?></small>
            </h4>
        </div>
        <div class="right">
            <!-- Search -->
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search..." id="globalSearch">
            </div>
            
            <!-- Notifications -->
            <button class="notif-btn" id="notifToggle">
                <i class="fas fa-bell"></i>
                <span class="dot"></span>
            </button>
            <div class="dropdown-menu-custom" id="notifDropdown">
                <div class="dropdown-header">Notifications</div>
                <a href="#"><i class="fas fa-check-circle text-success"></i> New order received</a>
                <a href="#"><i class="fas fa-exclamation-triangle text-warning"></i> Low stock alert</a>
                <a href="#"><i class="fas fa-heart text-danger"></i> New animal birth</a>
                <div class="divider"></div>
                <a href="#" class="text-center text-primary fw-bold">View All</a>
            </div>
            
            <!-- User Profile -->
            <div class="user-dropdown" id="userToggle">
                <div class="avatar">
                    <?= strtoupper(substr($this->session->userdata('full_name') ?? 'U', 0, 1)) ?>
                </div>
                <span class="name"><?= $this->session->userdata('full_name') ?? 'User' ?></span>
                <span class="arrow"><i class="fas fa-chevron-down"></i></span>
            </div>
            <div class="dropdown-menu-custom" id="userDropdown">
                <a href="<?= base_url('index.php/users/profile') ?>"><i class="fas fa-user"></i> Profile</a>
                <a href="<?= base_url('index.php/users/change-password') ?>"><i class="fas fa-key"></i> Change Password</a>
                <div class="divider"></div>
                <a href="<?= base_url('index.php/logout') ?>" class="danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </header>
    <!-- Top Header ends -->

    <!-- Content Wrapper -->
    <div class="content-wrapper">