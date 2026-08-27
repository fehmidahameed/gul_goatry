<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Animal</h4>
                <p class="card-description">Update animal details</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/animals/edit/'.$animal->id, ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tag_number">Tag Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tag_number" name="tag_number" value="<?= $animal->tag_number ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= $animal->name ?? '' ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type">Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="type" name="type" required>
                                    <option value="goat" <?= $animal->type == 'goat' ? 'selected' : '' ?>>Goat</option>
                                    <option value="sheep" <?= $animal->type == 'sheep' ? 'selected' : '' ?>>Sheep</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gender">Gender <span class="text-danger">*</span></label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="male" <?= $animal->gender == 'male' ? 'selected' : '' ?>>Male</option>
                                    <option value="female" <?= $animal->gender == 'female' ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="breed">Breed</label>
                                <input type="text" class="form-control" id="breed" name="breed" value="<?= $animal->breed ?? '' ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="birth_date">Birth Date</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?= $animal->birth_date ?? '' ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color">Color</label>
                                <input type="text" class="form-control" id="color" name="color" value="<?= $animal->color ?? '' ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="weight_kg">Weight (kg)</label>
                                <input type="number" step="0.01" class="form-control" id="weight_kg" name="weight_kg" value="<?= $animal->weight_kg ?? '' ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" <?= $animal->status == 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="pregnant" <?= $animal->status == 'pregnant' ? 'selected' : '' ?>>Pregnant</option>
                                    <option value="lactating" <?= $animal->status == 'lactating' ? 'selected' : '' ?>>Lactating</option>
                                    <option value="sold" <?= $animal->status == 'sold' ? 'selected' : '' ?>>Sold</option>
                                    <option value="deceased" <?= $animal->status == 'deceased' ? 'selected' : '' ?>>Deceased</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="health_status">Health Status</label>
                                <select class="form-control" id="health_status" name="health_status">
                                    <option value="healthy" <?= $animal->health_status == 'healthy' ? 'selected' : '' ?>>Healthy</option>
                                    <option value="sick" <?= $animal->health_status == 'sick' ? 'selected' : '' ?>>Sick</option>
                                    <option value="treatment" <?= $animal->health_status == 'treatment' ? 'selected' : '' ?>>Under Treatment</option>
                                    <option value="quarantine" <?= $animal->health_status == 'quarantine' ? 'selected' : '' ?>>Quarantine</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purchase_price">Purchase Price (PKR)</label>
                                <input type="number" step="0.01" class="form-control" id="purchase_price" name="purchase_price" value="<?= $animal->purchase_price ?? '' ?>">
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
                                            <option value="<?= $female->id ?>" <?= $animal->mother_id == $female->id ? 'selected' : '' ?>>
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
                                            <option value="<?= $male->id ?>" <?= $animal->father_id == $male->id ? 'selected' : '' ?>>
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
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes"><?= $animal->notes ?? '' ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Update Animal
                    </button>
                    <a href="<?= base_url('index.php/animals') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>