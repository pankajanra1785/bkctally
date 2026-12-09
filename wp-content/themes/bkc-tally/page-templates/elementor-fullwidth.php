<?php
/**
 * Template Name: Elementor full width (no boxed header/footer chrome optional)
 * Template Post Type: page
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
get_footer();
