<?php
/**
 * Footer template.
 *
 * @package SST_Pro_Travel
 */
?>
</main>
<footer class="sst-footer">
	<div class="sst-container sst-footer-grid">
		<div>
			<h3><?php bloginfo('name'); ?></h3>
			<p><?php esc_html_e('We craft spiritual, domestic, and international travel experiences with transparent pricing and smooth booking support.', 'sst-pro-travel'); ?></p>
			<p><strong><?php esc_html_e('Call:', 'sst-pro-travel'); ?></strong> <?php echo esc_html(get_theme_mod('sst_call_number', '+91 90000 00000')); ?></p>
			<p><strong><?php esc_html_e('Email:', 'sst-pro-travel'); ?></strong> <?php echo esc_html(get_theme_mod('sst_contact_email', 'info@theindiaexpedition.com')); ?></p>
		</div>
		<div>
			<h4><?php esc_html_e('Quick Links', 'sst-pro-travel'); ?></h4>
			<?php wp_nav_menu(array('theme_location' => 'footer_1', 'container' => false, 'fallback_cb' => '__return_false')); ?>
		</div>
		<div>
			<h4><?php esc_html_e('Top Packages', 'sst-pro-travel'); ?></h4>
			<?php wp_nav_menu(array('theme_location' => 'footer_2', 'container' => false, 'fallback_cb' => '__return_false')); ?>
		</div>
		<div>
			<h4><?php esc_html_e('Quick Support', 'sst-pro-travel'); ?></h4>
			<p><?php esc_html_e('Talk to a destination expert and receive a quick quote for your travel dates.', 'sst-pro-travel'); ?></p>
			<?php
			$wa_number = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', '919000000000'));
			$call_raw = (string) get_theme_mod('sst_call_number', '+91 90000 00000');
			$call_number = preg_replace('/[^0-9+]/', '', $call_raw);
			?>
			<p class="sst-footer-cta-row">
				<a class="sst-btn sst-btn-outline" href="<?php echo esc_url('https://wa.me/' . $wa_number); ?>" target="_blank" rel="noopener"><?php esc_html_e('WhatsApp Us', 'sst-pro-travel'); ?></a>
				<a class="sst-btn" href="<?php echo esc_url('tel:' . $call_number); ?>"><?php esc_html_e('Call Team', 'sst-pro-travel'); ?></a>
			</p>
		</div>
	</div>
	<div class="sst-footer-bottom">
		<div class="sst-container">
			<?php wp_nav_menu(array('theme_location' => 'footer_utility', 'container' => false, 'fallback_cb' => '__return_false', 'menu_class' => 'sst-footer-utility')); ?>
			<p><?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'sst-pro-travel'); ?></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

