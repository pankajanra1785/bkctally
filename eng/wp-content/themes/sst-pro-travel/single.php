<?php
/**
 * Single post template.
 *
 * @package SST_Pro_Travel
 */

get_header();

$layout     = get_theme_mod('sst_blog_layout', 'right-sidebar');
$wrap_class = 'sst-blog-layout sst-blog-' . sanitize_html_class($layout);

while (have_posts()) :
	the_post();
	?>
	<article <?php post_class('sst-single-article-wrap'); ?>>
		<section class="sst-section sst-single-hero">
			<div class="sst-container">
				<div class="sst-single-article sst-card">
					<?php if (has_post_thumbnail()) : ?>
						<div class="sst-single-thumb">
							<?php the_post_thumbnail('large', array('class' => 'sst-single-thumb__img')); ?>
						</div>
					<?php endif; ?>
					<header class="sst-single-header">
						<h1 class="sst-single-title"><?php the_title(); ?></h1>
						<div class="sst-post-meta sst-post-meta--single">
							<time class="sst-post-meta__time" datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
							<span class="sst-post-meta__sep" aria-hidden="true">·</span>
							<span class="sst-post-meta__author"><?php echo esc_html(get_the_author()); ?></span>
						</div>
					</header>
				</div>
			</div>
		</section>

		<section class="sst-section sst-blog-section sst-single-body-section">
			<div class="sst-container <?php echo esc_attr($wrap_class); ?>">
				<div class="sst-blog-content">
					<div class="sst-single-body sst-card">
						<div class="sst-post-content sst-prose">
							<?php
							the_content();
							wp_link_pages(
								array(
									'before' => '<nav class="sst-page-links"><span class="sst-page-links-title">' . esc_html__('Pages:', 'sst-pro-travel') . '</span>',
									'after'  => '</nav>',
								)
							);
							?>
						</div>
						<?php if (has_tag() || (get_post_type() === 'post' && has_category())) : ?>
							<footer class="sst-entry-footer">
								<?php if (get_post_type() === 'post' && has_category()) : ?>
									<p class="sst-entry-cats">
										<strong><?php esc_html_e('Posted in:', 'sst-pro-travel'); ?></strong>
										<?php echo get_the_category_list(esc_html_x(', ', 'category separator', 'sst-pro-travel')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</p>
								<?php endif; ?>
								<?php if (has_tag()) : ?>
									<p class="sst-entry-tags"><?php the_tags('<span class="sst-tags-label">' . esc_html__('Tags:', 'sst-pro-travel') . '</span> ', ', ', ''); ?></p>
								<?php endif; ?>
							</footer>
						<?php endif; ?>
					</div>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="sst-nav-label">' . esc_html__('Previous', 'sst-pro-travel') . '</span><span class="sst-nav-title">%title</span>',
							'next_text' => '<span class="sst-nav-label">' . esc_html__('Next', 'sst-pro-travel') . '</span><span class="sst-nav-title">%title</span>',
						)
					);
					?>
				</div>
				<?php if ($layout !== 'full-width') : ?>
					<aside class="sst-blog-sidebar"><?php dynamic_sidebar('blog-sidebar'); ?></aside>
				<?php endif; ?>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
