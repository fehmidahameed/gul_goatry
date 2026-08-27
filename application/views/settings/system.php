<div class="row">
    <div class="col-md-3">
        <?php $this->load->view('settings/_menu'); ?>
    </div>
    <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">System Settings</h4>
                <p class="card-description">Configure system settings</p>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= form_open('index.php/settings/system', ['class' => 'forms-sample mt-3']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="maintenance_mode" name="maintenance_mode" value="1" 
                                           <?= $this->Settings_model->get_setting('maintenance_mode') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="maintenance_mode">Maintenance Mode</label>
                                </div>
                                <small class="text-muted">Enable to show maintenance page to users</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="allow_registration" name="allow_registration" value="1" 
                                           <?= $this->Settings_model->get_setting('allow_registration') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="allow_registration">Allow User Registration</label>
                                </div>
                                <small class="text-muted">Allow new users to register</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="enable_notifications" name="enable_notifications" value="1" 
                                           <?= $this->Settings_model->get_setting('enable_notifications') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="enable_notifications">Enable Notifications</label>
                                </div>
                                <small class="text-muted">Show notifications to users</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="email_notifications" name="email_notifications" value="1" 
                                           <?= $this->Settings_model->get_setting('email_notifications') ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="email_notifications">Email Notifications</label>
                                </div>
                                <small class="text-muted">Send email notifications</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="session_timeout">Session Timeout (minutes)</label>
                                <input type="number" class="form-control" id="session_timeout" name="session_timeout" 
                                       value="<?= $this->Settings_model->get_setting('session_timeout') ?: 30 ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="max_login_attempts">Max Login Attempts</label>
                                <input type="number" class="form-control" id="max_login_attempts" name="max_login_attempts" 
                                       value="<?= $this->Settings_model->get_setting('max_login_attempts') ?: 5 ?>">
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