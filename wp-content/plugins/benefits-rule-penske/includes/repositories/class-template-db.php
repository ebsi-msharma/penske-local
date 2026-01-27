<?php
/**
 * Template database access
 */

class Benefits_Template_DB {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'benefits_templates';
    }

    public function get_all() {
        global $wpdb;
        $results = $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY bft_created_at DESC");
        return $this->map_to_objects($results);
    }

    public function get_by_id($id) {
        global $wpdb;
        $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bft_id = %d", $id));
        return $result ? $this->map_to_object($result) : null;
    }

    public function get_by_type($type) {
        global $wpdb;
        $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bft_category = %s AND bft_status = 'active' LIMIT 1", $type));
        return $result ? $this->map_to_object($result) : null;
    }

    public function get_by_status($status) {
        global $wpdb;
        $results = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE bft_status = %s ORDER BY bft_created_at DESC", $status));
        return $this->map_to_objects($results);
    }

    public function insert($data) {
        global $wpdb;
        
        $defaults = array(
            'name' => '',
            'type' => '',
            'content' => '',
            'tokens' => '',
            'status' => 'active'
        );

        $data = wp_parse_args($data, $defaults);

        $result = $wpdb->insert(
            $this->table_name,
            $data,
            array('%s', '%s', '%s', '%s', '%s')
        );

        return $result ? $wpdb->insert_id : false;
    }

    public function update($id, $data) {
        global $wpdb;

        return $wpdb->update(
            $this->table_name,
            $data,
            array('bft_id' => $id),
            array('%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
    }

    public function delete($id) {
        global $wpdb;
        return $wpdb->delete($this->table_name, array('bft_id' => $id), array('%d'));
    }

    private function map_to_object($row) {
        $template = new Benefits_Template();
        $template->fill((array)$row);
        $template->tokens = maybe_unserialize($row->tokens);
        return $template;
    }

    private function map_to_objects($rows) {
        $templates = array();
        foreach ($rows as $row) {
            $templates[] = $this->map_to_object($row);
        }
        return $templates;
    }
}
