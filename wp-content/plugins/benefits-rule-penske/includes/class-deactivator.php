<?php
/**
 * Fired during plugin deactivation.
 */

class Benefits_Rule_Engine_Deactivator {

    public static function deactivate() {
        // Clear scheduled hooks if any
        wp_clear_scheduled_hook('benefits_rule_engine_cleanup');
        
        // Clear cache
        wp_cache_flush();
        
        // Additional cleanup tasks can be added here
    }
}
