<?php
/**
 * Blog archive card.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<article <?php post_class('sst-post-card sst-card'); ?>>
	<?php if (has_post_thumbnail()) : ?>
		<a class="sst-post-card__thumb-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail('medium_large', array('class' => 'sst-post-card__thumb')); ?>
		</a>
	<?php endif; ?>
	<div class="sst-post-card__body">
		<header class="sst-post-card__header">
			<h2 class="sst-post-card__title">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>
			<div class="sst-post-meta">
				<time class="sst-post-meta__time" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
				<?php
				$author_id = (int) get_the_author_meta('ID');
				if ($author_id) {
					echo '<span class="sst-post-meta__sep" aria-hidden="true">·</span>';
					echo '<span class="sst-post-meta__author">' . esc_html(get_the_author()) . '</span>';
				}
				?>
			</div>
		</header>
		<div class="sst-post-card__excerpt">
			<?php the_excerpt(); ?>
		</div>
		<p class="sst-post-card__more">
			<a class="sst-btn sst-btn-outline sst-btn-sm" href="<?php the_permalink(); ?>"><?php esc_html_e('Read more', 'sst-pro-travel'); ?></a>
		</p>
	</div>
</article>
