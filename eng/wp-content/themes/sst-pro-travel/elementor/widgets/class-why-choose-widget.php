<?php
/**
 * Elementor Why Choose Us Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Why_Choose_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_why_choose'; }
	public function get_title() { return __('SST Why Choose Us', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-star'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control('title_1', array('label' => __('Card 1 Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Verified Itinerary', 'sst-pro-travel')));
		$this->add_control('desc_1', array('label' => __('Card 1 Description', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Clear package details and transparent inclusions.', 'sst-pro-travel')));
		$this->add_control('title_2', array('label' => __('Card 2 Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Quick Support', 'sst-pro-travel')));
		$this->add_control('desc_2', array('label' => __('Card 2 Description', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('WhatsApp and call assistance from experts.', 'sst-pro-travel')));
		$this->add_control('title_3', array('label' => __('Card 3 Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Best Value Plans', 'sst-pro-travel')));
		$this->add_control('desc_3', array('label' => __('Card 3 Description', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Flexible packages for different budgets.', 'sst-pro-travel')));
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control(
			'section_background',
			array(
				'label'     => __('Section background', 'sst-pro-travel'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sst-why-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('card_bg', array('label' => __('Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card' => 'background: {{VALUE}};')));
		$this->add_control('title_color', array('label' => __('Title Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card h3' => 'color: {{VALUE}};')));
		$this->add_control('text_color', array('label' => __('Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card p' => 'color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		echo '<div class="sst-why-wrap"><div class="sst-grid-3">';
		echo '<div class="sst-card"><h3>' . esc_html($s['title_1']) . '</h3><p>' . esc_html($s['desc_1']) . '</p></div>';
		echo '<div class="sst-card"><h3>' . esc_html($s['title_2']) . '</h3><p>' . esc_html($s['desc_2']) . '</p></div>';
		echo '<div class="sst-card"><h3>' . esc_html($s['title_3']) . '</h3><p>' . esc_html($s['desc_3']) . '</p></div>';
		echo '</div></div>';
	}
}
