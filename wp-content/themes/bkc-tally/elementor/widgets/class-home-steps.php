<?php
/**
 * Elementor: home “how it works” steps.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Steps widget.
 */
class BKC_Tally_Widget_Home_Steps extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @param int $i Step index 1-based.
	 * @return string
	 */
	private static function step_icon_svg( $i ) {
		$icons = array(
			1 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 10h8M8 14h5M6 4h12a2 2 0 012 2v14H4V6a2 2 0 012-2z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
			2 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 5h6l1 3h4v12a2 2 0 01-2 2H6a2 2 0 01-2-2V8h4l1-3z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 12h6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
			3 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 19V8a2 2 0 012-2h12a2 2 0 012 2v11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M9 22h6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
			4 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 15l-3-3 3-3M15 12H9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg>',
		);
		$k = ( ( $i - 1 ) % 4 ) + 1;
		return $icons[ $k ];
	}

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_steps';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Process steps', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-flow';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'steps', 'process', 'bkc' );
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
				'default'     => 'process',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'How it works', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control(
			'step_text',
			array(
				'label'       => esc_html__( 'Step text', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => array(
					array( 'step_text' => esc_html__( 'Enquire & visit', 'bkc-tally' ) ),
					array( 'step_text' => esc_html__( 'Choose your program', 'bkc-tally' ) ),
					array( 'step_text' => esc_html__( 'Learn & practice', 'bkc-tally' ) ),
					array( 'step_text' => esc_html__( 'Certify & grow', 'bkc-tally' ) ),
				),
				'title_field' => '{{{ step_text }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$steps = isset( $s['steps'] ) && is_array( $s['steps'] ) ? $s['steps'] : array();
		if ( empty( $steps ) ) {
			return;
		}

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'process';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--steps bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap">
					<?php if ( ! empty( $s['title_text'] ) ) : ?>
						<h2 class="bkc-home__section-title bkc-home__section-title--center"><?php echo esc_html( $s['title_text'] ); ?></h2>
					<?php endif; ?>
					<ol class="bkc-home__steps">
						<?php
						$num = 0;
						foreach ( $steps as $row ) :
							$text = isset( $row['step_text'] ) ? trim( (string) $row['step_text'] ) : '';
							if ( ! $text ) {
								continue;
							}
							++$num;
							?>
							<li class="bkc-home__step">
								<span class="bkc-home__step-icon" aria-hidden="true"><?php echo self::step_icon_svg( $num ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="bkc-home__step-num"><?php echo esc_html( (string) $num ); ?></span>
								<p class="bkc-home__step-text"><?php echo esc_html( $text ); ?></p>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</section>
		</div>
		<?php
	}
}
