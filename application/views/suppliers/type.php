<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title"><?= ucfirst($type) ?> Suppliers</h4>
                        <p class="card-description">Filtered by <?= $type ?> supply type</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/suppliers') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Suppliers
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Contact Person</th>
                                <th>Phone</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($suppliers)): ?>
                                <?php foreach($suppliers as $supplier): ?>
                                    <tr>
                                        <td><strong><?= $supplier->supplier_name ?></strong></td>
                                        <td><?= $supplier->contact_person ?? '-' ?></td>
                                        <td><?= $supplier->phone ?? '-' ?></td>
                                        <td>
                                            <?php if($supplier->rating): ?>
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?= $i <= $supplier->rating ? 'text-warning' : 'text-muted' ?>"></i>
                                                <?php endfor; ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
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
                                            <a href="<?= base_url('index.php/suppliers/edit/'.$supplier->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-truck fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No suppliers found in this category</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>