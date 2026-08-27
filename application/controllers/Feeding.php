<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feeding extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Feeding_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Feeding schedule list
     */
    public function index() {
        $data['title'] = 'Feeding Schedule - GUL GOATRY FARMING';
        $data['page_title'] = 'Feeding Schedule';
        $data['page_subtitle'] = 'Manage animal feeding schedules';
        $data['schedules'] = $this->Feeding_model->get_all_schedules();
        
        $data['content'] = $this->load->view('feeding/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add feeding schedule
     */
    public function add() {
        $data['title'] = 'Add Feeding Schedule - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Feeding Schedule';
        $data['page_subtitle'] = 'Create new feeding schedule';
        $data['animal_types'] = array('goat', 'sheep');
        $data['age_groups'] = array('kid/lamb', 'yearling', 'adult', 'pregnant', 'lactating');

        $this->form_validation->set_rules('animal_type', 'Animal Type', 'required');
        $this->form_validation->set_rules('age_group', 'Age Group', 'required');
        $this->form_validation->set_rules('feed_type', 'Feed Type', 'required');
        $this->form_validation->set_rules('quantity_kg', 'Quantity', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('feeding/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $schedule_data = array(
                'animal_type' => $this->input->post('animal_type'),
                'age_group' => $this->input->post('age_group'),
                'feed_type' => $this->input->post('feed_type'),
                'quantity_kg' => $this->input->post('quantity_kg'),
                'frequency_per_day' => $this->input->post('frequency_per_day'),
                'time_slot' => $this->input->post('time_slot'),
                'instructions' => $this->input->post('instructions')
            );

            if ($this->Feeding_model->add_schedule($schedule_data)) {
                $this->session->set_flashdata('success', 'Feeding schedule added successfully!');
                redirect('index.php/feeding');
            } else {
                $this->session->set_flashdata('error', 'Failed to add feeding schedule!');
                redirect('index.php/feeding/add');
            }
        }
    }

    /**
     * Edit feeding schedule
     */
    public function edit($id) {
        $data['title'] = 'Edit Feeding Schedule - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Feeding Schedule';
        $data['page_subtitle'] = 'Update feeding schedule';
        $data['schedule'] = $this->Feeding_model->get_schedule($id);
        $data['animal_types'] = array('goat', 'sheep');
        $data['age_groups'] = array('kid/lamb', 'yearling', 'adult', 'pregnant', 'lactating');

        if (!$data['schedule']) {
            show_404();
        }

        $this->form_validation->set_rules('animal_type', 'Animal Type', 'required');
        $this->form_validation->set_rules('age_group', 'Age Group', 'required');
        $this->form_validation->set_rules('feed_type', 'Feed Type', 'required');
        $this->form_validation->set_rules('quantity_kg', 'Quantity', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('feeding/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $schedule_data = array(
                'animal_type' => $this->input->post('animal_type'),
                'age_group' => $this->input->post('age_group'),
                'feed_type' => $this->input->post('feed_type'),
                'quantity_kg' => $this->input->post('quantity_kg'),
                'frequency_per_day' => $this->input->post('frequency_per_day'),
                'time_slot' => $this->input->post('time_slot'),
                'instructions' => $this->input->post('instructions')
            );

            if ($this->Feeding_model->update_schedule($id, $schedule_data)) {
                $this->session->set_flashdata('success', 'Feeding schedule updated successfully!');
                redirect('index.php/feeding');
            } else {
                $this->session->set_flashdata('error', 'Failed to update feeding schedule!');
                redirect('index.php/feeding/edit/' . $id);
            }
        }
    }

    /**
     * Delete feeding schedule
     */
    public function delete($id) {
        if ($this->Feeding_model->delete_schedule($id)) {
            $this->session->set_flashdata('success', 'Feeding schedule deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete feeding schedule!');
        }
        redirect('index.php/feeding');
    }

    /**
     * Filter by animal type
     */
    public function type($type) {
        $data['title'] = ucfirst($type) . ' Feeding Schedule - GUL GOATRY FARMING';
        $data['page_title'] = ucfirst($type) . ' Feeding';
        $data['page_subtitle'] = 'Filtered by animal type';
        $data['schedules'] = $this->Feeding_model->get_schedules_by_type($type);
        $data['type'] = $type;
        
        $data['content'] = $this->load->view('feeding/type', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Today's feeding schedule
     */
    public function today() {
        $data['title'] = "Today's Feeding Schedule - GUL GOATRY FARMING";
        $data['page_title'] = "Today's Feeding";
        $data['page_subtitle'] = date('l, F d, Y');
        $data['schedules'] = $this->Feeding_model->get_today_schedule();
        
        $data['content'] = $this->load->view('feeding/today', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}