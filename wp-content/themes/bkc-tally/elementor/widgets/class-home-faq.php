<?php
/**
 * Elementor: home FAQ (details/summary).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * FAQ widget.
 */
class BKC_Tally_Widget_Home_Faq extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_faq';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — FAQ', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-toggle';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'faq', 'accordion', 'bkc' );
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
				'default'     => 'faq',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Frequently asked questions', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control(
			'question',
			array(
				'label'       => esc_html__( 'Question', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$rep->add_control(
			'answer',
			array(
				'label'       => esc_html__( 'Answer', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'label_block' => true,
				'rows'        => 4,
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Questions', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => array(
					array(
						'question' => esc_html__( 'Do you offer weekend batches?', 'bkc-tally' ),
						'answer'   => esc_html__( 'Yes — we run weekday and weekend options for working professionals. Ask for the current timetable.', 'bkc-tally' ),
					),
					array(
						'question' => esc_html__( 'Is placement assistance included?', 'bkc-tally' ),
						'answer'   => esc_html__( 'We guide résumé, interview basics, and share openings where possible. Placement depends on market and your effort.', 'bkc-tally' ),
					),
					array(
						'question' => esc_html__( 'Can businesses get only GST filing?', 'bkc-tally' ),
						'answer'   => esc_html__( 'Absolutely. You can use our CA desk for GST, ITR, or ROC work without enrolling in a course.', 'bkc-tally' ),
					),
					array(
						'question' => esc_html__( 'What is the batch size?', 'bkc-tally' ),
						'answer'   => esc_html__( 'We keep batches small so every student gets lab time and doubt support.', 'bkc-tally' ),
					),
					array(
						'question' => esc_html__( 'How do I pay fees?', 'bkc-tally' ),
						'answer'   => esc_html__( 'Fees can be paid in instalments for most programs — details are shared at admission.', 'bkc-tally' ),
					),
				),
				'title_field' => '{{{ question }}}',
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

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'faq';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--faq bkc-home__reveal" <?php echo $sec_id ? 'id="' . esc_attr( $sec_id ) . '" ' : ''; ?>aria-label="<?php esc_attr_e( 'Frequently asked questions', 'bkc-tally' ); ?>">
				<div class="bkc-wrap">
					<?php if ( ! empty( $s['title_text'] ) ) : ?>
						<header class="bkc-home__section-head">
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						</header>
					<?php endif; ?>
					<div class="bkc-home__faq-list">
						<?php foreach ( $items as $row ) : ?>
							<?php
							$qq = isset( $row['question'] ) ? trim( (string) $row['question'] ) : '';
							$qa = isset( $row['answer'] ) ? trim( (string) $row['answer'] ) : '';
							if ( ! $qq ) {
								continue;
							}
							?>
							<details class="bkc-home__faq-item">
								<summary class="bkc-home__faq-q">
									<span class="bkc-home__faq-q-icon" aria-hidden="true">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 16v-1M12 8v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
									</span>
									<?php echo esc_html( $qq ); ?>
								</summary>
								<div class="bkc-home__faq-a"><?php echo esc_html( $qa ); ?></div>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>
		<?php
	}
}
