<?php
/**
 * Card layout template
 */

defined('ABSPATH') || exit;

if (!isset($benefits)) {
    return;
}
?>

<div class="benefits-card-layout">
    <?php if (!empty($benefits['matched_rules'])): ?>
        <div class="benefits-grid">
            <?php foreach ($benefits['matched_rules'] as $rule): ?>
                <article class="benefit-card">
                    <div class="benefit-card-header">
                        <h3><?php echo esc_html($rule->name); ?></h3>
                    </div>
                    <div class="benefit-card-body">
                        <p><?php echo esc_html($rule->description); ?></p>
                        
                        <?php if (!empty($rule->actions)): ?>
                            <div class="benefit-actions">
                                <a href="#" class="load-benefit-detail button" 
                                   data-benefit-type="<?php echo esc_attr($rule->id); ?>">
                                    View Details
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="benefit-card-footer">
                        <span class="benefit-status status-<?php echo esc_attr($rule->status); ?>">
                            <?php echo esc_html(ucfirst($rule->status)); ?>
                        </span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="benefits-empty">
            <p>No benefits available at this time.</p>
        </div>
    <?php endif; ?>
</div>
