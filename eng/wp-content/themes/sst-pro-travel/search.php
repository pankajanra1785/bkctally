<?php
/**
 * Search results.
 *
 * @package SST_Pro_Travel
 */

get_header();

$layout     = get_theme_mod('sst_blog_layout', 'right-sidebar');
$wrap_class = 'sst-blog-layout sst-blog-' . sanitize_html_class($layout);
?>
<section class="sst-section sst-blog-section">
	<div class="sst-container">
		<header class="sst-archive-header sst-card">
			<h1 class="sst-archive-title">
				<?php esc_html_e('Search results for:', 'sst-pro-travel'); ?>
				<span class="sst-search-query"> <?php echo esc_html(get_search_query()); ?></span>
			</h1>
		</header>
	</div>
	<div class="sst-container <?php echo esc_attr($wrap_class); ?>">
		<div class="sst-blog-content">
			<?php if (have_posts()) : ?>
				<div class="sst-post-list">
					<?php
					while (have_posts()) :
						the_post();
						get_template_part('template-parts/content', 'post');
					endwhile;
					?>
				</div>
				<nav class="sst-pagination" aria-label="<?php esc_attr_e('Search results navigation', 'sst-pro-travel'); ?>">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => __('Previous', 'sst-pro-travel'),
							'next_text' => __('Next', 'sst-pro-travel'),
						)
					);
					?>
				</nav>
			<?php else : ?>
				<p class="sst-no-posts"><?php esc_html_e('No posts matched your search.', 'sst-pro-travel'); ?></p>
			<?php endif; ?>
		</div>
		<?php if ($layout !== 'full-width') : ?>
			<aside class="sst-blog-sidebar"><?php dynamic_sidebar('blog-sidebar'); ?></aside>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
