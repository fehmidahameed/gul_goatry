<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Animal Health Status</h4>
                <p class="card-description">Overview of animal health conditions</p>
                
                <!-- Health Stats -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($healthy ?? []) ?></h3>
                                <small class="text-white-50">Healthy</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($sick ?? []) ?></h3>
                                <small class="text-white-50">Sick</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($treatment ?? []) ?></h3>
                                <small class="text-white-50">Treatment</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-secondary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($quarantine ?? []) ?></h3>
                                <small class="text-white-50">Quarantine</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if(!empty($healthy)): ?>
                    <h5 class="mt-4 text-success">Healthy Animals</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tag</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($healthy as $animal): ?>
                                    <tr>
                                        <td><?= $animal->tag_number ?></td>
                                        <td><?= $animal->name ?? '-' ?></td>
                                        <td><?= ucfirst($animal->type) ?></td>
                                        <td><?= ucfirst($animal->status) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($sick)): ?>
                    <h5 class="mt-4 text-danger">Sick Animals</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tag</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($sick as $animal): ?>
                                    <tr>
                                        <td><?= $animal->tag_number ?></td>
                                        <td><?= $animal->name ?? '-' ?></td>
                                        <td><?= ucfirst($animal->type) ?></td>
                                        <td><?= ucfirst($animal->status) ?></td>
                                        <td>
                                            <a href="<?= base_url('index.php/health/add') ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-plus"></i> Add Record
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($treatment)): ?>
                    <h5 class="mt-4 text-warning">Under Treatment</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tag</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($treatment as $animal): ?>
                                    <tr>
                                        <td><?= $animal->tag_number ?></td>
                                        <td><?= $animal->name ?? '-' ?></td>
                                        <td><?= ucfirst($animal->type) ?></td>
                                        <td><?= ucfirst($animal->status) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($quarantine)): ?>
                    <h5 class="mt-4 text-secondary">Quarantine</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tag</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($quarantine as $animal): ?>
                                    <tr>
                                        <td><?= $animal->tag_number ?></td>
                                        <td><?= $animal->name ?? '-' ?></td>
                                        <td><?= ucfirst($animal->type) ?></td>
                                        <td><?= ucfirst($animal->status) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <?php if(empty($healthy) && empty($sick) && empty($treatment) && empty($quarantine)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-heartbeat fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No animals found</p>
                        <a href="<?= base_url('index.php/animals/add') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Animal
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>