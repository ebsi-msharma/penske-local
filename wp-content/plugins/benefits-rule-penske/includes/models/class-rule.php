<?php
/**
 * Rule model
 */

class Benefits_Rule {

    public $id;
    public $name;
    public $description;
    public $actions;
    public $priority;
    public $status;
    public $benefit_type;
    public $retirement_plan_code;
    public $bargaining_unit_code;
    public $health_plan_code;
    public $division_code;
    public $payroll_code;
    public $location_code;
    public $abbreviation_code;
    public $work_status_code;
    public $created_at;
    public $updated_at;

    public function __construct($data = array()) {
        if (!empty($data)) {
            $this->fill($data);
        }
    }

    public function fill($data) {
        $this->id = isset($data['bfe_id']) ? intval($data['bfe_id']) : 0;
        $this->name = isset($data['bfe_name']) ? sanitize_text_field($data['bfe_name']) : '';
        $this->description = isset($data['bfe_description']) ? sanitize_textarea_field($data['bfe_description']) : '';
        $this->actions = isset($data['bfe_actions']) ? maybe_unserialize($data['bfe_actions']) : array();
        $this->priority = isset($data['bfe_priority']) ? intval($data['bfe_priority']) : 0;
        $this->status = isset($data['bfe_status']) ? sanitize_text_field($data['bfe_status']) : 'active';
        $this->benefit_type = isset($data['bfe_benefit_type']) ? sanitize_text_field($data['bfe_benefit_type']) : '';
        $this->retirement_plan_code = isset($data['bfe_retirement_plan_code']) ? sanitize_text_field($data['bfe_retirement_plan_code']) : '';
        $this->bargaining_unit_code = isset($data['bfe_bargaining_unit_code']) ? sanitize_text_field($data['bfe_bargaining_unit_code']) : '';
        $this->health_plan_code = isset($data['bfe_health_plan_code']) ? sanitize_text_field($data['bfe_health_plan_code']) : '';
        $this->division_code = isset($data['bfe_division_code']) ? sanitize_text_field($data['bfe_division_code']) : '';
        $this->payroll_code = isset($data['bfe_payroll_code']) ? sanitize_text_field($data['bfe_payroll_code']) : '';
        $this->location_code = isset($data['bfe_location_code']) ? sanitize_text_field($data['bfe_location_code']) : '';
        $this->abbreviation_code = isset($data['bfe_abbreviation_code']) ? sanitize_text_field($data['bfe_abbreviation_code']) : '';
        $this->work_status_code = isset($data['bfe_work_status_code']) ? sanitize_text_field($data['bfe_work_status_code']) : '';
        $this->created_at = isset($data['bfe_created_at']) ? $data['bfe_created_at'] : '';
        $this->updated_at = isset($data['bfe_updated_at']) ? $data['bfe_updated_at'] : '';
    }

    public function to_array() {
        return array(
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'actions' => $this->actions,
            'priority' => $this->priority,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        );
    }

    public function is_active() {
        return $this->status === 'active';
    }
}
