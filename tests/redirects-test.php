<?php
/**
 * Every 301 goes through Rank Math (inc/ce-redirects.php); with it off the
 * theme sends none.
 *
 * Run: php tests/redirects-test.php
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', '/' );
function ce_is_rankmath_active(): bool { return false; }
function wp_safe_redirect( $url, $status = 302 ) { throw new Exception( 'redirect' ); }
require dirname( __DIR__ ) . '/inc/ce-redirects.php';

$fail = 0;
function check( $label, $ok ) { global $fail; echo ( $ok ? 'ok   ' : 'FAIL ' ) . $label . "\n"; if ( ! $ok ) $fail++; }

check( 'without Rank Math the redirections are off', false === ce_redirections_active() );
check( 'without Rank Math nothing is sent and the request carries on', false === ce_permanent_redirect( 'https://ce.test/x/', '/old/' ) );

$root  = dirname( __DIR__ );
$files = array_merge( glob( $root . '/inc/*.php' ), glob( $root . '/*.php' ) );
$bad   = [];
foreach ( $files as $file ) {
	if ( basename( $file ) === 'ce-redirects.php' ) {
		continue;
	}
	if ( preg_match( '/(?:wp_redirect|wp_safe_redirect)\([^;]*,\s*+(?!302\s*\))[^,;()]+\)\s*;/', (string) file_get_contents( $file ) ) ) {
		$bad[] = basename( $file );
	}
}
check( 'no file outside the gate sends a status other than a literal 302' . ( $bad ? ' (' . implode( ', ', $bad ) . ')' : '' ), ! $bad );
$gate = (string) file_get_contents( $root . '/inc/ce-redirects.php' );
check( 'the gate holds the only redirect call, and it is the 301', 1 === preg_match_all( '/\bwp_(?:safe_)?redirect\(/', $gate ) && 1 === substr_count( $gate, 'wp_safe_redirect( $url, 301 )' ) );
check( 'functions.php loads the gate', false !== strpos( (string) file_get_contents( $root . '/functions.php' ), "/inc/ce-redirects.php'" ) );

echo $fail ? "\n$fail failed\n" : "\nAll passed\n";
exit( $fail ? 1 : 0 );
