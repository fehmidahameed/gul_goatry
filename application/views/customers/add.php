<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add New Customer</h4>
                <p class="card-description">Create a new customer</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/customers/add', ['class' => 'forms-sample']) ?>
                    <div class="form-group">
                        <label for="customer_name">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Enter customer name" value="<?= set_value('customer_name') ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone number" value="<?= set_value('phone') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email address" value="<?= set_value('email') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Customer address"><?= set_value('address') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Save Customer
                    </button>
                    <a href="<?= base_url('index.php/customers') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>