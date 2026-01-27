<?php
/**
 * Dental benefits template
 */

defined('ABSPATH') || exit;
?>

<div class="benefit-detail dental-benefit">
    <h2>Dental Benefits</h2>
    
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
            <label>Annual Maximum:</label>
            <div class="value">{{annual_max}}</div>
        </div>
        
        <div class="info-item">
            <label>Preventive Care:</label>
            <div class="value">{{preventive_coverage}}</div>
        </div>
        
        <div class="info-item">
            <label>Basic Services:</label>
            <div class="value">{{basic_coverage}}</div>
        </div>
    </div>
    
    <div class="benefit-details mt-20">
        <h3>Plan Details</h3>
        <p>{{plan_description}}</p>
    </div>
</div>
