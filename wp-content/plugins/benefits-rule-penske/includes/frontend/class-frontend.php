<?php
/**
 * Frontend assets loader
 */

class Benefits_Rule_Engine_Frontend {

    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    public function enqueue_styles() {
        wp_enqueue_style(
            $this->plugin_name,
            BENEFITS_RULE_ENGINE_URL . 'assets/frontend/frontend.css',
            array(),
            $this->version
        );
    }

    public function enqueue_scripts() {
        wp_enqueue_script(
            $this->plugin_name,
            BENEFITS_RULE_ENGINE_URL . 'assets/frontend/benefits-render.js',
            array('jquery'),
            $this->version,
            true
        );

        wp_localize_script($this->plugin_name, 'benefitsFrontend', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('benefits_frontend_nonce')
        ));
    }
}
