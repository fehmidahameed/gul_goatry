<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add New Supplier</h4>
                <p class="card-description">Create a new supplier</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/suppliers/add', ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="supplier_name">Supplier Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="supplier_name" name="supplier_name" placeholder="Supplier name" value="<?= set_value('supplier_name') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contact_person">Contact Person</label>
                                <input type="text" class="form-control" id="contact_person" name="contact_person" placeholder="Contact person name" value="<?= set_value('contact_person') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone number" value="<?= set_value('phone') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email address" value="<?= set_value('email') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="supply_type">Supply Type</label>
                                <select class="form-control" id="supply_type" name="supply_type">
                                    <option value="">Select Type</option>
                                    <?php foreach($supply_types as $type): ?>
                                        <option value="<?= $type ?>" <?= set_select('supply_type', $type) ?>>
                                            <?= ucfirst($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2" placeholder="Supplier address"><?= set_value('address') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_terms">Payment Terms</label>
                                <input type="text" class="form-control" id="payment_terms" name="payment_terms" placeholder="e.g., Net 30" value="<?= set_value('payment_terms') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="rating">Rating (1-5)</label>
                                <select class="form-control" id="rating" name="rating">
                                    <option value="">Select Rating</option>
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= set_select('rating', $i) ?>>
                                            <?= $i ?> <?= $i == 1 ? 'Star' : 'Stars' ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="is_active">Status</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1" <?= set_select('is_active', '1') ?>>Active</option>
                                    <option value="0" <?= set_select('is_active', '0') ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Additional notes"><?= set_value('notes') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Save Supplier
                    </button>
                    <a href="<?= base_url('index.php/suppliers') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>