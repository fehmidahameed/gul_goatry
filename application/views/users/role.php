<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title"><?= ucfirst($role) ?> Users</h4>
                        <p class="card-description">Filtered by <?= $role ?> role</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/users') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Users
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Status</th>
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
                                            <?php if($user->is_active == 1): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/users/view/'.$user->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/users/edit/'.$user->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No users found with <?= $role ?> role</p>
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