<?php
/**
 * Elementor FAQ Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_FAQ_Accordion_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_faq_accordion'; }
	public function get_title() { return __('SST FAQ Accordion', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-accordion'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$repeater = new \Elementor\Repeater();
		$repeater->add_control('question', array('label' => __('Question', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Can I customize my tour?', 'sst-pro-travel')));
		$repeater->add_control('answer', array('label' => __('Answer', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('Yes, we build custom plans as per your requirements.', 'sst-pro-travel')));

		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control(
			'items',
			array(
				'label'       => __('FAQ Items', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(array('question' => __('Can I customize my tour?', 'sst-pro-travel'), 'answer' => __('Yes, we build custom plans as per your requirements.', 'sst-pro-travel'))),
				'title_field' => '{{{ question }}}',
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
					'{{WRAPPER}} .sst-faq-wrap' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control('faq_bg', array('label' => __('Item Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-faq-item' => 'background: {{VALUE}};')));
		$this->add_control('faq_text', array('label' => __('Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-faq-item summary, {{WRAPPER}} .sst-faq-item p' => 'color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		if (empty($s['items'])) {
			return;
		}
		echo '<div class="sst-faq-wrap">';
		foreach ($s['items'] as $item) {
			echo '<div class="sst-faq-item"><details><summary>' . esc_html($item['question']) . '</summary><p>' . esc_html($item['answer']) . '</p></details></div>';
		}
		echo '</div>';
	}
}
