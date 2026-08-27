<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title text-danger">Urgent Tasks</h4>
                        <p class="card-description">High priority tasks needing immediate attention</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/tasks') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Tasks
                        </a>
                    </div>
                </div>
                
                <?php if(empty($tasks)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                        <p class="text-success mt-2">No urgent tasks!</p>
                        <p class="text-muted">All tasks are under control</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive mt-3">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Assigned To</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($tasks as $task): ?>
                                    <tr class="table-danger">
                                        <td><strong><?= $task->task_title ?></strong></td>
                                        <td><?= $task->assigned_to_name ?? 'Unassigned' ?></td>
                                        <td><?= date('d M Y', strtotime($task->due_date)) ?></td>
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
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/tasks/view/'.$task->id) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if($task->status != 'completed'): ?>
                                                <a href="<?= base_url('index.php/tasks/update_status/'.$task->id.'/completed') ?>" class="btn btn-sm btn-success" onclick="return confirm('Mark as completed?')">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>