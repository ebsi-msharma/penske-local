<?php
/**
 * Template model
 */

class Benefits_Template {

    public $id;
    public $name;
    public $type;
    public $content;
    public $tokens;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($data = array()) {
        if (!empty($data)) {
            $this->fill($data);
        }
    }

    public function fill($data) {
        $this->id = isset($data['bft_id']) ? intval($data['bft_id']) : 0;
        $this->name = isset($data['bft_name']) ? sanitize_text_field($data['bft_name']) : '';
        $this->type = isset($data['bft_category']) ? sanitize_text_field($data['bft_category']) : '';
        $this->content = isset($data['bft_content']) ? $data['bft_content'] : '';
        $this->tokens = isset($data['bft_template_data']) ? maybe_unserialize($data['bft_template_data']) : array();
        $this->status = isset($data['bft_status']) ? sanitize_text_field($data['bft_status']) : 'active';
        $this->created_at = isset($data['bft_created_at']) ? $data['bft_created_at'] : '';
        $this->updated_at = isset($data['bft_updated_at']) ? $data['bft_updated_at'] : '';
    }

    public function to_array() {
        return array(
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'content' => $this->content,
            'tokens' => $this->tokens,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        );
    }

    public function is_active() {
        return $this->status === 'active';
    }

    public function get_tokens() {
        preg_match_all('/\{\{([^}]+)\}\}/', $this->content, $matches);
        return !empty($matches[1]) ? $matches[1] : array();
    }
}
