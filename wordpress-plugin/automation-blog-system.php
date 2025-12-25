<?php
/**
 * Plugin Name: Automation Blog System
 * Plugin URI: https://yourdomain.com/
 * Description: Advanced automation plugin for blog system with n8n integration
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourdomain.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: automation-blog-system
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AUTOMATION_BLOG_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AUTOMATION_BLOG_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AUTOMATION_BLOG_VERSION', '1.0.0' );

// Load plugin files
require_once AUTOMATION_BLOG_PLUGIN_DIR . 'includes/admin-page.php';
require_once AUTOMATION_BLOG_PLUGIN_DIR . 'includes/post-meta.php';
require_once AUTOMATION_BLOG_PLUGIN_DIR . 'includes/api-endpoints.php';
require_once AUTOMATION_BLOG_PLUGIN_DIR . 'includes/google-sheets-integration.php';
require_once AUTOMATION_BLOG_PLUGIN_DIR . 'includes/helpers.php';

// Plugin activation
register_activation_hook( __FILE__, 'automation_blog_activate' );
function automation_blog_activate() {
	// Create custom post status for draft
	// Flush rewrite rules
	flush_rewrite_rules();
}

// Plugin deactivation
register_deactivation_hook( __FILE__, 'automation_blog_deactivate' );
function automation_blog_deactivate() {
	flush_rewrite_rules();
}

// Load text domain
add_action( 'plugins_loaded', function() {
	load_plugin_textdomain( 'automation-blog-system', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );

// Add admin menu
add_action( 'admin_menu', function() {
	add_menu_page(
		esc_html__( 'Automation Blog', 'automation-blog-system' ),
		esc_html__( 'Automation Blog', 'automation-blog-system' ),
		'manage_options',
		'automation-blog',
		'automation_blog_admin_page',
		'dashicons-rocket',
		25
	);

	add_submenu_page(
		'automation-blog',
		esc_html__( 'Settings', 'automation-blog-system' ),
		esc_html__( 'Settings', 'automation-blog-system' ),
		'manage_options',
		'automation-blog-settings',
		'automation_blog_settings_page'
	);

	add_submenu_page(
		'automation-blog',
		esc_html__( 'Drafts', 'automation-blog-system' ),
		esc_html__( 'Drafts', 'automation-blog-system' ),
		'manage_options',
		'automation-blog-drafts',
		'automation_blog_drafts_page'
	);
} );

// Enqueue admin scripts
add_action( 'admin_enqueue_scripts', function() {
	wp_enqueue_style( 'automation-blog-admin', AUTOMATION_BLOG_PLUGIN_URL . 'assets/css/admin.css', array(), AUTOMATION_BLOG_VERSION );
	wp_enqueue_script( 'automation-blog-admin', AUTOMATION_BLOG_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery' ), AUTOMATION_BLOG_VERSION, true );
	
	wp_localize_script( 'automation-blog-admin', 'automationBlogAdmin', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'automation-blog-nonce' ),
	) );
} );

// Add REST API endpoints
add_action( 'rest_api_init', function() {
	register_rest_route( 'automation-blog/v1', '/publish-post', array(
		'methods'             => 'POST',
		'callback'            => 'automation_blog_publish_post_api',
		'permission_callback' => function() {
			return current_user_can( 'manage_options' );
		},
	) );

	register_rest_route( 'automation-blog/v1', '/drafts', array(
		'methods'             => 'GET',
		'callback'            => 'automation_blog_get_drafts_api',
		'permission_callback' => function() {
			return current_user_can( 'read' );
		},
	) );

	register_rest_route( 'automation-blog/v1', '/post/(?P<id>\d+)', array(
		'methods'             => 'GET',
		'callback'            => 'automation_blog_get_post_api',
		'permission_callback' => function() {
			return current_user_can( 'read' );
		},
	) );
} );

// Add custom columns to post list
add_filter( 'manage_posts_columns', function( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $value ) {
		if ( $key === 'title' ) {
			$new_columns[ $key ] = $value;
			$new_columns['automation_images'] = esc_html__( 'Automation Images', 'automation-blog-system' );
		} else {
			$new_columns[ $key ] = $value;
		}
	}
	return $new_columns;
} );

// Add custom column content
add_action( 'manage_posts_custom_column', function( $column, $post_id ) {
	if ( $column === 'automation_images' ) {
		$images = get_post_meta( $post_id, '_automation_blog_images', true );
		if ( $images && is_array( $images ) ) {
			echo '<div style="display: flex; gap: 10px;">';
			foreach ( array_slice( $images, 0, 3 ) as $image ) {
				echo '<img src="' . esc_url( $image['url'] ) . '" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" alt="Post image">';
			}
			echo '</div>';
		} else {
			echo '—';
		}
	}
}, 10, 2 );

// Register custom taxonomy for blog sections
register_taxonomy( 'blog_section', 'post', array(
	'label'                 => esc_html__( 'Blog Sections', 'automation-blog-system' ),
	'public'                => true,
	'show_in_rest'          => true,
	'hierarchical'          => true,
	'query_var'             => true,
	'show_in_nav_menus'     => true,
	'show_admin_column'     => true,
	'rewrite'               => array( 'slug' => 'blog-section' ),
) );

// Add filter to show only published posts in category dropdown
add_filter( 'wp_dropdown_cats', function( $html ) {
	return $html;
} );

?>
