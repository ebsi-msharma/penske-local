<?php
/**
 * Log database access
 */

class Benefits_Log_DB {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'benefits_logs';
    }

    public function get_all($limit = 100) {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table_name} ORDER BY bfl_created_at DESC LIMIT %d", $limit));
    }

    public function get_by_rule_id($rule_id, $limit = 50) {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bfl_rule_id = %d ORDER BY bfl_created_at DESC LIMIT %d", $rule_id, $limit));
    }

    public function get_by_user_id($user_id, $limit = 50) {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bfl_user_id = %d ORDER BY bfl_created_at DESC LIMIT %d", $user_id, $limit));
    }

    public function get_recent($days = 7) {
        global $wpdb;
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bfl_created_at >= %s ORDER BY bfl_created_at DESC", $date));
    }

    public function insert($data) {
        global $wpdb;
        
        $defaults = array(
            'rule_id' => 0,
            'user_id' => 0,
            'action' => '',
            'context' => '',
            'result' => ''
        );

        $data = wp_parse_args($data, $defaults);

        return $wpdb->insert(
            $this->table_name,
            $data,
            array('%d', '%d', '%s', '%s', '%s')
        );
    }

    public function delete_old_logs($days = 30) {
        global $wpdb;
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        return $wpdb->query($wpdb->prepare("DELETE FROM {$this->table_name} WHERE bfl_created_at < %s", $date));
    }

    public function delete_all() {
        global $wpdb;
        return $wpdb->query("TRUNCATE TABLE {$this->table_name}");
    }
}
