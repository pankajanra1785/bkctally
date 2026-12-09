<?php
/**
 * Tour destination taxonomy archive.
 *
 * @package SST_Pro_Travel
 */

get_header();
$term = get_queried_object();
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php echo esc_html(single_term_title('', false)); ?></h1>
			<?php if (! empty($term->description)) : ?>
				<p><?php echo esc_html($term->description); ?></p>
			<?php endif; ?>
		</div>
		<div class="sst-grid-3 sst-pkg-grid">
			<?php if (have_posts()) : ?>
				<?php
				while (have_posts()) :
					the_post();
					echo sst_build_pkg_card_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endwhile;
				?>
			<?php else : ?>
				<p><?php esc_html_e('No tours available for this destination.', 'sst-pro-travel'); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
