<?php
/**
 * CA services archive fallback.
 *
 * @package BKC_Tally
 */

get_header();
?>
<header class="bkc-single-hero">
	<div class="bkc-wrap">
		<h1><?php post_type_archive_title(); ?></h1>
		<p><?php echo esc_html( get_the_archive_description() ); ?></p>
	</div>
</header>
<div class="bkc-wrap">
	<div class="bkc-archive-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			$duration = get_post_meta( get_the_ID(), '_bkc_duration', true );
			$price    = get_post_meta( get_the_ID(), '_bkc_price', true );
			?>
			<article <?php post_class( 'bkc-card' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'bkc_card' ); ?></a>
				<?php endif; ?>
				<div class="bkc-card__body">
					<h2 class="bkc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="bkc-card__excerpt"><?php echo esc_html( wp_trim_words( get_post_meta( get_the_ID(), '_bkc_short_desc', true ) ?: get_the_excerpt(), 22 ) ); ?></div>
					<div class="bkc-card__meta">
						<?php
						if ( $duration ) {
							echo esc_html( $duration );
						}
						if ( $duration && $price ) {
							echo ' · ';
						}
						if ( $price ) {
							echo esc_html( $price );
						}
						?>
					</div>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
	<?php the_posts_pagination(); ?>
</div>
<?php
get_footer();
