<?php
/**
 * Test of the Reading features (inc/ce-reading.php, ce-abstract-box.php,
 * ce-citation.php, ce-endmark.php): defaults, the abstract box, the 20
 * citation styles with the site name as author, the end mark, the files and
 * the settings tab.
 *
 * Run: php tests/reading-test.php
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', '/' );
define( 'ENT_FLAGS', ENT_QUOTES | ENT_HTML5 );
$GLOBALS['opt']  = [ 'date_format' => 'j F Y' ];
$GLOBALS['post'] = null;
class WP_Post {
	public $ID = 7; public $post_title = 'Is "evidence" enough?'; public $post_name = 'is-evidence-enough';
	public $post_type = 'ce_article'; public $post_status = 'publish'; public $post_content = ''; public $post_date = '2026-03-05 10:00:00';
}
function add_filter( ...$a ) {} function add_action( ...$a ) {} function add_shortcode( ...$a ) {}
function apply_filters( $h, $v ) { return $v; }
function __( $s ) { return $s; } function esc_html__( $s ) { return $s; } function esc_attr__( $s ) { return $s; }
function get_option( $k, $d = false ) { return array_key_exists( $k, $GLOBALS['opt'] ) ? $GLOBALS['opt'][ $k ] : $d; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_url( $u ) { return (string) $u; }
function sanitize_key( $s ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $s ) ); }
function sanitize_hex_color( $c ) { return preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', (string) $c ) ? $c : ''; }
function wp_specialchars_decode( $s, $f = 0 ) { return htmlspecialchars_decode( (string) $s, $f ); }
function wp_kses( $html, $allowed ) { return preg_replace( '#<(?!/?(em|a)\b)[^>]*>#i', '', (string) $html ); }
function wp_kses_post( $h ) { return $h; }
function wp_strip_all_tags( $s ) { return strip_tags( (string) $s ); }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function shortcode_atts( $d, $a, $t = '' ) { return array_merge( $d, array_intersect_key( (array) $a, $d ) ); }
function do_shortcode( $c ) { return $c; }
function selected( $a, $b, $e = true ) { return (string) $a === (string) $b ? ' selected="selected"' : ''; }
function get_bloginfo( $k = '' ) { return 'Compelling Evidence'; }
function get_stylesheet_directory() { return dirname( __DIR__ ); }
function get_locale() { return 'en_US'; }
function get_post( $id = 0 ) { return $GLOBALS['post']; }
function get_the_title( $p = 0 ) { return $p->post_title; }
function get_permalink( $p = 0 ) { return 'https://ce.test/articles/' . $p->post_name . '/'; }
function wp_date( $f, $ts = null ) { return gmdate( $f, null === $ts ? time() : $ts ); }
function get_post_time( $f = 'U', $gmt = false, $p = null ) { return gmdate( $f, strtotime( $p->post_date . ' UTC' ) ); }
function is_singular( $t = '' ) { $p = $GLOBALS['post']; return $p && ( '' === $t || in_array( $p->post_type, (array) $t, true ) ); }
function is_feed() { return false; }
function in_the_loop() { return true; }
function is_main_query() { return true; }
function ce_is_rankmath_active(): bool { return false; }
function get_shortcode_regex( $tags ) { $t = implode( '|', array_map( 'preg_quote', $tags ) ); return '\\[(\\[?)(' . $t . ')(?![\\w-])([^\\]\\/]*(?:\\/(?!\\])[^\\]\\/]*)*?)(?:(\\/)\\]|\\](?:([^\\[]*+(?:\\[(?!\\/\\2\\])[^\\[]*+)*+)\\[\\/\\2\\])?)(\\]?)'; }
function has_shortcode( $c, $t ) { return false !== strpos( (string) $c, '[' . $t ); }

require dirname( __DIR__ ) . '/inc/ce-reading.php';
require dirname( __DIR__ ) . '/inc/ce-abstract-box.php';
require dirname( __DIR__ ) . '/inc/ce-citation.php';
require dirname( __DIR__ ) . '/inc/ce-endmark.php';

$fail = 0;
function check( $label, $ok ) { global $fail; echo ( $ok ? 'ok   ' : 'FAIL ' ) . $label . "\n"; if ( ! $ok ) $fail++; }
$GLOBALS['post'] = new WP_Post();

// Defaults.
foreach ( [ 'abstract_on', 'abstract_schema', 'citation_on', 'citation_auto', 'citation_copy', 'endmark_on' ] as $key ) {
	check( 'on by default: ' . $key, ce_reading_on( $key ) );
}
check( '20 citation styles offered by default', 20 === count( ce_reading( 'citation_formats' ) ) );
check( '6 exports offered by default', 6 === count( ce_reading( 'citation_exports' ) ) );
$GLOBALS['opt']['ce_cite_fmt_apa'] = '0';
check( 'a ticked-off style is left out', ! in_array( 'apa', ce_reading( 'citation_formats' ), true ) && 19 === count( ce_reading( 'citation_formats' ) ) );
foreach ( array_keys( ce_citation_formats() ) as $id ) { $GLOBALS['opt'][ 'ce_cite_fmt_' . $id ] = '0'; }
check( 'every style ticked off offers all of them', 20 === count( ce_reading( 'citation_formats' ) ) );
$GLOBALS['opt']['ce_cite_exp_dublin_core'] = '0';
check( 'a hyphenated export id maps to its option', ! in_array( 'dublin-core', ce_reading( 'citation_exports' ), true ) );
$GLOBALS['opt'] = [ 'date_format' => 'j F Y' ];

// Abstract box.
$html = ce_abstract_shortcode( [ 'title' => 'Summary', 'style' => 'card', 'title_tag' => 'h2' ], 'The short version.' );
check( 'abstract: style and hover classes', false !== strpos( $html, 'abstract-box abstract-box--card abstract-box--hover' ) );
check( 'abstract: title tag and text', false !== strpos( $html, '<h2 class="abstract-box__title">Summary</h2>' ) && false !== strpos( $html, 'The short version.' ) );
$html = ce_abstract_shortcode( [ 'title_tag' => 'script', 'style' => 'x', 'accent_color' => '#336699', 'bg_color' => 'url(x)' ], 'T' );
check( 'abstract: a bad tag becomes a div, a bad style the saved one, a bad colour is dropped',
	false !== strpos( $html, '<div class="abstract-box__title">' ) && false !== strpos( $html, 'abstract-box--modern' ) && false !== strpos( $html, '--ab-accent-color:#336699;' ) && false === strpos( $html, 'url(' ) );
check( 'abstract: no inline CSS while every colour is the theme default', '' === ce_abstract_inline_css() );
$GLOBALS['opt']['ce_abstract_accent'] = '#112233'; $GLOBALS['opt']['ce_abstract_radius'] = '12'; $GLOBALS['opt']['ce_abstract_font'] = 'monospace';
$css = ce_abstract_inline_css();
check( 'abstract: saved colour, radius and font reach the CSS', false !== strpos( $css, '--ab-accent-color:#112233;' ) && false !== strpos( $css, '--ab-border-radius:12px;' ) && false !== strpos( $css, '--ab-font-family:ui-monospace' ) );
$GLOBALS['opt'] = [ 'date_format' => 'j F Y', 'ce_abstract_enabled' => '0' ];
check( 'abstract: silent when off', '' === ce_abstract_shortcode( [], 'T' ) );
$GLOBALS['opt'] = [ 'date_format' => 'j F Y' ];
$GLOBALS['post']->post_content = 'Intro [abstract title="A"]Short summary here.[/abstract] more';
check( 'abstract: the schema text is the summary only', 'Short summary here.' === ce_abstract_text() );
$GLOBALS['post']->post_content = '';

// Citation box.
$post = $GLOBALS['post'];
$ok   = true;
foreach ( array_keys( ce_citation_formats() ) as $id ) {
	$text = ce_citation_text( $id, $post );
	if ( '' === $text || preg_match( '/\{[a-z_]+\}/', $text ) ) { $ok = false; echo "  bad style: $id\n"; }
}
check( 'all 20 styles fill every placeholder', $ok && 20 === count( ce_citation_formats() ) );
$apa = ce_citation_text( 'apa', $post );
check( 'the author is the site name', 0 === strpos( $apa, 'Compelling Evidence.' ) && false !== strpos( $apa, '2026' ) );
$box = ce_citation_box( [ 'post' => $post ] );
check( 'no personal name in the box', false === strpos( $box, 'Elfie' ) && false === strpos( $box, 'Juferi' ) );
$bad = clone $post; $bad->post_title = '<script>alert(1)</script> & more';
$box2 = ce_citation_box( [ 'post' => $bad ] );
check( 'a title with markup cannot break out', false === strpos( $box2, '<script>' ) && false !== strpos( $box2, '&lt;script&gt;' ) );
$box3 = ce_citation_box( [ 'post' => $post, 'formats' => [ 'mla', 'apa' ], 'style' => 'mla', 'exports' => [ 'bibtex', 'ris' ] ] );
check( 'the box offers the chosen styles and exports only',
	false !== strpos( $box3, 'data-format="apa"' ) && false !== strpos( $box3, 'data-format="mla"' ) && false === strpos( $box3, 'data-format="ieee"' )
	&& false !== strpos( $box3, 'data-ce-cite-export="bibtex"' ) && false === strpos( $box3, 'data-ce-cite-export="cff"' ) );
check( 'only the opening style shows; script-only controls start hidden', 1 === preg_match( '/data-format="apa" hidden/', $box3 ) && 0 === preg_match( '/data-format="mla" hidden/', $box3 ) && 1 === preg_match( '/data-ce-cite-copy[^>]* hidden/', $box3 ) );
ob_start(); ce_the_citation(); $auto = ob_get_clean();
check( 'the auto box prints on an article', false !== strpos( $auto, 'ce-citation' ) );
$GLOBALS['opt']['ce_cite_auto'] = '0';
ob_start(); ce_the_citation(); $auto = ob_get_clean();
check( 'the auto box follows its switch', '' === $auto );
$GLOBALS['opt'] = [ 'date_format' => 'j F Y' ];
$js = (string) file_get_contents( dirname( __DIR__ ) . '/assets/js/ce-citation.js' );
$all = true; foreach ( array_keys( ce_citation_exports() ) as $id ) { if ( false === strpos( $js, "'" . $id . "'" ) ) $all = false; }
check( 'the script builds all six exports and sends nothing', $all && false === strpos( $js, 'XMLHttpRequest' ) && false === strpos( $js, 'fetch(' ) );

// End mark.
$out = ce_endmark_insert( "<p>One.</p>\n<p>Two.</p>\n<h2>Notes</h2>" );
check( 'the mark closes the last paragraph', 1 === preg_match( '#<p>Two\. <span class="ce-endmark" aria-hidden="true">∎</span></p>#u', $out ) && false !== strpos( $out, '<p>One.</p>' ) );
check( 'no paragraph, no mark', '<ul><li>a</li></ul>' === ce_endmark_insert( '<ul><li>a</li></ul>' ) );
$GLOBALS['opt']['ce_endmark_min_words'] = '50';
check( 'the mark waits for the minimum length', false === strpos( ce_endmark_filter( '<p>Short.</p>' ), 'ce-endmark' ) );
$GLOBALS['opt']['ce_endmark_min_words'] = '0';
check( 'the mark appears at zero minimum', false !== strpos( ce_endmark_filter( '<p>Short.</p>' ), 'ce-endmark' ) );
$GLOBALS['post']->post_type = 'page';
check( 'a page carries no mark', ! ce_endmark_applies() );
$GLOBALS['post']->post_type = 'ce_article';

// Files, tab and guards.
foreach ( [ 'css/ce-abstract-box.css', 'css/ce-citation.css', 'css/ce-endmark.css', 'js/ce-citation.js' ] as $file ) {
	check( 'asset in its folder: ' . $file, is_file( dirname( __DIR__ ) . '/assets/' . $file ) );
}
$opts = (string) file_get_contents( dirname( __DIR__ ) . '/inc/ce-theme-options.php' );
check( 'the Reading tab is registered and has fields', false !== strpos( $opts, "'reading'     => [ 'label'" ) && false !== strpos( $opts, "'reading' => ce_reading_tab_fields()" ) );
$fields = ce_reading_tab_fields();
$ids    = array_column( $fields, 'id' );
check( 'every field has a unique id', count( $ids ) === count( array_unique( $ids ) ) );
check( 'colour defaults are valid hex', array_reduce( array_filter( $fields, static function ( $f ) { return 'color' === $f['type']; } ), static function ( $c, $f ) { return $c && '' !== sanitize_hex_color( $f['default'] ); }, true ) );
check( 'each feature steps aside for its plugin',
	false !== strpos( (string) file_get_contents( dirname( __DIR__ ) . '/inc/ce-abstract-box.php' ), "defined( 'ABSTRACT_BOX_VERSION' )" )
	&& false !== strpos( (string) file_get_contents( dirname( __DIR__ ) . '/inc/ce-citation.php' ), "defined( 'CITEPRESS_VERSION' )" )
	&& false !== strpos( (string) file_get_contents( dirname( __DIR__ ) . '/inc/ce-endmark.php' ), "class_exists( 'Endmark_Plugin' )" ) );

echo $fail ? "\n$fail failed\n" : "\nAll passed\n";
exit( $fail ? 1 : 0 );
