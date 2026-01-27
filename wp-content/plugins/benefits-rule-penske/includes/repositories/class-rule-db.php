<?php
/**
 * Rule database access
 */

class Benefits_Rule_DB {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'benefits_rules';
    }

    public function get_all() {
        global $wpdb;
        $results = $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY bfe_created_at DESC");
        return $this->map_to_objects($results);
    }

    public function get_by_id($id) {
        global $wpdb;
        $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bfe_id = %d", $id));
        return $result ? $this->map_to_object($result) : null;
    }

    public function get_by_status($status) {
        global $wpdb;
        $results = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bfe_status = %s ORDER BY bfe_created_at DESC", $status));
        return $this->map_to_objects($results);
    }

    public function get_all_ordered_by($column, $order = 'ASC') {
        global $wpdb;
        $allowed_columns = array('bfe_id', 'bfe_name', 'bfe_status', 'bfe_created_at');
        $column = in_array($column, $allowed_columns) ? $column : 'bfe_id';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        $results = $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY {$column} {$order}");
        return $this->map_to_objects($results);
    }

    public function insert($data) {
        global $wpdb;
        
        $defaults = array(
            'bfe_name' => '',
            'bfe_description' => '',
            'bfe_actions' => '',
            'bfe_status' => 'active',
            'bfe_benefit_type' => '',
            'bfe_retirement_plan_code' => '',
            'bfe_bargaining_unit_code' => '',
            'bfe_health_plan_code' => '',
            'bfe_division_code' => '',
            'bfe_payroll_code' => '',
            'bfe_location_code' => '',
            'bfe_abbreviation_code' => '',
            'bfe_work_status_code' => ''
        );

        $data = wp_parse_args($data, $defaults);

        $result = $wpdb->insert(
            $this->table_name,
            $data,
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );

        return $result ? $wpdb->insert_id : false;
    }

    public function update($id, $data) {
        global $wpdb;

        // Build format array dynamically based on data keys
        $format = array();
        foreach ($data as $key => $value) {
            if (false) {
                $format[] = '%d';
            } else {
                $format[] = '%s';
            }
        }

        return $wpdb->update(
            $this->table_name,
            $data,
            array('bfe_id' => $id),
            $format,
            array('%d')
        );
    }

    public function delete($id) {
        global $wpdb;
        return $wpdb->delete($this->table_name, array('bfe_id' => $id), array('%d'));
    }

    private function map_to_object($row) {
        $rule = new Benefits_Rule();
        $rule->fill((array)$row);
        $rule->actions = isset($row->bfe_actions) ? maybe_unserialize($row->bfe_actions) : '';
        return $rule;
    }

    private function map_to_objects($rows) {
        $rules = array();
        foreach ($rows as $row) {
            $rules[] = $this->map_to_object($row);
        }
        return $rules;
    }
}
