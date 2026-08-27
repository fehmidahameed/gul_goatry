<div class="row">
    <div class="col-md-3">
        <?php $this->load->view('settings/_menu'); ?>
    </div>
    <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-0">
                            <i class="fas fa-sliders-h text-primary me-2"></i> General Settings
                        </h4>
                        <p class="card-description mt-1">Configure general system settings</p>
                    </div>
                    <div>
                        <span class="badge badge-primary">Basic</span>
                    </div>
                </div>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>

                <?= form_open('index.php/settings/general', ['class' => 'forms-sample']) ?>
                    <div class="form-group">
                        <label for="farm_name">Farm Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="farm_name" name="farm_name" 
                               value="<?= $this->Settings_model->get_setting('farm_name') ?: 'GUL GOATRY FARMING' ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="farm_address">Farm Address</label>
                        <textarea class="form-control" id="farm_address" name="farm_address" rows="2"><?= $this->Settings_model->get_setting('farm_address') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="farm_phone">Farm Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="farm_phone" name="farm_phone" 
                                       value="<?= $this->Settings_model->get_setting('farm_phone') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="farm_email">Farm Email</label>
                                <input type="email" class="form-control" id="farm_email" name="farm_email" 
                                       value="<?= $this->Settings_model->get_setting('farm_email') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="currency">Currency</label>
                                <select class="form-control" id="currency" name="currency">
                                    <option value="PKR" <?= $this->Settings_model->get_setting('currency') == 'PKR' ? 'selected' : '' ?>>PKR - Pakistani Rupee</option>
                                    <option value="USD" <?= $this->Settings_model->get_setting('currency') == 'USD' ? 'selected' : '' ?>>USD - US Dollar</option>
                                    <option value="EUR" <?= $this->Settings_model->get_setting('currency') == 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                                    <option value="GBP" <?= $this->Settings_model->get_setting('currency') == 'GBP' ? 'selected' : '' ?>>GBP - British Pound</option>
                                    <option value="INR" <?= $this->Settings_model->get_setting('currency') == 'INR' ? 'selected' : '' ?>>INR - Indian Rupee</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="timezone">Timezone</label>
                                <select class="form-control" id="timezone" name="timezone">
                                    <option value="Asia/Karachi" <?= $this->Settings_model->get_setting('timezone') == 'Asia/Karachi' ? 'selected' : '' ?>>Asia/Karachi</option>
                                    <option value="Asia/Dubai" <?= $this->Settings_model->get_setting('timezone') == 'Asia/Dubai' ? 'selected' : '' ?>>Asia/Dubai</option>
                                    <option value="Asia/Kolkata" <?= $this->Settings_model->get_setting('timezone') == 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata</option>
                                    <option value="UTC" <?= $this->Settings_model->get_setting('timezone') == 'UTC' ? 'selected' : '' ?>>UTC</option>
                                    <option value="America/New_York" <?= $this->Settings_model->get_setting('timezone') == 'America/New_York' ? 'selected' : '' ?>>America/New_York</option>
                                    <option value="Europe/London" <?= $this->Settings_model->get_setting('timezone') == 'Europe/London' ? 'selected' : '' ?>>Europe/London</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Settings
                    </button>
                    <button type="reset" class="btn btn-light">Reset</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>