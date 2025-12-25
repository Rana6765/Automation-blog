<?php
/**
 * Admin page for Automation Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function automation_blog_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'automation-blog-system' ) );
	}
	?>
	<div class="wrap automation-blog-admin">
		<h1><?php esc_html_e( 'Automation Blog System', 'automation-blog-system' ); ?></h1>
		
		<div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-top: 20px;">
			<h2><?php esc_html_e( 'Dashboard', 'automation-blog-system' ); ?></h2>
			
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
				<?php
				// Stats
				$total_posts = wp_count_posts( 'post' )->publish;
				$draft_posts = wp_count_posts( 'post' )->draft;
				$total_categories = count( get_categories() );
				
				?>
				<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px;">
					<h3 style="margin: 0 0 10px 0; opacity: 0.9;"><?php esc_html_e( 'Published Posts', 'automation-blog-system' ); ?></h3>
					<div style="font-size: 2.5rem; font-weight: bold;"><?php echo esc_html( $total_posts ); ?></div>
				</div>
				
				<div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px; border-radius: 8px;">
					<h3 style="margin: 0 0 10px 0; opacity: 0.9;"><?php esc_html_e( 'Draft Posts', 'automation-blog-system' ); ?></h3>
					<div style="font-size: 2.5rem; font-weight: bold;"><?php echo esc_html( $draft_posts ); ?></div>
				</div>
				
				<div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 20px; border-radius: 8px;">
					<h3 style="margin: 0 0 10px 0; opacity: 0.9;"><?php esc_html_e( 'Categories', 'automation-blog-system' ); ?></h3>
					<div style="font-size: 2.5rem; font-weight: bold;"><?php echo esc_html( $total_categories ); ?></div>
				</div>
			</div>

			<h3 style="margin-top: 30px;"><?php esc_html_e( 'Recent Drafts', 'automation-blog-system' ); ?></h3>
			<?php
			$recent_drafts = new WP_Query( array(
				'post_type'      => 'post',
				'post_status'    => 'draft',
				'posts_per_page' => 5,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );

			if ( $recent_drafts->have_posts() ) {
				echo '<table style="width: 100%; border-collapse: collapse; margin-top: 15px;">';
				echo '<thead><tr style="background: #f0f0f0; border-bottom: 2px solid #ddd;">';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Title', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Category', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Created', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Actions', 'automation-blog-system' ) . '</th>';
				echo '</tr></thead><tbody>';

				while ( $recent_drafts->have_posts() ) {
					$recent_drafts->the_post();
					$categories = get_the_category();
					$category_name = $categories ? $categories[0]->name : '—';
					?>
					<tr style="border-bottom: 1px solid #e0e0e0;">
						<td style="padding: 10px;"><strong><?php the_title(); ?></strong></td>
						<td style="padding: 10px;"><?php echo esc_html( $category_name ); ?></td>
						<td style="padding: 10px;"><?php echo wp_date( 'M j, Y H:i' ); ?></td>
						<td style="padding: 10px;">
							<a href="<?php echo esc_url( get_edit_post_link() ); ?>" class="button button-small"><?php esc_html_e( 'Edit', 'automation-blog-system' ); ?></a>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?action=publish_draft&post_id=' . get_the_ID() ), 'automation_blog_publish' ) ); ?>" class="button button-primary button-small"><?php esc_html_e( 'Publish', 'automation-blog-system' ); ?></a>
						</td>
					</tr>
					<?php
				}

				echo '</tbody></table>';
				wp_reset_postdata();
			} else {
				echo '<p>' . esc_html__( 'No draft posts yet.', 'automation-blog-system' ) . '</p>';
			}
			?>
		</div>
	</div>
	<?php
}

function automation_blog_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'automation-blog-system' ) );
	}

	// Handle form submission
	if ( isset( $_POST['automation_blog_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['automation_blog_settings_nonce'] ) ), 'automation_blog_settings' ) ) {
		if ( isset( $_POST['automation_blog_openai_key'] ) ) {
			update_option( 'automation_blog_openai_key', sanitize_text_field( wp_unslash( $_POST['automation_blog_openai_key'] ) ) );
		}
		if ( isset( $_POST['automation_blog_google_sheets_id'] ) ) {
			update_option( 'automation_blog_google_sheets_id', sanitize_text_field( wp_unslash( $_POST['automation_blog_google_sheets_id'] ) ) );
		}
		if ( isset( $_POST['automation_blog_n8n_webhook'] ) ) {
			update_option( 'automation_blog_n8n_webhook', sanitize_text_field( wp_unslash( $_POST['automation_blog_n8n_webhook'] ) ) );
		}

		echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved successfully!', 'automation-blog-system' ) . '</p></div>';
	}

	$openai_key = get_option( 'automation_blog_openai_key', '' );
	$google_sheets_id = get_option( 'automation_blog_google_sheets_id', '' );
	$n8n_webhook = get_option( 'automation_blog_n8n_webhook', '' );
	?>
	<div class="wrap automation-blog-admin">
		<h1><?php esc_html_e( 'Automation Blog Settings', 'automation-blog-system' ); ?></h1>
		
		<div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-top: 20px; max-width: 600px;">
			<form method="post" action="">
				<?php wp_nonce_field( 'automation_blog_settings', 'automation_blog_settings_nonce' ); ?>

				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="automation_blog_openai_key"><?php esc_html_e( 'OpenAI API Key', 'automation-blog-system' ); ?></label>
						</th>
						<td>
							<input type="password" name="automation_blog_openai_key" id="automation_blog_openai_key" value="<?php echo esc_attr( $openai_key ); ?>" class="regular-text" />
							<p class="description"><?php esc_html_e( 'Enter your OpenAI API key for ChatGPT', 'automation-blog-system' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="automation_blog_google_sheets_id"><?php esc_html_e( 'Google Sheets ID', 'automation-blog-system' ); ?></label>
						</th>
						<td>
							<input type="text" name="automation_blog_google_sheets_id" id="automation_blog_google_sheets_id" value="<?php echo esc_attr( $google_sheets_id ); ?>" class="regular-text" />
							<p class="description"><?php esc_html_e( 'Enter your Google Sheets ID for automation', 'automation-blog-system' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="automation_blog_n8n_webhook"><?php esc_html_e( 'n8n Webhook URL', 'automation-blog-system' ); ?></label>
						</th>
						<td>
							<input type="url" name="automation_blog_n8n_webhook" id="automation_blog_n8n_webhook" value="<?php echo esc_attr( $n8n_webhook ); ?>" class="regular-text" />
							<p class="description"><?php esc_html_e( 'Enter your n8n webhook URL for triggering automation', 'automation-blog-system' ); ?></p>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
	</div>
	<?php
}

function automation_blog_drafts_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'automation-blog-system' ) );
	}

	// Handle publish action
	if ( isset( $_GET['action'] ) && $_GET['action'] === 'publish_draft' && isset( $_GET['post_id'] ) ) {
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'automation_blog_publish' ) ) {
			wp_die( esc_html__( 'Security check failed', 'automation-blog-system' ) );
		}

		$post_id = intval( $_GET['post_id'] );
		wp_publish_post( $post_id );
		
		wp_redirect( admin_url( 'admin.php?page=automation-blog-drafts&published=1' ) );
		exit;
	}

	if ( isset( $_GET['published'] ) ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Post published successfully!', 'automation-blog-system' ) . '</p></div>';
	}
	?>
	<div class="wrap automation-blog-admin">
		<h1><?php esc_html_e( 'Draft Posts', 'automation-blog-system' ); ?></h1>
		
		<div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-top: 20px;">
			<?php
			$drafts = new WP_Query( array(
				'post_type'      => 'post',
				'post_status'    => 'draft',
				'posts_per_page' => 20,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );

			if ( $drafts->have_posts() ) {
				echo '<table style="width: 100%; border-collapse: collapse;">';
				echo '<thead><tr style="background: #f0f0f0; border-bottom: 2px solid #ddd;">';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Title', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Category', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Created', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Images', 'automation-blog-system' ) . '</th>';
				echo '<th style="padding: 10px; text-align: left;">' . esc_html__( 'Actions', 'automation-blog-system' ) . '</th>';
				echo '</tr></thead><tbody>';

				while ( $drafts->have_posts() ) {
					$drafts->the_post();
					$categories = get_the_category();
					$category_name = $categories ? $categories[0]->name : '—';
					$images = get_post_meta( get_the_ID(), '_automation_blog_images', true );
					$image_count = is_array( $images ) ? count( $images ) : 0;
					?>
					<tr style="border-bottom: 1px solid #e0e0e0;">
						<td style="padding: 10px;"><strong><?php the_title(); ?></strong></td>
						<td style="padding: 10px;"><?php echo esc_html( $category_name ); ?></td>
						<td style="padding: 10px;"><?php echo wp_date( 'M j, Y H:i' ); ?></td>
						<td style="padding: 10px;"><?php echo esc_html( $image_count . ' ' . _n( 'image', 'images', $image_count, 'automation-blog-system' ) ); ?></td>
						<td style="padding: 10px;">
							<a href="<?php echo esc_url( get_edit_post_link() ); ?>" class="button button-small"><?php esc_html_e( 'Edit', 'automation-blog-system' ); ?></a>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?action=publish_draft&post_id=' . get_the_ID() ), 'automation_blog_publish' ) ); ?>" class="button button-primary button-small"><?php esc_html_e( 'Publish', 'automation-blog-system' ); ?></a>
						</td>
					</tr>
					<?php
				}

				echo '</tbody></table>';
				wp_reset_postdata();
			} else {
				echo '<p>' . esc_html__( 'No draft posts yet.', 'automation-blog-system' ) . '</p>';
			}
			?>
		</div>
	</div>
	<?php
}

?>
