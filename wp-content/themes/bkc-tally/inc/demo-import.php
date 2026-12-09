<?php
/**
 * One-click demo: courses, CA services, Elementor home + contact, menu, Customizer defaults.
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin: Tools → BKC Demo Import
 */
function bkc_tally_demo_import_menu() {
	add_management_page(
		esc_html__( 'BKC Demo Import', 'bkc-tally' ),
		esc_html__( 'BKC Demo Import', 'bkc-tally' ),
		'manage_options',
		'bkc-tally-demo-import',
		'bkc_tally_demo_import_screen'
	);
}
add_action( 'admin_menu', 'bkc_tally_demo_import_menu' );

/**
 * Tools page UI.
 */
function bkc_tally_demo_import_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done = isset( $_GET['bkc_done'] ) ? sanitize_text_field( wp_unslash( $_GET['bkc_done'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BKC Tally — Demo import', 'bkc-tally' ); ?></h1>
		<?php if ( '1' === $done ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Import finished. Check your homepage and menus. Permalinks were flushed.', 'bkc-tally' ); ?></p></div>
		<?php endif; ?>
		<?php if ( 'err' === $done ) : ?>
			<?php
			$err_code = isset( $_GET['bkc_err'] ) ? sanitize_key( wp_unslash( $_GET['bkc_err'] ) ) : '';
			if ( 'bkc_no_demo_data' === $err_code ) {
				$err_msg = __( 'The demo data file is missing from the theme (inc/demo-import-data.php). Re-upload the full bkc-tally theme or restore that file.', 'bkc-tally' );
			} elseif ( 'bkc_no_elementor' === $err_code ) {
				$err_msg = __( 'Elementor is required. Install and activate Elementor, then try again.', 'bkc-tally' );
			} else {
				$err_msg = __( 'Import could not finish. Check wp-content/debug.log for the PHP error, or confirm Elementor is active and try again.', 'bkc-tally' );
			}
			?>
			<div class="notice notice-error"><p><?php echo esc_html( $err_msg ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Rebuilds a long, professional English homepage (Elementor), 10 courses, 10 CA services, contact page, menu, and Customizer defaults. Hero YouTube field is left empty for you to fill. Re-run anytime to replace seeded demo content.', 'bkc-tally' ); ?></p>
		<p><strong><?php esc_html_e( 'Running again removes previous demo posts/pages with the same seed tag and rebuilds them.', 'bkc-tally' ); ?></strong></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'bkc_tally_demo_import', 'bkc_tally_demo_nonce' ); ?>
			<input type="hidden" name="action" value="bkc_tally_demo_import" />
			<?php submit_button( esc_html__( 'Run demo import', 'bkc-tally' ), 'primary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle POST.
 */
function bkc_tally_demo_import_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Permission denied.', 'bkc-tally' ) );
	}
	check_admin_referer( 'bkc_tally_demo_import', 'bkc_tally_demo_nonce' );
	$result   = bkc_tally_run_demo_import();
	$redirect = admin_url( 'tools.php?page=bkc-tally-demo-import' );
	if ( is_wp_error( $result ) ) {
		$redirect = add_query_arg(
			array(
				'bkc_done' => 'err',
				'bkc_err'  => $result->get_error_code(),
			),
			$redirect
		);
	} elseif ( $result ) {
		$redirect = add_query_arg( 'bkc_done', '1', $redirect );
	} else {
		$redirect = add_query_arg(
			array(
				'bkc_done' => 'err',
				'bkc_err'  => 'bkc_import_failed',
			),
			$redirect
		);
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_bkc_tally_demo_import', 'bkc_tally_demo_import_handle' );

/**
 * Elementor element ID.
 *
 * @return string
 */
function bkc_tally_demo_eid() {
	return class_exists( '\Elementor\Utils' ) ? \Elementor\Utils::generate_random_string() : wp_generate_password( 7, false, false );
}

/**
 * Full-width section > one column > widgets.
 *
 * @param array $widgets Child widgets.
 * @return array
 */
function bkc_tally_demo_section_full( array $widgets ) {
	return array(
		'id'       => bkc_tally_demo_eid(),
		'elType'   => 'section',
		'settings' => array(
			'layout'          => 'full_width',
			'stretch_section' => 'section-stretched',
			'gap'             => 'no',
		),
		'elements' => array(
			array(
				'id'       => bkc_tally_demo_eid(),
				'elType'   => 'column',
				'settings' => array(
					'_column_size' => 100,
				),
				'elements' => $widgets,
			),
		),
	);
}

/**
 * Boxed section > one column.
 *
 * @param array $widgets Child widgets.
 * @param array $extra_section_settings Optional section settings.
 * @return array
 */
function bkc_tally_demo_section_boxed( array $widgets, array $extra_section_settings = array() ) {
	return array(
		'id'       => bkc_tally_demo_eid(),
		'elType'   => 'section',
		'settings' => array_merge(
			array(
				'layout' => 'boxed',
				'gap'    => 'extended',
			),
			$extra_section_settings
		),
		'elements' => array(
			array(
				'id'       => bkc_tally_demo_eid(),
				'elType'   => 'column',
				'settings' => array( '_column_size' => 100 ),
				'elements' => $widgets,
			),
		),
	);
}

/**
 * Two-column boxed section.
 *
 * @param array $left_widgets  Left column widgets.
 * @param array $right_widgets Right column widgets.
 * @return array
 */
function bkc_tally_demo_section_two_col( array $left_widgets, array $right_widgets ) {
	return array(
		'id'       => bkc_tally_demo_eid(),
		'elType'   => 'section',
		'settings' => array(
			'layout' => 'boxed',
			'gap'    => 'extended',
		),
		'elements' => array(
			array(
				'id'       => bkc_tally_demo_eid(),
				'elType'   => 'column',
				'settings' => array( '_column_size' => 50 ),
				'elements' => $left_widgets,
			),
			array(
				'id'       => bkc_tally_demo_eid(),
				'elType'   => 'column',
				'settings' => array( '_column_size' => 50 ),
				'elements' => $right_widgets,
			),
		),
	);
}

/**
 * Boxed section with N equal-ish columns (each column = array of widgets).
 *
 * @param array $columns_widgets List of widget arrays per column.
 * @param array $extra_section_settings Optional section settings.
 * @return array
 */
function bkc_tally_demo_section_cols( array $columns_widgets, array $extra_section_settings = array() ) {
	$n = count( $columns_widgets );
	if ( $n < 1 ) {
		return array();
	}
	$base = (int) floor( 100 / $n );
	$rem  = 100 - ( $base * $n );
	$cols = array();
	$i    = 0;
	foreach ( $columns_widgets as $widgets ) {
		$size = $base + ( $i < $rem ? 1 : 0 );
		++$i;
		$cols[] = array(
			'id'       => bkc_tally_demo_eid(),
			'elType'   => 'column',
			'settings' => array( '_column_size' => $size ),
			'elements' => $widgets,
		);
	}
	return array(
		'id'       => bkc_tally_demo_eid(),
		'elType'   => 'section',
		'settings' => array_merge(
			array(
				'layout' => 'boxed',
				'gap'    => 'extended',
			),
			$extra_section_settings
		),
		'elements' => $cols,
	);
}

/**
 * Shortcut: full-width multi-column row (e.g. trust bar).
 *
 * @param array $columns_widgets Column widget arrays.
 * @param array $extra           Section settings merged on top of full-width defaults.
 * @return array
 */
function bkc_tally_demo_section_cols_full( array $columns_widgets, array $extra = array() ) {
	return bkc_tally_demo_section_cols(
		$columns_widgets,
		array_merge(
			array(
				'layout'          => 'full_width',
				'stretch_section' => 'section-stretched',
				'gap'             => 'default',
			),
			$extra
		)
	);
}

/**
 * Delete demo content by seed meta.
 */
function bkc_tally_demo_delete_seeded() {
	$q = new WP_Query(
		array(
			'post_type'      => 'any',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_bkc_tally_seed',
			'meta_value'     => '1',
			'no_found_rows'  => true,
		)
	);
	foreach ( $q->posts as $pid ) {
		wp_delete_post( $pid, true );
	}
}

/**
 * Run full import.
 *
 * @return bool|\WP_Error True on success, false on generic failure, WP_Error for known blockers.
 */
function bkc_tally_run_demo_import() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return new WP_Error( 'bkc_no_elementor' );
	}

	$data_file = __DIR__ . '/demo-import-data.php';
	if ( ! is_readable( $data_file ) ) {
		return new WP_Error( 'bkc_no_demo_data' );
	}
	require_once $data_file;

	wp_set_current_user( 1 );

	bkc_tally_demo_delete_seeded();

	set_theme_mod( 'bkc_firm_tagline', 'Chartered Accountants · Tally & Accounting Institute — Dwarka Mor, New Delhi' );
	set_theme_mod( 'bkc_offer_ticker', 'New Tally Prime batches enrolling · GST & ITR desk open · BKC Tally | Dwarka Mor' );
	set_theme_mod( 'bkc_address', 'BKC Tally — Institute & CA Office, Dwarka Mor, New Delhi (update full address in Customizer)' );
	set_theme_mod( 'bkc_phone', '+91-98XXX-XXXXX' );
	set_theme_mod( 'bkc_whatsapp', '9198XXXXXXXX' );

	$courses_url  = get_post_type_archive_link( 'bkc_course' ) ? get_post_type_archive_link( 'bkc_course' ) : home_url( '/courses/' );
	$services_url = get_post_type_archive_link( 'bkc_service' ) ? get_post_type_archive_link( 'bkc_service' ) : home_url( '/ca-services/' );

	$courses_data = bkc_tally_demo_get_courses_data();

	$order = 0;
	foreach ( $courses_data as $row ) {
		++$order;
		$pid = wp_insert_post(
			array(
				'post_type'    => 'bkc_course',
				'post_status'  => 'publish',
				'post_title'   => $row['title'],
				'post_name'    => $row['slug'],
				'post_content' => $row['content'],
				'menu_order'   => $order,
			),
			true
		);
		if ( is_wp_error( $pid ) ) {
			continue;
		}
		update_post_meta( $pid, '_bkc_tally_seed', '1' );
		update_post_meta( $pid, '_bkc_duration', $row['dur'] );
		update_post_meta( $pid, '_bkc_price', $row['price'] );
		update_post_meta( $pid, '_bkc_short_desc', $row['short'] );
	}

	$services_data = bkc_tally_demo_get_services_data();

	$sorder = 0;
	foreach ( $services_data as $row ) {
		++$sorder;
		$pid = wp_insert_post(
			array(
				'post_type'    => 'bkc_service',
				'post_status'  => 'publish',
				'post_title'   => $row['title'],
				'post_name'    => $row['slug'],
				'post_content' => $row['content'],
				'menu_order'   => $sorder,
			),
			true
		);
		if ( is_wp_error( $pid ) ) {
			continue;
		}
		update_post_meta( $pid, '_bkc_tally_seed', '1' );
		update_post_meta( $pid, '_bkc_duration', $row['scope'] );
		update_post_meta( $pid, '_bkc_price', $row['fee'] );
		update_post_meta( $pid, '_bkc_short_desc', $row['short'] );
	}

	$home_elements = bkc_tally_demo_build_home_elements( $courses_url, $services_url );

	$home_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Home',
			'post_name'    => 'home',
			'post_content' => '',
		),
		true
	);

	if ( is_wp_error( $home_id ) ) {
		return false;
	}
	update_post_meta( $home_id, '_bkc_tally_seed', '1' );

	update_post_meta( $home_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $home_id, '_elementor_template_type', 'wp-page' );

	$home_doc = \Elementor\Plugin::$instance->documents->get( $home_id, false );
	if ( ! $home_doc ) {
		wp_delete_post( $home_id, true );
		return false;
	}
	$home_doc->save(
		array(
			'elements' => $home_elements,
		)
	);

	$contact_elements = bkc_tally_demo_build_contact_elements();

	$contact_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Contact',
			'post_name'    => 'contact',
			'post_content' => '',
		),
		true
	);

	if ( ! is_wp_error( $contact_id ) ) {
		update_post_meta( $contact_id, '_bkc_tally_seed', '1' );
		update_post_meta( $contact_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $contact_id, '_elementor_template_type', 'wp-page' );
		$c_doc = \Elementor\Plugin::$instance->documents->get( $contact_id, false );
		if ( $c_doc ) {
			$c_doc->save( array( 'elements' => $contact_elements ) );
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );

	bkc_tally_demo_setup_menu( $home_id, $contact_id, $courses_url, $services_url );

	flush_rewrite_rules( false );

	return true;
}

/**
 * Assign primary menu.
 *
 * @param int    $home_id      Home page ID.
 * @param int    $contact_id   Contact page ID.
 * @param string $courses_url  Courses archive URL.
 * @param string $services_url Services archive URL.
 */
function bkc_tally_demo_setup_menu( $home_id, $contact_id, $courses_url, $services_url ) {
	$menu_name = 'BKC Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu->term_id;
		$items   = wp_get_nav_menu_items( $menu_id );
		if ( $items ) {
			foreach ( $items as $it ) {
				wp_delete_post( $it->ID, true );
			}
		}
	}

	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => __( 'Home', 'bkc-tally' ),
			'menu-item-object-id' => $home_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		)
	);

	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'  => __( 'Courses', 'bkc-tally' ),
			'menu-item-url'    => $courses_url,
			'menu-item-type'   => 'custom',
			'menu-item-status' => 'publish',
		)
	);

	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'  => __( 'CA Services', 'bkc-tally' ),
			'menu-item-url'    => $services_url,
			'menu-item-type'   => 'custom',
			'menu-item-status' => 'publish',
		)
	);

	if ( $contact_id ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => __( 'Contact', 'bkc-tally' ),
				'menu-item-object-id' => $contact_id,
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}
	$locations['primary'] = $menu_id;
	$locations['footer']  = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Point admins to demo import after theme switch.
 */
function bkc_tally_demo_activation_notice() {
	if ( ! get_transient( 'bkc_tally_show_demo_notice' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'bkc_tally_show_demo_notice' );
	$url = admin_url( 'tools.php?page=bkc-tally-demo-import' );
	echo '<div class="notice notice-info is-dismissible"><p>';
	echo wp_kses_post(
		sprintf(
			/* translators: %s: tools URL */
			__( '<strong>BKC Tally:</strong> Run the Elementor demo (English, long homepage) from <a href="%s">Tools → BKC Demo Import</a>.', 'bkc-tally' ),
			esc_url( $url )
		)
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'bkc_tally_demo_activation_notice' );

/**
 * After activating BKC Tally, prompt for one-click demo.
 */
function bkc_tally_set_demo_notice_transient() {
	if ( get_stylesheet() === 'bkc-tally' ) {
		set_transient( 'bkc_tally_show_demo_notice', 1, 120 );
	}
}
add_action( 'after_switch_theme', 'bkc_tally_set_demo_notice_transient' );
