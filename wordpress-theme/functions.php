<?php
/**
 * Theme functions file
 * 
 * @package automation-blog-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Theme setup
function automation_blog_setup() {
	// Load text domain
	load_theme_textdomain( 'automation-blog-pro', get_template_directory() . '/languages' );

	// Add theme support
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Register menu locations
	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Menu', 'automation-blog-pro' ),
		'sidebar'   => esc_html__( 'Sidebar Menu', 'automation-blog-pro' ),
		'footer'    => esc_html__( 'Footer Menu', 'automation-blog-pro' ),
	) );
}
add_action( 'after_setup_theme', 'automation_blog_setup' );

// Register scripts and styles
function automation_blog_scripts() {
	$version = wp_get_theme()->get( 'Version' );

	// Styles
	wp_enqueue_style( 'automation-blog-style', get_stylesheet_uri(), array(), $version );

	// Scripts
	wp_enqueue_script( 'automation-blog-scripts', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), $version, true );

	// Localize script
	wp_localize_script( 'automation-blog-scripts', 'automationBlog', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'automation-blog-nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'automation_blog_scripts' );

// Register widget areas
function automation_blog_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'automation-blog-pro' ),
		'id'            => 'primary-sidebar',
		'description'   => esc_html__( 'Main sidebar widget area', 'automation-blog-pro' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widget Area', 'automation-blog-pro' ),
		'id'            => 'footer-sidebar',
		'description'   => esc_html__( 'Footer widget area', 'automation-blog-pro' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'automation_blog_widgets_init' );

// Get featured image URL
function automation_blog_get_featured_image_url( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'large' );
	}

	return get_template_directory_uri() . '/assets/images/placeholder.jpg';
}

// Format post date
function automation_blog_format_date( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$post = get_post( $post_id );
	$date  = strtotime( $post->post_date );

	return wp_date( 'F j, Y', $date );
}

// Get post reading time
function automation_blog_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$post       = get_post( $post_id );
	$word_count = str_word_count( strip_tags( $post->post_content ) );
	$reading_time = ceil( $word_count / 200 ); // Average reading speed is 200 words per minute

	return sprintf( esc_html__( '%d min read', 'automation-blog-pro' ), $reading_time );
}

// Get all categories as array
function automation_blog_get_categories() {
	$categories = get_categories( array(
		'hide_empty' => false,
	) );

	return $categories;
}

// Custom excerpt length
function automation_blog_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'automation_blog_excerpt_length', 999 );

// Custom excerpt more
function automation_blog_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'automation_blog_excerpt_more' );

// Add custom image sizes
add_image_size( 'automation-blog-card', 400, 250, true );
add_image_size( 'automation-blog-single', 900, 500, true );
add_image_size( 'automation-blog-gallery', 300, 300, true );

// Disable comments by default
add_filter( 'default_post_type_settings', function( $args ) {
	$args['supports'] = array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' );
	return $args;
} );

// Get blog URL
function automation_blog_url() {
	return esc_url( home_url( '/blog/' ) );
}

// Pagination helper
function automation_blog_pagination() {
	$pages = paginate_links( array(
		'type'      => 'array',
		'prev_next' => true,
	) );

	if ( $pages ) {
		echo '<div class="pagination">' . wp_kses_post( implode( ' ', $pages ) ) . '</div>';
	}
}
