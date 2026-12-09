<?php
/**
 * Theme bootstrap.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

define('SST_THEME_VERSION', '1.0.0');
define('SST_THEME_DIR', get_template_directory());
define('SST_THEME_URI', get_template_directory_uri());

require_once SST_THEME_DIR . '/inc/setup.php';
require_once SST_THEME_DIR . '/inc/seo.php';
require_once SST_THEME_DIR . '/inc/customizer.php';
require_once SST_THEME_DIR . '/inc/tour-package.php';
require_once SST_THEME_DIR . '/inc/tour-term-meta.php';
require_once SST_THEME_DIR . '/inc/template-tags.php';
require_once SST_THEME_DIR . '/inc/booking.php';
require_once SST_THEME_DIR . '/elementor/elementor-init.php';

