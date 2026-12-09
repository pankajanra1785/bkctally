<?php
/**
 * Customizer: global contact, ticker, institute & firm name.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function bkc_tally_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'bkc_tally_contact',
		array(
			'title'    => esc_html__( 'BKC Tally — Contact & offers', 'bkc-tally' ),
			'priority' => 35,
		)
	);

	$wp_customize->add_setting(
		'bkc_firm_tagline',
		array(
			'default'           => esc_html__( 'Chartered Accountants · Tally & Accounting Institute — Dwarka Mor, Delhi', 'bkc-tally' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'bkc_firm_tagline',
		array(
			'label'   => esc_html__( 'Public tagline (footer / SEO)', 'bkc-tally' ),
			'section' => 'bkc_tally_contact',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bkc_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bkc_phone',
		array(
			'label'   => esc_html__( 'Primary phone (display & tel: link)', 'bkc-tally' ),
			'section' => 'bkc_tally_contact',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bkc_whatsapp',
		array(
			'default'           => '',
			'sanitize_callback' => function ( $v ) {
				return preg_replace( '/\D+/', '', (string) $v );
			},
		)
	);
	$wp_customize->add_control(
		'bkc_whatsapp',
		array(
			'label'       => esc_html__( 'WhatsApp number (digits, with country code)', 'bkc-tally' ),
			'description' => esc_html__( 'Used when “open WhatsApp for visitor” is enabled. Example: 919876543210', 'bkc-tally' ),
			'section'     => 'bkc_tally_contact',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'bkc_inquiry_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'bkc_inquiry_email',
		array(
			'label'       => esc_html__( 'Inquiry form email', 'bkc-tally' ),
			'description' => esc_html__( 'Leave empty to use site admin email.', 'bkc-tally' ),
			'section'     => 'bkc_tally_contact',
			'type'        => 'email',
		)
	);

	$bkc_inq_bool = function ( $value ) {
		return filter_var( $value, FILTER_VALIDATE_BOOLEAN );
	};

	$wp_customize->add_setting(
		'bkc_inquiry_notify_email',
		array(
			'default'           => true,
			'sanitize_callback' => $bkc_inq_bool,
		)
	);
	$wp_customize->add_control(
		'bkc_inquiry_notify_email',
		array(
			'label'       => esc_html__( 'Email each enquiry to the address above', 'bkc-tally' ),
			'description' => esc_html__( 'Sends a copy when someone submits any theme enquiry form.', 'bkc-tally' ),
			'section'     => 'bkc_tally_contact',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_inquiry_save_log',
		array(
			'default'           => true,
			'sanitize_callback' => $bkc_inq_bool,
		)
	);
	$wp_customize->add_control(
		'bkc_inquiry_save_log',
		array(
			'label'       => esc_html__( 'Save enquiries in dashboard (Tools → BKC enquiries)', 'bkc-tally' ),
			'section'     => 'bkc_tally_contact',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_inquiry_open_whatsapp',
		array(
			'default'           => true,
			'sanitize_callback' => $bkc_inq_bool,
		)
	);
	$wp_customize->add_control(
		'bkc_inquiry_open_whatsapp',
		array(
			'label'       => esc_html__( 'Also open WhatsApp for the visitor (prefilled message)', 'bkc-tally' ),
			'description' => esc_html__( 'Requires WhatsApp number above. Form still posts to your site so email/log run. Works on all theme & Elementor enquiry forms.', 'bkc-tally' ),
			'section'     => 'bkc_tally_contact',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'bkc_address',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'bkc_address',
		array(
			'label'   => esc_html__( 'Address (Dwarka Mor, Delhi)', 'bkc-tally' ),
			'section' => 'bkc_tally_contact',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'bkc_offer_ticker',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'bkc_offer_ticker',
		array(
			'label'       => esc_html__( 'Offer ticker (default text)', 'bkc-tally' ),
			'description' => esc_html__( 'Separate lines with | to rotate items. Used if Elementor ticker leaves default empty.', 'bkc-tally' ),
			'section'     => 'bkc_tally_contact',
			'type'        => 'textarea',
		)
	);
}
add_action( 'customize_register', 'bkc_tally_customize_register' );
