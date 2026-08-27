<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">User Details</h4>
                        <p class="card-description">Complete user information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/users/edit/'.$user->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/users') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">User Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="35%"><strong>Username:</strong></td>
                                        <td><strong><?= $user->username ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Full Name:</strong></td>
                                        <td><?= $user->full_name ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><?= $user->email ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td><?= $user->phone ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Address:</strong></td>
                                        <td><?= $user->address ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Role:</strong></td>
                                        <td>
                                            <span class="badge badge-<?= match($user->role) {
                                                'admin' => 'danger',
                                                'manager' => 'warning',
                                                'accountant' => 'info',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($user->role) ?>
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
                                <h5 class="card-title text-success">Account Status</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="35%"><strong>Status:</strong></td>
                                        <td>
                                            <?php if($user->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Last Login:</strong></td>
                                        <td><?= $user->last_login ? date('d M Y H:i:s', strtotime($user->last_login)) : 'Never' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Registered:</strong></td>
                                        <td><?= date('d M Y H:i:s', strtotime($user->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>