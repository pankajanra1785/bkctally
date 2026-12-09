<?php
/**
 * Elementor: site header bar (logo + menu + phone).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Header bar widget.
 */
class BKC_Tally_Widget_Header_Bar extends \Elementor\Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_header_bar';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Header bar', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-header';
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
		return array( 'header', 'menu', 'logo', 'bkc' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_logo',
			array(
				'label'   => esc_html__( 'Show site logo', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'title_override',
			array(
				'label'       => esc_html__( 'Title override (if no logo)', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);

		$this->add_control(
			'show_menu',
			array(
				'label'   => esc_html__( 'Show primary menu', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'show_phone',
			array(
				'label'   => esc_html__( 'Show phone (Customizer)', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);

		$this->add_control(
			'phone_override',
			array(
				'label'       => esc_html__( 'Phone override', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty to use Appearance → Customize.', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'cta_text',
			array(
				'label'   => esc_html__( 'CTA button text', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Enquire', 'bkc-tally' ),
			)
		);

		$this->add_control(
			'cta_link',
			array(
				'label'       => esc_html__( 'CTA link', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => home_url( '/' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_bar',
			array(
				'label' => esc_html__( 'Bar', 'bkc-tally' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bar_bg',
			array(
				'label'     => esc_html__( 'Background', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-header' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'bar_text',
			array(
				'label'     => esc_html__( 'Text / links', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#f7f5f0',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-header' => 'color: {{VALUE}};',
					'{{WRAPPER}} .bkc-el-header a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accent',
			array(
				'label'     => esc_html__( 'Accent (hover / CTA)', 'bkc-tally' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c9a227',
				'selectors' => array(
					'{{WRAPPER}} .bkc-el-header a:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .bkc-el-header__cta' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'bar_padding',
			array(
				'label'      => esc_html__( 'Padding', 'bkc-tally' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .bkc-el-header__inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s = $this->get_settings_for_display();
		$phone = $s['phone_override'] ? $s['phone_override'] : bkc_tally_get_phone();
		$cta   = $s['cta_link'];
		$url   = ! empty( $cta['url'] ) ? $cta['url'] : '#contact';
		$target = ! empty( $cta['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$nofollow = ! empty( $cta['nofollow'] ) ? ' rel="nofollow"' : '';
		?>
		<div class="bkc-el-header">
			<div class="bkc-el-header__inner" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;width:100%;max-width:100%;">
				<div style="display:flex;align-items:center;gap:0.75rem;">
					<?php if ( 'yes' === ( $s['show_logo'] ?? '' ) && has_custom_logo() ) : ?>
						<div class="bkc-el-header__logo"><?php the_custom_logo(); ?></div>
					<?php elseif ( ! empty( $s['title_override'] ) ) : ?>
						<strong class="bkc-el-header__title"><?php echo esc_html( $s['title_override'] ); ?></strong>
					<?php else : ?>
						<strong class="bkc-el-header__title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></strong>
					<?php endif; ?>
				</div>
				<?php if ( 'yes' === ( $s['show_menu'] ?? '' ) ) : ?>
					<nav class="bkc-el-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'bkc-tally' ); ?>" style="flex:1;min-width:200px;">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'fallback_cb'    => '__return_false',
								'menu_class'     => 'bkc-el-header__menu',
							)
						);
						?>
					</nav>
				<?php endif; ?>
				<div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
					<?php if ( 'yes' === ( $s['show_phone'] ?? '' ) && $phone ) : ?>
						<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a class="bkc-el-header__cta" href="<?php echo esc_url( $url ); ?>" style="display:inline-block;padding:0.45rem 1rem;border-radius:6px;font-weight:600;text-decoration:none;color:#0f2744;border:2px solid transparent;" <?php echo $target . $nofollow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $s['cta_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<style>
			.elementor-widget-bkc_header_bar .bkc-el-header__menu{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:0.5rem 1.25rem;}
			.elementor-widget-bkc_header_bar .bkc-el-header__menu a{text-decoration:none;font-weight:500;}
			@media(max-width:782px){
				.elementor-widget-bkc_header_bar .bkc-el-header__inner{flex-direction:column;align-items:flex-start;}
				.elementor-widget-bkc_header_bar .bkc-el-header__menu{flex-direction:column;}
			}
		</style>
		<?php
	}
}
