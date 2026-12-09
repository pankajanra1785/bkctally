<?php
/**
 * Store quick enquiries for admin (Tools → BKC enquiries).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param string $name    Name.
 * @param string $phone   Phone.
 * @param string $email   Email.
 * @param string $message Message.
 * @param string $ctx     Context.
 */
function bkc_tally_append_inquiry_log( $name, $phone, $email, $message, $ctx ) {
	$log = get_option( 'bkc_inquiry_log', array() );
	if ( ! is_array( $log ) ) {
		$log = array();
	}
	array_unshift(
		$log,
		array(
			'time'    => current_time( 'mysql' ),
			'name'    => $name,
			'phone'   => $phone,
			'email'   => $email,
			'message' => $message,
			'context' => $ctx,
		)
	);
	$log = array_slice( $log, 0, 100 );
	update_option( 'bkc_inquiry_log', $log, false );
}

/**
 * Admin list page.
 */
function bkc_tally_inquiry_log_menu() {
	add_submenu_page(
		'tools.php',
		esc_html__( 'BKC enquiries', 'bkc-tally' ),
		esc_html__( 'BKC enquiries', 'bkc-tally' ),
		'manage_options',
		'bkc-tally-enquiries',
		'bkc_tally_inquiry_log_page'
	);
}
add_action( 'admin_menu', 'bkc_tally_inquiry_log_menu' );

/**
 * Render log table.
 */
function bkc_tally_inquiry_log_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['bkc_clear_inquiry_log'] ) && check_admin_referer( 'bkc_clear_inquiry_log' ) ) {
		delete_option( 'bkc_inquiry_log' );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Log cleared.', 'bkc-tally' ) . '</p></div>';
	}
	$log = get_option( 'bkc_inquiry_log', array() );
	if ( ! is_array( $log ) ) {
		$log = array();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BKC — Quick enquiries log', 'bkc-tally' ); ?></h1>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=bkc_tally_contact' ) ); ?>"><?php esc_html_e( 'Enquiry & WhatsApp settings', 'bkc-tally' ); ?></a>
		</p>
		<p>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %s: Customizer menu path */
					__( 'Manage email, WhatsApp tab, and log under Appearance → Customize → %s.', 'bkc-tally' ),
					__( 'BKC Tally — Contact & offers', 'bkc-tally' )
				)
			);
			?>
		</p>
		<?php if ( ! empty( $log ) ) : ?>
			<form method="post" style="margin-bottom:1rem;">
				<?php wp_nonce_field( 'bkc_clear_inquiry_log' ); ?>
				<button type="submit" name="bkc_clear_inquiry_log" value="1" class="button"><?php esc_html_e( 'Clear log', 'bkc-tally' ); ?></button>
			</form>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Date', 'bkc-tally' ); ?></th>
						<th><?php esc_html_e( 'Name', 'bkc-tally' ); ?></th>
						<th><?php esc_html_e( 'Phone', 'bkc-tally' ); ?></th>
						<th><?php esc_html_e( 'Email', 'bkc-tally' ); ?></th>
						<th><?php esc_html_e( 'Context', 'bkc-tally' ); ?></th>
						<th><?php esc_html_e( 'Message', 'bkc-tally' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $log as $row ) : ?>
						<tr>
							<td><?php echo esc_html( $row['time'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['name'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['phone'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['email'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['context'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['message'] ?? '' ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><?php esc_html_e( 'No enquiries logged yet.', 'bkc-tally' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
