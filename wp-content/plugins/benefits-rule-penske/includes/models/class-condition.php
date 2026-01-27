<?php
/**
 * Condition model
 */

class Benefits_Condition {

    public $field;
    public $operator;
    public $value;
    public $logic;

    public function __construct($data = array()) {
        if (!empty($data)) {
            $this->fill($data);
        }
    }

    public function fill($data) {
        $this->field = isset($data['field']) ? sanitize_text_field($data['field']) : '';
        $this->operator = isset($data['operator']) ? sanitize_text_field($data['operator']) : 'equals';
        $this->value = isset($data['value']) ? $data['value'] : '';
        $this->logic = isset($data['logic']) ? sanitize_text_field($data['logic']) : 'AND';
    }

    public function to_array() {
        return array(
            'field' => $this->field,
            'operator' => $this->operator,
            'value' => $this->value,
            'logic' => $this->logic
        );
    }

    public function get_available_operators() {
        return array(
            'equals' => 'Equals',
            'not_equals' => 'Not Equals',
            'greater_than' => 'Greater Than',
            'less_than' => 'Less Than',
            'contains' => 'Contains',
            'not_contains' => 'Does Not Contain',
            'in' => 'In',
            'not_in' => 'Not In'
        );
    }
}
