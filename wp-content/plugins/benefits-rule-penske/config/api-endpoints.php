<?php
/**
 * API Endpoints Configuration
 */

defined('ABSPATH') || exit;

$api_endpoints = array(
    'benefits' => array(
        'url' => 'https://api.example.com/benefits',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'user_benefits' => array(
        'url' => 'https://api.example.com/users/{user_id}/benefits',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'medical_plans' => array(
        'url' => 'https://api.example.com/plans/medical',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'dental_plans' => array(
        'url' => 'https://api.example.com/plans/dental',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'vision_plans' => array(
        'url' => 'https://api.example.com/plans/vision',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'life_plans' => array(
        'url' => 'https://api.example.com/plans/life',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'employee_data' => array(
        'url' => 'https://api.example.com/employees/{employee_id}',
        'method' => 'GET',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    ),
    
    'update_enrollment' => array(
        'url' => 'https://api.example.com/enrollment',
        'method' => 'POST',
        'auth' => 'Bearer YOUR_API_KEY_HERE',
        'timeout' => 30
    )
);

return $api_endpoints;
