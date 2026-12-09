<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register menus, supports, content width.
 */
function bkc_tally_setup() {
	load_theme_textdomain( 'bkc-tally', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'custom-logo', array( 'height' => 100, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Elementor: full-width layouts & locations.
	add_theme_support( 'elementor' );

	register_nav_menus(
		array(
			'primary'          => esc_html__( 'Primary Menu', 'bkc-tally' ),
			'footer'           => esc_html__( 'Footer Menu (column 2)', 'bkc-tally' ),
			'footer_secondary' => esc_html__( 'Footer — Column 3', 'bkc-tally' ),
		)
	);

	add_image_size( 'bkc_card', 640, 400, true );
	add_image_size( 'bkc_hero', 1920, 1080, true );
	add_image_size( 'bkc_offering', 1200, 675, true );
}
add_action( 'after_setup_theme', 'bkc_tally_setup' );

/**
 * Full width — no boxed wrapper max-width on main canvas.
 */
function bkc_tally_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'bkc_tally_content_width', 0 );
