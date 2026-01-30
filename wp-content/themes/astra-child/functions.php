<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

/**
 * Define Constants
 */
define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue styles
 */
function child_enqueue_styles() {

	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

/* =========================================
 * Plan Comparison Shortcode
 * Shortcode: [plan_comparison]
 * ========================================= */

 function wp_plan_comparison_shortcode() {
    ob_start();

    // Load template file
    get_template_part('plan-comparison');
    return ob_get_clean();
}
add_shortcode('plan_comparison', 'wp_plan_comparison_shortcode');

/* Enqueue CSS */
function wp_plan_comparison_assets() {
    wp_enqueue_style( 'plan-comparison-css', get_stylesheet_directory_uri(). '/css/plan-comparison.css', [], '1.0' );
}
add_action('wp_enqueue_scripts', 'wp_plan_comparison_assets');