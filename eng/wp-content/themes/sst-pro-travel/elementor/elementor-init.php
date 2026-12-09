<?php
/**
 * Elementor integration bootstrap.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_register_elementor_widgets($widgets_manager)
{
	require_once SST_THEME_DIR . '/elementor/widgets/class-tour-category-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-tour-package-grid-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-tour-carousel-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-hero-cta-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-tour-search-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-destination-grid-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-why-choose-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-testimonial-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-faq-accordion-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-contact-lead-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-home-strip-widget.php';
	require_once SST_THEME_DIR . '/elementor/widgets/class-cta-banner-widget.php';

	$widgets_manager->register(new \SST_Tour_Category_Widget());
	$widgets_manager->register(new \SST_Tour_Package_Grid_Widget());
	$widgets_manager->register(new \SST_Tour_Carousel_Widget());
	$widgets_manager->register(new \SST_Hero_CTA_Widget());
	$widgets_manager->register(new \SST_Tour_Search_Widget());
	$widgets_manager->register(new \SST_Destination_Grid_Widget());
	$widgets_manager->register(new \SST_Why_Choose_Widget());
	$widgets_manager->register(new \SST_Testimonial_Widget());
	$widgets_manager->register(new \SST_FAQ_Accordion_Widget());
	$widgets_manager->register(new \SST_Contact_Lead_Widget());
	$widgets_manager->register(new \SST_Home_Strip_Widget());
	$widgets_manager->register(new \SST_CTA_Banner_Widget());
}

function sst_maybe_hook_elementor_widgets()
{
	if (! did_action('elementor/loaded')) {
		return;
	}
	add_action('elementor/widgets/register', 'sst_register_elementor_widgets');
}
add_action('init', 'sst_maybe_hook_elementor_widgets');

function sst_register_shortcodes()
{
	add_shortcode('sst_tour_categories', 'sst_tour_categories_shortcode');
	add_shortcode('sst_tour_packages_by_category', 'sst_tour_packages_by_category_shortcode');
	add_shortcode('sst_tour_carousel', 'sst_tour_carousel_shortcode');
	add_shortcode('sst_destination_grid', 'sst_destination_grid_shortcode');
}
add_action('init', 'sst_register_shortcodes');

/**
 * Tour category cards — image (or initial), title, description.
 *
 * Attributes: count — max cards (0 = all).
 *
 * @param array|string $atts Shortcode atts.
 * @return string
 */
function sst_tour_categories_shortcode($atts)
{
	$atts = shortcode_atts(
		array(
			'count' => 0,
		),
		$atts,
		'sst_tour_categories'
	);

	$args = array(
		'taxonomy'   => 'tour_category',
		'hide_empty' => true,
	);
	$limit = absint($atts['count']);
	if ($limit > 0) {
		$args['number'] = $limit;
	}

	$terms = get_terms($args);
	if (is_wp_error($terms) || empty($terms)) {
		return '<p class="sst-shortcode-empty">' . esc_html__('Add tour categories to display this section.', 'sst-pro-travel') . '</p>';
	}

	$out = '<div class="sst-grid-3 sst-term-grid">';
	foreach ($terms as $term) {
		$out .= sst_build_term_card_html($term, 'tour_category', 'category');
	}
	$out .= '</div>';

	return $out;
}

/**
 * Destinations with most packages first — uses tour_destination taxonomy.
 *
 * Attributes: count — max destination cards.
 *
 * @param array|string $atts Shortcode atts.
 * @return string
 */
function sst_destination_grid_shortcode($atts)
{
	$atts = shortcode_atts(
		array(
			'count' => 6,
		),
		$atts,
		'sst_destination_grid'
	);

	$terms = get_terms(
		array(
			'taxonomy'   => 'tour_destination',
			'hide_empty' => true,
		)
	);

	if (is_wp_error($terms) || empty($terms)) {
		return '<p class="sst-shortcode-empty">' . esc_html__('Add destinations to tour packages (Tour Destinations) or create destination terms first.', 'sst-pro-travel') . '</p>';
	}

	usort(
		$terms,
		function ($a, $b) {
			return (int) $b->count - (int) $a->count;
		}
	);

	$limit = absint($atts['count']);
	if ($limit > 0) {
		$terms = array_slice($terms, 0, $limit);
	}

	$out = '<div class="sst-grid-3 sst-term-grid sst-dest-grid">';
	foreach ($terms as $term) {
		$n = (int) $term->count;
		$out .= sst_build_destination_overlay_card_html($term, $n);
	}
	$out .= '</div>';

	return $out;
}

/**
 * Packages grouped by category.
 *
 * Attributes: count — packages per category; max_categories — max category blocks (0 = all).
 *
 * @param array|string $atts Shortcode atts.
 * @return string
 */
function sst_tour_packages_by_category_shortcode($atts)
{
	$atts = shortcode_atts(
		array(
			'count'           => 6,
			'max_categories'  => 0,
		),
		$atts,
		'sst_tour_packages_by_category'
	);

	$terms = get_terms(array('taxonomy' => 'tour_category', 'hide_empty' => true));
	if (is_wp_error($terms) || empty($terms)) {
		return '<p class="sst-shortcode-empty">' . esc_html__('No tour package data available yet.', 'sst-pro-travel') . '</p>';
	}

	$max_cats = absint($atts['max_categories']);
	if ($max_cats > 0) {
		$terms = array_slice($terms, 0, $max_cats);
	}

	$out = '';
	foreach ($terms as $term) {
		$query = new WP_Query(
			array(
				'post_type'      => 'tour_package',
				'posts_per_page' => absint($atts['count']),
				'tax_query'      => array(
					array(
						'taxonomy' => 'tour_category',
						'field'    => 'term_id',
						'terms'    => $term->term_id,
					),
				),
			)
		);

		if (! $query->have_posts()) {
			continue;
		}

		$out .= '<div class="sst-pkg-by-cat-block"><h3 class="sst-pkg-by-cat-heading">' . esc_html($term->name) . '</h3><div class="sst-grid-3 sst-pkg-grid">';
		while ($query->have_posts()) {
			$query->the_post();
			$out .= sst_build_pkg_card_html();
		}
		$out .= '</div></div>';
		wp_reset_postdata();
	}

	return $out;
}

/**
 * Carousel of latest tour packages.
 *
 * @param array|string $atts Shortcode atts.
 * @return string
 */
function sst_tour_carousel_shortcode($atts)
{
	$atts = shortcode_atts(array('count' => 8), $atts, 'sst_tour_carousel');
	$query = new WP_Query(
		array(
			'post_type'      => 'tour_package',
			'posts_per_page' => absint($atts['count']),
		)
	);

	if (! $query->have_posts()) {
		return '<p class="sst-shortcode-empty">' . esc_html__('No featured tours available.', 'sst-pro-travel') . '</p>';
	}

	$out = '<div class="sst-carousel sst-pkg-carousel">';
	while ($query->have_posts()) {
		$query->the_post();
		$out .= sst_build_pkg_card_html();
	}
	$out .= '</div>';
	wp_reset_postdata();

	return $out;
}

