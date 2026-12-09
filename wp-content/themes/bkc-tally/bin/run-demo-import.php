<?php
/**
 * CLI: php run-demo-import.php (from theme dir) or php path/to/run-demo-import.php
 *
 * @package BKC_Tally
 */

$wp = dirname( dirname( dirname( dirname( __DIR__ ) ) ) ) . '/wp-load.php';
if ( ! is_readable( $wp ) ) {
	fwrite( STDERR, "wp-load.php not found at {$wp}\n" );
	exit( 1 );
}

require $wp;

wp_set_current_user( 1 );

if ( ! function_exists( 'bkc_tally_run_demo_import' ) ) {
	fwrite( STDERR, "Theme not loaded or demo import missing.\n" );
	exit( 1 );
}

$r = bkc_tally_run_demo_import();
if ( is_wp_error( $r ) ) {
	fwrite( STDERR, $r->get_error_code() . "\n" );
	exit( 1 );
}
echo $r ? "OK\n" : "FAIL\n";
exit( $r ? 0 : 1 );
