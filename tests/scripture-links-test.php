<?php
/**
 * Test of the Bible reference links (inc/ce-scripture-links.php): the address
 * of a verse, ranges, continuations, skipped regions, the Qur'an left alone,
 * and every reference in the article data.
 *
 * Run: php tests/scripture-links-test.php
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}
define( 'ABSPATH', '/' );
$GLOBALS['hooks'] = [];
function add_filter( $h, $f, $p = 10 ) { $GLOBALS['hooks'][ $h ][] = $f; }
function apply_filters( $h, $v ) { return isset( $GLOBALS['off'] ) && 'ce_scripture_links_enabled' === $h ? false : $v; }
function esc_url( $u ) { return $u; }
function esc_attr( $u ) { return htmlspecialchars( $u, ENT_QUOTES, 'UTF-8' ); }

require dirname( __DIR__ ) . '/inc/ce-scripture-links.php';

$fail = 0;
function check( $label, $ok ) { global $fail; echo ( $ok ? 'ok   ' : 'FAIL ' ) . $label . "\n"; if ( ! $ok ) $fail++; }
function link_for( $text, $href, $label = null ) {
	$label = null === $label ? html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : $label;
	$label = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $label ) );
	return '<a class="ce-scripture-ref" href="' . $href . '" target="_blank" rel="noopener" aria-label="' . $label . ' (opens in a new tab)">' . $text . '</a>';
}
$base = 'https://thebible.exposed/bible/';

check( 'the filter is on the_content', in_array( 'ce_link_bible_references', $GLOBALS['hooks']['the_content'] ?? [], true ) );
check( 'verse address', ce_bible_verse_url( 'john', 3, 16 ) === $base . 'john/3/#v16' );
check( 'chapter address', ce_bible_verse_url( 'john', 3 ) === $base . 'john/3/' );

$out = ce_link_bible_references( '<p>See John 14:16 here.</p>' );
check( 'a single verse', $out === '<p>See ' . link_for( 'John 14:16', $base . 'john/14/#v16' ) . ' here.</p>' );

$out = ce_link_bible_references( '<p>(1 John 5:7-8)</p>' );
check( 'a numbered book and a range link to the first verse', $out === '<p>(' . link_for( '1 John 5:7-8', $base . '1-john/5/#v7' ) . ')</p>' );

$out = ce_link_bible_references( '<p>(Matthew 25:31 to 46)</p>' );
check( '"to" ranges stay in the link text', $out === '<p>(' . link_for( 'Matthew 25:31 to 46', $base . 'matthew/25/#v31' ) . ')</p>' );

$out = ce_link_bible_references( '<p>(Deuteronomy 4:2; 12:32)</p>' );
check( 'a continuation links its own verse in the same book',
	$out === '<p>(' . link_for( 'Deuteronomy 4:2', $base . 'deuteronomy/4/#v2' ) . '; ' . link_for( '12:32', $base . 'deuteronomy/12/#v32', 'Deuteronomy 12:32' ) . ')</p>' );

$out = ce_link_bible_references( '<p>1&nbsp;Cor. 15:3&#8211;5 and Rev 22:18</p>' );
check( 'entities, abbreviations and a full stop',
	$out === '<p>' . link_for( '1&nbsp;Cor. 15:3&#8211;5', $base . '1-corinthians/15/#v3' ) . ' and ' . link_for( 'Rev 22:18', $base . 'revelation/22/#v18' ) . '</p>' );

$out = ce_link_bible_references( '<blockquote><p>"x"</p><cite>Deuteronomy 18:18 (King James Version)</cite></blockquote>' );
check( 'a cite line', false !== strpos( $out, '<cite>' . link_for( 'Deuteronomy 18:18', $base . 'deuteronomy/18/#v18' ) . ' (King James Version)</cite>' ) );

$out = ce_link_bible_references( '<h2>Revelation 22:18 and the closed canon</h2><table><tr><th>Matthew 7:21</th></tr></table>' );
check( 'a heading is left alone and a table cell links', 1 === substr_count( $out, 'class="ce-scripture-ref"' ) && false !== strpos( $out, '<h2>Revelation 22:18 and the closed canon</h2>' ) );

$already = '<p><a href="/x">John 3:16</a> <code>John 3:16</code> <pre>John 3:16</pre></p>';
check( 'text inside links, code and pre is left alone', ce_link_bible_references( $already ) === $already );

$quran = '<p>Quran 3:16 and Surah 2:255 and Q 4:82</p>';
check( 'the Qur\'an is never linked', ce_link_bible_references( $quran ) === $quran );

$tag = '<p title="a > John 3:16">x</p><img alt="Mark 4:2 > Luke 1:1" src="a.png"> <p>Luke 1:1</p>';
$out = ce_link_bible_references( $tag );
check( 'a ">" inside a quoted attribute does not break the tag',
	0 === strpos( $out, '<p title="a > John 3:16">x</p><img alt="Mark 4:2 > Luke 1:1" src="a.png"> <p>' ) && 1 === substr_count( $out, 'class="ce-scripture-ref"' ) );

$out = ce_link_bible_references( "<p>John\n3:16 and John  3:17</p>" );
check( 'a newline or repeated spaces between book and chapter', 2 === substr_count( $out, 'class="ce-scripture-ref"' ) );

$plain = '<p>In 2026 at 10:30 the Mark of the beast: chapter 3, verse 16. Job done. Acts of kindness.</p>';
check( 'names without chapter:verse stay plain', ce_link_bible_references( $plain ) === $plain );

$once = ce_link_bible_references( '<p>John 3:16</p>' );
check( 'a second pass changes nothing', ce_link_bible_references( $once ) === $once );

check( 'the 66 books are listed', count( ce_bible_books() ) === 66 );
check( 'a name maps to its slug', 'song-of-solomon' === ce_bible_book_slug( 'Song of Songs' ) && '1-john' === ce_bible_book_slug( '1 John' ) && '' === ce_bible_book_slug( 'Surah' ) );

$GLOBALS['off'] = true;
check( 'the switch turns it off', '<p>John 3:16</p>' === ce_link_bible_references( '<p>John 3:16</p>' ) );
unset( $GLOBALS['off'] );

// Every reference in the article data outside a heading links, and each link keeps the text it replaced.
$sp    = '(?:[\s\x{00A0}]|&nbsp;|&#160;)+';
$pat   = '/(?<![\p{L}\p{N}])(?:' . implode( '|', array_map( static function ( $n ) use ( $sp ) { return str_replace( ' ', $sp, preg_quote( $n, '/' ) ); }, array_merge( ...array_values( ce_bible_books() ) ) ) ) . ')\.?' . $sp . '\d{1,3}:\d{1,3}/u';
$found = 0;
$bad   = [];
foreach ( glob( dirname( __DIR__ ) . '/inc/articles/batch-*.json' ) as $file ) {
	$walk = function ( $o ) use ( &$walk, &$found, &$bad, $pat, $file ) {
		if ( is_array( $o ) ) {
			foreach ( $o as $k => $v ) {
				if ( 'content' === $k && is_string( $v ) ) {
					$n = preg_match_all( $pat, strip_tags( preg_replace( '#<h[1-6]\b.*?</h[1-6]>#is', '', $v ) ) ); // Headings are never linked.
					$l = ce_link_bible_references( $v );
					// Count only the links whose own text is a book-led reference, so a
					// continuation link ("; 12:32") cannot stand in for a missed one.
					preg_match_all( '#<a class="ce-scripture-ref"[^>]*>(.*?)</a>#s', $l, $anchors );
					$c = 0;
					foreach ( $anchors[1] as $a ) {
						$c += preg_match( $pat, $a );
					}
					$found += $n;
					if ( $c !== $n ) { $bad[] = basename( $file ); }
					if ( strip_tags( $l ) !== strip_tags( $v ) ) { $bad[] = basename( $file ) . ' text changed'; }
				} else {
					$walk( $v );
				}
			}
		}
	};
	$walk( json_decode( (string) file_get_contents( $file ), true ) );
}
check( 'the article data holds references outside headings (' . $found . ')', $found >= 20 );
check( 'every reference outside a heading in the article data links and no text changes' . ( $bad ? ' [' . implode( ', ', array_unique( $bad ) ) . ']' : '' ), ! $bad );

echo $fail ? "\n$fail failed\n" : "\nAll passed\n";
exit( $fail ? 1 : 0 );
