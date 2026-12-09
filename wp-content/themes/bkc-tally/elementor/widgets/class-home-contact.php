<?php
/**
 * Elementor: home contact + enquiry form.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact widget.
 */
class BKC_Tally_Widget_Home_Contact extends BKC_Tally_Elementor_Home_Widget_Base {

	/**
	 * @return string
	 */
	public function get_name() {
		return 'bkc_home_contact';
	}

	/**
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'BKC — Contact + enquiry', 'bkc-tally' );
	}

	/**
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	/**
	 * @return array<int, string>
	 */
	public function get_keywords() {
		return array( 'contact', 'form', 'bkc' );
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
				'default'     => 'contact',
				'label_block' => true,
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__( 'Title', 'bkc-tally' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Get in touch', 'bkc-tally' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'lead_text',
			array(
				'label'   => esc_html__( 'Intro', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Visit us at Dwarka Mor or drop a message — we will call you back.', 'bkc-tally' ),
				'rows'    => 2,
			)
		);

		$this->add_control(
			'show_address',
			array(
				'label'   => esc_html__( 'Show address (Customizer)', 'bkc-tally' ),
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
			'show_email',
			array(
				'label'   => esc_html__( 'Show email (Customizer)', 'bkc-tally' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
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
				'default'   => esc_html__( 'Send an enquiry', 'bkc-tally' ),
				'condition' => array( 'show_form' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 */
	protected function render() {
		$s = $this->get_settings_for_display();

		$addr  = (string) get_theme_mod( 'bkc_address', '' );
		$phone = function_exists( 'bkc_tally_get_phone' ) ? bkc_tally_get_phone() : '';
		$email = (string) get_theme_mod( 'bkc_inquiry_email', '' );

		$redirect = get_permalink( get_queried_object_id() );
		if ( ! $redirect ) {
			$redirect = home_url( '/' );
		}
		$form_suffix = 'el-contact-' . $this->get_id();

		$sec_id = isset( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'contact';
		?>
		<div class="bkc-home">
			<section class="bkc-home__section bkc-home__section--contact bkc-home__reveal"<?php echo $sec_id ? ' id="' . esc_attr( $sec_id ) . '"' : ''; ?>>
				<div class="bkc-wrap bkc-home__contact-grid">
					<div class="bkc-home__contact-info">
						<?php if ( ! empty( $s['title_text'] ) ) : ?>
							<h2 class="bkc-home__section-title"><?php echo esc_html( $s['title_text'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['lead_text'] ) ) : ?>
							<p class="bkc-home__contact-lead"><?php echo esc_html( $s['lead_text'] ); ?></p>
						<?php endif; ?>
						<ul class="bkc-home__contact-list">
							<?php if ( 'yes' === ( $s['show_address'] ?? '' ) && $addr ) : ?>
								<li>
									<strong><?php esc_html_e( 'Address', 'bkc-tally' ); ?></strong>
									<span><?php echo esc_html( $addr ); ?></span>
								</li>
							<?php endif; ?>
							<?php if ( 'yes' === ( $s['show_phone'] ?? '' ) && $phone ) : ?>
								<li>
									<strong><?php esc_html_e( 'Phone', 'bkc-tally' ); ?></strong>
									<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( 'yes' === ( $s['show_email'] ?? '' ) && $email ) : ?>
								<li>
									<strong><?php esc_html_e( 'Email', 'bkc-tally' ); ?></strong>
									<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
								</li>
							<?php endif; ?>
						</ul>
					</div>
					<?php if ( 'yes' === ( $s['show_form'] ?? '' ) ) : ?>
						<div class="bkc-home__contact-form-wrap">
							<?php
							get_template_part(
								'template-parts/inquiry',
								'form',
								array(
									'heading'      => isset( $s['form_heading'] ) ? $s['form_heading'] : '',
									'context'      => 'home',
									'post_id'      => 0,
									'redirect_url' => $redirect,
									'id_suffix'    => $form_suffix,
								)
							);
							?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}
}
