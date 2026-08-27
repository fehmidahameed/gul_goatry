<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Breeding_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all breeding records
     */
    public function get_all_records() {
        $this->db->select('b.*, 
            f.tag_number as female_tag, f.name as female_name,
            m.tag_number as male_tag, m.name as male_name,
            u.full_name as recorded_by_name');
        $this->db->from('breeding_records b');
        $this->db->join('animals f', 'b.female_id = f.id', 'left');
        $this->db->join('animals m', 'b.male_id = m.id', 'left');
        $this->db->join('users u', 'b.recorded_by = u.id', 'left');
        $this->db->order_by('b.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get breeding record by ID
     */
    public function get_record($id) {
        $this->db->select('b.*, 
            f.tag_number as female_tag, f.name as female_name,
            m.tag_number as male_tag, m.name as male_name');
        $this->db->from('breeding_records b');
        $this->db->join('animals f', 'b.female_id = f.id', 'left');
        $this->db->join('animals m', 'b.male_id = m.id', 'left');
        $this->db->where('b.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get records by female
     */
    public function get_records_by_female($female_id) {
        $this->db->where('female_id', $female_id);
        $this->db->order_by('mating_date', 'DESC');
        $query = $this->db->get('breeding_records');
        return $query->result();
    }

    /**
     * Get records by male
     */
    public function get_records_by_male($male_id) {
        $this->db->where('male_id', $male_id);
        $this->db->order_by('mating_date', 'DESC');
        $query = $this->db->get('breeding_records');
        return $query->result();
    }

    /**
     * Get pregnant animals
     */
    public function get_pregnant_records() {
        $this->db->where('pregnancy_status', 'confirmed');
        $this->db->or_where('pregnancy_status', 'suspected');
        $this->db->order_by('expected_delivery', 'ASC');
        $query = $this->db->get('breeding_records');
        return $query->result();
    }

    /**
     * Get due for delivery
     */
    public function get_due_for_delivery($days = 30) {
        $this->db->where('pregnancy_status', 'confirmed');
        $this->db->where('expected_delivery <=', date('Y-m-d', strtotime("+{$days} days")));
        $this->db->where('actual_delivery IS NULL');
        $this->db->order_by('expected_delivery', 'ASC');
        $query = $this->db->get('breeding_records');
        return $query->result();
    }

    /**
     * Add breeding record
     */
    public function add_record($data) {
        return $this->db->insert('breeding_records', $data);
    }

    /**
     * Update breeding record
     */
    public function update_record($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('breeding_records', $data);
    }

    /**
     * Delete breeding record
     */
    public function delete_record($id) {
        $this->db->where('id', $id);
        return $this->db->delete('breeding_records');
    }

    /**
     * Count total records
     */
    public function count_records() {
        return $this->db->count_all('breeding_records');
    }

    /**
     * Count records by status
     */
    public function count_by_status($status) {
        $this->db->where('pregnancy_status', $status);
        return $this->db->count_all_results('breeding_records');
    }

    /**
     * Count successful births
     */
    public function count_successful_births() {
        $this->db->where('pregnancy_status', 'delivered');
        return $this->db->count_all_results('breeding_records');
    }

    /**
     * Get total offspring
     */
    public function get_total_offspring() {
        $this->db->select('SUM(offspring_count) as total_offspring');
        $query = $this->db->get('breeding_records');
        $result = $query->row();
        return $result->total_offspring ?? 0;
    }
}