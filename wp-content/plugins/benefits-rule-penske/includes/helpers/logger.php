<?php
/**
 * Logging helper functions
 */

class Benefits_Logger {

    private static $log_file;
    private static $settings;

    public static function init() {
        self::$log_file = BENEFITS_RULE_ENGINE_PATH . 'logs/rule-execution.log';
        self::$settings = get_option('benefits_rule_engine_settings', array());
    }

    public static function log($message, $level = 'info', $context = array()) {
        if (!self::is_logging_enabled()) {
            return;
        }

        if (!self::$log_file) {
            self::init();
        }

        $timestamp = current_time('Y-m-d H:i:s');
        $log_entry = sprintf(
            "[%s] [%s] %s\n",
            $timestamp,
            strtoupper($level),
            $message
        );

        if (!empty($context)) {
            $log_entry .= "Context: " . json_encode($context) . "\n";
        }

        $log_entry .= str_repeat('-', 80) . "\n";

        file_put_contents(self::$log_file, $log_entry, FILE_APPEND);
    }

    public static function info($message, $context = array()) {
        self::log($message, 'info', $context);
    }

    public static function error($message, $context = array()) {
        self::log($message, 'error', $context);
    }

    public static function warning($message, $context = array()) {
        self::log($message, 'warning', $context);
    }

    public static function debug($message, $context = array()) {
        if (WP_DEBUG) {
            self::log($message, 'debug', $context);
        }
    }

    public static function rule_execution($rule, $context, $result) {
        $message = sprintf(
            'Rule "%s" (ID: %d) executed',
            $rule->name,
            $rule->id
        );

        $log_context = array(
            'rule_id' => $rule->id,
            'user_id' => get_current_user_id(),
            'result' => $result
        );

        self::log($message, 'info', $log_context);
    }

    public static function api_call($endpoint, $params, $response) {
        $message = sprintf('API call to %s', $endpoint);
        
        $log_context = array(
            'endpoint' => $endpoint,
            'params' => $params,
            'status' => is_wp_error($response) ? 'error' : 'success'
        );

        self::log($message, 'info', $log_context);
    }

    private static function is_logging_enabled() {
        return !empty(self::$settings['logging_enabled']);
    }

    public static function clear_logs() {
        if (file_exists(self::$log_file)) {
            file_put_contents(self::$log_file, '');
        }
    }

    public static function get_logs($lines = 100) {
        if (!file_exists(self::$log_file)) {
            return array();
        }

        $file = file(self::$log_file);
        return array_slice($file, -$lines);
    }
}

// Initialize logger
Benefits_Logger::init();
