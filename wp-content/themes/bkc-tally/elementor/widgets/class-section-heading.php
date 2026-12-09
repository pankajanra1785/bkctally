<?php
/**
 * Elementor: section title + subtitle + optional eyebrow.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Section heading widget.
 */
class BKC_Tally_Widget_Section_Heading extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_section_heading';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Section heading', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-heading';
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
			'eyebrow',
			array(
				'label'       => esc_html__( 'Eyebrow / label', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Our courses', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'       => esc_html__( 'Subtitle', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Practical Tally Prime, GST, and accounting programs at Dwarka Mor.', 'bkc-tally' ),
				'rows'        => 3,
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'bkc-tally' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'bkc-tally' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'bkc-tally' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-sh' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Typography', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Eyebrow color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c9a227',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-sh__eyebrow' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title', 'bkc-tally' ),
				'selector' => '{{WRAPPER}} .bkc-el-sh__title',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-sh__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'sub_typo',
				'label'    => esc_html__( 'Subtitle', 'bkc-tally' ),
				'selector' => '{{WRAPPER}} .bkc-el-sh__subtitle',
			)
		);

		$this->add_control(
			'sub_color',
			array(
				'label'     => esc_html__( 'Subtitle color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#64748b',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-sh__subtitle' => 'color: {{VALUE}};',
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
		$tag = 'h2';
		?>
		<div class="bkc-el-sh" style="max-width:48rem;">
			<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
				<p class="bkc-el-sh__eyebrow" style="margin:0 0 0.35rem;font-weight:600;letter-spacing:0.06em;text-transform:uppercase;font-size:0.8rem;"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $s['title'] ) ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="bkc-el-sh__title" style="margin:0 0 0.75rem;line-height:1.2;"><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>
			<?php if ( ! empty( $s['subtitle'] ) ) : ?>
				<p class="bkc-el-sh__subtitle" style="margin:0;line-height:1.6;"><?php echo esc_html( $s['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
