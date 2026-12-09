<?php
/**
 * Elementor: home testimonials.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Testimonials widget.
 */
class BKC_Tally_Widget_Home_Testimonials extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_testimonials';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Testimonials', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-testimonial';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'testimonials', 'quotes', 'bkc' );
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
				'default'     => 'stories',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'What our learners say', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control(
			'quote',
			array(
				'label'       => esc_html__( 'Quote', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'label_block' => true,
				'rows'        => 3,
			)
		);
		$rep->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Name / role', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Testimonials', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => array(
					array(
						'quote' => esc_html__( 'Clear teaching and good lab practice — I got my first accounting job within two months.', 'bkc-tally' ),
						'name'  => esc_html__( 'Priya S.', 'bkc-tally' ),
					),
					array(
						'quote' => esc_html__( 'GST return filing was explained step by step. Highly recommend for beginners.', 'bkc-tally' ),
						'name'  => esc_html__( 'Rahul M.', 'bkc-tally' ),
					),
					array(
						'quote' => esc_html__( 'Professional CA team for our startup compliance. Responses are always on time.', 'bkc-tally' ),
						'name'  => esc_html__( 'Neha K., Director', 'bkc-tally' ),
					),
				),
				'title_field' => '{{{ name }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = isset( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : array();
		if ( empty( $items ) ) {
			return;
		}

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'stories';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--testimonials bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap">
					<?php if ( ! empty( $s['title_text'] ) ) : ?>
						<header class="bkc-home__section-head">
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						</header>
					<?php endif; ?>
					<div class="bkc-home__quotes">
						<?php foreach ( $items as $row ) : ?>
							<?php
							$q = isset( $row['quote'] ) ? trim( (string) $row['quote'] ) : '';
							$n = isset( $row['name'] ) ? trim( (string) $row['name'] ) : '';
							if ( ! $q ) {
								continue;
							}
							?>
							<blockquote class="bkc-home__quote">
								<p><?php echo esc_html( $q ); ?></p>
								<?php if ( $n ) : ?>
									<cite><?php echo esc_html( $n ); ?></cite>
								<?php endif; ?>
							</blockquote>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>
		<?php
	}
}
