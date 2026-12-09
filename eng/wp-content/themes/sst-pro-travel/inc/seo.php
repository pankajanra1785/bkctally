<?php
/**
 * SEO-friendly theme hooks (works alongside plugins; defers when major SEO plugins are active).
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_seo_theme_support()
{
	add_theme_support('automatic-feed-links');
}
add_action('after_setup_theme', 'sst_seo_theme_support', 11);

/**
 * Output meta description on singular views when no major SEO plugin is handling it.
 */
function sst_output_meta_description_tag()
{
	if (is_admin() || ! is_singular()) {
		return;
	}

	if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')) {
		return;
	}

	global $post;
	if (! $post instanceof WP_Post) {
		return;
	}

	if (has_excerpt($post)) {
		$desc = get_the_excerpt($post);
	} else {
		$desc = wp_trim_words(wp_strip_all_tags($post->post_content), 45, '…');
	}

	$desc = wp_strip_all_tags($desc);
	if ($desc === '') {
		return;
	}

	echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
}
add_action('wp_head', 'sst_output_meta_description_tag', 2);

/**
 * Minimal BlogPosting JSON-LD for single posts when no Yoast/RankMath.
 */
function sst_output_blogposting_schema()
{
	if (! is_singular('post')) {
		return;
	}

	if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) {
		return;
	}

	global $post;
	if (! $post) {
		return;
	}

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'BlogPosting',
		'headline'    => get_the_title($post),
		'datePublished' => get_the_date(DATE_W3C, $post),
		'dateModified'  => get_the_modified_date(DATE_W3C, $post),
		'author'      => array(
			'@type' => 'Person',
			'name'  => get_the_author_meta('display_name', (int) $post->post_author),
		),
		'publisher'   => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo('name'),
			'url'   => home_url('/'),
		),
	);

	if (has_post_thumbnail($post)) {
		$img = wp_get_attachment_image_url(get_post_thumbnail_id($post), 'large');
		if ($img) {
			$schema['image'] = array($img);
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'sst_output_blogposting_schema', 99);
