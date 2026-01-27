<?php
/**
 * Template resolution logic
 */

class Benefits_Template_Engine {

    private $template_db;

    public function __construct() {
        $this->template_db = new Benefits_Template_DB();
    }

    public function resolve_template($type, $data) {
        $template = $this->template_db->get_by_type($type);
        
        if (!$template) {
            return $this->get_default_template($type);
        }

        return $this->render_template($template, $data);
    }

    private function render_template($template, $data) {
        $content = $template->content;
        $tokens = maybe_unserialize($template->tokens);

        // Replace tokens with actual data
        foreach ($tokens as $token => $field) {
            $value = isset($data[$field]) ? $data[$field] : '';
            $content = str_replace('{{' . $token . '}}', $value, $content);
        }

        return $content;
    }

    private function get_default_template($type) {
        $template_path = BENEFITS_RULE_ENGINE_PATH . 'templates/benefits/' . $type . '.php';
        
        if (file_exists($template_path)) {
            ob_start();
            include $template_path;
            return ob_get_clean();
        }

        return '<p>No template found for: ' . esc_html($type) . '</p>';
    }

    public function get_available_tokens() {
        include BENEFITS_RULE_ENGINE_PATH . 'config/template-tokens.php';
        return isset($template_tokens) ? $template_tokens : array();
    }
}
