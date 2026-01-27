<?php
/**
 * Database fetch rules
 */

class Benefits_Rule_Repository {

    private $db;

    public function __construct() {
        $this->db = new Benefits_Rule_DB();
    }

    public function get_active_rules() {
        return $this->db->get_by_status('active');
    }

    public function get_rule_by_id($id) {
        return $this->db->get_by_id($id);
    }

    public function get_rules_by_priority() {
        return $this->db->get_all_ordered_by('priority', 'DESC');
    }

    public function create_rule($data) {
        return $this->db->insert($data);
    }

    public function update_rule($id, $data) {
        return $this->db->update($id, $data);
    }

    public function delete_rule($id) {
        return $this->db->delete($id);
    }
}
