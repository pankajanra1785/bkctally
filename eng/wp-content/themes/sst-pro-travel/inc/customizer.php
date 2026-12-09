<?php
/**
 * Theme customizer controls.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Allowed HTML in offer ticker lines (links, basic emphasis).
 *
 * @return array
 */
function sst_ticker_allowed_html()
{
	return array(
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
			'title'  => true,
			'class'  => true,
		),
		'strong' => array(),
		'em'     => array(),
		'span'   => array('class' => true),
		'br'     => array(),
	);
}

/**
 * @param string $input Raw textarea from Customizer.
 * @return string
 */
function sst_sanitize_ticker_lines($input)
{
	$input = (string) $input;
	$lines = preg_split('/\r\n|\r|\n/', $input);
	$clean = array();
	foreach ($lines as $line) {
		$line = trim($line);
		if ($line === '') {
			continue;
		}
		$clean[] = wp_kses($line, sst_ticker_allowed_html());
	}

	return implode("\n", $clean);
}

/**
 * @param string $url Package card CTA URL (http, tel, mailto, empty).
 * @return string
 */
function sst_sanitize_pkg_cta_url($url)
{
	$url = trim((string) $url);
	if ($url === '') {
		return '';
	}

	return esc_url_raw($url, array('http', 'https', 'mailto', 'tel'));
}

function sst_customize_register($wp_customize)
{
	$wp_customize->add_section(
		'sst_offer_ticker',
		array(
			'title'       => __('Offer Ticker (Top Bar)', 'sst-pro-travel'),
			'description' => __('Shows a scrolling strip above the header. Add one offer per line. Basic HTML allowed for links.', 'sst-pro-travel'),
			'priority'    => 25,
		)
	);

	$wp_customize->add_setting(
		'sst_ticker_enabled',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'sst_ticker_enabled',
		array(
			'label'   => __('Enable offer ticker', 'sst-pro-travel'),
			'section' => 'sst_offer_ticker',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'sst_ticker_lines',
		array(
			'default'           => '',
			'sanitize_callback' => 'sst_sanitize_ticker_lines',
		)
	);

	$wp_customize->add_control(
		'sst_ticker_lines',
		array(
			'label'       => __('Ticker lines', 'sst-pro-travel'),
			'description' => __('One message per line. Example: Early bird 15% off on Dubai — Book now!', 'sst-pro-travel'),
			'section'     => 'sst_offer_ticker',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'sst_ticker_bg',
		array(
			'default'           => '#0f172a',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'sst_ticker_bg',
			array(
				'label'   => __('Ticker background', 'sst-pro-travel'),
				'section' => 'sst_offer_ticker',
			)
		)
	);

	$wp_customize->add_setting(
		'sst_ticker_text_color',
		array(
			'default'           => '#f8fafc',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'sst_ticker_text_color',
			array(
				'label'   => __('Ticker text color', 'sst-pro-travel'),
				'section' => 'sst_offer_ticker',
			)
		)
	);

	$wp_customize->add_setting(
		'sst_ticker_accent_color',
		array(
			'default'           => '#fbbf24',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'sst_ticker_accent_color',
			array(
				'label'   => __('Separator / highlight color', 'sst-pro-travel'),
				'section' => 'sst_offer_ticker',
			)
		)
	);

	$wp_customize->add_setting(
		'sst_ticker_duration',
		array(
			'default'           => 45,
			'sanitize_callback' => function ($value) {
				$n = absint($value);
				return $n >= 10 && $n <= 120 ? $n : 45;
			},
		)
	);

	$wp_customize->add_control(
		'sst_ticker_duration',
		array(
			'label'       => __('Scroll duration (seconds)', 'sst-pro-travel'),
			'description' => __('Higher = slower. Range 10–120.', 'sst-pro-travel'),
			'section'     => 'sst_offer_ticker',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 10,
				'max'  => 120,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_section(
		'sst_theme_colors',
		array(
			'title'    => __('Theme Colors', 'sst-pro-travel'),
			'priority' => 30,
		)
	);

	$colors = array(
		'sst_header_bg'   => array('Header Background', '#ffffff'),
		'sst_accent_color' => array('Accent Color', '#0b5fff'),
		'sst_footer_bg'   => array('Footer Background', '#0b1220'),
		'sst_footer_text' => array('Footer Text Color', '#f2f5f8'),
	);

	foreach ($colors as $setting => $data) {
		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $data[1],
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting,
				array(
					'label'   => __($data[0], 'sst-pro-travel'),
					'section' => 'sst_theme_colors',
				)
			)
		);
	}

	$wp_customize->add_section(
		'sst_blog_settings',
		array(
			'title'    => __('Blog Settings', 'sst-pro-travel'),
			'priority' => 35,
		)
	);

	$wp_customize->add_setting(
		'sst_blog_layout',
		array(
			'default'           => 'right-sidebar',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sst_blog_layout',
		array(
			'label'   => __('Blog Layout', 'sst-pro-travel'),
			'section' => 'sst_blog_settings',
			'type'    => 'select',
			'choices' => array(
				'right-sidebar' => __('Right Sidebar', 'sst-pro-travel'),
				'left-sidebar'  => __('Left Sidebar', 'sst-pro-travel'),
				'full-width'    => __('Full Width', 'sst-pro-travel'),
			),
		)
	);

	$wp_customize->add_section(
		'sst_contact_settings',
		array(
			'title'    => __('Contact & Booking Settings', 'sst-pro-travel'),
			'priority' => 40,
		)
	);

	$wp_customize->add_setting(
		'sst_whatsapp_number',
		array(
			'default'           => '919000000000',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sst_whatsapp_number',
		array(
			'label'       => __('WhatsApp Number (with country code)', 'sst-pro-travel'),
			'description' => __('Example: 919876543210', 'sst-pro-travel'),
			'section'     => 'sst_contact_settings',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'sst_call_number',
		array(
			'default'           => '+91 90000 00000',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sst_call_number',
		array(
			'label'       => __('Call Number', 'sst-pro-travel'),
			'description' => __('Shown in header/footer and call buttons.', 'sst-pro-travel'),
			'section'     => 'sst_contact_settings',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'sst_contact_email',
		array(
			'default'           => 'info@theindiaexpedition.com',
			'sanitize_callback' => 'sanitize_email',
		)
	);

	$wp_customize->add_control(
		'sst_contact_email',
		array(
			'label'   => __('Contact Email', 'sst-pro-travel'),
			'section' => 'sst_contact_settings',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting(
		'sst_header_whatsapp_label',
		array(
			'default'           => 'WhatsApp',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sst_header_whatsapp_label',
		array(
			'label'   => __('Header WhatsApp Button Label', 'sst-pro-travel'),
			'section' => 'sst_contact_settings',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sst_header_call_label',
		array(
			'default'           => 'Call Now',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sst_header_call_label',
		array(
			'label'   => __('Header Call Button Label', 'sst-pro-travel'),
			'section' => 'sst_contact_settings',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'sst_pkg_card_cta_label',
		array(
			'default'           => __('Book now', 'sst-pro-travel'),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sst_pkg_card_cta_label',
		array(
			'label'       => __('Tour package cards — CTA button label', 'sst-pro-travel'),
			'description' => __('Second button next to “Explore” (e.g. Book now, Enquire, WhatsApp).', 'sst-pro-travel'),
			'section'     => 'sst_contact_settings',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'sst_pkg_card_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'sst_sanitize_pkg_cta_url',
		)
	);

	$wp_customize->add_control(
		'sst_pkg_card_cta_url',
		array(
			'label'       => __('Tour package cards — CTA URL (optional)', 'sst-pro-travel'),
			'description' => __('Leave empty to open WhatsApp with this package name (uses WhatsApp number above). Or paste a full URL, tel:+…, or mailto:…', 'sst-pro-travel'),
			'section'     => 'sst_contact_settings',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'sst_thank_you_page_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'sst_thank_you_page_url',
		array(
			'label'       => __('Optional Thank You Page URL', 'sst-pro-travel'),
			'description' => __('If set, booking forms redirect here instead of WhatsApp.', 'sst-pro-travel'),
			'section'     => 'sst_contact_settings',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'sst_hero_youtube_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'sst_hero_youtube_url',
		array(
			'label'       => __('Hero YouTube Background URL', 'sst-pro-travel'),
			'description' => __('Paste full YouTube URL for homepage hero background.', 'sst-pro-travel'),
			'section'     => 'sst_contact_settings',
			'type'        => 'url',
		)
	);
}
add_action('customize_register', 'sst_customize_register');

