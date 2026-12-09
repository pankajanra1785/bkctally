<?php
/**
 * Template Name: Contact Page
 *
 * @package SST_Pro_Travel
 */

get_header();
$wa_number = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', '919000000000'));
$call_raw = (string) get_theme_mod('sst_call_number', '+91 90000 00000');
$call_number = preg_replace('/[^0-9+]/', '', $call_raw);
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e('Reach out for bookings, custom itineraries, and instant quote support.', 'sst-pro-travel'); ?></p>
		</div>
		<div class="sst-grid-2">
			<div class="sst-card">
				<h3><?php esc_html_e('Quick Connect', 'sst-pro-travel'); ?></h3>
				<p><strong><?php esc_html_e('Call:', 'sst-pro-travel'); ?></strong> <?php echo esc_html($call_raw); ?></p>
				<p><strong><?php esc_html_e('Email:', 'sst-pro-travel'); ?></strong> <?php echo esc_html(get_theme_mod('sst_contact_email', 'info@theindiaexpedition.com')); ?></p>
				<p>
					<a class="sst-btn" href="<?php echo esc_url('tel:' . $call_number); ?>"><?php esc_html_e('Call Now', 'sst-pro-travel'); ?></a>
					<a class="sst-btn sst-btn-outline" href="<?php echo esc_url('https://wa.me/' . $wa_number); ?>" target="_blank" rel="noopener"><?php esc_html_e('WhatsApp Chat', 'sst-pro-travel'); ?></a>
				</p>
			</div>
			<div class="sst-card">
				<?php the_content(); ?>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
