<?php
/**
 * Sanitization helper functions
 */

class Benefits_Sanitizers {

    public static function sanitize_rule_data($data) {
        $sanitized = array();

        if (isset($data['name'])) {
            $sanitized['name'] = sanitize_text_field($data['name']);
        }

        if (isset($data['description'])) {
            $sanitized['description'] = sanitize_textarea_field($data['description']);
        }

        if (isset($data['priority'])) {
            $sanitized['priority'] = intval($data['priority']);
        }

        if (isset($data['status'])) {
            $sanitized['status'] = sanitize_text_field($data['status']);
        }

        if (isset($data['conditions'])) {
            $sanitized['conditions'] = self::sanitize_conditions($data['conditions']);
        }

        if (isset($data['actions'])) {
            $sanitized['actions'] = self::sanitize_actions($data['actions']);
        }

        return $sanitized;
    }

    public static function sanitize_template_data($data) {
        $sanitized = array();

        if (isset($data['name'])) {
            $sanitized['name'] = sanitize_text_field($data['name']);
        }

        if (isset($data['type'])) {
            $sanitized['type'] = sanitize_text_field($data['type']);
        }

        if (isset($data['content'])) {
            $sanitized['content'] = wp_kses_post($data['content']);
        }

        if (isset($data['status'])) {
            $sanitized['status'] = sanitize_text_field($data['status']);
        }

        if (isset($data['tokens'])) {
            $sanitized['tokens'] = self::sanitize_array($data['tokens']);
        }

        return $sanitized;
    }

    public static function sanitize_conditions($conditions) {
        if (!is_array($conditions)) {
            return array();
        }

        $sanitized = array();

        foreach ($conditions as $key => $condition) {
            if (is_array($condition)) {
                $sanitized[$key] = self::sanitize_condition($condition);
            } else {
                $sanitized[$key] = sanitize_text_field($condition);
            }
        }

        return $sanitized;
    }

    public static function sanitize_condition($condition) {
        $sanitized = array();

        if (isset($condition['field'])) {
            $sanitized['field'] = sanitize_text_field($condition['field']);
        }

        if (isset($condition['operator'])) {
            $sanitized['operator'] = sanitize_text_field($condition['operator']);
        }

        if (isset($condition['value'])) {
            $sanitized['value'] = sanitize_text_field($condition['value']);
        }

        return $sanitized;
    }

    public static function sanitize_actions($actions) {
        if (!is_array($actions)) {
            return array();
        }

        $sanitized = array();

        foreach ($actions as $key => $action) {
            if (is_array($action)) {
                $sanitized[$key] = self::sanitize_action($action);
            } else {
                $sanitized[$key] = sanitize_text_field($action);
            }
        }

        return $sanitized;
    }

    public static function sanitize_action($action) {
        $sanitized = array();

        if (isset($action['type'])) {
            $sanitized['type'] = sanitize_text_field($action['type']);
        }

        if (isset($action['value'])) {
            $sanitized['value'] = sanitize_text_field($action['value']);
        }

        if (isset($action['params'])) {
            $sanitized['params'] = self::sanitize_array($action['params']);
        }

        return $sanitized;
    }

    public static function sanitize_array($array) {
        if (!is_array($array)) {
            return array();
        }

        $sanitized = array();

        foreach ($array as $key => $value) {
            $key = sanitize_key($key);
            
            if (is_array($value)) {
                $sanitized[$key] = self::sanitize_array($value);
            } else {
                $sanitized[$key] = sanitize_text_field($value);
            }
        }

        return $sanitized;
    }
}
