<?php
/**
 * Default page — Elementor-friendly (full width).
 *
 * @package BKC_Tally
 */

get_header();
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
get_footer();
