<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all suppliers
     */
    public function get_all_suppliers() {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }

    /**
     * Get active suppliers
     */
    public function get_active_suppliers() {
        $this->db->where('is_active', 1);
        $this->db->order_by('supplier_name', 'ASC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }

    /**
     * Get supplier by ID
     */
    public function get_supplier($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('suppliers');
        return $query->row();
    }

    /**
     * Get suppliers by type
     */
    public function get_suppliers_by_type($type) {
        $this->db->where('supply_type', $type);
        $this->db->where('is_active', 1);
        $this->db->order_by('supplier_name', 'ASC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }

    /**
     * Add supplier
     */
    public function add_supplier($data) {
        return $this->db->insert('suppliers', $data);
    }

    /**
     * Update supplier
     */
    public function update_supplier($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('suppliers', $data);
    }

    /**
     * Delete supplier
     */
    public function delete_supplier($id) {
        $this->db->where('id', $id);
        return $this->db->delete('suppliers');
    }

    /**
     * Search suppliers
     */
    public function search_suppliers($keyword) {
        $this->db->like('supplier_name', $keyword);
        $this->db->or_like('contact_person', $keyword);
        $this->db->or_like('phone', $keyword);
        $this->db->or_like('email', $keyword);
        $this->db->where('is_active', 1);
        $this->db->order_by('supplier_name', 'ASC');
        $query = $this->db->get('suppliers');
        return $query->result();
    }

    /**
     * Count total suppliers
     */
    public function count_suppliers() {
        return $this->db->count_all('suppliers');
    }

    /**
     * Count active suppliers
     */
    public function count_active_suppliers() {
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('suppliers');
    }

    /**
     * Get top rated suppliers
     */
    public function get_top_rated_suppliers($limit = 10) {
        $this->db->where('is_active', 1);
        $this->db->where('rating >=', 4);
        $this->db->order_by('rating', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('suppliers');
        return $query->result();
    }
}