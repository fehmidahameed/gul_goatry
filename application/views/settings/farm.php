<div class="row">
    <div class="col-md-3">
        <?php $this->load->view('settings/_menu'); ?>
    </div>
    <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Farm Settings</h4>
                <p class="card-description">Configure farm details</p>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= form_open('index.php/settings/farm', ['class' => 'forms-sample mt-3']) ?>
                    <div class="form-group">
                        <label for="farm_description">Farm Description</label>
                        <textarea class="form-control" id="farm_description" name="farm_description" rows="3"><?= $this->Settings_model->get_setting('farm_description') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="farm_established">Established Year</label>
                                <input type="number" class="form-control" id="farm_established" name="farm_established" 
                                       value="<?= $this->Settings_model->get_setting('farm_established') ?: date('Y') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="farm_license">Farm License Number</label>
                                <input type="text" class="form-control" id="farm_license" name="farm_license" 
                                       value="<?= $this->Settings_model->get_setting('farm_license') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="farm_tax_id">Tax ID / NTN</label>
                        <input type="text" class="form-control" id="farm_tax_id" name="farm_tax_id" 
                               value="<?= $this->Settings_model->get_setting('farm_tax_id') ?>">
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