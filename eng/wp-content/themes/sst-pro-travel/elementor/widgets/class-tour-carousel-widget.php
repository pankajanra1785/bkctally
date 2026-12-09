<?php
/**
 * Elementor Tour Carousel Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Tour_Carousel_Widget extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'sst_tour_carousel';
	}

	public function get_title()
	{
		return __('SST Tour Carousel', 'sst-pro-travel');
	}

	public function get_icon()
	{
		return 'eicon-slider-push';
	}

	public function get_categories()
	{
		return array('general');
	}

	protected function register_controls()
	{
		$this->start_controls_section(
			'content_section',
			array('label' => __('Settings', 'sst-pro-travel'))
		);

		$this->add_control(
			'count',
			array(
				'label'   => __('Items', 'sst-pro-travel'),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 8,
				'min'     => 1,
				'max'     => 30,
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
					'{{WRAPPER}} .sst-carousel-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('card_bg', array('label' => __('Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-pkg-card' => 'background: {{VALUE}};')));
		$this->add_control('text_color', array('label' => __('Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-pkg-card__title a, {{WRAPPER}} .sst-pkg-card__excerpt, {{WRAPPER}} .sst-pkg-card__meta' => 'color: {{VALUE}};')));
		$this->add_control('cta_btn_bg', array('label' => __('CTA button (primary)', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-pkg-card__btn--cta' => 'background: {{VALUE}}; border-color: {{VALUE}}; color: #fff;')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$count = $this->get_settings_for_display('count');
		echo '<div class="sst-carousel-wrap">';
		echo do_shortcode('[sst_tour_carousel count="' . absint($count) . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
	}
}

