<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Supplier_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Supplier list
     */
    public function index() {
        $data['title'] = 'Suppliers - GUL GOATRY FARMING';
        $data['page_title'] = 'Suppliers';
        $data['page_subtitle'] = 'Manage suppliers';
        $data['suppliers'] = $this->Supplier_model->get_all_suppliers();
        $data['supply_types'] = array('feed', 'medicine', 'equipment', 'animals', 'other');
        $data['total_suppliers'] = $this->Supplier_model->count_suppliers();
        $data['active_suppliers'] = $this->Supplier_model->count_active_suppliers();
        
        $data['content'] = $this->load->view('suppliers/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add supplier
     */
    public function add() {
        $data['title'] = 'Add Supplier - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Supplier';
        $data['page_subtitle'] = 'Create new supplier';
        $data['supply_types'] = array('feed', 'medicine', 'equipment', 'animals', 'other');

        $this->form_validation->set_rules('supplier_name', 'Supplier Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('suppliers/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $supplier_data = array(
                'supplier_name' => $this->input->post('supplier_name'),
                'contact_person' => $this->input->post('contact_person'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'supply_type' => $this->input->post('supply_type'),
                'payment_terms' => $this->input->post('payment_terms'),
                'rating' => $this->input->post('rating'),
                'notes' => $this->input->post('notes'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if ($this->Supplier_model->add_supplier($supplier_data)) {
                $this->session->set_flashdata('success', 'Supplier added successfully!');
                redirect('index.php/suppliers');
            } else {
                $this->session->set_flashdata('error', 'Failed to add supplier!');
                redirect('index.php/suppliers/add');
            }
        }
    }

    /**
     * Edit supplier
     */
    public function edit($id) {
        $data['title'] = 'Edit Supplier - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Supplier';
        $data['page_subtitle'] = 'Update supplier details';
        $data['supplier'] = $this->Supplier_model->get_supplier($id);
        $data['supply_types'] = array('feed', 'medicine', 'equipment', 'animals', 'other');

        if (!$data['supplier']) {
            show_404();
        }

        $this->form_validation->set_rules('supplier_name', 'Supplier Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('suppliers/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $supplier_data = array(
                'supplier_name' => $this->input->post('supplier_name'),
                'contact_person' => $this->input->post('contact_person'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'supply_type' => $this->input->post('supply_type'),
                'payment_terms' => $this->input->post('payment_terms'),
                'rating' => $this->input->post('rating'),
                'notes' => $this->input->post('notes'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if ($this->Supplier_model->update_supplier($id, $supplier_data)) {
                $this->session->set_flashdata('success', 'Supplier updated successfully!');
                redirect('index.php/suppliers');
            } else {
                $this->session->set_flashdata('error', 'Failed to update supplier!');
                redirect('index.php/suppliers/edit/' . $id);
            }
        }
    }

    /**
     * Delete supplier
     */
    public function delete($id) {
        if ($this->Supplier_model->delete_supplier($id)) {
            $this->session->set_flashdata('success', 'Supplier deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete supplier!');
        }
        redirect('index.php/suppliers');
    }

    /**
     * View supplier
     */
    public function view($id) {
        $data['title'] = 'Supplier Details - GUL GOATRY FARMING';
        $data['page_title'] = 'Supplier Details';
        $data['page_subtitle'] = 'View supplier information';
        $data['supplier'] = $this->Supplier_model->get_supplier($id);
        
        if (!$data['supplier']) {
            show_404();
        }

        $data['content'] = $this->load->view('suppliers/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Filter by type
     */
    public function type($type) {
        $data['title'] = ucfirst($type) . ' Suppliers - GUL GOATRY FARMING';
        $data['page_title'] = ucfirst($type) . ' Suppliers';
        $data['page_subtitle'] = 'Filtered by supply type';
        $data['suppliers'] = $this->Supplier_model->get_suppliers_by_type($type);
        $data['type'] = $type;
        
        $data['content'] = $this->load->view('suppliers/type', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Search suppliers (AJAX)
     */
    public function search() {
        $keyword = $this->input->get('q');
        $suppliers = $this->Supplier_model->search_suppliers($keyword);
        echo json_encode($suppliers);
    }

    /**
     * Top rated suppliers
     */
    public function top() {
        $data['title'] = 'Top Rated Suppliers - GUL GOATRY FARMING';
        $data['page_title'] = 'Top Rated Suppliers';
        $data['page_subtitle'] = 'Highest rated suppliers';
        $data['suppliers'] = $this->Supplier_model->get_top_rated_suppliers();
        
        $data['content'] = $this->load->view('suppliers/top', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}