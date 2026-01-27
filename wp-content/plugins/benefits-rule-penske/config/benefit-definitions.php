<?php
/**
 * Benefit Definitions Configuration
 */

defined('ABSPATH') || exit;

$benefit_definitions = array(
    'medical' => array(
        'name' => 'Medical Insurance',
        'description' => 'Comprehensive health insurance coverage',
        'category' => 'health',
        'priority' => 1,
        'fields' => array(
            'plan_name',
            'coverage',
            'premium',
            'deductible',
            'out_of_pocket_max',
            'network'
        )
    ),
    
    'dental' => array(
        'name' => 'Dental Insurance',
        'description' => 'Dental care coverage',
        'category' => 'health',
        'priority' => 2,
        'fields' => array(
            'plan_name',
            'coverage',
            'premium',
            'annual_max',
            'preventive_coverage',
            'basic_coverage'
        )
    ),
    
    'vision' => array(
        'name' => 'Vision Insurance',
        'description' => 'Eye care and vision coverage',
        'category' => 'health',
        'priority' => 3,
        'fields' => array(
            'plan_name',
            'premium',
            'exam_coverage',
            'frames_allowance',
            'lenses_coverage',
            'contacts_allowance'
        )
    ),
    
    'life' => array(
        'name' => 'Life Insurance',
        'description' => 'Life and AD&D insurance coverage',
        'category' => 'insurance',
        'priority' => 4,
        'fields' => array(
            'plan_type',
            'coverage_amount',
            'premium',
            'beneficiary',
            'add_coverage',
            'policy_number'
        )
    ),
    
    '401k' => array(
        'name' => '401(k) Retirement Plan',
        'description' => 'Retirement savings plan',
        'category' => 'retirement',
        'priority' => 5,
        'fields' => array(
            'contribution_rate',
            'employer_match',
            'vesting_schedule',
            'current_balance'
        )
    ),
    
    'pto' => array(
        'name' => 'Paid Time Off',
        'description' => 'Vacation and sick leave',
        'category' => 'time_off',
        'priority' => 6,
        'fields' => array(
            'annual_allowance',
            'accrual_rate',
            'current_balance',
            'carryover_limit'
        )
    ),
    
    'disability' => array(
        'name' => 'Disability Insurance',
        'description' => 'Short and long term disability coverage',
        'category' => 'insurance',
        'priority' => 7,
        'fields' => array(
            'std_coverage',
            'ltd_coverage',
            'waiting_period',
            'benefit_period'
        )
    ),
    
    'hsa' => array(
        'name' => 'Health Savings Account',
        'description' => 'Tax-advantaged medical savings account',
        'category' => 'health',
        'priority' => 8,
        'fields' => array(
            'annual_limit',
            'employer_contribution',
            'current_balance'
        )
    )
);

return $benefit_definitions;
