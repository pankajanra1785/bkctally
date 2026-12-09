<?php
/**
 * Template Name: BKC Contact Us
 * Description: Contact page with details and inquiry form.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$address = (string) get_theme_mod( 'bkc_address', '' );
	$phone   = function_exists( 'bkc_tally_get_phone' ) ? bkc_tally_get_phone() : '';
	$email   = (string) get_theme_mod( 'bkc_inquiry_email', '' );
	$wa      = function_exists( 'bkc_tally_get_whatsapp' ) ? bkc_tally_get_whatsapp() : '';
	?>
	<main class="bkc-static-page bkc-static-page--contact">
		<section class="bkc-static-hero">
			<div class="bkc-wrap bkc-static-hero__inner">
				<p class="bkc-static-hero__kicker"><?php esc_html_e( 'Contact BKC Tally', 'bkc-tally' ); ?></p>
				<h1 class="bkc-static-hero__title"><?php the_title(); ?></h1>
				<p class="bkc-static-hero__lead"><?php esc_html_e( 'Visit our Dwarka Mor office or send your enquiry online.', 'bkc-tally' ); ?></p>
			</div>
		</section>

		<section class="bkc-static-section">
			<div class="bkc-wrap bkc-static-grid bkc-static-grid--contact">
				<div class="bkc-static-card">
					<h2><?php esc_html_e( 'Get in touch', 'bkc-tally' ); ?></h2>
					<ul class="bkc-static-contact-list">
						<?php if ( $address ) : ?>
							<li>
								<strong><?php esc_html_e( 'Address', 'bkc-tally' ); ?></strong>
								<span><?php echo esc_html( $address ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( $phone ) : ?>
							<li>
								<strong><?php esc_html_e( 'Phone', 'bkc-tally' ); ?></strong>
								<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $wa ) : ?>
							<li>
								<strong><?php esc_html_e( 'WhatsApp', 'bkc-tally' ); ?></strong>
								<a href="<?php echo esc_url( 'https://wa.me/' . rawurlencode( $wa ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Chat on WhatsApp', 'bkc-tally' ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<li>
								<strong><?php esc_html_e( 'Email', 'bkc-tally' ); ?></strong>
								<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
							</li>
						<?php endif; ?>
					</ul>
					<div class="bkc-static-content">
						<?php the_content(); ?>
					</div>
				</div>

				<div class="bkc-static-card bkc-static-card--form">
					<?php
					get_template_part(
						'template-parts/inquiry',
						'form',
						array(
							'heading'      => esc_html__( 'Send an enquiry', 'bkc-tally' ),
							'context'      => 'contact',
							'post_id'      => 0,
							'redirect_url' => get_permalink( get_queried_object_id() ) ?: home_url( '/' ),
							'id_suffix'    => 'contact-page',
						)
					);
					?>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
