<?php
/**
 * Single tour package template.
 *
 * @package SST_Pro_Travel
 */

get_header();
while (have_posts()) :
	the_post();
	$meta = sst_get_tour_fields_with_values(get_the_ID());
	$itinerary_days = get_post_meta(get_the_ID(), 'sst_itinerary_days', true);
	$wa_number = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', '919000000000'));
	$wa_msg = rawurlencode('Hi, I want details for tour: ' . get_the_title());
	$wa_url = 'https://wa.me/' . $wa_number . '?text=' . $wa_msg;
	if (! is_array($itinerary_days)) {
		$itinerary_days = array();
	}
	$related_term_ids = wp_get_post_terms(get_the_ID(), 'tour_category', array('fields' => 'ids'));
	$related_query = new WP_Query(
		array(
			'post_type'      => 'tour_package',
			'posts_per_page' => 3,
			'post__not_in'   => array(get_the_ID()),
			'tax_query'      => ! empty($related_term_ids) ? array(
				array(
					'taxonomy' => 'tour_category',
					'field'    => 'term_id',
					'terms'    => $related_term_ids,
				),
			) : array(),
		)
	);
	?>
	<section class="sst-tour-hero sst-section-light">
		<div class="sst-container">
			<?php if (has_post_thumbnail()) : ?>
				<div class="sst-tour-hero-image-wrap">
					<?php the_post_thumbnail('full', array('class' => 'sst-tour-hero-image')); ?>
				</div>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<p class="sst-tour-meta"><strong><?php echo esc_html($meta['sst_location']); ?></strong> | <?php echo esc_html($meta['sst_duration']); ?> | <?php esc_html_e('Starting from', 'sst-pro-travel'); ?> <?php echo esc_html($meta['sst_price']); ?></p>
			<div class="sst-meta-chip-wrap">
				<span class="sst-meta-chip"><?php esc_html_e('Max Guests:', 'sst-pro-travel'); ?> <?php echo esc_html($meta['sst_max_guests'] ?: '40'); ?></span>
				<span class="sst-meta-chip"><?php esc_html_e('Min Age:', 'sst-pro-travel'); ?> <?php echo esc_html($meta['sst_min_age'] ?: '0+'); ?></span>
				<span class="sst-meta-chip"><?php esc_html_e('Languages:', 'sst-pro-travel'); ?> <?php echo esc_html($meta['sst_languages'] ?: __('English, Hindi', 'sst-pro-travel')); ?></span>
				<span class="sst-meta-chip"><?php esc_html_e('Verified Itinerary', 'sst-pro-travel'); ?></span>
			</div>
		</div>
	</section>

	<section class="sst-section">
		<div class="sst-container">
			<div class="sst-grid-2">
				<div>
					<div class="sst-tabs">
						<div class="sst-tab-nav">
							<button class="sst-tab-btn is-active" data-tab-target="tab-overview"><?php esc_html_e('Overview', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-itinerary"><?php esc_html_e('Itinerary', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-highlights"><?php esc_html_e('Highlights', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-gallery"><?php esc_html_e('Gallery', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-inclusions"><?php esc_html_e('Inclusions', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-exclusions"><?php esc_html_e('Exclusions', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-amenities"><?php esc_html_e('Amenities', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-accommodations"><?php esc_html_e('Accommodations', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-payment-policy"><?php esc_html_e('Payment Policy', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-cancellation-policy"><?php esc_html_e('Cancellation Policy', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-remarks"><?php esc_html_e('Remarks', 'sst-pro-travel'); ?></button>
							<button class="sst-tab-btn" data-tab-target="tab-faq"><?php esc_html_e('FAQ', 'sst-pro-travel'); ?></button>
						</div>

						<div id="tab-overview" class="sst-tab-panel is-active">
							<h2><?php esc_html_e('Overview', 'sst-pro-travel'); ?></h2>
							<p><?php echo esc_html($meta['sst_overview']); ?></p>
							<?php if (! empty($meta['sst_gallery'])) : ?>
								<h2><?php esc_html_e('Tour Gallery', 'sst-pro-travel'); ?></h2>
								<?php echo sst_gallery_from_lines($meta['sst_gallery']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</div>

						<div id="tab-itinerary" class="sst-tab-panel">
							<h2><?php esc_html_e('Day by Day Itinerary', 'sst-pro-travel'); ?></h2>
							<?php
							if (! empty($itinerary_days)) {
								echo sst_itinerary_timeline_from_days($itinerary_days); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							} else {
								echo sst_itinerary_timeline($meta['sst_itinerary']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</div>

						<div id="tab-highlights" class="sst-tab-panel">
							<h2><?php esc_html_e('Highlights of Tour', 'sst-pro-travel'); ?></h2>
							<?php echo sst_line_items_to_list($meta['sst_highlights']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-gallery" class="sst-tab-panel">
							<h2><?php esc_html_e('Tour Gallery', 'sst-pro-travel'); ?></h2>
							<?php
							if (! empty($meta['sst_gallery'])) {
								echo sst_gallery_from_lines($meta['sst_gallery']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							} else {
								echo '<p>' . esc_html__('Gallery images will be updated soon.', 'sst-pro-travel') . '</p>';
							}
							?>
						</div>

						<div id="tab-inclusions" class="sst-tab-panel">
							<h2><?php esc_html_e('Inclusions', 'sst-pro-travel'); ?></h2>
							<?php echo sst_line_items_to_list($meta['sst_inclusions']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-exclusions" class="sst-tab-panel">
							<h2><?php esc_html_e('Exclusions', 'sst-pro-travel'); ?></h2>
							<?php echo sst_line_items_to_list($meta['sst_exclusions']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-amenities" class="sst-tab-panel">
							<h2><?php esc_html_e('Tour Amenities', 'sst-pro-travel'); ?></h2>
							<?php echo sst_line_items_to_list($meta['sst_amenities']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-accommodations" class="sst-tab-panel">
							<h2><?php esc_html_e('Accommodations', 'sst-pro-travel'); ?></h2>
							<?php echo sst_pipe_lines_to_table($meta['sst_accommodations'], array(__('City - State', 'sst-pro-travel'), __('Accommodation Type', 'sst-pro-travel'), __('Nights', 'sst-pro-travel'))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-payment-policy" class="sst-tab-panel">
							<h2><?php esc_html_e('Payment Policy', 'sst-pro-travel'); ?></h2>
							<?php echo sst_pipe_lines_to_table($meta['sst_payment_policy'], array(__('Sector', 'sst-pro-travel'), __('Booking Payment Schedule', 'sst-pro-travel'), __('Policy', 'sst-pro-travel'))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-cancellation-policy" class="sst-tab-panel">
							<h2><?php esc_html_e('Cancellation Policy', 'sst-pro-travel'); ?></h2>
							<?php echo sst_pipe_lines_to_table($meta['sst_cancellation_policy'], array(__('Days Before Departure', 'sst-pro-travel'), __('Charges', 'sst-pro-travel'))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-remarks" class="sst-tab-panel">
							<h2><?php esc_html_e('Remarks', 'sst-pro-travel'); ?></h2>
							<?php echo sst_line_items_to_list($meta['sst_remarks']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>

						<div id="tab-faq" class="sst-tab-panel">
							<h2><?php esc_html_e('Frequently Asked Questions', 'sst-pro-travel'); ?></h2>
							<?php echo sst_pipe_lines_to_faq($meta['sst_faq']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>

					<?php if ($related_query->have_posts()) : ?>
						<h2><?php esc_html_e('Related Tours', 'sst-pro-travel'); ?></h2>
						<div class="sst-grid-3">
							<?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
								<article class="sst-card">
									<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
									<p><?php the_excerpt(); ?></p>
									<p><strong><?php echo esc_html(get_post_meta(get_the_ID(), 'sst_price', true)); ?></strong></p>
								</article>
							<?php endwhile; ?>
						</div>
						<?php wp_reset_postdata(); ?>
					<?php endif; ?>
				</div>
				<aside class="sst-booking-card">
					<h3><?php esc_html_e('Book This Tour', 'sst-pro-travel'); ?></h3>
					<p><?php esc_html_e('Talk to our travel expert or book instantly.', 'sst-pro-travel'); ?></p>
					<p class="sst-book-price"><?php echo esc_html($meta['sst_price']); ?></p>
					<p><a class="sst-btn sst-btn-outline" href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Get Quote on WhatsApp', 'sst-pro-travel'); ?></a></p>
					<?php if (! empty($meta['sst_booking_url'])) : ?>
						<a class="sst-btn" href="<?php echo esc_url($meta['sst_booking_url']); ?>" target="_blank" rel="noopener"><?php esc_html_e('Book Now', 'sst-pro-travel'); ?></a>
					<?php else : ?>
						<a class="sst-btn" href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('Request Callback', 'sst-pro-travel'); ?></a>
					<?php endif; ?>

					<?php if (! empty($meta['sst_pdf_url'])) : ?>
						<p><a class="sst-btn sst-btn-outline" href="<?php echo esc_url($meta['sst_pdf_url']); ?>" target="_blank" rel="noopener"><?php esc_html_e('Download PDF', 'sst-pro-travel'); ?></a></p>
					<?php endif; ?>

					<div class="sst-enquiry-box">
						<h4><?php esc_html_e('Booking Form', 'sst-pro-travel'); ?></h4>
						<form class="sst-booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
							<input type="hidden" name="action" value="sst_submit_booking">
							<input type="hidden" name="sst_tour_id" value="<?php echo esc_attr(get_the_ID()); ?>">
							<?php wp_nonce_field('sst_submit_booking', 'sst_booking_nonce'); ?>
							<input type="text" name="sst_name" placeholder="<?php esc_attr_e('Your Name', 'sst-pro-travel'); ?>" required>
							<input type="email" name="sst_email" placeholder="<?php esc_attr_e('Your Email', 'sst-pro-travel'); ?>" required>
							<input type="text" name="sst_phone" placeholder="<?php esc_attr_e('Your Phone', 'sst-pro-travel'); ?>" required>
							<input type="date" name="sst_travel_date" required>
							<input type="number" min="1" name="sst_guests" placeholder="<?php esc_attr_e('No. of Guests', 'sst-pro-travel'); ?>" required>
							<textarea name="sst_message" rows="3" placeholder="<?php esc_attr_e('Message', 'sst-pro-travel'); ?>"></textarea>
							<button class="sst-btn" type="submit"><?php esc_html_e('Send on WhatsApp', 'sst-pro-travel'); ?></button>
						</form>
						<ul class="sst-mini-trust-list">
							<li><?php esc_html_e('Transparent pricing', 'sst-pro-travel'); ?></li>
							<li><?php esc_html_e('Fast callback support', 'sst-pro-travel'); ?></li>
							<li><?php esc_html_e('Secure booking assistance', 'sst-pro-travel'); ?></li>
						</ul>
					</div>
				</aside>
			</div>
		</div>
	</section>
	<div id="sst-lightbox" class="sst-lightbox" aria-hidden="true">
		<button type="button" class="sst-lightbox-close" aria-label="<?php esc_attr_e('Close', 'sst-pro-travel'); ?>">&times;</button>
		<img src="" alt="<?php esc_attr_e('Tour Image', 'sst-pro-travel'); ?>" class="sst-lightbox-image">
	</div>
	<?php
endwhile;
get_footer();

