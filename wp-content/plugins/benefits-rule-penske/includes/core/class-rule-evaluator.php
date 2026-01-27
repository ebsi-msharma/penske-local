<?php
/**
 * Condition evaluation logic
 */

class Benefits_Rule_Evaluator {

    public function evaluate($rule, $context) {
        if (empty($rule->conditions)) {
            return true;
        }

        $conditions = maybe_unserialize($rule->conditions);
        
        return $this->evaluate_conditions($conditions, $context);
    }

    private function evaluate_conditions($conditions, $context) {
        $logic = isset($conditions['logic']) ? $conditions['logic'] : 'AND';
        $rules = isset($conditions['rules']) ? $conditions['rules'] : array();

        $results = array();
        foreach ($rules as $condition) {
            $results[] = $this->evaluate_single_condition($condition, $context);
        }

        if ($logic === 'AND') {
            return !in_array(false, $results);
        } else {
            return in_array(true, $results);
        }
    }

    private function evaluate_single_condition($condition, $context) {
        $field = $condition['field'];
        $operator = $condition['operator'];
        $value = $condition['value'];

        $context_value = $this->get_context_value($field, $context);

        switch ($operator) {
            case 'equals':
                return $context_value == $value;
            case 'not_equals':
                return $context_value != $value;
            case 'greater_than':
                return $context_value > $value;
            case 'less_than':
                return $context_value < $value;
            case 'contains':
                return strpos($context_value, $value) !== false;
            case 'in':
                return in_array($context_value, (array)$value);
            default:
                return false;
        }
    }

    private function get_context_value($field, $context) {
        if (isset($context[$field])) {
            return $context[$field];
        }
        return null;
    }
}
