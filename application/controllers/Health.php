<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Health extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php/auth/login');
        }
        $this->load->model('Health_model');
        $this->load->model('Animal_model');
        $this->load->library('form_validation');
    }

    /**
     * Health records list
     */
    public function index() {
        $data['title'] = 'Health Records - GUL GOATRY FARMING';
        $data['page_title'] = 'Health Records';
        $data['page_subtitle'] = 'Manage animal health records';
        $data['records'] = $this->Health_model->get_all_records();
        $data['pending_followups'] = $this->Health_model->get_pending_follow_ups();
        
        $data['content'] = $this->load->view('health/index', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Add health record
     */
    public function add() {
        $data['title'] = 'Add Health Record - GUL GOATRY FARMING';
        $data['page_title'] = 'Add Health Record';
        $data['page_subtitle'] = 'Record animal health information';
        $data['animals'] = $this->Animal_model->get_active_animals();

        $this->form_validation->set_rules('animal_id', 'Animal', 'required');
        $this->form_validation->set_rules('condition', 'Condition', 'required');
        $this->form_validation->set_rules('record_date', 'Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('health/add', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $health_data = array(
                'animal_id' => $this->input->post('animal_id'),
                'record_date' => $this->input->post('record_date'),
                'condition' => $this->input->post('condition'),
                'symptoms' => $this->input->post('symptoms'),
                'diagnosis' => $this->input->post('diagnosis'),
                'treatment' => $this->input->post('treatment'),
                'medicine' => $this->input->post('medicine'),
                'dosage' => $this->input->post('dosage'),
                'vet_name' => $this->input->post('vet_name'),
                'cost' => $this->input->post('cost'),
                'follow_up_date' => $this->input->post('follow_up_date'),
                'notes' => $this->input->post('notes'),
                'recorded_by' => $this->session->userdata('user_id')
            );

            if ($this->Health_model->add_record($health_data)) {
                // Update animal health status
                $this->Animal_model->update_health_status(
                    $this->input->post('animal_id'),
                    'treatment',
                    'Under treatment for ' . $this->input->post('condition')
                );
                
                $this->session->set_flashdata('success', 'Health record added successfully!');
                redirect('index.php/health');
            } else {
                $this->session->set_flashdata('error', 'Failed to add health record!');
                redirect('index.php/health/add');
            }
        }
    }

    /**
     * Edit health record
     */
    public function edit($id) {
        $data['title'] = 'Edit Health Record - GUL GOATRY FARMING';
        $data['page_title'] = 'Edit Health Record';
        $data['page_subtitle'] = 'Update health record information';
        $data['record'] = $this->Health_model->get_record($id);
        $data['animals'] = $this->Animal_model->get_active_animals();

        if (!$data['record']) {
            show_404();
        }

        $this->form_validation->set_rules('animal_id', 'Animal', 'required');
        $this->form_validation->set_rules('condition', 'Condition', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('health/edit', $data, TRUE);
            $this->load->view('layouts/main', $data);
        } else {
            $health_data = array(
                'animal_id' => $this->input->post('animal_id'),
                'record_date' => $this->input->post('record_date'),
                'condition' => $this->input->post('condition'),
                'symptoms' => $this->input->post('symptoms'),
                'diagnosis' => $this->input->post('diagnosis'),
                'treatment' => $this->input->post('treatment'),
                'medicine' => $this->input->post('medicine'),
                'dosage' => $this->input->post('dosage'),
                'vet_name' => $this->input->post('vet_name'),
                'cost' => $this->input->post('cost'),
                'follow_up_date' => $this->input->post('follow_up_date'),
                'notes' => $this->input->post('notes')
            );

            if ($this->Health_model->update_record($id, $health_data)) {
                $this->session->set_flashdata('success', 'Health record updated successfully!');
                redirect('index.php/health');
            } else {
                $this->session->set_flashdata('error', 'Failed to update health record!');
                redirect('index.php/health/edit/' . $id);
            }
        }
    }

    /**
     * Delete health record
     */
    public function delete($id) {
        if ($this->Health_model->delete_record($id)) {
            $this->session->set_flashdata('success', 'Health record deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete health record!');
        }
        redirect('index.php/health');
    }

    /**
     * Records by animal
     */
    public function animal($animal_id) {
        $data['title'] = 'Health Records - GUL GOATRY FARMING';
        $data['page_title'] = 'Animal Health Records';
        $data['page_subtitle'] = 'View health records by animal';
        $data['records'] = $this->Health_model->get_records_by_animal($animal_id);
        $data['animal'] = $this->Animal_model->get_animal($animal_id);
        
        $data['content'] = $this->load->view('health/animal', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }

    /**
     * Mark as recovered
     */
    public function mark_recovered($id) {
        $record = $this->Health_model->get_record($id);
        if ($record) {
            $this->Health_model->mark_recovered($id);
            $this->Animal_model->update_health_status($record->animal_id, 'healthy', 'Recovered from ' . $record->condition);
            $this->session->set_flashdata('success', 'Marked as recovered!');
        } else {
            $this->session->set_flashdata('error', 'Record not found!');
        }
        redirect('index.php/health');
    }

    /**
     * Follow up list
     */
    public function follow_up() {
        $data['title'] = 'Pending Follow-ups - GUL GOATRY FARMING';
        $data['page_title'] = 'Pending Follow-ups';
        $data['page_subtitle'] = 'Health records needing follow-up';
        $data['records'] = $this->Health_model->get_pending_follow_ups();
        
        $data['content'] = $this->load->view('health/follow_up', $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
}