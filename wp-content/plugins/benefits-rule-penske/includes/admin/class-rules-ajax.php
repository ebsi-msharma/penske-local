<?php
/**
 * AJAX handlers for rules CRUD operations
 */

class Benefits_Rules_Ajax {

    public function __construct() {
        add_action('wp_ajax_save_benefit_rule', array($this, 'save_rule'));
        add_action('wp_ajax_delete_benefit_rule', array($this, 'delete_rule'));
        add_action('wp_ajax_get_benefit_rule', array($this, 'get_rule'));
    }

    public function save_rule() {
        check_ajax_referer('benefits_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions');
        }

        $rule_id = isset($_POST['rule_id']) ? intval($_POST['rule_id']) : 0;
        
        // Get benefit type from actions
        $benefit_type = '';
        if (isset($_POST['actions']) && is_array($_POST['actions'])) {
            foreach ($_POST['actions'] as $action) {
                if (!empty($action['type'])) {
                    $benefit_type = sanitize_text_field($action['type']);
                    break;
                }
            }
        }
        
        $data = array(
            'bfe_name' => sanitize_text_field($_POST['rule_name']),
            'bfe_description' => sanitize_textarea_field($_POST['rule_description']),
            'bfe_status' => sanitize_text_field($_POST['rule_status']),
            'bfe_benefit_type' => $benefit_type,
            'bfe_retirement_plan_code' => isset($_POST['be_rpc']) ? sanitize_text_field($_POST['be_rpc']) : '',
            'bfe_bargaining_unit_code' => isset($_POST['be_bu']) ? sanitize_text_field($_POST['be_bu']) : '',
            'bfe_health_plan_code' => isset($_POST['be_hpc']) ? sanitize_text_field($_POST['be_hpc']) : '',
            'bfe_division_code' => isset($_POST['be_division']) ? sanitize_text_field($_POST['be_division']) : '',
            'bfe_payroll_code' => isset($_POST['be_pay']) ? sanitize_text_field($_POST['be_pay']) : '',
            'bfe_location_code' => isset($_POST['be_loc']) ? sanitize_text_field($_POST['be_loc']) : '',
            'bfe_abbreviation_code' => isset($_POST['be_abb']) ? sanitize_text_field($_POST['be_abb']) : '',
            'bfe_work_status_code' => isset($_POST['be_st']) ? sanitize_text_field($_POST['be_st']) : '',
            'bfe_created_at' => current_time('mysql'),
            'bfe_updated_at' => current_time('mysql')
        );

        // Encode actions as JSON
        if (isset($_POST['actions']) && is_array($_POST['actions'])) {
            $data['bfe_actions'] = json_encode($_POST['actions']);
        }

        $db = new Benefits_Rule_DB();

        if ($rule_id > 0) {
            // Update existing rule
            $result = $db->update($rule_id, $data);
        } else {
            // Create new rule
            $result = $db->insert($data);
        }

        if ($result) {
            wp_send_json_success(array(
                'message' => 'Rule saved successfully',
                'rule_id' => $rule_id > 0 ? $rule_id : $result
            ));
        } else {
            wp_send_json_error('Failed to save rule');
        }
    }

    public function delete_rule() {
        check_ajax_referer('benefits_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions');
        }

        $rule_id = isset($_POST['rule_id']) ? intval($_POST['rule_id']) : 0;

        if ($rule_id === 0) {
            wp_send_json_error('Invalid rule ID');
        }

        $db = new Benefits_Rule_DB();
        $result = $db->delete($rule_id);

        if ($result) {
            wp_send_json_success('Rule deleted successfully');
        } else {
            wp_send_json_error('Failed to delete rule');
        }
    }

    public function get_rule() {
        check_ajax_referer('benefits_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions');
        }

        $rule_id = isset($_GET['rule_id']) ? intval($_GET['rule_id']) : 0;

        if ($rule_id === 0) {
            wp_send_json_error('Invalid rule ID');
        }

        $db = new Benefits_Rule_DB();
        $rule = $db->get_by_id($rule_id);

        if ($rule) {
            wp_send_json_success($rule);
        } else {
            wp_send_json_error('Rule not found');
        }
    }
}

// Initialize AJAX handlers
new Benefits_Rules_Ajax();
