<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Health Record</h4>
                <p class="card-description">Record animal health information</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/health/add', ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="animal_id">Animal <span class="text-danger">*</span></label>
                                <select class="form-control" id="animal_id" name="animal_id" required>
                                    <option value="">Select Animal</option>
                                    <?php if(!empty($animals)): ?>
                                        <?php foreach($animals as $animal): ?>
                                            <option value="<?= $animal->id ?>" <?= set_select('animal_id', $animal->id) ?>>
                                                <?= $animal->tag_number ?> - <?= $animal->name ?? 'Unnamed' ?> (<?= ucfirst($animal->type) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="record_date">Record Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="record_date" name="record_date" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="condition">Condition <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="condition" name="condition" placeholder="e.g., Fever, Injury" value="<?= set_value('condition') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vet_name">Veterinarian</label>
                                <input type="text" class="form-control" id="vet_name" name="vet_name" placeholder="Vet name" value="<?= set_value('vet_name') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="symptoms">Symptoms</label>
                        <textarea class="form-control" id="symptoms" name="symptoms" rows="2" placeholder="Describe symptoms"><?= set_value('symptoms') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="diagnosis">Diagnosis</label>
                        <textarea class="form-control" id="diagnosis" name="diagnosis" rows="2" placeholder="Diagnosis details"><?= set_value('diagnosis') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="treatment">Treatment</label>
                        <textarea class="form-control" id="treatment" name="treatment" rows="2" placeholder="Treatment details"><?= set_value('treatment') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="medicine">Medicine</label>
                                <input type="text" class="form-control" id="medicine" name="medicine" placeholder="Medicine name" value="<?= set_value('medicine') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dosage">Dosage</label>
                                <input type="text" class="form-control" id="dosage" name="dosage" placeholder="e.g., 5ml daily" value="<?= set_value('dosage') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cost">Cost (PKR)</label>
                                <input type="number" step="0.01" class="form-control" id="cost" name="cost" placeholder="0.00" value="<?= set_value('cost') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="follow_up_date">Follow-up Date</label>
                                <input type="date" class="form-control" id="follow_up_date" name="follow_up_date" value="<?= set_value('follow_up_date', date('Y-m-d', strtotime('+7 days'))) ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Additional notes"><?= set_value('notes') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Save Record
                    </button>
                    <a href="<?= base_url('index.php/health') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>