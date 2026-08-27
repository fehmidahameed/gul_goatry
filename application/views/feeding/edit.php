<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Feeding Schedule</h4>
                <p class="card-description">Update feeding schedule</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/feeding/edit/'.$schedule->id, ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="animal_type">Animal Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="animal_type" name="animal_type" required>
                                    <option value="">Select Type</option>
                                    <?php foreach($animal_types as $type): ?>
                                        <option value="<?= $type ?>" <?= $schedule->animal_type == $type ? 'selected' : '' ?>>
                                            <?= ucfirst($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="age_group">Age Group <span class="text-danger">*</span></label>
                                <select class="form-control" id="age_group" name="age_group" required>
                                    <option value="">Select Age Group</option>
                                    <?php foreach($age_groups as $group): ?>
                                        <option value="<?= $group ?>" <?= $schedule->age_group == $group ? 'selected' : '' ?>>
                                            <?= str_replace('/', ' / ', ucfirst($group)) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="feed_type">Feed Type <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="feed_type" name="feed_type" placeholder="e.g., Hay, Grains, Silage" value="<?= $schedule->feed_type ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity_kg">Quantity (kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="quantity_kg" name="quantity_kg" placeholder="0.00" value="<?= $schedule->quantity_kg ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="frequency_per_day">Frequency per Day</label>
                                <input type="number" class="form-control" id="frequency_per_day" name="frequency_per_day" placeholder="e.g., 2" value="<?= $schedule->frequency_per_day ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="time_slot">Time Slot</label>
                                <input type="text" class="form-control" id="time_slot" name="time_slot" placeholder="e.g., 7am, 5pm" value="<?= $schedule->time_slot ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="instructions">Instructions</label>
                        <textarea class="form-control" id="instructions" name="instructions" rows="3" placeholder="Special feeding instructions"><?= $schedule->instructions ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Update Schedule
                    </button>
                    <a href="<?= base_url('index.php/feeding') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>