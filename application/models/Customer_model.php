<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all customers
     */
    public function get_all_customers() {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('customers');
        return $query->result();
    }

    /**
     * Get customer by ID
     */
    public function get_customer($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('customers');
        return $query->row();
    }

    /**
     * Get customer by name
     */
    public function get_customer_by_name($name) {
        $this->db->where('customer_name', $name);
        $query = $this->db->get('customers');
        return $query->row();
    }

    /**
     * Get customer by phone
     */
    public function get_customer_by_phone($phone) {
        $this->db->where('phone', $phone);
        $query = $this->db->get('customers');
        return $query->row();
    }

    /**
     * Add customer
     */
    public function add_customer($data) {
        return $this->db->insert('customers', $data);
    }

    /**
     * Update customer
     */
    public function update_customer($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('customers', $data);
    }

    /**
     * Delete customer
     */
    public function delete_customer($id) {
        $this->db->where('id', $id);
        return $this->db->delete('customers');
    }

    /**
     * Update order stats
     */
    public function update_order_stats($customer_id) {
        $customer = $this->get_customer($customer_id);
        if ($customer) {
            $this->db->select('COUNT(id) as total_orders, SUM(total_amount) as total_spent');
            $this->db->where('customer_name', $customer->customer_name);
            $this->db->where('payment_status', 'paid');
            $query = $this->db->get('orders');
            $stats = $query->row();
            
            $this->db->where('id', $customer_id);
            return $this->db->update('customers', array(
                'total_orders' => $stats->total_orders ?? 0,
                'total_spent' => $stats->total_spent ?? 0
            ));
        }
        return false;
    }

    /**
     * Search customers
     */
    public function search_customers($keyword) {
        $this->db->like('customer_name', $keyword);
        $this->db->or_like('phone', $keyword);
        $this->db->or_like('email', $keyword);
        $this->db->order_by('customer_name', 'ASC');
        $query = $this->db->get('customers');
        return $query->result();
    }

    /**
     * Count total customers
     */
    public function count_customers() {
        return $this->db->count_all('customers');
    }

    /**
     * Get top customers
     */
    public function get_top_customers($limit = 10) {
        $this->db->where('total_orders >', 0);
        $this->db->order_by('total_spent', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('customers');
        return $query->result();
    }
}