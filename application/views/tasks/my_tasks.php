<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">My Tasks</h4>
                        <p class="card-description">Tasks assigned to me</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('index.php/tasks') ?>" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> All Tasks
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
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
                                        <td><strong><?= $task->task_title ?></strong></td>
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
                                        </td>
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
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-check-circle fa-3x text-success"></i>
                                        <p class="text-muted mt-2">No tasks assigned to you</p>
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