<?php
/**
 * API to internal data mapping
 */

class Benefits_Data_Mapper {

    private $mapping_rules;

    public function __construct() {
        $this->mapping_rules = $this->get_mapping_rules();
    }

    public function map_api_data($api_data, $type = 'default') {
        if (!isset($this->mapping_rules[$type])) {
            return $api_data;
        }

        $mapping = $this->mapping_rules[$type];
        $mapped_data = array();

        foreach ($mapping as $internal_field => $api_field) {
            $mapped_data[$internal_field] = $this->extract_value($api_data, $api_field);
        }

        return $mapped_data;
    }

    private function extract_value($data, $path) {
        if (is_string($path)) {
            return isset($data[$path]) ? $data[$path] : null;
        }

        // Support nested paths like 'user.profile.name'
        if (strpos($path, '.') !== false) {
            $keys = explode('.', $path);
            $value = $data;
            
            foreach ($keys as $key) {
                if (isset($value[$key])) {
                    $value = $value[$key];
                } else {
                    return null;
                }
            }
            
            return $value;
        }

        return isset($data[$path]) ? $data[$path] : null;
    }

    private function get_mapping_rules() {
        return apply_filters('benefits_data_mapping_rules', array(
            'default' => array(
                'user_id' => 'id',
                'user_name' => 'name',
                'user_email' => 'email'
            ),
            'medical' => array(
                'plan_id' => 'medical_plan.id',
                'plan_name' => 'medical_plan.name',
                'coverage' => 'medical_plan.coverage',
                'premium' => 'medical_plan.premium'
            ),
            'dental' => array(
                'plan_id' => 'dental_plan.id',
                'plan_name' => 'dental_plan.name',
                'coverage' => 'dental_plan.coverage'
            )
        ));
    }
}
