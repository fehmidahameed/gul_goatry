<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Customer_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Customer list
     */
    public function index() {
        $data['title'] = 'Customers - GUL GOATRY FARMING';
        $data['page_title'] = 'Customers';
        $data['page_subtitle'] = 'Manage all customers';
        $data['customers'] = $this->Customer_model->get_all_customers();
        $data['top_customers'] = $this->Customer_model->get_top_customers(5);
        
        $data['content'] = $this->load->view('customers/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add customer
     */
    public function add() {
        $data['title'] = 'Add Customer - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Customer';
        $data['page_subtitle'] = 'Create new customer';

        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('customers/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $customer_data = array(
                'customer_name' => $this->input->post('customer_name'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address')
            );

            if ($this->Customer_model->add_customer($customer_data)) {
                $this->session->set_flashdata('success', 'Customer added successfully!');
                redirect('index.php/customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to add customer!');
                redirect('index.php/customers/add');
            }
        }
    }

    /**
     * Edit customer
     */
    public function edit($id) {
        $data['title'] = 'Edit Customer - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Customer';
        $data['page_subtitle'] = 'Update customer details';
        $data['customer'] = $this->Customer_model->get_customer($id);

        if (!$data['customer']) {
            show_404();
        }

        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('customers/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $customer_data = array(
                'customer_name' => $this->input->post('customer_name'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address')
            );

            if ($this->Customer_model->update_customer($id, $customer_data)) {
                $this->session->set_flashdata('success', 'Customer updated successfully!');
                redirect('index.php/customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to update customer!');
                redirect('index.php/customers/edit/' . $id);
            }
        }
    }

    /**
     * Delete customer
     */
    public function delete($id) {
        if ($this->Customer_model->delete_customer($id)) {
            $this->session->set_flashdata('success', 'Customer deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete customer!');
        }
        redirect('index.php/customers');
    }

    /**
     * View customer
     */
    public function view($id) {
        $data['title'] = 'Customer Details - GUL GOATRY FARMING';
        $data['page_title'] = 'Customer Details';
        $data['page_subtitle'] = 'View customer information';
        $data['customer'] = $this->Customer_model->get_customer($id);
        
        if (!$data['customer']) {
            show_404();
        }

        $data['content'] = $this->load->view('customers/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Search customers (AJAX)
     */
    public function search() {
        $keyword = $this->input->get('q');
        $customers = $this->Customer_model->search_customers($keyword);
        echo json_encode($customers);
    }

    /**
     * Top customers
     */
    public function top() {
        $data['title'] = 'Top Customers - GUL GOATRY FARMING';
        $data['page_title'] = 'Top Customers';
        $data['page_subtitle'] = 'Highest spending customers';
        $data['customers'] = $this->Customer_model->get_top_customers(20);
        
        $data['content'] = $this->load->view('customers/top', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}