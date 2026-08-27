<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Animal_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all animals
     */
    public function get_all_animals() {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get animal by ID
     */
    public function get_animal($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('animals');
        return $query->row();
    }

    /**
     * Get animal by tag number
     */
    public function get_animal_by_tag($tag_number) {
        $this->db->where('tag_number', $tag_number);
        $query = $this->db->get('animals');
        return $query->row();
    }

    /**
     * Get animals by type
     */
    public function get_animals_by_type($type) {
        $this->db->where('type', $type);
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get animals by status
     */
    public function get_animals_by_status($status) {
        $this->db->where('status', $status);
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get animals by health status
     */
    public function get_animals_by_health($health_status) {
        $this->db->where('health_status', $health_status);
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get active animals
     */
    public function get_active_animals() {
        $this->db->where('status !=', 'sold');
        $this->db->where('status !=', 'deceased');
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get female animals for breeding
     */
    public function get_breeding_females() {
        $this->db->where('gender', 'female');
        $this->db->where('status', 'active');
        $this->db->or_where('status', 'pregnant');
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get male animals for breeding
     */
    public function get_breeding_males() {
        $this->db->where('gender', 'male');
        $this->db->where('status', 'active');
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get lactating animals
     */
    public function get_lactating_animals() {
        $this->db->where('status', 'lactating');
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Add animal
     */
    public function add_animal($data) {
        return $this->db->insert('animals', $data);
    }

    /**
     * Update animal
     */
    public function update_animal($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('animals', $data);
    }

    /**
     * Delete animal
     */
    public function delete_animal($id) {
        $this->db->where('id', $id);
        return $this->db->delete('animals');
    }

    /**
     * Update health status
     */
    public function update_health_status($id, $status, $notes = '') {
        $data = array(
            'health_status' => $status,
            'vet_notes' => $notes
        );
        $this->db->where('id', $id);
        return $this->db->update('animals', $data);
    }

    /**
     * Update animal status
     */
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('animals', array('status' => $status));
    }

    /**
     * Count animals by type
     */
    public function count_by_type($type) {
        $this->db->where('type', $type);
        return $this->db->count_all_results('animals');
    }

    /**
     * Count animals by status
     */
    public function count_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('animals');
    }

    /**
     * Count animals by health status
     */
    public function count_by_health($health_status) {
        $this->db->where('health_status', $health_status);
        return $this->db->count_all_results('animals');
    }

    /**
     * Count total animals
     */
    public function count_animals() {
        return $this->db->count_all('animals');
    }

    /**
     * Count healthy animals
     */
    public function count_healthy_animals() {
        $this->db->where('health_status', 'healthy');
        return $this->db->count_all_results('animals');
    }

    /**
     * Get animals needing attention
     */
    public function get_animals_needing_attention() {
        $this->db->where('health_status !=', 'healthy');
        $this->db->or_where('status', 'pregnant');
        $this->db->or_where('status', 'lactating');
        $this->db->order_by('health_status', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get latest tag number
     */
    public function get_latest_tag_number() {
        $this->db->select('tag_number');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('animals');
        $result = $query->row();
        return $result ? $result->tag_number : null;
    }

    /**
     * Get total value of animals
     */
    public function get_total_value() {
        $this->db->select('SUM(purchase_price) as total_value');
        $query = $this->db->get('animals');
        $result = $query->row();
        return $result->total_value ?? 0;
    }

    /**
     * Search animals
     */
    public function search_animals($keyword) {
        $this->db->like('tag_number', $keyword);
        $this->db->or_like('name', $keyword);
        $this->db->or_like('breed', $keyword);
        $this->db->order_by('tag_number', 'ASC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get animal offspring
     */
    public function get_offspring($animal_id) {
        $this->db->where('mother_id', $animal_id);
        $this->db->or_where('father_id', $animal_id);
        $this->db->order_by('birth_date', 'DESC');
        $query = $this->db->get('animals');
        return $query->result();
    }

    /**
     * Get animals by age range
     */
    public function get_animals_by_age_range($min_age_months, $max_age_months) {
        $min_date = date('Y-m-d', strtotime("-{$max_age_months} months"));
        $max_date = date('Y-m-d', strtotime("-{$min_age_months} months"));
        $this->db->where('birth_date >=', $min_date);
        $this->db->where('birth_date <=', $max_date);
        $this->db->order_by('birth_date', 'DESC');
        $query = $this->db->get('animals');
        return $query->result();
    }
}