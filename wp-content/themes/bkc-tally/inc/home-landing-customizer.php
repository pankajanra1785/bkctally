<?php
/**
 * Customizer: built-in home landing (hero + sections copy & toggles).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param mixed $value Value.
 * @return bool
 */
function bkc_tally_home_sanitize_bool( $value ) {
	return filter_var( $value, FILTER_VALIDATE_BOOLEAN );
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function bkc_tally_home_landing_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'bkc_tally_home_landing',
		array(
			'title'       => esc_html__( 'BKC Tally — Home page (theme layout)', 'bkc-tally' ),
			'description' => esc_html__( 'Used when the front page is not built with Elementor. Set a static front page under Settings → Reading.', 'bkc-tally' ),
			'priority'    => 32,
		)
	);

	$bool = 'bkc_tally_home_sanitize_bool';

	/* Hero */
	$wp_customize->add_setting( 'bkc_home_hero_kicker', array( 'default' => esc_html__( 'Dwarka Mor, Delhi', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_hero_kicker', array( 'label' => esc_html__( 'Hero — kicker line', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_hero_title', array( 'default' => esc_html__( 'Chartered Accountants & Tally institute you can trust', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_hero_title', array( 'label' => esc_html__( 'Hero — main headline', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_hero_subtitle', array( 'default' => esc_html__( 'Tally Prime, GST, ITR filing & CA services — practical training and expert guidance for students and businesses.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_hero_subtitle', array( 'label' => esc_html__( 'Hero — subtitle', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_home_hero_btn1_text', array( 'default' => esc_html__( 'View courses', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_hero_btn1_text', array( 'label' => esc_html__( 'Hero — primary button text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_hero_btn1_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'bkc_home_hero_btn1_url', array( 'label' => esc_html__( 'Hero — primary button URL', 'bkc-tally' ), 'description' => esc_html__( 'Empty = #courses on this page.', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_hero_btn2_text', array( 'default' => esc_html__( 'Talk to us', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_hero_btn2_text', array( 'label' => esc_html__( 'Hero — secondary button text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_hero_btn2_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'bkc_home_hero_btn2_url', array( 'label' => esc_html__( 'Hero — secondary button URL', 'bkc-tally' ), 'description' => esc_html__( 'Empty = #contact on this page.', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_hero_show_btn2', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_hero_show_btn2', array( 'label' => esc_html__( 'Hero — show secondary button', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_hero_youtube', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'bkc_home_hero_youtube',
		array(
			'label'       => esc_html__( 'Hero — YouTube URL or video ID (background)', 'bkc-tally' ),
			'description' => esc_html__( 'Muted autoplay loop. Leave empty for gradient only. Set WhatsApp under Contact for hero “also notify WhatsApp”.', 'bkc-tally' ),
			'section'     => 'bkc_tally_home_landing',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting( 'bkc_home_hero_show_form', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_hero_show_form', array( 'label' => esc_html__( 'Hero — show quick enquiry form', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_hero_form_heading', array( 'default' => esc_html__( 'Quick enquiry', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_hero_form_heading', array( 'label' => esc_html__( 'Hero — form heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_show_trust', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_trust', array( 'label' => esc_html__( 'Show trust / highlights strip', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_trust_items', array( 'default' => esc_html__( 'ICAI-aligned training | Practical Tally & GST labs | Small batches | Placement support', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_trust_items', array( 'label' => esc_html__( 'Trust strip — items (separate with |)', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	/* Courses */
	$wp_customize->add_setting( 'bkc_home_show_courses', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_courses', array( 'label' => esc_html__( 'Show courses section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_courses_title', array( 'default' => esc_html__( 'Popular courses', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_courses_title', array( 'label' => esc_html__( 'Courses — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_courses_sub', array( 'default' => esc_html__( 'Job-oriented programs with hands-on projects and certificate.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_courses_sub', array( 'label' => esc_html__( 'Courses — description', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_home_courses_count', array( 'default' => 6, 'sanitize_callback' => function ( $v ) {
		$n = absint( $v );
		return max( 2, min( 12, $n ? $n : 6 ) );
	} ) );
	$wp_customize->add_control( 'bkc_home_courses_count', array( 'label' => esc_html__( 'Courses — number to show', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'number', 'input_attrs' => array( 'min' => 2, 'max' => 12 ) ) );

	/* Services */
	$wp_customize->add_setting( 'bkc_home_show_services', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_services', array( 'label' => esc_html__( 'Show CA services section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_services_title', array( 'default' => esc_html__( 'CA & compliance services', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_services_title', array( 'label' => esc_html__( 'Services — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_services_sub', array( 'default' => esc_html__( 'GST, ITR, ROC and advisory — clear timelines and transparent pricing.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_services_sub', array( 'label' => esc_html__( 'Services — description', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_home_services_count', array( 'default' => 6, 'sanitize_callback' => function ( $v ) {
		$n = absint( $v );
		return max( 2, min( 12, $n ? $n : 6 ) );
	} ) );
	$wp_customize->add_control( 'bkc_home_services_count', array( 'label' => esc_html__( 'Services — number to show', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'number', 'input_attrs' => array( 'min' => 2, 'max' => 12 ) ) );

	/* Why us */
	$wp_customize->add_setting( 'bkc_home_show_why', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_why', array( 'label' => esc_html__( 'Show “Why choose us” section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_why_title', array( 'default' => esc_html__( 'Why students & businesses choose us', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_why_title', array( 'label' => esc_html__( 'Why us — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_why_sub', array( 'default' => esc_html__( 'A single trusted partner for learning and compliance.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_why_sub', array( 'label' => esc_html__( 'Why us — description', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$defs = array(
			1 => array( esc_html__( 'Expert faculty', 'bkc-tally' ), esc_html__( 'CA-led sessions with real case studies and doubt classes.', 'bkc-tally' ) ),
			2 => array( esc_html__( 'Modern curriculum', 'bkc-tally' ), esc_html__( 'Tally Prime, GST portal practice, and interview-ready skills.', 'bkc-tally' ) ),
			3 => array( esc_html__( 'Flexible batches', 'bkc-tally' ), esc_html__( 'Weekday & weekend options for working professionals.', 'bkc-tally' ) ),
			4 => array( esc_html__( 'End-to-end support', 'bkc-tally' ), esc_html__( 'From admission to placement assistance and CA desk queries.', 'bkc-tally' ) ),
		);
		$wp_customize->add_setting( 'bkc_home_why_' . $i . '_title', array( 'default' => $defs[ $i ][0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'bkc_home_why_' . $i . '_title', array( 'label' => sprintf( esc_html__( 'Why us — card %d title', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );
		$wp_customize->add_setting( 'bkc_home_why_' . $i . '_text', array( 'default' => $defs[ $i ][1], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'bkc_home_why_' . $i . '_text', array( 'label' => sprintf( esc_html__( 'Why us — card %d text', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );
	}

	/* Steps */
	$wp_customize->add_setting( 'bkc_home_show_steps', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_steps', array( 'label' => esc_html__( 'Show “How it works” steps', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_steps_title', array( 'default' => esc_html__( 'How it works', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_steps_title', array( 'label' => esc_html__( 'Steps — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$labels = array(
			1 => esc_html__( 'Enquire & visit', 'bkc-tally' ),
			2 => esc_html__( 'Choose your program', 'bkc-tally' ),
			3 => esc_html__( 'Learn & practice', 'bkc-tally' ),
			4 => esc_html__( 'Certify & grow', 'bkc-tally' ),
		);
		$wp_customize->add_setting( 'bkc_home_step_' . $i, array( 'default' => $labels[ $i ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'bkc_home_step_' . $i, array( 'label' => sprintf( esc_html__( 'Step %d title', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );
	}

	/* Testimonials */
	$wp_customize->add_setting( 'bkc_home_show_testimonials', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_testimonials', array( 'label' => esc_html__( 'Show testimonials section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_testimonials_title', array( 'default' => esc_html__( 'What our learners say', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_testimonials_title', array( 'label' => esc_html__( 'Testimonials — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( 'bkc_home_t_' . $i . '_quote', array( 'default' => $i === 1 ? esc_html__( 'Clear teaching and good lab practice — I got my first accounting job within two months.', 'bkc-tally' ) : ( $i === 2 ? esc_html__( 'GST return filing was explained step by step. Highly recommend for beginners.', 'bkc-tally' ) : esc_html__( 'Professional CA team for our startup compliance. Responses are always on time.', 'bkc-tally' ) ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'bkc_home_t_' . $i . '_quote', array( 'label' => sprintf( esc_html__( 'Testimonial %d — quote', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );
		$wp_customize->add_setting( 'bkc_home_t_' . $i . '_name', array( 'default' => $i === 1 ? esc_html__( 'Priya S.', 'bkc-tally' ) : ( $i === 2 ? esc_html__( 'Rahul M.', 'bkc-tally' ) : esc_html__( 'Neha K., Director', 'bkc-tally' ) ), 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'bkc_home_t_' . $i . '_name', array( 'label' => sprintf( esc_html__( 'Testimonial %d — name', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );
	}

	/* Mid CTA */
	$wp_customize->add_setting( 'bkc_home_show_mid_cta', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_mid_cta', array( 'label' => esc_html__( 'Show middle CTA band', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_mid_cta_title', array( 'default' => esc_html__( 'Ready to upskill or get compliant?', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_mid_cta_title', array( 'label' => esc_html__( 'Mid CTA — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_mid_cta_text', array( 'default' => esc_html__( 'Book a free counselling session or send us your requirement — we reply within one business day.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_mid_cta_text', array( 'label' => esc_html__( 'Mid CTA — text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_home_mid_cta_btn', array( 'default' => esc_html__( 'Enquire now', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_mid_cta_btn', array( 'label' => esc_html__( 'Mid CTA — button text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_mid_cta_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'bkc_home_mid_cta_url', array( 'label' => esc_html__( 'Mid CTA — button URL', 'bkc-tally' ), 'description' => esc_html__( 'Empty = #contact', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	/* Contact */
	$wp_customize->add_setting( 'bkc_home_show_contact', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_contact', array( 'label' => esc_html__( 'Show contact & enquiry section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_contact_title', array( 'default' => esc_html__( 'Get in touch', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_contact_title', array( 'label' => esc_html__( 'Contact — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_contact_sub', array( 'default' => esc_html__( 'Visit us at Dwarka Mor or drop a message — we will call you back.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_contact_sub', array( 'label' => esc_html__( 'Contact — intro text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	/* Spotlight (image + story) */
	$wp_customize->add_setting( 'bkc_home_show_spotlight', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_spotlight', array( 'label' => esc_html__( 'Show spotlight section (image + text)', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_spotlight_img', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'bkc_home_spotlight_img',
			array(
				'label'     => esc_html__( 'Spotlight — image', 'bkc-tally' ),
				'section'   => 'bkc_tally_home_landing',
				'mime_type' => 'image',
			)
		)
	);

	$wp_customize->add_setting( 'bkc_home_spotlight_title', array( 'default' => esc_html__( 'Practical training that shows on your CV', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_spotlight_title', array( 'label' => esc_html__( 'Spotlight — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_spotlight_text', array( 'default' => esc_html__( 'Work on real GST scenarios, Tally vouchers, and payroll cases in guided labs — not just theory. Our mentors map skills to what employers actually ask in interviews.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_spotlight_text', array( 'label' => esc_html__( 'Spotlight — text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'bkc_home_spotlight_btn', array( 'default' => esc_html__( 'Explore courses', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_spotlight_btn', array( 'label' => esc_html__( 'Spotlight — button text', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_spotlight_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'bkc_home_spotlight_url', array( 'label' => esc_html__( 'Spotlight — button URL (empty = #courses)', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	/* Facility cards */
	$wp_customize->add_setting( 'bkc_home_show_facility', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_facility', array( 'label' => esc_html__( 'Show “Campus & labs” section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_facility_title', array( 'default' => esc_html__( 'Where you learn matters', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_facility_title', array( 'label' => esc_html__( 'Facility — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting( 'bkc_home_facility_sub', array( 'default' => esc_html__( 'Comfortable classrooms, systems for every student, and a focused study environment.', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bkc_home_facility_sub', array( 'label' => esc_html__( 'Facility — intro', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );

	for ( $i = 1; $i <= 3; $i++ ) {
		$titles = array(
			1 => esc_html__( 'Computer lab', 'bkc-tally' ),
			2 => esc_html__( 'GST & ITR desk', 'bkc-tally' ),
			3 => esc_html__( 'Counselling lounge', 'bkc-tally' ),
		);
		$texts = array(
			1 => esc_html__( 'Latest Tally Prime builds, dual screens, and printer access for practice returns.', 'bkc-tally' ),
			2 => esc_html__( 'Walk in with documents — leave with filed returns and clear next steps.', 'bkc-tally' ),
			3 => esc_html__( 'One-to-one guidance for course choice, career paths, and CA services.', 'bkc-tally' ),
		);
		$wp_customize->add_setting( 'bkc_home_facility_' . $i . '_img', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'bkc_home_facility_' . $i . '_img',
				array(
					'label'     => sprintf( esc_html__( 'Facility card %d — image', 'bkc-tally' ), $i ),
					'section'   => 'bkc_tally_home_landing',
					'mime_type' => 'image',
				)
			)
		);
		$wp_customize->add_setting( 'bkc_home_facility_' . $i . '_title', array( 'default' => $titles[ $i ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'bkc_home_facility_' . $i . '_title', array( 'label' => sprintf( esc_html__( 'Facility %d — title', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );
		$wp_customize->add_setting( 'bkc_home_facility_' . $i . '_text', array( 'default' => $texts[ $i ], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'bkc_home_facility_' . $i . '_text', array( 'label' => sprintf( esc_html__( 'Facility %d — text', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );
	}

	/* FAQ */
	$wp_customize->add_setting( 'bkc_home_show_faq', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_faq', array( 'label' => esc_html__( 'Show FAQ section', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_faq_title', array( 'default' => esc_html__( 'Frequently asked questions', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_faq_title', array( 'label' => esc_html__( 'FAQ — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$faq_def_q = array(
		1 => esc_html__( 'Do you offer weekend batches?', 'bkc-tally' ),
		2 => esc_html__( 'Is placement assistance included?', 'bkc-tally' ),
		3 => esc_html__( 'Can businesses get only GST filing?', 'bkc-tally' ),
		4 => esc_html__( 'What is the batch size?', 'bkc-tally' ),
		5 => esc_html__( 'How do I pay fees?', 'bkc-tally' ),
	);
	$faq_def_a = array(
		1 => esc_html__( 'Yes — we run weekday and weekend options for working professionals. Ask for the current timetable.', 'bkc-tally' ),
		2 => esc_html__( 'We guide résumé, interview basics, and share openings where possible. Placement depends on market and your effort.', 'bkc-tally' ),
		3 => esc_html__( 'Absolutely. You can use our CA desk for GST, ITR, or ROC work without enrolling in a course.', 'bkc-tally' ),
		4 => esc_html__( 'We keep batches small so every student gets lab time and doubt support.', 'bkc-tally' ),
		5 => esc_html__( 'Fees can be paid in instalments for most programs — details are shared at admission.', 'bkc-tally' ),
	);
	for ( $i = 1; $i <= 5; $i++ ) {
		$wp_customize->add_setting( 'bkc_home_faq_' . $i . '_q', array( 'default' => $faq_def_q[ $i ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( 'bkc_home_faq_' . $i . '_q', array( 'label' => sprintf( esc_html__( 'FAQ %d — question', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );
		$wp_customize->add_setting( 'bkc_home_faq_' . $i . '_a', array( 'default' => $faq_def_a[ $i ], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'bkc_home_faq_' . $i . '_a', array( 'label' => sprintf( esc_html__( 'FAQ %d — answer', 'bkc-tally' ), $i ), 'section' => 'bkc_tally_home_landing', 'type' => 'textarea' ) );
	}

	/* Partners strip */
	$wp_customize->add_setting( 'bkc_home_show_partners', array( 'default' => true, 'sanitize_callback' => $bool ) );
	$wp_customize->add_control( 'bkc_home_show_partners', array( 'label' => esc_html__( 'Show partners / certifications strip', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'bkc_home_partners_title', array( 'default' => esc_html__( 'Trusted focus areas', 'bkc-tally' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bkc_home_partners_title', array( 'label' => esc_html__( 'Partners strip — heading', 'bkc-tally' ), 'section' => 'bkc_tally_home_landing', 'type' => 'text' ) );

	$wp_customize->add_setting(
		'bkc_home_partners_items',
		array(
			'default'           => esc_html__( 'Tally Prime · GST portal · Income tax e-filing · MCA filings · MSME support', 'bkc-tally' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bkc_home_partners_items',
		array(
			'label'       => esc_html__( 'Partners strip — items (separate with · or |)', 'bkc-tally' ),
			'section'     => 'bkc_tally_home_landing',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'bkc_tally_home_landing_customize_register', 37 );

/**
 * Resolve in-page anchor or URL for hero/mid CTA.
 *
 * @param string $url Saved URL.
 * @param string $fallback_anchor e.g. #contact.
 * @return string Escaped URL.
 */
function bkc_tally_home_resolve_cta_url( $url, $fallback_anchor = '#contact' ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return esc_url( untrailingslashit( home_url( '/' ) ) . ( 0 === strpos( $fallback_anchor, '#' ) ? $fallback_anchor : '#' . ltrim( $fallback_anchor, '#' ) ) );
	}
	if ( 0 === strpos( $url, '#' ) ) {
		return esc_url( untrailingslashit( home_url( '/' ) ) . $url );
	}
	if ( preg_match( '#^https?://#i', $url ) ) {
		return esc_url( $url );
	}
	if ( 0 === strpos( $url, '/' ) ) {
		return esc_url( home_url( $url ) );
	}
	return esc_url( home_url( '/' . $url ) );
}

/**
 * Whether to load theme home landing (not Elementor front).
 *
 * @return bool
 */
function bkc_tally_should_load_home_landing() {
	if ( is_page_template( 'page-templates/bkc-home-landing.php' ) ) {
		return true;
	}
	if ( ! is_front_page() || ! is_page() ) {
		return false;
	}
	$pid = get_queried_object_id();
	if ( ! $pid ) {
		return true;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->db ) ) {
		$db = \Elementor\Plugin::$instance->db;
		if ( is_callable( array( $db, 'is_built_with_elementor' ) ) && $db->is_built_with_elementor( $pid ) ) {
			return false;
		}
	}
	return true;
}
