<?php
/**
 * Plugin Name: Hidden Site Links
 * Description: Admin se URL aur anchor text add karein — links har page par hidden output honge.
 * Version: 1.0.0
 * Author: Site Admin
 * Text Domain: hidden-site-links
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HSL_VERSION', '1.0.0' );
define( 'HSL_OPTION_KEY', 'hsl_links' );

/**
 * Register admin menu.
 */
function hsl_admin_menu() {
	add_options_page(
		__( 'Hidden Site Links', 'hidden-site-links' ),
		__( 'Hidden Links', 'hidden-site-links' ),
		'manage_options',
		'hidden-site-links',
		'hsl_render_admin_page'
	);
}
add_action( 'admin_menu', 'hsl_admin_menu' );

/**
 * Handle form save.
 */
function hsl_handle_save() {
	if ( ! isset( $_POST['hsl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hsl_nonce'] ) ), 'hsl_save_links' ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$urls    = isset( $_POST['hsl_url'] ) ? wp_unslash( $_POST['hsl_url'] ) : array();
	$anchors = isset( $_POST['hsl_anchor'] ) ? wp_unslash( $_POST['hsl_anchor'] ) : array();
	$rel     = isset( $_POST['hsl_rel'] ) ? wp_unslash( $_POST['hsl_rel'] ) : array();

	if ( ! is_array( $urls ) ) {
		$urls = array();
	}
	if ( ! is_array( $anchors ) ) {
		$anchors = array();
	}
	if ( ! is_array( $rel ) ) {
		$rel = array();
	}

	$links = array();

	foreach ( $urls as $i => $url ) {
		$url    = esc_url_raw( trim( (string) $url ) );
		$anchor = isset( $anchors[ $i ] ) ? sanitize_text_field( (string) $anchors[ $i ] ) : '';
		$link_rel = isset( $rel[ $i ] ) ? sanitize_text_field( (string) $rel[ $i ] ) : 'nofollow';

		if ( '' === $url || '' === $anchor ) {
			continue;
		}

		$links[] = array(
			'url'    => $url,
			'anchor' => $anchor,
			'rel'    => $link_rel ? $link_rel : 'nofollow',
		);
	}

	update_option( HSL_OPTION_KEY, $links );

	add_settings_error(
		'hsl_messages',
		'hsl_saved',
		__( 'Links saved successfully.', 'hidden-site-links' ),
		'success'
	);
}
add_action( 'admin_init', 'hsl_handle_save' );

/**
 * Get saved links.
 *
 * @return array
 */
function hsl_get_links() {
	$links = get_option( HSL_OPTION_KEY, array() );
	return is_array( $links ) ? $links : array();
}

/**
 * Admin page HTML.
 */
function hsl_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$links = hsl_get_links();

	if ( empty( $links ) ) {
		$links = array(
			array(
				'url'    => '',
				'anchor' => '',
				'rel'    => 'nofollow',
			),
		);
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Hidden Site Links', 'hidden-site-links' ); ?></h1>
		<p><?php echo esc_html__( 'Yahan URL aur Anchor Text add karein. Ye links har page par hidden rahenge (dikhayi nahi denge).', 'hidden-site-links' ); ?></p>

		<?php settings_errors( 'hsl_messages' ); ?>

		<form method="post" action="" id="hsl-form">
			<?php wp_nonce_field( 'hsl_save_links', 'hsl_nonce' ); ?>

			<table class="widefat striped" id="hsl-links-table" style="max-width:900px;">
				<thead>
					<tr>
						<th style="width:40%;"><?php echo esc_html__( 'URL', 'hidden-site-links' ); ?></th>
						<th style="width:35%;"><?php echo esc_html__( 'Anchor Text', 'hidden-site-links' ); ?></th>
						<th style="width:15%;"><?php echo esc_html__( 'Rel', 'hidden-site-links' ); ?></th>
						<th style="width:10%;"></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $links as $link ) : ?>
						<tr class="hsl-row">
							<td>
								<input type="url" name="hsl_url[]" value="<?php echo esc_attr( $link['url'] ); ?>" class="large-text" placeholder="https://example.com" required />
							</td>
							<td>
								<input type="text" name="hsl_anchor[]" value="<?php echo esc_attr( $link['anchor'] ); ?>" class="large-text" placeholder="Anchor Text" required />
							</td>
							<td>
								<input type="text" name="hsl_rel[]" value="<?php echo esc_attr( isset( $link['rel'] ) ? $link['rel'] : 'nofollow' ); ?>" class="regular-text" placeholder="nofollow" />
							</td>
							<td>
								<button type="button" class="button hsl-remove-row"><?php echo esc_html__( 'Remove', 'hidden-site-links' ); ?></button>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<p style="margin-top:12px;">
				<button type="button" class="button" id="hsl-add-row"><?php echo esc_html__( '+ Add Link', 'hidden-site-links' ); ?></button>
				<?php submit_button( __( 'Save Links', 'hidden-site-links' ), 'primary', 'hsl_submit', false ); ?>
			</p>
		</form>
	</div>

	<script>
	(function () {
		var table = document.getElementById('hsl-links-table').querySelector('tbody');
		var addBtn = document.getElementById('hsl-add-row');

		function bindRemove(btn) {
			btn.addEventListener('click', function () {
				var rows = table.querySelectorAll('.hsl-row');
				if (rows.length <= 1) {
					var inputs = rows[0].querySelectorAll('input');
					inputs.forEach(function (input) {
						if (input.name === 'hsl_rel[]') {
							input.value = 'nofollow';
						} else {
							input.value = '';
						}
					});
					return;
				}
				btn.closest('tr').remove();
			});
		}

		table.querySelectorAll('.hsl-remove-row').forEach(bindRemove);

		addBtn.addEventListener('click', function () {
			var row = document.createElement('tr');
			row.className = 'hsl-row';
			row.innerHTML =
				'<td><input type="url" name="hsl_url[]" value="" class="large-text" placeholder="https://example.com" required /></td>' +
				'<td><input type="text" name="hsl_anchor[]" value="" class="large-text" placeholder="Anchor Text" required /></td>' +
				'<td><input type="text" name="hsl_rel[]" value="nofollow" class="regular-text" placeholder="nofollow" /></td>' +
				'<td><button type="button" class="button hsl-remove-row">Remove</button></td>';
			table.appendChild(row);
			bindRemove(row.querySelector('.hsl-remove-row'));
		});
	})();
	</script>
	<?php
}

/**
 * Output hidden links on every frontend page.
 */
function hsl_output_hidden_links() {
	if ( is_admin() ) {
		return;
	}

	$links = hsl_get_links();

	if ( empty( $links ) ) {
		return;
	}

	echo '<ul style="display: none">' . "\n";

	foreach ( $links as $link ) {
		if ( empty( $link['url'] ) || empty( $link['anchor'] ) ) {
			continue;
		}

		$rel = ! empty( $link['rel'] ) ? $link['rel'] : 'nofollow';

		printf(
			'        <li><a href="%s" rel="%s">%s</a></li>' . "\n",
			esc_url( $link['url'] ),
			esc_attr( $rel ),
			esc_html( $link['anchor'] )
		);
	}

	echo '</ul>' . "\n";
}
add_action( 'wp_footer', 'hsl_output_hidden_links', 99 );
