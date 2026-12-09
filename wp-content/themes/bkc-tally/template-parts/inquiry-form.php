<?php
/**
 * Shared quick inquiry form.
 *
 * @package BKC_Tally
 *
 * @var string $heading       Form heading.
 * @var string $context       Context slug for email.
 * @var int    $post_id       Related post ID.
 * @var string $redirect_url  After submit (optional).
 * @var string $id_suffix     Suffix for field ids when multiple forms on a page (e.g. hero).
 * @var bool   $compact       Tighter layout (hero).
 * @var bool|null $open_whatsapp Override global Customizer toggle; omit to use BKC Tally — Contact.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heading  = isset( $args['heading'] ) ? $args['heading'] : esc_html__( 'Quick enquiry', 'bkc-tally' );
$context  = isset( $args['context'] ) ? $args['context'] : 'general';
$post_id  = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : 0;
$redirect = isset( $args['redirect_url'] ) ? $args['redirect_url'] : get_permalink();
if ( ! $redirect ) {
	$redirect = home_url( '/' );
}

$sfx     = ! empty( $args['id_suffix'] ) ? '-' . sanitize_key( $args['id_suffix'] ) : '';
$compact = ! empty( $args['compact'] );

$wa_open = true;
if ( array_key_exists( 'open_whatsapp', $args ) ) {
	$wa_open = (bool) $args['open_whatsapp'];
} elseif ( function_exists( 'bkc_tally_inquiry_open_whatsapp_enabled' ) ) {
	$wa_open = bkc_tally_inquiry_open_whatsapp_enabled();
}

$wa = '';
if ( $wa_open && function_exists( 'bkc_tally_effective_whatsapp' ) ) {
	$wa = bkc_tally_effective_whatsapp( $post_id );
}

$form_class = 'bkc-inquiry';
if ( $compact ) {
	$form_class .= ' bkc-inquiry--compact';
}

if ( isset( $_GET['bkc_inquiry'] ) && 'thanks' === $_GET['bkc_inquiry'] ) {
	echo '<div class="bkc-alert bkc-alert--ok">' . esc_html__( 'Thank you — we will contact you shortly.', 'bkc-tally' ) . '</div>';
} elseif ( isset( $_GET['bkc_inquiry'] ) && in_array( $_GET['bkc_inquiry'], array( 'missing', 'invalid' ), true ) ) {
	echo '<div class="bkc-alert bkc-alert--err">' . esc_html__( 'Please check your details and try again.', 'bkc-tally' ) . '</div>';
}
?>
<form class="<?php echo esc_attr( $form_class ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
	<?php
	if ( $wa ) {
		echo ' data-whatsapp="' . esc_attr( $wa ) . '"';
		echo ' data-whatsapp-preface="' . esc_attr__( 'New enquiry (website)', 'bkc-tally' ) . '"';
	}
	?>
>
	<input type="hidden" name="action" value="bkc_inquiry_submit" />
	<input type="hidden" name="bkc_context" value="<?php echo esc_attr( $context ); ?>" />
	<input type="hidden" name="bkc_post_id" value="<?php echo esc_attr( (string) $post_id ); ?>" />
	<input type="hidden" name="bkc_redirect" value="<?php echo esc_url( $redirect ); ?>" />
	<?php wp_nonce_field( 'bkc_inquiry', 'bkc_inquiry_nonce' ); ?>
	<?php if ( $heading ) : ?>
		<h3 class="bkc-inquiry__title"><?php echo esc_html( $heading ); ?></h3>
	<?php endif; ?>
	<div class="bkc-inquiry__fields">
		<div class="bkc-inquiry__row">
			<div class="bkc-inquiry__field">
				<label for="bkc_name<?php echo esc_attr( $sfx ); ?>"><?php esc_html_e( 'Name', 'bkc-tally' ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="bkc_name<?php echo esc_attr( $sfx ); ?>" name="bkc_name" required autocomplete="name" />
			</div>
			<div class="bkc-inquiry__field">
				<label for="bkc_phone<?php echo esc_attr( $sfx ); ?>"><?php esc_html_e( 'Phone / WhatsApp', 'bkc-tally' ); ?> <span aria-hidden="true">*</span></label>
				<input type="tel" id="bkc_phone<?php echo esc_attr( $sfx ); ?>" name="bkc_phone" required autocomplete="tel" />
			</div>
		</div>
		<div class="bkc-inquiry__field bkc-inquiry__field--full">
			<label for="bkc_email<?php echo esc_attr( $sfx ); ?>"><?php esc_html_e( 'Email', 'bkc-tally' ); ?></label>
			<input type="email" id="bkc_email<?php echo esc_attr( $sfx ); ?>" name="bkc_email" autocomplete="email" />
		</div>
		<div class="bkc-inquiry__field bkc-inquiry__field--full">
			<label for="bkc_message<?php echo esc_attr( $sfx ); ?>"><?php esc_html_e( 'Message', 'bkc-tally' ); ?></label>
			<textarea id="bkc_message<?php echo esc_attr( $sfx ); ?>" name="bkc_message" rows="<?php echo $compact ? '2' : '4'; ?>"></textarea>
		</div>
	</div>
	<button type="submit" class="bkc-inquiry__submit"><?php esc_html_e( 'Send enquiry', 'bkc-tally' ); ?></button>
	<p class="bkc-inquiry-note"><?php esc_html_e( 'We respect your privacy. Details are used only to respond to this enquiry.', 'bkc-tally' ); ?></p>
</form>
