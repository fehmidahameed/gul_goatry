<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load models
        $this->load->model(array(
            'Animal_model',
            'Product_model',
            'Order_model',
            'Expense_model',
            'Task_model',
            'Breeding_model',
            'Customer_model',
            'Category_model'
        ));
    }

    /**
     * Main Dashboard
     */
    public function index() {
        $data['title'] = 'Dashboard - GUL GOATRY FARMING';
        $data['page_title'] = 'Dashboard';
        $data['page_subtitle'] = 'Farm Overview';
        
        // ===== ANIMAL STATS =====
        $data['total_animals'] = $this->Animal_model->count_animals();
        $data['total_goats'] = $this->Animal_model->count_by_type('goat');
        $data['total_sheep'] = $this->Animal_model->count_by_type('sheep');
        $data['active_animals'] = $this->Animal_model->count_by_status('active');
        $data['pregnant_animals'] = $this->Animal_model->count_by_status('pregnant');
        $data['lactating_animals'] = $this->Animal_model->count_by_status('lactating');
        $data['animal_growth'] = $this->calculate_growth('animals');
        
        // ===== PRODUCT STATS =====
        $data['total_products'] = $this->Product_model->count_products();
        $data['active_products'] = $this->Product_model->count_active_products();
        $data['total_categories'] = $this->Category_model->count_categories();
        $data['low_stock_count'] = count($this->Product_model->get_low_stock_products());
        $data['product_growth'] = $this->calculate_growth('products');
        
        // ===== ORDER STATS =====
        $data['total_orders'] = $this->Order_model->count_orders();
        $data['today_orders'] = $this->Order_model->count_today_orders();
        $data['total_revenue'] = $this->Order_model->get_total_revenue();
        $data['today_revenue'] = $this->Order_model->get_today_revenue();
        $data['monthly_revenue'] = $this->Order_model->get_monthly_revenue();
        $data['pending_orders'] = $this->Order_model->count_by_status('pending');
        $data['order_growth'] = $this->calculate_growth('orders');
        $data['revenue_growth'] = $this->calculate_growth('revenue');
        
        // ===== CUSTOMER STATS =====
        $data['total_customers'] = $this->Customer_model->count_customers();
        
        // ===== EXPENSES =====
        $data['monthly_expenses'] = $this->Expense_model->get_monthly_expenses();
        $data['today_expenses'] = $this->Expense_model->get_today_expenses();
        $data['total_expenses'] = $this->Expense_model->get_total_expenses();
        
        // ===== RECENT ORDERS =====
        $data['recent_orders'] = $this->Order_model->get_recent_orders(5);
        
        // ===== LOW STOCK =====
        $data['low_stock_products'] = $this->Product_model->get_low_stock_products(5);
        
        // ===== TASKS =====
        $data['upcoming_tasks'] = $this->Task_model->get_pending_tasks(5);
        $data['task_stats'] = $this->Task_model->get_task_stats();
        
        // ===== BREEDING =====
        $data['breeding_due'] = $this->Breeding_model->get_due_for_delivery(30);
        $data['pregnant_count'] = $this->Breeding_model->count_by_status('confirmed');
        $data['total_breeding'] = $this->Breeding_model->count_records();
        
        // ===== MILK PRODUCTS (from products table) =====
        $milk_products = $this->Product_model->get_products_by_category(
            $this->Category_model->get_category_by_name('Milk & Dairy')->id ?? 0
        );
        $data['milk_products_count'] = count($milk_products);
        $data['total_milk_stock'] = array_sum(array_column($milk_products, 'stock_quantity'));
        
        // ===== TODAY'S BIRTHS =====
        $data['today_births'] = $this->get_today_births();
        
        // ===== FINANCIAL OVERVIEW =====
        $data['profit'] = $data['monthly_revenue'] - $data['monthly_expenses'];
        $data['profit_percentage'] = ($data['monthly_revenue'] > 0) 
            ? round(($data['profit'] / $data['monthly_revenue']) * 100, 2) 
            : 0;
        
        // ===== RECENT ACTIVITY =====
        $data['recent_animals'] = $this->Animal_model->get_all_animals(5);
        
        // Load view
        $data['content'] = $this->load->view('dashboard/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Get today's births
     */
    private function get_today_births() {
        $this->db->where('actual_delivery', date('Y-m-d'));
        return $this->db->count_all_results('breeding_records');
    }

    /**
     * Calculate growth percentage (placeholder)
     */
    private function calculate_growth($type) {
        // This is a placeholder - implement actual calculation based on your data
        $growth_rates = array(
            'animals' => 12,
            'products' => 8,
            'orders' => 15,
            'revenue' => 10,
            'customers' => 5
        );
        return isset($growth_rates[$type]) ? $growth_rates[$type] : 0;
    }

    /**
     * Get dashboard stats (AJAX)
     */
    public function get_stats() {
        $stats = array(
            'total_animals' => $this->Animal_model->count_animals(),
            'total_products' => $this->Product_model->count_products(),
            'total_orders' => $this->Order_model->count_orders(),
            'total_customers' => $this->Customer_model->count_customers(),
            'total_revenue' => $this->Order_model->get_total_revenue(),
            'today_revenue' => $this->Order_model->get_today_revenue(),
            'total_expenses' => $this->Expense_model->get_total_expenses(),
            'today_expenses' => $this->Expense_model->get_today_expenses(),
            'pending_orders' => $this->Order_model->count_by_status('pending'),
            'low_stock' => count($this->Product_model->get_low_stock_products())
        );
        echo json_encode($stats);
    }

    /**
     * Get chart data (AJAX)
     */
    public function get_chart_data() {
        $data = array();
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $data['labels'][] = date('M d', strtotime($date));
            $data['revenue'][] = $this->Order_model->get_total_revenue($date . ' 00:00:00', $date);
            $data['expenses'][] = $this->Expense_model->get_total_expenses($date, $date);
        }
        echo json_encode($data);
    }

    /**
     * Get recent orders (AJAX)
     */
    public function get_recent_orders() {
        $orders = $this->Order_model->get_recent_orders(10);
        echo json_encode($orders);
    }

    /**
     * Get low stock (AJAX)
     */
    public function get_low_stock() {
        $products = $this->Product_model->get_low_stock_products(10);
        echo json_encode($products);
    }
}