<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Authentication Check
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load Models
        $this->load->model('Product_model');
        $this->load->model('Category_model');
        $this->load->model('Inventory_model');
        $this->load->model('Activity_model');
        
        // Load Libraries
        $this->load->library('form_validation');
        $this->load->library('pagination');
        $this->load->library('upload');
        $this->load->library('image_lib');
        
        // Load Helpers
        $this->load->helper(array('form', 'url', 'text', 'html', 'download'));
        
        // Load Database
        $this->load->database();
    }

    // ============================================================
    // INDEX - Product Listing
    // ============================================================
    public function index() {
        $category_id = $this->input->get('category_id');
        $search = $this->input->get('search');
        $status = $this->input->get('status');
        $sort = $this->input->get('sort') ?: 'id_desc';
        $per_page = $this->input->get('per_page') ?: 20;
        $page = $this->input->get('page') ?: 0;
        
        $filters = array();
        if ($category_id) $filters['category_id'] = $category_id;
        if ($status !== '' && $status !== null) $filters['is_active'] = $status;
        if ($search) $filters['search'] = $search;
        
        $config = array();
        $config['base_url'] = base_url('index.php/products');
        $config['total_rows'] = $this->Product_model->count_filtered_products($filters);
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        
        $config['full_tag_open'] = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($config);
        
        $products = $this->Product_model->get_filtered_products($filters, $per_page, $page, $sort);
        $categories = $this->Category_model->get_active_categories();
        
        $stats = array(
            'total' => $this->Product_model->count_products(),
            'active' => $this->Product_model->count_active_products(),
            'inactive' => $this->Product_model->count_inactive_products(),
            'low_stock' => $this->Product_model->count_low_stock_products(),
            'out_of_stock' => $this->Product_model->count_out_of_stock_products(),
            'total_value' => $this->Product_model->get_total_stock_value()
        );
        
        $low_stock_products = $this->Product_model->get_low_stock_products();
        $low_stock_count = count($low_stock_products);
        
        $data = array(
            'title' => 'Products - GUL GOATRY FARMING',
            'page_title' => 'Product Management',
            'page_subtitle' => 'Manage all products in your inventory',
            'products' => $products,
            'categories' => $categories,
            'stats' => $stats,
            'low_stock_products' => $low_stock_products,
            'low_stock_count' => $low_stock_count,
            'filters' => $filters,
            'current_category' => $category_id,
            'current_status' => $status,
            'current_search' => $search,
            'current_sort' => $sort,
            'per_page' => $per_page,
            'pagination' => $this->pagination->create_links(),
            'content' => ''
        );
        
        $data['content'] = $this->load->view('products/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // ADD PRODUCT
    // ============================================================
    public function add() {
        $data = array(
            'title' => 'Add Product - GUL GOATRY FARMING',
            'page_title' => 'Add New Product',
            'page_subtitle' => 'Create a new product in the system',
            'categories' => $this->Category_model->get_active_categories(),
            'units' => array('liter', 'kg', 'piece', 'gram', 'dozen', 'bundle'),
            'content' => ''
        );
        
        // Validation Rules - Only required fields
        $this->form_validation->set_rules('product_name', 'Product Name', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('price_per_unit', 'Price', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('stock_quantity', 'Stock Quantity', 'numeric');
        $this->form_validation->set_rules('sku', 'SKU', 'trim|is_unique[products.sku]');
        $this->form_validation->set_rules('unit', 'Unit', 'required|in_list[liter,kg,piece,gram,dozen,bundle]');
        
        // Custom Error Messages
        $this->form_validation->set_message('required', 'The {field} field is required.');
        $this->form_validation->set_message('numeric', 'The {field} must be a number.');
        $this->form_validation->set_message('greater_than', 'The {field} must be greater than 0.');
        $this->form_validation->set_message('is_unique', 'This {field} already exists.');
        $this->form_validation->set_message('in_list', 'The {field} must be one of: {param}.');
        $this->form_validation->set_message('max_length', 'The {field} cannot exceed {param} characters.');
        $this->form_validation->set_message('integer', 'The {field} must be a valid integer.');
        
        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('products/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $product_data = array(
                'product_name' => $this->input->post('product_name', TRUE),
                'category_id' => $this->input->post('category_id'),
                'description' => $this->input->post('description', TRUE),
                'sku' => $this->input->post('sku') ?: $this->generate_sku(),
                'unit' => $this->input->post('unit'),
                'price_per_unit' => $this->input->post('price_per_unit'),
                'wholesale_price' => $this->input->post('wholesale_price') ?: 0,
                'cost_price' => $this->input->post('cost_price') ?: 0,
                'stock_quantity' => $this->input->post('stock_quantity') ?: 0,
                'min_stock_level' => $this->input->post('min_stock_level') ?: 0,
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'is_featured' => $this->input->post('is_featured') ? 1 : 0,
                'seasonal' => $this->input->post('seasonal', TRUE),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            $this->db->trans_start();
            
            $product_id = $this->Product_model->add_product($product_data);
            
            if ($product_id) {
                // Handle image upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && $_FILES['image']['size'] > 0) {
                    $upload_result = $this->handle_image_upload('image', $product_id);
                    if ($upload_result['status'] === 'success') {
                        $image_path = str_replace('products/', '', $upload_result['image_path']);
                        $this->Product_model->update_product($product_id, array('image' => $image_path));
                        $this->session->set_flashdata('success', 'Product added successfully with image!');
                    } else {
                        $this->session->set_flashdata('warning', 'Product added but image upload failed: ' . $upload_result['error']);
                    }
                } else {
                    $this->session->set_flashdata('success', 'Product added successfully!');
                }
                
                $this->log_activity('Product Added', "Added product: {$product_data['product_name']} (ID: {$product_id})");
                
                $this->db->trans_complete();
                
                if ($this->db->trans_status() === FALSE) {
                    $this->session->set_flashdata('error', 'Failed to add product! Please try again.');
                    redirect('products/add');
                }
                
                redirect('products');
            } else {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Failed to add product!');
                redirect('products/add');
            }
        }
    }

    // ============================================================
    // EDIT PRODUCT - COMPLETE FIXED VERSION
    // ============================================================
    public function edit($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            show_404();
        }
        
        $data = array(
            'title' => 'Edit Product - GUL GOATRY FARMING',
            'page_title' => 'Edit Product',
            'page_subtitle' => 'Update product information',
            'product' => $product,
            'categories' => $this->Category_model->get_active_categories(),
            'units' => array('liter', 'kg', 'piece', 'gram', 'dozen', 'bundle'),
            'image_url' => $this->Product_model->get_product_image_url($product),
            'default_image' => base_url('assets/images/face2.jpg'),
            'content' => ''
        );
        
        // Validation Rules - Only required fields
        $this->form_validation->set_rules('product_name', 'Product Name', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('price_per_unit', 'Price', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('unit', 'Unit', 'required|in_list[liter,kg,piece,gram,dozen,bundle]');
        
        // Custom Error Messages
        $this->form_validation->set_message('required', 'The {field} field is required.');
        $this->form_validation->set_message('numeric', 'The {field} must be a number.');
        $this->form_validation->set_message('greater_than', 'The {field} must be greater than 0.');
        $this->form_validation->set_message('in_list', 'The {field} must be one of: {param}.');
        $this->form_validation->set_message('max_length', 'The {field} cannot exceed {param} characters.');
        $this->form_validation->set_message('integer', 'The {field} must be a valid integer.');
        
        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('products/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $product_data = array(
                'product_name' => $this->input->post('product_name', TRUE),
                'category_id' => $this->input->post('category_id'),
                'description' => $this->input->post('description', TRUE),
                'unit' => $this->input->post('unit'),
                'price_per_unit' => $this->input->post('price_per_unit'),
                'wholesale_price' => $this->input->post('wholesale_price') ?: 0,
                'cost_price' => $this->input->post('cost_price') ?: 0,
                'min_stock_level' => $this->input->post('min_stock_level') ?: 0,
                'is_active' => $this->input->post('is_active') ? 1 : 0,
                'is_featured' => $this->input->post('is_featured') ? 1 : 0,
                'seasonal' => $this->input->post('seasonal', TRUE),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Handle image removal
            $remove_image = $this->input->post('remove_image');
            if ($remove_image == '1') {
                if (!empty($product->image)) {
                    $this->Product_model->delete_product_image($product->image);
                    $product_data['image'] = NULL;
                }
            }
            
            // Handle image upload
            $image_uploaded = false;
            $upload_error = '';
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && $_FILES['image']['size'] > 0) {
                if (!empty($product->image)) {
                    $this->Product_model->delete_product_image($product->image);
                }
                
                $upload_result = $this->handle_image_upload('image', $id);
                
                if ($upload_result['status'] === 'success') {
                    $image_path = str_replace('products/', '', $upload_result['image_path']);
                    $product_data['image'] = $image_path;
                    $image_uploaded = true;
                } else {
                    $upload_error = $upload_result['error'] ?? 'Unknown error';
                }
            }
            
            $this->db->trans_start();
            
            $update_result = $this->Product_model->update_product($id, $product_data);
            
            if ($update_result) {
                $this->log_activity('Product Updated', "Updated product: {$product_data['product_name']} (ID: {$id})");
                
                $this->db->trans_complete();
                
                if ($this->db->trans_status() === FALSE) {
                    $this->session->set_flashdata('error', 'Failed to update product! Please try again.');
                    redirect('products/edit/' . $id);
                }
                
                // Set success messages
                if ($image_uploaded) {
                    $this->session->set_flashdata('success', 'Product updated successfully with new image!');
                } elseif ($remove_image == '1') {
                    $this->session->set_flashdata('success', 'Product updated successfully! Image removed.');
                } elseif (!empty($upload_error)) {
                    $this->session->set_flashdata('warning', 'Product updated but image upload failed: ' . $upload_error);
                } else {
                    $this->session->set_flashdata('success', 'Product updated successfully!');
                }
                
                // ✅ FIXED: Redirect to products list without double index.php
                redirect('products');
            } else {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Failed to update product!');
                redirect('products/edit/' . $id);
            }
        }
    }

    // ============================================================
    // VIEW PRODUCT
    // ============================================================
    public function view($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            show_404();
        }
        
        $data = array(
            'title' => $product->product_name . ' - GUL GOATRY FARMING',
            'page_title' => 'Product Details',
            'page_subtitle' => 'Complete product information',
            'product' => $product,
            'image_url' => $this->Product_model->get_product_image_url($product),
            'default_image' => base_url('assets/images/face2.jpg'),
            'content' => ''
        );
        
        $this->log_activity('Product Viewed', "Viewed product: {$product->product_name} (ID: {$id})");
        
        $data['content'] = $this->load->view('products/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // DELETE PRODUCT
    // ============================================================
    public function delete($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products');
        }
        
        $has_orders = $this->Product_model->product_has_orders($id);
        if ($has_orders) {
            $this->session->set_flashdata('error', 'Cannot delete product with existing orders! You can deactivate it instead.');
            redirect('products');
        }
        
        $this->db->trans_start();
        
        if (!empty($product->image)) {
            $this->Product_model->delete_product_image($product->image);
        }
        
        $result = $this->Product_model->delete_product($id);
        
        if ($result) {
            $this->log_activity('Product Deleted', "Deleted product: {$product->product_name} (ID: {$id})");
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Failed to delete product!');
                redirect('products');
            }
            
            $this->session->set_flashdata('success', 'Product deleted successfully!');
        } else {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Failed to delete product!');
        }
        
        redirect('products');
    }

    // ============================================================
    // DELETE IMAGE
    // ============================================================
    public function delete_image($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products');
        }
        
        if (!empty($product->image)) {
            $result = $this->Product_model->delete_product_image($product->image);
            if ($result) {
                $this->Product_model->update_product($id, array('image' => NULL));
                $this->log_activity('Image Deleted', "Deleted image for product: {$product->product_name}");
                $this->session->set_flashdata('success', 'Product image deleted successfully!');
            } else {
                $this->session->set_flashdata('warning', 'Image file not found, but database entry removed.');
                $this->Product_model->update_product($id, array('image' => NULL));
            }
        } else {
            $this->session->set_flashdata('warning', 'No image to delete!');
        }
        
        redirect('products/edit/' . $id);
    }

    // ============================================================
    // TOGGLE STATUS
    // ============================================================
    public function toggle_status($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products');
        }
        
        $new_status = $product->is_active ? 0 : 1;
        $result = $this->Product_model->update_status($id, $new_status);
        
        if ($result) {
            $status_text = $new_status ? 'activated' : 'deactivated';
            $this->log_activity('Status Toggled', "Product {$product->product_name} {$status_text}");
            $this->session->set_flashdata('success', "Product {$status_text} successfully!");
        } else {
            $this->session->set_flashdata('error', 'Failed to update product status!');
        }
        
        redirect('products');
    }

    // ============================================================
    // TOGGLE FEATURED
    // ============================================================
    public function toggle_featured($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products');
        }
        
        $new_status = $product->is_featured ? 0 : 1;
        $result = $this->Product_model->update_featured($id, $new_status);
        
        if ($result) {
            $status_text = $new_status ? 'marked as featured' : 'removed from featured';
            $this->log_activity('Featured Toggled', "Product {$product->product_name} {$status_text}");
            $this->session->set_flashdata('success', "Product {$status_text} successfully!");
        } else {
            $this->session->set_flashdata('error', 'Failed to update featured status!');
        }
        
        redirect('products');
    }

    // ============================================================
    // STOCK MANAGEMENT
    // ============================================================
    public function stock() {
        $data = array(
            'title' => 'Stock Management - GUL GOATRY FARMING',
            'page_title' => 'Stock Management',
            'page_subtitle' => 'Manage product inventory levels',
            'products' => $this->Product_model->get_all_products(),
            'low_stock' => $this->Product_model->get_low_stock_products(),
            'out_of_stock' => $this->Product_model->get_out_of_stock_products(),
            'categories' => $this->Category_model->get_active_categories(),
            'content' => ''
        );
        
        $data['content'] = $this->load->view('products/stock', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // UPDATE STOCK
    // ============================================================
    public function update_stock() {
        $is_ajax = $this->input->is_ajax_request();
        
        $product_id = $this->input->post('product_id');
        $quantity = $this->input->post('quantity');
        $type = $this->input->post('type');
        $note = $this->input->post('note') ?: 'Stock adjustment';
        $reason = $this->input->post('reason') ?: 'Manual adjustment';
        
        if (!$product_id || !$quantity) {
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => 'Invalid request!'));
                return;
            }
            $this->session->set_flashdata('error', 'Invalid stock update request!');
            redirect('products/stock');
        }
        
        $product = $this->Product_model->get_product($product_id);
        if (!$product) {
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => 'Product not found!'));
                return;
            }
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products/stock');
        }
        
        $old_quantity = $product->stock_quantity;
        
        switch ($type) {
            case 'add':
                $new_quantity = $old_quantity + $quantity;
                $movement_type = 'in';
                $note = "Stock added: +{$quantity} units. Reason: {$reason}";
                break;
            case 'remove':
                if ($old_quantity < $quantity) {
                    if ($is_ajax) {
                        echo json_encode(array('status' => 'error', 'message' => 'Insufficient stock! Available: ' . $old_quantity));
                        return;
                    }
                    $this->session->set_flashdata('error', 'Insufficient stock! Available: ' . $old_quantity);
                    redirect('products/stock');
                }
                $new_quantity = $old_quantity - $quantity;
                $movement_type = 'out';
                $note = "Stock removed: -{$quantity} units. Reason: {$reason}";
                break;
            case 'set':
                $new_quantity = $quantity;
                $movement_type = 'adjustment';
                $note = "Stock adjusted from {$old_quantity} to {$new_quantity}. Reason: {$reason}";
                break;
            default:
                if ($is_ajax) {
                    echo json_encode(array('status' => 'error', 'message' => 'Invalid operation type!'));
                    return;
                }
                $this->session->set_flashdata('error', 'Invalid operation!');
                redirect('products/stock');
        }
        
        $this->db->trans_start();
        
        $update_data = array('stock_quantity' => $new_quantity);
        $this->Product_model->update_product($product_id, $update_data);
        
        $movement_data = array(
            'product_id' => $product_id,
            'movement_type' => $movement_type,
            'quantity' => abs($quantity) ?: abs($new_quantity - $old_quantity),
            'previous_quantity' => $old_quantity,
            'new_quantity' => $new_quantity,
            'reference_type' => 'manual',
            'notes' => $note,
            'created_by' => $this->session->userdata('user_id'),
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->Inventory_model->add_movement($movement_data);
        
        $this->log_activity('Stock Updated', "Updated stock for {$product->product_name}: {$old_quantity} → {$new_quantity}");
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => 'Failed to update stock!'));
                return;
            }
            $this->session->set_flashdata('error', 'Failed to update stock!');
            redirect('products/stock');
        }
        
        if ($is_ajax) {
            echo json_encode(array(
                'status' => 'success', 
                'message' => "Stock updated successfully! New stock: {$new_quantity}",
                'new_quantity' => $new_quantity,
                'old_quantity' => $old_quantity
            ));
            return;
        }
        
        $this->session->set_flashdata('success', "Stock updated successfully! New stock: {$new_quantity}");
        redirect('products/stock');
    }

    // ============================================================
    // LOW STOCK PRODUCTS
    // ============================================================
    public function low_stock() {
        $data = array(
            'title' => 'Low Stock Products - GUL GOATRY FARMING',
            'page_title' => 'Low Stock Products',
            'page_subtitle' => 'Products that need to be reordered',
            'products' => $this->Product_model->get_low_stock_products(),
            'content' => ''
        );
        
        $data['content'] = $this->load->view('products/low_stock', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // OUT OF STOCK PRODUCTS
    // ============================================================
    public function out_of_stock() {
        $data = array(
            'title' => 'Out of Stock - GUL GOATRY FARMING',
            'page_title' => 'Out of Stock Products',
            'page_subtitle' => 'Products currently unavailable',
            'products' => $this->Product_model->get_out_of_stock_products(),
            'content' => ''
        );
        
        $data['content'] = $this->load->view('products/out_of_stock', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // SEARCH PRODUCTS
    // ============================================================
    public function search() {
        $keyword = $this->input->get('q') ?: $this->input->post('q');
        
        if (empty($keyword)) {
            redirect('products');
        }
        
        $products = $this->Product_model->search_products($keyword);
        
        $data = array(
            'title' => 'Search Results - GUL GOATRY FARMING',
            'page_title' => 'Search Results',
            'page_subtitle' => 'Products matching "' . htmlspecialchars($keyword) . '"',
            'products' => $products,
            'keyword' => $keyword,
            'categories' => $this->Category_model->get_active_categories(),
            'content' => ''
        );
        
        $data['content'] = $this->load->view('products/search', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // CATEGORY FILTER
    // ============================================================
    public function category($category_id) {
        $category = $this->Category_model->get_category($category_id);
        
        if (!$category) {
            show_404();
        }
        
        $products = $this->Product_model->get_products_by_category($category_id);
        
        $data = array(
            'title' => $category->category_name . ' - GUL GOATRY FARMING',
            'page_title' => $category->category_name,
            'page_subtitle' => 'Products in this category',
            'products' => $products,
            'category' => $category,
            'categories' => $this->Category_model->get_active_categories(),
            'content' => ''
        );
        
        $data['content'] = $this->load->view('products/category', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    // ============================================================
    // EXPORT PRODUCTS
    // ============================================================
    public function export() {
        $products = $this->Product_model->get_all_products();
        
        $filename = 'products_export_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, array(
            'ID', 'Product Name', 'Category', 'SKU', 'Unit', 'Price (PKR)',
            'Wholesale Price (PKR)', 'Cost Price (PKR)', 'Stock', 'Min Stock',
            'Status', 'Featured', 'Seasonal', 'Created At'
        ));
        
        foreach ($products as $product) {
            fputcsv($output, array(
                $product->id,
                $product->product_name,
                $product->category_name ?? 'N/A',
                $product->sku ?? '',
                $product->unit ?? '',
                $product->price_per_unit,
                $product->wholesale_price,
                $product->cost_price,
                $product->stock_quantity,
                $product->min_stock_level,
                $product->is_active ? 'Active' : 'Inactive',
                $product->is_featured ? 'Yes' : 'No',
                $product->seasonal ?? '',
                $product->created_at ?? ''
            ));
        }
        
        fclose($output);
        exit;
    }

    // ============================================================
    // DUPLICATE PRODUCT
    // ============================================================
    public function duplicate($id) {
        $product = $this->Product_model->get_product($id);
        
        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products');
        }
        
        $product_data = array(
            'product_name' => $product->product_name . ' (Copy)',
            'category_id' => $product->category_id,
            'description' => $product->description,
            'sku' => $this->generate_sku(),
            'unit' => $product->unit,
            'price_per_unit' => $product->price_per_unit,
            'wholesale_price' => $product->wholesale_price,
            'cost_price' => $product->cost_price,
            'stock_quantity' => 0,
            'min_stock_level' => $product->min_stock_level,
            'is_active' => 0,
            'is_featured' => 0,
            'seasonal' => $product->seasonal,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        $new_id = $this->Product_model->add_product($product_data);
        
        if ($new_id) {
            if (!empty($product->image)) {
                $source = FCPATH . 'uploads/' . $product->image;
                if (file_exists($source)) {
                    $extension = pathinfo($source, PATHINFO_EXTENSION);
                    $new_filename = 'product_' . $new_id . '_' . time() . '.' . $extension;
                    $destination = FCPATH . 'uploads/products/' . $new_filename;
                    
                    if (copy($source, $destination)) {
                        $this->Product_model->update_product($new_id, array(
                            'image' => 'products/' . $new_filename
                        ));
                    }
                }
            }
            
            $this->log_activity('Product Duplicated', "Duplicated product: {$product->product_name} → {$product_data['product_name']}");
            $this->session->set_flashdata('success', 'Product duplicated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to duplicate product!');
        }
        
        redirect('products/edit/' . $new_id);
    }

    // ============================================================
    // BULK DELETE
    // ============================================================
    public function bulk_delete() {
        $product_ids = $this->input->post('product_ids');
        
        if (empty($product_ids) || !is_array($product_ids)) {
            $this->session->set_flashdata('error', 'No products selected for deletion!');
            redirect('products');
        }
        
        $deleted = 0;
        $errors = 0;
        
        foreach ($product_ids as $id) {
            if ($this->Product_model->product_has_orders($id)) {
                $errors++;
                continue;
            }
            
            $product = $this->Product_model->get_product($id);
            if ($product) {
                if ($this->Product_model->delete_product($id)) {
                    $deleted++;
                } else {
                    $errors++;
                }
            }
        }
        
        $message = "{$deleted} products deleted successfully!";
        if ($errors > 0) {
            $message .= " {$errors} products failed to delete (may have existing orders).";
        }
        
        $this->session->set_flashdata('success', $message);
        redirect('products');
    }

    // ============================================================
    // BULK STATUS UPDATE
    // ============================================================
    public function bulk_status() {
        $product_ids = $this->input->post('product_ids');
        $status = $this->input->post('status');
        
        if (empty($product_ids) || !is_array($product_ids) || !in_array($status, array('active', 'inactive'))) {
            $this->session->set_flashdata('error', 'Invalid request!');
            redirect('products');
        }
        
        $status_value = ($status === 'active') ? 1 : 0;
        $updated = 0;
        
        foreach ($product_ids as $id) {
            if ($this->Product_model->update_status($id, $status_value)) {
                $updated++;
            }
        }
        
        $this->session->set_flashdata('success', "{$updated} products updated to {$status}!");
        redirect('products');
    }

    // ============================================================
    // PRIVATE HELPER METHODS
    // ============================================================

    /**
     * Generate unique SKU
     */
    private function generate_sku() {
        $prefix = 'GUL';
        $random = strtoupper(substr(md5(uniqid()), 0, 8));
        $sku = $prefix . '-' . $random;
        
        while ($this->Product_model->get_product_by_sku($sku)) {
            $random = strtoupper(substr(md5(uniqid()), 0, 8));
            $sku = $prefix . '-' . $random;
        }
        
        return $sku;
    }

    /**
     * Handle image upload
     */
    private function handle_image_upload($field_name, $product_id) {
        // Check if file was uploaded
        if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] != 0) {
            $error_messages = array(
                1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
                2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive in the HTML form',
                3 => 'The uploaded file was only partially uploaded',
                4 => 'No file was uploaded',
                6 => 'Missing a temporary folder',
                7 => 'Failed to write file to disk',
                8 => 'A PHP extension stopped the file upload'
            );
            $error_code = $_FILES[$field_name]['error'] ?? 4;
            $error_msg = $error_messages[$error_code] ?? 'Unknown upload error';
            return array('status' => 'error', 'error' => $error_msg);
        }
        
        // Check upload directory
        $upload_path = FCPATH . 'uploads/products/';
        
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0777, TRUE)) {
                return array(
                    'status' => 'error',
                    'error' => 'Failed to create upload directory. Please check permissions.'
                );
            }
        }
        
        if (!is_writable($upload_path)) {
            return array(
                'status' => 'error',
                'error' => 'Upload directory is not writable. Please set permissions to 755 or 777.'
            );
        }
        
        // Configure upload
        $config = array(
            'upload_path' => $upload_path,
            'allowed_types' => 'gif|jpg|jpeg|png|webp',
            'max_size' => 2048,
            'max_width' => 2000,
            'max_height' => 2000,
            'encrypt_name' => TRUE,
            'file_name' => 'product_' . $product_id . '_' . time()
        );
        
        $this->upload->initialize($config);
        
        // Attempt upload
        if (!$this->upload->do_upload($field_name)) {
            return array(
                'status' => 'error',
                'error' => $this->upload->display_errors('', '')
            );
        }
        
        // Upload successful
        $upload_data = $this->upload->data();
        
        // Create thumbnail
        $this->create_thumbnail($upload_data['full_path'], $upload_data['file_name']);
        
        return array(
            'status' => 'success',
            'image_path' => 'products/' . $upload_data['file_name'],
            'file_name' => $upload_data['file_name'],
            'upload_data' => $upload_data
        );
    }

    /**
     * Create thumbnail image
     */
    private function create_thumbnail($image_path, $filename) {
        $thumb_path = FCPATH . 'uploads/products/thumbnails/';
        if (!is_dir($thumb_path)) {
            mkdir($thumb_path, 0777, TRUE);
        }
        
        $config = array(
            'source_image' => $image_path,
            'new_image' => $thumb_path . $filename,
            'maintain_ratio' => TRUE,
            'width' => 300,
            'height' => 300
        );
        
        $this->image_lib->initialize($config);
        if (!$this->image_lib->resize()) {
            log_message('error', 'Thumbnail creation failed: ' . $this->image_lib->display_errors());
        }
        $this->image_lib->clear();
    }

    /**
     * Log activity
     */
    private function log_activity($action, $description) {
        if (isset($this->Activity_model)) {
            $log_data = array(
                'user_id' => $this->session->userdata('user_id') ?: 0,
                'action' => $action,
                'description' => $description,
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->Activity_model->add_log($log_data);
        }
    }
}