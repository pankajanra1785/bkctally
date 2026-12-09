<?php
/**
 * Lightweight SEO helpers: meta description from excerpt, JSON-LD.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output meta description on singular templates when excerpt exists.
 */
function bkc_tally_meta_description() {
	if ( ! is_singular() ) {
		return;
	}
	global $post;
	if ( ! $post instanceof WP_Post ) {
		return;
	}
	$desc = $post->post_excerpt ? wp_strip_all_tags( $post->post_excerpt ) : '';
	if ( ! $desc && in_array( $post->post_type, array( 'bkc_course', 'bkc_service' ), true ) ) {
		$desc = (string) get_post_meta( $post->ID, '_bkc_short_desc', true );
	}
	if ( ! $desc ) {
		$desc = wp_trim_words( wp_strip_all_tags( $post->post_content ), 30, '…' );
	}
	if ( $desc ) {
		$snippet = function_exists( 'wp_html_excerpt' )
			? wp_html_excerpt( $desc, 300, '…' )
			: wp_trim_words( $desc, 45, '…' );
		echo '<meta name="description" content="' . esc_attr( $snippet ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'bkc_tally_meta_description', 1 );

/**
 * LocalBusiness / ProfessionalService schema on front page.
 */
function bkc_tally_schema_org() {
	if ( ! is_front_page() ) {
		return;
	}
	$phone   = bkc_tally_get_phone();
	$address = get_theme_mod( 'bkc_address', '' );
	$data    = array(
		'@context' => 'https://schema.org',
		'@type'    => 'ProfessionalService',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
		'description' => get_theme_mod( 'bkc_firm_tagline', '' ),
	);
	if ( $phone ) {
		$data['telephone'] = $phone;
	}
	if ( $address ) {
		$data['address'] = array(
			'@type'         => 'PostalAddress',
			'streetAddress' => $address,
			'addressLocality' => 'Delhi',
			'addressRegion'   => 'DL',
			'addressCountry'  => 'IN',
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'bkc_tally_schema_org', 20 );
