<div class="row">
    <div class="col-md-3">
        <?php $this->load->view('settings/_menu'); ?>
    </div>
    <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Email Settings</h4>
                <p class="card-description">Configure email settings</p>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= form_open('index.php/settings/email', ['class' => 'forms-sample mt-3']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email_protocol">Protocol</label>
                                <select class="form-control" id="email_protocol" name="email_protocol">
                                    <option value="smtp" <?= $this->Settings_model->get_setting('email_protocol') == 'smtp' ? 'selected' : '' ?>>SMTP</option>
                                    <option value="sendmail" <?= $this->Settings_model->get_setting('email_protocol') == 'sendmail' ? 'selected' : '' ?>>Sendmail</option>
                                    <option value="mail" <?= $this->Settings_model->get_setting('email_protocol') == 'mail' ? 'selected' : '' ?>>PHP Mail</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email_host">SMTP Host</label>
                                <input type="text" class="form-control" id="email_host" name="email_host" 
                                       value="<?= $this->Settings_model->get_setting('email_host') ?: 'smtp.gmail.com' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email_port">Port</label>
                                <input type="number" class="form-control" id="email_port" name="email_port" 
                                       value="<?= $this->Settings_model->get_setting('email_port') ?: 587 ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email_username">Username</label>
                                <input type="text" class="form-control" id="email_username" name="email_username" 
                                       value="<?= $this->Settings_model->get_setting('email_username') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email_password">Password</label>
                                <input type="password" class="form-control" id="email_password" name="email_password" 
                                       value="<?= $this->Settings_model->get_setting('email_password') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email_from_name">From Name</label>
                                <input type="text" class="form-control" id="email_from_name" name="email_from_name" 
                                       value="<?= $this->Settings_model->get_setting('email_from_name') ?: 'GUL GOATRY FARMING' ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email_from_email">From Email</label>
                                <input type="email" class="form-control" id="email_from_email" name="email_from_email" 
                                       value="<?= $this->Settings_model->get_setting('email_from_email') ?>">
                            </div>
                        </div>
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