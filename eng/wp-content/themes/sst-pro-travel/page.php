<?php
/**
 * Page template.
 *
 * @package SST_Pro_Travel
 */

get_header();
while (have_posts()) :
	the_post();
	?>
	<section class="sst-section">
		<div class="sst-container">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();

