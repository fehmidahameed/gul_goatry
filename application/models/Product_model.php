<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // ============================================================
    // GET METHODS
    // ============================================================

    public function get_all_products($limit = null) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->order_by('p.id', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function get_filtered_products($filters = array(), $limit = 20, $offset = 0, $sort = 'id_desc') {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        
        if (!empty($filters['category_id'])) {
            $this->db->where('p.category_id', $filters['category_id']);
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $this->db->where('p.is_active', $filters['is_active']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('p.product_name', $filters['search']);
            $this->db->or_like('p.sku', $filters['search']);
            $this->db->or_like('p.description', $filters['search']);
            $this->db->group_end();
        }
        
        switch ($sort) {
            case 'name_asc': $this->db->order_by('p.product_name', 'ASC'); break;
            case 'name_desc': $this->db->order_by('p.product_name', 'DESC'); break;
            case 'price_asc': $this->db->order_by('p.price_per_unit', 'ASC'); break;
            case 'price_desc': $this->db->order_by('p.price_per_unit', 'DESC'); break;
            case 'stock_asc': $this->db->order_by('p.stock_quantity', 'ASC'); break;
            case 'stock_desc': $this->db->order_by('p.stock_quantity', 'DESC'); break;
            case 'id_asc': $this->db->order_by('p.id', 'ASC'); break;
            default: $this->db->order_by('p.id', 'DESC'); break;
        }
        
        if ($limit > 0) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_products($filters = array()) {
        $this->db->from('products p');
        
        if (!empty($filters['category_id'])) {
            $this->db->where('p.category_id', $filters['category_id']);
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $this->db->where('p.is_active', $filters['is_active']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('p.product_name', $filters['search']);
            $this->db->or_like('p.sku', $filters['search']);
            $this->db->or_like('p.description', $filters['search']);
            $this->db->group_end();
        }
        
        return $this->db->count_all_results();
    }

    public function get_product($id) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function get_product_by_sku($sku) {
        $this->db->where('sku', $sku);
        $query = $this->db->get('products');
        return $query->row();
    }

    public function get_products_by_category($category_id) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.category_id', $category_id);
        $this->db->where('p.is_active', 1);
        $this->db->order_by('p.product_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_active_products() {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.is_active', 1);
        $this->db->order_by('p.product_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_featured_products($limit = 6) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.is_featured', 1);
        $this->db->where('p.is_active', 1);
        $this->db->limit($limit);
        $this->db->order_by('p.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_latest_products($limit = 8) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.is_active', 1);
        $this->db->limit($limit);
        $this->db->order_by('p.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_low_stock_products() {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.stock_quantity <= p.min_stock_level');
        $this->db->where('p.stock_quantity >', 0);
        $this->db->where('p.is_active', 1);
        $this->db->order_by('p.stock_quantity', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_out_of_stock_products() {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.stock_quantity <=', 0);
        $this->db->where('p.is_active', 1);
        $this->db->order_by('p.product_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_related_products($category_id, $product_id, $limit = 4) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->where('p.category_id', $category_id);
        $this->db->where('p.id !=', $product_id);
        $this->db->where('p.is_active', 1);
        $this->db->limit($limit);
        $this->db->order_by('RAND()');
        $query = $this->db->get();
        return $query->result();
    }

    public function search_products($keyword) {
        $this->db->select('p.*, c.category_name');
        $this->db->from('products p');
        $this->db->join('product_categories c', 'p.category_id = c.id', 'left');
        $this->db->group_start();
        $this->db->like('p.product_name', $keyword);
        $this->db->or_like('p.sku', $keyword);
        $this->db->or_like('p.description', $keyword);
        $this->db->group_end();
        $this->db->where('p.is_active', 1);
        $this->db->order_by('p.product_name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_product_orders($id, $limit = 5) {
        $this->db->select('o.*, oi.quantity, oi.total_price');
        $this->db->from('order_items oi');
        $this->db->join('orders o', 'o.id = oi.order_id');
        $this->db->where('oi.product_id', $id);
        $this->db->limit($limit);
        $this->db->order_by('o.order_date', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // ============================================================
    // COUNT METHODS
    // ============================================================

    public function count_products() {
        return $this->db->count_all('products');
    }

    public function count_active_products() {
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('products');
    }

    public function count_inactive_products() {
        $this->db->where('is_active', 0);
        return $this->db->count_all_results('products');
    }

    public function count_low_stock_products() {
        $this->db->where('stock_quantity <= min_stock_level');
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('products');
    }

    public function count_out_of_stock_products() {
        $this->db->where('stock_quantity <=', 0);
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('products');
    }

    public function count_featured_products() {
        $this->db->where('is_featured', 1);
        $this->db->where('is_active', 1);
        return $this->db->count_all_results('products');
    }

    public function get_total_stock_value() {
        $this->db->select('SUM(stock_quantity * cost_price) as total_value');
        $query = $this->db->get('products');
        $result = $query->row();
        return $result->total_value ?? 0;
    }

    public function product_has_orders($id) {
        $this->db->where('product_id', $id);
        return $this->db->count_all_results('order_items') > 0;
    }

    // ============================================================
    // CRUD OPERATIONS
    // ============================================================

    public function add_product($data) {
        if (empty($data['sku'])) {
            $data['sku'] = 'GUL-' . strtoupper(substr(md5(uniqid()), 0, 8));
        }
        $this->db->insert('products', $data);
        return $this->db->insert_id();
    }

    public function update_product($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('products', $data);
    }

    public function delete_product($id) {
        $product = $this->get_product($id);
        if ($product && !empty($product->image)) {
            $this->delete_product_image($product->image);
        }
        $this->db->where('id', $id);
        return $this->db->delete('products');
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('products', array('is_active' => $status));
    }

    public function update_featured($id, $featured) {
        $this->db->where('id', $id);
        return $this->db->update('products', array('is_featured' => $featured));
    }

    // ============================================================
    // ✅ IMAGE METHODS - COMPLETE FIXED
    // ============================================================

    /**
     * Check if product has a valid image
     * Checks multiple paths to find the image
     */
    public function product_has_image($product) {
        // If no image in database, return false
        if (empty($product->image)) {
            return false;
        }
        
        // ✅ Check multiple possible paths
        $paths_to_check = array(
            // Path 1: uploads/dairy/milk.jpg (with category folder)
            FCPATH . 'uploads/' . $product->image,
            // Path 2: uploads/products/filename.jpg (without category folder)
            FCPATH . 'uploads/products/' . basename($product->image),
            // Path 3: uploads/filename.jpg (just filename)
            FCPATH . 'uploads/' . basename($product->image)
        );
        
        foreach ($paths_to_check as $path) {
            if (file_exists($path) && is_file($path)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Get product image URL with default fallback
     * Returns the correct URL for the image
     */
    public function get_product_image_url($product) {
        // If no image in database, return default
        if (empty($product->image)) {
            return base_url('assets/images/face2.jpg');
        }
        
        // ✅ Check multiple possible paths
        $paths_to_check = array(
            FCPATH . 'uploads/' . $product->image,
            FCPATH . 'uploads/products/' . basename($product->image),
            FCPATH . 'uploads/' . basename($product->image)
        );
        
        foreach ($paths_to_check as $path) {
            if (file_exists($path) && is_file($path)) {
                // Return the correct URL
                return base_url('uploads/' . $product->image);
            }
        }
        
        // No image found, return default
        return base_url('assets/images/face2.jpg');
    }

    /**
     * Delete product image file
     * Tries multiple paths to delete the image
     */
    public function delete_product_image($image_path) {
        if (empty($image_path)) {
            return false;
        }
        
        $paths = array(
            FCPATH . 'uploads/' . $image_path,
            FCPATH . 'uploads/products/' . basename($image_path),
            FCPATH . 'uploads/' . basename($image_path),
            FCPATH . 'uploads/products/thumbnails/' . basename($image_path)
        );
        
        $deleted = false;
        foreach ($paths as $path) {
            if (file_exists($path) && is_file($path)) {
                if (unlink($path)) {
                    $deleted = true;
                }
            }
        }
        
        return $deleted;
    }
}