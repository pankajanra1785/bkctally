<?php
/**
 * Elementor Tour Package Grid Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Tour_Package_Grid_Widget extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'sst_tour_packages_grid';
	}

	public function get_title()
	{
		return __('SST Tour Packages Grid', 'sst-pro-travel');
	}

	public function get_icon()
	{
		return 'eicon-products';
	}

	public function get_categories()
	{
		return array('general');
	}

	protected function register_controls()
	{
		$this->start_controls_section(
			'content_section',
			array(
				'label' => __('Settings', 'sst-pro-travel'),
			)
		);

		$this->add_control(
			'count',
			array(
				'label'       => __('Packages per category', 'sst-pro-travel'),
				'description' => __('How many package cards to show under each category heading.', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 6,
				'min'         => 1,
				'max'         => 20,
			)
		);
		$this->add_control(
			'max_categories',
			array(
				'label'       => __('Category sections to show', 'sst-pro-travel'),
				'description' => __('0 = all categories that have packages.', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'max'         => 30,
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'style_section',
			array(
				'label' => __('Style', 'sst-pro-travel'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'section_background',
			array(
				'label'     => __('Section background', 'sst-pro-travel'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sst-package-grid-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('card_bg', array('label' => __('Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-pkg-card' => 'background: {{VALUE}};')));
		$this->add_control('btn_bg', array('label' => __('CTA button (primary)', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-pkg-card__btn--cta' => 'background: {{VALUE}}; border-color: {{VALUE}}; color: #fff;')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		$count = isset($s['count']) ? absint($s['count']) : 6;
		$max   = isset($s['max_categories']) ? absint($s['max_categories']) : 0;
		echo '<div class="sst-package-grid-wrap">';
		echo do_shortcode('[sst_tour_packages_by_category count="' . $count . '" max_categories="' . $max . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
	}
}

