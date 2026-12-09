<?php
/**
 * Template Name: FAQ Page
 *
 * @package SST_Pro_Travel
 */

get_header();
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e('Common questions about booking, payment, cancellation, and travel support.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-faq-item"><details open><summary><?php esc_html_e('How can I book a package?', 'sst-pro-travel'); ?></summary><p><?php esc_html_e('Choose a package and submit the enquiry form or contact us on WhatsApp.', 'sst-pro-travel'); ?></p></details></div>
		<div class="sst-faq-item"><details><summary><?php esc_html_e('Can I customize itineraries?', 'sst-pro-travel'); ?></summary><p><?php esc_html_e('Yes, we provide tailored plans based on your dates and budget.', 'sst-pro-travel'); ?></p></details></div>
		<div class="sst-faq-item"><details><summary><?php esc_html_e('Do you provide support during travel?', 'sst-pro-travel'); ?></summary><p><?php esc_html_e('Yes, our team provides support pre-trip and during journey.', 'sst-pro-travel'); ?></p></details></div>
		<div class="sst-card">
			<?php the_content(); ?>
		</div>
	</div>
</section>
<?php
get_footer();
