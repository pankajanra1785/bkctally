<?php
/**
 * Elementor: standalone quick enquiry form.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Quick inquiry widget.
 */
class BKC_Tally_Widget_Quick_Inquiry extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_quick_inquiry';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Quick enquiry form', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	/**
	 * @return array
	 */
	public function get_categories() {
		return array( 'bkc-tally' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Quick enquiry', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'context',
			array(
				'label'   => esc_html__( 'Context (email tag)', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'elementor',
			)
		);

		$this->add_control(
			'post_id',
			array(
				'label'       => esc_html__( 'Related post ID (optional)', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'default'     => 0,
				'description' => esc_html__( 'Links enquiry to a course/service ID.', 'bkc-tally' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_box',
			array(
				'label' => esc_html__( 'Box', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'box_bg',
			array(
				'label'     => esc_html__( 'Background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .bkc-inquiry' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border',
				'selector' => '{{WRAPPER}} .bkc-inquiry',
			)
		);

		$this->add_responsive_control(
			'box_padding',
			array(
				'label'      => esc_html__( 'Padding', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-inquiry' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .bkc-inquiry',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_btn',
			array(
				'label' => esc_html__( 'Submit button', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => array(
					'{{WRAPPER}} .bkc-inquiry button[type="submit"]' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Text color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .bkc-inquiry button[type="submit"]' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s = $this->get_settings_for_display();
		get_template_part(
			'template-parts/inquiry-form',
			null,
			array(
				'heading' => $s['heading'] ?? '',
				'context' => isset( $s['context'] ) ? sanitize_title( $s['context'] ) : 'elementor',
				'post_id' => isset( $s['post_id'] ) ? absint( $s['post_id'] ) : 0,
			)
		);
	}
}
