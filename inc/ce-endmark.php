<?php
/**
 * The end mark: a small symbol that closes the last paragraph.
 *
 * Ported into the theme from the Endmark plugin, on by default. It goes inside
 * the last paragraph of an article, reader question or post, so it sits at the
 * end of the last line. CE Theme Options, Reading sets the symbol, the colour,
 * the shortest piece and whether phones see it.
 *
 * Steps aside while the Endmark plugin is active.
 *
 * @package CE_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The post types that carry the mark.
 *
 * @return string[]
 */
function ce_endmark_types() {
	return (array) apply_filters( 'ce_endmark_types', array( 'post', 'ce_article', 'ce_question' ) );
}

/**
 * Whether the mark is wanted on the page being viewed.
 *
 * @return bool
 */
function ce_endmark_applies() {
	if ( ! ce_reading( 'endmark_on' ) || class_exists( 'Endmark_Plugin' ) || is_feed() ) {
		return false;
	}
	return is_singular( ce_endmark_types() );
}

/**
 * Put the symbol inside the last paragraph.
 *
 * @param string $html Rendered text.
 * @return string
 */
function ce_endmark_insert( $html ) {
	$html = (string) $html;
	$pos  = strripos( $html, '</p>' );
	if ( false === $pos ) {
		return $html;
	}
	$symbol = (string) ce_reading( 'endmark_symbol' );
	$mark   = ' <span class="ce-endmark" aria-hidden="true">' . esc_html( $symbol ) . '</span>';
	return substr( $html, 0, $pos ) . $mark . substr( $html, $pos );
}

/**
 * The_content filter.
 *
 * @param string $content Rendered text.
 * @return string
 */
function ce_endmark_filter( $content ) {
	if ( ! ce_endmark_applies() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$min = (int) ce_reading( 'endmark_min_words' );
	if ( $min > 0 && str_word_count( wp_strip_all_tags( (string) $content ) ) < $min ) {
		return $content;
	}
	return ce_endmark_insert( (string) $content );
}
add_filter( 'the_content', 'ce_endmark_filter', 40 );
