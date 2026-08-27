<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model(array(
            'Animal_model',
            'Product_model',
            'Order_model',
            'Expense_model',
            'Breeding_model',
            'Health_model',
            'Customer_model',
            'Category_model'
        ));
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Reports Dashboard
     */
    public function index() {
        $data['title'] = 'Reports - GUL GOATRY FARMING';
        $data['page_title'] = 'Reports Dashboard';
        $data['page_subtitle'] = 'View farm analytics and reports';
        
        // Summary stats
        $data['total_animals'] = $this->Animal_model->count_animals();
        $data['total_products'] = $this->Product_model->count_products();
        $data['total_orders'] = $this->Order_model->count_orders();
        $data['total_revenue'] = $this->Order_model->get_total_revenue();
        $data['total_expenses'] = $this->Expense_model->get_total_expenses();
        $data['total_customers'] = $this->Customer_model->count_customers();
        $data['total_breeding'] = $this->Breeding_model->count_records();
        $data['total_health'] = $this->Health_model->count_records();
        
        // Monthly stats
        $data['monthly_revenue'] = $this->Order_model->get_monthly_revenue();
        $data['monthly_expenses'] = $this->Expense_model->get_monthly_expenses();
        $data['profit'] = $data['monthly_revenue'] - $data['monthly_expenses'];
        
        // Animal stats
        $data['total_goats'] = $this->Animal_model->count_by_type('goat');
        $data['total_sheep'] = $this->Animal_model->count_by_type('sheep');
        $data['active_animals'] = $this->Animal_model->count_by_status('active');
        $data['pregnant_animals'] = $this->Animal_model->count_by_status('pregnant');
        $data['lactating_animals'] = $this->Animal_model->count_by_status('lactating');
        
        $data['content'] = $this->load->view('reports/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Daily Report
     */
    public function daily() {
        $data['title'] = 'Daily Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Daily Report';
        $data['page_subtitle'] = date('l, F d, Y');
        
        $date = date('Y-m-d');
        $data['date'] = $date;
        
        // Orders
        $data['today_orders'] = $this->Order_model->get_orders_by_date_range($date . ' 00:00:00', $date);
        $data['today_revenue'] = $this->Order_model->get_total_revenue($date . ' 00:00:00', $date);
        
        // Expenses
        $data['today_expenses'] = $this->Expense_model->get_total_expenses($date, $date);
        
        // Animals
        $data['today_births'] = $this->get_today_births();
        $data['total_animals'] = $this->Animal_model->count_animals();
        
        $data['content'] = $this->load->view('reports/daily', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Weekly Report
     */
    public function weekly() {
        $data['title'] = 'Weekly Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Weekly Report';
        $data['page_subtitle'] = date('M d, Y', strtotime('-7 days')) . ' - ' . date('M d, Y');
        
        $start_date = date('Y-m-d', strtotime('-7 days'));
        $end_date = date('Y-m-d');
        
        // Revenue
        $data['weekly_revenue'] = $this->Order_model->get_total_revenue($start_date . ' 00:00:00', $end_date);
        $data['weekly_expenses'] = $this->Expense_model->get_total_expenses($start_date, $end_date);
        $data['weekly_orders'] = count($this->Order_model->get_orders_by_date_range($start_date . ' 00:00:00', $end_date));
        
        // Daily breakdown
        $daily_data = array();
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $daily_data[] = array(
                'date' => $date,
                'revenue' => $this->Order_model->get_total_revenue($date . ' 00:00:00', $date),
                'orders' => count($this->Order_model->get_orders_by_date_range($date . ' 00:00:00', $date))
            );
        }
        $data['daily_data'] = $daily_data;
        
        $data['content'] = $this->load->view('reports/weekly', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Monthly Report
     */
    public function monthly() {
        $data['title'] = 'Monthly Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Monthly Report';
        $data['page_subtitle'] = date('F Y');
        
        $month = date('m');
        $year = date('Y');
        
        // Revenue & Expenses
        $data['monthly_revenue'] = $this->Order_model->get_monthly_revenue($month, $year);
        $data['monthly_expenses'] = $this->Expense_model->get_monthly_expenses($month, $year);
        $data['profit'] = $data['monthly_revenue'] - $data['monthly_expenses'];
        
        // Orders
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        $data['total_orders'] = count($this->Order_model->get_orders_by_date_range($start_date . ' 00:00:00', $end_date));
        
        // Animal stats
        $data['total_animals'] = $this->Animal_model->count_animals();
        $data['total_births'] = $this->get_monthly_births($month, $year);
        
        // Expense breakdown by category
        $data['expense_breakdown'] = $this->Expense_model->get_expenses_by_category_totals($start_date, $end_date);
        
        $data['content'] = $this->load->view('reports/monthly', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Yearly Report
     */
    public function yearly() {
        $data['title'] = 'Yearly Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Yearly Report';
        $data['page_subtitle'] = date('Y');
        
        $year = date('Y');
        
        // Monthly breakdown
        $monthly_data = array();
        $total_revenue = 0;
        $total_expenses = 0;
        
        for ($m = 1; $m <= 12; $m++) {
            $month_name = date('M', strtotime("{$year}-{$m}-01"));
            $revenue = $this->Order_model->get_monthly_revenue($m, $year);
            $expenses = $this->Expense_model->get_monthly_expenses($m, $year);
            
            $monthly_data[] = array(
                'month' => $month_name,
                'revenue' => $revenue,
                'expenses' => $expenses,
                'profit' => $revenue - $expenses
            );
            
            $total_revenue += $revenue;
            $total_expenses += $expenses;
        }
        
        $data['monthly_data'] = $monthly_data;
        $data['total_revenue'] = $total_revenue;
        $data['total_expenses'] = $total_expenses;
        $data['total_profit'] = $total_revenue - $total_expenses;
        $data['year'] = $year;
        
        $data['content'] = $this->load->view('reports/yearly', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Financial Report
     */
    public function financial() {
        $data['title'] = 'Financial Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Financial Report';
        $data['page_subtitle'] = 'Revenue, expenses and profit analysis';
        
        // Revenue
        $data['total_revenue'] = $this->Order_model->get_total_revenue();
        $data['today_revenue'] = $this->Order_model->get_today_revenue();
        $data['monthly_revenue'] = $this->Order_model->get_monthly_revenue();
        $data['yearly_revenue'] = $this->Order_model->get_monthly_revenue(null, date('Y'));
        
        // Expenses
        $data['total_expenses'] = $this->Expense_model->get_total_expenses();
        $data['today_expenses'] = $this->Expense_model->get_today_expenses();
        $data['monthly_expenses'] = $this->Expense_model->get_monthly_expenses();
        $data['yearly_expenses'] = $this->Expense_model->get_monthly_expenses(null, date('Y'));
        
        // Profit
        $data['total_profit'] = $data['total_revenue'] - $data['total_expenses'];
        $data['monthly_profit'] = $data['monthly_revenue'] - $data['monthly_expenses'];
        $data['yearly_profit'] = $data['yearly_revenue'] - $data['yearly_expenses'];
        
        // Expense breakdown
        $data['expense_breakdown'] = $this->Expense_model->get_expenses_by_category_totals();
        
        $data['content'] = $this->load->view('reports/financial', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Animal Report
     */
    public function animals() {
        $data['title'] = 'Animal Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Animal Report';
        $data['page_subtitle'] = 'Livestock statistics';
        
        // Type breakdown
        $data['goats'] = $this->Animal_model->count_by_type('goat');
        $data['sheep'] = $this->Animal_model->count_by_type('sheep');
        
        // Status breakdown
        $data['status_counts'] = array(
            'active' => $this->Animal_model->count_by_status('active'),
            'pregnant' => $this->Animal_model->count_by_status('pregnant'),
            'lactating' => $this->Animal_model->count_by_status('lactating'),
            'sold' => $this->Animal_model->count_by_status('sold'),
            'deceased' => $this->Animal_model->count_by_status('deceased')
        );
        
        // Health breakdown
        $data['health_counts'] = array(
            'healthy' => $this->Animal_model->count_by_health('healthy'),
            'sick' => $this->Animal_model->count_by_health('sick'),
            'treatment' => $this->Animal_model->count_by_health('treatment'),
            'quarantine' => $this->Animal_model->count_by_health('quarantine')
        );
        
        // Breeding stats
        $data['breeding_stats'] = array(
            'total' => $this->Breeding_model->count_records(),
            'confirmed' => $this->Breeding_model->count_by_status('confirmed'),
            'delivered' => $this->Breeding_model->count_by_status('delivered'),
            'failed' => $this->Breeding_model->count_by_status('failed')
        );
        
        // Recent animals
        $data['recent_animals'] = $this->Animal_model->get_all_animals(10);
        
        $data['content'] = $this->load->view('reports/animals', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Sales Report
     */
    public function sales() {
        $data['title'] = 'Sales Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Sales Report';
        $data['page_subtitle'] = 'Order and revenue analysis';
        
        $data['total_orders'] = $this->Order_model->count_orders();
        $data['total_revenue'] = $this->Order_model->get_total_revenue();
        $data['today_orders'] = $this->Order_model->count_today_orders();
        $data['today_revenue'] = $this->Order_model->get_today_revenue();
        $data['monthly_orders'] = count($this->Order_model->get_orders_by_date_range(date('Y-m-01 00:00:00'), date('Y-m-t')));
        $data['monthly_revenue'] = $this->Order_model->get_monthly_revenue();
        
        // Status breakdown
        $data['order_status_counts'] = array(
            'pending' => $this->Order_model->count_by_status('pending'),
            'processing' => $this->Order_model->count_by_status('processing'),
            'delivered' => $this->Order_model->count_by_status('delivered'),
            'cancelled' => $this->Order_model->count_by_status('cancelled')
        );
        
        // Payment breakdown
        $data['payment_status_counts'] = array(
            'paid' => $this->Order_model->count_by_status('paid'),
            'partial' => $this->Order_model->count_by_status('partial'),
            'pending' => $this->Order_model->count_by_status('pending')
        );
        
        // Recent orders
        $data['recent_orders'] = $this->Order_model->get_recent_orders(10);
        // Top customers
        $data['top_customers'] = $this->Customer_model->get_top_customers(10);
        
        $data['content'] = $this->load->view('reports/sales', $data, TRUE);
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
     * Get monthly births
     */
    private function get_monthly_births($month, $year) {
        $this->db->where('MONTH(actual_delivery)', $month);
        $this->db->where('YEAR(actual_delivery)', $year);
        return $this->db->count_all_results('breeding_records');
    }
}