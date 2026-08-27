<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Animal Details</h4>
                        <p class="card-description">Complete information about this animal</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/animals/edit/'.$animal->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/animals') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <!-- Basic Info -->
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Basic Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Tag Number:</strong></td>
                                        <td><?= $animal->tag_number ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td><?= $animal->name ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Type:</strong></td>
                                        <td>
                                            <?php if($animal->type == 'goat'): ?>
                                                <span class="badge badge-primary">Goat</span>
                                            <?php else: ?>
                                                <span class="badge badge-success">Sheep</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Gender:</strong></td>
                                        <td>
                                            <?php if($animal->gender == 'male'): ?>
                                                <span class="badge badge-info">Male</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Female</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Breed:</strong></td>
                                        <td><?= $animal->breed ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Color:</strong></td>
                                        <td><?= $animal->color ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Birth Date:</strong></td>
                                        <td><?= $animal->birth_date ? date('d M Y', strtotime($animal->birth_date)) : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Weight:</strong></td>
                                        <td><?= $animal->weight_kg ? $animal->weight_kg . ' kg' : '-' ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status & Health -->
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-success">Status &amp; Health</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Status:</strong></td>
                                        <td>
                                            <?php
                                            $status_badge = match($animal->status) {
                                                'active' => 'badge-success',
                                                'pregnant' => 'badge-warning',
                                                'lactating' => 'badge-info',
                                                'sold' => 'badge-secondary',
                                                'deceased' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $status_badge ?>">
                                                <?= ucfirst($animal->status) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Health Status:</strong></td>
                                        <td>
                                            <?php
                                            $health_badge = match($animal->health_status) {
                                                'healthy' => 'badge-success',
                                                'sick' => 'badge-danger',
                                                'treatment' => 'badge-warning',
                                                'quarantine' => 'badge-secondary',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $health_badge ?>">
                                                <?= ucfirst($animal->health_status) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Purchase Price:</strong></td>
                                        <td><?= $animal->purchase_price ? 'PKR ' . number_format($animal->purchase_price, 2) : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Purchase Date:</strong></td>
                                        <td><?= $animal->purchase_date ? date('d M Y', strtotime($animal->purchase_date)) : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mother:</strong></td>
                                        <td><?= $animal->mother_id ? 'ID: ' . $animal->mother_id : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Father:</strong></td>
                                        <td><?= $animal->father_id ? 'ID: ' . $animal->father_id : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Registered:</strong></td>
                                        <td><?= date('d M Y H:i', strtotime($animal->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Notes -->
                <?php if($animal->notes): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-info">Notes</h5>
                                    <p><?= nl2br($animal->notes) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>