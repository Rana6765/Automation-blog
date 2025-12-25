<?php
/**
 * Post Meta Box
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Add meta box for automation images
add_action( 'add_meta_boxes', function() {
	add_meta_box(
		'automation_blog_images',
		esc_html__( 'Automation Images', 'automation-blog-system' ),
		'automation_blog_images_callback',
		'post',
		'side',
		'low'
	);
} );

function automation_blog_images_callback( $post ) {
	$images = get_post_meta( $post->ID, '_automation_blog_images', true );
	wp_nonce_field( 'automation_blog_images', 'automation_blog_images_nonce' );
	?>
	<div id="automation-blog-images">
		<?php
		if ( $images && is_array( $images ) ) {
			foreach ( $images as $index => $image ) {
				?>
				<div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
					<img src="<?php echo esc_url( $image['url'] ); ?>" style="max-width: 100%; height: auto; border-radius: 4px; margin-bottom: 10px;" />
					<button type="button" class="button button-small remove-automation-image" data-index="<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Remove', 'automation-blog-system' ); ?></button>
				</div>
				<?php
			}
		} else {
			echo '<p>' . esc_html__( 'No images uploaded yet.', 'automation-blog-system' ) . '</p>';
		}
		?>
	</div>
	<button type="button" class="button" id="add-automation-images"><?php esc_html_e( 'Add Images', 'automation-blog-system' ); ?></button>
	<?php
}

// Save meta box
add_action( 'save_post', function( $post_id ) {
	if ( ! isset( $_POST['automation_blog_images_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['automation_blog_images_nonce'] ) ), 'automation_blog_images' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Handle image updates via AJAX - implement as needed
} );

// Enqueue media uploader
add_action( 'admin_enqueue_scripts', function( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'automation-blog-image-uploader', AUTOMATION_BLOG_PLUGIN_URL . 'assets/js/image-uploader.js', array( 'jquery' ), AUTOMATION_BLOG_VERSION, true );
	}
} );

?>
