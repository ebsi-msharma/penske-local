<?php
/**
 * Main rule processor
 */

class Benefits_Rule_Engine {

    private $evaluator;
    private $repository;

    public function __construct() {
        $this->evaluator = new Benefits_Rule_Evaluator();
        $this->repository = new Benefits_Rule_Repository();
    }

    public function process_rules($context) {
        $rules = $this->repository->get_active_rules();
        $matched_rules = array();

        foreach ($rules as $rule) {
            if ($this->evaluator->evaluate($rule, $context)) {
                $matched_rules[] = $rule;
            }
        }

        // Sort by priority
        usort($matched_rules, function($a, $b) {
            return $b->priority - $a->priority;
        });

        return $matched_rules;
    }

    public function execute_rules($rules, $context) {
        $results = array();

        foreach ($rules as $rule) {
            $result = $this->execute_actions($rule->actions, $context);
            $results[$rule->id] = $result;
            
            // Log execution
            $this->log_execution($rule, $context, $result);
        }

        return $results;
    }

    private function execute_actions($actions, $context) {
        // Execute rule actions
        $output = array();
        
        foreach ($actions as $action) {
            $output[] = apply_filters('benefits_rule_action', $action, $context);
        }

        return $output;
    }

    private function log_execution($rule, $context, $result) {
        $log_db = new Benefits_Log_DB();
        $log_db->insert(array(
            'rule_id' => $rule->id,
            'user_id' => get_current_user_id(),
            'action' => 'execute',
            'context' => json_encode($context),
            'result' => json_encode($result)
        ));
    }
}
