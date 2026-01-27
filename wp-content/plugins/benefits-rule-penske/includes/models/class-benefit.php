<?php
/**
 * Benefit model
 */

class Benefits_Benefit {

    public $id;
    public $type;
    public $name;
    public $description;
    public $data;
    public $user_id;

    public function __construct($data = array()) {
        if (!empty($data)) {
            $this->fill($data);
        }
    }

    public function fill($data) {
        $this->id = isset($data['id']) ? intval($data['id']) : 0;
        $this->type = isset($data['type']) ? sanitize_text_field($data['type']) : '';
        $this->name = isset($data['name']) ? sanitize_text_field($data['name']) : '';
        $this->description = isset($data['description']) ? sanitize_textarea_field($data['description']) : '';
        $this->data = isset($data['data']) ? $data['data'] : array();
        $this->user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
    }

    public function to_array() {
        return array(
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'description' => $this->description,
            'data' => $this->data,
            'user_id' => $this->user_id
        );
    }

    public function get_value($key) {
        return isset($this->data[$key]) ? $this->data[$key] : null;
    }

    public function set_value($key, $value) {
        $this->data[$key] = $value;
    }
}
