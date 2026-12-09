<?php
/**
 * Meta boxes for courses and CA services.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta (sanitized on save via boxes).
 */
function bkc_tally_register_post_meta() {
	$keys = array( '_bkc_duration', '_bkc_price', '_bkc_phone', '_bkc_whatsapp', '_bkc_short_desc' );
	foreach ( $keys as $k ) {
		register_post_meta(
			'bkc_course',
			$k,
			array(
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'string',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
		register_post_meta(
			'bkc_service',
			$k,
			array(
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'string',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'bkc_tally_register_post_meta' );

/**
 * Course meta box.
 */
function bkc_tally_course_meta_box() {
	add_meta_box(
		'bkc_course_details',
		esc_html__( 'Course details', 'bkc-tally' ),
		'bkc_tally_render_course_meta_box',
		'bkc_course',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'bkc_tally_course_meta_box' );

/**
 * Service meta box.
 */
function bkc_tally_service_meta_box() {
	add_meta_box(
		'bkc_service_details',
		esc_html__( 'CA service details', 'bkc-tally' ),
		'bkc_tally_render_service_meta_box',
		'bkc_service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'bkc_tally_service_meta_box' );

/**
 * @param WP_Post $post Post.
 */
function bkc_tally_render_course_meta_box( $post ) {
	wp_nonce_field( 'bkc_tally_save_meta', 'bkc_tally_meta_nonce' );
	$duration = get_post_meta( $post->ID, '_bkc_duration', true );
	$price    = get_post_meta( $post->ID, '_bkc_price', true );
	$phone    = get_post_meta( $post->ID, '_bkc_phone', true );
	$wa       = get_post_meta( $post->ID, '_bkc_whatsapp', true );
	$short    = get_post_meta( $post->ID, '_bkc_short_desc', true );
	?>
	<p><label for="bkc_duration"><strong><?php esc_html_e( 'Duration', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_duration" name="bkc_duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="<?php esc_attr_e( 'e.g. 3 months, 40 hours', 'bkc-tally' ); ?>" /></p>
	<p><label for="bkc_price"><strong><?php esc_html_e( 'Pricing', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_price" name="bkc_price" value="<?php echo esc_attr( $price ); ?>" placeholder="<?php esc_attr_e( 'e.g. ₹5,000 or On request', 'bkc-tally' ); ?>" /></p>
	<p><label for="bkc_short_desc"><strong><?php esc_html_e( 'Short summary (card)', 'bkc-tally' ); ?></strong></label><br />
	<textarea class="widefat" rows="3" id="bkc_short_desc" name="bkc_short_desc"><?php echo esc_textarea( $short ); ?></textarea></p>
	<p><label for="bkc_phone"><strong><?php esc_html_e( 'Call number (override)', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_phone" name="bkc_phone" value="<?php echo esc_attr( $phone ); ?>" placeholder="<?php esc_attr_e( 'Leave empty to use Customizer default', 'bkc-tally' ); ?>" /></p>
	<p><label for="bkc_whatsapp"><strong><?php esc_html_e( 'WhatsApp (digits, override)', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_whatsapp" name="bkc_whatsapp" value="<?php echo esc_attr( $wa ); ?>" placeholder="<?php esc_attr_e( 'e.g. 919876543210', 'bkc-tally' ); ?>" /></p>
	<?php
}

/**
 * @param WP_Post $post Post.
 */
function bkc_tally_render_service_meta_box( $post ) {
	wp_nonce_field( 'bkc_tally_save_meta', 'bkc_tally_meta_nonce' );
	$duration = get_post_meta( $post->ID, '_bkc_duration', true );
	$price    = get_post_meta( $post->ID, '_bkc_price', true );
	$phone    = get_post_meta( $post->ID, '_bkc_phone', true );
	$wa       = get_post_meta( $post->ID, '_bkc_whatsapp', true );
	$short    = get_post_meta( $post->ID, '_bkc_short_desc', true );
	?>
	<p><label for="bkc_duration"><strong><?php esc_html_e( 'Typical timeline / scope', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_duration" name="bkc_duration" value="<?php echo esc_attr( $duration ); ?>" placeholder="<?php esc_attr_e( 'e.g. 5–7 working days', 'bkc-tally' ); ?>" /></p>
	<p><label for="bkc_price"><strong><?php esc_html_e( 'Fee / pricing note', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_price" name="bkc_price" value="<?php echo esc_attr( $price ); ?>" placeholder="<?php esc_attr_e( 'e.g. From ₹2,500', 'bkc-tally' ); ?>" /></p>
	<p><label for="bkc_short_desc"><strong><?php esc_html_e( 'Short summary (card)', 'bkc-tally' ); ?></strong></label><br />
	<textarea class="widefat" rows="3" id="bkc_short_desc" name="bkc_short_desc"><?php echo esc_textarea( $short ); ?></textarea></p>
	<p><label for="bkc_phone"><strong><?php esc_html_e( 'Call number (override)', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_phone" name="bkc_phone" value="<?php echo esc_attr( $phone ); ?>" /></p>
	<p><label for="bkc_whatsapp"><strong><?php esc_html_e( 'WhatsApp (digits, override)', 'bkc-tally' ); ?></strong></label><br />
	<input type="text" class="widefat" id="bkc_whatsapp" name="bkc_whatsapp" value="<?php echo esc_attr( $wa ); ?>" /></p>
	<?php
}

/**
 * Save meta.
 *
 * @param int $post_id Post ID.
 */
function bkc_tally_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['bkc_tally_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bkc_tally_meta_nonce'] ) ), 'bkc_tally_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$type = get_post_type( $post_id );
	if ( ! in_array( $type, array( 'bkc_course', 'bkc_service' ), true ) ) {
		return;
	}

	$fields = array(
		'bkc_duration'   => '_bkc_duration',
		'bkc_price'      => '_bkc_price',
		'bkc_phone'      => '_bkc_phone',
		'bkc_whatsapp'   => '_bkc_whatsapp',
		'bkc_short_desc' => '_bkc_short_desc',
	);

	foreach ( $fields as $post_key => $meta_key ) {
		if ( ! isset( $_POST[ $post_key ] ) ) {
			continue;
		}
		$val = wp_unslash( $_POST[ $post_key ] );
		if ( 'bkc_whatsapp' === $post_key ) {
			$val = preg_replace( '/\D+/', '', $val );
			update_post_meta( $post_id, $meta_key, sanitize_text_field( $val ) );
			continue;
		}
		if ( 'bkc_short_desc' === $post_key ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( $val ) );
			continue;
		}
		update_post_meta( $post_id, $meta_key, sanitize_text_field( $val ) );
	}
}
add_action( 'save_post', 'bkc_tally_save_meta_boxes' );
