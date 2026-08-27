<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">My Profile</h4>
                        <p class="card-description">Your account information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/users/edit/'.$user->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                        <a href="<?= base_url('index.php/users/change-password') ?>" class="btn btn-primary">
                            <i class="fas fa-key"></i> Change Password
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-4 text-center">
                        <div class="bg-primary text-white p-5 rounded">
                            <i class="fas fa-user-circle fa-8x"></i>
                            <h3 class="mt-3 text-white"><?= $user->full_name ?></h3>
                            <p class="text-white-50"><?= ucfirst($user->role) ?></p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Profile Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="30%"><strong>Username:</strong></td>
                                        <td><strong><?= $user->username ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Full Name:</strong></td>
                                        <td><?= $user->full_name ?></td>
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
                                    <tr>
                                        <td><strong>Last Login:</strong></td>
                                        <td><?= $user->last_login ? date('d M Y H:i:s', strtotime($user->last_login)) : 'Never' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Member Since:</strong></td>
                                        <td><?= date('d M Y', strtotime($user->created_at)) ?></td>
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