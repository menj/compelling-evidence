<?php
/**
 * Rank Math sitemap and robots rules in inc/ce-search-hygiene.php, and no
 * long-lived Cache-Control on pages.
 *
 * Run: php tests/search-hygiene-test.php
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', '/' );
$GLOBALS['page']   = '';
$GLOBALS['status'] = array();
function add_filter() {}
function add_action() {}
function is_page( $slug ) { return $slug === $GLOBALS['page']; }
function is_wp_error( $t ) { return false; }
function wp_get_object_terms() { return $GLOBALS['status']; }
require dirname( __DIR__ ) . '/inc/ce-search-hygiene.php';

$fail = 0;
function check( $label, $ok ) { global $fail; echo ( $ok ? 'ok   ' : 'FAIL ' ) . $label . "\n"; if ( ! $ok ) $fail++; }
function entry( $type, $name, $parent = 0 ) {
	return ce_rankmath_sitemap_hygiene( array( 'loc' => 'x' ), 'post', (object) array( 'ID' => 1, 'post_type' => $type, 'post_name' => $name, 'post_parent' => $parent ) );
}

foreach ( array( 'journey', 'my-progress', 'sample-page', 'rights-freedom', 'rights-freedom-3' ) as $slug ) {
	check( "$slug is left out of the sitemap", false === entry( 'page', $slug ) );
}
check( 'an ordinary page stays', false !== entry( 'page', 'about-compelling-evidence' ) );
check( 'a child page sharing a slug stays', false !== entry( 'page', 'journey', 5 ) );
check( 'an article stays', false !== entry( 'ce_article', 'journey' ) );
$GLOBALS['status'] = array( 'new' );
check( 'an unreviewed question is left out', false === entry( 'ce_question', 'q' ) );
$GLOBALS['status'] = array( 'published' );
check( 'a published question stays', false !== entry( 'ce_question', 'q' ) );
$GLOBALS['page'] = 'my-progress';
$r = ce_rankmath_private_robots( array( 'index' => 'index' ) );
check( 'My Progress is noindex under Rank Math', 'noindex' === $r['index'] );
// No theme file may send a lifetime over a day, or "immutable", from PHP.
$long = array();
foreach ( array_merge( glob( dirname( __DIR__ ) . '/*.php' ), glob( dirname( __DIR__ ) . '/inc/*.php' ) ) as $file ) {
	preg_match_all( '/Cache-Control[^\n]*/i', file_get_contents( $file ), $lines );
	foreach ( $lines[0] as $line ) {
		if ( false !== stripos( $line, 'immutable' ) || ( preg_match( '/max-age=(\d+)/', $line, $m ) && (int) $m[1] > 86400 ) ) {
			$long[] = basename( $file ) . ': ' . trim( $line );
		}
	}
}
check( 'no PHP response gets a long-lived Cache-Control ' . implode( ' ', $long ), ! $long );

exit( $fail ? 1 : 0 );
