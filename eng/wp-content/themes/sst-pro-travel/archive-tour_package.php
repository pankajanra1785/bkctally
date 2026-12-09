<?php
/**
 * Tour package archive.
 *
 * @package SST_Pro_Travel
 */

get_header();

$selected_location = isset($_GET['tour_location']) ? sanitize_text_field(wp_unslash($_GET['tour_location'])) : '';
$selected_duration = isset($_GET['tour_duration']) ? sanitize_text_field(wp_unslash($_GET['tour_duration'])) : '';
$selected_category = isset($_GET['tour_category']) ? sanitize_text_field(wp_unslash($_GET['tour_category'])) : '';
?>
<section class="sst-section">
	<div class="sst-container">
		<div class="sst-section-head">
			<h1><?php post_type_archive_title(); ?></h1>
			<p><?php esc_html_e('Find the right package by destination, category, and duration.', 'sst-pro-travel'); ?></p>
		</div>
		<form class="sst-archive-filter" method="get">
			<input type="text" name="tour_location" value="<?php echo esc_attr($selected_location); ?>" placeholder="<?php esc_attr_e('Destination', 'sst-pro-travel'); ?>">
			<input type="text" name="tour_category" value="<?php echo esc_attr($selected_category); ?>" placeholder="<?php esc_attr_e('Category', 'sst-pro-travel'); ?>">
			<input type="text" name="tour_duration" value="<?php echo esc_attr($selected_duration); ?>" placeholder="<?php esc_attr_e('Duration', 'sst-pro-travel'); ?>">
			<button class="sst-btn" type="submit"><?php esc_html_e('Apply Filter', 'sst-pro-travel'); ?></button>
		</form>
		<div class="sst-grid-3 sst-tour-grid sst-pkg-grid">
			<?php if (have_posts()) : ?>
				<?php
				while (have_posts()) :
					the_post();
					$location = get_post_meta(get_the_ID(), 'sst_location', true);
					$duration = get_post_meta(get_the_ID(), 'sst_duration', true);
					$categories = wp_get_post_terms(get_the_ID(), 'tour_category', array('fields' => 'names'));
					$category_line = ! empty($categories) ? implode(', ', $categories) : '';
					if ($selected_location && stripos((string) $location, $selected_location) === false) {
						continue;
					}
					if ($selected_duration && stripos((string) $duration, $selected_duration) === false) {
						continue;
					}
					if ($selected_category && stripos((string) $category_line, $selected_category) === false) {
						continue;
					}
					echo sst_build_pkg_card_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endwhile;
				?>
			<?php else : ?>
				<p><?php esc_html_e('No packages found.', 'sst-pro-travel'); ?></p>
			<?php endif; ?>
		</div>
		<div class="sst-pagination-wrap">
			<?php the_posts_pagination(); ?>
		</div>
	</div>
</section>
<?php
get_footer();

