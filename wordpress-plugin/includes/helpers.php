<?php
/**
 * Helper functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get admin settings
 */
function automation_blog_get_settings() {
	return array(
		'openai_key'       => get_option( 'automation_blog_openai_key' ),
		'google_sheets_id' => get_option( 'automation_blog_google_sheets_id' ),
		'n8n_webhook'      => get_option( 'automation_blog_n8n_webhook' ),
	);
}

/**
 * Log automation events
 */
function automation_blog_log( $message, $type = 'info' ) {
	$log_file = AUTOMATION_BLOG_PLUGIN_DIR . 'logs/automation.log';

	if ( ! is_dir( dirname( $log_file ) ) ) {
		wp_mkdir_p( dirname( $log_file ) );
	}

	$timestamp = wp_date( 'Y-m-d H:i:s' );
	$log_entry = "[$timestamp] [$type] $message\n";

	error_log( $log_entry, 3, $log_file );
}

/**
 * Check if automation is fully configured
 */
function automation_blog_is_configured() {
	$settings = automation_blog_get_settings();

	return ! empty( $settings['openai_key'] ) && ! empty( $settings['google_sheets_id'] ) && ! empty( $settings['n8n_webhook'] );
}

/**
 * Get dashboard statistics
 */
function automation_blog_get_stats() {
	return array(
		'total_posts'      => wp_count_posts( 'post' )->publish,
		'draft_posts'      => wp_count_posts( 'post' )->draft,
		'total_categories' => count( get_categories() ),
		'total_comments'   => wp_count_comments()->approved,
	);
}

?>
