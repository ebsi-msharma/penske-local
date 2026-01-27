<?php
/**
 * Final output renderer
 */

class Benefits_Renderer {

    private $template_engine;

    public function __construct() {
        $this->template_engine = new Benefits_Template_Engine();
    }

    public function render_summary($benefits, $layout = 'summary') {
        $template_path = BENEFITS_RULE_ENGINE_PATH . 'templates/layouts/' . $layout . '.php';

        if (!file_exists($template_path)) {
            return $this->render_default_summary($benefits);
        }

        ob_start();
        include $template_path;
        return ob_get_clean();
    }

    public function render_detail($benefits, $type) {
        return $this->template_engine->resolve_template($type, $benefits['context']);
    }

    private function render_default_summary($benefits) {
        $output = '<div class="benefits-summary">';
        $output .= '<h2>Your Benefits Summary</h2>';

        if (!empty($benefits['matched_rules'])) {
            $output .= '<div class="matched-rules">';
            foreach ($benefits['matched_rules'] as $rule) {
                $output .= '<div class="benefit-rule">';
                $output .= '<h3>' . esc_html($rule->name) . '</h3>';
                $output .= '<p>' . esc_html($rule->description) . '</p>';
                $output .= '</div>';
            }
            $output .= '</div>';
        } else {
            $output .= '<p>No benefits found for your profile.</p>';
        }

        $output .= '</div>';

        return $output;
    }
}
