<?php
/**
 * Elementor: home mid-page CTA band.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mid CTA widget.
 */
class BKC_Tally_Widget_Home_Mid_Cta extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_mid_cta';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Mid CTA band', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-call-to-action';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'cta', 'banner', 'bkc' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'content',
			array(
				'label' => esc_html__( 'Content', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Ready to upskill or get compliant?', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'body_text',
			array(
				'label'   => esc_html__( 'Text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Book a free counselling session or send us your requirement — we reply within one business day.', 'bkc-tally' ),
				'rows'    => 3,
			)
		);

		$this->add_control(
			'btn_text',
			array(
				'label'   => esc_html__( 'Button text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Enquire now', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'btn_link',
			array(
				'label' => esc_html__( 'Button link', 'bkc-tally' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s   = $this->get_settings_for_display();
		$btn = $s['btn_link'] ?? array();
		$url = '';
		if ( is_array( $btn ) && ! empty( $btn['url'] ) ) {
			$url = $btn['url'];
		}
		if ( function_exists( 'bkc_tally_home_resolve_cta_url' ) ) {
			$url = bkc_tally_home_resolve_cta_url( $url, '#contact' );
		} elseif ( ! $url ) {
			$url = '#contact';
		}

		$target = '';
		if ( is_array( $btn ) && ! empty( $btn['is_external'] ) ) {
			$target = ' target="_blank" rel="noopener noreferrer"';
		}
		?>
		<div class="bkc-home">
			<section class="bkc-home__mid-cta bkc-home__reveal" aria-label="<?php esc_attr_e( 'Call to action', 'bkc-tally' ); ?>">
				<div class="bkc-wrap bkc-home__mid-cta-inner">
					<div>
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h2 class="bkc-home__mid-cta-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['body_text'] ) ) : ?>
							<p class="bkc-home__mid-cta-text"><?php echo esc_html( $s['body_text'] ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $s['btn_text'] ) ) : ?>
						<a class="bkc-home__btn bkc-home__btn--light" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $s['btn_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}
}
