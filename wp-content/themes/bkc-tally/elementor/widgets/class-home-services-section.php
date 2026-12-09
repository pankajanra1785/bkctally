<?php
/**
 * Elementor: home services section (theme card markup + CPT query).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Home services section widget.
 */
class BKC_Tally_Widget_Home_Services_Section extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_services_section';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Home services section', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-info-box';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'services', 'bkc' );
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
				'default'     => 'services',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'CA & compliance services', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'sub_text',
			array(
				'label'   => esc_html__( 'Subtitle', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'GST, ITR, ROC and advisory — clear timelines and transparent pricing.', 'bkc-tally' ),
				'rows'    => 2,
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => esc_html__( 'Number of services', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'default' => 6,
			)
		);

		$this->add_control(
			'show_footer_link',
			array(
				'label'   => esc_html__( 'Show archive link', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'footer_link_text',
			array(
				'label'     => esc_html__( 'Footer link text', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'All CA services', 'bkc-tally' ),
				'condition' => array( 'show_footer_link' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s = $this->get_settings_for_display();
		$q = new WP_Query(
			array(
				'post_type'      => 'bkc_service',
				'posts_per_page' => (int) ( $s['posts_per_page'] ?? 6 ),
				'post_status'    => 'publish',
				'no_found_rows'  => true,
			)
		);

		if ( ! $q->have_posts() ) {
			echo '<p>' . esc_html__( 'Add services under Dashboard → Services.', 'bkc-tally' ) . '</p>';
			return;
		}

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'services';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--alt bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap">
					<header class="bkc-home__section-head">
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['sub_text'] ) ) : ?>
							<p class="bkc-home__section-sub"><?php echo esc_html( $s['sub_text'] ); ?></p>
						<?php endif; ?>
					</header>
					<div class="bkc-home__grid bkc-home__grid--3">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							$duration = get_post_meta( get_the_ID(), '_bkc_duration', true );
							$price    = get_post_meta( get_the_ID(), '_bkc_price', true );
							$short    = get_post_meta( get_the_ID(), '_bkc_short_desc', true );
							?>
							<article <?php post_class( 'bkc-home__card bkc-home__card--light' ); ?>>
								<?php if ( has_post_thumbnail() ) : ?>
									<a class="bkc-home__card-media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'bkc_card' ); ?></a>
								<?php endif; ?>
								<div class="bkc-home__card-body">
									<h3 class="bkc-home__card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="bkc-home__card-excerpt"><?php echo esc_html( wp_trim_words( $short ? $short : get_the_excerpt(), 20 ) ); ?></p>
									<?php if ( $duration || $price ) : ?>
										<p class="bkc-home__card-meta"><?php echo esc_html( trim( $duration . ( $duration && $price ? ' · ' : '' ) . $price ) ); ?></p>
									<?php endif; ?>
									<a class="bkc-home__card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Learn more', 'bkc-tally' ); ?></a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
					<?php if ( 'yes' === ( $s['show_footer_link'] ?? '' ) ) : ?>
						<p class="bkc-home__section-foot">
							<a class="bkc-home__text-link" href="<?php echo esc_url( get_post_type_archive_link( 'bkc_service' ) ); ?>">
								<?php echo esc_html( $s['footer_link_text'] ?? __( 'All CA services', 'bkc-tally' ) ); ?> →
							</a>
						</p>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
		wp_reset_postdata();
	}
}
