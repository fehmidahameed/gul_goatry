<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add New Task</h4>
                <p class="card-description">Create a new task</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/tasks/add', ['class' => 'forms-sample']) ?>
                    <div class="form-group">
                        <label for="task_title">Task Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="task_title" name="task_title" placeholder="Enter task title" value="<?= set_value('task_title') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="task_description">Description</label>
                        <textarea class="form-control" id="task_description" name="task_description" rows="3" placeholder="Task description"><?= set_value('task_description') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="task_type">Task Type</label>
                                <select class="form-control" id="task_type" name="task_type">
                                    <option value="">Select Type</option>
                                    <?php foreach($task_types as $type): ?>
                                        <option value="<?= $type ?>" <?= set_select('task_type', $type) ?>>
                                            <?= ucfirst($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="priority">Priority</label>
                                <select class="form-control" id="priority" name="priority">
                                    <?php foreach($priorities as $priority): ?>
                                        <option value="<?= $priority ?>" <?= set_select('priority', $priority) ?>>
                                            <?= ucfirst($priority) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="assigned_to">Assign To <span class="text-danger">*</span></label>
                                <select class="form-control" id="assigned_to" name="assigned_to" required>
                                    <option value="">Select User</option>
                                    <?php if(!empty($users)): ?>
                                        <?php foreach($users as $user): ?>
                                            <option value="<?= $user->id ?>" <?= set_select('assigned_to', $user->id) ?>>
                                                <?= $user->full_name ?> (<?= $user->role ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="due_date">Due Date</label>
                                <input type="date" class="form-control" id="due_date" name="due_date" value="<?= set_value('due_date', date('Y-m-d', strtotime('+7 days'))) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Created By</label>
                                <input type="text" class="form-control" value="<?= $this->session->userdata('full_name') ?>" disabled>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Additional notes"><?= set_value('notes') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Create Task
                    </button>
                    <a href="<?= base_url('index.php/tasks') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>