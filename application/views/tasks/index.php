<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Task Management</h4>
                        <p class="card-description">Manage all farm tasks</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/tasks/add') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Task
                        </a>
                        <a href="<?= base_url('index.php/tasks/my-tasks') ?>" class="btn btn-info">
                            <i class="fas fa-user"></i> My Tasks
                        </a>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="row mt-3">
                    <div class="col-md-3 col-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['total'] ?? 0 ?></h3>
                                <small class="text-white-50">Total</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['pending'] ?? 0 ?></h3>
                                <small class="text-white-50">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-info text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['in_progress'] ?? 0 ?></h3>
                                <small class="text-white-50">In Progress</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card bg-success text-white">
                            <div class="card-body p-3 text-center">
                                <h3 class="text-white mb-0"><?= $stats['completed'] ?? 0 ?></h3>
                                <small class="text-white-50">Completed</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Overdue Alert -->
                <?php if(($stats['overdue'] ?? 0) > 0): ?>
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong><?= $stats['overdue'] ?></strong> tasks are overdue!
                        <a href="<?= base_url('index.php/tasks/overdue') ?>" class="alert-link">View now</a>
                    </div>
                <?php endif; ?>
                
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
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Assigned To</th>
                                <th>Priority</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($tasks)): ?>
                                <?php foreach($tasks as $task): ?>
                                    <tr>
                                        <td><?= $task->id ?></td>
                                        <td>
                                            <strong><?= $task->task_title ?></strong>
                                            <br>
                                            <small class="text-muted"><?= substr($task->task_description ?? '', 0, 30) ?>...</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= match($task->task_type) {
                                                'feeding' => 'success',
                                                'milking' => 'info',
                                                'cleaning' => 'primary',
                                                'medical' => 'danger',
                                                'maintenance' => 'warning',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($task->task_type) ?>
                                            </span>
                                        </td>
                                        <td><?= $task->assigned_to_name ?? 'Unassigned' ?></td>
                                        <td>
                                            <span class="badge badge-<?= match($task->priority) {
                                                'urgent' => 'danger',
                                                'high' => 'warning',
                                                'medium' => 'info',
                                                'low' => 'success',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst($task->priority) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= date('d M Y', strtotime($task->due_date)) ?>
                                            <?php if(strtotime($task->due_date) < time() && $task->status != 'completed'): ?>
                                                <br>
                                                <span class="text-danger">Overdue!</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status_badge = match($task->status) {
                                                'completed' => 'badge-success',
                                                'in_progress' => 'badge-warning',
                                                'pending' => 'badge-secondary',
                                                'overdue' => 'badge-danger',
                                                default => 'badge-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $status_badge ?>">
                                                <?= ucfirst(str_replace('_', ' ', $task->status)) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/tasks/view/'.$task->id) ?>" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/tasks/edit/'.$task->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if($task->status != 'completed'): ?>
                                                <a href="<?= base_url('index.php/tasks/update_status/'.$task->id.'/completed') ?>" class="btn btn-sm btn-success" title="Complete" onclick="return confirm('Mark as completed?')">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('index.php/tasks/delete/'.$task->id) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-tasks fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No tasks found</p>
                                        <a href="<?= base_url('index.php/tasks/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Task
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