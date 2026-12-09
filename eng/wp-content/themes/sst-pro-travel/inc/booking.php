<?php
/**
 * Booking form handling and enquiry admin entries.
 *
 * @package SST_Pro_Travel
 */

if (! defined('ABSPATH')) {
	exit;
}

function sst_register_booking_enquiry_post_type()
{
	register_post_type(
		'sst_booking_enquiry',
		array(
			'labels' => array(
				'name'          => __('Booking Enquiries', 'sst-pro-travel'),
				'singular_name' => __('Booking Enquiry', 'sst-pro-travel'),
			),
			'public'      => false,
			'show_ui'     => true,
			'menu_icon'   => 'dashicons-email-alt2',
			'supports'    => array('title'),
			'show_in_rest' => false,
		)
	);
}
add_action('init', 'sst_register_booking_enquiry_post_type');

function sst_handle_booking_form()
{
	if (! isset($_POST['sst_booking_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sst_booking_nonce'])), 'sst_submit_booking')) {
		wp_safe_redirect(home_url('/'));
		exit;
	}

	$name    = isset($_POST['sst_name']) ? sanitize_text_field(wp_unslash($_POST['sst_name'])) : '';
	$email   = isset($_POST['sst_email']) ? sanitize_email(wp_unslash($_POST['sst_email'])) : '';
	$phone   = isset($_POST['sst_phone']) ? sanitize_text_field(wp_unslash($_POST['sst_phone'])) : '';
	$date    = isset($_POST['sst_travel_date']) ? sanitize_text_field(wp_unslash($_POST['sst_travel_date'])) : '';
	$guests  = isset($_POST['sst_guests']) ? sanitize_text_field(wp_unslash($_POST['sst_guests'])) : '';
	$message = isset($_POST['sst_message']) ? sanitize_textarea_field(wp_unslash($_POST['sst_message'])) : '';
	$tour_id = isset($_POST['sst_tour_id']) ? absint($_POST['sst_tour_id']) : 0;

	$tour_title = $tour_id ? get_the_title($tour_id) : __('Tour Package', 'sst-pro-travel');
	if ($name === '' || $phone === '' || $email === '') {
		$back_url = $tour_id ? get_permalink($tour_id) : home_url('/');
		wp_safe_redirect(add_query_arg('sst_booking_status', 'invalid', $back_url));
		exit;
	}

	$enquiry_id = wp_insert_post(
		array(
			'post_type'   => 'sst_booking_enquiry',
			'post_status' => 'publish',
			'post_title'  => ($name ?: __('Guest', 'sst-pro-travel')) . ' - ' . $tour_title,
		)
	);

	if ($enquiry_id && ! is_wp_error($enquiry_id)) {
		update_post_meta($enquiry_id, 'sst_name', $name);
		update_post_meta($enquiry_id, 'sst_email', $email);
		update_post_meta($enquiry_id, 'sst_phone', $phone);
		update_post_meta($enquiry_id, 'sst_travel_date', $date);
		update_post_meta($enquiry_id, 'sst_guests', $guests);
		update_post_meta($enquiry_id, 'sst_message', $message);
		update_post_meta($enquiry_id, 'sst_tour_id', $tour_id);
	}

	$wa_number = preg_replace('/[^0-9]/', '', (string) get_theme_mod('sst_whatsapp_number', '919000000000'));
	$wa_text = "New Booking Enquiry\n"
		. "Tour: {$tour_title}\n"
		. "Name: {$name}\n"
		. "Phone: {$phone}\n"
		. "Email: {$email}\n"
		. "Travel Date: {$date}\n"
		. "Guests: {$guests}\n"
		. "Message: {$message}";

	$redirect = 'https://wa.me/' . $wa_number . '?text=' . rawurlencode($wa_text);
	$thank_you_page = trim((string) get_theme_mod('sst_thank_you_page_url', ''));
	if ($thank_you_page !== '') {
		$redirect = add_query_arg(
			array(
				'sst_booking_status' => 'success',
				'sst_tour'           => rawurlencode($tour_title),
			),
			$thank_you_page
		);
	}
	wp_safe_redirect($redirect);
	exit;
}
add_action('admin_post_nopriv_sst_submit_booking', 'sst_handle_booking_form');
add_action('admin_post_sst_submit_booking', 'sst_handle_booking_form');

