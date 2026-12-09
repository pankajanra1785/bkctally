<?php
/**
 * Enqueue theme assets.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end styles & scripts.
 */
function bkc_tally_assets() {
	$uri = get_template_directory_uri();
	$ver = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'bkc-tally-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'bkc-tally-style', get_stylesheet_uri(), array( 'bkc-tally-fonts' ), $ver );
	wp_enqueue_style( 'bkc-tally-base', $uri . '/assets/css/base.css', array( 'bkc-tally-style' ), $ver );
	wp_enqueue_style( 'bkc-tally-elementor', $uri . '/assets/css/elementor-bkc.css', array( 'bkc-tally-base' ), $ver );

	wp_register_style( 'bkc-tally-home-landing', $uri . '/assets/css/home-landing.css', array( 'bkc-tally-base' ), $ver );
	wp_register_script( 'bkc-tally-home-landing', $uri . '/assets/js/home-landing.js', array(), $ver, true );

	if ( function_exists( 'bkc_tally_should_load_home_landing' ) && bkc_tally_should_load_home_landing() ) {
		wp_enqueue_style( 'bkc-tally-home-landing' );
		wp_enqueue_script( 'bkc-tally-home-landing' );
	}
	if ( is_page_template( 'template-about-us.php' ) || is_page_template( 'template-contact-us.php' ) ) {
		wp_enqueue_style( 'bkc-tally-pages-static', $uri . '/assets/css/pages-static.css', array( 'bkc-tally-base' ), $ver );
	}
	$el_single = function_exists( 'elementor_theme_do_location' ) ? (bool) elementor_theme_do_location( 'single' ) : false;
	if ( is_home() || ( is_singular( 'post' ) && ! $el_single ) ) {
		wp_enqueue_style( 'bkc-tally-blog-posts', $uri . '/assets/css/blog-posts.css', array( 'bkc-tally-base' ), $ver );
	}
	if ( is_singular( array( 'bkc_course', 'bkc_service' ) ) ) {
		wp_enqueue_style( 'bkc-tally-product-offering', $uri . '/assets/css/product-offering.css', array( 'bkc-tally-base' ), $ver );
	}
	wp_enqueue_script( 'bkc-tally-ticker', $uri . '/assets/js/ticker.js', array(), $ver, true );
	wp_enqueue_script( 'bkc-tally-footer', $uri . '/assets/js/footer.js', array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'bkc_tally_assets' );

/**
 * Load home-landing CSS/JS on Elementor-built singular pages (section widgets).
 */
function bkc_tally_enqueue_home_landing_for_elementor() {
	if ( ! class_exists( '\Elementor\Plugin' ) || ! is_singular() ) {
		return;
	}
	$post_id = (int) get_queried_object_id();
	if ( ! $post_id || ! isset( \Elementor\Plugin::$instance->db ) || ! is_callable( array( \Elementor\Plugin::$instance->db, 'is_built_with_elementor' ) ) ) {
		return;
	}
	if ( ! \Elementor\Plugin::$instance->db->is_built_with_elementor( $post_id ) ) {
		return;
	}
	if ( wp_style_is( 'bkc-tally-home-landing', 'enqueued' ) ) {
		return;
	}
	wp_enqueue_style( 'bkc-tally-home-landing' );
	wp_enqueue_script( 'bkc-tally-home-landing' );
}
add_action( 'wp_enqueue_scripts', 'bkc_tally_enqueue_home_landing_for_elementor', 26 );
