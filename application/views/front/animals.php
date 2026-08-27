<!-- ===== ANIMALS SECTION ===== -->
<section class="animals-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Animals</h2>
            <p class="text-muted">Meet our goats and sheep</p>
        </div>
        
        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4 col-6 text-center">
                <div class="bg-primary text-white p-3 rounded">
                    <h3 class="text-white mb-0"><?= $total_goats ?? 0 ?></h3>
                    <small>Goats</small>
                </div>
            </div>
            <div class="col-md-4 col-6 text-center">
                <div class="bg-success text-white p-3 rounded">
                    <h3 class="text-white mb-0"><?= $total_sheep ?? 0 ?></h3>
                    <small>Sheep</small>
                </div>
            </div>
            <div class="col-md-4 col-6 text-center">
                <div class="bg-info text-white p-3 rounded">
                    <h3 class="text-white mb-0"><?= ($total_goats ?? 0) + ($total_sheep ?? 0) ?></h3>
                    <small>Total Animals</small>
                </div>
            </div>
        </div>
        
        <!-- Filter -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <a href="<?= base_url('index.php/welcome/animals') ?>" class="btn btn-outline-primary me-2 mb-2 <?= !isset($selected_type) ? 'active' : '' ?>">
                    All Animals
                </a>
                <a href="<?= base_url('index.php/welcome/animals?type=goat') ?>" class="btn btn-outline-primary me-2 mb-2 <?= (isset($selected_type) && $selected_type == 'goat') ? 'active' : '' ?>">
                    Goats
                </a>
                <a href="<?= base_url('index.php/welcome/animals?type=sheep') ?>" class="btn btn-outline-primary me-2 mb-2 <?= (isset($selected_type) && $selected_type == 'sheep') ? 'active' : '' ?>">
                    Sheep
                </a>
            </div>
        </div>
        
        <!-- Animals Grid -->
        <div class="row">
            <?php if(!empty($animals)): ?>
                <?php foreach($animals as $animal): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-<?= $animal->type == 'goat' ? 'goat' : 'sheep' ?>" style="font-size: 48px; color: #4B49AC;"></i>
                                <h6 class="mt-2 fw-bold"><?= $animal->name ?? $animal->tag_number ?></h6>
                                <p class="text-muted small">Tag: <?= $animal->tag_number ?></p>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <span class="badge bg-<?= $animal->type == 'goat' ? 'primary' : 'success' ?>">
                                        <?= ucfirst($animal->type) ?>
                                    </span>
                                    <span class="badge bg-<?= $animal->gender == 'male' ? 'info' : 'warning' ?>">
                                        <?= ucfirst($animal->gender) ?>
                                    </span>
                                    <span class="badge bg-<?= match($animal->status) {
                                        'active' => 'success',
                                        'pregnant' => 'warning',
                                        'lactating' => 'info',
                                        'sold' => 'secondary',
                                        'deceased' => 'danger',
                                        default => 'secondary'
                                    } ?>">
                                        <?= ucfirst($animal->status) ?>
                                    </span>
                                </div>
                                <?php if($animal->breed): ?>
                                    <small class="text-muted d-block mt-1">Breed: <?= $animal->breed ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-paw" style="font-size: 60px; color: #ccc;"></i>
                    <p class="text-muted mt-3">No animals found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>