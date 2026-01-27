<?php
/**
 * Fired when the plugin is uninstalled.
 */

// If uninstall not called from WordPress, then exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Delete plugin tables
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}benefits_rules");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}benefits_templates");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}benefits_logs");

// Delete plugin options
delete_option('benefits_rule_engine_version');
delete_option('benefits_rule_engine_settings');

// Clear any cached data
wp_cache_flush();
