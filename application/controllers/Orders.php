<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Order_model');
        $this->load->model('Product_model');
        $this->load->model('Customer_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Order list
     */
    public function index() {
        $data['title'] = 'Orders - GUL GOATRY FARMING';
        $data['page_title'] = 'Orders';
        $data['page_subtitle'] = 'Manage customer orders';
        $data['orders'] = $this->Order_model->get_all_orders();
        $data['stats'] = array(
            'total' => $this->Order_model->count_orders(),
            'pending' => $this->Order_model->count_by_status('pending'),
            'processing' => $this->Order_model->count_by_status('processing'),
            'delivered' => $this->Order_model->count_by_status('delivered'),
            'cancelled' => $this->Order_model->count_by_status('cancelled')
        );
        
        $data['content'] = $this->load->view('orders/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add order
     */
    public function add() {
        $data['title'] = 'Add Order - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Order';
        $data['page_subtitle'] = 'Create new customer order';
        $data['products'] = $this->Product_model->get_active_products();
        $data['customers'] = $this->Customer_model->get_all_customers();
        $data['order_number'] = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('orders/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $order_data = array(
                'customer_name' => $this->input->post('customer_name'),
                'customer_phone' => $this->input->post('customer_phone'),
                'customer_email' => $this->input->post('customer_email'),
                'customer_address' => $this->input->post('customer_address'),
                'delivery_date' => $this->input->post('delivery_date'),
                'discount' => $this->input->post('discount') ?: 0,
                'tax' => $this->input->post('tax') ?: 0,
                'payment_method' => $this->input->post('payment_method'),
                'payment_status' => $this->input->post('payment_status'),
                'order_status' => $this->input->post('order_status'),
                'notes' => $this->input->post('notes'),
                'created_by' => $this->session->userdata('user_id')
            );

            // Get order items
            $product_ids = $this->input->post('product_id');
            $quantities = $this->input->post('quantity');
            $prices = $this->input->post('price');

            $items = array();
            if ($product_ids) {
                foreach ($product_ids as $key => $product_id) {
                    if (!empty($product_id) && !empty($quantities[$key])) {
                        $items[] = array(
                            'product_id' => $product_id,
                            'quantity' => $quantities[$key],
                            'unit_price' => $prices[$key] ?? 0
                        );
                    }
                }
            }

            if (empty($items)) {
                $this->session->set_flashdata('error', 'Please add at least one product!');
                redirect('index.php/orders/add');
            }

            $order_id = $this->Order_model->add_order($order_data, $items);

            if ($order_id) {
                $this->session->set_flashdata('success', 'Order created successfully!');
                redirect('index.php/orders/view/' . $order_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create order!');
                redirect('index.php/orders/add');
            }
        }
    }

    /**
     * View order
     */
    public function view($id) {
        $data['title'] = 'Order Details - GUL GOATRY FARMING';
        $data['page_title'] = 'Order Details';
        $data['page_subtitle'] = 'View order information';
        $data['order'] = $this->Order_model->get_order_with_items($id);
        
        if (!$data['order']) {
            show_404();
        }

        $data['content'] = $this->load->view('orders/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Edit order
     */
    public function edit($id) {
        $data['title'] = 'Edit Order - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Order';
        $data['page_subtitle'] = 'Update order details';
        $data['order'] = $this->Order_model->get_order($id);
        
        if (!$data['order']) {
            show_404();
        }

        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('orders/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $order_data = array(
                'customer_name' => $this->input->post('customer_name'),
                'customer_phone' => $this->input->post('customer_phone'),
                'customer_email' => $this->input->post('customer_email'),
                'customer_address' => $this->input->post('customer_address'),
                'delivery_date' => $this->input->post('delivery_date'),
                'discount' => $this->input->post('discount') ?: 0,
                'tax' => $this->input->post('tax') ?: 0,
                'payment_method' => $this->input->post('payment_method'),
                'payment_status' => $this->input->post('payment_status'),
                'order_status' => $this->input->post('order_status'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Order_model->update_order($id, $order_data)) {
                $this->session->set_flashdata('success', 'Order updated successfully!');
                redirect('index.php/orders/view/' . $id);
            } else {
                $this->session->set_flashdata('error', 'Failed to update order!');
                redirect('index.php/orders/edit/' . $id);
            }
        }
    }

    /**
     * Delete order
     */
    public function delete($id) {
        if ($this->Order_model->delete_order($id)) {
            $this->session->set_flashdata('success', 'Order deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete order!');
        }
        redirect('index.php/orders');
    }

    /**
     * Update order status
     */
    public function update_status($id, $status) {
        if ($this->Order_model->update_status($id, $status)) {
            $this->session->set_flashdata('success', 'Order status updated!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update status!');
        }
        redirect('index.php/orders/view/' . $id);
    }

    /**
     * Update payment status
     */
    public function update_payment($id, $status) {
        if ($this->Order_model->update_payment($id, $status)) {
            $this->session->set_flashdata('success', 'Payment status updated!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update payment status!');
        }
        redirect('index.php/orders/view/' . $id);
    }

    /**
     * Invoice
     */
    public function invoice($id) {
        $data['title'] = 'Invoice - GUL GOATRY FARMING';
        $data['order'] = $this->Order_model->get_order_with_items($id);
        
        if (!$data['order']) {
            show_404();
        }

        $this->load->view('orders/invoice', $data);
    }

    /**
     * Pending orders
     */
    public function pending() {
        $data['title'] = 'Pending Orders - GUL GOATRY FARMING';
        $data['page_title'] = 'Pending Orders';
        $data['page_subtitle'] = 'Orders awaiting processing';
        $data['orders'] = $this->Order_model->get_pending_orders();
        
        $data['content'] = $this->load->view('orders/pending', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Today's orders
     */
    public function today() {
        $data['title'] = "Today's Orders - GUL GOATRY FARMING";
        $data['page_title'] = "Today's Orders";
        $data['page_subtitle'] = date('F d, Y');
        $data['orders'] = $this->Order_model->get_orders_by_date_range(date('Y-m-d 00:00:00'), date('Y-m-d'));
        
        $data['content'] = $this->load->view('orders/today', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}