<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function add_log($data) {
        return $this->db->insert('activity_logs', $data);
    }

    public function get_all_logs($limit = 50) {
        $this->db->select('a.*, u.full_name as user_name');
        $this->db->from('activity_logs a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
        $this->db->order_by('a.id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_logs_by_user($user_id, $limit = 20) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('activity_logs');
        return $query->result();
    }

    public function get_logs_by_date_range($start_date, $end_date, $limit = 50) {
        $this->db->where('created_at >=', $start_date);
        $this->db->where('created_at <=', $end_date . ' 23:59:59');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('activity_logs');
        return $query->result();
    }

    public function get_logs_by_action($action, $limit = 20) {
        $this->db->like('action', $action);
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('activity_logs');
        return $query->result();
    }

    public function clear_old_logs($days = 30) {
        $this->db->where('created_at <', date('Y-m-d H:i:s', strtotime("-{$days} days")));
        return $this->db->delete('activity_logs');
    }

    public function count_logs() {
        return $this->db->count_all('activity_logs');
    }
}