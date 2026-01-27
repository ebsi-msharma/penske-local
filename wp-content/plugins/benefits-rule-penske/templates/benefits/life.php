<?php
/**
 * Life insurance benefits template
 */

defined('ABSPATH') || exit;
?>

<div class="benefit-detail life-benefit">
    <h2>Life Insurance Benefits</h2>
    
    <div class="benefit-info">
        <div class="info-item">
            <label>Plan Type:</label>
            <div class="value">{{plan_type}}</div>
        </div>
        
        <div class="info-item">
            <label>Coverage Amount:</label>
            <div class="value">{{coverage_amount}}</div>
        </div>
        
        <div class="info-item">
            <label>Monthly Premium:</label>
            <div class="value">{{premium}}</div>
        </div>
        
        <div class="info-item">
            <label>Beneficiary:</label>
            <div class="value">{{beneficiary}}</div>
        </div>
        
        <div class="info-item">
            <label>AD&D Coverage:</label>
            <div class="value">{{add_coverage}}</div>
        </div>
        
        <div class="info-item">
            <label>Policy Number:</label>
            <div class="value">{{policy_number}}</div>
        </div>
    </div>
    
    <div class="benefit-details mt-20">
        <h3>Plan Details</h3>
        <p>{{plan_description}}</p>
    </div>
</div>
