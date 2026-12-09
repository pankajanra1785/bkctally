<?php
/**
 * Tour category & destination term images (taxonomy term meta).
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_register_tour_term_meta()
{
	$taxes = array('tour_category', 'tour_destination');
	foreach ($taxes as $tax) {
		register_term_meta(
			$tax,
			'sst_term_image_id',
			array(
				'type'         => 'integer',
				'single'       => true,
				'show_in_rest' => true,
				'auth_callback' => function () {
					return current_user_can('manage_categories');
				},
			)
		);
	}
}
add_action('init', 'sst_register_tour_term_meta');

/**
 * @param int    $term_id Term ID.
 * @param string $taxonomy Taxonomy slug.
 * @param string $size Image size.
 * @param string $img_class Class on the img element.
 * @return string HTML img tag or empty string.
 */
function sst_get_term_image_tag($term_id, $taxonomy, $size = 'medium_large', $img_class = 'sst-term-card__img')
{
	$id = (int) get_term_meta($term_id, 'sst_term_image_id', true);
	if ($id < 1) {
		return '';
	}
	$term = get_term($term_id, $taxonomy);
	$alt  = ($term && ! is_wp_error($term)) ? $term->name : '';
	$img  = wp_get_attachment_image($id, $size, false, array('class' => $img_class, 'alt' => $alt));
	return $img ? $img : '';
}

function sst_enqueue_term_media($hook)
{
	if ($hook !== 'edit-tags.php' && $hook !== 'term.php') {
		return;
	}
	$tax = isset($_GET['taxonomy']) ? sanitize_key(wp_unslash($_GET['taxonomy'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if (! in_array($tax, array('tour_category', 'tour_destination'), true)) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'sst-term-image',
		SST_THEME_URI . '/assets/js/admin-term-image.js',
		array('jquery'),
		SST_THEME_VERSION,
		true
	);
}
add_action('admin_enqueue_scripts', 'sst_enqueue_term_media');

function sst_tour_term_add_image_field($taxonomy)
{
	wp_nonce_field('sst_save_term_image', 'sst_term_image_nonce');
	?>
	<div class="form-field term-image-wrap">
		<label for="sst_term_image_id"><?php esc_html_e('Card image', 'sst-pro-travel'); ?></label>
		<input type="hidden" name="sst_term_image_id" id="sst_term_image_id" value="">
		<div id="sst-term-image-preview" style="margin:8px 0;"></div>
		<button type="button" class="button sst-term-upload-img"><?php esc_html_e('Select image', 'sst-pro-travel'); ?></button>
		<button type="button" class="button sst-term-remove-img" style="display:none;"><?php esc_html_e('Remove', 'sst-pro-travel'); ?></button>
		<p class="description"><?php esc_html_e('Shown on category/destination cards on the site.', 'sst-pro-travel'); ?></p>
	</div>
	<?php
}

function sst_tour_term_edit_image_field($term, $taxonomy)
{
	wp_nonce_field('sst_save_term_image', 'sst_term_image_nonce');
	$image_id = (int) get_term_meta($term->term_id, 'sst_term_image_id', true);
	$preview    = '';
	if ($image_id) {
		$preview = wp_get_attachment_image($image_id, 'thumbnail');
	}
	?>
	<tr class="form-field term-image-wrap">
		<th scope="row"><label for="sst_term_image_id"><?php esc_html_e('Card image', 'sst-pro-travel'); ?></label></th>
		<td>
			<input type="hidden" name="sst_term_image_id" id="sst_term_image_id" value="<?php echo esc_attr((string) $image_id); ?>">
			<div id="sst-term-image-preview" style="margin-bottom:8px;"><?php echo $preview ? wp_kses_post($preview) : ''; ?></div>
			<button type="button" class="button sst-term-upload-img"><?php esc_html_e('Select image', 'sst-pro-travel'); ?></button>
			<button type="button" class="button sst-term-remove-img" <?php echo $image_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e('Remove', 'sst-pro-travel'); ?></button>
			<p class="description"><?php esc_html_e('Shown on category/destination cards on the site.', 'sst-pro-travel'); ?></p>
		</td>
	</tr>
	<?php
}

foreach (array('tour_category', 'tour_destination') as $sst_tax) {
	add_action("{$sst_tax}_add_form_fields", 'sst_tour_term_add_image_field', 10, 1);
	add_action("{$sst_tax}_edit_form_fields", 'sst_tour_term_edit_image_field', 10, 2);
	add_action("created_{$sst_tax}", 'sst_save_tour_term_image_meta');
	add_action("edited_{$sst_tax}", 'sst_save_tour_term_image_meta');
}

function sst_save_tour_term_image_meta($term_id)
{
	if (! isset($_POST['sst_term_image_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sst_term_image_nonce'])), 'sst_save_term_image')) {
		return;
	}
	if (! current_user_can('manage_categories')) {
		return;
	}
	$id = isset($_POST['sst_term_image_id']) ? absint($_POST['sst_term_image_id']) : 0;
	if ($id > 0) {
		update_term_meta($term_id, 'sst_term_image_id', $id);
	} else {
		delete_term_meta($term_id, 'sst_term_image_id');
	}
}
