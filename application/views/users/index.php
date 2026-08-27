<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">User Management</h4>
                        <p class="card-description">Manage system users</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/users/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add User
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-4 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $total_users ?? 0 ?></h3>
                                <small class="text-white-50">Total Users</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $active_users ?? 0 ?></h3>
                                <small class="text-white-50">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= count($roles ?? []) ?></h3>
                                <small class="text-white-50">Roles</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Quick Filters -->
                <div class="mt-3">
                    <h5>Filter by Role</h5>
                    <?php foreach($roles as $role): ?>
                        <a href="<?= base_url('index.php/users/role/'.$role) ?>" class="btn btn-sm btn-outline-secondary m-1">
                            <?= ucfirst($role) ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= base_url('index.php/users') ?>" class="btn btn-sm btn-primary m-1">
                        All
                    </a>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($users)): ?>
                                <?php foreach($users as $user): ?>
                                    <tr>
                                        <td><?= $user->id ?></td>
                                        <td><strong><?= $user->username ?></strong></td>
                                        <td><?= $user->full_name ?? '-' ?></td>
                                        <td><?= $user->email ?></td>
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
                                        <td>
                                            <?php if($user->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $user->last_login ? date('d M Y H:i', strtotime($user->last_login)) : '-' ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/users/view/'.$user->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/users/edit/'.$user->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if($user->id != $this->session->userdata('user_id')): ?>
                                                <a href="<?= base_url('index.php/users/delete/'.$user->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No users found</p>
                                        <a href="<?= base_url('index.php/users/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First User
                                        </a>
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