<?php
/**
 * Elementor Home Strip Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Home_Strip_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_home_strip'; }
	public function get_title() { return __('SST Home Category Strip', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-menu-bar'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$repeater = new \Elementor\Repeater();
		$repeater->add_control('item_text', array('label' => __('Item', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Pilgrimage', 'sst-pro-travel')));

		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control(
			'items',
			array(
				'label'       => __('Strip Items', 'sst-pro-travel'),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(array('item_text' => 'Pilgrimage'), array('item_text' => 'Family Tours'), array('item_text' => 'Honeymoon')),
				'title_field' => '{{{ item_text }}}',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control('bg', array('label' => __('Section background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-strip' => 'background-color: {{VALUE}};')));
		$this->add_control('text', array('label' => __('Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-home-strip-grid div' => 'color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		echo '<section class="sst-home-strip"><div class="sst-container sst-home-strip-grid">';
		if (! empty($s['items'])) {
			foreach ($s['items'] as $item) {
				echo '<div>' . esc_html($item['item_text']) . '</div>';
			}
		}
		echo '</div></section>';
	}
}
