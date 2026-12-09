<?php
/**
 * Elementor: category + widget registration.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param \Elementor\Elements_Manager $elements_manager Manager.
 */
function bkc_tally_elementor_category( $elements_manager ) {
	$elements_manager->add_category(
		'bkc-tally',
		array(
			'title' => esc_html__( 'BKC Tally', 'bkc-tally' ),
			'icon'  => 'fa fa-briefcase',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'bkc_tally_elementor_category' );

/**
 * Register widgets when Elementor loads.
 *
 * @param object $widgets_manager Widgets manager.
 */
function bkc_tally_elementor_register_widget_instance( $widgets_manager, $widget_instance ) {
	if ( is_object( $widgets_manager ) && is_callable( array( $widgets_manager, 'register' ) ) ) {
		$widgets_manager->register( $widget_instance );
		return;
	}
	if ( is_object( $widgets_manager ) && is_callable( array( $widgets_manager, 'register_widget_type' ) ) ) {
		$widgets_manager->register_widget_type( $widget_instance );
	}
}

/**
 * Register widgets when Elementor loads.
 *
 * @param object $widgets_manager Widgets manager.
 */
function bkc_tally_register_elementor_widgets( $widgets_manager ) {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;

	$dir = get_template_directory() . '/elementor/widgets/';
	$files = array(
		'class-home-widget-base.php',
		'class-offer-ticker.php',
		'class-header-bar.php',
		'class-hero-youtube.php',
		'class-home-hero-landing.php',
		'class-home-trust-marquee.php',
		'class-home-partners.php',
		'class-home-courses-section.php',
		'class-home-services-section.php',
		'class-home-spotlight.php',
		'class-home-facility.php',
		'class-home-why-us.php',
		'class-home-steps.php',
		'class-home-testimonials.php',
		'class-home-faq.php',
		'class-home-mid-cta.php',
		'class-home-contact.php',
		'class-section-heading.php',
		'class-courses-grid.php',
		'class-services-grid.php',
		'class-quick-inquiry.php',
		'class-cta-buttons.php',
	);
	foreach ( $files as $f ) {
		$p = $dir . $f;
		if ( is_readable( $p ) ) {
			require_once $p;
		}
	}

	if ( class_exists( 'BKC_Tally_Widget_Offer_Ticker' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Offer_Ticker() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Header_Bar' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Header_Bar() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Hero_Youtube' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Hero_Youtube() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Section_Heading' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Section_Heading() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Courses_Grid' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Courses_Grid() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Services_Grid' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Services_Grid() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Quick_Inquiry' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Quick_Inquiry() );
	}
	if ( class_exists( 'BKC_Tally_Widget_CTA_Buttons' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_CTA_Buttons() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Hero_Landing' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Hero_Landing() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Trust_Marquee' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Trust_Marquee() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Partners' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Partners() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Courses_Section' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Courses_Section() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Services_Section' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Services_Section() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Spotlight' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Spotlight() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Facility' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Facility() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Why_Us' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Why_Us() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Steps' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Steps() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Testimonials' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Testimonials() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Faq' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Faq() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Mid_Cta' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Mid_Cta() );
	}
	if ( class_exists( 'BKC_Tally_Widget_Home_Contact' ) ) {
		bkc_tally_elementor_register_widget_instance( $widgets_manager, new BKC_Tally_Widget_Home_Contact() );
	}
}
add_action( 'elementor/widgets/register', 'bkc_tally_register_elementor_widgets' );
add_action( 'elementor/widgets/widgets_registered', 'bkc_tally_register_elementor_widgets' );
