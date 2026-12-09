<?php
/**
 * Template helper functions.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_line_items_to_list($text)
{
	$items = array_filter(array_map('trim', explode("\n", (string) $text)));
	if (empty($items)) {
		return '<p>' . esc_html__('Details will be updated soon.', 'sst-pro-travel') . '</p>';
	}

	$html = '<ul class="sst-list">';
	foreach ($items as $item) {
		$html .= '<li>' . esc_html($item) . '</li>';
	}
	$html .= '</ul>';

	return $html;
}

function sst_pipe_lines_to_table($text, $headers = array())
{
	$rows = array_filter(array_map('trim', explode("\n", (string) $text)));
	if (empty($rows)) {
		return '<p>' . esc_html__('Details will be updated soon.', 'sst-pro-travel') . '</p>';
	}

	$html = '<div class="sst-table-wrap"><table class="sst-table">';
	if (! empty($headers)) {
		$html .= '<thead><tr>';
		foreach ($headers as $header) {
			$html .= '<th>' . esc_html($header) . '</th>';
		}
		$html .= '</tr></thead>';
	}

	$html .= '<tbody>';
	foreach ($rows as $row) {
		$cols = array_map('trim', explode('|', $row));
		$html .= '<tr>';
		foreach ($cols as $col) {
			$html .= '<td>' . esc_html($col) . '</td>';
		}
		$html .= '</tr>';
	}
	$html .= '</tbody></table></div>';

	return $html;
}

function sst_pipe_lines_to_faq($text)
{
	$rows = array_filter(array_map('trim', explode("\n", (string) $text)));
	if (empty($rows)) {
		return '<p>' . esc_html__('FAQs will be added soon.', 'sst-pro-travel') . '</p>';
	}

	$html = '<div class="sst-faq-list">';
	foreach ($rows as $row) {
		$parts = array_map('trim', explode('|', $row, 2));
		$question = $parts[0] ?? '';
		$answer = $parts[1] ?? '';
		if (! $question) {
			continue;
		}
		$html .= '<details class="sst-faq-item"><summary>' . esc_html($question) . '</summary><p>' . esc_html($answer ?: __('Answer will be updated soon.', 'sst-pro-travel')) . '</p></details>';
	}
	$html .= '</div>';

	return $html;
}

function sst_gallery_from_lines($text)
{
	$rows = preg_split('/[\n,]+/', (string) $text);
	$rows = array_filter(array_map('trim', (array) $rows));
	if (empty($rows)) {
		return '';
	}

	$html = '<div class="sst-gallery-grid">';
	foreach ($rows as $item) {
		$image_url = '';
		if (ctype_digit($item)) {
			$image_url = wp_get_attachment_image_url((int) $item, 'large');
		} else {
			$image_url = esc_url($item);
		}

		if (! $image_url) {
			continue;
		}
		$html .= '<a href="' . esc_url($image_url) . '" class="sst-lightbox-trigger" data-full="' . esc_url($image_url) . '"><img src="' . esc_url($image_url) . '" alt="' . esc_attr__('Tour Gallery', 'sst-pro-travel') . '"></a>';
	}
	$html .= '</div>';
	return $html;
}

function sst_itinerary_timeline($text)
{
	$parsed_days = sst_parse_legacy_itinerary((string) $text);
	if (empty($parsed_days)) {
		return '<p>' . esc_html__('Itinerary will be updated soon.', 'sst-pro-travel') . '</p>';
	}

	$html = '<div class="sst-itinerary-timeline">';
	foreach ($parsed_days as $index => $day) {
		$heading = $day['title'] ?: sprintf(__('Day %d', 'sst-pro-travel'), $index + 1);
		$details = $day['content'] ?? '';
		$html .= '<article class="sst-itinerary-item">';
		$html .= '<span class="sst-itinerary-day">' . esc_html(sprintf(__('Day %d', 'sst-pro-travel'), $index + 1)) . '</span>';
		$html .= '<h4>' . esc_html($heading) . '</h4>';
		if ($details) {
			$lines = array_filter(array_map('trim', explode("\n", $details)));
			$html .= '<ul class="sst-list">';
			foreach ($lines as $line) {
				$html .= '<li>' . esc_html($line) . '</li>';
			}
			$html .= '</ul>';
		}
		$html .= '</article>';
	}
	$html .= '</div>';

	return $html;
}

function sst_itinerary_timeline_from_days($days)
{
	if (! is_array($days) || empty($days)) {
		return '';
	}

	$html = '<div class="sst-itinerary-timeline">';
	foreach (array_values($days) as $index => $day) {
		$title = isset($day['title']) ? trim((string) $day['title']) : '';
		$content = isset($day['content']) ? trim((string) $day['content']) : '';
		$html .= '<article class="sst-itinerary-item">';
		$html .= '<span class="sst-itinerary-day">' . esc_html(sprintf(__('Day %d', 'sst-pro-travel'), $index + 1)) . '</span>';
		$html .= '<h4>' . esc_html($title ?: sprintf(__('Day %d', 'sst-pro-travel'), $index + 1)) . '</h4>';
		if ($content !== '') {
			$lines = array_filter(array_map('trim', explode("\n", $content)));
			$html .= '<ul class="sst-list">';
			foreach ($lines as $line) {
				$html .= '<li>' . esc_html($line) . '</li>';
			}
			$html .= '</ul>';
		}
		$html .= '</article>';
	}
	$html .= '</div>';

	return $html;
}

function sst_parse_legacy_itinerary($text)
{
	$text = trim((string) $text);
	if ($text === '') {
		return array();
	}

	$blocks = preg_split('/\n\s*\n/', $text);
	$days = array();

	foreach ($blocks as $block) {
		$lines = array_values(array_filter(array_map('trim', explode("\n", $block))));
		if (empty($lines)) {
			continue;
		}
		$title = array_shift($lines);
		$content = implode("\n", $lines);
		$days[] = array('title' => $title, 'content' => $content);
	}

	return $days;
}

/**
 * Markup for a taxonomy term card (category or destination).
 *
 * @param WP_Term $term Term object.
 * @param string  $taxonomy Taxonomy slug.
 * @param string  $modifier BEM modifier e.g. category|destination.
 * @param string  $badge Optional HTML for badge line (e.g. package count).
 * @return string
 */
function sst_build_term_card_html($term, $taxonomy, $modifier, $badge = '')
{
	$link = get_term_link($term);
	if (is_wp_error($link)) {
		return '';
	}
	$raw_desc = term_description($term, $taxonomy);
	if ($raw_desc !== '') {
		$desc = wp_strip_all_tags($raw_desc);
	} else {
		$desc = __('Explore packages', 'sst-pro-travel');
	}
	$img = sst_get_term_image_tag($term->term_id, $taxonomy, 'medium_large');
	$initial = function_exists('mb_substr') ? mb_substr($term->name, 0, 1) : substr($term->name, 0, 1);

	$out  = '<a class="sst-card sst-term-card sst-term-card--' . esc_attr($modifier) . '" href="' . esc_url($link) . '">';
	$out .= '<div class="sst-term-card__media">';
	if ($img) {
		$out .= $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		$out .= '<div class="sst-term-card__placeholder" aria-hidden="true"><span class="sst-term-card__initial">' . esc_html($initial) . '</span></div>';
	}
	$out .= '</div>';
	$out .= '<div class="sst-term-card__body">';
	$out .= '<h3 class="sst-term-card__title">' . esc_html($term->name) . '</h3>';
	if ($badge !== '') {
		$out .= '<p class="sst-term-card__badge">' . $badge . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	$out .= '<p class="sst-term-card__desc">' . esc_html($desc) . '</p>';
	$out .= '</div></a>';

	return $out;
}

/**
 * Destination card — full-bleed image, gradient, top tour badge, “Travel to” + name (reference layout).
 *
 * @param WP_Term $term Term object (tour_destination).
 * @param int     $package_count Number of packages for badge.
 * @return string
 */
function sst_build_destination_overlay_card_html($term, $package_count)
{
	$link = get_term_link($term);
	if (is_wp_error($link)) {
		return '';
	}

	$n       = max(0, (int) $package_count);
	$img     = sst_get_term_image_tag($term->term_id, 'tour_destination', 'large', 'sst-dest-overlay-card__img');
	$initial = function_exists('mb_substr') ? mb_substr($term->name, 0, 1) : substr($term->name, 0, 1);

	$badge_text = strtoupper(
		sprintf(
			/* translators: %d: number of tours */
			_n('%d tour', '%d tours', $n, 'sst-pro-travel'),
			$n
		)
	);

	$out  = '<a class="sst-card sst-dest-overlay-card" href="' . esc_url($link) . '">';
	$out .= '<div class="sst-dest-overlay-card__visual">';
	if ($img) {
		$out .= $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		$out .= '<div class="sst-dest-overlay-card__ph" aria-hidden="true"><span class="sst-dest-overlay-card__ph-letter">' . esc_html($initial) . '</span></div>';
	}
	$out .= '<div class="sst-dest-overlay-card__gradient" aria-hidden="true"></div>';
	$out .= '<span class="sst-dest-overlay-card__badge">' . esc_html($badge_text) . '</span>';
	$out .= '<div class="sst-dest-overlay-card__caption">';
	$out .= '<span class="sst-dest-overlay-card__kicker">' . esc_html__('Travel to', 'sst-pro-travel') . '</span>';
	$out .= '<span class="sst-dest-overlay-card__title">' . esc_html($term->name) . '</span>';
	$out .= '</div></div></a>';

	return $out;
}

/**
 * CTA URL for package cards: custom URL or WhatsApp with package title.
 *
 * @param int $post_id Tour package post ID.
 * @return string Escaped URL or empty string.
 */
function sst_get_pkg_card_cta_url($post_id)
{
	$custom = trim((string) get_theme_mod('sst_pkg_card_cta_url', ''));
	if ($custom !== '') {
		return esc_url($custom, array('http', 'https', 'mailto', 'tel'));
	}

	$wa = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', ''));
	if ($wa === '') {
		return '';
	}

	$title = get_the_title($post_id);
	$msg   = rawurlencode(
		sprintf(
			/* translators: %s: tour package title */
			__('Hi, I want details about: %s', 'sst-pro-travel'),
			$title
		)
	);

	return esc_url('https://wa.me/' . $wa . '?text=' . $msg, array('https'));
}

/**
 * Single tour package card markup (grid / carousel / shortcodes).
 *
 * @return string
 */
function sst_build_pkg_card_html()
{
	$post_id  = get_the_ID();
	$price    = get_post_meta($post_id, 'sst_price', true);
	$duration = get_post_meta($post_id, 'sst_duration', true);
	$location = get_post_meta($post_id, 'sst_location', true);
	$thumb    = get_the_post_thumbnail(
		$post_id,
		'medium_large',
		array('class' => 'sst-pkg-card__thumb')
	);

	$meta_bits = array_filter(array($location, $duration));
	$meta_line = implode(' · ', $meta_bits);

	$cta_href = sst_get_pkg_card_cta_url($post_id);
	$cta_raw  = (string) get_theme_mod('sst_pkg_card_cta_label', __('Book now', 'sst-pro-travel'));
	$cta_lbl  = $cta_raw !== '' ? $cta_raw : __('Book now', 'sst-pro-travel');

	$out  = '<article class="sst-card sst-pkg-card">';
	$out .= '<div class="sst-pkg-card__media">';
	if ($thumb) {
		$out .= '<a class="sst-pkg-card__thumb-link" href="' . esc_url(get_permalink()) . '">' . $thumb . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		$out .= '<a class="sst-pkg-card__thumb-link sst-pkg-card__thumb-link--empty" href="' . esc_url(get_permalink()) . '"><span class="sst-pkg-card__placeholder">' . esc_html__('Tour', 'sst-pro-travel') . '</span></a>';
	}
	$out .= '</div>';
	$out .= '<div class="sst-pkg-card__body">';
	$out .= '<h4 class="sst-pkg-card__title"><a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></h4>';
	if ($meta_line !== '') {
		$out .= '<p class="sst-pkg-card__meta">' . esc_html($meta_line) . '</p>';
	}
	$out .= '<p class="sst-pkg-card__excerpt">' . esc_html(get_the_excerpt()) . '</p>';
	$out .= '<p class="sst-pkg-card__price"><strong>' . esc_html__('From', 'sst-pro-travel') . ' ' . esc_html($price ? $price : __('Contact us', 'sst-pro-travel')) . '</strong></p>';
	$out .= '<div class="sst-pkg-card__actions">';
	$out .= '<a class="sst-btn sst-btn-outline sst-pkg-card__btn sst-pkg-card__btn--explore" href="' . esc_url(get_permalink()) . '">' . esc_html__('Explore', 'sst-pro-travel') . '</a>';
	if ($cta_href !== '') {
		$target_rel = '';
		if (preg_match('#^https?://#', $cta_href)) {
			$target_rel = ' target="_blank" rel="noopener noreferrer"';
		}
		$out .= '<a class="sst-btn sst-pkg-card__btn sst-pkg-card__btn--cta" href="' . esc_url($cta_href) . '"' . $target_rel . '>' . esc_html($cta_lbl) . '</a>';
	}
	$out .= '</div>';
	$out .= '</div></article>';

	return $out;
}

/**
 * Parsed ticker lines (sanitized HTML fragments).
 *
 * @return string[]
 */
function sst_get_offer_ticker_lines_clean()
{
	$raw = (string) get_theme_mod('sst_ticker_lines', '');
	$lines = preg_split('/\r\n|\r|\n/', $raw);
	$out   = array();
	foreach ($lines as $line) {
		$line = trim($line);
		if ($line === '') {
			continue;
		}
		$out[] = wp_kses($line, sst_ticker_allowed_html());
	}

	return $out;
}

/**
 * Whether the offer ticker should render.
 *
 * @return bool
 */
function sst_offer_ticker_is_visible()
{
	return (bool) get_theme_mod('sst_ticker_enabled') && ! empty(sst_get_offer_ticker_lines_clean());
}

/**
 * Full HTML for the top offer ticker (empty string if off / no lines).
 *
 * @return string
 */
function sst_get_offer_ticker_markup()
{
	if (! sst_offer_ticker_is_visible()) {
		return '';
	}

	$lines = sst_get_offer_ticker_lines_clean();
	$parts = array();
	foreach ($lines as $line) {
		$parts[] = '<span class="sst-offer-ticker__line">' . $line . '</span>';
	}
	$segment = implode('<span class="sst-offer-ticker__sep" aria-hidden="true"> • </span>', $parts);

	$bg  = get_theme_mod('sst_ticker_bg', '#0f172a');
	$fg  = get_theme_mod('sst_ticker_text_color', '#f8fafc');
	$ac  = get_theme_mod('sst_ticker_accent_color', '#fbbf24');
	$dur = absint(get_theme_mod('sst_ticker_duration', 45));
	if ($dur < 10 || $dur > 120) {
		$dur = 45;
	}

	$style = sprintf(
		'--sst-ticker-bg:%s;--sst-ticker-fg:%s;--sst-ticker-accent:%s;--sst-ticker-duration:%ds;',
		esc_attr($bg),
		esc_attr($fg),
		esc_attr($ac),
		$dur
	);

	$label = esc_attr__('Offers and promotions', 'sst-pro-travel');

	$html  = '<div class="sst-offer-ticker" style="' . esc_attr($style) . '" role="region" aria-label="' . $label . '">';
	$html .= '<div class="sst-offer-ticker__viewport">';
	$html .= '<div class="sst-offer-ticker__rail">';
	$html .= '<div class="sst-offer-ticker__segment">' . $segment . '</div>';
	$html .= '<div class="sst-offer-ticker__segment sst-offer-ticker__segment--clone" aria-hidden="true">' . $segment . '</div>';
	$html .= '</div></div></div>';

	return $html;
}

