<!-- ============================================ -->
<!-- WELCOME BANNER -->
<!-- ============================================ -->
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card card-tale">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="text-white mb-2">
                            <i class="fas fa-tractor me-2"></i> Welcome back, <?= $this->session->userdata('full_name') ?? 'Farm Admin' ?>!
                        </h2>
                        <p class="text-white-50 mb-0">
                            <i class="fas fa-calendar-alt me-1"></i> <?= date('l, F d, Y') ?> 
                            <span class="mx-2">|</span>
                            <i class="fas fa-clock me-1"></i> <span id="liveClock"></span>
                        </p>
                        <p class="text-white-50 mt-2 mb-0">
                            <i class="fas fa-chart-line me-1"></i> 
                            Today's overview: <span class="text-white fw-bold"><?= $today_orders ?? 0 ?></span> orders, 
                            <span class="text-white fw-bold">PKR <?= number_format($today_revenue ?? 0) ?></span> revenue
                        </p>
                    </div>
                    <div class="col-lg-4 text-end d-none d-lg-block">
                        <div class="bg-white bg-opacity-25 p-3 rounded d-inline-block">
                            <div class="d-inline-block me-3">
                                <span class="text-white-50 d-block small">Total Revenue</span>
                                <span class="text-white h5 mb-0 fw-bold">PKR <?= number_format($total_revenue ?? 0) ?></span>
                            </div>
                            <div class="d-inline-block">
                                <span class="text-white-50 d-block small">Growth</span>
                                <span class="text-success h5 mb-0 fw-bold">+<?= $revenue_growth ?? 0 ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- STATS CARDS -->
<!-- ============================================ -->
<div class="row">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card card-tale">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white mb-1">Total Animals</p>
                        <h2 class="text-white mb-0"><?= $total_animals ?? 0 ?></h2>
                        <small class="text-white-50">
                            <i class="fas fa-arrow-up"></i> <?= $animal_growth ?? 0 ?>% vs last month
                        </small>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-paw fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card card-dark-blue">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white mb-1">Total Products</p>
                        <h2 class="text-white mb-0"><?= $total_products ?? 0 ?></h2>
                        <small class="text-white-50">
                            <i class="fas fa-arrow-up"></i> <?= $product_growth ?? 0 ?>% vs last month
                        </small>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-boxes fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card card-light-blue">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white mb-1">Total Orders</p>
                        <h2 class="text-white mb-0"><?= $total_orders ?? 0 ?></h2>
                        <small class="text-white-50">
                            <i class="fas fa-arrow-up"></i> <?= $order_growth ?? 0 ?>% vs last month
                        </small>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-shopping-cart fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card card-light-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white mb-1">Total Revenue</p>
                        <h2 class="text-white mb-0">PKR <?= number_format($total_revenue ?? 0) ?></h2>
                        <small class="text-white-50">
                            <i class="fas fa-arrow-up"></i> <?= $revenue_growth ?? 0 ?>% vs last month
                        </small>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-money-bill-wave fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- SECOND ROW STATS -->
<!-- ============================================ -->
<div class="row">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Goats</p>
                        <h2 class="text-white mb-0"><?= $total_goats ?? 0 ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-goat fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Sheep</p>
                        <h2 class="text-white mb-0"><?= $total_sheep ?? 0 ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-sheep fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Pregnant</p>
                        <h2 class="text-white mb-0"><?= $pregnant_animals ?? 0 ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-heart fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 grid-margin stretch-card">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Lactating</p>
                        <h2 class="text-white mb-0"><?= $lactating_animals ?? 0 ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded">
                        <i class="fas fa-glass-milk fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- RECENT ORDERS + LOW STOCK -->
<!-- ============================================ -->
<div class="row">
    <div class="col-xl-6 col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Recent Orders</h4>
                        <p class="card-description">Latest 5 orders</p>
                    </div>
                    <a href="<?= base_url('orders') ?>" class="btn btn-primary btn-sm">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php if (!empty($recent_orders)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><span class="fw-bold"><?= $order->order_number ?? 'N/A' ?></span></td>
                                        <td><?= $order->customer_name ?? 'N/A' ?></td>
                                        <td class="fw-bold">PKR <?= number_format($order->total_amount ?? 0) ?></td>
                                        <td>
                                            <?php
                                            $status_class = match($order->order_status ?? 'pending') {
                                                'delivered' => 'success',
                                                'processing' => 'warning',
                                                'pending' => 'secondary',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                            ?>
                                            <span class="badge badge-<?= $status_class ?>">
                                                <?= ucfirst($order->order_status ?? 'pending') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No recent orders</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Low Stock Alerts</h4>
                        <p class="card-description">Products needing attention</p>
                    </div>
                    <a href="<?= base_url('products/stock') ?>" class="btn btn-warning btn-sm">
                        View Stock <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php if (!empty($low_stock_products)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Stock</th>
                                    <th>Min Level</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock_products as $product): ?>
                                    <tr>
                                        <td><?= $product->product_name ?? 'N/A' ?></td>
                                        <td class="fw-bold text-danger"><?= $product->stock_quantity ?? 0 ?></td>
                                        <td><?= $product->min_stock_level ?? 0 ?></td>
                                        <td>
                                            <?php if (($product->stock_quantity ?? 0) <= 0): ?>
                                                <span class="badge badge-danger">Out of Stock</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Low Stock</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="text-success mt-2">All products are in stock!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- UPCOMING TASKS + BREEDING DUE -->
<!-- ============================================ -->
<div class="row">
    <div class="col-xl-6 col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Upcoming Tasks</h4>
                        <p class="card-description">Tasks to complete</p>
                    </div>
                    <a href="<?= base_url('tasks') ?>" class="btn btn-info btn-sm">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php if (!empty($upcoming_tasks)): ?>
                    <div class="list-wrapper">
                        <ul class="list-unstyled">
                            <?php foreach ($upcoming_tasks as $task): ?>
                                <li class="d-flex justify-content-between align-items-center border-bottom py-2">
                                    <div>
                                        <i class="fas fa-circle text-<?= match($task->priority ?? 'medium') {
                                            'urgent' => 'danger',
                                            'high' => 'warning',
                                            'medium' => 'info',
                                            'low' => 'success',
                                            default => 'secondary'
                                        } ?> me-2" style="font-size:8px;"></i>
                                        <strong><?= $task->task_title ?? 'N/A' ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i> <?= $task->assigned_to_name ?? 'Unassigned' ?>
                                            <i class="fas fa-calendar ms-2 me-1"></i> <?= date('M d', strtotime($task->due_date ?? 'now')) ?>
                                        </small>
                                    </div>
                                    <span class="badge badge-<?= match($task->status ?? 'pending') {
                                        'completed' => 'success',
                                        'in_progress' => 'warning',
                                        'pending' => 'secondary',
                                        'overdue' => 'danger',
                                        default => 'secondary'
                                    } ?>">
                                        <?= ucfirst($task->status ?? 'pending') ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="text-muted mt-2">No pending tasks</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Breeding Due</h4>
                        <p class="card-description">Animals expected to deliver</p>
                    </div>
                    <a href="<?= base_url('breeding/due') ?>" class="btn btn-success btn-sm">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php if (!empty($breeding_due)): ?>
                    <div class="list-wrapper">
                        <ul class="list-unstyled">
                            <?php foreach ($breeding_due as $record): ?>
                                <?php
                                $days_left = (strtotime($record->expected_delivery ?? 'now') - time()) / 86400;
                                $is_urgent = $days_left < 7;
                                ?>
                                <li class="d-flex justify-content-between align-items-center border-bottom py-2 <?= $is_urgent ? 'bg-danger bg-opacity-10 p-2 rounded' : '' ?>">
                                    <div>
                                        <strong><?= $record->female_name ?? 'N/A' ?></strong>
                                        <span class="text-muted">(<?= $record->female_tag ?? '' ?>)</span>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i> <?= date('M d, Y', strtotime($record->expected_delivery ?? 'now')) ?>
                                            <span class="ms-2 <?= $is_urgent ? 'text-danger fw-bold' : 'text-warning' ?>">
                                                <?= round($days_left) ?> days left
                                            </span>
                                        </small>
                                    </div>
                                    <span class="badge badge-<?= $is_urgent ? 'danger' : 'warning' ?>">
                                        <?= $is_urgent ? '⚠️ Urgent' : 'Due Soon' ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-heart fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No breeding due</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- FINANCIAL OVERVIEW + QUICK ACTIONS -->
<!-- ============================================ -->
<div class="row">
    <div class="col-xl-8 col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Financial Overview</h4>
                        <p class="card-description">Current month performance</p>
                    </div>
                    <div>
                        <span class="badge badge-success">Revenue</span>
                        <span class="badge badge-danger">Expenses</span>
                        <span class="badge badge-primary">Profit</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded text-center">
                            <i class="fas fa-arrow-up text-success fa-2x"></i>
                            <h5 class="text-success mb-0 mt-2">PKR <?= number_format($monthly_revenue ?? 0) ?></h5>
                            <small class="text-muted">Revenue</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="bg-danger bg-opacity-10 p-3 rounded text-center">
                            <i class="fas fa-arrow-down text-danger fa-2x"></i>
                            <h5 class="text-danger mb-0 mt-2">PKR <?= number_format($monthly_expenses ?? 0) ?></h5>
                            <small class="text-muted">Expenses</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="bg-<?= ($profit ?? 0) >= 0 ? 'success' : 'danger' ?> bg-opacity-10 p-3 rounded text-center">
                            <i class="fas fa-<?= ($profit ?? 0) >= 0 ? 'plus' : 'minus' ?> text-<?= ($profit ?? 0) >= 0 ? 'success' : 'danger' ?> fa-2x"></i>
                            <h5 class="text-<?= ($profit ?? 0) >= 0 ? 'success' : 'danger' ?> mb-0 mt-2">PKR <?= number_format($profit ?? 0) ?></h5>
                            <small class="text-muted">Profit</small>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="d-flex justify-content-between">
                        <span>Profit Margin</span>
                        <span class="fw-bold text-<?= ($profit_percentage ?? 0) >= 20 ? 'success' : (($profit_percentage ?? 0) >= 10 ? 'warning' : 'danger') ?>">
                            <?= $profit_percentage ?? 0 ?>%
                        </span>
                    </div>
                    <div class="progress mt-1">
                        <div class="progress-bar bg-<?= ($profit_percentage ?? 0) >= 20 ? 'success' : (($profit_percentage ?? 0) >= 10 ? 'warning' : 'danger') ?>" 
                             style="width: <?= min(abs($profit_percentage ?? 0), 100) ?>%">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Quick Actions</h4>
                <p class="card-description">Common farm operations</p>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="<?= base_url('animals/add') ?>" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-plus-circle d-block mb-1"></i>
                            <small>Add Animal</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('orders/add') ?>" class="btn btn-success w-100 py-3">
                            <i class="fas fa-shopping-cart d-block mb-1"></i>
                            <small>New Order</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('expenses/add') ?>" class="btn btn-warning w-100 py-3">
                            <i class="fas fa-money-bill d-block mb-1"></i>
                            <small>Add Expense</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('health/add') ?>" class="btn btn-info w-100 py-3">
                            <i class="fas fa-stethoscope d-block mb-1"></i>
                            <small>Health Record</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('breeding/add') ?>" class="btn btn-secondary w-100 py-3">
                            <i class="fas fa-heart d-block mb-1"></i>
                            <small>Breeding</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('products/add') ?>" class="btn btn-dark w-100 py-3">
                            <i class="fas fa-box d-block mb-1"></i>
                            <small>Add Product</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- LIVESTOCK STATS -->
<!-- ============================================ -->
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Livestock Summary</h4>
                <p class="card-description">Complete farm overview</p>
                <div class="row">
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <h3 class="text-primary mb-0"><?= $total_animals ?? 0 ?></h3>
                            <small class="text-muted">Total Animals</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <h3 class="text-success mb-0"><?= $active_animals ?? 0 ?></h3>
                            <small class="text-muted">Active</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <h3 class="text-warning mb-0"><?= $pregnant_animals ?? 0 ?></h3>
                            <small class="text-muted">Pregnant</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <h3 class="text-info mb-0"><?= $lactating_animals ?? 0 ?></h3>
                            <small class="text-muted">Lactating</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- JAVASCRIPT FOR LIVE CLOCK -->
<!-- ============================================ -->
<script>
    // Live Clock
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit',
            hour12: true 
        });
        document.getElementById('liveClock').textContent = time;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>