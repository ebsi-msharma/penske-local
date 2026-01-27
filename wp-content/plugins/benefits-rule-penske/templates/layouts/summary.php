<?php
/**
 * Summary layout template
 */

defined('ABSPATH') || exit;

if (!isset($benefits)) {
    return;
}
?>

<div class="benefits-summary-layout">
    <div class="summary-header">
        <h2>Your Benefits Summary</h2>
        <button class="refresh-benefits button">Refresh Benefits</button>
    </div>
    
    <?php if (!empty($benefits['matched_rules'])): ?>
        <div class="matched-rules">
            <?php foreach ($benefits['matched_rules'] as $rule): ?>
                <div class="benefit-card">
                    <div class="benefit-card-header">
                        <h3><?php echo esc_html($rule->name); ?></h3>
                    </div>
                    <div class="benefit-card-body">
                        <p><?php echo esc_html($rule->description); ?></p>
                    </div>
                    <div class="benefit-card-footer">
                        <small>Priority: <?php echo esc_html($rule->priority); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="benefits-empty">
            <p>No benefits found for your profile.</p>
            <p>Please contact HR for assistance.</p>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($benefits['context'])): ?>
        <div class="benefits-context mt-20">
            <details>
                <summary>View Context Details</summary>
                <pre><?php echo esc_html(print_r($benefits['context'], true)); ?></pre>
            </details>
        </div>
    <?php endif; ?>
</div>
