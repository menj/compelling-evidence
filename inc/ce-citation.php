<?php
/**
 * The citation box: how to cite this page, in 20 styles.
 *
 * Ported into the theme from the CitePress plugin, on by default. It prints at
 * the foot of articles, reader questions and posts (switch: CE Theme
 * Options, Reading) and answers the [cite] shortcode anywhere. The author of
 * every citation is the site name, never a person. Six file exports (BibTeX,
 * RIS, EndNote, CSL JSON, CFF, Dublin Core) are built in the browser by
 * assets/js/ce-citation.js from the data the box carries.
 *
 * Not carried over from the plugin: its analytics, its inline and bibliography
 * shortcodes, and its extra meta tags.
 *
 * Steps aside while the CitePress plugin is active.
 *
 * @package CE_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * The styles: id => name, full name and template. Filter: ce_citation_formats.
 *
 * @return array<string,array{name:string,full:string,template:string}>
 */
function ce_citation_formats() {
	static $formats = null;
	if ( null === $formats ) {
		$raw     = file_get_contents( get_stylesheet_directory() . '/inc/data/ce-citation-formats.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file.
		$decoded = is_string( $raw ) ? json_decode( $raw, true ) : null;
		$formats = (array) apply_filters( 'ce_citation_formats', is_array( $decoded ) ? $decoded : array() );
	}
	return $formats;
}

/**
 * The file exports.
 *
 * @return array<string,array{label:string}>
 */
function ce_citation_exports() {
	return array(
		'bibtex'      => array( 'label' => 'BibTeX' ),
		'ris'         => array( 'label' => 'RIS' ),
		'endnote'     => array( 'label' => 'EndNote' ),
		'csl-json'    => array( 'label' => 'CSL JSON' ),
		'cff'         => array( 'label' => 'CFF' ),
		'dublin-core' => array( 'label' => 'Dublin Core' ),
	);
}

/**
 * The post types that get the box without a shortcode.
 *
 * @return string[]
 */
function ce_citation_types() {
	return (array) apply_filters( 'ce_citation_types', array( 'post', 'ce_article', 'ce_question' ) );
}

/**
 * Whether the box can appear on the page being viewed.
 *
 * @return bool
 */
function ce_citation_on_this_page() {
	if ( ! ce_reading( 'citation_on' ) || defined( 'CITEPRESS_VERSION' ) || ! is_singular() ) {
		return false;
	}
	return ( ce_reading( 'citation_auto' ) && is_singular( ce_citation_types() ) ) || ce_reading_has_shortcode( 'cite' );
}

/**
 * The words that fill a template.
 *
 * @param WP_Post $post The page cited.
 * @return array<string,string> Placeholder (with braces) => value, ready to print.
 */
function ce_citation_values( $post ) {
	$title  = wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES );
	$url    = (string) get_permalink( $post );
	$ts     = (int) get_post_time( 'U', true, $post );
	$author = (string) apply_filters( 'ce_citation_author', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $post );
	$now    = time();
	return array(
		'{author}'               => esc_html( $author ),
		'{sitename}'             => esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		'{title}'                => esc_html( $title ),
		'{date}'                 => esc_html( wp_date( get_option( 'date_format' ), $now ) ),
		'{date_dmy}'             => esc_html( wp_date( 'j F Y', $now ) ),
		'{publication_date}'     => esc_html( wp_date( get_option( 'date_format' ), $ts ) ),
		'{publication_date_dmy}' => esc_html( wp_date( 'j F Y', $ts ) ),
		'{publication_year}'     => esc_html( wp_date( 'Y', $ts ) ),
		'{permalink}'            => '<a href="' . esc_url( $url ) . '">' . esc_html( $url ) . '</a>',
		'{permalink_url}'        => esc_url( $url ),
		'{language}'             => esc_html( substr( get_locale(), 0, 2 ) ),
	);
}

/**
 * One citation, as safe HTML.
 *
 * @param string  $id   Style id.
 * @param WP_Post $post The page cited.
 * @return string Empty when the style is unknown.
 */
function ce_citation_text( $id, $post ) {
	$formats = ce_citation_formats();
	if ( ! isset( $formats[ $id ] ) ) {
		return '';
	}
	$html = strtr( (string) $formats[ $id ]['template'], ce_citation_values( $post ) );
	return wp_kses( $html, array( 'em' => array(), 'a' => array( 'href' => array() ) ) );
}

/**
 * The box.
 *
 * @param array $args style (opening style id), formats (ids to offer), copy, exports (ids), post (WP_Post).
 * @return string
 */
function ce_citation_box( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'style'   => (string) ce_reading( 'citation_style' ),
			'formats' => (array) ce_reading( 'citation_formats' ),
			'copy'    => (bool) ce_reading( 'citation_copy' ),
			'exports' => (array) ce_reading( 'citation_exports' ),
			'post'    => get_post(),
		)
	);
	$post    = $args['post'];
	$formats = ce_citation_formats();
	if ( ! $post instanceof WP_Post || ! $formats ) {
		return '';
	}
	$offered = array_values( array_intersect( array_keys( $formats ), array_map( 'sanitize_key', (array) $args['formats'] ) ) );
	if ( ! $offered ) {
		return '';
	}
	$open    = in_array( $args['style'], $offered, true ) ? $args['style'] : $offered[0];
	$exports = array_values( array_intersect( array_keys( ce_citation_exports() ), array_map( 'sanitize_key', (array) $args['exports'] ) ) );
	static $n = 0;
	$uid     = 'ce-cite-' . ( ++$n );

	$data = array(
		'title'    => wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES ),
		'author'   => (string) apply_filters( 'ce_citation_author', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $post ),
		'site'     => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		'url'      => (string) get_permalink( $post ),
		'year'     => (string) get_post_time( 'Y', true, $post ),
		'iso'      => (string) get_post_time( 'Y-m-d', true, $post ),
		'language' => substr( get_locale(), 0, 2 ),
	);

	$html  = '<section class="ce-citation" aria-labelledby="' . esc_attr( $uid ) . '-title" data-ce-citation="' . esc_attr( (string) wp_json_encode( $data ) ) . '">';
	$html .= '<h2 class="ce-citation__title" id="' . esc_attr( $uid ) . '-title">' . esc_html__( 'Cite this page', 'compelling-evidence' ) . '</h2>';
	if ( count( $offered ) > 1 ) {
		$html .= '<p class="ce-citation__pick"><label for="' . esc_attr( $uid ) . '-style">' . esc_html__( 'Style', 'compelling-evidence' ) . '</label> <select id="' . esc_attr( $uid ) . '-style" data-ce-cite-style hidden>';
		foreach ( $offered as $id ) {
			$html .= '<option value="' . esc_attr( $id ) . '"' . selected( $id, $open, false ) . '>' . esc_html( $formats[ $id ]['name'] ) . '</option>';
		}
		$html .= '</select></p>';
	}
	foreach ( $offered as $id ) {
		$html .= '<p class="ce-citation__text" data-format="' . esc_attr( $id ) . '"' . ( $id === $open ? '' : ' hidden' ) . '>' . ce_citation_text( $id, $post ) . '</p>';
	}
	if ( $args['copy'] || $exports ) {
		$html .= '<div class="ce-citation__actions">';
		if ( $args['copy'] ) {
			$html .= '<button type="button" class="ce-citation__button" data-ce-cite-copy data-done="' . esc_attr__( 'Copied', 'compelling-evidence' ) . '" hidden>' . esc_html__( 'Copy', 'compelling-evidence' ) . '</button>';
		}
		foreach ( $exports as $id ) {
			$html .= '<button type="button" class="ce-citation__button" data-ce-cite-export="' . esc_attr( $id ) . '" hidden>' . esc_html( ce_citation_exports()[ $id ]['label'] ) . '</button>';
		}
		$html .= '<span class="ce-citation__status" data-ce-cite-status role="status"></span></div>';
	}
	return $html . '</section>';
}

/**
 * Print the box where a template places it, when the switch allows.
 */
function ce_the_citation() {
	if ( ce_reading( 'citation_on' ) && ce_reading( 'citation_auto' ) && ! defined( 'CITEPRESS_VERSION' ) && is_singular( ce_citation_types() ) ) {
		echo ce_citation_box(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	}
}

/**
 * The [cite] shortcode: style, formats, exports, show_copy and show_export.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function ce_citation_shortcode( $atts = array() ) {
	if ( ! ce_reading( 'citation_on' ) ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'style'          => '',
			'formats'        => '',
			'exclude_formats' => '',
			'show_copy'      => '',
			'show_export'    => '',
			'page'           => '',
		),
		$atts,
		'cite'
	);
	$args = array();
	if ( '' !== $atts['style'] ) {
		$args['style'] = sanitize_key( $atts['style'] );
	}
	$list = '' !== $atts['formats'] ? array_map( 'sanitize_key', explode( ',', (string) $atts['formats'] ) ) : (array) ce_reading( 'citation_formats' );
	if ( '' !== $atts['exclude_formats'] ) {
		$list = array_diff( $list, array_map( 'sanitize_key', explode( ',', (string) $atts['exclude_formats'] ) ) );
	}
	$args['formats'] = $list;
	if ( '' !== $atts['show_copy'] ) {
		$args['copy'] = filter_var( $atts['show_copy'], FILTER_VALIDATE_BOOLEAN );
	}
	if ( '' !== $atts['show_export'] && ! filter_var( $atts['show_export'], FILTER_VALIDATE_BOOLEAN ) ) {
		$args['exports'] = array();
	}
	if ( '' !== $atts['page'] ) {
		$page = get_post( absint( $atts['page'] ) );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			$args['post'] = $page;
		}
	}
	return ce_citation_box( $args );
}

/**
 * Register the shortcode, unless the plugin does.
 */
function ce_citation_register() {
	if ( defined( 'CITEPRESS_VERSION' ) ) {
		return;
	}
	add_shortcode( 'cite', 'ce_citation_shortcode' );
}
add_action( 'init', 'ce_citation_register' );
