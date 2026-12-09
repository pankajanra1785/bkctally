<?php
/**
 * Elementor CTA Banner Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_CTA_Banner_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_cta_banner'; }
	public function get_title() { return __('SST CTA Banner', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control('title', array('label' => __('Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Ready to Plan Your Next Journey?', 'sst-pro-travel')));
		$this->add_control('desc', array('label' => __('Description', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Get detailed itinerary, best pricing, and instant support from our travel experts.', 'sst-pro-travel')));
		$this->add_control('btn1', array('label' => __('Primary Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Request Free Quote', 'sst-pro-travel')));
		$this->add_control('url1', array('label' => __('Primary URL', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::URL, 'default' => array('url' => home_url('/custom-tour-plan'))));
		$this->add_control('btn2', array('label' => __('Secondary Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('View All Tours', 'sst-pro-travel')));
		$this->add_control('url2', array('label' => __('Secondary URL', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::URL, 'default' => array('url' => home_url('/tour-packages'))));
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control('bg', array('label' => __('Section background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-cta' => 'background-color: {{VALUE}};')));
		$this->add_control('title_color', array('label' => __('Title Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-cta h2' => 'color: {{VALUE}};')));
		$this->add_control('text_color', array('label' => __('Description Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-cta p' => 'color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		echo '<section class="sst-section sst-section-light"><div class="sst-container sst-home-cta"><div><h2>' . esc_html($s['title']) . '</h2><p>' . esc_html($s['desc']) . '</p></div><div class="sst-home-cta-actions">';
		if (! empty($s['url1']['url'])) {
			echo '<a class="sst-btn" href="' . esc_url($s['url1']['url']) . '">' . esc_html($s['btn1']) . '</a>';
		}
		if (! empty($s['url2']['url'])) {
			echo '<a class="sst-btn sst-btn-outline" href="' . esc_url($s['url2']['url']) . '">' . esc_html($s['btn2']) . '</a>';
		}
		echo '</div></div></section>';
	}
}
