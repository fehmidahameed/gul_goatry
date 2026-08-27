<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Supplier Details</h4>
                        <p class="card-description">Complete supplier information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/suppliers/edit/'.$supplier->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/suppliers') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Supplier Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="35%"><strong>Supplier Name:</strong></td>
                                        <td><strong><?= $supplier->supplier_name ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Contact Person:</strong></td>
                                        <td><?= $supplier->contact_person ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td><?= $supplier->phone ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><?= $supplier->email ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Address:</strong></td>
                                        <td><?= $supplier->address ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Supply Type:</strong></td>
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
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-success">Additional Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="35%"><strong>Payment Terms:</strong></td>
                                        <td><?= $supplier->payment_terms ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Rating:</strong></td>
                                        <td>
                                            <?php if($supplier->rating): ?>
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?= $i <= $supplier->rating ? 'text-warning' : 'text-muted' ?>"></i>
                                                <?php endfor; ?>
                                                <span class="text-muted">(<?= $supplier->rating ?>/5)</span>
                                            <?php else: ?>
                                                <span class="text-muted">No rating</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <?php if($supplier->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Registered:</strong></td>
                                        <td><?= date('d M Y H:i', strtotime($supplier->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($supplier->notes): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-info">Notes</h5>
                                    <p><?= nl2br($supplier->notes) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>