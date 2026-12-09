<?php
/**
 * Elementor Testimonial Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Testimonial_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_testimonial'; }
	public function get_title() { return __('SST Testimonials', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-testimonial'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$repeater = new \Elementor\Repeater();
		$repeater->add_control('quote', array('label' => __('Quote', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Fast service and smooth booking process.', 'sst-pro-travel')));
		$repeater->add_control('name', array('label' => __('Name', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Client Review', 'sst-pro-travel')));

		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control(
			'items',
			array(
				'label'       => __('Testimonials', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(array('quote' => __('Excellent support and clear itinerary.', 'sst-pro-travel'), 'name' => 'Priya S.')),
				'title_field' => '{{{ name }}}',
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
					'{{WRAPPER}} .sst-testimonial-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('card_bg', array('label' => __('Card Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card' => 'background: {{VALUE}};')));
		$this->add_control('text_color', array('label' => __('Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-card p, {{WRAPPER}} .sst-card strong' => 'color: {{VALUE}};')));
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array('name' => 'quote_typo', 'selector' => '{{WRAPPER}} .sst-card p')
		);
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		echo '<div class="sst-testimonial-wrap"><div class="sst-grid-3">';
		if (! empty($s['items'])) {
			foreach ($s['items'] as $item) {
				echo '<div class="sst-card"><p>' . esc_html($item['quote']) . '</p><strong>- ' . esc_html($item['name']) . '</strong></div>';
			}
		}
		echo '</div></div>';
	}
}
