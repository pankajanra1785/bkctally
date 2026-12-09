<?php
/**
 * Tour package post type and meta.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_register_tour_package_post_type()
{
	register_post_type(
		'tour_package',
		array(
			'labels' => array(
				'name'          => __('Tour Packages', 'sst-pro-travel'),
				'singular_name' => __('Tour Package', 'sst-pro-travel'),
			),
			'public'       => true,
			'menu_icon'    => 'dashicons-palmtree',
			'has_archive'  => true,
			'rewrite'      => array('slug' => 'tour-packages'),
			'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'tour_category',
		'tour_package',
		array(
			'labels'       => array(
				'name'          => __('Tour Categories', 'sst-pro-travel'),
				'singular_name' => __('Tour Category', 'sst-pro-travel'),
			),
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array('slug' => 'tour-category'),
		)
	);

	register_taxonomy(
		'tour_destination',
		'tour_package',
		array(
			'labels'       => array(
				'name'          => __('Tour Destinations', 'sst-pro-travel'),
				'singular_name' => __('Tour Destination', 'sst-pro-travel'),
			),
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array('slug' => 'tour-destination'),
		)
	);
}
add_action('init', 'sst_register_tour_package_post_type');

/**
 * Keep legacy Location field in sync with the primary destination term (first checked).
 *
 * @param int $post_id Post ID.
 */
function sst_sync_location_from_destination($post_id)
{
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (get_post_type($post_id) !== 'tour_package') {
		return;
	}
	if (! current_user_can('edit_post', $post_id)) {
		return;
	}
	$terms = wp_get_post_terms($post_id, 'tour_destination');
	if (is_wp_error($terms) || empty($terms)) {
		return;
	}
	update_post_meta($post_id, 'sst_location', $terms[0]->name);
}
add_action('save_post_tour_package', 'sst_sync_location_from_destination', 30);

function sst_add_tour_package_meta_box()
{
	add_meta_box(
		'sst_tour_details',
		__('Tour Package Details', 'sst-pro-travel'),
		'sst_tour_package_meta_box_html',
		'tour_package',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'sst_add_tour_package_meta_box');

function sst_enqueue_tour_admin_media($hook)
{
	if (! in_array($hook, array('post.php', 'post-new.php'), true)) {
		return;
	}
	$screen = get_current_screen();
	if (! $screen || $screen->post_type !== 'tour_package') {
		return;
	}
	wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'sst_enqueue_tour_admin_media');

function sst_tour_package_meta_box_html($post)
{
	wp_nonce_field('sst_save_tour_meta', 'sst_tour_meta_nonce');
	$fields = sst_get_tour_fields_with_values($post->ID);
	$gallery_raw = (string) $fields['sst_gallery'];
	$gallery_parts = preg_split('/[\n,]+/', $gallery_raw);
	$gallery_parts = array_values(array_filter(array_map('trim', (array) $gallery_parts)));
	$itinerary_days = get_post_meta($post->ID, 'sst_itinerary_days', true);
	if (! is_array($itinerary_days)) {
		$itinerary_days = array();
	}
	?>
	<p><label><strong><?php esc_html_e('Starting Price', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_price" value="<?php echo esc_attr($fields['sst_price']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Duration', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_duration" value="<?php echo esc_attr($fields['sst_duration']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Location', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_location" value="<?php echo esc_attr($fields['sst_location']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Overview', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_overview" class="widefat" rows="4"><?php echo esc_textarea($fields['sst_overview']); ?></textarea></p>
	<div class="sst-admin-itinerary">
		<label><strong><?php esc_html_e('Day by Day Itinerary (Structured)', 'sst-pro-travel'); ?></strong></label>
		<p><?php esc_html_e('Use Add Day button. Each day has title and detailed description.', 'sst-pro-travel'); ?></p>
		<div id="sst-itinerary-repeater">
			<?php if (! empty($itinerary_days)) : ?>
				<?php foreach ($itinerary_days as $index => $day) : ?>
					<div class="sst-itinerary-row">
						<p><strong><?php echo esc_html(sprintf(__('Day %d', 'sst-pro-travel'), $index + 1)); ?></strong></p>
						<input type="text" name="sst_itinerary_day_title[]" class="widefat" placeholder="<?php esc_attr_e('Title (e.g. Mumbai / Pune - Shirdi)', 'sst-pro-travel'); ?>" value="<?php echo esc_attr($day['title'] ?? ''); ?>">
						<textarea name="sst_itinerary_day_content[]" class="widefat" rows="4" placeholder="<?php esc_attr_e('Details for this day', 'sst-pro-travel'); ?>"><?php echo esc_textarea($day['content'] ?? ''); ?></textarea>
						<button type="button" class="button sst-remove-day"><?php esc_html_e('Remove Day', 'sst-pro-travel'); ?></button>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<p><button type="button" class="button button-primary" id="sst-add-day"><?php esc_html_e('Add Day', 'sst-pro-travel'); ?></button></p>
	</div>

	<p><label><strong><?php esc_html_e('Legacy Itinerary Text (optional fallback)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_itinerary" class="widefat" rows="6"><?php echo esc_textarea($fields['sst_itinerary']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Inclusions (One item per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_inclusions" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_inclusions']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Exclusions (One item per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_exclusions" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_exclusions']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Booking URL', 'sst-pro-travel'); ?></strong></label><br>
		<input type="url" name="sst_booking_url" value="<?php echo esc_attr($fields['sst_booking_url']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Max Guests', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_max_guests" value="<?php echo esc_attr($fields['sst_max_guests']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Min Age', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_min_age" value="<?php echo esc_attr($fields['sst_min_age']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Languages Support', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_languages" value="<?php echo esc_attr($fields['sst_languages']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Tour Highlights (One item per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_highlights" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_highlights']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Tour Amenities (One item per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_amenities" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_amenities']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Accommodation Table (use: City|Hotel|Nights per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_accommodations" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_accommodations']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Payment Policy (use: Sector|Schedule|Policy per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_payment_policy" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_payment_policy']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Cancellation Policy (use: Days|Charges per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_cancellation_policy" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_cancellation_policy']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Remarks (One item per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_remarks" class="widefat" rows="5"><?php echo esc_textarea($fields['sst_remarks']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('FAQ (use: Question|Answer per line)', 'sst-pro-travel'); ?></strong></label><br>
		<textarea name="sst_faq" class="widefat" rows="6"><?php echo esc_textarea($fields['sst_faq']); ?></textarea></p>
	<p><label><strong><?php esc_html_e('Enquiry Form Shortcode', 'sst-pro-travel'); ?></strong></label><br>
		<input type="text" name="sst_enquiry_form_shortcode" value="<?php echo esc_attr($fields['sst_enquiry_form_shortcode']); ?>" class="widefat"></p>
	<p><label><strong><?php esc_html_e('Brochure PDF URL', 'sst-pro-travel'); ?></strong></label><br>
		<input type="url" name="sst_pdf_url" value="<?php echo esc_attr($fields['sst_pdf_url']); ?>" class="widefat"></p>
	<div class="sst-admin-gallery">
		<label><strong><?php esc_html_e('Tour Gallery Images', 'sst-pro-travel'); ?></strong></label>
		<p><?php esc_html_e('Click Upload Images and select multiple images from media library.', 'sst-pro-travel'); ?></p>
		<input type="hidden" name="sst_gallery" id="sst-gallery-input" value="<?php echo esc_attr($gallery_raw); ?>">
		<p>
			<button type="button" class="button button-secondary" id="sst-upload-gallery"><?php esc_html_e('Upload Images', 'sst-pro-travel'); ?></button>
			<button type="button" class="button" id="sst-clear-gallery"><?php esc_html_e('Clear Gallery', 'sst-pro-travel'); ?></button>
		</p>
		<div id="sst-gallery-preview" class="sst-gallery-preview">
			<?php foreach ($gallery_parts as $part) : ?>
				<?php
				$image_src = '';
				if (ctype_digit($part)) {
					$image_src = wp_get_attachment_image_url((int) $part, 'thumbnail');
				} else {
					$image_src = esc_url($part);
				}
				if (! $image_src) {
					continue;
				}
				?>
				<img src="<?php echo esc_url($image_src); ?>" alt="">
			<?php endforeach; ?>
		</div>
	</div>
	<style>
		.sst-admin-itinerary { background:#f8fafc;border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:14px; }
		.sst-itinerary-row { background:#fff;border:1px solid #dbe4ef;border-radius:8px;padding:10px;margin-bottom:10px; }
		.sst-itinerary-row .widefat { margin-bottom:8px; }
		.sst-admin-gallery { background:#f8fafc;border:1px solid #e2e8f0;padding:12px;border-radius:8px;margin-bottom:14px; }
		.sst-gallery-preview { display:flex;gap:8px;flex-wrap:wrap; }
		.sst-gallery-preview img { width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #dbe4ef; }
	</style>
	<script>
		(function() {
			var wrap = document.getElementById('sst-itinerary-repeater');
			var addBtn = document.getElementById('sst-add-day');
			if (!wrap || !addBtn) return;

			function refreshDayLabels() {
				var rows = wrap.querySelectorAll('.sst-itinerary-row');
				rows.forEach(function(row, i) {
					var label = row.querySelector('p strong');
					if (label) label.textContent = 'Day ' + (i + 1);
				});
			}

			function createRow() {
				var row = document.createElement('div');
				row.className = 'sst-itinerary-row';
				row.innerHTML =
					'<p><strong>Day</strong></p>' +
					'<input type="text" name="sst_itinerary_day_title[]" class="widefat" placeholder="Title (e.g. Mumbai / Pune - Shirdi)">' +
					'<textarea name="sst_itinerary_day_content[]" class="widefat" rows="4" placeholder="Details for this day"></textarea>' +
					'<button type="button" class="button sst-remove-day">Remove Day</button>';
				return row;
			}

			addBtn.addEventListener('click', function() {
				wrap.appendChild(createRow());
				refreshDayLabels();
			});

			wrap.addEventListener('click', function(e) {
				if (e.target.classList.contains('sst-remove-day')) {
					e.target.closest('.sst-itinerary-row').remove();
					refreshDayLabels();
				}
			});

			refreshDayLabels();

			var galleryInput = document.getElementById('sst-gallery-input');
			var galleryPreview = document.getElementById('sst-gallery-preview');
			var uploadBtn = document.getElementById('sst-upload-gallery');
			var clearBtn = document.getElementById('sst-clear-gallery');
			var mediaFrame;

			function renderGalleryPreview(urls) {
				galleryPreview.innerHTML = '';
				urls.forEach(function(url) {
					if (!url) return;
					var img = document.createElement('img');
					img.src = url;
					galleryPreview.appendChild(img);
				});
			}

			if (uploadBtn && galleryInput && galleryPreview) {
				uploadBtn.addEventListener('click', function(e) {
					e.preventDefault();
					if (mediaFrame) {
						mediaFrame.open();
						return;
					}
					mediaFrame = wp.media({
						title: 'Select Tour Gallery Images',
						button: { text: 'Use Images' },
						multiple: true
					});
					mediaFrame.on('select', function() {
						var selection = mediaFrame.state().get('selection').toJSON();
						var ids = [];
						var urls = [];
						selection.forEach(function(item) {
							ids.push(item.id);
							urls.push(item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url);
						});
						galleryInput.value = ids.join(',');
						renderGalleryPreview(urls);
					});
					mediaFrame.open();
				});
			}

			if (clearBtn && galleryInput && galleryPreview) {
				clearBtn.addEventListener('click', function() {
					galleryInput.value = '';
					galleryPreview.innerHTML = '';
				});
			}
		})();
	</script>
	<?php
}

function sst_get_tour_fields_with_values($post_id)
{
	$keys = array(
		'sst_price',
		'sst_duration',
		'sst_location',
		'sst_overview',
		'sst_itinerary',
		'sst_inclusions',
		'sst_exclusions',
		'sst_booking_url',
		'sst_max_guests',
		'sst_min_age',
		'sst_languages',
		'sst_highlights',
		'sst_amenities',
		'sst_accommodations',
		'sst_payment_policy',
		'sst_cancellation_policy',
		'sst_remarks',
		'sst_faq',
		'sst_enquiry_form_shortcode',
		'sst_pdf_url',
		'sst_gallery',
	);

	$data = array();
	foreach ($keys as $key) {
		$data[$key] = get_post_meta($post_id, $key, true);
	}

	return $data;
}

function sst_save_tour_package_meta($post_id)
{
	if (! isset($_POST['sst_tour_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sst_tour_meta_nonce'])), 'sst_save_tour_meta')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (! current_user_can('edit_post', $post_id)) {
		return;
	}

	$map = array(
		'sst_price'       => 'sanitize_text_field',
		'sst_duration'    => 'sanitize_text_field',
		'sst_location'    => 'sanitize_text_field',
		'sst_overview'    => 'sanitize_textarea_field',
		'sst_itinerary'   => 'sanitize_textarea_field',
		'sst_inclusions'  => 'sanitize_textarea_field',
		'sst_exclusions'  => 'sanitize_textarea_field',
		'sst_booking_url' => 'esc_url_raw',
		'sst_max_guests'  => 'sanitize_text_field',
		'sst_min_age'     => 'sanitize_text_field',
		'sst_languages'   => 'sanitize_text_field',
		'sst_highlights'  => 'sanitize_textarea_field',
		'sst_amenities'   => 'sanitize_textarea_field',
		'sst_accommodations' => 'sanitize_textarea_field',
		'sst_payment_policy' => 'sanitize_textarea_field',
		'sst_cancellation_policy' => 'sanitize_textarea_field',
		'sst_remarks' => 'sanitize_textarea_field',
		'sst_faq' => 'sanitize_textarea_field',
		'sst_enquiry_form_shortcode' => 'sanitize_text_field',
		'sst_pdf_url' => 'esc_url_raw',
		'sst_gallery' => 'sanitize_textarea_field',
	);

	foreach ($map as $field => $sanitize_func) {
		if (isset($_POST[$field])) {
			$value = wp_unslash($_POST[$field]);
			update_post_meta($post_id, $field, call_user_func($sanitize_func, $value));
		}
	}

	$day_titles   = isset($_POST['sst_itinerary_day_title']) ? (array) wp_unslash($_POST['sst_itinerary_day_title']) : array();
	$day_contents = isset($_POST['sst_itinerary_day_content']) ? (array) wp_unslash($_POST['sst_itinerary_day_content']) : array();
	$days = array();
	$total = max(count($day_titles), count($day_contents));
	for ($i = 0; $i < $total; $i++) {
		$title = isset($day_titles[$i]) ? sanitize_text_field($day_titles[$i]) : '';
		$content = isset($day_contents[$i]) ? sanitize_textarea_field($day_contents[$i]) : '';
		if ($title === '' && $content === '') {
			continue;
		}
		$days[] = array(
			'title'   => $title,
			'content' => $content,
		);
	}
	update_post_meta($post_id, 'sst_itinerary_days', $days);
}
add_action('save_post_tour_package', 'sst_save_tour_package_meta');

