<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        if ($this->session->userdata('role') != 'admin') {
            show_error('You do not have permission to access this page.', 403);
        }
        $this->load->model('Settings_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Default Settings - Redirect to General
     */
    public function index() {
        redirect('index.php/settings/general');
    }

    /**
     * General settings
     */
    public function general() {
        $data['title'] = 'General Settings - GUL GOATRY FARMING';
        $data['page_title'] = 'General Settings';
        $data['page_subtitle'] = 'Configure general system settings';
        $data['settings'] = $this->Settings_model->get_settings_by_group('general');
        $data['active_menu'] = 'general';

        if ($this->input->post()) {
            $this->form_validation->set_rules('farm_name', 'Farm Name', 'required');
            $this->form_validation->set_rules('farm_phone', 'Farm Phone', 'required');

            if ($this->form_validation->run() == FALSE) {
                $data['content'] = $this->load->view('settings/general', $data, TRUE);
                $this->load->view('layouts/main', $data);
            } else {
                $settings_data = array(
                    'farm_name' => $this->input->post('farm_name'),
                    'farm_address' => $this->input->post('farm_address'),
                    'farm_phone' => $this->input->post('farm_phone'),
                    'farm_email' => $this->input->post('farm_email'),
                    'currency' => $this->input->post('currency'),
                    'timezone' => $this->input->post('timezone')
                );

                if ($this->Settings_model->update_settings($settings_data)) {
                    $this->session->set_flashdata('success', 'Settings updated successfully!');
                    redirect('index.php/settings/general');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update settings!');
                    redirect('index.php/settings/general');
                }
            }
        } else {
            $data['content'] = $this->load->view('settings/general', $data, TRUE);
            $this->load->view('layouts/main', $data);
        }
    }

    /**
     * Farm settings
     */
    public function farm() {
        $data['title'] = 'Farm Settings - GUL GOATRY FARMING';
        $data['page_title'] = 'Farm Settings';
        $data['page_subtitle'] = 'Configure farm details';
        $data['settings'] = $this->Settings_model->get_settings_by_group('farm');
        $data['active_menu'] = 'farm';

        if ($this->input->post()) {
            $settings_data = array(
                'farm_description' => $this->input->post('farm_description'),
                'farm_established' => $this->input->post('farm_established'),
                'farm_license' => $this->input->post('farm_license'),
                'farm_tax_id' => $this->input->post('farm_tax_id')
            );

            if ($this->Settings_model->update_settings($settings_data)) {
                $this->session->set_flashdata('success', 'Farm settings updated successfully!');
                redirect('index.php/settings/farm');
            } else {
                $this->session->set_flashdata('error', 'Failed to update farm settings!');
                redirect('index.php/settings/farm');
            }
        } else {
            $data['content'] = $this->load->view('settings/farm', $data, TRUE);
            $this->load->view('layouts/main', $data);
        }
    }

    /**
     * Invoice settings
     */
    public function invoice() {
        $data['title'] = 'Invoice Settings - GUL GOATRY FARMING';
        $data['page_title'] = 'Invoice Settings';
        $data['page_subtitle'] = 'Configure invoice settings';
        $data['settings'] = $this->Settings_model->get_settings_by_group('invoice');
        $data['active_menu'] = 'invoice';

        if ($this->input->post()) {
            $settings_data = array(
                'invoice_prefix' => $this->input->post('invoice_prefix'),
                'tax_rate' => $this->input->post('tax_rate'),
                'invoice_footer' => $this->input->post('invoice_footer'),
                'invoice_terms' => $this->input->post('invoice_terms')
            );

            if ($this->Settings_model->update_settings($settings_data)) {
                $this->session->set_flashdata('success', 'Invoice settings updated successfully!');
                redirect('index.php/settings/invoice');
            } else {
                $this->session->set_flashdata('error', 'Failed to update invoice settings!');
                redirect('index.php/settings/invoice');
            }
        } else {
            $data['content'] = $this->load->view('settings/invoice', $data, TRUE);
            $this->load->view('layouts/main', $data);
        }
    }

    /**
     * System settings
     */
    public function system() {
        $data['title'] = 'System Settings - GUL GOATRY FARMING';
        $data['page_title'] = 'System Settings';
        $data['page_subtitle'] = 'Configure system settings';
        $data['settings'] = $this->Settings_model->get_settings_by_group('system');
        $data['active_menu'] = 'system';

        if ($this->input->post()) {
            $settings_data = array(
                'maintenance_mode' => $this->input->post('maintenance_mode') ? 1 : 0,
                'allow_registration' => $this->input->post('allow_registration') ? 1 : 0,
                'session_timeout' => $this->input->post('session_timeout'),
                'max_login_attempts' => $this->input->post('max_login_attempts'),
                'enable_notifications' => $this->input->post('enable_notifications') ? 1 : 0,
                'email_notifications' => $this->input->post('email_notifications') ? 1 : 0
            );

            if ($this->Settings_model->update_settings($settings_data)) {
                $this->session->set_flashdata('success', 'System settings updated successfully!');
                redirect('index.php/settings/system');
            } else {
                $this->session->set_flashdata('error', 'Failed to update system settings!');
                redirect('index.php/settings/system');
            }
        } else {
            $data['content'] = $this->load->view('settings/system', $data, TRUE);
            $this->load->view('layouts/main', $data);
        }
    }

    /**
     * Email settings
     */
    public function email() {
        $data['title'] = 'Email Settings - GUL GOATRY FARMING';
        $data['page_title'] = 'Email Settings';
        $data['page_subtitle'] = 'Configure email settings';
        $data['settings'] = $this->Settings_model->get_settings_by_group('email');
        $data['active_menu'] = 'email';

        if ($this->input->post()) {
            $settings_data = array(
                'email_protocol' => $this->input->post('email_protocol'),
                'email_host' => $this->input->post('email_host'),
                'email_port' => $this->input->post('email_port'),
                'email_username' => $this->input->post('email_username'),
                'email_password' => $this->input->post('email_password'),
                'email_from_name' => $this->input->post('email_from_name'),
                'email_from_email' => $this->input->post('email_from_email')
            );

            if ($this->Settings_model->update_settings($settings_data)) {
                $this->session->set_flashdata('success', 'Email settings updated successfully!');
                redirect('index.php/settings/email');
            } else {
                $this->session->set_flashdata('error', 'Failed to update email settings!');
                redirect('index.php/settings/email');
            }
        } else {
            $data['content'] = $this->load->view('settings/email', $data, TRUE);
            $this->load->view('layouts/main', $data);
        }
    }

    /**
     * Backup settings
     */
    public function backup() {
        $data['title'] = 'Backup - GUL GOATRY FARMING';
        $data['page_title'] = 'Backup';
        $data['page_subtitle'] = 'Manage database backups';
        $data['settings'] = $this->Settings_model->get_settings_by_group('backup');
        $data['active_menu'] = 'backup';
        
        $data['content'] = $this->load->view('settings/backup', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Download backup
     */
    public function download_backup() {
        $this->load->dbutil();
        $this->load->helper('download');
        
        $prefs = array(
            'format' => 'zip',
            'filename' => 'gulgoatry_backup_' . date('Y-m-d_H-i-s') . '.sql'
        );
        
        $backup = $this->dbutil->backup($prefs);
        force_download($prefs['filename'], $backup);
    }
}