<?php
/**
 * Template Name: About Us Page
 *
 * @package SST_Pro_Travel
 */

get_header();
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e('Trusted local travel experts for spiritual, family, and international holiday planning.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-grid-2">
			<div class="sst-card"><?php the_content(); ?></div>
			<div class="sst-card">
				<h3><?php esc_html_e('Why The India Expedition', 'sst-pro-travel'); ?></h3>
				<ul class="sst-list">
					<li><?php esc_html_e('Verified itineraries and clear inclusions/exclusions', 'sst-pro-travel'); ?></li>
					<li><?php esc_html_e('Fast support via WhatsApp and phone', 'sst-pro-travel'); ?></li>
					<li><?php esc_html_e('Destination specialists and practical travel advice', 'sst-pro-travel'); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
