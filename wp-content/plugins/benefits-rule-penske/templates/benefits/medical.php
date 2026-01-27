<?php
/**
 * Medical benefits template
 */

defined('ABSPATH') || exit;
?>

<div class="benefit-detail medical-benefit">
    <h2>Medical Benefits</h2>
    
    <div class="benefit-info">
        <div class="info-item">
            <label>Plan Name:</label>
            <div class="value">{{plan_name}}</div>
        </div>
        
        <div class="info-item">
            <label>Coverage Type:</label>
            <div class="value">{{coverage}}</div>
        </div>
        
        <div class="info-item">
            <label>Monthly Premium:</label>
            <div class="value">{{premium}}</div>
        </div>
        
        <div class="info-item">
            <label>Deductible:</label>
            <div class="value">{{deductible}}</div>
        </div>
        
        <div class="info-item">
            <label>Out-of-Pocket Max:</label>
            <div class="value">{{out_of_pocket_max}}</div>
        </div>
        
        <div class="info-item">
            <label>Network:</label>
            <div class="value">{{network}}</div>
        </div>
    </div>
    
    <div class="benefit-details mt-20">
        <h3>Plan Details</h3>
        <p>{{plan_description}}</p>
    </div>
</div>
