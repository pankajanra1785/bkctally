<?php
/**
 * Template Name: Destinations Page
 *
 * @package SST_Pro_Travel
 */

get_header();

$dest_terms = get_terms(
	array(
		'taxonomy'   => 'tour_destination',
		'hide_empty' => true,
	)
);

$legacy_locations = array();
if (is_wp_error($dest_terms) || empty($dest_terms)) {
	$query = new WP_Query(
		array(
			'post_type'      => 'tour_package',
			'posts_per_page' => 100,
			'fields'         => 'ids',
		)
	);
	if ($query->have_posts()) {
		foreach ($query->posts as $tour_id) {
			$location = trim((string) get_post_meta($tour_id, 'sst_location', true));
			if ($location !== '') {
				$legacy_locations[$location] = ($legacy_locations[$location] ?? 0) + 1;
			}
		}
	}
	arsort($legacy_locations);
}
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e('Explore destinations with curated tours and flexible itineraries.', 'sst-pro-travel'); ?></p>
		</div>
		<?php if (! is_wp_error($dest_terms) && ! empty($dest_terms)) : ?>
			<?php
			usort(
				$dest_terms,
				function ($a, $b) {
					return (int) $b->count - (int) $a->count;
				}
			);
			?>
			<div class="sst-grid-3 sst-term-grid sst-dest-grid">
				<?php
				foreach ($dest_terms as $term) {
					$n = (int) $term->count;
					echo sst_build_destination_overlay_card_html($term, $n); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		<?php elseif (! empty($legacy_locations)) : ?>
			<div class="sst-grid-3">
				<?php foreach ($legacy_locations as $location_name => $total) : ?>
					<article class="sst-card sst-dest-legacy-card">
						<h3><?php echo esc_html($location_name); ?></h3>
						<p><?php echo esc_html(sprintf(_n('%d package available', '%d packages available', $total, 'sst-pro-travel'), $total)); ?></p>
						<p><a class="sst-btn sst-btn-outline" href="<?php echo esc_url(home_url('/tour-packages/?tour_location=' . rawurlencode($location_name))); ?>"><?php esc_html_e('View Packages', 'sst-pro-travel'); ?></a></p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="sst-shortcode-empty"><?php esc_html_e('No destinations yet. Add Tour Destinations to your packages from the editor.', 'sst-pro-travel'); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
