<?php
/**
 * Helpers: contact, YouTube ID, inquiry context.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return string
 */
function bkc_tally_get_phone() {
	return (string) get_theme_mod( 'bkc_phone', '' );
}

/**
 * Digits only, with country code (e.g. 9198xxxxxxx).
 *
 * @return string
 */
function bkc_tally_get_whatsapp() {
	return preg_replace( '/\D+/', '', (string) get_theme_mod( 'bkc_whatsapp', '' ) );
}

/**
 * @return string
 */
function bkc_tally_get_inquiry_email() {
	$e = get_theme_mod( 'bkc_inquiry_email', '' );
	return $e ? $e : get_option( 'admin_email' );
}

/**
 * Theme mod as boolean (Customizer checkboxes may store 0/1).
 *
 * @param string $mod_key Setting id.
 * @param bool   $default Default if unset.
 * @return bool
 */
function bkc_tally_inquiry_theme_mod_bool( $mod_key, $default = true ) {
	$v = get_theme_mod( $mod_key, $default );
	return filter_var( $v, FILTER_VALIDATE_BOOLEAN );
}

/**
 * Open WhatsApp in visitor’s browser after submit (global; per-form override in template args).
 *
 * @return bool
 */
function bkc_tally_inquiry_open_whatsapp_enabled() {
	return (bool) apply_filters( 'bkc_tally_inquiry_open_whatsapp', bkc_tally_inquiry_theme_mod_bool( 'bkc_inquiry_open_whatsapp', true ) );
}

/**
 * Send enquiry notification email.
 *
 * @return bool
 */
function bkc_tally_inquiry_send_email_enabled() {
	return (bool) apply_filters( 'bkc_tally_inquiry_send_email', bkc_tally_inquiry_theme_mod_bool( 'bkc_inquiry_notify_email', true ) );
}

/**
 * Store enquiry in Tools → BKC enquiries.
 *
 * @return bool
 */
function bkc_tally_inquiry_save_log_enabled() {
	return (bool) apply_filters( 'bkc_tally_inquiry_save_log', bkc_tally_inquiry_theme_mod_bool( 'bkc_inquiry_save_log', true ) );
}

/**
 * Extract YouTube video ID from URL or raw ID.
 *
 * @param string $url_or_id URL or 11-char ID.
 * @return string
 */
function bkc_tally_youtube_id( $url_or_id ) {
	$s = trim( (string) $url_or_id );
	if ( preg_match( '/^[a-zA-Z0-9_-]{11}$/', $s ) ) {
		return $s;
	}
	$patterns = array(
		'/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/',
	);
	foreach ( $patterns as $p ) {
		if ( preg_match( $p, $s, $m ) ) {
			return $m[1];
		}
	}
	return '';
}

/**
 * @param int|null $post_id Post ID for course/service meta override.
 * @return string
 */
function bkc_tally_effective_whatsapp( $post_id = null ) {
	if ( $post_id ) {
		$o = get_post_meta( $post_id, '_bkc_whatsapp', true );
		$o = preg_replace( '/\D+/', '', (string) $o );
		if ( $o ) {
			return $o;
		}
	}
	return bkc_tally_get_whatsapp();
}

/**
 * @param int|null $post_id Post ID for course/service meta override.
 * @return string
 */
function bkc_tally_effective_phone( $post_id = null ) {
	if ( $post_id ) {
		$o = (string) get_post_meta( $post_id, '_bkc_phone', true );
		if ( $o ) {
			return $o;
		}
	}
	return bkc_tally_get_phone();
}
