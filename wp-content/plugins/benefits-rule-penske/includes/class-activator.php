<?php
/**
 * Fired during plugin activation.
 */

class Benefits_Rule_Engine_Activator {

    public static function activate() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        // Rules table
        $table_rules = $wpdb->prefix . 'benefits_rules';
        
        // Check if table exists
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_rules'") === $table_rules;
        
        if (!$table_exists) {
            $sql_rules = "CREATE TABLE $table_rules (
                bfe_id bigint(20) NOT NULL AUTO_INCREMENT,
                bfe_name varchar(255) NOT NULL,
                bfe_description text,
                bfe_actions longtext,
                bfe_status varchar(20) DEFAULT 'active',
                bfe_benefit_type varchar(100) DEFAULT NULL,
                bfe_retirement_plan_code varchar(100) DEFAULT NULL,
                bfe_bargaining_unit_code varchar(100) DEFAULT NULL,
                bfe_health_plan_code varchar(100) DEFAULT NULL,
                bfe_division_code varchar(100) DEFAULT NULL,
                bfe_payroll_code varchar(100) DEFAULT NULL,
                bfe_location_code varchar(100) DEFAULT NULL,
                bfe_abbreviation_code varchar(100) DEFAULT NULL,
                bfe_work_status_code varchar(100) DEFAULT NULL,
                bfe_created_at datetime DEFAULT CURRENT_TIMESTAMP,
                bfe_updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY  (bfe_id),
                KEY bfe_status (bfe_status)
            ) $charset_collate;";

            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            dbDelta($sql_rules);
        }

        // Logs table
        $table_logs = $wpdb->prefix . 'benefits_logs';
        
        // Check if table exists
        $table_logs_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_logs'") === $table_logs;
        
        if (!$table_logs_exists) {
            $sql_logs = "CREATE TABLE $table_logs (
                bfl_id bigint(20) NOT NULL AUTO_INCREMENT,
                bfl_rule_id bigint(20),
                bfl_user_id bigint(20),
                bfl_action varchar(100),
                bfl_context longtext,
                bfl_result longtext,
                bfl_created_at datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY  (bfl_id),
                KEY bfl_rule_id (bfl_rule_id),
                KEY bfl_user_id (bfl_user_id),
                KEY bfl_created_at (bfl_created_at)
            ) $charset_collate;";

            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            dbDelta($sql_logs);
        }
        
        // Templates table
        $table_templates = $wpdb->prefix . 'benefits_templates';
        
        // Check if table exists
        $table_templates_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_templates'") === $table_templates;
        
        if (!$table_templates_exists) {
            $sql_templates = "CREATE TABLE $table_templates (
                bft_id bigint(20) NOT NULL AUTO_INCREMENT,
                bft_name varchar(255) NOT NULL,
                bft_slug varchar(255) NOT NULL,
                bft_category varchar(100),
                bft_content longtext,
                bft_template_data longtext,
                bft_status varchar(20) DEFAULT 'active',
                bft_created_at datetime DEFAULT CURRENT_TIMESTAMP,
                bft_updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY  (bft_id),
                KEY bft_slug (bft_slug),
                KEY bft_category (bft_category),
                KEY bft_status (bft_status)
            ) $charset_collate;";

            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            dbDelta($sql_templates);
        }
        
        // Set plugin version
        update_option('benefits_rule_engine_version', BENEFITS_RULE_ENGINE_VERSION);
        
        // Create Benefits Rules page
        self::create_benefits_page();
    }
    
    /**
     * Create Benefits Rules page automatically
     */
    private static function create_benefits_page() {
        // First, ensure the template file exists
        self::create_template_file();
        
        // Check if page already exists
        $page_check = get_page_by_path('benefits-summary', OBJECT, 'page');
        
        if (!$page_check) {
            // Create the page
            $page_data = array(
                'post_title'    => 'Benefits Summary',
                'post_name'     => 'benefits-summary',
                'post_content'  => '[benefits_summary]', // Shortcode placeholder
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_author'   => 1,
                'comment_status' => 'closed',
                'ping_status'   => 'closed'
            );
            
            $page_id = wp_insert_post($page_data);
            
            if ($page_id && !is_wp_error($page_id)) {
                // Store the page ID in options for future reference
                update_option('benefits_rules_page_id', $page_id);
                
                // Set the custom template
                update_post_meta($page_id, '_wp_page_template', 'page-templates/benefits-summary.php');
            }
        } else {
            // Page exists, store its ID
            update_option('benefits_rules_page_id', $page_check->ID);
        }
    }
    
    /**
     * Create the template file in Astra child theme
     */
    private static function create_template_file() {
        // Path to Astra child theme
        $theme_dir = get_stylesheet_directory();
        $template_dir = $theme_dir . '/page-templates';
        $template_file = $template_dir . '/benefits-summary.php';
        
        // Check if file already exists
        if (file_exists($template_file)) {
            return;
        }
        
        // Create page-templates directory if it doesn't exist
        if (!file_exists($template_dir)) {
            wp_mkdir_p($template_dir);
        }
        
        // Path to template source in plugin
        $source_template = BENEFITS_RULE_ENGINE_PATH . 'templates/page-template-benefits-summary.php';
        
        // Check if source template exists
        if (!file_exists($source_template)) {
            return;
        }
        
        // Copy the template file from plugin to theme
        copy($source_template, $template_file);
    }
}
