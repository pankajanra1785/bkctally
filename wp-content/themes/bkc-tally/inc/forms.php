<?php
/**
 * Quick inquiry form handling (admin-post).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle inquiry POST.
 */
function bkc_tally_handle_inquiry() {
	if ( ! isset( $_POST['bkc_inquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bkc_inquiry_nonce'] ) ), 'bkc_inquiry' ) ) {
		wp_safe_redirect( add_query_arg( 'bkc_inquiry', 'invalid', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}

	$name    = isset( $_POST['bkc_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bkc_name'] ) ) : '';
	$email   = isset( $_POST['bkc_email'] ) ? sanitize_email( wp_unslash( $_POST['bkc_email'] ) ) : '';
	$phone   = isset( $_POST['bkc_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['bkc_phone'] ) ) : '';
	$message = isset( $_POST['bkc_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bkc_message'] ) ) : '';
	$ctx     = isset( $_POST['bkc_context'] ) ? sanitize_text_field( wp_unslash( $_POST['bkc_context'] ) ) : 'general';
	$pid     = isset( $_POST['bkc_post_id'] ) ? absint( $_POST['bkc_post_id'] ) : 0;

	if ( '' === $name || '' === $phone ) {
		wp_safe_redirect( add_query_arg( 'bkc_inquiry', 'missing', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}

	$to      = bkc_tally_get_inquiry_email();
	$subject = sprintf( '[%s] Quick inquiry — %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $ctx );
	$body    = sprintf(
			"Name: %s\nEmail: %s\nPhone: %s\nContext: %s\nPost ID: %d\n\nMessage:\n%s\n",
			$name,
			$email,
			$phone,
			$ctx,
			$pid,
			$message
	);
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $email && is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $email;
	}

	$do_mail = ! function_exists( 'bkc_tally_inquiry_send_email_enabled' ) || bkc_tally_inquiry_send_email_enabled();
	$do_log  = ! function_exists( 'bkc_tally_inquiry_save_log_enabled' ) || bkc_tally_inquiry_save_log_enabled();

	if ( ! $do_mail && ! $do_log && function_exists( 'bkc_tally_append_inquiry_log' ) ) {
		$do_log = true;
	}

	if ( $do_mail ) {
		wp_mail( $to, $subject, $body, $headers );
	}

	if ( $do_log && function_exists( 'bkc_tally_append_inquiry_log' ) ) {
		bkc_tally_append_inquiry_log( $name, $phone, $email, $message, $ctx );
	}

	$redirect = isset( $_POST['bkc_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['bkc_redirect'] ) ) : '';
	if ( ! $redirect ) {
		$redirect = wp_get_referer() ?: home_url( '/' );
	}
	wp_safe_redirect( add_query_arg( 'bkc_inquiry', 'thanks', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_bkc_inquiry_submit', 'bkc_tally_handle_inquiry' );
add_action( 'admin_post_bkc_inquiry_submit', 'bkc_tally_handle_inquiry' );
