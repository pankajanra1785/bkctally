<?php
/**
 * Elementor Destination Grid Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Destination_Grid_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_destination_grid'; }
	public function get_title() { return __('SST Destination Grid', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-gallery-grid'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control('count', array('label' => __('Items', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 20));
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control(
			'section_background',
			array(
				'label'     => __('Section background', 'sst-pro-travel'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sst-destination-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('badge_bg', array('label' => __('Tour count badge background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-dest-overlay-card__badge' => 'background: {{VALUE}};')));
		$this->add_control('badge_text', array('label' => __('Tour count text', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-dest-overlay-card__badge' => 'color: {{VALUE}};')));
		$this->add_control('kicker_color', array('label' => __('“Travel to” color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-dest-overlay-card__kicker' => 'color: {{VALUE}};')));
		$this->add_control('title_color', array('label' => __('Destination name color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-dest-overlay-card__title' => 'color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();
		$count = isset($settings['count']) ? absint($settings['count']) : 6;
		echo '<div class="sst-destination-wrap">';
		echo do_shortcode('[sst_destination_grid count="' . $count . '"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
	}
}
