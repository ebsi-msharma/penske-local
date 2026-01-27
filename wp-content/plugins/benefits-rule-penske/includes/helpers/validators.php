<?php
/**
 * Validation helper functions
 */

class Benefits_Validators {

    public static function validate_rule_data($data) {
        $errors = array();

        if (empty($data['name'])) {
            $errors[] = 'Rule name is required.';
        }

        if (isset($data['priority']) && !is_numeric($data['priority'])) {
            $errors[] = 'Priority must be a number.';
        }

        if (isset($data['status']) && !in_array($data['status'], array('active', 'inactive'))) {
            $errors[] = 'Invalid status value.';
        }

        return $errors;
    }

    public static function validate_template_data($data) {
        $errors = array();

        if (empty($data['name'])) {
            $errors[] = 'Template name is required.';
        }

        if (empty($data['type'])) {
            $errors[] = 'Template type is required.';
        }

        if (empty($data['content'])) {
            $errors[] = 'Template content is required.';
        }

        return $errors;
    }

    public static function validate_condition($condition) {
        if (empty($condition['field'])) {
            return false;
        }

        if (empty($condition['operator'])) {
            return false;
        }

        $valid_operators = array('equals', 'not_equals', 'greater_than', 'less_than', 'contains', 'in');
        if (!in_array($condition['operator'], $valid_operators)) {
            return false;
        }

        return true;
    }

    public static function validate_action($action) {
        if (empty($action['type'])) {
            return false;
        }

        $valid_types = array('show_template', 'assign_benefit', 'send_notification', 'redirect', 'custom');
        if (!in_array($action['type'], $valid_types)) {
            return false;
        }

        return true;
    }

    public static function validate_email($email) {
        return is_email($email);
    }

    public static function validate_url($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function validate_date($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}
