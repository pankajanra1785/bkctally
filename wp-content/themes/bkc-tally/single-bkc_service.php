<?php
/**
 * Single CA service — product-style layout.
 *
 * @package BKC_Tally
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content', 'bkc-offering', array( 'type' => 'service' ) );
endwhile;
get_footer();
