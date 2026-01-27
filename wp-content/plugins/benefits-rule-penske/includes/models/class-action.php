<?php
/**
 * Action model
 */

class Benefits_Action {

    public $type;
    public $value;
    public $params;

    public function __construct($data = array()) {
        if (!empty($data)) {
            $this->fill($data);
        }
    }

    public function fill($data) {
        $this->type = isset($data['type']) ? sanitize_text_field($data['type']) : '';
        $this->value = isset($data['value']) ? $data['value'] : '';
        $this->params = isset($data['params']) ? $data['params'] : array();
    }

    public function to_array() {
        return array(
            'type' => $this->type,
            'value' => $this->value,
            'params' => $this->params
        );
    }

    public function get_available_types() {
        return array(
            'show_template' => 'Show Template',
            'assign_benefit' => 'Assign Benefit',
            'send_notification' => 'Send Notification',
            'redirect' => 'Redirect',
            'custom' => 'Custom Action'
        );
    }
}
