<?php
/**
 * Template Name: Custom Tour Plan Page
 *
 * @package SST_Pro_Travel
 */

get_header();
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e('Share your requirements and get a curated itinerary with best-fit package options.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-grid-2">
			<div class="sst-card">
				<form class="sst-booking-form" method="get" action="<?php echo esc_url(home_url('/tour-packages')); ?>">
					<input type="text" name="tour_location" placeholder="<?php esc_attr_e('Preferred Destination', 'sst-pro-travel'); ?>" required>
					<input type="date" name="tour_date" required>
					<input type="number" min="1" name="travellers" placeholder="<?php esc_attr_e('Number of Travellers', 'sst-pro-travel'); ?>" required>
					<input type="text" name="tour_duration" placeholder="<?php esc_attr_e('Trip Duration', 'sst-pro-travel'); ?>">
					<textarea name="message" rows="4" placeholder="<?php esc_attr_e('Budget, hotel preference, and notes', 'sst-pro-travel'); ?>"></textarea>
					<button class="sst-btn" type="submit"><?php esc_html_e('Get Tailored Options', 'sst-pro-travel'); ?></button>
				</form>
			</div>
			<div class="sst-card">
				<?php the_content(); ?>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
