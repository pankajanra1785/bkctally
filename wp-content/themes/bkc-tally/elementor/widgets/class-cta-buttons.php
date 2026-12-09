<?php
/**
 * Elementor: Call + WhatsApp buttons.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CTA buttons widget.
 */
class BKC_Tally_Widget_CTA_Buttons extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_cta_buttons';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Call & WhatsApp', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-button';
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
			'use_customizer',
			array(
				'label'       => esc_html__( 'Use Customizer phone & WhatsApp', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'label_on'    => esc_html__( 'Yes', 'bkc-tally' ),
				'label_off'   => esc_html__( 'No', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'phone_override',
			array(
				'label'     => esc_html__( 'Phone (override)', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array( 'use_customizer!' => 'yes' ),
			)
		);

		$this->add_control(
			'whatsapp_override',
			array(
				'label'       => esc_html__( 'WhatsApp digits (override)', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( 'Country code + number, digits only.', 'bkc-tally' ),
				'condition'   => array( 'use_customizer!' => 'yes' ),
			)
		);

		$this->add_control(
			'whatsapp_message',
			array(
				'label'       => esc_html__( 'WhatsApp prefilled message', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Hi, I would like to know more about BKC Tally.', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'call_label',
			array(
				'label'   => esc_html__( 'Call button label', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Call now', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'wa_label',
			array(
				'label'   => esc_html__( 'WhatsApp button label', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'WhatsApp', 'bkc-tally' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Buttons', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 12 ),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-el-cta' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'call_bg',
			array(
				'label'     => esc_html__( 'Call background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c9a227',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-cta__call' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'call_text',
			array(
				'label'     => esc_html__( 'Call text', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-cta__call' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'wa_bg',
			array(
				'label'     => esc_html__( 'WhatsApp background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#25D366',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-cta__wa' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'wa_text',
			array(
				'label'     => esc_html__( 'WhatsApp text', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-cta__wa' => 'color: {{VALUE}};',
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
		if ( 'yes' === ( $s['use_customizer'] ?? '' ) ) {
			$phone = bkc_tally_get_phone();
			$wa    = bkc_tally_get_whatsapp();
		} else {
			$phone = $s['phone_override'] ?? '';
			$wa    = preg_replace( '/\D+/', '', (string) ( $s['whatsapp_override'] ?? '' ) );
		}
		$tel = $phone ? preg_replace( '/\s+/', '', $phone ) : '';
		$msg = isset( $s['whatsapp_message'] ) ? $s['whatsapp_message'] : '';
		$wa_link = $wa ? 'https://wa.me/' . rawurlencode( $wa ) . '?text=' . rawurlencode( $msg ) : '';
		?>
		<div class="bkc-el-cta" style="display:flex;flex-wrap:wrap;align-items:center;">
			<?php if ( $tel ) : ?>
				<a class="bkc-el-cta__call" href="tel:<?php echo esc_attr( $tel ); ?>" style="display:inline-flex;padding:0.65rem 1.25rem;border-radius:8px;font-weight:700;text-decoration:none;border:2px solid transparent;"><?php echo esc_html( $s['call_label'] ?? __( 'Call now', 'bkc-tally' ) ); ?></a>
			<?php endif; ?>
			<?php if ( $wa_link ) : ?>
				<a class="bkc-el-cta__wa" href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener noreferrer" style="display:inline-flex;padding:0.65rem 1.25rem;border-radius:8px;font-weight:700;text-decoration:none;border:2px solid transparent;"><?php echo esc_html( $s['wa_label'] ?? __( 'WhatsApp', 'bkc-tally' ) ); ?></a>
			<?php endif; ?>
			<?php if ( ! $tel && ! $wa_link ) : ?>
				<p style="margin:0;color:#64748b;"><?php esc_html_e( 'Set phone and WhatsApp in Customizer or this widget.', 'bkc-tally' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
