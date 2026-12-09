<?php
/**
 * Template Name: BKC About Us
 * Description: About us page layout for institute + CA profile.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$phone = function_exists( 'bkc_tally_get_phone' ) ? bkc_tally_get_phone() : '';
	$wa    = function_exists( 'bkc_tally_get_whatsapp' ) ? bkc_tally_get_whatsapp() : '';
	?>
	<main class="bkc-static-page bkc-static-page--about">
		<section class="bkc-static-hero">
			<div class="bkc-wrap bkc-static-hero__inner">
				<p class="bkc-static-hero__kicker"><?php esc_html_e( 'About BKC Tally', 'bkc-tally' ); ?></p>
				<h1 class="bkc-static-hero__title"><?php the_title(); ?></h1>
				<p class="bkc-static-hero__lead">
					<?php
					echo esc_html(
						get_theme_mod(
							'bkc_firm_tagline',
							__( 'Chartered Accountants · Tally & Accounting Institute — Dwarka Mor, Delhi', 'bkc-tally' )
						)
					);
					?>
				</p>
			</div>
		</section>

		<section class="bkc-static-section">
			<div class="bkc-wrap bkc-static-grid bkc-static-grid--about-intro">
				<article class="bkc-static-card">
					<h2><?php esc_html_e( 'Who we are', 'bkc-tally' ); ?></h2>
					<div class="bkc-static-content">
						<?php the_content(); ?>
					</div>
				</article>
				<aside class="bkc-static-card bkc-static-card--accent">
					<h2><?php esc_html_e( 'At a glance', 'bkc-tally' ); ?></h2>
					<ul class="bkc-static-points">
						<li><?php esc_html_e( 'Practical Tally + GST training', 'bkc-tally' ); ?></li>
						<li><?php esc_html_e( 'CA-led compliance support', 'bkc-tally' ); ?></li>
						<li><?php esc_html_e( 'Small batches and mentor guidance', 'bkc-tally' ); ?></li>
						<li><?php esc_html_e( 'Career-focused learning approach', 'bkc-tally' ); ?></li>
					</ul>
				</aside>
			</div>
		</section>

		<section class="bkc-static-section bkc-static-section--soft">
			<div class="bkc-wrap">
				<header class="bkc-static-head">
					<h2><?php esc_html_e( 'Why learners and businesses choose us', 'bkc-tally' ); ?></h2>
				</header>
				<div class="bkc-static-features">
					<article class="bkc-static-feature">
						<h3><?php esc_html_e( 'Hands-on learning', 'bkc-tally' ); ?></h3>
						<p><?php esc_html_e( 'Classes are built around practical tasks, ledger work, returns, and real business workflows.', 'bkc-tally' ); ?></p>
					</article>
					<article class="bkc-static-feature">
						<h3><?php esc_html_e( 'Experienced guidance', 'bkc-tally' ); ?></h3>
						<p><?php esc_html_e( 'Mentors with CA and accounting experience guide students and clients with clear steps.', 'bkc-tally' ); ?></p>
					</article>
					<article class="bkc-static-feature">
						<h3><?php esc_html_e( 'Single trusted team', 'bkc-tally' ); ?></h3>
						<p><?php esc_html_e( 'From skill-building to compliance, you get one reliable point of contact.', 'bkc-tally' ); ?></p>
					</article>
				</div>
			</div>
		</section>

		<section class="bkc-static-section">
			<div class="bkc-wrap bkc-static-cta">
				<div>
					<h2><?php esc_html_e( 'Ready to start with BKC Tally?', 'bkc-tally' ); ?></h2>
					<p><?php esc_html_e( 'Book counselling for courses or discuss your compliance requirement with our team.', 'bkc-tally' ); ?></p>
				</div>
				<div class="bkc-cta-row">
					<a class="bkc-btn bkc-btn--primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact us', 'bkc-tally' ); ?></a>
					<?php if ( $phone ) : ?>
						<a class="bkc-btn bkc-btn--primary" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php esc_html_e( 'Call now', 'bkc-tally' ); ?></a>
					<?php endif; ?>
					<?php if ( $wa ) : ?>
						<a class="bkc-btn bkc-btn--primary" href="<?php echo esc_url( 'https://wa.me/' . rawurlencode( $wa ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp', 'bkc-tally' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
