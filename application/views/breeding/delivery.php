<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Record Delivery</h4>
                <p class="card-description">Record delivery details for <?= $record->female_name ?? 'N/A' ?></p>
                
                <div class="alert alert-info">
                    <strong>Female:</strong> <?= $record->female_name ?? 'N/A' ?> 
                    (<?= $record->female_tag ?? '' ?>)<br>
                    <strong>Male:</strong> <?= $record->male_name ?? 'N/A' ?> 
                    (<?= $record->male_tag ?? '' ?>)<br>
                    <strong>Expected Delivery:</strong> <?= date('d M Y', strtotime($record->expected_delivery)) ?>
                </div>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/breeding/record_delivery/'.$record->id, ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="actual_delivery">Actual Delivery Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="actual_delivery" name="actual_delivery" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="offspring_count">Offspring Count <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="offspring_count" name="offspring_count" placeholder="e.g., 2" value="<?= set_value('offspring_count') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="offspring_alive">Offspring Alive</label>
                        <input type="number" class="form-control" id="offspring_alive" name="offspring_alive" placeholder="e.g., 2" value="<?= set_value('offspring_alive') ?>">
                        <small class="text-muted">Leave blank if same as offspring count</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Delivery notes"><?= set_value('notes') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success me-2">
                        <i class="fas fa-save"></i> Record Delivery
                    </button>
                    <a href="<?= base_url('index.php/breeding') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>