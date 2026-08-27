<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Health_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all health records
     */
    public function get_all_records() {
        $this->db->select('h.*, a.tag_number, a.name as animal_name, u.full_name as recorded_by_name');
        $this->db->from('health_records h');
        $this->db->join('animals a', 'h.animal_id = a.id', 'left');
        $this->db->join('users u', 'h.recorded_by = u.id', 'left');
        $this->db->order_by('h.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get health record by ID
     */
    public function get_record($id) {
        $this->db->select('h.*, a.tag_number, a.name as animal_name');
        $this->db->from('health_records h');
        $this->db->join('animals a', 'h.animal_id = a.id', 'left');
        $this->db->where('h.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get records by animal
     */
    public function get_records_by_animal($animal_id) {
        $this->db->where('animal_id', $animal_id);
        $this->db->order_by('record_date', 'DESC');
        $query = $this->db->get('health_records');
        return $query->result();
    }

    /**
     * Get records by date range
     */
    public function get_records_by_date_range($start_date, $end_date) {
        $this->db->where('record_date >=', $start_date);
        $this->db->where('record_date <=', $end_date);
        $this->db->order_by('record_date', 'DESC');
        $query = $this->db->get('health_records');
        return $query->result();
    }

    /**
     * Get records by condition
     */
    public function get_records_by_condition($condition) {
        $this->db->like('condition', $condition);
        $this->db->order_by('record_date', 'DESC');
        $query = $this->db->get('health_records');
        return $query->result();
    }

    /**
     * Get pending follow-ups
     */
    public function get_pending_follow_ups() {
        $this->db->where('follow_up_date <=', date('Y-m-d'));
        $this->db->where('recovered', 0);
        $this->db->order_by('follow_up_date', 'ASC');
        $query = $this->db->get('health_records');
        return $query->result();
    }

    /**
     * Add health record
     */
    public function add_record($data) {
        return $this->db->insert('health_records', $data);
    }

    /**
     * Update health record
     */
    public function update_record($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('health_records', $data);
    }

    /**
     * Delete health record
     */
    public function delete_record($id) {
        $this->db->where('id', $id);
        return $this->db->delete('health_records');
    }

    /**
     * Mark as recovered
     */
    public function mark_recovered($id) {
        $this->db->where('id', $id);
        return $this->db->update('health_records', array('recovered' => 1));
    }

    /**
     * Count total records
     */
    public function count_records() {
        return $this->db->count_all('health_records');
    }

    /**
     * Count records by animal
     */
    public function count_records_by_animal($animal_id) {
        $this->db->where('animal_id', $animal_id);
        return $this->db->count_all_results('health_records');
    }

    /**
     * Get total health cost
     */
    public function get_total_cost($start_date = null, $end_date = null) {
        $this->db->select('SUM(cost) as total_cost');
        if ($start_date) {
            $this->db->where('record_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('record_date <=', $end_date);
        }
        $query = $this->db->get('health_records');
        $result = $query->row();
        return $result->total_cost ?? 0;
    }

    /**
     * Get most common conditions
     */
    public function get_common_conditions($limit = 10) {
        $this->db->select('condition, COUNT(*) as count');
        $this->db->group_by('condition');
        $this->db->order_by('count', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('health_records');
        return $query->result();
    }
}