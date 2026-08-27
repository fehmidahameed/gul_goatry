<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add New Animal</h4>
                <p class="card-description">Register a new animal to your farm</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/animals/add', ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tag_number">Tag Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tag_number" name="tag_number" placeholder="e.g., G001" value="<?= set_value('tag_number') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Animal name" value="<?= set_value('name') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type">Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="type" name="type" required>
                                    <option value="">Select Type</option>
                                    <option value="goat" <?= set_select('type', 'goat') ?>>Goat</option>
                                    <option value="sheep" <?= set_select('type', 'sheep') ?>>Sheep</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gender">Gender <span class="text-danger">*</span></label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" <?= set_select('gender', 'male') ?>>Male</option>
                                    <option value="female" <?= set_select('gender', 'female') ?>>Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="breed">Breed</label>
                                <input type="text" class="form-control" id="breed" name="breed" placeholder="Breed name" value="<?= set_value('breed') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="birth_date">Birth Date</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?= set_value('birth_date') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color">Color</label>
                                <input type="text" class="form-control" id="color" name="color" placeholder="Color" value="<?= set_value('color') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="weight_kg">Weight (kg)</label>
                                <input type="number" step="0.01" class="form-control" id="weight_kg" name="weight_kg" placeholder="0.00" value="<?= set_value('weight_kg') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" <?= set_select('status', 'active') ?>>Active</option>
                                    <option value="pregnant" <?= set_select('status', 'pregnant') ?>>Pregnant</option>
                                    <option value="lactating" <?= set_select('status', 'lactating') ?>>Lactating</option>
                                    <option value="sold" <?= set_select('status', 'sold') ?>>Sold</option>
                                    <option value="deceased" <?= set_select('status', 'deceased') ?>>Deceased</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="health_status">Health Status</label>
                                <select class="form-control" id="health_status" name="health_status">
                                    <option value="healthy" <?= set_select('health_status', 'healthy') ?>>Healthy</option>
                                    <option value="sick" <?= set_select('health_status', 'sick') ?>>Sick</option>
                                    <option value="treatment" <?= set_select('health_status', 'treatment') ?>>Under Treatment</option>
                                    <option value="quarantine" <?= set_select('health_status', 'quarantine') ?>>Quarantine</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purchase_price">Purchase Price (PKR)</label>
                                <input type="number" step="0.01" class="form-control" id="purchase_price" name="purchase_price" placeholder="0.00" value="<?= set_value('purchase_price') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mother_id">Mother</label>
                                <select class="form-control" id="mother_id" name="mother_id">
                                    <option value="">Select Mother</option>
                                    <?php if(!empty($breeding_females)): ?>
                                        <?php foreach($breeding_females as $female): ?>
                                            <option value="<?= $female->id ?>" <?= set_select('mother_id', $female->id) ?>>
                                                <?= $female->tag_number ?> - <?= $female->name ?? 'Unnamed' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="father_id">Father</label>
                                <select class="form-control" id="father_id" name="father_id">
                                    <option value="">Select Father</option>
                                    <?php if(!empty($breeding_males)): ?>
                                        <?php foreach($breeding_males as $male): ?>
                                            <option value="<?= $male->id ?>" <?= set_select('father_id', $male->id) ?>>
                                                <?= $male->tag_number ?> - <?= $male->name ?? 'Unnamed' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes"><?= set_value('notes') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Save Animal
                    </button>
                    <a href="<?= base_url('index.php/animals') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>