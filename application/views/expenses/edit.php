<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Expense</h4>
                <p class="card-description">Update expense details</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/expenses/edit/'.$expense->id, ['class' => 'forms-sample']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expense_category">Category <span class="text-danger">*</span></label>
                                <select class="form-control" id="expense_category" name="expense_category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat ?>" <?= $expense->expense_category == $cat ? 'selected' : '' ?>>
                                            <?= ucfirst($cat) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount">Amount (PKR) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="amount" name="amount" placeholder="0.00" value="<?= $expense->amount ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Expense description" value="<?= $expense->description ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expense_date">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="expense_date" name="expense_date" value="<?= $expense->expense_date ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_method">Payment Method</label>
                                <select class="form-control" id="payment_method" name="payment_method">
                                    <option value="cash" <?= $expense->payment_method == 'cash' ? 'selected' : '' ?>>Cash</option>
                                    <option value="bank" <?= $expense->payment_method == 'bank' ? 'selected' : '' ?>>Bank Transfer</option>
                                    <option value="online" <?= $expense->payment_method == 'online' ? 'selected' : '' ?>>Online</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vendor">Vendor</label>
                                <input type="text" class="form-control" id="vendor" name="vendor" placeholder="Vendor name" value="<?= $expense->vendor ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="receipt_number">Receipt Number</label>
                                <input type="text" class="form-control" id="receipt_number" name="receipt_number" placeholder="Receipt #" value="<?= $expense->receipt_number ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Additional notes"><?= $expense->notes ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Update Expense
                    </button>
                    <a href="<?= base_url('index.php/expenses') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>