<?php
/**
 * Google Sheets Integration
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sync data from Google Sheets
 */
function automation_blog_sync_google_sheets() {
	$sheets_id = get_option( 'automation_blog_google_sheets_id' );

	if ( ! $sheets_id ) {
		return new WP_Error( 'missing_sheets_id', esc_html__( 'Google Sheets ID not configured', 'automation-blog-system' ) );
	}

	// This would be called via n8n webhook
	// n8n handles the actual Google Sheets API integration
}

/**
 * Webhook handler for n8n automation
 */
add_action( 'init', function() {
	if ( isset( $_GET['automation_blog_webhook'] ) && $_GET['automation_blog_webhook'] === 'trigger' ) {
		// Verify webhook signature if needed
		automation_blog_process_webhook();
		exit;
	}
} );

function automation_blog_process_webhook() {
	// Get webhook data from request
	$data = file_get_contents( 'php://input' );
	$payload = json_decode( $data, true );

	if ( ! $payload ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid payload', 'automation-blog-system' ) ) );
	}

	// Validate required fields
	$required_fields = array( 'title', 'content' );
	foreach ( $required_fields as $field ) {
		if ( empty( $payload[ $field ] ) ) {
			wp_send_json_error( array( 'message' => sprintf( esc_html__( 'Missing required field: %s', 'automation-blog-system' ), $field ) ) );
		}
	}

	// Create draft post
	$post_data = array(
		'post_title'   => sanitize_text_field( $payload['title'] ),
		'post_content' => wp_kses_post( $payload['content'] ),
		'post_excerpt' => isset( $payload['description'] ) ? sanitize_text_field( $payload['description'] ) : '',
		'post_status'  => 'draft',
		'post_type'    => 'post',
		'post_author'  => 1,
	);

	$post_id = wp_insert_post( $post_data );

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => $post_id->get_error_message() ) );
	}

	// Set category
	if ( isset( $payload['category_id'] ) ) {
		wp_set_post_categories( $post_id, array( intval( $payload['category_id'] ) ) );
	}

	// Handle images
	if ( isset( $payload['images'] ) && is_array( $payload['images'] ) ) {
		$images = array();
		$featured_image_set = false;

		foreach ( $payload['images'] as $image_url ) {
			$attachment_id = automation_blog_download_and_attach_image( $image_url, $post_id );

			if ( $attachment_id ) {
				$images[] = array(
					'id'  => $attachment_id,
					'url' => wp_get_attachment_url( $attachment_id ),
				);

				// Set first image as featured
				if ( ! $featured_image_set ) {
					set_post_thumbnail( $post_id, $attachment_id );
					$featured_image_set = true;
				}
			}
		}

		update_post_meta( $post_id, '_automation_blog_images', $images );
	}

	// Prepare response
	$response = array(
		'success'   => true,
		'message'   => esc_html__( 'Draft post created successfully', 'automation-blog-system' ),
		'post_id'   => $post_id,
		'edit_url'  => get_edit_post_link( $post_id, 'raw' ),
		'post_url'  => get_permalink( $post_id ),
	);

	wp_send_json( $response );
}

/**
 * Download and attach image to post
 */
function automation_blog_download_and_attach_image( $image_url, $post_id ) {
	$image_url = esc_url( $image_url );

	// Download image
	$response = wp_remote_get( $image_url, array( 'timeout' => 10 ) );

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$image_data = wp_remote_retrieve_body( $response );
	$filename   = basename( $image_url );

	// Handle query strings in URL
	if ( strpos( $filename, '?' ) !== false ) {
		$filename = substr( $filename, 0, strpos( $filename, '?' ) );
	}

	// Ensure filename is valid
	if ( empty( $filename ) || ! preg_match( '/\.(jpg|jpeg|png|gif|webp)$/i', $filename ) ) {
		$filename = 'automation-image-' . time() . '.jpg';
	}

	// Upload to media library
	$upload = wp_upload_bits( $filename, null, $image_data );

	if ( ! empty( $upload['error'] ) ) {
		return false;
	}

	$file_path = $upload['file'];
	$file_type = wp_check_filetype( $file_path );

	$attachment = array(
		'post_mime_type' => $file_type['type'],
		'post_title'     => sanitize_file_name( preg_replace( '/\.[^.]+$/', '', $filename ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attachment_id = wp_insert_attachment( $attachment, $file_path, $post_id );

	if ( ! is_wp_error( $attachment_id ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attach_data = wp_generate_attachment_metadata( $attachment_id, $file_path );
		wp_update_attachment_metadata( $attachment_id, $attach_data );

		return $attachment_id;
	}

	return false;
}

?>
