<?php
/**
 * Main index template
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
				<li><a href="<?php echo esc_url( home_url() ); ?>" class="<?php echo is_home() ? 'active' : ''; ?>"><?php esc_html_e( 'All Posts', 'automation-blog-pro' ); ?></a></li>
				<?php
				$categories = get_categories();
				foreach ( $categories as $category ) {
					$current_class = is_category( $category->term_id ) ? 'active' : '';
					echo '<li><a href="' . esc_url( get_category_link( $category->term_id ) ) . '" class="' . esc_attr( $current_class ) . '">' . esc_html( $category->name ) . '</a></li>';
				}
				?>
			</ul>

			<h3><?php esc_html_e( 'Archives', 'automation-blog-pro' ); ?></h3>
			<ul>
				<?php wp_get_archives( array( 'type' => 'list' ) ); ?>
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
				<!-- Page Title -->
				<div style="margin-bottom: 3rem;">
					<?php
					if ( is_home() ) {
						echo '<h1>' . esc_html( get_bloginfo( 'name' ) ) . '</h1>';
					} elseif ( is_category() ) {
						echo '<h1>' . esc_html( single_cat_title( '', false ) ) . '</h1>';
					} elseif ( is_search() ) {
						echo '<h1>' . sprintf( esc_html__( 'Search Results for: %s', 'automation-blog-pro' ), get_search_query() ) . '</h1>';
					}
					?>
				</div>

				<!-- Posts Grid -->
				<?php
				if ( have_posts() ) {
					echo '<div class="posts-container">';

					while ( have_posts() ) {
						the_post();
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
								<div class="post-meta">
									<div class="post-author">
										<span><?php the_author(); ?></span>
									</div>
									<span class="post-date"><?php echo wp_date( 'M j, Y' ); ?></span>
								</div>
								<a href="<?php the_permalink(); ?>" class="post-read-more"><?php esc_html_e( 'Read More →', 'automation-blog-pro' ); ?></a>
							</div>
						</article>
						<?php
					}

					echo '</div>';

					// Pagination
					automation_blog_pagination();
				} else {
					echo '<p>' . esc_html__( 'No posts found.', 'automation-blog-pro' ) . '</p>';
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
