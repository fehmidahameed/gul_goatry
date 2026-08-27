<div class="row">
    <div class="col-md-3">
        <?php $this->load->view('settings/_menu'); ?>
    </div>
    <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Invoice Settings</h4>
                <p class="card-description">Configure invoice settings</p>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= form_open('index.php/settings/invoice', ['class' => 'forms-sample mt-3']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="invoice_prefix">Invoice Prefix</label>
                                <input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix" 
                                       value="<?= $this->Settings_model->get_setting('invoice_prefix') ?: 'GUL-' ?>">
                                <small class="text-muted">e.g., INV-, GUL-, FARM-</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tax_rate">Tax Rate (%)</label>
                                <input type="number" step="0.01" class="form-control" id="tax_rate" name="tax_rate" 
                                       value="<?= $this->Settings_model->get_setting('tax_rate') ?: 5 ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="invoice_footer">Invoice Footer</label>
                        <textarea class="form-control" id="invoice_footer" name="invoice_footer" rows="2"><?= $this->Settings_model->get_setting('invoice_footer') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="invoice_terms">Invoice Terms & Conditions</label>
                        <textarea class="form-control" id="invoice_terms" name="invoice_terms" rows="3"><?= $this->Settings_model->get_setting('invoice_terms') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                    <a href="<?= base_url('index.php/settings') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>