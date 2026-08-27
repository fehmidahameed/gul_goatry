<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">Task Details</h4>
                        <p class="card-description">Complete task information</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/tasks/edit/'.$task->id) ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('index.php/tasks') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-8">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-primary"><?= $task->task_title ?></h5>
                                <p><?= $task->task_description ?? 'No description' ?></p>
                                
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="30%"><strong>Task Type:</strong></td>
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
                                    </tr>
                                    <tr>
                                        <td><strong>Priority:</strong></td>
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
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            <span class="badge badge-<?= match($task->status) {
                                                'completed' => 'success',
                                                'in_progress' => 'warning',
                                                'pending' => 'secondary',
                                                'overdue' => 'danger',
                                                default => 'secondary'
                                            } ?>">
                                                <?= ucfirst(str_replace('_', ' ', $task->status)) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Assigned To:</strong></td>
                                        <td><?= $task->assigned_to_name ?? 'Unassigned' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Assigned By:</strong></td>
                                        <td><?= $task->assigned_by_name ?? 'System' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Due Date:</strong></td>
                                        <td>
                                            <?= date('d M Y', strtotime($task->due_date)) ?>
                                            <?php if(strtotime($task->due_date) < time() && $task->status != 'completed'): ?>
                                                <span class="text-danger">(Overdue!)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Completed Date:</strong></td>
                                        <td><?= $task->completed_date ? date('d M Y H:i', strtotime($task->completed_date)) : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Created:</strong></td>
                                        <td><?= date('d M Y H:i', strtotime($task->created_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title text-info">Quick Actions</h5>
                                <?php if($task->status != 'completed'): ?>
                                    <a href="<?= base_url('index.php/tasks/update_status/'.$task->id.'/in_progress') ?>" class="btn btn-warning w-100 mb-2">
                                        <i class="fas fa-play"></i> Start Progress
                                    </a>
                                    <a href="<?= base_url('index.php/tasks/update_status/'.$task->id.'/completed') ?>" class="btn btn-success w-100 mb-2">
                                        <i class="fas fa-check"></i> Mark Completed
                                    </a>
                                <?php endif; ?>
                                <a href="<?= base_url('index.php/tasks/edit/'.$task->id) ?>" class="btn btn-primary w-100 mb-2">
                                    <i class="fas fa-edit"></i> Edit Task
                                </a>
                                <a href="<?= base_url('index.php/tasks/delete/'.$task->id) ?>" class="btn btn-danger w-100" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete Task
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($task->notes): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title text-info">Additional Notes</h5>
                                    <p><?= nl2br($task->notes) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>