<?php
/**
 * Elementor Tour Category Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Tour_Category_Widget extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'sst_tour_categories';
	}

	public function get_title()
	{
		return __('SST Tour Categories', 'sst-pro-travel');
	}

	public function get_icon()
	{
		return 'eicon-posts-grid';
	}

	public function get_categories()
	{
		return array('general');
	}

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control(
			'count',
			array(
				'label'       => __('Number of category cards', 'sst-pro-travel'),
				'description' => __('0 = show all categories that have packages.', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'max'         => 50,
			)
		);
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control(
			'section_background',
			array(
				'label'     => __('Section background', 'sst-pro-travel'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sst-category-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('card_bg', array('label' => __('Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-term-card' => 'background: {{VALUE}};')));
		$this->add_control('title_color', array('label' => __('Title Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-term-card__title' => 'color: {{VALUE}};')));
		$this->add_control('text_color', array('label' => __('Description Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-term-card__desc' => 'color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		$c = isset($s['count']) ? absint($s['count']) : 0;
		echo '<div class="sst-category-wrap">';
		echo do_shortcode('[sst_tour_categories count="' . $c . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
	}
}

