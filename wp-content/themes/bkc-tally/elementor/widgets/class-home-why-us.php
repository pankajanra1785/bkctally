<?php
/**
 * Elementor: home “why us” features.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Why us widget.
 */
class BKC_Tally_Widget_Home_Why_Us extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * Preset icons (1–4) matching theme home.
	 *
	 * @param int $i Index 1–4.
	 * @return string
	 */
	private static function why_icon_svg( $i ) {
		$icons = array(
			1 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 14v7M5 18h14M8 14h8l-1-9H9L8 14z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 5a3 3 0 016 0v2H9V5z" stroke="currentColor" stroke-width="1.5"/></svg>',
			2 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 19V5a1 1 0 011-1h14a1 1 0 011 1v14" stroke="currentColor" stroke-width="1.5"/><path d="M8 11h8M8 15h5M8 7h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
			3 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
			4 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.5 19.5L12 4.5l7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.5 12h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
		);
		$i = max( 1, min( 4, $i ) );
		return $icons[ $i ];
	}

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_why_us';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Why us', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-bullet-list';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'features', 'why', 'bkc' );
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
				'default'     => 'why',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Why students & businesses choose us', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'sub_text',
			array(
				'label'   => esc_html__( 'Subtitle', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'A single trusted partner for learning and compliance.', 'bkc-tally' ),
				'rows'    => 2,
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control(
			'icon_style',
			array(
				'label'   => esc_html__( 'Icon preset', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '1',
				'options' => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
			)
		);
		$rep->add_control(
			'feature_title',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$rep->add_control(
			'feature_text',
			array(
				'label'       => esc_html__( 'Text', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'label_block' => true,
				'rows'        => 3,
			)
		);

		$this->add_control(
			'features',
			array(
				'label'       => esc_html__( 'Features', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => array(
					array(
						'icon_style'     => '1',
						'feature_title'  => esc_html__( 'Expert faculty', 'bkc-tally' ),
						'feature_text'   => esc_html__( 'CA-led sessions with real case studies and doubt classes.', 'bkc-tally' ),
					),
					array(
						'icon_style'     => '2',
						'feature_title'  => esc_html__( 'Modern curriculum', 'bkc-tally' ),
						'feature_text'   => esc_html__( 'Tally Prime, GST portal practice, and interview-ready skills.', 'bkc-tally' ),
					),
					array(
						'icon_style'     => '3',
						'feature_title'  => esc_html__( 'Flexible batches', 'bkc-tally' ),
						'feature_text'   => esc_html__( 'Weekday & weekend options for working professionals.', 'bkc-tally' ),
					),
					array(
						'icon_style'     => '4',
						'feature_title'  => esc_html__( 'End-to-end support', 'bkc-tally' ),
						'feature_text'   => esc_html__( 'From admission to placement assistance and CA desk queries.', 'bkc-tally' ),
					),
				),
				'title_field' => '{{{ feature_title }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s        = $this->get_settings_for_display();
		$features = isset( $s['features'] ) && is_array( $s['features'] ) ? $s['features'] : array();
		if ( empty( $features ) ) {
			return;
		}

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'why';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap">
					<header class="bkc-home__section-head">
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['sub_text'] ) ) : ?>
							<p class="bkc-home__section-sub"><?php echo esc_html( $s['sub_text'] ); ?></p>
						<?php endif; ?>
					</header>
					<div class="bkc-home__features">
						<?php foreach ( $features as $row ) : ?>
							<?php
							$icon_i = isset( $row['icon_style'] ) ? absint( $row['icon_style'] ) : 1;
							if ( $icon_i < 1 || $icon_i > 4 ) {
								$icon_i = 1;
							}
							$ft = isset( $row['feature_title'] ) ? $row['feature_title'] : '';
							$fx = isset( $row['feature_text'] ) ? $row['feature_text'] : '';
							if ( ! $ft && ! $fx ) {
								continue;
							}
							?>
							<div class="bkc-home__feature">
								<span class="bkc-home__feature-icon" aria-hidden="true"><?php echo self::why_icon_svg( $icon_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<?php if ( $ft ) : ?>
									<h3 class="bkc-home__feature-title"><?php echo esc_html( $ft ); ?></h3>
								<?php endif; ?>
								<?php if ( $fx ) : ?>
									<p class="bkc-home__feature-text"><?php echo esc_html( $fx ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>
		<?php
	}
}
