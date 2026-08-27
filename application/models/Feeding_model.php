<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feeding_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all feeding schedules
     */
    public function get_all_schedules() {
        $this->db->order_by('animal_type', 'ASC');
        $this->db->order_by('age_group', 'ASC');
        $query = $this->db->get('feeding_schedule');
        return $query->result();
    }

    /**
     * Get feeding schedule by ID
     */
    public function get_schedule($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('feeding_schedule');
        return $query->row();
    }

    /**
     * Get schedules by animal type
     */
    public function get_schedules_by_type($type) {
        $this->db->where('animal_type', $type);
        $this->db->order_by('age_group', 'ASC');
        $query = $this->db->get('feeding_schedule');
        return $query->result();
    }

    /**
     * Get schedules by age group
     */
    public function get_schedules_by_age_group($age_group) {
        $this->db->where('age_group', $age_group);
        $query = $this->db->get('feeding_schedule');
        return $query->result();
    }

    /**
     * Add feeding schedule
     */
    public function add_schedule($data) {
        return $this->db->insert('feeding_schedule', $data);
    }

    /**
     * Update feeding schedule
     */
    public function update_schedule($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('feeding_schedule', $data);
    }

    /**
     * Delete feeding schedule
     */
    public function delete_schedule($id) {
        $this->db->where('id', $id);
        return $this->db->delete('feeding_schedule');
    }

    /**
     * Get feeding schedule by type and age group
     */
    public function get_schedule_by_type_age($type, $age_group) {
        $this->db->where('animal_type', $type);
        $this->db->where('age_group', $age_group);
        $query = $this->db->get('feeding_schedule');
        return $query->row();
    }

    /**
     * Count total schedules
     */
    public function count_schedules() {
        return $this->db->count_all('feeding_schedule');
    }

    /**
     * Get feeding schedule for today
     */
    public function get_today_schedule() {
        $today = date('l');
        // Get all schedules
        $this->db->order_by('animal_type', 'ASC');
        $this->db->order_by('age_group', 'ASC');
        $query = $this->db->get('feeding_schedule');
        return $query->result();
    }
}