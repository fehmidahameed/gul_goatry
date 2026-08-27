<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expenses extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Expense_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Expense list
     */
    public function index() {
        $data['title'] = 'Expenses - GUL GOATRY FARMING';
        $data['page_title'] = 'Expenses';
        $data['page_subtitle'] = 'Manage farm expenses';
        $data['expenses'] = $this->Expense_model->get_all_expenses();
        $data['categories'] = $this->Expense_model->get_expense_categories();
        $data['total_expenses'] = $this->Expense_model->get_total_expenses();
        $data['monthly_expenses'] = $this->Expense_model->get_monthly_expenses();
        $data['category_totals'] = $this->Expense_model->get_expenses_by_category_totals();
        
        $data['content'] = $this->load->view('expenses/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add expense
     */
    public function add() {
        $data['title'] = 'Add Expense - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Expense';
        $data['page_subtitle'] = 'Record new expense';
        $data['categories'] = $this->Expense_model->get_expense_categories();

        $this->form_validation->set_rules('expense_category', 'Category', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric');
        $this->form_validation->set_rules('expense_date', 'Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('expenses/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $expense_data = array(
                'expense_category' => $this->input->post('expense_category'),
                'description' => $this->input->post('description'),
                'amount' => $this->input->post('amount'),
                'expense_date' => $this->input->post('expense_date'),
                'payment_method' => $this->input->post('payment_method'),
                'receipt_number' => $this->input->post('receipt_number'),
                'vendor' => $this->input->post('vendor'),
                'notes' => $this->input->post('notes'),
                'recorded_by' => $this->session->userdata('user_id')
            );

            if ($this->Expense_model->add_expense($expense_data)) {
                $this->session->set_flashdata('success', 'Expense added successfully!');
                redirect('index.php/expenses');
            } else {
                $this->session->set_flashdata('error', 'Failed to add expense!');
                redirect('index.php/expenses/add');
            }
        }
    }

    /**
     * Edit expense
     */
    public function edit($id) {
        $data['title'] = 'Edit Expense - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Expense';
        $data['page_subtitle'] = 'Update expense details';
        $data['expense'] = $this->Expense_model->get_expense($id);
        $data['categories'] = $this->Expense_model->get_expense_categories();

        if (!$data['expense']) {
            show_404();
        }

        $this->form_validation->set_rules('expense_category', 'Category', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('expenses/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $expense_data = array(
                'expense_category' => $this->input->post('expense_category'),
                'description' => $this->input->post('description'),
                'amount' => $this->input->post('amount'),
                'expense_date' => $this->input->post('expense_date'),
                'payment_method' => $this->input->post('payment_method'),
                'receipt_number' => $this->input->post('receipt_number'),
                'vendor' => $this->input->post('vendor'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Expense_model->update_expense($id, $expense_data)) {
                $this->session->set_flashdata('success', 'Expense updated successfully!');
                redirect('index.php/expenses');
            } else {
                $this->session->set_flashdata('error', 'Failed to update expense!');
                redirect('index.php/expenses/edit/' . $id);
            }
        }
    }

    /**
     * Delete expense
     */
    public function delete($id) {
        if ($this->Expense_model->delete_expense($id)) {
            $this->session->set_flashdata('success', 'Expense deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete expense!');
        }
        redirect('index.php/expenses');
    }

    /**
     * Expense report
     */
    public function report() {
        $data['title'] = 'Expense Report - GUL GOATRY FARMING';
        $data['page_title'] = 'Expense Report';
        $data['page_subtitle'] = 'View expense analytics';
        $data['categories'] = $this->Expense_model->get_expense_categories();
        $data['category_totals'] = $this->Expense_model->get_expenses_by_category_totals();
        $data['total'] = $this->Expense_model->get_total_expenses();
        $data['monthly'] = $this->Expense_model->get_monthly_expenses();
        $data['last_30_days'] = $this->Expense_model->get_last_30_days_expenses();
        
        $data['content'] = $this->load->view('expenses/report', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Filter by category
     */
    public function category($category) {
        $data['title'] = ucfirst($category) . ' Expenses - GUL GOATRY FARMING';
        $data['page_title'] = ucfirst($category) . ' Expenses';
        $data['page_subtitle'] = 'Filtered by category';
        $data['expenses'] = $this->Expense_model->get_expenses_by_category($category);
        $data['category'] = $category;
        
        $data['content'] = $this->load->view('expenses/category', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Monthly expenses
     */
    public function monthly() {
        $data['title'] = 'Monthly Expenses - GUL GOATRY FARMING';
        $data['page_title'] = 'Monthly Expenses';
        $data['page_subtitle'] = date('F Y');
        $data['expenses'] = $this->Expense_model->get_monthly_expenses();
        
        $data['content'] = $this->load->view('expenses/monthly', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}