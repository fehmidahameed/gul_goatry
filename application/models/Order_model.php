<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('Product_model');
        $this->load->model('Customer_model');
    }

    /**
     * Get all orders
     */
    public function get_all_orders() {
        $this->db->select('o.*, u.full_name as created_by_name');
        $this->db->from('orders o');
        $this->db->join('users u', 'o.created_by = u.id', 'left');
        $this->db->order_by('o.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get order by ID
     */
    public function get_order($id) {
        $this->db->select('o.*, u.full_name as created_by_name');
        $this->db->from('orders o');
        $this->db->join('users u', 'o.created_by = u.id', 'left');
        $this->db->where('o.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get order by order number
     */
    public function get_order_by_number($order_number) {
        $this->db->where('order_number', $order_number);
        $query = $this->db->get('orders');
        return $query->row();
    }

    /**
     * Get order with items
     */
    public function get_order_with_items($id) {
        $order = $this->get_order($id);
        if ($order) {
            $order->items = $this->get_order_items($id);
        }
        return $order;
    }

    /**
     * Get order items
     */
    public function get_order_items($order_id) {
        $this->db->select('oi.*, p.product_name, p.sku, p.unit');
        $this->db->from('order_items oi');
        $this->db->join('products p', 'oi.product_id = p.id', 'left');
        $this->db->where('oi.order_id', $order_id);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Add order
     */
    public function add_order($data, $items) {
        // Generate order number
        $data['order_number'] = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $data['order_date'] = date('Y-m-d H:i:s');

        // Calculate totals
        $subtotal = 0;
        foreach ($items as &$item) {
            $item['total_price'] = $item['quantity'] * $item['unit_price'];
            $subtotal += $item['total_price'];
        }
        $data['subtotal'] = $subtotal;
        $data['total_amount'] = $subtotal - ($data['discount'] ?? 0) + ($data['tax'] ?? 0);

        $this->db->trans_start();
        
        // Insert order
        $this->db->insert('orders', $data);
        $order_id = $this->db->insert_id();

        // Insert order items
        foreach ($items as $item) {
            $item['order_id'] = $order_id;
            $this->db->insert('order_items', $item);

            // Update product stock
            $this->Product_model->update_stock($item['product_id'], -$item['quantity'], 'Order #' . $data['order_number']);
        }

        // Update customer
        if (!empty($data['customer_name'])) {
            $customer = $this->Customer_model->get_customer_by_name($data['customer_name']);
            if ($customer) {
                $this->Customer_model->update_order_stats($customer->id);
            } else {
                $this->Customer_model->add_customer(array(
                    'customer_name' => $data['customer_name'],
                    'phone' => $data['customer_phone'] ?? '',
                    'email' => $data['customer_email'] ?? '',
                    'address' => $data['customer_address'] ?? ''
                ));
            }
        }

        $this->db->trans_complete();

        return $this->db->trans_status() ? $order_id : false;
    }

    /**
     * Update order
     */
    public function update_order($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('orders', $data);
    }

    /**
     * Update order status
     */
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('orders', array('order_status' => $status));
    }

    /**
     * Update payment status
     */
    public function update_payment($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('orders', array('payment_status' => $status));
    }

    /**
     * Delete order
     */
    public function delete_order($id) {
        // Get order items to restore stock
        $items = $this->get_order_items($id);
        foreach ($items as $item) {
            $this->Product_model->update_stock($item->product_id, $item->quantity, 'Order cancelled - #' . $id);
        }

        // Delete order items first (cascade will handle it)
        $this->db->where('id', $id);
        return $this->db->delete('orders');
    }

    /**
     * Count orders by status
     */
    public function count_by_status($status) {
        $this->db->where('order_status', $status);
        return $this->db->count_all_results('orders');
    }

    /**
     * Count total orders
     */
    public function count_orders() {
        return $this->db->count_all('orders');
    }

    /**
     * Count orders today
     */
    public function count_today_orders() {
        $this->db->where('DATE(order_date)', date('Y-m-d'));
        return $this->db->count_all_results('orders');
    }

    /**
     * Get total revenue
     */
    public function get_total_revenue($start_date = null, $end_date = null) {
        $this->db->select('SUM(total_amount) as total');
        if ($start_date) {
            $this->db->where('order_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('order_date <=', $end_date . ' 23:59:59');
        }
        $this->db->where('payment_status', 'paid');
        $query = $this->db->get('orders');
        $result = $query->row();
        return $result->total ?? 0;
    }

    /**
     * Get today's revenue
     */
    public function get_today_revenue() {
        return $this->get_total_revenue(date('Y-m-d 00:00:00'), date('Y-m-d'));
    }

    /**
     * Get monthly revenue
     */
    public function get_monthly_revenue($month = null, $year = null) {
        if ($month === null) $month = date('m');
        if ($year === null) $year = date('Y');
        $start_date = date('Y-m-d 00:00:00', strtotime("{$year}-{$month}-01"));
        $end_date = date('Y-m-t 23:59:59', strtotime("{$year}-{$month}-01"));
        return $this->get_total_revenue($start_date, $end_date);
    }

    /**
     * Get orders by date range
     */
    public function get_orders_by_date_range($start_date, $end_date) {
        $this->db->where('order_date >=', $start_date);
        $this->db->where('order_date <=', $end_date . ' 23:59:59');
        $this->db->order_by('order_date', 'DESC');
        $query = $this->db->get('orders');
        return $query->result();
    }

    /**
     * Get recent orders
     */
    public function get_recent_orders($limit = 10) {
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('orders');
        return $query->result();
    }

    /**
     * Get pending orders
     */
    public function get_pending_orders() {
        $this->db->where('order_status', 'pending');
        $this->db->or_where('order_status', 'processing');
        $this->db->order_by('order_date', 'ASC');
        $query = $this->db->get('orders');
        return $query->result();
    }
}