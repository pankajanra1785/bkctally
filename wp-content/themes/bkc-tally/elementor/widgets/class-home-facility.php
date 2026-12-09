<?php
/**
 * Elementor: home facility / campus cards.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Facility widget.
 */
class BKC_Tally_Widget_Home_Facility extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_facility';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Facility / campus', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-site-map';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'facility', 'campus', 'bkc' );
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
			'section_id',
			array(
				'label'       => esc_html__( 'Section HTML id', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'campus',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Where you learn matters', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'sub_text',
			array(
				'label'   => esc_html__( 'Subtitle', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Comfortable classrooms, systems for every student, and a focused study environment.', 'bkc-tally' ),
				'rows'    => 2,
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control(
			'image',
			array(
				'label' => esc_html__( 'Image', 'bkc-tally' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);
		$rep->add_control(
			'card_title',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$rep->add_control(
			'card_text',
			array(
				'label'       => esc_html__( 'Description', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'label_block' => true,
				'rows'        => 3,
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => array(
					array(
						'card_title' => esc_html__( 'Computer lab', 'bkc-tally' ),
						'card_text'  => esc_html__( 'Latest Tally Prime builds, dual screens, and printer access for practice returns.', 'bkc-tally' ),
					),
					array(
						'card_title' => esc_html__( 'GST & ITR desk', 'bkc-tally' ),
						'card_text'  => esc_html__( 'Walk in with documents — leave with filed returns and clear next steps.', 'bkc-tally' ),
					),
					array(
						'card_title' => esc_html__( 'Counselling lounge', 'bkc-tally' ),
						'card_text'  => esc_html__( 'One-to-one guidance for course choice, career paths, and CA services.', 'bkc-tally' ),
					),
				),
				'title_field' => '{{{ card_title }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$cards = isset( $s['cards'] ) && is_array( $s['cards'] ) ? $s['cards'] : array();
		if ( empty( $cards ) ) {
			return;
		}

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'campus';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--facility bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap">
					<header class="bkc-home__section-head">
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['sub_text'] ) ) : ?>
							<p class="bkc-home__section-sub"><?php echo esc_html( $s['sub_text'] ); ?></p>
						<?php endif; ?>
					</header>
					<div class="bkc-home__facility-grid">
						<?php foreach ( $cards as $row ) : ?>
							<?php
							$img_id = isset( $row['image']['id'] ) ? absint( $row['image']['id'] ) : 0;
							$fimg   = $img_id ? wp_get_attachment_image( $img_id, 'bkc_card', false, array( 'class' => 'bkc-home__facility-img-el', 'loading' => 'lazy' ) ) : '';
							$ft     = isset( $row['card_title'] ) ? $row['card_title'] : '';
							$fx     = isset( $row['card_text'] ) ? $row['card_text'] : '';
							if ( ! $ft && ! $fx && ! $fimg ) {
								continue;
							}
							?>
							<article class="bkc-home__facility-card">
								<div class="bkc-home__facility-media<?php echo $fimg ? '' : ' bkc-home__facility-media--empty'; ?>">
									<?php if ( $fimg ) : ?>
										<?php echo $fimg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php else : ?>
										<span class="bkc-home__facility-ph" aria-hidden="true">
											<svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 19V5a2 2 0 012-2h12a2 2 0 012 2v14M4 19h16M4 19l4-4 3 3 5-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
										</span>
									<?php endif; ?>
								</div>
								<div class="bkc-home__facility-body">
									<?php if ( $ft ) : ?>
										<h3 class="bkc-home__facility-title"><?php echo esc_html( $ft ); ?></h3>
									<?php endif; ?>
									<?php if ( $fx ) : ?>
										<p class="bkc-home__facility-text"><?php echo esc_html( $fx ); ?></p>
									<?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>
		<?php
	}
}
