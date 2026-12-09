<?php
/**
 * Single post fallback.
 *
 * @package BKC_Tally
 */

get_header();
while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	?>
	<article <?php post_class( 'bkc-post-single' ); ?>>
		<header class="bkc-post-single__hero">
			<div class="bkc-wrap">
				<p class="bkc-post-single__meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
					<?php if ( ! empty( $cats ) ) : ?>
						<span aria-hidden="true">·</span>
						<span><?php echo esc_html( $cats[0]->name ); ?></span>
					<?php endif; ?>
				</p>
				<h1 class="bkc-post-single__title"><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="bkc-wrap bkc-post-single__layout">
			<div class="bkc-post-single__content">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="bkc-post-single__thumb">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="bkc-post-single__entry">
					<?php the_content(); ?>
				</div>

				<?php
				wp_link_pages(
					array(
						'before' => '<div class="bkc-post-single__pages">' . esc_html__( 'Pages:', 'bkc-tally' ),
						'after'  => '</div>',
					)
				);
				?>

				<nav class="bkc-post-single__nav" aria-label="<?php esc_attr_e( 'Post navigation', 'bkc-tally' ); ?>">
					<div><?php previous_post_link( '%link', '← %title' ); ?></div>
					<div><?php next_post_link( '%link', '%title →' ); ?></div>
				</nav>
			</div>

			<aside class="bkc-post-single__sidebar" aria-label="<?php esc_attr_e( 'Post sidebar', 'bkc-tally' ); ?>">
				<div class="bkc-blog-widget">
					<h3><?php esc_html_e( 'Search', 'bkc-tally' ); ?></h3>
					<?php get_search_form(); ?>
				</div>
				<div class="bkc-blog-widget">
					<h3><?php esc_html_e( 'Recent posts', 'bkc-tally' ); ?></h3>
					<ul>
						<?php
						$recent = wp_get_recent_posts(
							array(
								'numberposts' => 5,
								'post_status' => 'publish',
								'exclude'     => get_the_ID(),
							)
						);
						foreach ( $recent as $r ) :
							?>
							<li><a href="<?php echo esc_url( get_permalink( $r['ID'] ) ); ?>"><?php echo esc_html( $r['post_title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="bkc-blog-widget">
					<h3><?php esc_html_e( 'Categories', 'bkc-tally' ); ?></h3>
					<ul>
						<?php wp_list_categories( array( 'title_li' => '' ) ); ?>
					</ul>
				</div>
			</aside>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="bkc-wrap bkc-post-single__comments">';
		comments_template();
		echo '</div>';
	}
	?>
	<div class="bkc-wrap bkc-post-single__back">
		<a class="bkc-btn bkc-btn--primary" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( '← Back to blog', 'bkc-tally' ); ?></a>
	</div>
	<?php
endwhile;
get_footer();
