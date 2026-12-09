<?php
/**
 * Elementor: home spotlight section.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Spotlight widget.
 */
class BKC_Tally_Widget_Home_Spotlight extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_spotlight';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Spotlight', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-rollover';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'spotlight', 'bkc' );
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
				'default'     => 'spotlight',
				'label_block' => true,
			)
		);

		$this->add_control(
			'image',
			array(
				'label' => esc_html__( 'Image', 'bkc-tally' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Practical training that shows on your CV', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'body_text',
			array(
				'label'   => esc_html__( 'Text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Work on real GST scenarios, Tally vouchers, and payroll cases in guided labs — not just theory. Our mentors map skills to what employers actually ask in interviews.', 'bkc-tally' ),
				'rows'    => 4,
			)
		);

		$this->add_control(
			'btn_text',
			array(
				'label'   => esc_html__( 'Button text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Explore courses', 'bkc-tally' ),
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
		$s        = $this->get_settings_for_display();
		$img_id   = isset( $s['image']['id'] ) ? absint( $s['image']['id'] ) : 0;
		$img_html = $img_id ? wp_get_attachment_image( $img_id, 'large', false, array( 'class' => 'bkc-home__spotlight-img-el', 'loading' => 'lazy' ) ) : '';

		$btn = $s['btn_link'] ?? array();
		$url = '';
		if ( is_array( $btn ) && ! empty( $btn['url'] ) ) {
			$url = $btn['url'];
		}
		if ( function_exists( 'bkc_tally_home_resolve_cta_url' ) ) {
			$url = bkc_tally_home_resolve_cta_url( $url, '#courses' );
		} elseif ( ! $url ) {
			$url = '#courses';
		}

		$target = '';
		if ( is_array( $btn ) && ! empty( $btn['is_external'] ) ) {
			$target = ' target="_blank" rel="noopener noreferrer"';
		}

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'spotlight';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--spotlight bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap bkc-home__spotlight-grid">
					<div class="bkc-home__spotlight-visual<?php echo $img_html ? '' : ' bkc-home__spotlight-visual--placeholder'; ?>">
						<?php if ( $img_html ) : ?>
							<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<div class="bkc-home__spotlight-ph" aria-hidden="true">
								<svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="10" r="1.5" fill="currentColor"/><path d="M21 17l-5-5-4 4-2-2-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</div>
						<?php endif; ?>
					</div>
					<div class="bkc-home__spotlight-copy">
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['body_text'] ) ) : ?>
							<p class="bkc-home__spotlight-text"><?php echo esc_html( $s['body_text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $s['btn_text'] ) ) : ?>
							<a class="bkc-home__btn bkc-home__btn--primary" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $s['btn_text'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</section>
		</div>
		<?php
	}
}
