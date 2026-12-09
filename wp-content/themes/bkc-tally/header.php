<?php
/**
 * Theme header (used when not Elementor canvas).
 *
 * @package BKC_Tally
 */

$phone = function_exists( 'bkc_tally_get_phone' ) ? bkc_tally_get_phone() : '';
$email = get_theme_mod( 'bkc_inquiry_email', '' );

$show_top_bar       = (bool) get_theme_mod( 'bkc_header_show_top_bar', true );
$top_custom         = get_theme_mod( 'bkc_header_top_text', '' );
$show_top_phone     = (bool) get_theme_mod( 'bkc_header_show_top_phone', true );
$show_top_email     = (bool) get_theme_mod( 'bkc_header_show_top_email', true );
$show_cta           = (bool) get_theme_mod( 'bkc_header_show_cta', true );
$show_title_logo    = (bool) get_theme_mod( 'bkc_header_show_title_with_logo', true );
$show_sub_no_logo   = (bool) get_theme_mod( 'bkc_header_show_subtitle_no_logo', true );
$show_glows         = (bool) get_theme_mod( 'bkc_header_show_glows', true );
$menu_label         = get_theme_mod( 'bkc_header_menu_label', __( 'Menu', 'bkc-tally' ) );
$cta_text           = get_theme_mod( 'bkc_header_cta_text', __( 'Enquire now', 'bkc-tally' ) );

$top_line = is_string( $top_custom ) ? trim( $top_custom ) : '';
if ( '' === $top_line ) {
	$top_line = get_theme_mod( 'bkc_firm_tagline', '' );
}
if ( ! $top_line ) {
	$top_line = get_bloginfo( 'description', 'display' );
}

$top_has_content = ( $top_line || ( $phone && $show_top_phone ) || ( $email && $show_top_email ) );
$show_top        = $show_top_bar && $top_has_content;
/** Omit top bar markup on mobile UA so it never flashes if CSS is cached or blocked. */
$bkc_show_top_bar_markup = $show_top && ! ( function_exists( 'wp_is_mobile' ) && wp_is_mobile() );
$bkc_show_top_bar_markup = (bool) apply_filters( 'bkc_tally_show_header_top_bar_markup', $bkc_show_top_bar_markup, $show_top );

$header_classes = 'site-header';
if ( ! $show_glows ) {
	$header_classes .= ' site-header--no-glows';
}

$branding_classes = array( 'site-branding' );
if ( has_custom_logo() && ! $show_title_logo ) {
	$branding_classes[] = 'site-branding--hide-text';
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'bkc-tally' ); ?></a>
<header class="<?php echo esc_attr( $header_classes ); ?>" id="site-header" role="banner">
	<div class="site-header__bg" aria-hidden="true"></div>
	<div class="site-header__glow site-header__glow--1" aria-hidden="true"></div>
	<div class="site-header__glow site-header__glow--2" aria-hidden="true"></div>

	<?php if ( $bkc_show_top_bar_markup ) : ?>
		<div class="site-header__top">
			<div class="bkc-wrap site-header__top-inner">
				<?php if ( $top_line ) : ?>
					<p class="site-header__tagline"><?php echo esc_html( $top_line ); ?></p>
				<?php else : ?>
					<span class="site-header__tagline" aria-hidden="true"></span>
				<?php endif; ?>
				<div class="site-header__top-actions">
					<?php if ( $phone && $show_top_phone ) : ?>
						<a class="site-header__top-link site-header__top-link--phone" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>">
							<span class="site-header__top-icon" aria-hidden="true">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</span>
							<?php echo esc_html( $phone ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $email && $show_top_email ) : ?>
						<a class="site-header__top-link" href="mailto:<?php echo esc_attr( $email ); ?>" title="<?php echo esc_attr( $email ); ?>">
							<span class="site-header__top-icon" aria-hidden="true">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
							</span>
							<?php echo esc_html( $email ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<div class="bkc-wrap site-header__bar">
		<div class="site-header__inner">
			<div class="<?php echo esc_attr( implode( ' ', $branding_classes ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<div class="site-branding__logo"><?php the_custom_logo(); ?></div>
				<?php endif; ?>
				<div class="site-branding__text">
					<?php if ( is_front_page() && is_home() ) : ?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
					<?php else : ?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php endif; ?>
					<?php
					$desc = get_bloginfo( 'description', 'display' );
					if ( ( $desc || is_customize_preview() ) && ! has_custom_logo() && $show_sub_no_logo ) :
						?>
						<p class="site-description"><?php echo esc_html( get_theme_mod( 'bkc_firm_tagline', $desc ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false" aria-label="<?php echo esc_attr( $menu_label ); ?>">
				<span class="menu-toggle__bars" aria-hidden="true">
					<span class="menu-toggle__bar"></span>
					<span class="menu-toggle__bar"></span>
					<span class="menu-toggle__bar"></span>
				</span>
				<span class="menu-toggle__label"><?php echo esc_html( $menu_label ); ?></span>
			</button>

			<div class="site-header__nav-shell">
				<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'bkc-tally' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'fallback_cb'    => false,
							'container'      => false,
							'menu_class'     => 'main-navigation__list',
							'depth'          => 0,
						)
					);
					?>
				</nav>
			</div>

			<?php if ( $show_cta && $cta_text ) : ?>
				<div class="site-header__cta-wrap">
					<a class="site-header__cta" href="<?php echo function_exists( 'bkc_tally_header_cta_url' ) ? bkc_tally_header_cta_url() : esc_url( home_url( '/#contact' ) ); ?>">
						<span class="site-header__cta-shine" aria-hidden="true"></span>
						<?php echo esc_html( $cta_text ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<div class="site-header__backdrop" id="site-header-backdrop" aria-hidden="true"></div>
</header>
<main id="primary" class="site-main">
