<?php
/**
 * Customizer: footer content & colors (uses helpers from header-customizer.php).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Footer copyright with %year% and %sitename% tags.
 *
 * @return string Safe HTML.
 */
function bkc_tally_footer_copyright_html() {
	$t = (string) get_theme_mod( 'bkc_footer_copyright_text', '' );
	if ( '' === trim( $t ) ) {
		/* translators: 1: year, 2: site name */
		$t = '&copy; %year% %sitename%. ' . esc_html__( 'All rights reserved.', 'bkc-tally' );
	}
	$t = str_replace( '%year%', (string) gmdate( 'Y' ), $t );
	$t = str_replace( '%sitename%', esc_html( get_bloginfo( 'name' ) ), $t );
	return wp_kses_post( $t );
}

/**
 * Sanitize footer URL (empty allowed).
 *
 * @param string $url URL.
 * @return string
 */
function bkc_tally_footer_sanitize_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	return esc_url_raw( $url );
}

/**
 * Default footer stats (must match Customizer register defaults).
 *
 * @return array<int, array{value: string, label: string}>
 */
function bkc_tally_footer_stat_defaults() {
	return array(
		1 => array(
			'value' => '15+',
			'label' => __( 'Years experience', 'bkc-tally' ),
		),
		2 => array(
			'value' => '500+',
			'label' => __( 'Students trained', 'bkc-tally' ),
		),
		3 => array(
			'value' => '10+',
			'label' => __( 'Expert faculty', 'bkc-tally' ),
		),
	);
}

/**
 * Stat value or label from theme mod with proper fallbacks when not saved yet.
 *
 * @param int    $index 1–3.
 * @param string $part  value|label.
 * @return string
 */
function bkc_tally_footer_stat( $index, $part ) {
	$defaults = bkc_tally_footer_stat_defaults();
	$index    = max( 1, min( 3, (int) $index ) );
	$def      = isset( $defaults[ $index ][ $part ] ) ? $defaults[ $index ][ $part ] : '';
	$key      = 'bkc_footer_stat_' . $index . '_' . $part;
	return (string) get_theme_mod( $key, $def );
}

/**
 * Register footer customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function bkc_tally_footer_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'bkc_tally_footer_panel',
		array(
			'title'       => esc_html__( 'BKC Tally — Footer', 'bkc-tally' ),
			'description' => esc_html__( 'Assign menus under Appearance → Menus: “Footer Menu” and “Footer — Column 3”.', 'bkc-tally' ),
			'priority'    => 31,
		)
	);

	$wp_customize->add_section(
		'bkc_tally_footer_content',
		array(
			'title' => esc_html__( 'Footer — Content & layout', 'bkc-tally' ),
			'panel' => 'bkc_tally_footer_panel',
		)
	);

	$wp_customize->add_section(
		'bkc_tally_footer_colors',
		array(
			'title' => esc_html__( 'Footer — Colors', 'bkc-tally' ),
			'panel' => 'bkc_tally_footer_panel',
		)
	);

	$bool = 'bkc_tally_sanitize_bool';

	/* —— Column 1: Brand —— */
	$wp_customize->add_setting( 'bkc_footer_show_brand', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_brand', array( 'label' => esc_html__( 'Show brand / about column', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_show_logo', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_logo', array( 'label' => esc_html__( 'Show logo in footer (Site Identity logo)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_about_heading', array( 'default' => esc_html__( 'About us', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_about_heading', array( 'label' => esc_html__( 'About column heading', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_footer_about_text', array( 'default' => '', 'sanitize_callback' => 'wp_kses_post' ) );
	$wp_customize->add_control( 'bkc_footer_about_text', array( 'label' => esc_html__( 'About text', 'bkc-tally' ), 'description' => esc_html__( 'Leave empty to use the public tagline from Contact settings. Basic HTML allowed.', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'textarea' ) );

	/* —— Column 2: Menu —— */
	$wp_customize->add_setting( 'bkc_footer_show_links', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_links', array( 'label' => esc_html__( 'Show “Quick links” column (Footer Menu)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_links_heading', array( 'default' => esc_html__( 'Quick links', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_links_heading', array( 'label' => esc_html__( 'Quick links heading', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	/* —— Column 3 —— */
	$wp_customize->add_setting( 'bkc_footer_show_extra', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_extra', array( 'label' => esc_html__( 'Show third column (menu or text)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_extra_heading', array( 'default' => esc_html__( 'Services & courses', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_extra_heading', array( 'label' => esc_html__( 'Third column heading', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_footer_extra_text', array( 'default' => '', 'sanitize_callback' => 'wp_kses_post' ) );
	$wp_customize->add_control( 'bkc_footer_extra_text', array( 'label' => esc_html__( 'Third column text (if no menu assigned)', 'bkc-tally' ), 'description' => esc_html__( 'Used only when “Footer — Column 3” menu is empty. One item per line or HTML.', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'textarea' ) );

	/* —— Column 4: Contact —— */
	$wp_customize->add_setting( 'bkc_footer_show_contact', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_contact', array( 'label' => esc_html__( 'Show contact column', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_contact_heading', array( 'default' => esc_html__( 'Contact', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_contact_heading', array( 'label' => esc_html__( 'Contact heading', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_footer_contact_show_address', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_contact_show_address', array( 'label' => esc_html__( 'Contact: show address (Customizer → Contact)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_contact_show_phone', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_contact_show_phone', array( 'label' => esc_html__( 'Contact: show phone', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_contact_show_email', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_contact_show_email', array( 'label' => esc_html__( 'Contact: show email', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_contact_hours', array( 'default' => '', 'sanitize_callback' => 'wp_kses_post' ) );
	$wp_customize->add_control( 'bkc_footer_contact_hours', array( 'label' => esc_html__( 'Office hours / note', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'textarea' ) );

	/* —— Stats strip —— */
	$wp_customize->add_setting( 'bkc_footer_show_stats', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_stats', array( 'label' => esc_html__( 'Show highlight strip (3 stats)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$stat_defaults = bkc_tally_footer_stat_defaults();
	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting(
			'bkc_footer_stat_' . $i . '_value',
			array(
				'default'           => $stat_defaults[ $i ]['value'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'bkc_footer_stat_' . $i . '_value',
			array(
				'label'   => sprintf( /* translators: %d: stat number */ esc_html__( 'Stat %d — big number', 'bkc-tally' ), $i ),
				'section' => 'bkc_tally_footer_content',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'bkc_footer_stat_' . $i . '_label',
			array(
				'default'           => $stat_defaults[ $i ]['label'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'bkc_footer_stat_' . $i . '_label',
			array(
				'label'   => sprintf( esc_html__( 'Stat %d — label', 'bkc-tally' ), $i ),
				'section' => 'bkc_tally_footer_content',
				'type'    => 'text',
			)
		);
	}

	/* —— Newsletter band —— */
	$wp_customize->add_setting( 'bkc_footer_show_newsletter', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_newsletter', array( 'label' => esc_html__( 'Show call-to-action band', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_newsletter_heading', array( 'default' => esc_html__( 'Start your journey with us', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_newsletter_heading', array( 'label' => esc_html__( 'CTA band — heading', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_footer_newsletter_text', array( 'default' => esc_html__( 'Tally Prime, GST, ITR & CA foundation batches — enquire for upcoming dates.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_newsletter_text', array( 'label' => esc_html__( 'CTA band — short text', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_footer_newsletter_btn_text', array( 'default' => esc_html__( 'Get in touch', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_newsletter_btn_text', array( 'label' => esc_html__( 'CTA band — button text', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_footer_newsletter_btn_url', array( 'default' => '', 'sanitize_callback' => 'bkc_tally_footer_sanitize_url' ) );
	$wp_customize->add_control( 'bkc_footer_newsletter_btn_url', array( 'label' => esc_html__( 'CTA band — button URL', 'bkc-tally' ), 'description' => esc_html__( 'Empty = link to home #contact.', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	/* —— Social —— */
	$wp_customize->add_setting( 'bkc_footer_show_social', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_social', array( 'label' => esc_html__( 'Show social icons (when URLs set)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$social = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
		'x'         => 'X (Twitter)',
	);
	foreach ( $social as $id => $label ) {
		$key = 'bkc_footer_social_' . $id;
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'bkc_tally_footer_sanitize_url' ) );
		$wp_customize->add_control( $key, array( 'label' => sprintf( esc_html__( 'Social — %s URL', 'bkc-tally' ), $label ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );
	}

	/* —— Bottom bar —— */
	$wp_customize->add_setting( 'bkc_footer_copyright_text', array( 'default' => '', 'sanitize_callback' => 'wp_kses_post' ) );
	$wp_customize->add_control( 'bkc_footer_copyright_text', array( 'label' => esc_html__( 'Copyright line', 'bkc-tally' ), 'description' => esc_html__( 'Use %year% and %sitename%. HTML allowed (e.g. links). Leave empty for default.', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_footer_bottom_note', array( 'default' => '', 'sanitize_callback' => 'wp_kses_post' ) );
	$wp_customize->add_control( 'bkc_footer_bottom_note', array( 'label' => esc_html__( 'Legal / disclaimer line (optional)', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_footer_show_back_to_top', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_footer_show_back_to_top', array( 'label' => esc_html__( 'Show “Back to top” button', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_footer_back_to_top_label', array( 'default' => esc_html__( 'Back to top', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_footer_back_to_top_label', array( 'label' => esc_html__( 'Back to top — label', 'bkc-tally' ), 'section' => 'bkc_tally_footer_content', 'type' => 'text' ) );

	/* —— Colors —— */
	$colors = array(
		'bkc_footer_bg_top'          => array( 'label' => esc_html__( 'Main background (top)', 'bkc-tally' ), 'default' => '#0a1628' ),
		'bkc_footer_bg_bottom'       => array( 'label' => esc_html__( 'Main background (bottom)', 'bkc-tally' ), 'default' => '#060d18' ),
		'bkc_footer_heading'         => array( 'label' => esc_html__( 'Column headings', 'bkc-tally' ), 'default' => '#ffffff' ),
		'bkc_footer_text'            => array( 'label' => esc_html__( 'Body text', 'bkc-tally' ), 'default' => '#cbd5e1' ),
		'bkc_footer_text_muted'      => array( 'label' => esc_html__( 'Muted text', 'bkc-tally' ), 'default' => '#94a3b8' ),
		'bkc_footer_link'            => array( 'label' => esc_html__( 'Links', 'bkc-tally' ), 'default' => '#e2e8f0' ),
		'bkc_footer_link_hover'      => array( 'label' => esc_html__( 'Links — hover', 'bkc-tally' ), 'default' => '#d4a84b' ),
		'bkc_footer_accent'          => array( 'label' => esc_html__( 'Accent lines & highlights', 'bkc-tally' ), 'default' => '#d4a84b' ),
		'bkc_footer_stats_bg'        => array( 'label' => esc_html__( 'Stats strip background', 'bkc-tally' ), 'default' => '#0f2744' ),
		'bkc_footer_newsletter_bg'   => array( 'label' => esc_html__( 'CTA band background', 'bkc-tally' ), 'default' => '#152a45' ),
		'bkc_footer_bottom_bg'       => array( 'label' => esc_html__( 'Bottom bar background', 'bkc-tally' ), 'default' => '#050a12' ),
	);

	foreach ( $colors as $id => $args ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $args['default'],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => $args['label'],
					'section' => 'bkc_tally_footer_colors',
				)
			)
		);
	}
}
add_action( 'customize_register', 'bkc_tally_footer_customize_register', 36 );

/**
 * CTA band button URL.
 *
 * @return string
 */
function bkc_tally_footer_newsletter_btn_url() {
	$raw = trim( (string) get_theme_mod( 'bkc_footer_newsletter_btn_url', '' ) );
	if ( '' === $raw ) {
		return esc_url( untrailingslashit( home_url() ) . '/#contact' );
	}
	if ( 0 === strpos( $raw, '#' ) ) {
		return esc_url( untrailingslashit( home_url() ) . $raw );
	}
	if ( preg_match( '#^https?://#i', $raw ) ) {
		return esc_url( $raw );
	}
	if ( 0 === strpos( $raw, '/' ) ) {
		return esc_url( home_url( $raw ) );
	}
	return esc_url( home_url( '/' . $raw ) );
}

/**
 * Inline CSS variables for footer.
 */
function bkc_tally_footer_inline_styles() {
	if ( ! function_exists( 'bkc_tally_header_color' ) || ! function_exists( 'bkc_tally_hex_to_rgba' ) ) {
		return;
	}

	$bg_t   = bkc_tally_header_color( get_theme_mod( 'bkc_footer_bg_top' ), '#0a1628' );
	$bg_b   = bkc_tally_header_color( get_theme_mod( 'bkc_footer_bg_bottom' ), '#060d18' );
	$head   = bkc_tally_header_color( get_theme_mod( 'bkc_footer_heading' ), '#ffffff' );
	$text   = bkc_tally_header_color( get_theme_mod( 'bkc_footer_text' ), '#cbd5e1' );
	$muted  = bkc_tally_header_color( get_theme_mod( 'bkc_footer_text_muted' ), '#94a3b8' );
	$link   = bkc_tally_header_color( get_theme_mod( 'bkc_footer_link' ), '#e2e8f0' );
	$link_h = bkc_tally_header_color( get_theme_mod( 'bkc_footer_link_hover' ), '#d4a84b' );
	$acc    = bkc_tally_header_color( get_theme_mod( 'bkc_footer_accent' ), '#d4a84b' );
	$st_bg  = bkc_tally_header_color( get_theme_mod( 'bkc_footer_stats_bg' ), '#0f2744' );
	$nw_bg  = bkc_tally_header_color( get_theme_mod( 'bkc_footer_newsletter_bg' ), '#152a45' );
	$bot_bg = bkc_tally_header_color( get_theme_mod( 'bkc_footer_bottom_bg' ), '#050a12' );

	$rgb_top = bkc_tally_hex_to_rgb_triplet( $bg_t );

	$css = '
#site-footer.site-footer {
	--bkc-f-bg-t: ' . esc_html( $bg_t ) . ';
	--bkc-f-bg-b: ' . esc_html( $bg_b ) . ';
	--bkc-f-heading: ' . esc_html( $head ) . ';
	--bkc-f-text: ' . esc_html( $text ) . ';
	--bkc-f-muted: ' . esc_html( $muted ) . ';
	--bkc-f-link: ' . esc_html( $link ) . ';
	--bkc-f-link-hover: ' . esc_html( $link_h ) . ';
	--bkc-f-accent: ' . esc_html( $acc ) . ';
	--bkc-f-stats-bg: ' . esc_html( $st_bg ) . ';
	--bkc-f-cta-bg: ' . esc_html( $nw_bg ) . ';
	--bkc-f-bottom-bg: ' . esc_html( $bot_bg ) . ';
	--bkc-f-line: ' . esc_html( bkc_tally_hex_to_rgba( $acc, 0.35 ) ) . ';
	--bkc-f-line-soft: ' . esc_html( bkc_tally_hex_to_rgba( $head, 0.12 ) ) . ';
	--bkc-f-shadow: 0 -20px 60px rgba(' . esc_html( $rgb_top ) . ', 0.45);
	--bkc-f-icon-bg: ' . esc_html( bkc_tally_hex_to_rgba( $acc, 0.15 ) ) . ';
	--bkc-f-icon-bg-hover: ' . esc_html( bkc_tally_hex_to_rgba( $acc, 0.28 ) ) . ';
}
';

	wp_add_inline_style( 'bkc-tally-base', $css );
}
add_action( 'wp_enqueue_scripts', 'bkc_tally_footer_inline_styles', 21 );
