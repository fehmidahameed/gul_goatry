<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            $this->output->set_status_header(401)->set_output(json_encode(array('error' => 'Unauthorized')));
            return;
        }
        $this->load->model(array('Product_model', 'Animal_model', 'Order_model', 'Customer_model', 'Task_model'));
        $this->output->set_content_type('application/json');
    }

    /**
     * Get products
     */
    public function products() {
        $id = $this->uri->segment(3);
        if ($id) {
            $product = $this->Product_model->get_product($id);
            echo json_encode($product);
        } else {
            $products = $this->Product_model->get_all_products();
            echo json_encode($products);
        }
    }

    /**
     * Get animals
     */
    public function animals() {
        $id = $this->uri->segment(3);
        if ($id) {
            $animal = $this->Animal_model->get_animal($id);
            echo json_encode($animal);
        } else {
            $animals = $this->Animal_model->get_all_animals();
            echo json_encode($animals);
        }
    }

    /**
     * Get orders
     */
    public function orders() {
        $id = $this->uri->segment(3);
        if ($id) {
            $order = $this->Order_model->get_order_with_items($id);
            echo json_encode($order);
        } else {
            $orders = $this->Order_model->get_all_orders();
            echo json_encode($orders);
        }
    }

    /**
     * Get dashboard stats
     */
    public function dashboard() {
        $stats = array(
            'products' => $this->Product_model->count_products(),
            'animals' => $this->Animal_model->count_animals(),
            'orders' => $this->Order_model->count_orders(),
            'customers' => $this->Customer_model->count_customers(),
            'revenue_today' => $this->Order_model->get_today_revenue(),
            'revenue_monthly' => $this->Order_model->get_monthly_revenue(),
            'expenses_today' => $this->Expense_model->get_today_expenses(),
            'tasks_pending' => $this->Task_model->count_by_status('pending')
        );
        echo json_encode($stats);
    }

    /**
     * Search
     */
    public function search() {
        $keyword = $this->input->get('q');
        if (empty($keyword)) {
            echo json_encode(array('error' => 'No search keyword provided'));
            return;
        }

        $results = array(
            'products' => $this->Product_model->search_products($keyword),
            'animals' => $this->Animal_model->search_animals($keyword),
            'customers' => $this->Customer_model->search_customers($keyword)
        );
        echo json_encode($results);
    }

    /**
     * Get notifications
     */
    public function notifications() {
        $this->load->model('Notification_model');
        $user_id = $this->session->userdata('user_id');
        $notifications = $this->Notification_model->get_notifications($user_id, 10);
        $unread_count = $this->Notification_model->count_unread($user_id);
        
        echo json_encode(array(
            'notifications' => $notifications,
            'unread_count' => $unread_count
        ));
    }

    /**
     * Mark notification as read
     */
    public function notification_read($id) {
        $this->load->model('Notification_model');
        if ($this->Notification_model->mark_as_read($id)) {
            echo json_encode(array('success' => true));
        } else {
            echo json_encode(array('error' => 'Failed to mark notification as read'));
        }
    }

    /**
     * Get chart data
     */
    public function chart() {
        $type = $this->input->get('type');
        $days = $this->input->get('days') ?: 7;

        switch ($type) {
            case 'revenue':
                $data = array();
                for ($i = $days - 1; $i >= 0; $i--) {
                    $date = date('Y-m-d', strtotime("-$i days"));
                    $data['labels'][] = date('M d', strtotime($date));
                    $data['revenue'][] = $this->Order_model->get_total_revenue($date . ' 00:00:00', $date);
                }
                echo json_encode($data);
                break;

            case 'animals':
                $data = array(
                    'labels' => array('Goats', 'Sheep'),
                    'data' => array(
                        $this->Animal_model->count_by_type('goat'),
                        $this->Animal_model->count_by_type('sheep')
                    )
                );
                echo json_encode($data);
                break;

            case 'orders':
                $data = array(
                    'labels' => array('Pending', 'Processing', 'Delivered', 'Cancelled'),
                    'data' => array(
                        $this->Order_model->count_by_status('pending'),
                        $this->Order_model->count_by_status('processing'),
                        $this->Order_model->count_by_status('delivered'),
                        $this->Order_model->count_by_status('cancelled')
                    )
                );
                echo json_encode($data);
                break;

            default:
                echo json_encode(array('error' => 'Invalid chart type'));
        }
    }

    /**
     * Get stats (AJAX)
     */
    public function stats() {
        $stats = array(
            'total_products' => $this->Product_model->count_products(),
            'active_products' => $this->Product_model->count_active_products(),
            'total_animals' => $this->Animal_model->count_animals(),
            'active_animals' => count($this->Animal_model->get_active_animals()),
            'total_orders' => $this->Order_model->count_orders(),
            'pending_orders' => $this->Order_model->count_by_status('pending'),
            'total_customers' => $this->Customer_model->count_customers(),
            'total_revenue' => $this->Order_model->get_total_revenue(),
            'today_revenue' => $this->Order_model->get_today_revenue(),
            'monthly_revenue' => $this->Order_model->get_monthly_revenue(),
            'total_expenses' => $this->Expense_model->get_total_expenses(),
            'monthly_expenses' => $this->Expense_model->get_monthly_expenses(),
            'low_stock' => count($this->Product_model->get_low_stock_products()),
            'tasks_pending' => $this->Task_model->count_by_status('pending')
        );
        echo json_encode($stats);
    }
}