<?php
/**
 * Elementor Tour Search Widget.
 */

if (! defined('ABSPATH')) {
	exit;
}

class SST_Tour_Search_Widget extends \Elementor\Widget_Base
{
	public function get_name() { return 'sst_tour_search'; }
	public function get_title() { return __('SST Tour Search', 'sst-pro-travel'); }
	public function get_icon() { return 'eicon-search'; }
	public function get_categories() { return array('general'); }

	protected function register_controls()
	{
		$this->start_controls_section('content', array('label' => __('Content', 'sst-pro-travel')));
		$this->add_control('button_label', array('label' => __('Button Label', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('Search', 'sst-pro-travel')));
		$this->end_controls_section();

		$this->start_controls_section('styles', array('label' => __('Style', 'sst-pro-travel'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
		$this->add_control('input_bg', array('label' => __('Input Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-archive-filter input' => 'background: {{VALUE}};')));
		$this->add_control('input_color', array('label' => __('Input Text Color', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-archive-filter input' => 'color: {{VALUE}};')));
		$this->add_control('btn_bg', array('label' => __('Button Background', 'sst-pro-travel'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array('{{WRAPPER}} .sst-btn' => 'background: {{VALUE}}; border-color: {{VALUE}};')));
		$this->end_controls_section();
	}

	protected function render()
	{
		$s = $this->get_settings_for_display();
		?>
		<form class="sst-archive-filter" method="get" action="<?php echo esc_url(home_url('/tour-packages')); ?>">
			<input type="text" name="tour_location" placeholder="<?php esc_attr_e('Destination', 'sst-pro-travel'); ?>">
			<input type="text" name="tour_category" placeholder="<?php esc_attr_e('Category', 'sst-pro-travel'); ?>">
			<input type="text" name="tour_duration" placeholder="<?php esc_attr_e('Duration', 'sst-pro-travel'); ?>">
			<button type="submit" class="sst-btn"><?php echo esc_html($s['button_label']); ?></button>
		</form>
		<?php
	}
}
