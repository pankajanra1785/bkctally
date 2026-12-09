<?php
/**
 * Elementor: offer ticker (full width).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Offer ticker widget.
 */
class BKC_Tally_Widget_Offer_Ticker extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_offer_ticker';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Offer ticker', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-alert';
	}

	/**
	 * @return array
	 */
	public function get_categories() {
		return array( 'bkc-tally' );
	}

	/**
	 * @return array
	 */
	public function get_keywords() {
		return array( 'ticker', 'offer', 'marquee', 'bkc' );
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

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'line',
			array(
				'label'       => esc_html__( 'Line', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'New Tally Prime batch — Dwarka Mor | GST filing support | CA consultation', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Ticker lines', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array( 'line' => esc_html__( 'Tally & accounting courses — enquire today', 'bkc-tally' ) ),
					array( 'line' => esc_html__( 'CA services: ITR, GST, ROC — Dwarka Mor, Delhi', 'bkc-tally' ) ),
				),
				'title_field' => '{{{ line }}}',
			)
		);

		$this->add_control(
			'fallback_customizer',
			array(
				'label'       => esc_html__( 'Use Customizer text if lines empty', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label_on'    => esc_html__( 'Yes', 'bkc-tally' ),
				'label_off'   => esc_html__( 'No', 'bkc-tally' ),
				'default'     => 'yes',
			)
		);

		$this->add_responsive_control(
			'speed',
			array(
				'label'      => esc_html__( 'Animation duration (seconds)', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 's' ),
				'range'      => array(
					's' => array(
						'min'  => 10,
						'max'  => 120,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 's',
					'size' => 35,
				),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-el-ticker__track' => 'animation-duration: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Ticker bar', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bg_color',
			array(
				'label'     => esc_html__( 'Background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c9a227',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-ticker' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-ticker' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'typo',
				'selector' => '{{WRAPPER}} .bkc-el-ticker',
			)
		);

		$this->add_responsive_control(
			'padding_v',
			array(
				'label'      => esc_html__( 'Vertical padding', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 40 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-el-ticker' => 'padding-top: {{SIZE}}{{UNIT}}; padding-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_adv_layout',
			array(
				'label' => esc_html__( 'Layout', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$this->add_responsive_control(
			'margin_outer',
			array(
				'label'      => esc_html__( 'Outer margin', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}}' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output.
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$lines = array();

		if ( ! empty( $s['items'] ) && is_array( $s['items'] ) ) {
			foreach ( $s['items'] as $row ) {
				if ( ! empty( $row['line'] ) ) {
					$lines[] = $row['line'];
				}
			}
		}

		if ( empty( $lines ) && ! empty( $s['fallback_customizer'] ) && 'yes' === $s['fallback_customizer'] ) {
			$raw = (string) get_theme_mod( 'bkc_offer_ticker', '' );
			if ( $raw ) {
				$parts = preg_split( '/\|+/', $raw );
				foreach ( $parts as $p ) {
					$p = trim( $p );
					if ( $p ) {
						$lines[] = $p;
					}
				}
			}
		}

		if ( empty( $lines ) ) {
			$lines[] = esc_html__( 'Add ticker lines or set text in Customizer.', 'bkc-tally' );
		}

		$text = implode( ' &nbsp;•&nbsp; ', array_map( 'wp_strip_all_tags', $lines ) );
		?>
		<div class="bkc-el-ticker" role="region" aria-label="<?php echo esc_attr__( 'Offers', 'bkc-tally' ); ?>">
			<div class="bkc-el-ticker__viewport">
				<div class="bkc-el-ticker__track">
					<span class="bkc-el-ticker__text"><?php echo esc_html( $text ); ?></span>
					<span class="bkc-el-ticker__text" aria-hidden="true"><?php echo esc_html( $text ); ?></span>
				</div>
			</div>
		</div>
		<style>
			.elementor-widget-bkc_offer_ticker .bkc-el-ticker{overflow:hidden;width:100%;}
			.elementor-widget-bkc_offer_ticker .bkc-el-ticker__viewport{overflow:hidden;}
			.elementor-widget-bkc_offer_ticker .bkc-el-ticker__track{
				display:inline-flex;white-space:nowrap;gap:4rem;
				animation-name:bkcTickerMarquee;animation-timing-function:linear;animation-iteration-count:infinite;
			}
			@keyframes bkcTickerMarquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
		</style>
		<?php
	}
}
