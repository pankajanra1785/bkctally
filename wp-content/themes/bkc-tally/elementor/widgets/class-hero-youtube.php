<?php
/**
 * Elementor: hero with YouTube background + inquiry form.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero widget.
 */
class BKC_Tally_Widget_Hero_Youtube extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_hero_youtube';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Hero (YouTube + enquiry)', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-youtube';
	}

	/**
	 * @return array
	 */
	public function get_categories() {
		return array( 'bkc-tally' );
	}

	/**
	 * @return array
	 */
	public function get_keywords() {
		return array( 'hero', 'youtube', 'form', 'bkc' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_hero',
			array(
				'label' => esc_html__( 'Hero content', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'youtube_url',
			array(
				'label'       => esc_html__( 'YouTube URL or video ID', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'https://www.youtube.com/watch?v=…',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'BKC Tally — CA & Accounting Institute', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'subtitle_text',
			array(
				'label'       => esc_html__( 'Subtitle', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Dwarka Mor, Delhi', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'description_text',
			array(
				'label'       => esc_html__( 'Description', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Professional CA services and practical Tally & accounting courses — one trusted team for your compliance and career.', 'bkc-tally' ),
				'rows'        => 4,
			)
		);

		$this->add_control(
			'cta_text',
			array(
				'label'   => esc_html__( 'Primary button text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'View courses', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'cta_link',
			array(
				'label' => esc_html__( 'Primary button link', 'bkc-tally' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->add_control(
			'show_form',
			array(
				'label'   => esc_html__( 'Show quick enquiry form', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'form_heading',
			array(
				'label'   => esc_html__( 'Form heading', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Quick enquiry', 'bkc-tally' ),
				'condition' => array( 'show_form' => 'yes' ),
			)
		);

		$this->add_control(
			'form_context',
			array(
				'label'   => esc_html__( 'Form context (email tag)', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'hero',
				'condition' => array( 'show_form' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_overlay',
			array(
				'label' => esc_html__( 'Video overlay', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Overlay color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(15,39,68,0.72)',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-hero__overlay' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'min_height',
			array(
				'label'      => esc_html__( 'Minimum height', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 200, 'max' => 1200 ),
					'vh' => array( 'min' => 30, 'max' => 100 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 85 ),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-el-hero' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_typo',
			array(
				'label' => esc_html__( 'Typography', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-hero__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title typography', 'bkc-tally' ),
				'selector' => '{{WRAPPER}} .bkc-el-hero__title',
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => esc_html__( 'Subtitle color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c9a227',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-hero__subtitle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typo',
				'label'    => esc_html__( 'Subtitle typography', 'bkc-tally' ),
				'selector' => '{{WRAPPER}} .bkc-el-hero__subtitle',
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Description color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.92)',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-hero__desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_btn',
			array(
				'label' => esc_html__( 'Primary button', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c9a227',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-hero__cta' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Text color', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-hero__cta' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = bkc_tally_youtube_id( $s['youtube_url'] ?? '' );
		$embed = $id
			? 'https://www.youtube.com/embed/' . rawurlencode( $id ) . '?autoplay=1&mute=1&playsinline=1&loop=1&playlist=' . rawurlencode( $id ) . '&controls=0&rel=0'
			: '';
		$cta   = $s['cta_link'] ?? array();
		$url   = ! empty( $cta['url'] ) ? $cta['url'] : get_post_type_archive_link( 'bkc_course' );
		$target = ! empty( $cta['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		?>
		<section class="bkc-el-hero" style="position:relative;display:flex;align-items:stretch;width:100%;overflow:hidden;">
			<div class="bkc-el-hero__media" style="position:absolute;inset:0;z-index:0;pointer-events:none;<?php echo $embed ? '' : 'background:linear-gradient(135deg,#0f2744,#1a3a5c);'; ?>">
				<?php if ( $embed ) : ?>
				<iframe
					title="<?php echo esc_attr__( 'Background video', 'bkc-tally' ); ?>"
					src="<?php echo esc_url( $embed ); ?>"
					style="position:absolute;top:50%;left:50%;width:300%;height:300%;transform:translate(-50%,-50%);border:0;max-width:none;"
					allow="autoplay; encrypted-media; picture-in-picture"
					loading="lazy"
				></iframe>
				<?php endif; ?>
			</div>
			<div class="bkc-el-hero__overlay" style="position:absolute;inset:0;z-index:1;"></div>
			<div class="bkc-el-hero__grid" style="position:relative;z-index:2;width:100%;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:clamp(1.5rem,4vw,3rem);align-items:center;padding:clamp(2rem,5vw,4rem) clamp(1rem,4vw,2.5rem);">
				<div class="bkc-el-hero__copy">
					<?php if ( ! empty( $s['subtitle_text'] ) ) : ?>
						<p class="bkc-el-hero__subtitle" style="margin:0 0 0.5rem;font-weight:600;letter-spacing:0.04em;text-transform:uppercase;font-size:0.9rem;"><?php echo esc_html( $s['subtitle_text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $s['title_text'] ) ) : ?>
						<h1 class="bkc-el-hero__title" style="margin:0 0 1rem;line-height:1.15;"><?php echo esc_html( $s['title_text'] ); ?></h1>
					<?php endif; ?>
					<?php if ( ! empty( $s['description_text'] ) ) : ?>
						<p class="bkc-el-hero__desc" style="margin:0 0 1.25rem;max-width:36rem;line-height:1.65;"><?php echo esc_html( $s['description_text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a class="bkc-el-hero__cta" href="<?php echo esc_url( $url ); ?>" style="display:inline-block;padding:0.7rem 1.5rem;border-radius:8px;font-weight:700;text-decoration:none;border:2px solid transparent;" <?php echo $target; // phpcs:ignore ?>><?php echo esc_html( $s['cta_text'] ); ?></a>
					<?php endif; ?>
				</div>
				<?php if ( 'yes' === ( $s['show_form'] ?? '' ) ) : ?>
					<div class="bkc-el-hero__form-wrap">
						<?php
						get_template_part(
							'template-parts/inquiry-form',
							null,
							array(
								'heading' => isset( $s['form_heading'] ) ? $s['form_heading'] : '',
								'context' => isset( $s['form_context'] ) ? sanitize_title( $s['form_context'] ) : 'hero',
								'post_id' => 0,
							)
						);
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
