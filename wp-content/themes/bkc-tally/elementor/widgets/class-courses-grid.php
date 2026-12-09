<?php
/**
 * Elementor: courses grid from CPT.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Courses grid widget.
 */
class BKC_Tally_Widget_Courses_Grid extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_courses_grid';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Courses grid', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
	}

	/**
	 * @return array
	 */
	public function get_categories() {
		return array( 'bkc-tally' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_query',
			array(
				'label' => esc_html__( 'Query', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => esc_html__( 'Number of courses', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'step'    => 1,
				'default' => 6,
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'   => esc_html__( 'Order by', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'     => esc_html__( 'Date', 'bkc-tally' ),
					'title'    => esc_html__( 'Title', 'bkc-tally' ),
					'menu_order' => esc_html__( 'Menu order', 'bkc-tally' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => esc_html__( 'Order', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'ASC'  => 'ASC',
					'DESC' => 'DESC',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'bkc-tally' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'selectors'      => array(
					'{{WRAPPER}} .bkc-el-cgrid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 64 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-el-cgrid' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Card background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-cgrid__card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .bkc-el-cgrid__card',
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
				'post_type'      => 'bkc_course',
				'posts_per_page' => (int) ( $s['posts_per_page'] ?? 6 ),
				'orderby'        => $s['orderby'] ?? 'date',
				'order'          => $s['order'] ?? 'DESC',
				'post_status'    => 'publish',
			)
		);

		if ( ! $q->have_posts() ) {
			echo '<p>' . esc_html__( 'Add courses under Dashboard → Courses.', 'bkc-tally' ) . '</p>';
			return;
		}
		?>
		<div class="bkc-el-cgrid" style="display:grid;width:100%;">
			<?php
			while ( $q->have_posts() ) :
				$q->the_post();
				$pid      = get_the_ID();
				$duration = get_post_meta( $pid, '_bkc_duration', true );
				$price    = get_post_meta( $pid, '_bkc_price', true );
				$excerpt  = get_post_meta( $pid, '_bkc_short_desc', true );
				if ( ! $excerpt ) {
					$excerpt = get_the_excerpt();
				}
				?>
				<article class="bkc-el-cgrid__card" style="border-radius:10px;overflow:hidden;border:1px solid rgba(15,39,68,0.08);display:flex;flex-direction:column;">
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'bkc_card', array( 'style' => 'width:100%;height:auto;' ) ); ?></a>
					<?php endif; ?>
					<div style="padding:1.25rem;flex:1;display:flex;flex-direction:column;">
						<h3 style="margin:0 0 0.5rem;font-size:1.1rem;line-height:1.3;">
							<a href="<?php the_permalink(); ?>" style="color:#0f2744;text-decoration:none;"><?php the_title(); ?></a>
						</h3>
						<p style="margin:0 0 0.75rem;font-size:0.9rem;color:#64748b;flex:1;"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $excerpt ), 20 ) ); ?></p>
						<div style="font-size:0.85rem;color:#1a3a5c;font-weight:600;">
							<?php
							if ( $duration ) {
								echo esc_html( $duration );
							}
							if ( $duration && $price ) {
								echo ' · ';
							}
							if ( $price ) {
								echo esc_html( $price );
							}
							?>
						</div>
						<a class="bkc-el-cgrid__link" href="<?php the_permalink(); ?>" style="margin-top:0.85rem;display:inline-block;font-weight:600;color:#c9a227;text-decoration:none;"><?php esc_html_e( 'Details →', 'bkc-tally' ); ?></a>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php
	}
}
