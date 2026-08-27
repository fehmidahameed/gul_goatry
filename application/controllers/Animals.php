<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Animals extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Animal_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Animal list
     */
    public function index() {
        $data['title'] = 'Animals - GUL GOATRY FARMING';
        $data['page_title'] = 'Animals';
        $data['page_subtitle'] = 'Manage your livestock';
        $data['animals'] = $this->Animal_model->get_all_animals();
        $data['stats'] = array(
            'total' => $this->Animal_model->count_animals(),
            'goats' => $this->Animal_model->count_by_type('goat'),
            'sheep' => $this->Animal_model->count_by_type('sheep'),
            'active' => $this->Animal_model->count_by_status('active'),
            'pregnant' => $this->Animal_model->count_by_status('pregnant'),
            'lactating' => $this->Animal_model->count_by_status('lactating')
        );
        
        $data['content'] = $this->load->view('animals/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add animal
     */
    public function add() {
        $data['title'] = 'Add Animal - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Animal';
        $data['page_subtitle'] = 'Register new animal';
        $data['breeding_females'] = $this->Animal_model->get_breeding_females();
        $data['breeding_males'] = $this->Animal_model->get_breeding_males();

        $this->form_validation->set_rules('tag_number', 'Tag Number', 'required|is_unique[animals.tag_number]');
        $this->form_validation->set_rules('type', 'Type', 'required');
        $this->form_validation->set_rules('gender', 'Gender', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('animals/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $animal_data = array(
                'tag_number' => $this->input->post('tag_number'),
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'breed' => $this->input->post('breed'),
                'gender' => $this->input->post('gender'),
                'birth_date' => $this->input->post('birth_date'),
                'color' => $this->input->post('color'),
                'weight_kg' => $this->input->post('weight_kg'),
                'status' => $this->input->post('status'),
                'purchase_price' => $this->input->post('purchase_price'),
                'purchase_date' => $this->input->post('purchase_date'),
                'mother_id' => $this->input->post('mother_id'),
                'father_id' => $this->input->post('father_id'),
                'health_status' => $this->input->post('health_status'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Animal_model->add_animal($animal_data)) {
                $this->session->set_flashdata('success', 'Animal added successfully!');
                redirect('index.php/animals');
            } else {
                $this->session->set_flashdata('error', 'Failed to add animal!');
                redirect('index.php/animals/add');
            }
        }
    }

    /**
     * Edit animal
     */
    public function edit($id) {
        $data['title'] = 'Edit Animal - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Animal';
        $data['page_subtitle'] = 'Update animal details';
        $data['animal'] = $this->Animal_model->get_animal($id);
        $data['breeding_females'] = $this->Animal_model->get_breeding_females();
        $data['breeding_males'] = $this->Animal_model->get_breeding_males();

        if (!$data['animal']) {
            show_404();
        }

        $this->form_validation->set_rules('tag_number', 'Tag Number', 'required');
        $this->form_validation->set_rules('type', 'Type', 'required');
        $this->form_validation->set_rules('gender', 'Gender', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('animals/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $animal_data = array(
                'tag_number' => $this->input->post('tag_number'),
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'breed' => $this->input->post('breed'),
                'gender' => $this->input->post('gender'),
                'birth_date' => $this->input->post('birth_date'),
                'color' => $this->input->post('color'),
                'weight_kg' => $this->input->post('weight_kg'),
                'status' => $this->input->post('status'),
                'purchase_price' => $this->input->post('purchase_price'),
                'purchase_date' => $this->input->post('purchase_date'),
                'mother_id' => $this->input->post('mother_id'),
                'father_id' => $this->input->post('father_id'),
                'health_status' => $this->input->post('health_status'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Animal_model->update_animal($id, $animal_data)) {
                $this->session->set_flashdata('success', 'Animal updated successfully!');
                redirect('index.php/animals');
            } else {
                $this->session->set_flashdata('error', 'Failed to update animal!');
                redirect('index.php/animals/edit/' . $id);
            }
        }
    }

    /**
     * Delete animal
     */
    public function delete($id) {
        if ($this->Animal_model->delete_animal($id)) {
            $this->session->set_flashdata('success', 'Animal deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete animal!');
        }
        redirect('index.php/animals');
    }

    /**
     * View animal
     */
    public function view($id) {
        $data['title'] = 'Animal Details - GUL GOATRY FARMING';
        $data['page_title'] = 'Animal Details';
        $data['page_subtitle'] = 'View animal information';
        $data['animal'] = $this->Animal_model->get_animal($id);
        
        if (!$data['animal']) {
            show_404();
        }

        $data['content'] = $this->load->view('animals/view', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Filter by type
     */
    public function type($type) {
        $data['title'] = ucfirst($type) . 's - GUL GOATRY FARMING';
        $data['page_title'] = ucfirst($type) . 's';
        $data['page_subtitle'] = 'Filtered by type';
        $data['animals'] = $this->Animal_model->get_animals_by_type($type);
        $data['type'] = $type;
        
        $data['content'] = $this->load->view('animals/type', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Health status
     */
    public function health() {
        $data['title'] = 'Health Status - GUL GOATRY FARMING';
        $data['page_title'] = 'Health Status';
        $data['page_subtitle'] = 'Animal health overview';
        $data['healthy'] = $this->Animal_model->get_animals_by_health('healthy');
        $data['sick'] = $this->Animal_model->get_animals_by_health('sick');
        $data['treatment'] = $this->Animal_model->get_animals_by_health('treatment');
        $data['quarantine'] = $this->Animal_model->get_animals_by_health('quarantine');
        
        $data['content'] = $this->load->view('animals/health', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Update health status
     */
    public function update_health() {
        $animal_id = $this->input->post('animal_id');
        $health_status = $this->input->post('health_status');
        $notes = $this->input->post('notes');

        if ($this->Animal_model->update_health_status($animal_id, $health_status, $notes)) {
            $this->session->set_flashdata('success', 'Health status updated!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update health status!');
        }
        redirect('index.php/animals/health');
    }
}