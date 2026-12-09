<?php
/**
 * BKC Tally theme bootstrap.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BKC_TALLY_VERSION', '1.3.4' );

$theme_inc = array(
	'helpers',
	'setup',
	'enqueue',
	'customizer',
	'header-customizer',
	'footer-customizer',
	'home-landing-customizer',
	'inquiry-log',
	'cpt',
	'meta-boxes',
	'forms',
	'seo',
	'demo-import',
	'elementor',
);

foreach ( $theme_inc as $file ) {
	$path = get_template_directory() . '/inc/' . $file . '.php';
	if ( is_readable( $path ) ) {
		require_once $path;
	}
}

/**
 * Body classes for layout / Elementor canvas detection.
 *
 * @param array $classes Classes.
 * @return array
 */
function bkc_tally_body_class( $classes ) {
	$classes[] = 'bkc-tally-theme';
	if ( function_exists( 'elementor_theme_do_location' ) ) {
		// Theme builder friendly.
		$classes[] = 'bkc-elementor-compatible';
	}
	return $classes;
}
add_filter( 'body_class', 'bkc_tally_body_class' );
