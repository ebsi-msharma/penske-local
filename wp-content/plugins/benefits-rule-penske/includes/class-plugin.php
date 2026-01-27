<?php
/**
 * The core plugin class.
 */

class Benefits_Rule_Engine_Plugin {

    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        $this->version = BENEFITS_RULE_ENGINE_VERSION;
        $this->plugin_name = 'benefits-rule-engine';

        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_frontend_hooks();
    }

    private function load_dependencies() {
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/class-loader.php';
        
        // Core
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-rule-engine.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-rule-evaluator.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-rule-repository.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-template-engine.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-api-manager.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-data-mapper.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-context-builder.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/core/class-benefit-orchestrator.php';
        
        // Admin
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/admin/class-admin.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/admin/class-rules-ui.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/admin/class-rules-ajax.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/admin/class-templates-ui.php';
        
        // Frontend
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/frontend/class-frontend.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/frontend/class-shortcodes.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/frontend/class-renderer.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/frontend/class-rest-controller.php';
        
        // Models
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/models/class-rule.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/models/class-condition.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/models/class-action.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/models/class-benefit.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/models/class-template.php';
        
        // Repositories
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/repositories/class-rule-db.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/repositories/class-template-db.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/repositories/class-log-db.php';
        
        // Helpers
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/helpers/utils.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/helpers/validators.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/helpers/sanitizers.php';
        require_once BENEFITS_RULE_ENGINE_PATH . 'includes/helpers/logger.php';

        $this->loader = new Benefits_Rule_Engine_Loader();
    }

    private function define_admin_hooks() {
        $admin = new Benefits_Rule_Engine_Admin($this->get_plugin_name(), $this->get_version());
        $this->loader->add_action('admin_menu', $admin, 'add_admin_menu');
        $this->loader->add_action('admin_enqueue_scripts', $admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $admin, 'enqueue_scripts');
    }

    private function define_frontend_hooks() {
        $frontend = new Benefits_Rule_Engine_Frontend($this->get_plugin_name(), $this->get_version());
        $this->loader->add_action('wp_enqueue_scripts', $frontend, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $frontend, 'enqueue_scripts');
        
        $shortcodes = new Benefits_Rule_Engine_Shortcodes();
        $this->loader->add_action('init', $shortcodes, 'register_shortcodes');
    }

    public function run() {
        $this->loader->run();
    }

    public function get_plugin_name() {
        return $this->plugin_name;
    }

    public function get_version() {
        return $this->version;
    }

    public function get_loader() {
        return $this->loader;
    }
}
