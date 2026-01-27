<?php
/**
 * Template Tokens Configuration
 */

defined('ABSPATH') || exit;

$template_tokens = array(
    'user' => array(
        '{{user_id}}' => 'User ID',
        '{{user_name}}' => 'User Name',
        '{{user_email}}' => 'User Email',
        '{{display_name}}' => 'Display Name'
    ),
    
    'employee' => array(
        '{{employee_id}}' => 'Employee ID',
        '{{department}}' => 'Department',
        '{{location}}' => 'Location',
        '{{hire_date}}' => 'Hire Date',
        '{{job_title}}' => 'Job Title'
    ),
    
    'medical' => array(
        '{{plan_name}}' => 'Plan Name',
        '{{coverage}}' => 'Coverage Type',
        '{{premium}}' => 'Monthly Premium',
        '{{deductible}}' => 'Deductible',
        '{{out_of_pocket_max}}' => 'Out-of-Pocket Maximum',
        '{{network}}' => 'Network',
        '{{plan_description}}' => 'Plan Description'
    ),
    
    'dental' => array(
        '{{plan_name}}' => 'Plan Name',
        '{{coverage}}' => 'Coverage Type',
        '{{premium}}' => 'Monthly Premium',
        '{{annual_max}}' => 'Annual Maximum',
        '{{preventive_coverage}}' => 'Preventive Care Coverage',
        '{{basic_coverage}}' => 'Basic Services Coverage',
        '{{plan_description}}' => 'Plan Description'
    ),
    
    'vision' => array(
        '{{plan_name}}' => 'Plan Name',
        '{{premium}}' => 'Monthly Premium',
        '{{exam_coverage}}' => 'Eye Exam Coverage',
        '{{frames_allowance}}' => 'Frames Allowance',
        '{{lenses_coverage}}' => 'Lenses Coverage',
        '{{contacts_allowance}}' => 'Contacts Allowance',
        '{{plan_description}}' => 'Plan Description'
    ),
    
    'life' => array(
        '{{plan_type}}' => 'Plan Type',
        '{{coverage_amount}}' => 'Coverage Amount',
        '{{premium}}' => 'Monthly Premium',
        '{{beneficiary}}' => 'Beneficiary',
        '{{add_coverage}}' => 'AD&D Coverage',
        '{{policy_number}}' => 'Policy Number',
        '{{plan_description}}' => 'Plan Description'
    ),
    
    'system' => array(
        '{{current_date}}' => 'Current Date',
        '{{current_year}}' => 'Current Year',
        '{{site_name}}' => 'Site Name',
        '{{site_url}}' => 'Site URL'
    )
);

return $template_tokens;
