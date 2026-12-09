<?php
/**
 * Product-style layout for single course or CA service.
 *
 * @package BKC_Tally
 *
 * @var array $args { @type string $type Post flavour: course|service. }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$type = isset( $args['type'] ) && 'service' === $args['type'] ? 'service' : 'course';
$pid  = get_the_ID();

$duration = get_post_meta( $pid, '_bkc_duration', true );
$price    = get_post_meta( $pid, '_bkc_price', true );
$short    = get_post_meta( $pid, '_bkc_short_desc', true );
$phone    = function_exists( 'bkc_tally_effective_phone' ) ? bkc_tally_effective_phone( $pid ) : '';
$wa       = function_exists( 'bkc_tally_effective_whatsapp' ) ? bkc_tally_effective_whatsapp( $pid ) : '';

$wa_phrase = 'course' === $type
	? __( 'Hi, I want to know about: ', 'bkc-tally' )
	: __( 'Hi, I need help with: ', 'bkc-tally' );
$wa_link = $wa ? 'https://wa.me/' . rawurlencode( $wa ) . '?text=' . rawurlencode( $wa_phrase . get_the_title() ) : '';
$tel     = $phone ? preg_replace( '/\s+/', '', $phone ) : '';

$archive = 'course' === $type
	? get_post_type_archive_link( 'bkc_course' )
	: get_post_type_archive_link( 'bkc_service' );
$archive_label = 'course' === $type
	? __( 'Courses', 'bkc-tally' )
	: __( 'CA services', 'bkc-tally' );

$duration_label = 'course' === $type
	? __( 'Duration', 'bkc-tally' )
	: __( 'Timeline / scope', 'bkc-tally' );
$price_label = 'course' === $type
	? __( 'Fee', 'bkc-tally' )
	: __( 'Pricing', 'bkc-tally' );

$card_title = 'course' === $type
	? __( 'Enrol in this course', 'bkc-tally' )
	: __( 'Get this service', 'bkc-tally' );

$inquiry_heading = 'course' === $type
	? __( 'Send enquiry', 'bkc-tally' )
	: __( 'Request a quote', 'bkc-tally' );

$context = 'course' === $type ? 'course' : 'ca_service';
$suffix  = 'course' === $type ? 'c-' . $pid : 's-' . $pid;

$redirect = get_permalink( $pid ) ?: home_url( '/' );
?>
<article <?php post_class( 'bkc-offering' ); ?>>
	<div class="bkc-offering__shell">
		<div class="bkc-wrap bkc-offering__wrap">
			<nav class="bkc-offering__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bkc-tally' ); ?>">
				<ol class="bkc-offering__breadcrumb-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bkc-tally' ); ?></a></li>
					<?php if ( $archive ) : ?>
						<li><a href="<?php echo esc_url( $archive ); ?>"><?php echo esc_html( $archive_label ); ?></a></li>
					<?php endif; ?>
					<li aria-current="page"><?php the_title(); ?></li>
				</ol>
			</nav>

			<div class="bkc-offering__grid">
				<div class="bkc-offering__lead">
					<div class="bkc-offering__media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php
							the_post_thumbnail(
								'bkc_offering',
								array(
									'class'   => 'bkc-offering__img',
									'loading' => 'eager',
									'alt'     => esc_attr( get_the_title() ),
								)
							);
							?>
						<?php else : ?>
							<div class="bkc-offering__media-placeholder" aria-hidden="true">
								<svg width="72" height="72" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.25"/>
									<circle cx="8.5" cy="10" r="1.25" fill="currentColor"/>
									<path d="M21 17l-5-5-4 4-2-2-5 5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</div>
						<?php endif; ?>
					</div>

					<header class="bkc-offering__header">
						<p class="bkc-offering__kicker"><?php echo esc_html( $archive_label ); ?></p>
						<h1 class="bkc-offering__title"><?php the_title(); ?></h1>
						<?php if ( $short ) : ?>
							<p class="bkc-offering__excerpt"><?php echo esc_html( $short ); ?></p>
						<?php endif; ?>
						<?php if ( $duration || $price ) : ?>
							<ul class="bkc-offering__quick-facts" aria-label="<?php esc_attr_e( 'Summary', 'bkc-tally' ); ?>">
								<?php if ( $duration ) : ?>
									<li>
										<span class="bkc-offering__qf-label"><?php echo esc_html( $duration_label ); ?></span>
										<span class="bkc-offering__qf-value"><?php echo esc_html( $duration ); ?></span>
									</li>
								<?php endif; ?>
								<?php if ( $price ) : ?>
									<li>
										<span class="bkc-offering__qf-label"><?php echo esc_html( $price_label ); ?></span>
										<span class="bkc-offering__qf-value"><?php echo esc_html( $price ); ?></span>
									</li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>
					</header>
				</div>

				<aside class="bkc-offering__aside" aria-label="<?php esc_attr_e( 'Booking and enquiry', 'bkc-tally' ); ?>">
					<div class="bkc-offering__sticky">
						<div class="bkc-offering__card">
							<p class="bkc-offering__card-kicker"><?php echo esc_html( $card_title ); ?></p>
							<?php if ( $price ) : ?>
								<p class="bkc-offering__card-price"><?php echo esc_html( $price ); ?></p>
							<?php else : ?>
								<p class="bkc-offering__card-price bkc-offering__card-price--muted"><?php esc_html_e( 'Contact for fee', 'bkc-tally' ); ?></p>
							<?php endif; ?>
							<?php if ( $duration ) : ?>
								<p class="bkc-offering__card-meta">
									<span class="bkc-offering__card-meta-icon" aria-hidden="true">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v6l3 2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
									</span>
									<?php echo esc_html( $duration ); ?>
								</p>
							<?php endif; ?>

							<div class="bkc-offering__card-actions">
								<?php if ( $tel ) : ?>
									<a class="bkc-offering__btn bkc-offering__btn--call" href="tel:<?php echo esc_attr( $tel ); ?>">
										<span class="bkc-offering__btn-icon" aria-hidden="true">
											<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 3h3l1.5 4.5L9 9.5c1.5 3 3.5 5 6.5 6.5l2-2L22 15v3c0 1.5-1.2 2.7-2.7 2.5C11.4 19.5 4.5 12.6 4 5.7 3.8 4.2 5 3 6.5 3z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
										</span>
										<?php esc_html_e( 'Call now', 'bkc-tally' ); ?>
									</a>
								<?php endif; ?>
								<?php if ( $wa_link ) : ?>
									<a class="bkc-offering__btn bkc-offering__btn--wa" href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener noreferrer">
										<span class="bkc-offering__btn-icon" aria-hidden="true">
											<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 005.74 1.83h.01c5.46 0 9.91-4.45 9.91-9.91C22.95 6.45 18.5 2 13.04 2h-.99zm0 17.8h-.01a8.1 8.1 0 01-4.12-1.13l-.3-.18-3.07.81.82-2.99-.2-.31a8.07 8.07 0 01-1.24-4.34c0-4.47 3.64-8.11 8.11-8.11 4.47 0 8.11 3.64 8.11 8.11 0 2.17-.85 4.18-2.27 5.67a8.05 8.05 0 01-5.84 2.47zm4.52-6.16c-.25-.12-1.47-.72-1.69-.8-.22-.08-.38-.12-.54.12-.16.25-.62.8-.76.97-.14.16-.28.18-.52.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.01-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.16.04-.31-.02-.43-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.41-.54-.42h-.46c-.16 0-.43.06-.65.31-.22.25-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.11 3.65.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.22-.16-.47-.28z"/></svg>
										</span>
										<?php esc_html_e( 'WhatsApp', 'bkc-tally' ); ?>
									</a>
								<?php endif; ?>
							</div>
							<p class="bkc-offering__card-note"><?php esc_html_e( 'We usually reply the same day. No obligation.', 'bkc-tally' ); ?></p>
						</div>

						<div class="bkc-offering__inquiry">
							<?php
							get_template_part(
								'template-parts/inquiry',
								'form',
								array(
									'heading'       => $inquiry_heading,
									'context'       => $context,
									'post_id'       => $pid,
									'redirect_url'  => $redirect,
									'id_suffix'     => $suffix,
								)
							);
							?>
						</div>
					</div>
				</aside>

				<div class="bkc-offering__body">
					<div class="bkc-offering__content entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</article>
