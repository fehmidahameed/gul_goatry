<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all categories
     */
    public function get_all_categories() {
        $this->db->order_by('category_name', 'ASC');
        $query = $this->db->get('product_categories');
        return $query->result();
    }

    /**
     * Get active categories
     */
    public function get_active_categories() {
        $this->db->where('is_active', 1);
        $this->db->order_by('category_name', 'ASC');
        $query = $this->db->get('product_categories');
        return $query->result();
    }

    /**
     * Get category by ID
     */
    public function get_category($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('product_categories');
        return $query->row();
    }

    /**
     * Get category by name
     */
    public function get_category_by_name($name) {
        $this->db->where('category_name', $name);
        $query = $this->db->get('product_categories');
        return $query->row();
    }

    /**
     * Add category
     */
    public function add_category($data) {
        return $this->db->insert('product_categories', $data);
    }

    /**
     * Update category
     */
    public function update_category($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('product_categories', $data);
    }

    /**
     * Delete category
     */
    public function delete_category($id) {
        $this->db->where('id', $id);
        return $this->db->delete('product_categories');
    }

    /**
     * Count total categories
     */
    public function count_categories() {
        return $this->db->count_all('product_categories');
    }

    /**
     * Get products count by category
     */
    public function get_product_count($category_id) {
        $this->db->where('category_id', $category_id);
        return $this->db->count_all_results('products');
    }

    /**
     * Get categories with product count
     */
    public function get_categories_with_count() {
        $this->db->select('c.*, COUNT(p.id) as product_count');
        $this->db->from('product_categories c');
        $this->db->join('products p', 'p.category_id = c.id', 'left');
        $this->db->group_by('c.id');
        $this->db->order_by('c.category_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get categories with stock info
     */
    public function get_categories_with_stock() {
        $this->db->select('c.*, COUNT(p.id) as product_count, SUM(p.stock_quantity) as total_stock');
        $this->db->from('product_categories c');
        $this->db->join('products p', 'p.category_id = c.id', 'left');
        $this->db->group_by('c.id');
        $this->db->order_by('c.category_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
}