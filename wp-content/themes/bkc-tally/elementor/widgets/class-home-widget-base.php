<?php
/**
 * Shared base for home-landing markup widgets (Elementor).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base widget: home-landing CSS/JS + category.
 */
abstract class BKC_Tally_Elementor_Home_Widget_Base extends \Elementor\Widget_Base {

	/**
	 * @return array<int, string>
	 */
	public function get_categories() {
		return array( 'bkc-tally' );
	}

	/**
	 * @return array<int, string>
	 */
	public function get_style_depends() {
		return array( 'bkc-tally-home-landing' );
	}

	/**
	 * @return array<int, string>
	 */
	public function get_script_depends() {
		return array( 'bkc-tally-home-landing' );
	}
}
