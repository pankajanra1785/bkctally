<?php
/**
 * Elementor: home landing hero (matches theme home-landing hero).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Home hero widget.
 */
class BKC_Tally_Widget_Home_Hero_Landing extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_hero_landing';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Home hero (landing)', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-header';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'hero', 'home', 'bkc' );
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
			'youtube_url',
			array(
				'label'       => esc_html__( 'YouTube URL or video ID', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$this->add_control(
			'kicker',
			array(
				'label'       => esc_html__( 'Kicker', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Dwarka Mor, Delhi', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Chartered Accountants & Tally institute you can trust', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'lead',
			array(
				'label'       => esc_html__( 'Lead', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Tally Prime, GST, ITR filing & CA services — practical training and expert guidance for students and businesses.', 'bkc-tally' ),
				'rows'        => 3,
			)
		);

		$this->add_control(
			'btn1_text',
			array(
				'label'   => esc_html__( 'Primary button text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'View courses', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'btn1_link',
			array(
				'label' => esc_html__( 'Primary button link', 'bkc-tally' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->add_control(
			'show_btn2',
			array(
				'label'   => esc_html__( 'Show secondary button', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'btn2_text',
			array(
				'label'     => esc_html__( 'Secondary button text', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Talk to us', 'bkc-tally' ),
				'condition' => array( 'show_btn2' => 'yes' ),
			)
		);

		$this->add_control(
			'btn2_link',
			array(
				'label'     => esc_html__( 'Secondary button link', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'condition' => array( 'show_btn2' => 'yes' ),
			)
		);

		$stats_rep = new \Elementor\Repeater();
		$stats_rep->add_control(
			'stat_number',
			array(
				'label'       => esc_html__( 'Number / label (bold)', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '15+',
				'label_block' => true,
			)
		);
		$stats_rep->add_control(
			'stat_caption',
			array(
				'label'       => esc_html__( 'Caption', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Years', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'stats',
			array(
				'label'       => esc_html__( 'Stats', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $stats_rep->get_controls(),
				'default'     => array(
					array( 'stat_number' => '15+', 'stat_caption' => esc_html__( 'Years', 'bkc-tally' ) ),
					array( 'stat_number' => '500+', 'stat_caption' => esc_html__( 'Alumni', 'bkc-tally' ) ),
					array( 'stat_number' => '10+', 'stat_caption' => esc_html__( 'Programs', 'bkc-tally' ) ),
				),
				'title_field' => '{{{ stat_number }}}',
			)
		);

		$this->add_control(
			'show_form',
			array(
				'label'   => esc_html__( 'Show enquiry form', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'form_heading',
			array(
				'label'     => esc_html__( 'Form heading', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Quick enquiry', 'bkc-tally' ),
				'condition' => array( 'show_form' => 'yes' ),
			)
		);

		$this->add_control(
			'card_tagline',
			array(
				'label'       => esc_html__( 'Fallback card tagline (no form)', 'bkc-tally' ),
				'description' => esc_html__( 'Leave empty to use Customizer firm tagline.', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'condition'   => array( 'show_form!' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * @param array<string, mixed> $url_ctl URL control.
	 * @param string               $fallback_anchor Fallback href.
	 * @return string
	 */
	private function resolve_url( $url_ctl, $fallback_anchor = '#contact' ) {
		$url = '';
		if ( is_array( $url_ctl ) && ! empty( $url_ctl['url'] ) ) {
			$url = $url_ctl['url'];
		}
		if ( function_exists( 'bkc_tally_home_resolve_cta_url' ) ) {
			return bkc_tally_home_resolve_cta_url( $url, $fallback_anchor );
		}
		return $url ? $url : $fallback_anchor;
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s = $this->get_settings_for_display();
		$yt_raw = isset( $s['youtube_url'] ) ? (string) $s['youtube_url'] : '';
		$yt_id  = function_exists( 'bkc_tally_youtube_id' ) ? bkc_tally_youtube_id( $yt_raw ) : '';
		$yt_embed = $yt_id
			? 'https://www.youtube.com/embed/' . rawurlencode( $yt_id ) . '?autoplay=1&mute=1&playsinline=1&loop=1&playlist=' . rawurlencode( $yt_id ) . '&controls=0&rel=0'
			: '';

		$btn1 = $this->resolve_url( $s['btn1_link'] ?? array(), '#courses' );
		$btn2 = $this->resolve_url( $s['btn2_link'] ?? array(), '#contact' );

		$redirect = get_permalink( get_queried_object_id() );
		if ( ! $redirect ) {
			$redirect = home_url( '/' );
		}
		$form_suffix = 'el-hero-' . $this->get_id();

		$show_form = ( 'yes' === ( $s['show_form'] ?? '' ) );
		$tagline   = isset( $s['card_tagline'] ) ? trim( (string) $s['card_tagline'] ) : '';
		if ( ! $tagline ) {
			$tagline = (string) get_theme_mod( 'bkc_firm_tagline', __( 'Tally · GST · CA services', 'bkc-tally' ) );
		}

		$stats = isset( $s['stats'] ) && is_array( $s['stats'] ) ? $s['stats'] : array();
		?>
		<div class="bkc-home">
			<section class="bkc-home__hero<?php echo $yt_id ? ' bkc-home__hero--video' : ''; ?>" aria-label="<?php esc_attr_e( 'Introduction', 'bkc-tally' ); ?>">
				<?php if ( $yt_embed ) : ?>
					<div class="bkc-home__hero-video" aria-hidden="true">
						<iframe
							src="<?php echo esc_url( $yt_embed ); ?>"
							title="<?php esc_attr_e( 'Background video', 'bkc-tally' ); ?>"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen
							loading="lazy"
							referrerpolicy="strict-origin-when-cross-origin"
						></iframe>
					</div>
				<?php endif; ?>
				<div class="bkc-home__hero-bg" aria-hidden="true"></div>
				<?php if ( ! $yt_id ) : ?>
					<div class="bkc-home__hero-glow bkc-home__hero-glow--1" aria-hidden="true"></div>
					<div class="bkc-home__hero-glow bkc-home__hero-glow--2" aria-hidden="true"></div>
				<?php endif; ?>
				<div class="bkc-home__hero-scrim" aria-hidden="true"></div>
				<div class="bkc-wrap bkc-home__hero-inner">
					<div class="bkc-home__hero-copy">
						<?php if ( ! empty( $s['kicker'] ) ) : ?>
							<p class="bkc-home__kicker"><?php echo esc_html( $s['kicker'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h1 class="bkc-home__title"><?php echo esc_html( $s['title_text'] ); ?></h1>
						<?php endif; ?>
						<?php if ( ! empty( $s['lead'] ) ) : ?>
							<p class="bkc-home__lead"><?php echo esc_html( $s['lead'] ); ?></p>
						<?php endif; ?>
						<div class="bkc-home__hero-actions">
							<?php if ( ! empty( $s['btn1_text'] ) ) : ?>
								<a class="bkc-home__btn bkc-home__btn--primary" href="<?php echo esc_url( $btn1 ); ?>"><?php echo esc_html( $s['btn1_text'] ); ?></a>
							<?php endif; ?>
							<?php if ( 'yes' === ( $s['show_btn2'] ?? '' ) && ! empty( $s['btn2_text'] ) ) : ?>
								<a class="bkc-home__btn bkc-home__btn--ghost" href="<?php echo esc_url( $btn2 ); ?>"><?php echo esc_html( $s['btn2_text'] ); ?></a>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $stats ) ) : ?>
							<ul class="bkc-home__hero-stats" aria-label="<?php esc_attr_e( 'Highlights', 'bkc-tally' ); ?>">
								<?php foreach ( $stats as $row ) : ?>
									<?php
									$num = isset( $row['stat_number'] ) ? $row['stat_number'] : '';
									$cap = isset( $row['stat_caption'] ) ? $row['stat_caption'] : '';
									if ( ! $num && ! $cap ) {
										continue;
									}
									?>
									<li><strong><?php echo esc_html( $num ); ?></strong> <span><?php echo esc_html( $cap ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
					<?php if ( $show_form ) : ?>
						<div class="bkc-home__hero-form-wrap">
							<?php
							get_template_part(
								'template-parts/inquiry',
								'form',
								array(
									'heading'       => isset( $s['form_heading'] ) ? $s['form_heading'] : '',
									'context'       => 'hero',
									'post_id'       => 0,
									'redirect_url'  => $redirect,
									'id_suffix'     => $form_suffix,
									'compact'       => true,
								)
							);
							?>
						</div>
					<?php else : ?>
						<div class="bkc-home__hero-card" aria-hidden="true">
							<div class="bkc-home__hero-card-inner">
								<span class="bkc-home__hero-card-label"><?php esc_html_e( 'This week', 'bkc-tally' ); ?></span>
								<p class="bkc-home__hero-card-title"><?php esc_html_e( 'New batches open', 'bkc-tally' ); ?></p>
								<p class="bkc-home__hero-card-text"><?php echo esc_html( $tagline ); ?></p>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}
}
