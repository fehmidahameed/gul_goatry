<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get setting by key
     */
    public function get_setting($key) {
        $this->db->where('setting_key', $key);
        $query = $this->db->get('farm_settings');
        $result = $query->row();
        return $result ? $result->setting_value : null;
    }

    /**
     * Get all settings by group
     */
    public function get_settings_by_group($group) {
        $this->db->where('setting_group', $group);
        $this->db->order_by('setting_key', 'ASC');
        $query = $this->db->get('farm_settings');
        return $query->result();
    }

    /**
     * Get all settings
     */
    public function get_all_settings() {
        $query = $this->db->get('farm_settings');
        $settings = array();
        foreach ($query->result() as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }
        return $settings;
    }

    /**
     * Update setting
     */
    public function update_setting($key, $value) {
        $this->db->where('setting_key', $key);
        return $this->db->update('farm_settings', array('setting_value' => $value));
    }

    /**
     * Update multiple settings
     */
    public function update_settings($data) {
        $this->db->trans_start();
        foreach ($data as $key => $value) {
            $this->update_setting($key, $value);
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /**
     * Add new setting
     */
    public function add_setting($key, $value, $group = 'general') {
        $data = array(
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_group' => $group
        );
        return $this->db->insert('farm_settings', $data);
    }

    /**
     * Delete setting
     */
    public function delete_setting($key) {
        $this->db->where('setting_key', $key);
        return $this->db->delete('farm_settings');
    }

    /**
     * Get farm name
     */
    public function get_farm_name() {
        return $this->get_setting('farm_name') ?: 'GUL GOATRY FARMING';
    }

    /**
     * Get currency
     */
    public function get_currency() {
        return $this->get_setting('currency') ?: 'PKR';
    }
}