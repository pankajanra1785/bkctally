<?php
/**
 * Elementor: home trust marquee strip.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trust marquee widget.
 */
class BKC_Tally_Widget_Home_Trust_Marquee extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_trust_marquee';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Trust marquee', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-slider-push';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'trust', 'marquee', 'bkc' );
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
			'items_raw',
			array(
				'label'       => esc_html__( 'Items (separate with | )', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => __( 'ICAI-aligned training | Practical Tally & GST labs | Small batches | Placement support', 'bkc-tally' ),
				'description' => esc_html__( 'Example: First point | Second point | Third point', 'bkc-tally' ),
				'rows'        => 4,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s    = $this->get_settings_for_display();
		$raw  = isset( $s['items_raw'] ) ? (string) $s['items_raw'] : '';
		$parts = array_filter( array_map( 'trim', explode( '|', $raw ) ) );
		if ( empty( $parts ) ) {
			return;
		}
		$dup = array_merge( $parts, $parts );
		?>
		<div class="bkc-home">
			<div class="bkc-home__trust bkc-home__reveal">
				<div class="bkc-home__trust-track">
					<?php foreach ( $dup as $item ) : ?>
						<span class="bkc-home__trust-item"><?php echo esc_html( $item ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
