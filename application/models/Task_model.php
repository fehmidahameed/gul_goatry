<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all tasks
     */
    public function get_all_tasks() {
        $this->db->select('t.*, 
            a.full_name as assigned_to_name, 
            b.full_name as assigned_by_name');
        $this->db->from('tasks t');
        $this->db->join('users a', 't.assigned_to = a.id', 'left');
        $this->db->join('users b', 't.assigned_by = b.id', 'left');
        $this->db->order_by('t.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get task by ID
     */
    public function get_task($id) {
        $this->db->select('t.*, 
            a.full_name as assigned_to_name, 
            b.full_name as assigned_by_name');
        $this->db->from('tasks t');
        $this->db->join('users a', 't.assigned_to = a.id', 'left');
        $this->db->join('users b', 't.assigned_by = b.id', 'left');
        $this->db->where('t.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Get tasks by user
     */
    public function get_tasks_by_user($user_id) {
        $this->db->where('assigned_to', $user_id);
        $this->db->order_by('due_date', 'ASC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    /**
     * Get tasks by status
     */
    public function get_tasks_by_status($status) {
        $this->db->where('status', $status);
        $this->db->order_by('due_date', 'ASC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    /**
     * Get tasks by priority
     */
    public function get_tasks_by_priority($priority) {
        $this->db->where('priority', $priority);
        $this->db->order_by('due_date', 'ASC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    /**
     * Get pending tasks
     */
    public function get_pending_tasks() {
        $this->db->where('status', 'pending');
        $this->db->or_where('status', 'in_progress');
        $this->db->order_by('priority', 'DESC');
        $this->db->order_by('due_date', 'ASC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    /**
     * Get overdue tasks
     */
    public function get_overdue_tasks() {
        $this->db->where('due_date <', date('Y-m-d'));
        $this->db->where('status !=', 'completed');
        $this->db->order_by('due_date', 'ASC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    /**
     * Get urgent tasks
     */
    public function get_urgent_tasks() {
        $this->db->where('priority', 'urgent');
        $this->db->where('status !=', 'completed');
        $this->db->order_by('due_date', 'ASC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    /**
     * Add task
     */
    public function add_task($data) {
        return $this->db->insert('tasks', $data);
    }

    /**
     * Update task
     */
    public function update_task($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tasks', $data);
    }

    /**
     * Update task status
     */
    public function update_status($id, $status) {
        $data = array('status' => $status);
        if ($status == 'completed') {
            $data['completed_date'] = date('Y-m-d H:i:s');
        }
        $this->db->where('id', $id);
        return $this->db->update('tasks', $data);
    }

    /**
     * Delete task
     */
    public function delete_task($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tasks');
    }

    /**
     * Count tasks by status
     */
    public function count_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('tasks');
    }

    /**
     * Count total tasks
     */
    public function count_tasks() {
        return $this->db->count_all('tasks');
    }

    /**
     * Count tasks by user
     */
    public function count_tasks_by_user($user_id) {
        $this->db->where('assigned_to', $user_id);
        return $this->db->count_all_results('tasks');
    }

    /**
     * Get task statistics
     */
    public function get_task_stats() {
        $stats = array();
        $statuses = array('pending', 'in_progress', 'completed', 'overdue');
        foreach ($statuses as $status) {
            $stats[$status] = $this->count_by_status($status);
        }
        $stats['total'] = array_sum($stats);
        return $stats;
    }
}