<?php
/**
 * Every article carries at least one pullquote, taken from its own text.
 *
 * Run: php tests/pullquote-test.php
 */

if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
function add_filter() {}
function add_action() {}
function wptexturize( $s ) { return $s; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }

$root = dirname( __DIR__ );
require $root . '/inc/ce-pullquote.php';

$fail = 0;
function check( $ok, $what ) {
	global $fail;
	if ( ! $ok ) {
		echo "FAIL: $what\n";
		$fail = 1;
	}
}

$chosen = json_decode( file_get_contents( $root . '/inc/data/pullquotes.json' ), true );
foreach ( glob( $root . '/inc/articles/batch-*.json' ) as $file ) {
	foreach ( json_decode( file_get_contents( $file ), true )['articles'] as $article ) {
		$pick = $chosen[ $article['slug'] ] ?? null;
		check( null !== $pick, 'no quote for ' . $article['slug'] );
		if ( $pick ) {
			check( false !== strpos( ce_pullquote_plain( $article['content'] ), ce_pullquote_plain( $pick[0] ) ), 'quote not in ' . $article['slug'] );
			check( '' === $pick[1] || false !== strpos( $pick[0], $pick[1] ), 'bold words not in quote: ' . $article['slug'] );
		}
	}
}

$content = "<p>Lead.</p><p>Critics argue that the whole of this faith rests upon nothing more than social pressure and habit.</p>"
	. '<p>A person who examines the sources with patience is doing what the sources themselves ask of a reader.</p>';
check( 0 === strpos( ce_pullquote_pick( $content ), 'A person who examines' ), 'fallback skips a reported objection' );

$html = '<p>One.</p><blockquote><p>Inside.</p></blockquote><p>Two.</p><p>Three.</p>';
check( '<p>One.</p><figure></figure><blockquote><p>Inside.</p></blockquote><p>Two.</p><p>Three.</p>' === ce_pullquote_insert( $html, '<figure></figure>', 'Three.' ), 'figure sits between top-level paragraphs' );

$past = '<p>Lead.</p><p>Freud argued that God is an idealised father figure produced by human needs projected onto the cosmos.</p>'
	. '<ul><li>One<ul><li>Two</li></ul> A line left inside the outer list that is long enough to be taken as a paragraph here.</li></ul>';
check( '' === ce_pullquote_pick( $past ), 'fallback skips a past claim and a nested list' );
foreach ( array( 'asserting', 'contending', 'maintaining', 'insisting', 'writing' ) as $verb ) {
	check( '' === ce_pullquote_pick( "<p>Lead.</p><p>A writer {$verb} that faith is only habit has a great many patient followers in every generation.</p>" ), "fallback skips $verb" );
}
$three = '<p>One.</p><p>Quoted.</p><p>Three.</p>';
check( $three . '<figure></figure>' === ce_pullquote_insert( $three, '<figure></figure>', 'Quoted.' ), 'figure keeps clear of its source paragraph' );

$figure = ce_pullquote_markup( 'A plain sentence with bold words in it.', 'bold words' );
check( false !== strpos( $figure, '<strong>bold words</strong>' ) && ! preg_match( '/<p\b/', $figure ), 'markup' );

echo $fail ? "pullquote: FAILED\n" : "pullquote: OK\n";
exit( $fail );
