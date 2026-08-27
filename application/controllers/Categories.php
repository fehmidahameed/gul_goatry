<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Category_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Category list
     */
    public function index() {
        $data['title'] = 'Categories - GUL GOATRY FARMING';
        $data['page_title'] = 'Categories';
        $data['page_subtitle'] = 'Manage product categories';
        $data['categories'] = $this->Category_model->get_categories_with_count();
        
        $data['content'] = $this->load->view('categories/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add category
     */
    public function add() {
        $data['title'] = 'Add Category - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Category';
        $data['page_subtitle'] = 'Create new product category';

        $this->form_validation->set_rules('category_name', 'Category Name', 'required|is_unique[product_categories.category_name]');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('categories/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $category_data = array(
                'category_name' => $this->input->post('category_name'),
                'description' => $this->input->post('description'),
                'icon' => $this->input->post('icon'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if ($this->Category_model->add_category($category_data)) {
                $this->session->set_flashdata('success', 'Category added successfully!');
                redirect('index.php/categories');
            } else {
                $this->session->set_flashdata('error', 'Failed to add category!');
                redirect('index.php/categories/add');
            }
        }
    }

    /**
     * Edit category
     */
    public function edit($id) {
        $data['title'] = 'Edit Category - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Category';
        $data['page_subtitle'] = 'Update category details';
        $data['category'] = $this->Category_model->get_category($id);

        if (!$data['category']) {
            show_404();
        }

        $this->form_validation->set_rules('category_name', 'Category Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('categories/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $category_data = array(
                'category_name' => $this->input->post('category_name'),
                'description' => $this->input->post('description'),
                'icon' => $this->input->post('icon'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if ($this->Category_model->update_category($id, $category_data)) {
                $this->session->set_flashdata('success', 'Category updated successfully!');
                redirect('index.php/categories');
            } else {
                $this->session->set_flashdata('error', 'Failed to update category!');
                redirect('index.php/categories/edit/' . $id);
            }
        }
    }

    /**
     * Delete category
     */
    public function delete($id) {
        // Check if category has products
        $product_count = $this->Category_model->get_product_count($id);
        if ($product_count > 0) {
            $this->session->set_flashdata('error', 'Cannot delete category with existing products!');
            redirect('index.php/categories');
        }

        if ($this->Category_model->delete_category($id)) {
            $this->session->set_flashdata('success', 'Category deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete category!');
        }
        redirect('index.php/categories');
    }

    /**
     * View category
     */
    public function view($id) {
        $data['title'] = 'Category Details - GUL GOATRY FARMING';
        $data['page_title'] = 'Category Details';
        $data['page_subtitle'] = 'View category information';
        $data['category'] = $this->Category_model->get_category($id);
        $data['products'] = $this->Product_model->get_products_by_category($id);
        
        if (!$data['category']) {
            show_404();
        }

        $data['content'] = $this->load->view('categories/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Toggle category status
     */
    public function toggle_status($id) {
        $category = $this->Category_model->get_category($id);
        if ($category) {
            $new_status = $category->is_active ? 0 : 1;
            $this->Category_model->update_category($id, array('is_active' => $new_status));
            $this->session->set_flashdata('success', 'Category status updated!');
        } else {
            $this->session->set_flashdata('error', 'Category not found!');
        }
        redirect('index.php/categories');
    }
}