<?php
/**
 * Custom post types: Courses & CA Services.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register CPTs.
 */
function bkc_tally_register_cpts() {
	$labels_course = array(
		'name'               => esc_html__( 'Courses', 'bkc-tally' ),
		'singular_name'      => esc_html__( 'Course', 'bkc-tally' ),
		'add_new'            => esc_html__( 'Add Course', 'bkc-tally' ),
		'add_new_item'       => esc_html__( 'Add New Course', 'bkc-tally' ),
		'edit_item'          => esc_html__( 'Edit Course', 'bkc-tally' ),
		'new_item'           => esc_html__( 'New Course', 'bkc-tally' ),
		'view_item'          => esc_html__( 'View Course', 'bkc-tally' ),
		'search_items'       => esc_html__( 'Search Courses', 'bkc-tally' ),
		'not_found'          => esc_html__( 'No courses found', 'bkc-tally' ),
		'not_found_in_trash' => esc_html__( 'No courses in trash', 'bkc-tally' ),
		'menu_name'          => esc_html__( 'Courses', 'bkc-tally' ),
	);

	register_post_type(
		'bkc_course',
		array(
			'labels'              => $labels_course,
			'public'              => true,
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => 'courses' ),
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-welcome-learn-more',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
			'show_in_nav_menus'   => true,
			'exclude_from_search' => false,
		)
	);

	$labels_service = array(
		'name'               => esc_html__( 'CA Services', 'bkc-tally' ),
		'singular_name'      => esc_html__( 'CA Service', 'bkc-tally' ),
		'add_new'            => esc_html__( 'Add Service', 'bkc-tally' ),
		'add_new_item'       => esc_html__( 'Add New CA Service', 'bkc-tally' ),
		'edit_item'          => esc_html__( 'Edit CA Service', 'bkc-tally' ),
		'new_item'           => esc_html__( 'New CA Service', 'bkc-tally' ),
		'view_item'          => esc_html__( 'View CA Service', 'bkc-tally' ),
		'search_items'       => esc_html__( 'Search CA Services', 'bkc-tally' ),
		'not_found'          => esc_html__( 'No services found', 'bkc-tally' ),
		'not_found_in_trash' => esc_html__( 'No services in trash', 'bkc-tally' ),
		'menu_name'          => esc_html__( 'CA Services', 'bkc-tally' ),
	);

	register_post_type(
		'bkc_service',
		array(
			'labels'              => $labels_service,
			'public'              => true,
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => 'ca-services' ),
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-chart-area',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
			'show_in_nav_menus'   => true,
			'exclude_from_search' => false,
		)
	);
}
add_action( 'init', 'bkc_tally_register_cpts' );

/**
 * Flush rewrite on theme switch (once).
 */
function bkc_tally_flush_rewrites() {
	if ( 'yes' !== get_option( 'bkc_tally_rewrite_flushed' ) ) {
		flush_rewrite_rules( false );
		update_option( 'bkc_tally_rewrite_flushed', 'yes' );
	}
}
add_action( 'after_switch_theme', 'bkc_tally_flush_rewrites' );
