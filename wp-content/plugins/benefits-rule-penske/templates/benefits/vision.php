<?php
/**
 * Vision benefits template
 */

defined('ABSPATH') || exit;
?>

<div class="benefit-detail vision-benefit">
    <h2>Vision Benefits</h2>
    
    <div class="benefit-info">
        <div class="info-item">
            <label>Plan Name:</label>
            <div class="value">{{plan_name}}</div>
        </div>
        
        <div class="info-item">
            <label>Monthly Premium:</label>
            <div class="value">{{premium}}</div>
        </div>
        
        <div class="info-item">
            <label>Eye Exam Coverage:</label>
            <div class="value">{{exam_coverage}}</div>
        </div>
        
        <div class="info-item">
            <label>Frames Allowance:</label>
            <div class="value">{{frames_allowance}}</div>
        </div>
        
        <div class="info-item">
            <label>Lenses Coverage:</label>
            <div class="value">{{lenses_coverage}}</div>
        </div>
        
        <div class="info-item">
            <label>Contacts Allowance:</label>
            <div class="value">{{contacts_allowance}}</div>
        </div>
    </div>
    
    <div class="benefit-details mt-20">
        <h3>Plan Details</h3>
        <p>{{plan_description}}</p>
    </div>
</div>
