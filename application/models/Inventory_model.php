<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all movements
     */
    public function get_all_movements($limit = 50) {
        $this->db->select('i.*, p.product_name, p.sku, u.full_name as created_by_name');
        $this->db->from('inventory_movements i');
        $this->db->join('products p', 'i.product_id = p.id', 'left');
        $this->db->join('users u', 'i.created_by = u.id', 'left');
        $this->db->order_by('i.id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get movements by product
     */
    public function get_movements_by_product($product_id, $limit = 20) {
        $this->db->where('product_id', $product_id);
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('inventory_movements');
        return $query->result();
    }

    /**
     * Get movements by type
     */
    public function get_movements_by_type($type, $limit = 20) {
        $this->db->where('movement_type', $type);
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('inventory_movements');
        return $query->result();
    }

    /**
     * Add movement
     */
    public function add_movement($data) {
        return $this->db->insert('inventory_movements', $data);
    }

    /**
     * Get stock value by category
     */
    public function get_stock_value_by_category() {
        $this->db->select('c.category_name, SUM(p.stock_quantity * p.cost_price) as stock_value');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id');
        $this->db->group_by('p.category_id');
        $this->db->order_by('stock_value', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get total stock movements count
     */
    public function count_movements() {
        return $this->db->count_all('inventory_movements');
    }

    /**
     * Get stock alerts
     */
    public function get_stock_alerts() {
        $this->load->model('Product_model');
        return $this->Product_model->get_low_stock_products();
    }
}