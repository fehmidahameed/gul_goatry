<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        $this->db->where('email', $email);
        $this->db->where('is_active', 1);
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            $user = $query->row();
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }

    /**
     * Get user by ID
     */
    public function get_user($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('users');
        return $query->row();
    }

    /**
     * Get user by email
     */
    public function get_user_by_email($email) {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        return $query->row();
    }

    /**
     * Get user by username
     */
    public function get_user_by_username($username) {
        $this->db->where('username', $username);
        $query = $this->db->get('users');
        return $query->row();
    }

    /**
     * Get all users
     */
    public function get_all_users() {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('users');
        return $query->result();
    }

    /**
     * Get active users
     */
    public function get_active_users() {
        $this->db->where('is_active', 1);
        $this->db->order_by('full_name', 'ASC');
        $query = $this->db->get('users');
        return $query->result();
    }

    /**
     * Get users by role
     */
    public function get_users_by_role($role) {
        $this->db->where('role', $role);
        $this->db->where('is_active', 1);
        $this->db->order_by('full_name', 'ASC');
        $query = $this->db->get('users');
        return $query->result();
    }

    /**
     * Register new user
     */
    public function register($data) {
        return $this->db->insert('users', $data);
    }

    /**
     * Update user
     */
    public function update_user($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    /**
     * Delete user
     */
    public function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }

    /**
     * Update last login
     */
    public function update_last_login($id) {
        $this->db->where('id', $id);
        return $this->db->update('users', array('last_login' => date('Y-m-d H:i:s')));
    }

    /**
     * Change password
     */
    public function change_password($id, $new_password) {
        $this->db->where('id', $id);
        return $this->db->update('users', array('password' => password_hash($new_password, PASSWORD_DEFAULT)));
    }

    /**
     * Get roles
     */
    public function get_roles() {
        return array('admin', 'manager', 'staff', 'accountant');
    }

    /**
     * Count total users
     */
    public function count_users() {
        return $this->db->count_all('users');
    }

    /**
     * Count active users
     */
    public function count_active_users() {
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('users');
    }

    /**
     * Count users by role
     */
    public function count_users_by_role($role) {
        $this->db->where('role', $role);
        return $this->db->count_all_results('users');
    }

    /**
     * Save reset token
     */
    public function save_reset_token($user_id, $token) {
        // Add reset_token and reset_token_expiry columns if not exists
        $this->db->where('id', $user_id);
        return $this->db->update('users', array(
            'reset_token' => $token,
            'reset_token_expiry' => date('Y-m-d H:i:s', strtotime('+1 hour'))
        ));
    }

    /**
     * Verify reset token
     */
    public function verify_reset_token($token) {
        $this->db->where('reset_token', $token);
        $this->db->where('reset_token_expiry >', date('Y-m-d H:i:s'));
        $query = $this->db->get('users');
        return $query->row();
    }

    /**
     * Search users
     */
    public function search_users($keyword) {
        $this->db->like('full_name', $keyword);
        $this->db->or_like('username', $keyword);
        $this->db->or_like('email', $keyword);
        $this->db->or_like('phone', $keyword);
        $this->db->order_by('full_name', 'ASC');
        $query = $this->db->get('users');
        return $query->result();
    }
}