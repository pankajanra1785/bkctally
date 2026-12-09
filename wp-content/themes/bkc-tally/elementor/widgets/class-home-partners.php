<?php
/**
 * Elementor: home partners / focus areas section.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Partners widget.
 */
class BKC_Tally_Widget_Home_Partners extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_partners';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Partners / focus areas', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'partners', 'bkc' );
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
				'default'     => esc_html__( 'Trusted focus areas', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'items_raw',
			array(
				'label'       => esc_html__( 'Items (use · or | between items)', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => __( 'Tally Prime · GST portal · Income tax e-filing · MCA filings · MSME support', 'bkc-tally' ),
				'rows'        => 4,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s   = $this->get_settings_for_display();
		$raw = isset( $s['items_raw'] ) ? (string) $s['items_raw'] : '';
		$raw = str_replace( '·', '|', $raw );
		$parts = array_filter( array_map( 'trim', explode( '|', $raw ) ) );
		if ( empty( $parts ) ) {
			return;
		}
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--partners bkc-home__reveal" aria-label="<?php esc_attr_e( 'Focus areas', 'bkc-tally' ); ?>">
				<div class="bkc-wrap">
					<?php if ( ! empty( $s['title_text'] ) ) : ?>
						<h2 class="bkc-home__partners-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
					<?php endif; ?>
					<ul class="bkc-home__partners-list">
						<?php foreach ( $parts as $pi => $plabel ) : ?>
							<li class="bkc-home__partners-item" style="--bkc-d: <?php echo esc_attr( (string) ( $pi % 5 ) ); ?>">
								<span class="bkc-home__partners-icon" aria-hidden="true">
									<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 17.8 5.7 21l2.3-7-6-4.6h7.6L12 2z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
								</span>
								<span class="bkc-home__partners-label"><?php echo esc_html( $plabel ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		</div>
		<?php
	}
}
