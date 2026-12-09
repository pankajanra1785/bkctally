<?php
/**
 * Theme footer — layout & copy controlled under Customize → BKC Tally — Footer.
 *
 * @package BKC_Tally
 */

$show_brand   = (bool) get_theme_mod( 'bkc_footer_show_brand', true );
$show_logo_f  = (bool) get_theme_mod( 'bkc_footer_show_logo', true );
$show_links   = (bool) get_theme_mod( 'bkc_footer_show_links', true );
$show_extra   = (bool) get_theme_mod( 'bkc_footer_show_extra', true );
$show_contact = (bool) get_theme_mod( 'bkc_footer_show_contact', true );
$show_stats   = (bool) get_theme_mod( 'bkc_footer_show_stats', true );
$show_nw      = (bool) get_theme_mod( 'bkc_footer_show_newsletter', true );
$show_social  = (bool) get_theme_mod( 'bkc_footer_show_social', true );
$show_topbtn  = (bool) get_theme_mod( 'bkc_footer_show_back_to_top', true );

$about_mod = (string) get_theme_mod( 'bkc_footer_about_text', '' );
if ( '' === trim( wp_strip_all_tags( $about_mod ) ) ) {
	$about_html = '<p>' . esc_html( get_theme_mod( 'bkc_firm_tagline', get_bloginfo( 'description', 'display' ) ) ) . '</p>';
} else {
	$about_html = wp_kses_post( wpautop( $about_mod ) );
}

$addr  = get_theme_mod( 'bkc_address', '' );
$phone = function_exists( 'bkc_tally_get_phone' ) ? bkc_tally_get_phone() : '';
$email = get_theme_mod( 'bkc_inquiry_email', '' );

$social_urls = array(
	'facebook'  => (string) get_theme_mod( 'bkc_footer_social_facebook', '' ),
	'instagram' => (string) get_theme_mod( 'bkc_footer_social_instagram', '' ),
	'linkedin'  => (string) get_theme_mod( 'bkc_footer_social_linkedin', '' ),
	'youtube'   => (string) get_theme_mod( 'bkc_footer_social_youtube', '' ),
	'x'         => (string) get_theme_mod( 'bkc_footer_social_x', '' ),
);
$any_social = false;
foreach ( $social_urls as $u ) {
	if ( '' !== trim( $u ) ) {
		$any_social = true;
		break;
	}
}

$nw_btn_url = function_exists( 'bkc_tally_footer_newsletter_btn_url' ) ? bkc_tally_footer_newsletter_btn_url() : home_url( '/#contact' );
?>
</main>
<footer id="site-footer" class="site-footer" role="contentinfo">
	<div class="site-footer__accent" aria-hidden="true"></div>

	<div class="site-footer__main">
		<div class="bkc-wrap site-footer__grid">
			<?php if ( $show_brand ) : ?>
				<div class="site-footer__col site-footer__col--brand">
					<?php if ( $show_logo_f && function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
						<div class="site-footer__logo"><?php the_custom_logo(); ?></div>
					<?php endif; ?>
					<h3 class="site-footer__heading"><?php echo esc_html( get_theme_mod( 'bkc_footer_about_heading', __( 'About us', 'bkc-tally' ) ) ); ?></h3>
					<div class="site-footer__prose site-footer__about">
						<?php echo $about_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post applied above ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $show_links ) : ?>
				<div class="site-footer__col">
					<h3 class="site-footer__heading"><?php echo esc_html( get_theme_mod( 'bkc_footer_links_heading', __( 'Quick links', 'bkc-tally' ) ) ); ?></h3>
					<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer quick links', 'bkc-tally' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'fallback_cb'    => false,
								'container'      => false,
								'menu_class'     => 'footer-navigation__list',
							)
						);
						?>
					</nav>
				</div>
			<?php endif; ?>

			<?php if ( $show_extra ) : ?>
				<div class="site-footer__col">
					<h3 class="site-footer__heading"><?php echo esc_html( get_theme_mod( 'bkc_footer_extra_heading', __( 'Services & courses', 'bkc-tally' ) ) ); ?></h3>
					<?php if ( has_nav_menu( 'footer_secondary' ) ) : ?>
						<nav class="footer-navigation footer-navigation--secondary" aria-label="<?php esc_attr_e( 'Footer secondary', 'bkc-tally' ); ?>">
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'footer_secondary',
									'fallback_cb'    => false,
									'container'      => false,
									'menu_class'     => 'footer-navigation__list',
								)
							);
							?>
						</nav>
					<?php else : ?>
						<?php
						$extra = (string) get_theme_mod( 'bkc_footer_extra_text', '' );
						if ( '' !== trim( wp_strip_all_tags( $extra ) ) ) :
							?>
							<div class="site-footer__prose">
								<?php echo wp_kses_post( wpautop( $extra ) ); ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $show_contact ) : ?>
				<div class="site-footer__col site-footer__col--contact">
					<h3 class="site-footer__heading"><?php echo esc_html( get_theme_mod( 'bkc_footer_contact_heading', __( 'Contact', 'bkc-tally' ) ) ); ?></h3>
					<ul class="site-footer__contact-list">
						<?php if ( get_theme_mod( 'bkc_footer_contact_show_address', true ) && $addr ) : ?>
							<li class="site-footer__contact-item">
								<span class="site-footer__contact-icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
								</span>
								<span class="site-footer__contact-text"><?php echo esc_html( $addr ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'bkc_footer_contact_show_phone', true ) && $phone ) : ?>
							<li class="site-footer__contact-item">
								<span class="site-footer__contact-icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
								</span>
								<a class="site-footer__contact-link" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'bkc_footer_contact_show_email', true ) && $email ) : ?>
							<li class="site-footer__contact-item">
								<span class="site-footer__contact-icon" aria-hidden="true">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
								</span>
								<a class="site-footer__contact-link" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
							</li>
						<?php endif; ?>
					</ul>
					<?php
					$hours = (string) get_theme_mod( 'bkc_footer_contact_hours', '' );
					if ( '' !== trim( wp_strip_all_tags( $hours ) ) ) :
						?>
						<div class="site-footer__hours">
							<?php echo wp_kses_post( wpautop( $hours ) ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $show_stats ) : ?>
		<div class="site-footer__stats">
			<div class="bkc-wrap site-footer__stats-inner">
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<?php
					$sv = function_exists( 'bkc_tally_footer_stat' ) ? bkc_tally_footer_stat( $i, 'value' ) : '';
					$sl = function_exists( 'bkc_tally_footer_stat' ) ? bkc_tally_footer_stat( $i, 'label' ) : '';
					?>
					<div class="site-footer__stat">
						<?php if ( '' !== $sv ) : ?>
							<span class="site-footer__stat-value"><?php echo esc_html( $sv ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $sl ) : ?>
							<span class="site-footer__stat-label"><?php echo esc_html( $sl ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( $i < 3 ) : ?>
						<span class="site-footer__stat-divider" aria-hidden="true"></span>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $show_nw ) : ?>
		<div class="site-footer__cta-band">
			<div class="bkc-wrap site-footer__cta-inner">
				<div class="site-footer__cta-copy">
					<h3 class="site-footer__cta-title"><?php echo esc_html( get_theme_mod( 'bkc_footer_newsletter_heading', __( 'Start your journey with us', 'bkc-tally' ) ) ); ?></h3>
					<p class="site-footer__cta-text"><?php echo esc_html( get_theme_mod( 'bkc_footer_newsletter_text', '' ) ); ?></p>
				</div>
				<?php
				$nw_btn = get_theme_mod( 'bkc_footer_newsletter_btn_text', __( 'Get in touch', 'bkc-tally' ) );
				if ( $nw_btn ) :
					?>
					<a class="site-footer__cta-btn" href="<?php echo esc_url( $nw_btn_url ); ?>"><?php echo esc_html( $nw_btn ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="site-footer__bottom">
		<div class="bkc-wrap site-footer__bottom-inner">
			<?php if ( $show_social && $any_social ) : ?>
				<ul class="site-footer__social" aria-label="<?php esc_attr_e( 'Social media', 'bkc-tally' ); ?>">
					<?php if ( $social_urls['facebook'] ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $social_urls['facebook'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a></li>
					<?php endif; ?>
					<?php if ( $social_urls['instagram'] ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $social_urls['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a></li>
					<?php endif; ?>
					<?php if ( $social_urls['linkedin'] ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $social_urls['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14m-.5 15.5v-5.3a3.26 3.26 0 00-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 011.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 001.68-1.68c0-.93-.75-1.69-1.68-1.69A1.69 1.69 0 005.19 6.88c0 .93.76 1.68 1.69 1.68zm1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a></li>
					<?php endif; ?>
					<?php if ( $social_urls['youtube'] ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $social_urls['youtube'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg></a></li>
					<?php endif; ?>
					<?php if ( $social_urls['x'] ) : ?>
						<li><a class="site-footer__social-link" href="<?php echo esc_url( $social_urls['x'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="X"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>

			<div class="site-footer__legal">
				<p class="site-footer__copyright"><?php echo bkc_tally_footer_copyright_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php
				$note = (string) get_theme_mod( 'bkc_footer_bottom_note', '' );
				if ( '' !== trim( wp_strip_all_tags( $note ) ) ) :
					?>
					<div class="site-footer__note"><?php echo wp_kses_post( wpautop( $note ) ); ?></div>
				<?php endif; ?>
			</div>

			<?php if ( $show_topbtn ) : ?>
				<button type="button" class="site-footer__back-top">
					<span class="site-footer__back-top-icon" aria-hidden="true">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
					</span>
					<span class="site-footer__back-top-text"><?php echo esc_html( get_theme_mod( 'bkc_footer_back_to_top_label', __( 'Back to top', 'bkc-tally' ) ) ); ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
