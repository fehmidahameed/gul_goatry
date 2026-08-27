<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Breeding extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Breeding_model');
        $this->load->model('Animal_model');
        $this->load->library('form_validation');
    }

    /**
     * Breeding records list
     */
    public function index() {
        $data['title'] = 'Breeding Records - GUL GOATRY FARMING';
        $data['page_title'] = 'Breeding Records';
        $data['page_subtitle'] = 'Manage all breeding records';
        $data['records'] = $this->Breeding_model->get_all_records();
        $data['stats'] = array(
            'total' => $this->Breeding_model->count_records(),
            'confirmed' => $this->Breeding_model->count_by_status('confirmed'),
            'delivered' => $this->Breeding_model->count_by_status('delivered'),
            'failed' => $this->Breeding_model->count_by_status('failed')
        );
        
        $data['content'] = $this->load->view('breeding/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add breeding record
     */
    public function add() {
        $data['title'] = 'Add Breeding Record - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Breeding Record';
        $data['page_subtitle'] = 'Record mating and pregnancy information';
        $data['females'] = $this->Animal_model->get_breeding_females();
        $data['males'] = $this->Animal_model->get_breeding_males();

        $this->form_validation->set_rules('female_id', 'Female', 'required');
        $this->form_validation->set_rules('male_id', 'Male', 'required');
        $this->form_validation->set_rules('mating_date', 'Mating Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('breeding/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $breeding_data = array(
                'female_id' => $this->input->post('female_id'),
                'male_id' => $this->input->post('male_id'),
                'mating_date' => $this->input->post('mating_date'),
                'expected_delivery' => $this->input->post('expected_delivery'),
                'pregnancy_status' => $this->input->post('pregnancy_status'),
                'notes' => $this->input->post('notes'),
                'recorded_by' => $this->session->userdata('user_id')
            );

            if ($this->Breeding_model->add_record($breeding_data)) {
                // Update female status
                if ($this->input->post('pregnancy_status') == 'confirmed') {
                    $this->Animal_model->update_status($this->input->post('female_id'), 'pregnant');
                }
                
                $this->session->set_flashdata('success', 'Breeding record added successfully!');
                redirect('index.php/breeding');
            } else {
                $this->session->set_flashdata('error', 'Failed to add breeding record!');
                redirect('index.php/breeding/add');
            }
        }
    }

    /**
     * Edit breeding record
     */
    public function edit($id) {
        $data['title'] = 'Edit Breeding Record - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Breeding Record';
        $data['page_subtitle'] = 'Update breeding record information';
        $data['record'] = $this->Breeding_model->get_record($id);
        $data['females'] = $this->Animal_model->get_breeding_females();
        $data['males'] = $this->Animal_model->get_breeding_males();

        if (!$data['record']) {
            show_404();
        }

        $this->form_validation->set_rules('female_id', 'Female', 'required');
        $this->form_validation->set_rules('male_id', 'Male', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('breeding/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $breeding_data = array(
                'female_id' => $this->input->post('female_id'),
                'male_id' => $this->input->post('male_id'),
                'mating_date' => $this->input->post('mating_date'),
                'expected_delivery' => $this->input->post('expected_delivery'),
                'pregnancy_status' => $this->input->post('pregnancy_status'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Breeding_model->update_record($id, $breeding_data)) {
                $this->session->set_flashdata('success', 'Breeding record updated successfully!');
                redirect('index.php/breeding');
            } else {
                $this->session->set_flashdata('error', 'Failed to update breeding record!');
                redirect('index.php/breeding/edit/' . $id);
            }
        }
    }

    /**
     * Delete breeding record
     */
    public function delete($id) {
        if ($this->Breeding_model->delete_record($id)) {
            $this->session->set_flashdata('success', 'Breeding record deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete breeding record!');
        }
        redirect('index.php/breeding');
    }

    /**
     * Pregnant animals
     */
    public function pregnant() {
        $data['title'] = 'Pregnant Animals - GUL GOATRY FARMING';
        $data['page_title'] = 'Pregnant Animals';
        $data['page_subtitle'] = 'All confirmed pregnant animals';
        $data['records'] = $this->Breeding_model->get_pregnant_records();
        
        $data['content'] = $this->load->view('breeding/pregnant', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Due for delivery
     */
    public function due() {
        $data['title'] = 'Due for Delivery - GUL GOATRY FARMING';
        $data['page_title'] = 'Due for Delivery';
        $data['page_subtitle'] = 'Animals expected to deliver soon';
        $data['records'] = $this->Breeding_model->get_due_for_delivery(30);
        
        $data['content'] = $this->load->view('breeding/due', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Record delivery
     */
    public function record_delivery($id) {
        $record = $this->Breeding_model->get_record($id);
        if (!$record) {
            show_404();
        }

        $data['title'] = 'Record Delivery - GUL GOATRY FARMING';
        $data['page_title'] = 'Record Delivery';
        $data['page_subtitle'] = 'Record delivery details';
        $data['record'] = $record;

        $this->form_validation->set_rules('actual_delivery', 'Delivery Date', 'required');
        $this->form_validation->set_rules('offspring_count', 'Offspring Count', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('breeding/delivery', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $delivery_data = array(
                'actual_delivery' => $this->input->post('actual_delivery'),
                'offspring_count' => $this->input->post('offspring_count'),
                'offspring_alive' => $this->input->post('offspring_alive'),
                'pregnancy_status' => 'delivered',
                'notes' => $this->input->post('notes')
            );

            if ($this->Breeding_model->update_record($id, $delivery_data)) {
                // Update female status
                $this->Animal_model->update_status($record->female_id, 'lactating');
                
                $this->session->set_flashdata('success', 'Delivery recorded successfully!');
                redirect('index.php/breeding');
            } else {
                $this->session->set_flashdata('error', 'Failed to record delivery!');
                redirect('index.php/breeding/delivery/' . $id);
            }
        }
    }
}