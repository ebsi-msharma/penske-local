<?php
/**
 * Shortcodes registration
 */

class Benefits_Rule_Engine_Shortcodes {

    public function register_shortcodes() {
        add_shortcode('benefits_summary', array($this, 'benefits_summary_shortcode'));
        add_shortcode('benefit_detail', array($this, 'benefit_detail_shortcode'));
    }

    public function benefits_summary_shortcode($atts) {
        $atts = shortcode_atts(array(
            'user_id' => get_current_user_id(),
            'layout' => 'summary'
        ), $atts);

        if (!$atts['user_id']) {
            return '<p>Please log in to view your benefits.</p>';
        }

        $orchestrator = new Benefits_Benefit_Orchestrator();
        $benefits = $orchestrator->get_user_benefits($atts['user_id']);

        if (is_wp_error($benefits)) {
            return '<p>Error loading benefits: ' . esc_html($benefits->get_error_message()) . '</p>';
        }

        $renderer = new Benefits_Renderer();
        return $renderer->render_summary($benefits, $atts['layout']);
    }

    public function benefit_detail_shortcode($atts) {
        $atts = shortcode_atts(array(
            'type' => 'medical',
            'user_id' => get_current_user_id()
        ), $atts);

        if (!$atts['user_id']) {
            return '<p>Please log in to view benefit details.</p>';
        }

        $orchestrator = new Benefits_Benefit_Orchestrator();
        $benefits = $orchestrator->get_user_benefits($atts['user_id']);

        if (is_wp_error($benefits)) {
            return '<p>Error loading benefits: ' . esc_html($benefits->get_error_message()) . '</p>';
        }

        $renderer = new Benefits_Renderer();
        return $renderer->render_detail($benefits, $atts['type']);
    }
}
