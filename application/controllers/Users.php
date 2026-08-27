<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        if ($this->session->userdata('role') != 'admin') {
            show_error('You do not have permission to access this page.', 403);
        }
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * User list
     */
    public function index() {
        $data['title'] = 'Users - GUL GOATRY FARMING';
        $data['page_title'] = 'Users';
        $data['page_subtitle'] = 'Manage system users';
        $data['users'] = $this->User_model->get_all_users();
        $data['roles'] = $this->User_model->get_roles();
        $data['total_users'] = $this->User_model->count_users();
        $data['active_users'] = $this->User_model->count_active_users();
        
        $data['content'] = $this->load->view('users/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add user
     */
    public function add() {
        $data['title'] = 'Add User - GUL GOATRY FARMING';
        $data['page_title'] = 'Add User';
        $data['page_subtitle'] = 'Create new user';
        $data['roles'] = $this->User_model->get_roles();

        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('users/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $user_data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'full_name' => $this->input->post('full_name'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => $this->input->post('role'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if ($this->User_model->register($user_data)) {
                $this->session->set_flashdata('success', 'User created successfully!');
                redirect('index.php/users');
            } else {
                $this->session->set_flashdata('error', 'Failed to create user!');
                redirect('index.php/users/add');
            }
        }
    }

    /**
     * Edit user
     */
    public function edit($id) {
        $data['title'] = 'Edit User - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit User';
        $data['page_subtitle'] = 'Update user details';
        $data['user'] = $this->User_model->get_user($id);
        $data['roles'] = $this->User_model->get_roles();

        if (!$data['user']) {
            show_404();
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('users/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $user_data = array(
                'username' => $this->input->post('username'),
                'email' => $this->input->post('email'),
                'full_name' => $this->input->post('full_name'),
                'role' => $this->input->post('role'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            // Update password if provided
            $password = $this->input->post('password');
            if (!empty($password)) {
                $user_data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            if ($this->User_model->update_user($id, $user_data)) {
                $this->session->set_flashdata('success', 'User updated successfully!');
                redirect('index.php/users');
            } else {
                $this->session->set_flashdata('error', 'Failed to update user!');
                redirect('index.php/users/edit/' . $id);
            }
        }
    }

    /**
     * Delete user
     */
    public function delete($id) {
        if ($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'You cannot delete your own account!');
            redirect('index.php/users');
        }

        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'User deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete user!');
        }
        redirect('index.php/users');
    }

    /**
     * View user
     */
    public function view($id) {
        $data['title'] = 'User Details - GUL GOATRY FARMING';
        $data['page_title'] = 'User Details';
        $data['page_subtitle'] = 'View user information';
        $data['user'] = $this->User_model->get_user($id);
        
        if (!$data['user']) {
            show_404();
        }

        $data['content'] = $this->load->view('users/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * User profile
     */
    public function profile() {
        $data['title'] = 'My Profile - GUL GOATRY FARMING';
        $data['page_title'] = 'My Profile';
        $data['page_subtitle'] = 'View your profile';
        $data['user'] = $this->User_model->get_user($this->session->userdata('user_id'));
        
        $data['content'] = $this->load->view('users/profile', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Change password
     */
    public function change_password() {
        $data['title'] = 'Change Password - GUL GOATRY FARMING';
        $data['page_title'] = 'Change Password';
        $data['page_subtitle'] = 'Update your password';
        
        $this->form_validation->set_rules('current_password', 'Current Password', 'required');
        $this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[new_password]');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('users/change_password', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $user_id = $this->session->userdata('user_id');
            $user = $this->User_model->get_user($user_id);
            $current_password = $this->input->post('current_password');

            if (password_verify($current_password, $user->password)) {
                $new_password = $this->input->post('new_password');
                if ($this->User_model->change_password($user_id, $new_password)) {
                    $this->session->set_flashdata('success', 'Password changed successfully!');
                    redirect('index.php/users/profile');
                } else {
                    $this->session->set_flashdata('error', 'Failed to change password!');
                    redirect('index.php/users/change_password');
                }
            } else {
                $this->session->set_flashdata('error', 'Current password is incorrect!');
                redirect('index.php/users/change_password');
            }
        }
    }

    /**
     * Filter by role
     */
    public function role($role) {
        $data['title'] = ucfirst($role) . ' Users - GUL GOATRY FARMING';
        $data['page_title'] = ucfirst($role) . ' Users';
        $data['page_subtitle'] = 'Filtered by role';
        $data['users'] = $this->User_model->get_users_by_role($role);
        $data['roles'] = $this->User_model->get_roles();
        $data['role'] = $role;
        
        $data['content'] = $this->load->view('users/role', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}