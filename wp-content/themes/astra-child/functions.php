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
 * Enqueue styles and scripts
 */
function child_enqueue_styles() {

	// Enqueue Bootstrap CSS
	wp_enqueue_style( 'bootstrap-css', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css', array(), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );
	
	// Enqueue Custom CSS
	wp_enqueue_style( 'custom-css', get_stylesheet_directory_uri() . '/assets/css/custom.css', array(), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

	// Enqueue child theme CSS
	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css', 'bootstrap-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

	// Enqueue Bootstrap JS (requires jQuery)
	wp_enqueue_script( 'bootstrap-js', get_stylesheet_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), CHILD_THEME_ASTRA_CHILD_VERSION, true );

	// Enqueue Custom JS (requires jQuery)
	wp_enqueue_script( 'custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('jquery'), CHILD_THEME_ASTRA_CHILD_VERSION, true );
	
	// Enqueue Google Fonts
	wp_enqueue_style( 'google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap', array(), null );

}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

/**
 * Add custom styles for Benefits Summary page
 */
function benefits_summary_custom_styles() {
	if ( is_page_template( 'page-templates/benefits-summary.php' ) ) { ?>
		<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;400;600;700&display=swap" rel="stylesheet">
		<?php
	}
}
add_action( 'wp_head', 'benefits_summary_custom_styles' );

//remove wp logo from admin bar
function remove_wp_logo() {
	global $wp_admin_bar;
	$wp_admin_bar->remove_node('wp-logo');
}
add_action('wp_before_admin_bar_render', 'remove_wp_logo');