<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Breeding Record</h4>
                <p class="card-description">Update breeding record information</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/breeding/edit/'.$record->id, ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="female_id">Female <span class="text-danger">*</span></label>
                                <select class="form-control" id="female_id" name="female_id" required>
                                    <option value="">Select Female</option>
                                    <?php if(!empty($females)): ?>
                                        <?php foreach($females as $female): ?>
                                            <option value="<?= $female->id ?>" <?= $record->female_id == $female->id ? 'selected' : '' ?>>
                                                <?= $female->tag_number ?> - <?= $female->name ?? 'Unnamed' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="male_id">Male <span class="text-danger">*</span></label>
                                <select class="form-control" id="male_id" name="male_id" required>
                                    <option value="">Select Male</option>
                                    <?php if(!empty($males)): ?>
                                        <?php foreach($males as $male): ?>
                                            <option value="<?= $male->id ?>" <?= $record->male_id == $male->id ? 'selected' : '' ?>>
                                                <?= $male->tag_number ?> - <?= $male->name ?? 'Unnamed' ?>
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
                                <label for="mating_date">Mating Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="mating_date" name="mating_date" value="<?= $record->mating_date ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expected_delivery">Expected Delivery</label>
                                <input type="date" class="form-control" id="expected_delivery" name="expected_delivery" value="<?= $record->expected_delivery ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pregnancy_status">Pregnancy Status</label>
                                <select class="form-control" id="pregnancy_status" name="pregnancy_status">
                                    <option value="suspected" <?= $record->pregnancy_status == 'suspected' ? 'selected' : '' ?>>Suspected</option>
                                    <option value="confirmed" <?= $record->pregnancy_status == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                    <option value="delivered" <?= $record->pregnancy_status == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                    <option value="failed" <?= $record->pregnancy_status == 'failed' ? 'selected' : '' ?>>Failed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Recorded By</label>
                                <input type="text" class="form-control" value="<?= $this->session->userdata('full_name') ?>" disabled>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes"><?= $record->notes ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Update Record
                    </button>
                    <a href="<?= base_url('index.php/breeding') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>