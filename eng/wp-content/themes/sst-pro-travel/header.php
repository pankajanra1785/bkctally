<?php
/**
 * Header template.
 *
 * @package SST_Pro_Travel
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sst-skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'sst-pro-travel'); ?></a>
<?php echo sst_get_offer_ticker_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<header class="sst-header">
	<div class="sst-container sst-header-inner">
		<div class="sst-header-bar">
			<div class="sst-logo-wrap">
				<?php if (has_custom_logo()) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url(home_url('/')); ?>" class="sst-site-title"><?php bloginfo('name'); ?></a>
				<?php endif; ?>
			</div>
			<button type="button" class="sst-nav-toggle" id="sst-nav-toggle" aria-expanded="false" aria-controls="sst-header-panel" aria-label="<?php esc_attr_e('Open menu', 'sst-pro-travel'); ?>">
				<span class="sst-nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
			</button>
			<div id="sst-header-panel" class="sst-header-panel">
				<nav class="sst-nav" aria-label="<?php esc_attr_e('Primary', 'sst-pro-travel'); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'sst-primary-menu',
							'fallback_cb'    => '__return_false',
						)
					);
					?>
				</nav>
				<div class="sst-header-ctas">
					<?php
					$wa_number   = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', '919000000000'));
					$call_raw    = (string) get_theme_mod('sst_call_number', '+91 90000 00000');
					$call_number = preg_replace('/[^0-9+]/', '', $call_raw);
					$wa_label    = (string) get_theme_mod('sst_header_whatsapp_label', __('WhatsApp', 'sst-pro-travel'));
					$call_label  = (string) get_theme_mod('sst_header_call_label', __('Call Now', 'sst-pro-travel'));
					?>
					<a class="sst-btn sst-btn-sm sst-btn-outline sst-header-cta-wa" href="<?php echo esc_url('https://wa.me/' . $wa_number); ?>" target="_blank" rel="noopener"><?php echo esc_html($wa_label); ?></a>
					<a class="sst-btn sst-btn-sm sst-header-cta-call" href="<?php echo esc_url('tel:' . $call_number); ?>"><?php echo esc_html($call_label); ?></a>
				</div>
			</div>
		</div>
	</div>
</header>
<main id="primary" class="site-main">
