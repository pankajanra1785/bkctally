<?php
/**
 * Elementor Contact Lead Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Contact_Lead_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_contact_lead'; }
	public function get_title() { return __('SST Contact Lead Card', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control('title', array('label' => __('Title', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Need Help Choosing a Package?', 'sst-pro-travel')));
		$this->add_control('desc', array('label' => __('Description', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Talk to our travel expert for quick recommendations.', 'sst-pro-travel')));
		$this->add_control('wa_label', array('label' => __('WhatsApp Button Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('WhatsApp', 'sst-pro-travel')));
		$this->add_control('call_label', array('label' => __('Call Button Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Call', 'sst-pro-travel')));
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control(
			'section_background',
			array(
				'label'     => __('Section background', 'sst-pro-travel'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sst-contact-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('card_bg', array('label' => __('Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card' => 'background: {{VALUE}};')));
		$this->add_control('title_color', array('label' => __('Title Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card h3' => 'color: {{VALUE}};')));
		$this->add_control('text_color', array('label' => __('Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card p' => 'color: {{VALUE}};')));
		$this->add_control('btn_bg', array('label' => __('Button Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-btn' => 'background: {{VALUE}}; border-color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		$wa_number = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', '919000000000'));
		$call_raw = (string) get_theme_mod('sst_call_number', '+91 90000 00000');
		$call_number = preg_replace('/[^0-9+]/', '', $call_raw);
		echo '<div class="sst-contact-wrap"><div class="sst-card">';
		echo '<h3>' . esc_html($s['title']) . '</h3>';
		echo '<p>' . esc_html($s['desc']) . '</p>';
		echo '<p><a class="sst-btn sst-btn-outline" href="' . esc_url('https://wa.me/' . $wa_number) . '" target="_blank" rel="noopener">' . esc_html($s['wa_label']) . '</a> <a class="sst-btn" href="' . esc_url('tel:' . $call_number) . '">' . esc_html($s['call_label']) . '</a></p>';
		echo '</div></div>';
	}
}
