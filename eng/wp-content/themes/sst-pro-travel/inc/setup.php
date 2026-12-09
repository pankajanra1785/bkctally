<?php
/**
 * Theme setup and assets.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_theme_setup()
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('custom-logo');
	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
	add_theme_support('editor-styles');
	add_theme_support('align-wide');
	add_theme_support('responsive-embeds');
	add_theme_support('wp-block-styles');
	add_theme_support('elementor');

	register_nav_menus(
		array(
			'primary'        => __('Primary Menu', 'sst-pro-travel'),
			'footer_1'       => __('Footer Menu One', 'sst-pro-travel'),
			'footer_2'       => __('Footer Menu Two', 'sst-pro-travel'),
			'footer_utility' => __('Footer Utility Menu', 'sst-pro-travel'),
		)
	);
}
add_action('after_setup_theme', 'sst_theme_setup');

function sst_enqueue_assets()
{
	$header_bg   = get_theme_mod('sst_header_bg', '#ffffff');
	$accent      = get_theme_mod('sst_accent_color', '#0b5fff');
	$footer_bg   = get_theme_mod('sst_footer_bg', '#0b1220');
	$footer_text = get_theme_mod('sst_footer_text', '#f2f5f8');

	wp_enqueue_style('sst-theme-style', get_stylesheet_uri(), array(), SST_THEME_VERSION);
	wp_enqueue_style('sst-theme-main', SST_THEME_URI . '/assets/css/main.css', array('sst-theme-style'), SST_THEME_VERSION);
	wp_enqueue_script('sst-theme-main', SST_THEME_URI . '/assets/js/main.js', array('jquery'), SST_THEME_VERSION, true);
	wp_localize_script(
		'sst-theme-main',
		'sstTheme',
		array(
			'navOpenLabel'  => __('Open menu', 'sst-pro-travel'),
			'navCloseLabel' => __('Close menu', 'sst-pro-travel'),
		)
	);

	$dynamic_css = "
		:root {
			--sst-accent: {$accent};
			--sst-header-bg: {$header_bg};
			--sst-footer-bg: {$footer_bg};
			--sst-footer-text: {$footer_text};
		}";

	wp_add_inline_style('sst-theme-main', $dynamic_css);
}
add_action('wp_enqueue_scripts', 'sst_enqueue_assets');

function sst_register_sidebars()
{
	register_sidebar(
		array(
			'name'          => __('Blog Sidebar', 'sst-pro-travel'),
			'id'            => 'blog-sidebar',
			'before_widget' => '<section class="widget sst-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action('widgets_init', 'sst_register_sidebars');

/**
 * Register new tour taxonomies (destination) rewrite rules.
 */
function sst_flush_rewrite_on_theme_switch()
{
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'sst_flush_rewrite_on_theme_switch');

