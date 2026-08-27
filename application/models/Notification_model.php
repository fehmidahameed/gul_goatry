<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all notifications for user
     */
    public function get_notifications($user_id, $limit = 20) {
        $this->db->where('user_id', $user_id);
        $this->db->or_where('user_id IS NULL');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('notifications');
        return $query->result();
    }

    /**
     * Get unread notifications
     */
    public function get_unread_notifications($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('is_read', 0);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('notifications');
        return $query->result();
    }

    /**
     * Get notification by ID
     */
    public function get_notification($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('notifications');
        return $query->row();
    }

    /**
     * Add notification
     */
    public function add_notification($data) {
        return $this->db->insert('notifications', $data);
    }

    /**
     * Add notification for multiple users
     */
    public function add_notification_bulk($user_ids, $title, $message, $type = 'info', $link = null) {
        $data = array();
        foreach ($user_ids as $user_id) {
            $data[] = array(
                'user_id' => $user_id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'link' => $link
            );
        }
        return $this->db->insert_batch('notifications', $data);
    }

    /**
     * Mark notification as read
     */
    public function mark_as_read($id) {
        $this->db->where('id', $id);
        return $this->db->update('notifications', array('is_read' => 1));
    }

    /**
     * Mark all as read for user
     */
    public function mark_all_as_read($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->update('notifications', array('is_read' => 1));
    }

    /**
     * Delete notification
     */
    public function delete_notification($id) {
        $this->db->where('id', $id);
        return $this->db->delete('notifications');
    }

    /**
     * Delete all for user
     */
    public function delete_all_for_user($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->delete('notifications');
    }

    /**
     * Count unread notifications
     */
    public function count_unread($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('is_read', 0);
        return $this->db->count_all_results('notifications');
    }

    /**
     * Get recent notifications
     */
    public function get_recent_notifications($user_id, $limit = 5) {
        return $this->get_notifications($user_id, $limit);
    }
}