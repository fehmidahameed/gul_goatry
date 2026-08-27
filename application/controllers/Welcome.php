<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array(
            'Product_model',
            'Animal_model',
            'Category_model',
            'Order_model',
            'User_model'
        ));
        $this->load->helper(array('url', 'form', 'text'));
        $this->load->library(array('session', 'form_validation'));
    }

    /**
     * Homepage - Front CMS
     */
    public function index() {
        $data['title'] = 'GUL GOATRY FARMING - Premium Goat & Sheep Farm';
        $data['page'] = 'home';
        
        // Get featured products
        $data['featured_products'] = $this->Product_model->get_featured_products(6);
        
        // Get product categories
        $data['categories'] = $this->Category_model->get_active_categories();
        
        // Get animal stats
        $data['total_animals'] = $this->Animal_model->count_animals();
        $data['total_goats'] = $this->Animal_model->count_by_type('goat');
        $data['total_sheep'] = $this->Animal_model->count_by_type('sheep');
        
        // Get latest products
        $data['latest_products'] = $this->Product_model->get_all_products(8);
        
        // Get farm settings
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        $data['currency'] = $this->Settings_model->get_currency();
        
        $this->load->view('front/header', $data);
        $this->load->view('front/home', $data);
        $this->load->view('front/footer', $data);
    }

    /**
     * About Us Page
     */
    public function about() {
        $data['title'] = 'About Us - GUL GOATRY FARMING';
        $data['page'] = 'about';
        
        // Load Settings_model for farm name
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        
        // Debug - check if method is being called
        // echo "About method is working!";
        // exit();
        
        $this->load->view('front/header', $data);
        $this->load->view('front/about', $data);
        $this->load->view('front/footer', $data);
    }

    /**
     * Products Page
     */
    public function products() {
        $data['title'] = 'Our Products - GUL GOATRY FARMING';
        $data['page'] = 'products';
        
        // Get category filter if applied
        $category_id = $this->input->get('category');
        if ($category_id) {
            $data['products'] = $this->Product_model->get_products_by_category($category_id);
            $data['selected_category'] = $this->Category_model->get_category($category_id);
        } else {
            $data['products'] = $this->Product_model->get_active_products();
        }
        
        // Get all categories for filter
        $data['categories'] = $this->Category_model->get_active_categories();
        
        // Load Settings_model for farm settings
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        $data['currency'] = $this->Settings_model->get_currency();
        
        // Debug - check if method is being called
        // echo "Products method is working!";
        // exit();
        
        $this->load->view('front/header', $data);
        $this->load->view('front/products', $data);
        $this->load->view('front/footer', $data);
    }

    /**
     * Product Detail Page
     */
    public function product($id) {
        $data['title'] = 'Product Details - GUL GOATRY FARMING';
        $data['page'] = 'products';
        
        $data['product'] = $this->Product_model->get_product($id);
        if (!$data['product']) {
            show_404();
        }
        
        // Get related products
        $data['related_products'] = $this->Product_model->get_products_by_category(
            $data['product']->category_id
        );
        
        // Load Settings_model for farm settings
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        $data['currency'] = $this->Settings_model->get_currency();
        
        $this->load->view('front/header', $data);
        $this->load->view('front/product_detail', $data);
        $this->load->view('front/footer', $data);
    }

    /**
     * Animals Page
     */
    public function animals() {
        $data['title'] = 'Our Animals - GUL GOATRY FARMING';
        $data['page'] = 'animals';
        
        $type = $this->input->get('type');
        if ($type) {
            $data['animals'] = $this->Animal_model->get_animals_by_type($type);
            $data['selected_type'] = $type;
        } else {
            $data['animals'] = $this->Animal_model->get_active_animals();
        }
        
        $data['total_goats'] = $this->Animal_model->count_by_type('goat');
        $data['total_sheep'] = $this->Animal_model->count_by_type('sheep');
        
        // Load Settings_model for farm name
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        
        $this->load->view('front/header', $data);
        $this->load->view('front/animals', $data);
        $this->load->view('front/footer', $data);
    }

    /**
     * Contact Page
     */
    public function contact() {
        $data['title'] = 'Contact Us - GUL GOATRY FARMING';
        $data['page'] = 'contact';
        
        // Load Settings_model for farm name
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('message', 'Message', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('front/header', $data);
            $this->load->view('front/contact', $data);
            $this->load->view('front/footer', $data);
        } else {
            $this->session->set_flashdata('success', 'Thank you for your message! We will get back to you soon.');
            redirect('welcome/contact');
        }
    }

    /**
     * Logout
     */
    public function logout() {
        $this->session->sess_destroy();
        redirect('welcome');
    }

    /**
     * Search Products
     */
    public function search() {
        $keyword = $this->input->get('q');
        
        if (empty($keyword)) {
            redirect('welcome/products');
        }
        
        $data['title'] = 'Search Results - GUL GOATRY FARMING';
        $data['page'] = 'products';
        $data['products'] = $this->Product_model->search_products($keyword);
        $data['keyword'] = $keyword;
        
        // Load Settings_model for farm name
        $this->load->model('Settings_model');
        $data['farm_name'] = $this->Settings_model->get_farm_name();
        
        $this->load->view('front/header', $data);
        $this->load->view('front/search', $data);
        $this->load->view('front/footer', $data);
    }
}