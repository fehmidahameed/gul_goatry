<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all expenses
     */
    public function get_all_expenses() {
        $this->db->select('e.*, u.full_name as recorded_by_name');
        $this->db->from('expenses e');
        $this->db->join('users u', 'e.recorded_by = u.id', 'left');
        $this->db->order_by('e.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Get expense by ID
     */
    public function get_expense($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('expenses');
        return $query->row();
    }

    /**
     * Get expenses by category
     */
    public function get_expenses_by_category($category) {
        $this->db->where('expense_category', $category);
        $this->db->order_by('expense_date', 'DESC');
        $query = $this->db->get('expenses');
        return $query->result();
    }

    /**
     * Get expenses by date range
     */
    public function get_expenses_by_date_range($start_date, $end_date) {
        $this->db->where('expense_date >=', $start_date);
        $this->db->where('expense_date <=', $end_date);
        $this->db->order_by('expense_date', 'DESC');
        $query = $this->db->get('expenses');
        return $query->result();
    }

    /**
     * Add expense
     */
    public function add_expense($data) {
        return $this->db->insert('expenses', $data);
    }

    /**
     * Update expense
     */
    public function update_expense($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('expenses', $data);
    }

    /**
     * Delete expense
     */
    public function delete_expense($id) {
        $this->db->where('id', $id);
        return $this->db->delete('expenses');
    }

    /**
     * Get total expenses
     */
    public function get_total_expenses($start_date = null, $end_date = null) {
        $this->db->select('SUM(amount) as total');
        if ($start_date) {
            $this->db->where('expense_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('expense_date <=', $end_date);
        }
        $query = $this->db->get('expenses');
        $result = $query->row();
        return $result->total ?? 0;
    }

    /**
     * Get today's expenses
     */
    public function get_today_expenses() {
        return $this->get_total_expenses(date('Y-m-d'), date('Y-m-d'));
    }

    /**
     * Get monthly expenses
     */
    public function get_monthly_expenses($month = null, $year = null) {
        if ($month === null) $month = date('m');
        if ($year === null) $year = date('Y');
        $start_date = date('Y-m-d', strtotime("{$year}-{$month}-01"));
        $end_date = date('Y-m-t', strtotime("{$year}-{$month}-01"));
        return $this->get_total_expenses($start_date, $end_date);
    }

    /**
     * Get expenses by category with totals
     */
    public function get_expenses_by_category_totals($start_date = null, $end_date = null) {
        $this->db->select('expense_category, SUM(amount) as total, COUNT(*) as count');
        $this->db->from('expenses');
        if ($start_date) {
            $this->db->where('expense_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('expense_date <=', $end_date);
        }
        $this->db->group_by('expense_category');
        $this->db->order_by('total', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Count total expenses
     */
    public function count_expenses() {
        return $this->db->count_all('expenses');
    }

    /**
     * Get expense categories
     */
    public function get_expense_categories() {
        return array('feed', 'medical', 'equipment', 'staff', 'transport', 'utilities', 'maintenance', 'other');
    }

    /**
     * Get last 30 days expenses
     */
    public function get_last_30_days_expenses() {
        $start_date = date('Y-m-d', strtotime('-30 days'));
        return $this->get_total_expenses($start_date, date('Y-m-d'));
    }
}