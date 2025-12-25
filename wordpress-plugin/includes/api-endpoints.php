<?php
/**
 * API Endpoints for n8n and external services
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Publish a draft post
 */
function automation_blog_publish_post_api( $request ) {
	$params = $request->get_json_params();

	if ( ! isset( $params['post_id'] ) ) {
		return new WP_Error( 'missing_post_id', esc_html__( 'Post ID is required', 'automation-blog-system' ), array( 'status' => 400 ) );
	}

	$post_id = intval( $params['post_id'] );
	$post    = get_post( $post_id );

	if ( ! $post || 'post' !== $post->post_type ) {
		return new WP_Error( 'invalid_post', esc_html__( 'Post not found', 'automation-blog-system' ), array( 'status' => 404 ) );
	}

	// Publish the post
	$result = wp_publish_post( $post_id );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return array(
		'success' => true,
		'message' => esc_html__( 'Post published successfully', 'automation-blog-system' ),
		'post_id' => $post_id,
		'post_url' => get_permalink( $post_id ),
	);
}

/**
 * Get all drafts
 */
function automation_blog_get_drafts_api( $request ) {
	$page     = $request->get_param( 'page' ) ? intval( $request->get_param( 'page' ) ) : 1;
	$per_page = $request->get_param( 'per_page' ) ? intval( $request->get_param( 'per_page' ) ) : 10;

	$drafts = new WP_Query( array(
		'post_type'      => 'post',
		'post_status'    => 'draft',
		'posts_per_page' => $per_page,
		'paged'          => $page,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );

	$posts = array();
	foreach ( $drafts->posts as $post ) {
		$posts[] = array(
			'id'       => $post->ID,
			'title'    => $post->post_title,
			'excerpt'  => $post->post_excerpt,
			'date'     => $post->post_date,
			'url'      => get_edit_post_link( $post->ID, 'raw' ),
			'images'   => get_post_meta( $post->ID, '_automation_blog_images', true ),
			'category' => ! empty( get_the_category( $post->ID ) ) ? get_the_category( $post->ID )[0]->name : '',
		);
	}

	return array(
		'success'      => true,
		'total'        => $drafts->found_posts,
		'total_pages'  => $drafts->max_num_pages,
		'current_page' => $page,
		'posts'        => $posts,
	);
}

/**
 * Get a single post
 */
function automation_blog_get_post_api( $request ) {
	$post_id = intval( $request['id'] );
	$post    = get_post( $post_id );

	if ( ! $post ) {
		return new WP_Error( 'post_not_found', esc_html__( 'Post not found', 'automation-blog-system' ), array( 'status' => 404 ) );
	}

	$categories = get_the_category( $post_id );

	return array(
		'id'         => $post->ID,
		'title'      => $post->post_title,
		'content'    => $post->post_content,
		'excerpt'    => $post->post_excerpt,
		'status'     => $post->post_status,
		'date'       => $post->post_date,
		'author'     => get_the_author_meta( 'display_name', $post->post_author ),
		'featured'   => get_the_post_thumbnail_url( $post_id ),
		'categories' => array_map( function( $cat ) {
			return array( 'id' => $cat->term_id, 'name' => $cat->name );
		}, $categories ),
		'images'     => get_post_meta( $post_id, '_automation_blog_images', true ),
		'url'        => get_permalink( $post_id ),
		'edit_url'   => get_edit_post_link( $post_id, 'raw' ),
	);
}

/**
 * Create a draft post from n8n
 */
add_action( 'rest_api_init', function() {
	register_rest_route( 'automation-blog/v1', '/create-draft', array(
		'methods'             => 'POST',
		'callback'            => 'automation_blog_create_draft_api',
		'permission_callback' => function( $request ) {
			$nonce = $request->get_header( 'X-WP-Nonce' );
			return wp_verify_nonce( $nonce, 'wp_rest' ) || current_user_can( 'manage_options' );
		},
	) );
} );

function automation_blog_create_draft_api( $request ) {
	$params = $request->get_json_params();

	$required_fields = array( 'title', 'content' );
	foreach ( $required_fields as $field ) {
		if ( empty( $params[ $field ] ) ) {
			return new WP_Error( 'missing_field', sprintf( esc_html__( 'Missing required field: %s', 'automation-blog-system' ), $field ), array( 'status' => 400 ) );
		}
	}

	$post_data = array(
		'post_title'   => sanitize_text_field( $params['title'] ),
		'post_content' => wp_kses_post( $params['content'] ),
		'post_excerpt' => isset( $params['excerpt'] ) ? sanitize_text_field( $params['excerpt'] ) : '',
		'post_status'  => 'draft',
		'post_type'    => 'post',
		'post_author'  => get_current_user_id() ?: 1,
	);

	$post_id = wp_insert_post( $post_data );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	// Set category if provided
	if ( isset( $params['category_id'] ) ) {
		wp_set_post_categories( $post_id, array( intval( $params['category_id'] ) ) );
	}

	// Set featured image if provided
	if ( isset( $params['featured_image_url'] ) ) {
		automation_blog_set_featured_image_from_url( $post_id, $params['featured_image_url'] );
	}

	// Save automation images if provided
	if ( isset( $params['images'] ) && is_array( $params['images'] ) ) {
		update_post_meta( $post_id, '_automation_blog_images', $params['images'] );
	}

	return array(
		'success' => true,
		'message' => esc_html__( 'Draft post created successfully', 'automation-blog-system' ),
		'post_id' => $post_id,
		'edit_url' => get_edit_post_link( $post_id, 'raw' ),
	);
}

/**
 * Helper to set featured image from URL
 */
function automation_blog_set_featured_image_from_url( $post_id, $image_url ) {
	$image_url = esc_url( $image_url );

	// Download image
	$response = wp_remote_get( $image_url, array( 'timeout' => 10 ) );

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$image_data = wp_remote_retrieve_body( $response );
	$filename   = basename( $image_url );

	// Upload to media library
	$upload = wp_upload_bits( $filename, null, $image_data );

	if ( ! empty( $upload['error'] ) ) {
		return false;
	}

	$file_path = $upload['file'];
	$file_type = wp_check_filetype( $file_path );
	$attachment = array(
		'post_mime_type' => $file_type['type'],
		'post_title'     => sanitize_file_name( $filename ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attachment_id = wp_insert_attachment( $attachment, $file_path, $post_id );

	if ( ! is_wp_error( $attachment_id ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attach_data = wp_generate_attachment_metadata( $attachment_id, $file_path );
		wp_update_attachment_metadata( $attachment_id, $attach_data );
		set_post_thumbnail( $post_id, $attachment_id );

		return $attachment_id;
	}

	return false;
}

?>
