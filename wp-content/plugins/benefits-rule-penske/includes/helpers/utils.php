<?php
/**
 * Utility helper functions
 */

if (!function_exists('benefits_get_user_context')) {
    function benefits_get_user_context($user_id = null) {
        $builder = new Benefits_Context_Builder();
        return $builder->build_context();
    }
}

if (!function_exists('benefits_format_currency')) {
    function benefits_format_currency($amount, $currency = 'USD') {
        return '$' . number_format($amount, 2);
    }
}

if (!function_exists('benefits_format_date')) {
    function benefits_format_date($date, $format = 'F j, Y') {
        return date($format, strtotime($date));
    }
}

if (!function_exists('benefits_get_rule_by_id')) {
    function benefits_get_rule_by_id($id) {
        $db = new Benefits_Rule_DB();
        return $db->get_by_id($id);
    }
}

if (!function_exists('benefits_get_template_by_type')) {
    function benefits_get_template_by_type($type) {
        $db = new Benefits_Template_DB();
        return $db->get_by_type($type);
    }
}

if (!function_exists('benefits_clear_user_cache')) {
    function benefits_clear_user_cache($user_id) {
        $orchestrator = new Benefits_Benefit_Orchestrator();
        $orchestrator->clear_cache($user_id);
    }
}

if (!function_exists('benefits_debug_log')) {
    function benefits_debug_log($message, $data = array()) {
        if (WP_DEBUG === true) {
            if (is_array($message) || is_object($message)) {
                error_log('Benefits Debug: ' . print_r($message, true));
            } else {
                error_log('Benefits Debug: ' . $message);
            }
            
            if (!empty($data)) {
                error_log('Benefits Data: ' . print_r($data, true));
            }
        }
    }
}

if (!function_exists('benefits_array_get')) {
    function benefits_array_get($array, $key, $default = null) {
        if (!is_array($array)) {
            return $default;
        }

        if (isset($array[$key])) {
            return $array[$key];
        }

        // Support dot notation for nested arrays
        if (strpos($key, '.') !== false) {
            $keys = explode('.', $key);
            $value = $array;

            foreach ($keys as $k) {
                if (!is_array($value) || !isset($value[$k])) {
                    return $default;
                }
                $value = $value[$k];
            }

            return $value;
        }

        return $default;
    }
}
