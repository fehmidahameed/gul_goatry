<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title text-warning">⭐ Top Rated Suppliers</h4>
                        <p class="card-description">Highest rated suppliers</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/suppliers') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Suppliers
                        </a>
                    </div>
                </div>
                
                <?php if(empty($suppliers)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-star fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No top rated suppliers found</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Supplier</th>
                                    <th>Contact Person</th>
                                    <th>Type</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $rank = 1; ?>
                                <?php foreach($suppliers as $supplier): ?>
                                    <tr>
                                        <td>
                                            <?php if($rank == 1): ?>
                                                <span class="badge badge-warning">🥇</span>
                                            <?php elseif($rank == 2): ?>
                                                <span class="badge badge-secondary">🥈</span>
                                            <?php elseif($rank == 3): ?>
                                                <span class="badge badge-danger">🥉</span>
                                            <?php else: ?>
                                                <span class="badge badge-info">#<?= $rank ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?= $supplier->supplier_name ?></strong></td>
                                        <td><?= $supplier->contact_person ?? '-' ?></td>
                                        <td>
                                            <span class="badge badge-<?= match($supplier->supply_type) {
                                                'feed' => 'success',
                                                'medicine' => 'danger',
                                                'equipment' => 'primary',
                                                'animals' => 'warning',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($supplier->supply_type) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?= $i <= $supplier->rating ? 'text-warning' : 'text-muted' ?>"></i>
                                            <?php endfor; ?>
                                            <span class="text-muted">(<?= $supplier->rating ?>/5)</span>
                                        </td>
                                        <td>
                                            <?php if($supplier->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/suppliers/view/'.$supplier->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $rank++; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>