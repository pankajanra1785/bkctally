<?php
/**
 * Front page: Elementor content, or built-in home landing template.
 *
 * @package BKC_Tally
 */

get_header();

$use_landing = function_exists( 'bkc_tally_should_load_home_landing' ) && bkc_tally_should_load_home_landing();

if ( $use_landing ) {
	get_template_part( 'template-parts/home', 'landing' );
} else {
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
}

get_footer();
