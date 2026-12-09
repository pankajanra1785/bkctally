<?php
/**
 * Template Name: Policy Page
 *
 * @package SST_Pro_Travel
 */

get_header();
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e('Review policy details related to bookings, cancellation, privacy, and refunds.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-card">
			<?php the_content(); ?>
		</div>
	</div>
</section>
<?php
get_footer();
