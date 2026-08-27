<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Login page
     */
    public function login() {
        // Check if already logged in
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        // Set validation rules
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Load login view with front layout
            $data['title'] = 'Login - GUL GOATRY FARMING';
            $data['page'] = 'login';
            $this->load->view('front/header', $data);
            $this->load->view('auth/login', $data);
            $this->load->view('front/footer', $data);
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $remember = $this->input->post('remember');

            $user = $this->User_model->login($email, $password);

            if ($user) {
                // Set session data
                $session_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'full_name' => $user->full_name,
                    'role' => $user->role,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($session_data);

                // Update last login
                $this->User_model->update_last_login($user->id);

                // Log activity
                $this->log_activity('Login', 'User logged in successfully');

                // Redirect to dashboard
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid email or password!');
                redirect('login');
            }
        }
    }

    /**
     * Logout
     */
    public function logout() {
        $this->log_activity('Logout', 'User logged out');
        $this->session->sess_destroy();
        redirect('login');
    }

    /**
     * Register page (for new staff)
     */
    public function register() {
        // Only admin can register new users
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['roles'] = $this->User_model->get_roles();
            $data['title'] = 'Register - GUL GOATRY FARMING';
            $data['page'] = 'register';
            $this->load->view('front/header', $data);
            $this->load->view('auth/register', $data);
            $this->load->view('front/footer', $data);
        } else {
            $data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'full_name' => $this->input->post('full_name'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => $this->input->post('role'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'is_active' => 1
            );

            if ($this->User_model->register($data)) {
                $this->session->set_flashdata('success', 'User registered successfully!');
                redirect('users');
            } else {
                $this->session->set_flashdata('error', 'Failed to register user!');
                redirect('auth/register');
            }
        }
    }

    /**
     * Forgot password
     */
    public function forgot_password() {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Forgot Password - GUL GOATRY FARMING';
            $data['page'] = 'forgot-password';
            $this->load->view('front/header', $data);
            $this->load->view('auth/forgot_password', $data);
            $this->load->view('front/footer', $data);
        } else {
            $email = $this->input->post('email');
            $user = $this->User_model->get_user_by_email($email);

            if ($user) {
                // Generate reset token
                $token = bin2hex(random_bytes(32));
                $this->User_model->save_reset_token($user->id, $token);

                // TODO: Send email with reset link
                $this->session->set_flashdata('success', 'Password reset link sent to your email!');
                redirect('login');
            } else {
                $this->session->set_flashdata('error', 'Email not found!');
                redirect('forgot-password');
            }
        }
    }

    /**
     * Reset password
     */
    public function reset_password($token) {
        $user = $this->User_model->verify_reset_token($token);

        if (!$user) {
            $this->session->set_flashdata('error', 'Invalid or expired reset token!');
            redirect('login');
        }

        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Reset Password - GUL GOATRY FARMING';
            $data['page'] = 'reset-password';
            $data['token'] = $token;
            $this->load->view('front/header', $data);
            $this->load->view('auth/reset_password', $data);
            $this->load->view('front/footer', $data);
        } else {
            $new_password = $this->input->post('password');
            $this->User_model->change_password($user->id, $new_password);
            $this->User_model->save_reset_token($user->id, null);

            $this->session->set_flashdata('success', 'Password changed successfully! Please login.');
            redirect('login');
        }
    }

    /**
     * Log activity
     */
    private function log_activity($action, $description) {
        if ($this->session->userdata('user_id')) {
            $this->load->model('Activity_model');
            $data = array(
                'user_id' => $this->session->userdata('user_id'),
                'action' => $action,
                'description' => $description,
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent()
            );
            $this->Activity_model->add_log($data);
        }
    }
}