<?php
/**
 * Main fallback template.
 *
 * @package BKC_Tally
 */

get_header();
?>
<section class="bkc-blog-hero">
	<div class="bkc-wrap">
		<p class="bkc-blog-hero__kicker"><?php esc_html_e( 'Blog', 'bkc-tally' ); ?></p>
		<h1 class="bkc-blog-hero__title"><?php esc_html_e( 'Latest insights and updates', 'bkc-tally' ); ?></h1>
		<p class="bkc-blog-hero__lead"><?php esc_html_e( 'Accounting, GST, Tally training, compliance tips, and practical learning resources.', 'bkc-tally' ); ?></p>
	</div>
</section>

<div class="bkc-wrap bkc-blog-layout">
	<div class="bkc-blog-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'bkc-blog-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="bkc-blog-card__thumb" href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'large' ); ?>
						</a>
					<?php endif; ?>
					<div class="bkc-blog-card__body">
						<p class="bkc-blog-card__meta">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<span aria-hidden="true">·</span>
							<span><?php echo esc_html( get_the_author() ); ?></span>
						</p>
						<h2 class="bkc-blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="bkc-blog-card__excerpt"><?php the_excerpt(); ?></div>
						<a class="bkc-blog-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'bkc-tally' ); ?> →</a>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<div class="bkc-blog-empty">
				<p><?php esc_html_e( 'No posts found yet.', 'bkc-tally' ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<aside class="bkc-blog-sidebar" aria-label="<?php esc_attr_e( 'Blog sidebar', 'bkc-tally' ); ?>">
		<div class="bkc-blog-widget">
			<h3><?php esc_html_e( 'Search', 'bkc-tally' ); ?></h3>
			<?php get_search_form(); ?>
		</div>
		<div class="bkc-blog-widget">
			<h3><?php esc_html_e( 'Categories', 'bkc-tally' ); ?></h3>
			<ul>
				<?php wp_list_categories( array( 'title_li' => '' ) ); ?>
			</ul>
		</div>
		<div class="bkc-blog-widget">
			<h3><?php esc_html_e( 'Recent posts', 'bkc-tally' ); ?></h3>
			<ul>
				<?php
				$recent = wp_get_recent_posts(
					array(
						'numberposts' => 5,
						'post_status' => 'publish',
					)
				);
				foreach ( $recent as $r ) :
					?>
					<li><a href="<?php echo esc_url( get_permalink( $r['ID'] ) ); ?>"><?php echo esc_html( $r['post_title'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</aside>
</div>

<?php if ( have_posts() ) : ?>
	<div class="bkc-wrap bkc-blog-pagination">
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( '← Previous', 'bkc-tally' ),
				'next_text' => __( 'Next →', 'bkc-tally' ),
			)
		);
		?>
	</div>
<?php endif; ?>
<?php
get_footer();
