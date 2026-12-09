<?php
/**
 * Front page template.
 *
 * @package SST_Pro_Travel
 */

get_header();
$hero_video_url = (string) get_theme_mod('sst_hero_youtube_url', '');
$hero_video_id = '';
if ($hero_video_url) {
	if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{6,})/i', $hero_video_url, $matches)) {
		$hero_video_id = $matches[1];
	}
}
?>
<section class="sst-home-hero">
	<?php if ($hero_video_id) : ?>
		<div class="sst-hero-video-wrap" aria-hidden="true">
			<iframe
				class="sst-hero-video"
				src="<?php echo esc_url('https://www.youtube.com/embed/' . $hero_video_id . '?autoplay=1&mute=1&controls=0&showinfo=0&modestbranding=1&loop=1&playlist=' . $hero_video_id . '&playsinline=1&rel=0'); ?>"
				title="<?php esc_attr_e('Travel Background Video', 'sst-pro-travel'); ?>"
				frameborder="0"
				allow="autoplay; encrypted-media"
				allowfullscreen>
			</iframe>
		</div>
		<div class="sst-hero-video-overlay" aria-hidden="true"></div>
	<?php endif; ?>
	<div class="sst-container sst-home-hero-grid">
		<div class="sst-home-hero-content">
			<p class="sst-kicker"><?php esc_html_e('Premium Group & Custom Tours', 'sst-pro-travel'); ?></p>
			<h1><?php esc_html_e('Book Destination Tours That Match Your Budget and Travel Style', 'sst-pro-travel'); ?></h1>
			<p><?php esc_html_e('From spiritual circuits and family holidays to honeymoon escapes, compare verified itineraries with transparent inclusions and expert support.', 'sst-pro-travel'); ?></p>
			<div class="sst-hero-actions">
				<a class="sst-btn" href="<?php echo esc_url(home_url('/tour-packages')); ?>"><?php esc_html_e('Browse Tour Packages', 'sst-pro-travel'); ?></a>
				<a class="sst-btn sst-btn-outline" href="<?php echo esc_url(home_url('/custom-tour-plan')); ?>"><?php esc_html_e('Plan Custom Trip', 'sst-pro-travel'); ?></a>
			</div>
			<div class="sst-hero-stats">
				<div><strong>5000+</strong><span><?php esc_html_e('Happy Travelers', 'sst-pro-travel'); ?></span></div>
				<div><strong>120+</strong><span><?php esc_html_e('Curated Tours', 'sst-pro-travel'); ?></span></div>
				<div><strong>24x7</strong><span><?php esc_html_e('Support Team', 'sst-pro-travel'); ?></span></div>
			</div>
		</div>
		<div class="sst-home-search-card">
			<h3><?php esc_html_e('Instant Quote Request', 'sst-pro-travel'); ?></h3>
			<form class="sst-form-grid" method="get" action="<?php echo esc_url(home_url('/tour-packages')); ?>">
				<input type="text" name="tour_location" placeholder="<?php esc_attr_e('Destination', 'sst-pro-travel'); ?>">
				<input type="text" name="tour_category" placeholder="<?php esc_attr_e('Tour Type (Pilgrimage, Family...)', 'sst-pro-travel'); ?>">
				<input type="text" name="tour_duration" placeholder="<?php esc_attr_e('Duration (e.g. 3N/4D)', 'sst-pro-travel'); ?>">
				<input type="number" min="1" name="travellers" placeholder="<?php esc_attr_e('Travellers', 'sst-pro-travel'); ?>">
				<button type="submit" class="sst-btn"><?php esc_html_e('Get Best Options', 'sst-pro-travel'); ?></button>
			</form>
			<p class="sst-search-note"><?php esc_html_e('Tip: Replace this with Elementor Form for CRM or email automation.', 'sst-pro-travel'); ?></p>
		</div>
	</div>
</section>

<section class="sst-home-strip">
	<div class="sst-container sst-home-strip-grid">
		<div><?php esc_html_e('Pilgrimage', 'sst-pro-travel'); ?></div>
		<div><?php esc_html_e('Family Tours', 'sst-pro-travel'); ?></div>
		<div><?php esc_html_e('Honeymoon', 'sst-pro-travel'); ?></div>
		<div><?php esc_html_e('Senior Citizen Tours', 'sst-pro-travel'); ?></div>
		<div><?php esc_html_e('International Holidays', 'sst-pro-travel'); ?></div>
	</div>
</section>

<section class="sst-section sst-home-section-white">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Featured Categories', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Explore tours by interest, region, and travel style.', 'sst-pro-travel'); ?></p>
		</div>
		<h2><?php esc_html_e('Featured Categories', 'sst-pro-travel'); ?></h2>
		<?php echo do_shortcode('[sst_tour_categories]'); ?>
	</div>
</section>

<section class="sst-section sst-section-light sst-home-destinations">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Top Tour Destinations', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Handpicked journeys loved by our travelers.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-grid-4">
			<div class="sst-card"><h3>Shirdi</h3><p><?php esc_html_e('Spiritual blessings and temple circuits.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3>Varanasi</h3><p><?php esc_html_e('Kashi darshan and Ganga aarti experiences.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3>Andaman</h3><p><?php esc_html_e('Beach holidays with island adventures.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3>Bali</h3><p><?php esc_html_e('International honeymoon and luxury escapes.', 'sst-pro-travel'); ?></p></div>
		</div>
	</div>
</section>

<section class="sst-section sst-home-section-white">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Category Wise Tour Packages', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Detailed packages with day-wise itinerary and inclusions.', 'sst-pro-travel'); ?></p>
		</div>
		<?php echo do_shortcode('[sst_tour_packages_by_category count="6"]'); ?>
	</div>
</section>

<section class="sst-section sst-section-light">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Trending Packages', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Popular tours with flexible departures.', 'sst-pro-travel'); ?></p>
		</div>
		<h2><?php esc_html_e('Curated Travel Showcase', 'sst-pro-travel'); ?></h2>
		<?php echo do_shortcode('[sst_tour_carousel count="8"]'); ?>
	</div>
</section>

<section class="sst-section sst-section-light">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Featured Tour Packages', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Handpicked high-demand packages with ready departures.', 'sst-pro-travel'); ?></p>
		</div>
		<?php echo do_shortcode('[sst_tour_carousel count="6"]'); ?>
	</div>
</section>

<section class="sst-section sst-home-benefits">
	<div class="sst-container sst-grid-2">
		<div>
			<div class="sst-section-head">
				<h2><?php esc_html_e('Why Travelers Choose Us', 'sst-pro-travel'); ?></h2>
				<p><?php esc_html_e('We combine comfort, transparency, and local expertise.', 'sst-pro-travel'); ?></p>
			</div>
			<ul class="sst-benefit-list">
				<li><?php esc_html_e('Transparent package pricing', 'sst-pro-travel'); ?></li>
				<li><?php esc_html_e('Experienced coordinators and guides', 'sst-pro-travel'); ?></li>
				<li><?php esc_html_e('Hotel, transport, and meal planning', 'sst-pro-travel'); ?></li>
				<li><?php esc_html_e('Dedicated support from booking to return', 'sst-pro-travel'); ?></li>
			</ul>
		</div>
		<div class="sst-grid-2 sst-mini-cards">
			<div class="sst-card"><h3><?php esc_html_e('Convenience', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Complete travel planning with no stress.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3><?php esc_html_e('Safety', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Verified stays and trusted operators.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3><?php esc_html_e('Local Knowledge', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Destination specialists for better experiences.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3><?php esc_html_e('Value', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Best-fit package options by budget.', 'sst-pro-travel'); ?></p></div>
		</div>
	</div>
</section>

<section class="sst-section sst-home-section-white">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('How Booking Works', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Simple process designed for fast lead conversion and transparent communication.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-grid-3">
			<div class="sst-card"><h3><?php esc_html_e('1. Share Requirement', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Share destination, dates, budget, and traveler details.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3><?php esc_html_e('2. Get Matched Plans', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Receive curated itineraries with inclusions/exclusions and pricing.', 'sst-pro-travel'); ?></p></div>
			<div class="sst-card"><h3><?php esc_html_e('3. Confirm & Travel', 'sst-pro-travel'); ?></h3><p><?php esc_html_e('Confirm booking with assistance via WhatsApp and call support.', 'sst-pro-travel'); ?></p></div>
		</div>
	</div>
</section>

<section class="sst-section sst-section-light">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Client Reviews', 'sst-pro-travel'); ?></h2>
		</div>
		<div class="sst-grid-3">
			<div class="sst-card"><p><?php esc_html_e('Excellent support team. Our Dubai trip was smooth from hotel booking to transfers.', 'sst-pro-travel'); ?></p><strong>- Priya S.</strong></div>
			<div class="sst-card"><p><?php esc_html_e('Very clear itinerary and fast WhatsApp response. Highly recommended for family tours.', 'sst-pro-travel'); ?></p><strong>- Rahul M.</strong></div>
			<div class="sst-card"><p><?php esc_html_e('Transparent pricing and honest guidance. We booked Shirdi package without hassle.', 'sst-pro-travel'); ?></p><strong>- Neha K.</strong></div>
		</div>
	</div>
</section>

<section class="sst-section sst-home-section-white">
	<div class="sst-container">
		<div class="sst-section-head">
			<h2><?php esc_html_e('Frequently Asked Questions', 'sst-pro-travel'); ?></h2>
		</div>
		<div class="sst-faq-item"><details><summary><?php esc_html_e('How do I get a custom quote?', 'sst-pro-travel'); ?></summary><p><?php esc_html_e('Use the quote form or WhatsApp button. Our team shares matched plans quickly.', 'sst-pro-travel'); ?></p></details></div>
		<div class="sst-faq-item"><details><summary><?php esc_html_e('Can I book by phone?', 'sst-pro-travel'); ?></summary><p><?php esc_html_e('Yes, you can call our team and complete booking assistance end-to-end.', 'sst-pro-travel'); ?></p></details></div>
		<div class="sst-faq-item"><details><summary><?php esc_html_e('Do packages include flights?', 'sst-pro-travel'); ?></summary><p><?php esc_html_e('It depends on selected package; inclusions and exclusions are listed on each tour page.', 'sst-pro-travel'); ?></p></details></div>
	</div>
</section>

<section class="sst-section sst-section-light">
	<div class="sst-container sst-home-cta">
		<div>
			<h2><?php esc_html_e('Ready to Plan Your Next Journey?', 'sst-pro-travel'); ?></h2>
			<p><?php esc_html_e('Get detailed itinerary, best pricing, and instant support from our travel experts.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-home-cta-actions">
			<a class="sst-btn" href="<?php echo esc_url(home_url('/custom-tour-plan')); ?>"><?php esc_html_e('Request Free Quote', 'sst-pro-travel'); ?></a>
			<a class="sst-btn sst-btn-outline" href="<?php echo esc_url(home_url('/tour-packages')); ?>"><?php esc_html_e('View All Tours', 'sst-pro-travel'); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();

