<?php
/**
 * Built-in home landing: hero → sections → contact.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$btn1 = function_exists( 'bkc_tally_home_resolve_cta_url' ) ? bkc_tally_home_resolve_cta_url( get_theme_mod( 'bkc_home_hero_btn1_url', '' ), '#courses' ) : '#courses';
$btn2 = function_exists( 'bkc_tally_home_resolve_cta_url' ) ? bkc_tally_home_resolve_cta_url( get_theme_mod( 'bkc_home_hero_btn2_url', '' ), '#contact' ) : '#contact';
$mid  = function_exists( 'bkc_tally_home_resolve_cta_url' ) ? bkc_tally_home_resolve_cta_url( get_theme_mod( 'bkc_home_mid_cta_url', '' ), '#contact' ) : '#contact';

$courses_n = (int) get_theme_mod( 'bkc_home_courses_count', 6 );
$services_n = (int) get_theme_mod( 'bkc_home_services_count', 6 );

$courses_q = new WP_Query(
	array(
		'post_type'      => 'bkc_course',
		'posts_per_page' => $courses_n,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);
$services_q = new WP_Query(
	array(
		'post_type'      => 'bkc_service',
		'posts_per_page' => $services_n,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);

$addr  = get_theme_mod( 'bkc_address', '' );
$phone = function_exists( 'bkc_tally_get_phone' ) ? bkc_tally_get_phone() : '';
$email = get_theme_mod( 'bkc_inquiry_email', '' );

$yt_raw = (string) get_theme_mod( 'bkc_home_hero_youtube', '' );
$yt_id  = function_exists( 'bkc_tally_youtube_id' ) ? bkc_tally_youtube_id( $yt_raw ) : '';
$yt_embed = $yt_id
	? 'https://www.youtube.com/embed/' . rawurlencode( $yt_id ) . '?autoplay=1&mute=1&playsinline=1&loop=1&playlist=' . rawurlencode( $yt_id ) . '&controls=0&rel=0'
	: '';
$show_hero_form    = get_theme_mod( 'bkc_home_hero_show_form', true );
$hero_form_heading = get_theme_mod( 'bkc_home_hero_form_heading', __( 'Quick enquiry', 'bkc-tally' ) );
$spotlight_url     = function_exists( 'bkc_tally_home_resolve_cta_url' )
	? bkc_tally_home_resolve_cta_url( get_theme_mod( 'bkc_home_spotlight_url', '' ), '#courses' )
	: '#courses';
?>

<div class="bkc-home">

	<section class="bkc-home__hero<?php echo $yt_id ? ' bkc-home__hero--video' : ''; ?>" aria-label="<?php esc_attr_e( 'Introduction', 'bkc-tally' ); ?>">
		<?php if ( $yt_embed ) : ?>
			<div class="bkc-home__hero-video" aria-hidden="true">
				<iframe
					src="<?php echo esc_url( $yt_embed ); ?>"
					title="<?php esc_attr_e( 'Background video', 'bkc-tally' ); ?>"
					allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
					allowfullscreen
					loading="lazy"
					referrerpolicy="strict-origin-when-cross-origin"
				></iframe>
			</div>
		<?php endif; ?>
		<div class="bkc-home__hero-bg" aria-hidden="true"></div>
		<?php if ( ! $yt_id ) : ?>
			<div class="bkc-home__hero-glow bkc-home__hero-glow--1" aria-hidden="true"></div>
			<div class="bkc-home__hero-glow bkc-home__hero-glow--2" aria-hidden="true"></div>
		<?php endif; ?>
		<div class="bkc-home__hero-scrim" aria-hidden="true"></div>
		<div class="bkc-wrap bkc-home__hero-inner">
			<div class="bkc-home__hero-copy">
				<p class="bkc-home__kicker"><?php echo esc_html( get_theme_mod( 'bkc_home_hero_kicker', __( 'Dwarka Mor, Delhi', 'bkc-tally' ) ) ); ?></p>
				<h1 class="bkc-home__title"><?php echo esc_html( get_theme_mod( 'bkc_home_hero_title', __( 'Chartered Accountants & Tally institute you can trust', 'bkc-tally' ) ) ); ?></h1>
				<p class="bkc-home__lead"><?php echo esc_html( get_theme_mod( 'bkc_home_hero_subtitle', __( 'Tally Prime, GST, ITR filing & CA services — practical training and expert guidance for students and businesses.', 'bkc-tally' ) ) ); ?></p>
				<div class="bkc-home__hero-actions">
					<a class="bkc-home__btn bkc-home__btn--primary" href="<?php echo esc_url( $btn1 ); ?>"><?php echo esc_html( get_theme_mod( 'bkc_home_hero_btn1_text', __( 'View courses', 'bkc-tally' ) ) ); ?></a>
					<?php if ( get_theme_mod( 'bkc_home_hero_show_btn2', true ) ) : ?>
						<a class="bkc-home__btn bkc-home__btn--ghost" href="<?php echo esc_url( $btn2 ); ?>"><?php echo esc_html( get_theme_mod( 'bkc_home_hero_btn2_text', __( 'Talk to us', 'bkc-tally' ) ) ); ?></a>
					<?php endif; ?>
				</div>
				<ul class="bkc-home__hero-stats" aria-label="<?php esc_attr_e( 'Highlights', 'bkc-tally' ); ?>">
					<li><strong>15+</strong> <span><?php esc_html_e( 'Years', 'bkc-tally' ); ?></span></li>
					<li><strong>500+</strong> <span><?php esc_html_e( 'Alumni', 'bkc-tally' ); ?></span></li>
					<li><strong>10+</strong> <span><?php esc_html_e( 'Programs', 'bkc-tally' ); ?></span></li>
				</ul>
			</div>
			<?php if ( $show_hero_form ) : ?>
				<div class="bkc-home__hero-form-wrap">
					<?php
					get_template_part(
						'template-parts/inquiry',
						'form',
						array(
							'heading'        => $hero_form_heading,
							'context'        => 'hero',
							'post_id'        => 0,
							'redirect_url'   => get_permalink( get_queried_object_id() ) ?: home_url( '/' ),
							'id_suffix'      => 'hero',
							'compact'        => true,
						)
					);
					?>
				</div>
			<?php else : ?>
				<div class="bkc-home__hero-card" aria-hidden="true">
					<div class="bkc-home__hero-card-inner">
						<span class="bkc-home__hero-card-label"><?php esc_html_e( 'This week', 'bkc-tally' ); ?></span>
						<p class="bkc-home__hero-card-title"><?php esc_html_e( 'New batches open', 'bkc-tally' ); ?></p>
						<p class="bkc-home__hero-card-text"><?php echo esc_html( get_theme_mod( 'bkc_firm_tagline', __( 'Tally · GST · CA services', 'bkc-tally' ) ) ); ?></p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( get_theme_mod( 'bkc_home_show_trust', true ) ) : ?>
		<?php
		$trust_raw = (string) get_theme_mod( 'bkc_home_trust_items', __( 'ICAI-aligned training | Practical Tally & GST labs | Small batches | Placement support', 'bkc-tally' ) );
		$trust_parts = array_filter( array_map( 'trim', explode( '|', $trust_raw ) ) );
		?>
		<?php if ( ! empty( $trust_parts ) ) : ?>
			<div class="bkc-home__trust bkc-home__reveal">
				<div class="bkc-home__trust-track">
					<?php
					$dup = array_merge( $trust_parts, $trust_parts );
					foreach ( $dup as $item ) :
						?>
						<span class="bkc-home__trust-item"><?php echo esc_html( $item ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_partners', true ) ) : ?>
		<?php
		$part_raw = (string) get_theme_mod(
			'bkc_home_partners_items',
			__( 'Tally Prime · GST portal · Income tax e-filing · MCA filings · MSME support', 'bkc-tally' )
		);
		$part_raw = str_replace( '·', '|', $part_raw );
		$part_parts = array_filter( array_map( 'trim', explode( '|', $part_raw ) ) );
		?>
		<?php if ( ! empty( $part_parts ) ) : ?>
			<section class="bkc-home__section bkc-home__section--partners bkc-home__reveal" aria-label="<?php esc_attr_e( 'Focus areas', 'bkc-tally' ); ?>">
				<div class="bkc-wrap">
					<h2 class="bkc-home__partners-title"><?php echo esc_html( get_theme_mod( 'bkc_home_partners_title', __( 'Trusted focus areas', 'bkc-tally' ) ) ); ?></h2>
					<ul class="bkc-home__partners-list">
						<?php foreach ( $part_parts as $pi => $plabel ) : ?>
							<li class="bkc-home__partners-item" style="--bkc-d: <?php echo esc_attr( (string) ( $pi % 5 ) ); ?>">
								<span class="bkc-home__partners-icon" aria-hidden="true">
									<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 17.8 5.7 21l2.3-7-6-4.6h7.6L12 2z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>
								</span>
								<span class="bkc-home__partners-label"><?php echo esc_html( $plabel ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_courses', true ) && $courses_q->have_posts() ) : ?>
		<section class="bkc-home__section bkc-home__section--courses bkc-home__reveal" id="courses">
			<div class="bkc-wrap">
				<header class="bkc-home__section-head">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_courses_title', __( 'Popular courses', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__section-sub"><?php echo esc_html( get_theme_mod( 'bkc_home_courses_sub', __( 'Job-oriented programs with hands-on projects and certificate.', 'bkc-tally' ) ) ); ?></p>
				</header>
				<div class="bkc-home__grid bkc-home__grid--3">
					<?php
					while ( $courses_q->have_posts() ) :
						$courses_q->the_post();
						$duration = get_post_meta( get_the_ID(), '_bkc_duration', true );
						$price    = get_post_meta( get_the_ID(), '_bkc_price', true );
						$short    = get_post_meta( get_the_ID(), '_bkc_short_desc', true );
						?>
						<article <?php post_class( 'bkc-home__card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="bkc-home__card-media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'bkc_card' ); ?></a>
							<?php endif; ?>
							<div class="bkc-home__card-body">
								<h3 class="bkc-home__card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="bkc-home__card-excerpt"><?php echo esc_html( wp_trim_words( $short ? $short : get_the_excerpt(), 20 ) ); ?></p>
								<?php if ( $duration || $price ) : ?>
									<p class="bkc-home__card-meta">
										<?php echo esc_html( trim( $duration . ( $duration && $price ? ' · ' : '' ) . $price ) ); ?>
									</p>
								<?php endif; ?>
								<a class="bkc-home__card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View details', 'bkc-tally' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<p class="bkc-home__section-foot">
					<a class="bkc-home__text-link" href="<?php echo esc_url( get_post_type_archive_link( 'bkc_course' ) ); ?>"><?php esc_html_e( 'Browse all courses', 'bkc-tally' ); ?> →</a>
				</p>
			</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_spotlight', true ) ) : ?>
		<?php
		$spot_id = absint( get_theme_mod( 'bkc_home_spotlight_img', 0 ) );
		$spot_img_html = $spot_id ? wp_get_attachment_image( $spot_id, 'large', false, array( 'class' => 'bkc-home__spotlight-img-el', 'loading' => 'lazy' ) ) : '';
		?>
		<section class="bkc-home__section bkc-home__section--spotlight bkc-home__reveal" id="spotlight">
			<div class="bkc-wrap bkc-home__spotlight-grid">
				<div class="bkc-home__spotlight-visual<?php echo $spot_img_html ? '' : ' bkc-home__spotlight-visual--placeholder'; ?>">
					<?php if ( $spot_img_html ) : ?>
						<?php echo $spot_img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<div class="bkc-home__spotlight-ph" aria-hidden="true">
							<svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="10" r="1.5" fill="currentColor"/><path d="M21 17l-5-5-4 4-2-2-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</div>
					<?php endif; ?>
				</div>
				<div class="bkc-home__spotlight-copy">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_spotlight_title', __( 'Practical training that shows on your CV', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__spotlight-text"><?php echo esc_html( get_theme_mod( 'bkc_home_spotlight_text', __( 'Work on real GST scenarios, Tally vouchers, and payroll cases in guided labs — not just theory. Our mentors map skills to what employers actually ask in interviews.', 'bkc-tally' ) ) ); ?></p>
					<a class="bkc-home__btn bkc-home__btn--primary" href="<?php echo esc_url( $spotlight_url ); ?>"><?php echo esc_html( get_theme_mod( 'bkc_home_spotlight_btn', __( 'Explore courses', 'bkc-tally' ) ) ); ?></a>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_services', true ) && $services_q->have_posts() ) : ?>
		<section class="bkc-home__section bkc-home__section--alt bkc-home__reveal" id="services">
			<div class="bkc-wrap">
				<header class="bkc-home__section-head">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_services_title', __( 'CA & compliance services', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__section-sub"><?php echo esc_html( get_theme_mod( 'bkc_home_services_sub', __( 'GST, ITR, ROC and advisory — clear timelines and transparent pricing.', 'bkc-tally' ) ) ); ?></p>
				</header>
				<div class="bkc-home__grid bkc-home__grid--3">
					<?php
					while ( $services_q->have_posts() ) :
						$services_q->the_post();
						$duration = get_post_meta( get_the_ID(), '_bkc_duration', true );
						$price    = get_post_meta( get_the_ID(), '_bkc_price', true );
						$short    = get_post_meta( get_the_ID(), '_bkc_short_desc', true );
						?>
						<article <?php post_class( 'bkc-home__card bkc-home__card--light' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="bkc-home__card-media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'bkc_card' ); ?></a>
							<?php endif; ?>
							<div class="bkc-home__card-body">
								<h3 class="bkc-home__card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="bkc-home__card-excerpt"><?php echo esc_html( wp_trim_words( $short ? $short : get_the_excerpt(), 20 ) ); ?></p>
								<?php if ( $duration || $price ) : ?>
									<p class="bkc-home__card-meta"><?php echo esc_html( trim( $duration . ( $duration && $price ? ' · ' : '' ) . $price ) ); ?></p>
								<?php endif; ?>
								<a class="bkc-home__card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Learn more', 'bkc-tally' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<p class="bkc-home__section-foot">
					<a class="bkc-home__text-link" href="<?php echo esc_url( get_post_type_archive_link( 'bkc_service' ) ); ?>"><?php esc_html_e( 'All CA services', 'bkc-tally' ); ?> →</a>
				</p>
			</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_facility', true ) ) : ?>
		<section class="bkc-home__section bkc-home__section--facility bkc-home__reveal" id="campus">
			<div class="bkc-wrap">
				<header class="bkc-home__section-head">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_facility_title', __( 'Where you learn matters', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__section-sub"><?php echo esc_html( get_theme_mod( 'bkc_home_facility_sub', __( 'Comfortable classrooms, systems for every student, and a focused study environment.', 'bkc-tally' ) ) ); ?></p>
				</header>
				<div class="bkc-home__facility-grid">
					<?php
					$bkc_fac_def = array(
						1 => array( __( 'Computer lab', 'bkc-tally' ), __( 'Latest Tally Prime builds, dual screens, and printer access for practice returns.', 'bkc-tally' ) ),
						2 => array( __( 'GST & ITR desk', 'bkc-tally' ), __( 'Walk in with documents — leave with filed returns and clear next steps.', 'bkc-tally' ) ),
						3 => array( __( 'Counselling lounge', 'bkc-tally' ), __( 'One-to-one guidance for course choice, career paths, and CA services.', 'bkc-tally' ) ),
					);
					?>
					<?php for ( $fi = 1; $fi <= 3; $fi++ ) : ?>
						<?php
						$fid = absint( get_theme_mod( 'bkc_home_facility_' . $fi . '_img', 0 ) );
						$fimg = $fid ? wp_get_attachment_image( $fid, 'bkc_card', false, array( 'class' => 'bkc-home__facility-img-el', 'loading' => 'lazy' ) ) : '';
						$fd = $bkc_fac_def[ $fi ];
						$ft = get_theme_mod( 'bkc_home_facility_' . $fi . '_title', $fd[0] );
						$fx = get_theme_mod( 'bkc_home_facility_' . $fi . '_text', $fd[1] );
						?>
						<article class="bkc-home__facility-card">
							<div class="bkc-home__facility-media<?php echo $fimg ? '' : ' bkc-home__facility-media--empty'; ?>">
								<?php if ( $fimg ) : ?>
									<?php echo $fimg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php else : ?>
									<span class="bkc-home__facility-ph" aria-hidden="true">
										<svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 19V5a2 2 0 012-2h12a2 2 0 012 2v14M4 19h16M4 19l4-4 3 3 5-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</span>
								<?php endif; ?>
							</div>
							<div class="bkc-home__facility-body">
								<h3 class="bkc-home__facility-title"><?php echo esc_html( $ft ); ?></h3>
								<p class="bkc-home__facility-text"><?php echo esc_html( $fx ); ?></p>
							</div>
						</article>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_why', true ) ) : ?>
		<section class="bkc-home__section bkc-home__reveal" id="why">
			<div class="bkc-wrap">
				<header class="bkc-home__section-head">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_why_title', __( 'Why students & businesses choose us', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__section-sub"><?php echo esc_html( get_theme_mod( 'bkc_home_why_sub', __( 'A single trusted partner for learning and compliance.', 'bkc-tally' ) ) ); ?></p>
				</header>
				<div class="bkc-home__features">
					<?php
					$bkc_why_def = array(
						1 => array( __( 'Expert faculty', 'bkc-tally' ), __( 'CA-led sessions with real case studies and doubt classes.', 'bkc-tally' ) ),
						2 => array( __( 'Modern curriculum', 'bkc-tally' ), __( 'Tally Prime, GST portal practice, and interview-ready skills.', 'bkc-tally' ) ),
						3 => array( __( 'Flexible batches', 'bkc-tally' ), __( 'Weekday & weekend options for working professionals.', 'bkc-tally' ) ),
						4 => array( __( 'End-to-end support', 'bkc-tally' ), __( 'From admission to placement assistance and CA desk queries.', 'bkc-tally' ) ),
					);
					$bkc_why_icons = array(
						1 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 14v7M5 18h14M8 14h8l-1-9H9L8 14z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 5a3 3 0 016 0v2H9V5z" stroke="currentColor" stroke-width="1.5"/></svg>',
						2 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 19V5a1 1 0 011-1h14a1 1 0 011 1v14" stroke="currentColor" stroke-width="1.5"/><path d="M8 11h8M8 15h5M8 7h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
						3 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
						4 => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4.5 19.5L12 4.5l7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.5 12h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
					);
					for ( $i = 1; $i <= 4; $i++ ) :
						$wd = $bkc_why_def[ $i ];
						?>
						<div class="bkc-home__feature">
							<span class="bkc-home__feature-icon" aria-hidden="true"><?php echo $bkc_why_icons[ $i ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="bkc-home__feature-title"><?php echo esc_html( get_theme_mod( 'bkc_home_why_' . $i . '_title', $wd[0] ) ); ?></h3>
							<p class="bkc-home__feature-text"><?php echo esc_html( get_theme_mod( 'bkc_home_why_' . $i . '_text', $wd[1] ) ); ?></p>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_steps', true ) ) : ?>
		<section class="bkc-home__section bkc-home__section--steps bkc-home__reveal" id="process">
			<div class="bkc-wrap">
				<h2 class="bkc-home__section-title bkc-home__section-title--center"><?php echo esc_html( get_theme_mod( 'bkc_home_steps_title', __( 'How it works', 'bkc-tally' ) ) ); ?></h2>
				<ol class="bkc-home__steps">
					<?php
					$bkc_step_def = array(
						1 => __( 'Enquire & visit', 'bkc-tally' ),
						2 => __( 'Choose your program', 'bkc-tally' ),
						3 => __( 'Learn & practice', 'bkc-tally' ),
						4 => __( 'Certify & grow', 'bkc-tally' ),
					);
					$bkc_step_icons = array(
						1 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 10h8M8 14h5M6 4h12a2 2 0 012 2v14H4V6a2 2 0 012-2z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
						2 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 5h6l1 3h4v12a2 2 0 01-2 2H6a2 2 0 01-2-2V8h4l1-3z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 12h6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
						3 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 19V8a2 2 0 012-2h12a2 2 0 012 2v11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M9 22h6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>',
						4 => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 15l-3-3 3-3M15 12H9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg>',
					);
					for ( $i = 1; $i <= 4; $i++ ) :
						?>
						<li class="bkc-home__step">
							<span class="bkc-home__step-icon" aria-hidden="true"><?php echo $bkc_step_icons[ $i ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="bkc-home__step-num"><?php echo esc_html( (string) $i ); ?></span>
							<p class="bkc-home__step-text"><?php echo esc_html( get_theme_mod( 'bkc_home_step_' . $i, $bkc_step_def[ $i ] ) ); ?></p>
						</li>
					<?php endfor; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_testimonials', true ) ) : ?>
		<section class="bkc-home__section bkc-home__section--testimonials bkc-home__reveal" id="stories">
			<div class="bkc-wrap">
				<header class="bkc-home__section-head">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_testimonials_title', __( 'What our learners say', 'bkc-tally' ) ) ); ?></h2>
				</header>
				<div class="bkc-home__quotes">
					<?php
					$bkc_t_def = array(
						1 => array(
							'q' => __( 'Clear teaching and good lab practice — I got my first accounting job within two months.', 'bkc-tally' ),
							'n' => __( 'Priya S.', 'bkc-tally' ),
						),
						2 => array(
							'q' => __( 'GST return filing was explained step by step. Highly recommend for beginners.', 'bkc-tally' ),
							'n' => __( 'Rahul M.', 'bkc-tally' ),
						),
						3 => array(
							'q' => __( 'Professional CA team for our startup compliance. Responses are always on time.', 'bkc-tally' ),
							'n' => __( 'Neha K., Director', 'bkc-tally' ),
						),
					);
					for ( $i = 1; $i <= 3; $i++ ) :
						$td = $bkc_t_def[ $i ];
						?>
						<blockquote class="bkc-home__quote">
							<p><?php echo esc_html( get_theme_mod( 'bkc_home_t_' . $i . '_quote', $td['q'] ) ); ?></p>
							<cite><?php echo esc_html( get_theme_mod( 'bkc_home_t_' . $i . '_name', $td['n'] ) ); ?></cite>
						</blockquote>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_faq', true ) ) : ?>
		<section class="bkc-home__section bkc-home__section--faq bkc-home__reveal" id="faq" aria-label="<?php esc_attr_e( 'Frequently asked questions', 'bkc-tally' ); ?>">
			<div class="bkc-wrap">
				<header class="bkc-home__section-head">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_faq_title', __( 'Frequently asked questions', 'bkc-tally' ) ) ); ?></h2>
				</header>
				<div class="bkc-home__faq-list">
					<?php
					$bkc_faq_def_q = array(
						1 => __( 'Do you offer weekend batches?', 'bkc-tally' ),
						2 => __( 'Is placement assistance included?', 'bkc-tally' ),
						3 => __( 'Can businesses get only GST filing?', 'bkc-tally' ),
						4 => __( 'What is the batch size?', 'bkc-tally' ),
						5 => __( 'How do I pay fees?', 'bkc-tally' ),
					);
					$bkc_faq_def_a = array(
						1 => __( 'Yes — we run weekday and weekend options for working professionals. Ask for the current timetable.', 'bkc-tally' ),
						2 => __( 'We guide résumé, interview basics, and share openings where possible. Placement depends on market and your effort.', 'bkc-tally' ),
						3 => __( 'Absolutely. You can use our CA desk for GST, ITR, or ROC work without enrolling in a course.', 'bkc-tally' ),
						4 => __( 'We keep batches small so every student gets lab time and doubt support.', 'bkc-tally' ),
						5 => __( 'Fees can be paid in instalments for most programs — details are shared at admission.', 'bkc-tally' ),
					);
					for ( $fq = 1; $fq <= 5; $fq++ ) :
						$qq = get_theme_mod( 'bkc_home_faq_' . $fq . '_q', $bkc_faq_def_q[ $fq ] );
						$qa = get_theme_mod( 'bkc_home_faq_' . $fq . '_a', $bkc_faq_def_a[ $fq ] );
						if ( ! $qq ) {
							continue;
						}
						?>
						<details class="bkc-home__faq-item">
							<summary class="bkc-home__faq-q">
								<span class="bkc-home__faq-q-icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 16v-1M12 8v5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
								</span>
								<?php echo esc_html( $qq ); ?>
							</summary>
							<div class="bkc-home__faq-a"><?php echo esc_html( $qa ); ?></div>
						</details>
					<?php endfor; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_mid_cta', true ) ) : ?>
		<section class="bkc-home__mid-cta bkc-home__reveal" aria-label="<?php esc_attr_e( 'Call to action', 'bkc-tally' ); ?>">
			<div class="bkc-wrap bkc-home__mid-cta-inner">
				<div>
					<h2 class="bkc-home__mid-cta-title"><?php echo esc_html( get_theme_mod( 'bkc_home_mid_cta_title', __( 'Ready to upskill or get compliant?', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__mid-cta-text"><?php echo esc_html( get_theme_mod( 'bkc_home_mid_cta_text', __( 'Book a free counselling session or send us your requirement — we reply within one business day.', 'bkc-tally' ) ) ); ?></p>
				</div>
				<a class="bkc-home__btn bkc-home__btn--light" href="<?php echo esc_url( $mid ); ?>"><?php echo esc_html( get_theme_mod( 'bkc_home_mid_cta_btn', __( 'Enquire now', 'bkc-tally' ) ) ); ?></a>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'bkc_home_show_contact', true ) ) : ?>
		<section class="bkc-home__section bkc-home__section--contact bkc-home__reveal" id="contact">
			<div class="bkc-wrap bkc-home__contact-grid">
				<div class="bkc-home__contact-info">
					<h2 class="bkc-home__section-title"><?php echo esc_html( get_theme_mod( 'bkc_home_contact_title', __( 'Get in touch', 'bkc-tally' ) ) ); ?></h2>
					<p class="bkc-home__contact-lead"><?php echo esc_html( get_theme_mod( 'bkc_home_contact_sub', __( 'Visit us at Dwarka Mor or drop a message — we will call you back.', 'bkc-tally' ) ) ); ?></p>
					<ul class="bkc-home__contact-list">
						<?php if ( $addr ) : ?>
							<li>
								<strong><?php esc_html_e( 'Address', 'bkc-tally' ); ?></strong>
								<span><?php echo esc_html( $addr ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( $phone ) : ?>
							<li>
								<strong><?php esc_html_e( 'Phone', 'bkc-tally' ); ?></strong>
								<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<li>
								<strong><?php esc_html_e( 'Email', 'bkc-tally' ); ?></strong>
								<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
							</li>
						<?php endif; ?>
					</ul>
				</div>
				<div class="bkc-home__contact-form-wrap">
					<?php
					get_template_part(
						'template-parts/inquiry',
						'form',
						array(
							'heading'       => esc_html__( 'Send an enquiry', 'bkc-tally' ),
							'context'       => 'home',
							'post_id'       => 0,
							'redirect_url'  => get_permalink( get_queried_object_id() ) ?: home_url( '/' ),
							'id_suffix'     => 'contact',
						)
					);
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</div>
