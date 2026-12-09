<?php
/**
 * Customizer: full header control (content, colors). Logo = core Site Identity.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize boolean for theme mods.
 *
 * @param mixed $value Value.
 * @return bool
 */
function bkc_tally_sanitize_bool( $value ) {
	return filter_var( $value, FILTER_VALIDATE_BOOLEAN );
}

/**
 * Hex color or default.
 *
 * @param string $hex     User value.
 * @param string $default Default hex.
 * @return string
 */
function bkc_tally_header_color( $hex, $default ) {
	$hex = sanitize_hex_color( $hex );
	return $hex ? $hex : $default;
}

/**
 * @param string $hex Hex color.
 * @return string "r, g, b"
 */
function bkc_tally_hex_to_rgb_triplet( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( strlen( $hex ) !== 6 || ! ctype_xdigit( $hex ) ) {
		return '10, 22, 40';
	}
	return (string) hexdec( substr( $hex, 0, 2 ) ) . ', ' . (string) hexdec( substr( $hex, 2, 2 ) ) . ', ' . (string) hexdec( substr( $hex, 4, 2 ) );
}

/**
 * @param string $hex   Hex.
 * @param float  $alpha 0–1.
 * @return string rgba()
 */
function bkc_tally_hex_to_rgba( $hex, $alpha ) {
	$triplet = bkc_tally_hex_to_rgb_triplet( $hex );
	$a       = max( 0, min( 1, (float) $alpha ) );
	return 'rgba(' . $triplet . ', ' . $a . ')';
}

/**
 * Register header panel & settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function bkc_tally_header_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'bkc_tally_header_panel',
		array(
			'title'       => esc_html__( 'BKC Tally — Header', 'bkc-tally' ),
			'description' => esc_html__( 'Logo & site title: open Site Identity above. Navigation: Appearance → Menus (assign Primary Menu). For a wide mega dropdown, enable “CSS classes” under Screen Options and add the class bkc-mega-menu to a top-level item that has sub-items.', 'bkc-tally' ),
			'priority'    => 28,
		)
	);

	$wp_customize->add_section(
		'bkc_tally_header_content',
		array(
			'title' => esc_html__( 'Header — Content', 'bkc-tally' ),
			'panel' => 'bkc_tally_header_panel',
		)
	);

	$wp_customize->add_section(
		'bkc_tally_header_colors',
		array(
			'title' => esc_html__( 'Header — Colors', 'bkc-tally' ),
			'panel' => 'bkc_tally_header_panel',
		)
	);

	/* —— Content —— */
	$wp_customize->add_setting(
		'bkc_header_show_top_bar',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_top_bar',
		array(
			'label'   => esc_html__( 'Show top bar', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_top_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bkc_header_top_text',
		array(
			'label'       => esc_html__( 'Top bar message (optional)', 'bkc-tally' ),
			'description' => esc_html__( 'Leave empty to use “Public tagline” from BKC Tally — Contact, or site tagline.', 'bkc-tally' ),
			'section'     => 'bkc_tally_header_content',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_show_top_phone',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_top_phone',
		array(
			'label'   => esc_html__( 'Show phone in top bar', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_show_top_email',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_top_email',
		array(
			'label'   => esc_html__( 'Show email in top bar', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_show_cta',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_cta',
		array(
			'label'   => esc_html__( 'Show CTA button', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_cta_text',
		array(
			'default'           => esc_html__( 'Enquire now', 'bkc-tally' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bkc_header_cta_text',
		array(
			'label'   => esc_html__( 'CTA button text', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'bkc_header_cta_url',
		array(
			'label'       => esc_html__( 'CTA link URL', 'bkc-tally' ),
			'description' => esc_html__( 'Leave empty for home page #contact section.', 'bkc-tally' ),
			'section'     => 'bkc_tally_header_content',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_show_title_with_logo',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_title_with_logo',
		array(
			'label'   => esc_html__( 'Show site title next to logo', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_show_subtitle_no_logo',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_subtitle_no_logo',
		array(
			'label'       => esc_html__( 'Show tagline under title (when no logo)', 'bkc-tally' ),
			'description' => esc_html__( 'Uses firm tagline or WordPress tagline.', 'bkc-tally' ),
			'section'     => 'bkc_tally_header_content',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_logo_max_height',
		array(
			'default'           => 52,
			'sanitize_callback' => function ( $v ) {
				$n = absint( $v );
				return max( 24, min( 160, $n ? $n : 52 ) );
			},
		)
	);
	$wp_customize->add_control(
		'bkc_header_logo_max_height',
		array(
			'label'       => esc_html__( 'Logo max height (px)', 'bkc-tally' ),
			'section'     => 'bkc_tally_header_content',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 24,
				'max'  => 160,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'bkc_header_menu_label',
		array(
			'default'           => esc_html__( 'Menu', 'bkc-tally' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bkc_header_menu_label',
		array(
			'label'   => esc_html__( 'Mobile menu button label', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bkc_header_show_glows',
		array(
			'default'           => true,
			'sanitize_callback' => 'bkc_tally_sanitize_bool',
		)
	);
	$wp_customize->add_control(
		'bkc_header_show_glows',
		array(
			'label'   => esc_html__( 'Animated background glows', 'bkc-tally' ),
			'section' => 'bkc_tally_header_content',
			'type'    => 'checkbox',
		)
	);

	/* —— Colors —— */
	$colors = array(
		'bkc_header_bg_a'            => array(
			'label'   => esc_html__( 'Main header — background (start / end)', 'bkc-tally' ),
			'default' => '#0a1628',
		),
		'bkc_header_bg_b'            => array(
			'label'   => esc_html__( 'Main header — background (middle accent)', 'bkc-tally' ),
			'default' => '#152a45',
		),
		'bkc_header_top_bar_bg'      => array(
			'label'   => esc_html__( 'Top bar — overlay color', 'bkc-tally' ),
			'default' => '#000000',
		),
		'bkc_header_top_bar_text'    => array(
			'label'   => esc_html__( 'Top bar — text & icons', 'bkc-tally' ),
			'default' => '#f4f6f9',
		),
		'bkc_header_accent'          => array(
			'label'   => esc_html__( 'Accent (gold lines, hovers, highlights)', 'bkc-tally' ),
			'default' => '#d4a84b',
		),
		'bkc_header_nav_link'        => array(
			'label'   => esc_html__( 'Menu links', 'bkc-tally' ),
			'default' => '#f4f6f9',
		),
		'bkc_header_nav_link_hover'  => array(
			'label'   => esc_html__( 'Menu links — hover / current', 'bkc-tally' ),
			'default' => '#ffffff',
		),
		'bkc_header_site_title'      => array(
			'label'   => esc_html__( 'Site title color', 'bkc-tally' ),
			'default' => '#ffffff',
		),
		'bkc_header_cta_bg'          => array(
			'label'   => esc_html__( 'CTA button — background', 'bkc-tally' ),
			'default' => '#d4a84b',
		),
		'bkc_header_cta_bg_secondary'=> array(
			'label'   => esc_html__( 'CTA button — gradient second color', 'bkc-tally' ),
			'default' => '#b8892f',
		),
		'bkc_header_cta_text'        => array(
			'label'   => esc_html__( 'CTA button — text', 'bkc-tally' ),
			'default' => '#0a1628',
		),
		'bkc_header_scrolled_bg'     => array(
			'label'   => esc_html__( 'Scrolled bar — tint color', 'bkc-tally' ),
			'default' => '#0a1628',
		),
		'bkc_header_submenu_bg'      => array(
			'label'   => esc_html__( 'Dropdown menu — background', 'bkc-tally' ),
			'default' => '#0f2744',
		),
		'bkc_header_glow_secondary'  => array(
			'label'   => esc_html__( 'Second glow (cool tone)', 'bkc-tally' ),
			'default' => '#3b82b4',
		),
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
					'section' => 'bkc_tally_header_colors',
				)
			)
		);
	}

	$wp_customize->add_setting(
		'bkc_header_top_bar_opacity',
		array(
			'default'           => 20,
			'sanitize_callback' => function ( $v ) {
				$n = absint( $v );
				return max( 0, min( 100, $n ) );
			},
		)
	);
	$wp_customize->add_control(
		'bkc_header_top_bar_opacity',
		array(
			'label'       => esc_html__( 'Top bar — overlay strength (%)', 'bkc-tally' ),
			'description' => esc_html__( '0 = invisible overlay, 100 = solid.', 'bkc-tally' ),
			'section'     => 'bkc_tally_header_colors',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 100,
				'step' => 5,
			),
		)
	);

	$wp_customize->add_setting(
		'bkc_header_scrolled_opacity',
		array(
			'default'           => 72,
			'sanitize_callback' => function ( $v ) {
				$n = absint( $v );
				return max( 0, min( 100, $n ) );
			},
		)
	);
	$wp_customize->add_control(
		'bkc_header_scrolled_opacity',
		array(
			'label'       => esc_html__( 'Scrolled bar — tint strength (%)', 'bkc-tally' ),
			'section'     => 'bkc_tally_header_colors',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 100,
				'step' => 5,
			),
		)
	);
}
add_action( 'customize_register', 'bkc_tally_header_customize_register', 35 );

/**
 * Inline CSS for header CSS variables.
 */
function bkc_tally_header_inline_styles() {
	$bg_a   = bkc_tally_header_color( get_theme_mod( 'bkc_header_bg_a' ), '#0a1628' );
	$bg_b   = bkc_tally_header_color( get_theme_mod( 'bkc_header_bg_b' ), '#152a45' );
	$top_bg = bkc_tally_header_color( get_theme_mod( 'bkc_header_top_bar_bg' ), '#000000' );
	$top_op = (int) get_theme_mod( 'bkc_header_top_bar_opacity', 20 ) / 100;

	$top_text = bkc_tally_header_color( get_theme_mod( 'bkc_header_top_bar_text' ), '#f4f6f9' );
	$accent   = bkc_tally_header_color( get_theme_mod( 'bkc_header_accent' ), '#d4a84b' );
	$nav      = bkc_tally_header_color( get_theme_mod( 'bkc_header_nav_link' ), '#f4f6f9' );
	$nav_h    = bkc_tally_header_color( get_theme_mod( 'bkc_header_nav_link_hover' ), '#ffffff' );
	$title_c  = bkc_tally_header_color( get_theme_mod( 'bkc_header_site_title' ), '#ffffff' );

	$cta_bg   = bkc_tally_header_color( get_theme_mod( 'bkc_header_cta_bg' ), '#d4a84b' );
	$cta_bg_2 = bkc_tally_header_color( get_theme_mod( 'bkc_header_cta_bg_secondary' ), '#b8892f' );
	$cta_tx   = bkc_tally_header_color( get_theme_mod( 'bkc_header_cta_text' ), '#0a1628' );

	$scr_bg = bkc_tally_header_color( get_theme_mod( 'bkc_header_scrolled_bg' ), '#0a1628' );
	$scr_a  = (int) get_theme_mod( 'bkc_header_scrolled_opacity', 72 ) / 100;

	$sub_bg  = bkc_tally_header_color( get_theme_mod( 'bkc_header_submenu_bg' ), '#0f2744' );
	$glow_2c = bkc_tally_header_color( get_theme_mod( 'bkc_header_glow_secondary' ), '#3b82b4' );

	$rgb_a = bkc_tally_hex_to_rgb_triplet( $bg_a );

	$logo_h = (int) get_theme_mod( 'bkc_header_logo_max_height', 52 );
	$logo_h = max( 24, min( 160, $logo_h ) );

	$top_rgba    = bkc_tally_hex_to_rgba( $top_bg, $top_op );
	$scr_rgba    = bkc_tally_hex_to_rgba( $scr_bg, $scr_a );
	$glow_gold   = 'radial-gradient(circle, ' . bkc_tally_hex_to_rgba( $accent, 0.45 ) . ' 0%, transparent 70%)';
	$glow_cool   = 'radial-gradient(circle, ' . bkc_tally_hex_to_rgba( $glow_2c, 0.25 ) . ' 0%, transparent 70%)';
	$sub_rgba    = bkc_tally_hex_to_rgba( $sub_bg, 0.97 );
	$sub_border  = bkc_tally_hex_to_rgba( $accent, 0.2 );
	$sub_hover   = bkc_tally_hex_to_rgba( $accent, 0.12 );

	$border_grad = 'linear-gradient(90deg, transparent, ' . bkc_tally_hex_to_rgba( $accent, 0.5 ) . ' 20%, ' . bkc_tally_hex_to_rgba( $accent, 0.85 ) . ' 50%, ' . bkc_tally_hex_to_rgba( $accent, 0.5 ) . ' 80%, transparent)';

	$css = '
#site-header.site-header {
	--bkc-h-bg-a: ' . esc_html( $bg_a ) . ';
	--bkc-h-bg-b: ' . esc_html( $bg_b ) . ';
	--bkc-h-top-bg: ' . esc_html( $top_rgba ) . ';
	--bkc-h-top-text: ' . esc_html( $top_text ) . ';
	--bkc-h-top-text-muted: ' . esc_html( bkc_tally_hex_to_rgba( $top_text, 0.88 ) ) . ';
	--bkc-h-accent: ' . esc_html( $accent ) . ';
	--bkc-h-nav: ' . esc_html( $nav ) . ';
	--bkc-h-nav-hover: ' . esc_html( $nav_h ) . ';
	--bkc-h-title: ' . esc_html( $title_c ) . ';
	--bkc-h-cta-bg: ' . esc_html( $cta_bg ) . ';
	--bkc-h-cta-bg-2: ' . esc_html( $cta_bg_2 ) . ';
	--bkc-h-cta-text: ' . esc_html( $cta_tx ) . ';
	--bkc-h-scrolled: ' . esc_html( $scr_rgba ) . ';
	--bkc-h-submenu-bg: ' . esc_html( $sub_rgba ) . ';
	--bkc-h-submenu-border: ' . esc_html( $sub_border ) . ';
	--bkc-h-submenu-hover: ' . esc_html( $sub_hover ) . ';
	--bkc-h-glow-1: ' . esc_html( $glow_gold ) . ';
	--bkc-h-glow-2: ' . esc_html( $glow_cool ) . ';
	--bkc-h-border-line: ' . esc_html( $border_grad ) . ';
	--bkc-h-border-solid: ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.22 ) ) . ';
	--bkc-h-border-scrolled: ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.28 ) ) . ';
	--bkc-h-shadow: 0 4px 24px rgba(' . esc_html( $rgb_a ) . ', 0.35);
	--bkc-h-shadow-scrolled: 0 12px 40px rgba(' . esc_html( $rgb_a ) . ', 0.55);
	--bkc-h-nav-bg-hover: rgba(255, 255, 255, 0.06);
	--bkc-h-cta-shadow: 0 4px 20px ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.35 ) ) . ', inset 0 1px 0 rgba(255, 255, 255, 0.35);
	--bkc-h-cta-shadow-hover: 0 8px 28px ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.45 ) ) . ', inset 0 1px 0 rgba(255, 255, 255, 0.45);
	--bkc-h-menu-border: ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.35 ) ) . ';
	--bkc-h-menu-bg-hover: ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.2 ) ) . ';
	--bkc-h-menu-focus-ring: ' . esc_html( bkc_tally_hex_to_rgba( $accent, 0.15 ) ) . ';
	--bkc-h-logo-max: ' . esc_html( (string) $logo_h ) . 'px;
}
@media screen and (max-width: 1023px) {
	#site-header.site-header > .site-header__top {
		display: none !important;
		visibility: hidden !important;
		height: 0 !important;
		min-height: 0 !important;
		margin: 0 !important;
		padding: 0 !important;
		border: 0 !important;
		overflow: hidden !important;
		pointer-events: none !important;
		position: absolute !important;
		width: 1px !important;
		clip: rect(0, 0, 0, 0) !important;
		clip-path: inset(50%) !important;
	}
}
';

	wp_add_inline_style( 'bkc-tally-base', $css );
}
add_action( 'wp_enqueue_scripts', 'bkc_tally_header_inline_styles', 20 );

/**
 * CTA href from Customizer (supports #anchor, path, full URL).
 *
 * @return string Escaped URL.
 */
function bkc_tally_header_cta_url() {
	$raw = trim( (string) get_theme_mod( 'bkc_header_cta_url', '' ) );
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
