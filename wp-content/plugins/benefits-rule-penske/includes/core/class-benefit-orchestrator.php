<?php
/**
 * Main orchestrator coordinating all components
 */

class Benefits_Benefit_Orchestrator {

    private $rule_engine;
    private $template_engine;
    private $api_manager;
    private $data_mapper;
    private $context_builder;

    public function __construct() {
        $this->rule_engine = new Benefits_Rule_Engine();
        $this->template_engine = new Benefits_Template_Engine();
        $this->api_manager = new Benefits_API_Manager();
        $this->data_mapper = new Benefits_Data_Mapper();
        $this->context_builder = new Benefits_Context_Builder();
    }

    public function get_user_benefits($user_id = null) {
        // Build context
        $context = $this->context_builder->build_context();
        
        if ($user_id) {
            $context['user']['id'] = $user_id;
        }

        // Fetch external data if needed
        $api_data = $this->fetch_benefit_data($context);
        
        if (is_wp_error($api_data)) {
            return $api_data;
        }

        // Map API data
        $mapped_data = $this->data_mapper->map_api_data($api_data);

        // Merge with context
        $context = array_merge($context, $mapped_data);

        // Process rules
        $matched_rules = $this->rule_engine->process_rules($context);

        // Execute rule actions
        $results = $this->rule_engine->execute_rules($matched_rules, $context);

        return array(
            'context' => $context,
            'matched_rules' => $matched_rules,
            'results' => $results
        );
    }

    public function render_benefits($type, $data) {
        return $this->template_engine->resolve_template($type, $data);
    }

    private function fetch_benefit_data($context) {
        $user_id = $context['user']['id'] ?? 0;
        
        if (!$user_id) {
            return array();
        }

        // Check cache first
        $cache_key = 'benefits_data_' . $user_id;
        $cached = get_transient($cache_key);
        
        if ($cached !== false) {
            return $cached;
        }

        // Fetch from API
        $data = $this->api_manager->fetch_data('benefits', array('user_id' => $user_id));

        if (!is_wp_error($data)) {
            // Cache for 1 hour
            set_transient($cache_key, $data, HOUR_IN_SECONDS);
        }

        return $data;
    }

    public function clear_cache($user_id = null) {
        if ($user_id) {
            delete_transient('benefits_data_' . $user_id);
        } else {
            // Clear all benefits cache
            global $wpdb;
            $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_benefits_data_%'");
        }
    }
}
