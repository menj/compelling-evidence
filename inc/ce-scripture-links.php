<?php
/**
 * Bible references link to The Bible Exposed (thebible.exposed).
 *
 * A reference such as "John 14:16", "1 John 5:7-8" or "Matthew 25:31 to 46" in
 * article text becomes a link to the chapter page with the verse anchor
 * (https://thebible.exposed/bible/john/14/#v16). A range or a later
 * "; 12:32" links to its first verse. The stored text never changes: the
 * links are added as the content renders, so every article, old or new, gets
 * them without a re-import.
 *
 * Text inside links, headings, code, pre, script, style and textarea is left
 * alone, so a reference already linked stays as the author linked it and a
 * heading's text and anchor never change (the rule every auto-linker here
 * follows). Quotation cites and table cells are linked. Qur'an references
 * are never matched: only the sixty-six books of the Bible and their usual
 * abbreviations, and only when a chapter:verse follows the name.
 *
 * The book slugs are the ones the site's own data uses (the TBE theme).
 *
 * @package compelling-evidence
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! defined( 'CE_BIBLE_BASE_URL' ) ) {
    define( 'CE_BIBLE_BASE_URL', 'https://thebible.exposed/bible/' );
}

/**
 * Book slug => the names a reference may use (no trailing full stop).
 *
 * @return array<string,string[]>
 */
function ce_bible_books() {
    return array(
        'genesis'         => array( 'Genesis', 'Gen' ),
        'exodus'          => array( 'Exodus', 'Exod' ),
        'leviticus'       => array( 'Leviticus', 'Lev' ),
        'numbers'         => array( 'Numbers', 'Num' ),
        'deuteronomy'     => array( 'Deuteronomy', 'Deut' ),
        'joshua'          => array( 'Joshua', 'Josh' ),
        'judges'          => array( 'Judges', 'Judg' ),
        'ruth'            => array( 'Ruth' ),
        '1-samuel'        => array( '1 Samuel', '1 Sam' ),
        '2-samuel'        => array( '2 Samuel', '2 Sam' ),
        '1-kings'         => array( '1 Kings', '1 Kgs' ),
        '2-kings'         => array( '2 Kings', '2 Kgs' ),
        '1-chronicles'    => array( '1 Chronicles', '1 Chron' ),
        '2-chronicles'    => array( '2 Chronicles', '2 Chron' ),
        'ezra'            => array( 'Ezra' ),
        'nehemiah'        => array( 'Nehemiah', 'Neh' ),
        'esther'          => array( 'Esther', 'Esth' ),
        'job'             => array( 'Job' ),
        'psalms'          => array( 'Psalms', 'Psalm', 'Ps' ),
        'proverbs'        => array( 'Proverbs', 'Prov' ),
        'ecclesiastes'    => array( 'Ecclesiastes', 'Eccl' ),
        'song-of-solomon' => array( 'Song of Solomon', 'Song of Songs' ),
        'isaiah'          => array( 'Isaiah', 'Isa' ),
        'jeremiah'        => array( 'Jeremiah', 'Jer' ),
        'lamentations'    => array( 'Lamentations', 'Lam' ),
        'ezekiel'         => array( 'Ezekiel', 'Ezek' ),
        'daniel'          => array( 'Daniel', 'Dan' ),
        'hosea'           => array( 'Hosea', 'Hos' ),
        'joel'            => array( 'Joel' ),
        'amos'            => array( 'Amos' ),
        'obadiah'         => array( 'Obadiah', 'Obad' ),
        'jonah'           => array( 'Jonah' ),
        'micah'           => array( 'Micah' ),
        'nahum'           => array( 'Nahum' ),
        'habakkuk'        => array( 'Habakkuk' ),
        'zephaniah'       => array( 'Zephaniah', 'Zeph' ),
        'haggai'          => array( 'Haggai' ),
        'zechariah'       => array( 'Zechariah', 'Zech' ),
        'malachi'         => array( 'Malachi' ),
        'matthew'         => array( 'Matthew', 'Matt' ),
        'mark'            => array( 'Mark' ),
        'luke'            => array( 'Luke' ),
        'john'            => array( 'John' ),
        'acts'            => array( 'Acts' ),
        'romans'          => array( 'Romans', 'Rom' ),
        '1-corinthians'   => array( '1 Corinthians', '1 Cor' ),
        '2-corinthians'   => array( '2 Corinthians', '2 Cor' ),
        'galatians'       => array( 'Galatians', 'Gal' ),
        'ephesians'       => array( 'Ephesians', 'Eph' ),
        'philippians'     => array( 'Philippians', 'Phil' ),
        'colossians'      => array( 'Colossians' ),
        '1-thessalonians' => array( '1 Thessalonians', '1 Thess' ),
        '2-thessalonians' => array( '2 Thessalonians', '2 Thess' ),
        '1-timothy'       => array( '1 Timothy', '1 Tim' ),
        '2-timothy'       => array( '2 Timothy', '2 Tim' ),
        'titus'           => array( 'Titus' ),
        'philemon'        => array( 'Philemon', 'Philem' ),
        'hebrews'         => array( 'Hebrews', 'Heb' ),
        'james'           => array( 'James', 'Jas' ),
        '1-peter'         => array( '1 Peter', '1 Pet' ),
        '2-peter'         => array( '2 Peter', '2 Pet' ),
        '1-john'          => array( '1 John' ),
        '2-john'          => array( '2 John' ),
        '3-john'          => array( '3 John' ),
        'jude'            => array( 'Jude' ),
        'revelation'      => array( 'Revelation', 'Rev' ),
    );
}

/**
 * The book name as written (without a trailing full stop) to its slug.
 *
 * @param string $name Book name, for example "1 Cor" or "Song of Songs".
 * @return string Slug, or '' when the name is not a book.
 */
function ce_bible_book_slug( $name ) {
    static $map = null;
    if ( null === $map ) {
        $map = array();
        foreach ( ce_bible_books() as $slug => $names ) {
            foreach ( $names as $n ) {
                $map[ $n ] = $slug;
            }
        }
    }
    $name = preg_replace( '/\s+/u', ' ', trim( $name, " \t\n\r\0\x0B." ) );
    return isset( $map[ $name ] ) ? $map[ $name ] : '';
}

/**
 * Address of a verse on The Bible Exposed.
 *
 * @param string $slug    Book slug.
 * @param int    $chapter Chapter.
 * @param int    $verse   Verse (0 for the chapter alone).
 * @return string
 */
function ce_bible_verse_url( $slug, $chapter, $verse = 0 ) {
    $url = CE_BIBLE_BASE_URL . $slug . '/' . (int) $chapter . '/';
    return $verse > 0 ? $url . '#v' . (int) $verse : $url;
}

/**
 * The pattern that finds a reference, with an optional run of "; 12:32"
 * continuations in the same book.
 *
 * @return string
 */
function ce_bible_reference_pattern() {
    static $re = null;
    if ( null !== $re ) {
        return $re;
    }
    $names = array();
    foreach ( ce_bible_books() as $list ) {
        foreach ( $list as $n ) {
            $names[] = $n;
        }
    }
    usort(
        $names,
        static function ( $a, $b ) {
            return strlen( $b ) - strlen( $a );
        }
    );
    $space = '(?:[\s\x{00A0}]|&nbsp;|&#160;)+';
    $book  = implode(
        '|',
        array_map(
            static function ( $n ) use ( $space ) {
                return str_replace( ' ', $space, preg_quote( $n, '/' ) );
            },
            $names
        )
    );
    $dash  = '(?:[-\x{2013}\x{2014}]|&#8211;|&#8212;|&ndash;|&mdash;)';
    $range = '(?:\s?' . $dash . '\s?\d{1,3}(?::\d{1,3})?|\s(?:to|through)\s\d{1,3})?';
    $re    = '/(?<![\p{L}\p{N}])'
        . '(?<main>(?<book>' . $book . ')\.?' . $space . '(?<ch>\d{1,3}):(?<v>\d{1,3})' . $range . ')'
        . '(?<more>(?:;\s?\d{1,3}:\d{1,3}' . $range . ')*)'
        . '(?![\p{L}\p{N}])/u';
    return $re;
}

/**
 * One link, opening The Bible Exposed. Its accessible name is the full
 * reference (with the book, even where the shown text is a bare 12:32) and
 * says that the link opens in a new tab.
 *
 * @param string $text    Text shown (already HTML).
 * @param string $slug    Book slug.
 * @param int    $chapter Chapter.
 * @param int    $verse   First verse.
 * @param string $label   Reference for the accessible name; the shown text when empty.
 * @return string
 */
function ce_bible_link( $text, $slug, $chapter, $verse, $label = '' ) {
    $label = html_entity_decode( '' === $label ? $text : $label, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $label = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $label ) ) . ' ' . ce_bible_new_tab_note();
    return '<a class="ce-scripture-ref" href="' . esc_url( ce_bible_verse_url( $slug, $chapter, $verse ) )
        . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $label ) . '">' . $text . '</a>';
}

/**
 * The note that completes a link's accessible name.
 *
 * @return string
 */
function ce_bible_new_tab_note() {
    return '(opens in a new tab)';
}

/**
 * Link every Bible reference in one run of text (no tags).
 *
 * @param string $text Text between tags.
 * @return string
 */
function ce_bible_link_text( $text ) {
    if ( ! preg_match( '/\d:\d/', $text ) ) {
        return $text;
    }
    $out = preg_replace_callback(
        ce_bible_reference_pattern(),
        static function ( $m ) {
            $name = html_entity_decode( $m['book'], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
            $slug = ce_bible_book_slug( $name );
            if ( '' === $slug ) {
                return $m[0];
            }
            $html = ce_bible_link( $m['main'], $slug, (int) $m['ch'], (int) $m['v'] );
            $book = trim( $name, " \t\n\r\0\x0B." );
            if ( '' !== $m['more'] ) {
                $html .= preg_replace_callback(
                    '/;(\s?)(\d{1,3}):(\d{1,3})([^;]*)/u',
                    static function ( $c ) use ( $slug, $book ) {
                        $shown = $c[2] . ':' . $c[3] . $c[4];
                        return ';' . $c[1] . ce_bible_link( $shown, $slug, (int) $c[2], (int) $c[3], $book . ' ' . $shown );
                    },
                    $m['more']
                );
            }
            return $html;
        },
        $text
    );
    return null === $out ? $text : $out;
}

/**
 * Link the Bible references in a piece of HTML.
 *
 * @param string $html Post content.
 * @return string
 */
function ce_link_bible_references( $html ) {
    if ( ! is_string( $html ) || '' === $html || ! preg_match( '/\d:\d/', $html ) ) {
        return $html;
    }
    if ( ! apply_filters( 'ce_scripture_links_enabled', true ) ) {
        return $html;
    }
    $parts = preg_split( '/(<(?:[^>"\']|"[^"]*"|\'[^\']*\')*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
    if ( false === $parts ) {
        return $html;
    }
    $skip = 0;
    foreach ( $parts as $i => $part ) {
        if ( '' === $part ) {
            continue;
        }
        if ( '<' === $part[0] ) {
            if ( preg_match( '#^<(/?)(a|h[1-6]|script|style|code|pre|textarea)\b#i', $part, $t ) ) {
                $skip += '/' === $t[1] ? -1 : 1;
                $skip  = max( 0, $skip );
            }
            continue;
        }
        if ( 0 === $skip ) {
            $parts[ $i ] = ce_bible_link_text( $part );
        }
    }
    return implode( '', $parts );
}
add_filter( 'the_content', 'ce_link_bible_references', 19 );
