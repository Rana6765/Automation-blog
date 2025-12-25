<?php
/**
 * Single post template
 * 
 * @package automation-blog-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<div class="site-wrapper">
		<!-- Header -->
		<header class="site-header">
			<div class="header-content">
				<div class="site-branding">
					<h1><?php bloginfo( 'name' ); ?></h1>
					<p><?php bloginfo( 'description' ); ?></p>
				</div>
				<nav class="site-nav-header">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_class'     => 'nav-menu',
						'fallback_cb'    => 'wp_page_menu',
					) );
					?>
				</nav>
			</div>
		</header>

		<!-- Sidebar Navigation -->
		<aside class="sidebar-navigation">
			<h3><?php esc_html_e( 'Categories', 'automation-blog-pro' ); ?></h3>
			<ul>
				<li><a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'All Posts', 'automation-blog-pro' ); ?></a></li>
				<?php
				$categories = get_categories();
				foreach ( $categories as $category ) {
					echo '<li><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a></li>';
				}
				?>
			</ul>

			<h3><?php esc_html_e( 'Archives', 'automation-blog-pro' ); ?></h3>
			<ul>
				<?php wp_get_archives( array( 'type' => 'list' )); ?>
			</ul>

			<h3><?php esc_html_e( 'Recent Posts', 'automation-blog-pro' ); ?></h3>
			<ul>
				<?php
				$recent_posts = wp_get_recent_posts( array( 'numberposts' => 5 ) );
				foreach ( $recent_posts as $post ) {
					echo '<li><a href="' . esc_url( get_permalink( $post['ID'] ) ) . '">' . esc_html( $post['post_title'] ) . '</a></li>';
				}
				?>
			</ul>
		</aside>

		<!-- Main Content -->
		<main class="main-content">
			<div class="content-wrapper">
				<?php
				while ( have_posts() ) {
					the_post();
					?>
					<article class="single-post-wrapper">
						<header class="single-post-header">
							<?php
							$categories = get_the_category();
							if ( ! empty( $categories ) ) {
								echo '<span class="single-post-category">' . esc_html( $categories[0]->name ) . '</span>';
							}
							?>
							<h1 class="single-post-title"><?php the_title(); ?></h1>
							<div class="single-post-meta">
								<div class="single-post-meta-item">
									<strong><?php esc_html_e( 'By', 'automation-blog-pro' ); ?></strong>
									<span><?php the_author_posts_link(); ?></span>
								</div>
								<div class="single-post-meta-item">
									<strong><?php esc_html_e( 'Published', 'automation-blog-pro' ); ?></strong>
									<time><?php echo wp_date( 'F j, Y' ); ?></time>
								</div>
								<div class="single-post-meta-item">
									<strong><?php esc_html_e( 'Reading Time', 'automation-blog-pro' ); ?></strong>
									<span><?php echo automation_blog_reading_time(); ?></span>
								</div>
							</div>
						</header>

						<?php
						if ( has_post_thumbnail() ) {
							echo '<div class="single-featured-image">';
							the_post_thumbnail( 'automation-blog-single' );
							echo '</div>';
						}
						?>

						<div class="single-post-body">
							<?php
							the_content();

							// Display gallery images if available
							$gallery_images = get_post_meta( get_the_ID(), '_automation_blog_images', true );
							if ( $gallery_images && is_array( $gallery_images ) ) {
								echo '<div class="post-images-gallery">';
								foreach ( $gallery_images as $image ) {
									echo '<div class="gallery-image"><img src="' . esc_url( $image['url'] ) . '" alt="Post image"></div>';
								}
								echo '</div>';
							}
							?>
						</div>

						<footer style="border-top: 2px solid #f0f0f0; padding-top: 2rem; margin-top: 2rem;">
							<div style="display: flex; gap: 1rem; flex-wrap: wrap;">
								<?php
								$post_tags = get_the_tags();
								if ( $post_tags ) {
									echo '<div>';
									echo '<strong>' . esc_html__( 'Tags:', 'automation-blog-pro' ) . '</strong> ';
									foreach ( $post_tags as $tag ) {
										echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '" style="display: inline-block; margin-right: 0.5rem; padding: 0.25rem 0.5rem; background: #f0f0f0; border-radius: 4px;">' . esc_html( $tag->name ) . '</a> ';
									}
									echo '</div>';
								}
								?>
							</div>
						</footer>
					</article>

					<!-- Related Posts -->
					<?php
					$related_posts = new WP_Query( array(
						'category__in' => wp_get_post_categories( get_the_ID() ),
						'posts_per_page' => 3,
						'post__not_in' => array( get_the_ID() ),
					) );

					if ( $related_posts->have_posts() ) {
						echo '<section style="margin-top: 4rem;">';
						echo '<h2 style="font-size: 1.8rem; margin-bottom: 2rem; color: #222;">' . esc_html__( 'Related Posts', 'automation-blog-pro' ) . '</h2>';
						echo '<div class="posts-container" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">';

						while ( $related_posts->have_posts() ) {
							$related_posts->the_post();
							?>
							<article class="post-card">
								<div class="post-image">
									<?php the_post_thumbnail( 'automation-blog-card' ); ?>
								</div>
								<div class="post-content">
									<?php
									$categories = get_the_category();
									if ( ! empty( $categories ) ) {
										echo '<span class="post-category">' . esc_html( $categories[0]->name ) . '</span>';
									}
									?>
									<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p class="post-excerpt"><?php the_excerpt(); ?></p>
									<a href="<?php the_permalink(); ?>" class="post-read-more"><?php esc_html_e( 'Read More →', 'automation-blog-pro' ); ?></a>
								</div>
							</article>
							<?php
						}

						echo '</div>';
						echo '</section>';
						wp_reset_postdata();
					}
					?>

					<?php
				}
				?>
			</div>

			<!-- Footer -->
			<footer class="site-footer">
				<div class="footer-content">
					<div class="footer-widgets">
						<div class="footer-widget">
							<h3><?php esc_html_e( 'About', 'automation-blog-pro' ); ?></h3>
							<p><?php bloginfo( 'description' ); ?></p>
						</div>
						<div class="footer-widget">
							<?php
							if ( is_active_sidebar( 'footer-sidebar' ) ) {
								dynamic_sidebar( 'footer-sidebar' );
							}
							?>
						</div>
					</div>
					<div class="footer-bottom">
						<p>&copy; <?php echo wp_date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'automation-blog-pro' ); ?></p>
					</div>
				</div>
			</footer>
		</main>
	</div>

	<?php wp_footer(); ?>
</body>
</html>
