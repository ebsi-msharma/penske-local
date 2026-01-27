<?php
/**
 * Plugin Name: Benefits Rule Penske
 * Plugin URI: https://www.penskeautomotive.com/
 * Description: A comprehensive rule-based engine for managing and displaying employee benefits dynamically
 * Version: 1.0.0
 * Author: Infogain Penske Team
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: benefits-rule-penske
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Plugin version
 */
define('BENEFITS_RULE_ENGINE_VERSION', '1.0.0');
define('BENEFITS_RULE_ENGINE_PATH', plugin_dir_path(__FILE__));
define('BENEFITS_RULE_ENGINE_URL', plugin_dir_url(__FILE__));
define('BENEFITS_RULE_ENGINE_BASENAME', plugin_basename(__FILE__));

/**
 * The code that runs during plugin activation.
 */
function activate_benefits_rule_engine() {
    require_once BENEFITS_RULE_ENGINE_PATH . 'includes/class-activator.php';
    Benefits_Rule_Engine_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_benefits_rule_engine() {
    require_once BENEFITS_RULE_ENGINE_PATH . 'includes/class-deactivator.php';
    Benefits_Rule_Engine_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_benefits_rule_engine');
register_deactivation_hook(__FILE__, 'deactivate_benefits_rule_engine');

/**
 * The core plugin class
 */
require BENEFITS_RULE_ENGINE_PATH . 'includes/class-plugin.php';

/**
 * Begins execution of the plugin.
 */
function run_benefits_rule_engine() {
    $plugin = new Benefits_Rule_Engine_Plugin();
    $plugin->run();
}
run_benefits_rule_engine();
