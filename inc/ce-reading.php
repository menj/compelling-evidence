<?php
/**
 * Reading: the abstract box, the citation box and the end mark.
 *
 * Three small features that began as separate plugins and now belong to the
 * theme, all on by default. This file holds what they share: the settings, the
 * stylesheets and the script, and the Reading tab of CE Theme Options. The
 * features live in inc/ce-abstract-box.php, inc/ce-citation.php and
 * inc/ce-endmark.php.
 *
 * Each setting is its own option, as on the other tabs. Colours start at the
 * theme's own palette.
 *
 * @package CE_Theme
 * @since   2.23.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * The abstract box styles: value => label.
 *
 * @return array<string,string>
 */
function ce_abstract_styles(): array {
	return [
		'modern'    => __( 'Modern', 'compelling-evidence' ),
		'academic'  => __( 'Academic', 'compelling-evidence' ),
		'minimal'   => __( 'Minimal', 'compelling-evidence' ),
		'card'      => __( 'Card', 'compelling-evidence' ),
		'ruled'     => __( 'Ruled', 'compelling-evidence' ),
		'editorial' => __( 'Editorial', 'compelling-evidence' ),
		'summary'   => __( 'Summary', 'compelling-evidence' ),
		'bulletin'  => __( 'Bulletin', 'compelling-evidence' ),
	];
}

/**
 * The font stacks the abstract box can use. 'theme' follows the theme.
 *
 * @return array<string,array{label:string,stack:string}>
 */
function ce_abstract_fonts(): array {
	return [
		'theme'     => [ 'label' => __( 'Theme interface face', 'compelling-evidence' ), 'stack' => '' ],
		'reading'   => [ 'label' => __( 'Theme reading face', 'compelling-evidence' ), 'stack' => 'var(--font-reading)' ],
		'heading'   => [ 'label' => __( 'Theme heading face', 'compelling-evidence' ), 'stack' => 'var(--font-heading)' ],
		'humanist'  => [ 'label' => __( 'Humanist', 'compelling-evidence' ), 'stack' => "Seravek, 'Gill Sans Nova', Ubuntu, Calibri, sans-serif" ],
		'monospace' => [ 'label' => __( 'Monospace', 'compelling-evidence' ), 'stack' => "ui-monospace, 'Cascadia Code', Menlo, Consolas, monospace" ],
		'system'    => [ 'label' => __( 'System', 'compelling-evidence' ), 'stack' => 'system-ui, -apple-system, Segoe UI, sans-serif' ],
	];
}

/**
 * The end mark symbols.
 *
 * @return string[]
 */
function ce_endmark_symbols(): array {
	return [ '∎', '◆', '❧', '■', '●', '※', '❖', '◾', '▪', '#' ];
}

/**
 * The settings: key => option name and default. The two lists of styles and
 * exports are built from one checkbox each, below.
 *
 * @return array<string,array{0:string,1:string}>
 */
function ce_reading_settings(): array {
	return [
		'abstract_on'        => [ 'ce_abstract_enabled', '1' ],
		'abstract_style'     => [ 'ce_abstract_style', 'modern' ],
		'abstract_font'      => [ 'ce_abstract_font', 'theme' ],
		'abstract_radius'    => [ 'ce_abstract_radius', '8' ],
		'abstract_accent'    => [ 'ce_abstract_accent', '#e8455a' ],
		'abstract_bg'        => [ 'ce_abstract_bg', '#2a1050' ],
		'abstract_bg_end'    => [ 'ce_abstract_bg_end', '#1a0a2e' ],
		'abstract_text'      => [ 'ce_abstract_text', '#f5f0ff' ],
		'abstract_title'     => [ 'ce_abstract_title', '#ffffff' ],
		'abstract_hover'     => [ 'ce_abstract_hover', '1' ],
		'abstract_schema'    => [ 'ce_abstract_schema', '1' ],
		'citation_on'        => [ 'ce_cite_enabled', '1' ],
		'citation_auto'      => [ 'ce_cite_auto', '1' ],
		'citation_style'     => [ 'ce_cite_style', 'apa' ],
		'citation_copy'      => [ 'ce_cite_copy', '1' ],
		'pullquote_on'       => [ 'ce_pullquote_enabled', '1' ],
		'pullquote_colour'   => [ 'ce_pullquote_color', '#e8455a' ],
		'endmark_on'         => [ 'ce_endmark_enabled', '1' ],
		'endmark_symbol'     => [ 'ce_endmark_symbol', '∎' ],
		'endmark_min_words'  => [ 'ce_endmark_min_words', '0' ],
		'endmark_colour'     => [ 'ce_endmark_color', '#0cd4e0' ],
		'endmark_hide_small' => [ 'ce_endmark_hide_small', '0' ],
	];
}

/**
 * One setting, with its default. The lists come back as arrays of ids.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function ce_reading( string $key ) {
	if ( 'citation_formats' === $key || 'citation_exports' === $key ) {
		$prefix = 'citation_formats' === $key ? 'ce_cite_fmt_' : 'ce_cite_exp_';
		$ids    = array_keys( 'citation_formats' === $key ? ce_citation_formats() : ce_citation_exports() );
		$on     = [];
		foreach ( $ids as $id ) {
			if ( '1' === (string) get_option( $prefix . str_replace( '-', '_', $id ), '1' ) ) {
				$on[] = $id;
			}
		}
		// Every style ticked off would leave a box with nothing in it.
		return ( 'citation_formats' === $key && ! $on ) ? $ids : $on;
	}
	$settings = ce_reading_settings();
	if ( ! isset( $settings[ $key ] ) ) {
		return null;
	}
	$value = get_option( $settings[ $key ][0], $settings[ $key ][1] );
	return is_scalar( $value ) ? $value : $settings[ $key ][1];
}

/**
 * Whether a yes/no setting is on.
 *
 * @param string $key Setting key.
 */
function ce_reading_on( string $key ): bool {
	return '1' === (string) ce_reading( $key );
}

/**
 * Whether Rank Math is printing the structured data.
 */
function ce_reading_rankmath_schema(): bool {
	if ( ! ce_is_rankmath_active() ) {
		return false;
	}
	if ( class_exists( 'RankMath\\Helper' ) && method_exists( 'RankMath\\Helper', 'is_module_active' ) ) {
		return (bool) \RankMath\Helper::is_module_active( 'rich-snippet' );
	}
	return true;
}

/**
 * The inline custom properties for the abstract box, from the saved colours.
 *
 * @return string CSS, or an empty string when every value is the theme's own.
 */
function ce_abstract_inline_css(): string {
	$settings = ce_reading_settings();
	$map      = [
		'abstract_accent' => '--ab-accent-color',
		'abstract_bg'     => '--ab-bg-color',
		'abstract_bg_end' => '--ab-bg-color-end',
		'abstract_text'   => '--ab-text-color',
		'abstract_title'  => '--ab-title-color',
	];
	$css = '';
	foreach ( $map as $key => $property ) {
		$value = sanitize_hex_color( (string) ce_reading( $key ) );
		if ( $value && strtolower( $value ) !== strtolower( $settings[ $key ][1] ) ) {
			$css .= $property . ':' . $value . ';';
		}
	}
	$radius = (int) ce_reading( 'abstract_radius' );
	if ( 8 !== $radius ) {
		$css .= '--ab-border-radius:' . $radius . 'px;';
	}
	$fonts = ce_abstract_fonts();
	$font  = (string) ce_reading( 'abstract_font' );
	if ( isset( $fonts[ $font ] ) && '' !== $fonts[ $font ]['stack'] ) {
		$css .= '--ab-font-family:' . $fonts[ $font ]['stack'] . ';';
	}
	return '' === $css ? '' : ':root{' . $css . '}';
}

/**
 * Whether the post being viewed uses a shortcode.
 *
 * @param string $tag Shortcode tag.
 */
function ce_reading_has_shortcode( string $tag ): bool {
	$post = get_post();
	return $post instanceof WP_Post && has_shortcode( (string) $post->post_content, $tag );
}

/**
 * Stylesheets and the script, only where the page uses them.
 */
function ce_reading_enqueue(): void {
	if ( ! is_singular() ) {
		return;
	}
	$uri = get_stylesheet_directory_uri() . '/assets/';
	$ver = wp_get_theme()->get( 'Version' );
	if ( ce_reading_on( 'abstract_on' ) && ! defined( 'ABSTRACT_BOX_VERSION' ) && ce_reading_has_shortcode( 'abstract' ) ) {
		wp_enqueue_style( 'ce-abstract-box', $uri . 'css/ce-abstract-box.css', [], $ver );
		$inline = ce_abstract_inline_css();
		if ( '' !== $inline ) {
			wp_add_inline_style( 'ce-abstract-box', $inline );
		}
	}
	if ( ce_citation_on_this_page() ) {
		wp_enqueue_style( 'ce-citation', $uri . 'css/ce-citation.css', [], $ver );
		wp_enqueue_script( 'ce-citation', $uri . 'js/ce-citation.js', [], $ver, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	}
	if ( ce_endmark_applies() ) {
		wp_enqueue_style( 'ce-endmark', $uri . 'css/ce-endmark.css', [], $ver );
		$colour = sanitize_hex_color( (string) ce_reading( 'endmark_colour' ) );
		$css    = '';
		if ( $colour && '#0cd4e0' !== strtolower( $colour ) ) {
			$css .= ':root{--ce-endmark-colour:' . $colour . ';}';
		}
		if ( ce_reading_on( 'endmark_hide_small' ) ) {
			$css .= '@media (max-width:600px){.ce-endmark{display:none}}';
		}
		if ( '' !== $css ) {
			wp_add_inline_style( 'ce-endmark', $css );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ce_reading_enqueue', 20 );

/**
 * The Reading tab's fields, for ce_get_tab_fields().
 *
 * @return array<int,array<string,mixed>>
 */
function ce_reading_tab_fields(): array {
	$td      = 'compelling-evidence';
	$formats = [];
	foreach ( ce_citation_formats() as $id => $format ) {
		$formats[ $id ] = $format['name'];
	}
	$fonts = [];
	foreach ( ce_abstract_fonts() as $id => $font ) {
		$fonts[ $id ] = $font['label'];
	}
	$symbols = [];
	foreach ( ce_endmark_symbols() as $symbol ) {
		$symbols[ $symbol ] = $symbol;
	}
	$fields = [
		[ 'id' => 'ce_abstract_enabled', 'label' => __( 'Enable the abstract box', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1', 'section' => __( 'Abstract box', 'compelling-evidence' ),
			'desc' => __( 'A boxed summary at the head of a piece. Write [abstract title="Abstract"]…[/abstract] in the text.', 'compelling-evidence' ) ],
		[ 'id' => 'ce_abstract_style', 'label' => __( 'Style', 'compelling-evidence' ), 'type' => 'select', 'default' => 'modern', 'options' => ce_abstract_styles() ],
		[ 'id' => 'ce_abstract_font', 'label' => __( 'Font', 'compelling-evidence' ), 'type' => 'select', 'default' => 'theme', 'options' => $fonts ],
		[ 'id' => 'ce_abstract_radius', 'label' => __( 'Corner radius (px)', 'compelling-evidence' ), 'type' => 'range', 'default' => '8', 'min' => 0, 'max' => 32 ],
		[ 'id' => 'ce_abstract_accent', 'label' => __( 'Accent', 'compelling-evidence' ), 'type' => 'color', 'default' => '#e8455a' ],
		[ 'id' => 'ce_abstract_bg', 'label' => __( 'Background', 'compelling-evidence' ), 'type' => 'color', 'default' => '#2a1050' ],
		[ 'id' => 'ce_abstract_bg_end', 'label' => __( 'Background, far end', 'compelling-evidence' ), 'type' => 'color', 'default' => '#1a0a2e', 'desc' => __( 'The Modern style fades from the background to this colour.', 'compelling-evidence' ) ],
		[ 'id' => 'ce_abstract_text', 'label' => __( 'Text', 'compelling-evidence' ), 'type' => 'color', 'default' => '#f5f0ff' ],
		[ 'id' => 'ce_abstract_title', 'label' => __( 'Title', 'compelling-evidence' ), 'type' => 'color', 'default' => '#ffffff' ],
		[ 'id' => 'ce_abstract_hover', 'label' => __( 'Lift on hover', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1' ],
		[ 'id' => 'ce_abstract_schema', 'label' => __( 'Describe the abstract to search engines', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1',
			'desc' => __( 'Adds an abstract entry to the page structured data for a post that uses the shortcode. The author stays as set under Author & Identity.', 'compelling-evidence' ) ],

		[ 'id' => 'ce_cite_enabled', 'label' => __( 'Enable the citation box', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1', 'section' => __( 'Citation box', 'compelling-evidence' ),
			'desc' => __( 'How to cite this page, in 20 styles, with a copy button and six export formats. The author is always the site name.', 'compelling-evidence' ) ],
		[ 'id' => 'ce_cite_auto', 'label' => __( 'Show on articles and posts', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1', 'desc' => __( 'Prints the box at the foot of every article, reader question and post. [cite] prints it anywhere.', 'compelling-evidence' ) ],
		[ 'id' => 'ce_cite_style', 'label' => __( 'Opens in', 'compelling-evidence' ), 'type' => 'select', 'default' => 'apa', 'options' => $formats ],
		[ 'id' => 'ce_cite_copy', 'label' => __( 'Copy button', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1' ],
	];
	$first = true;
	foreach ( $formats as $id => $name ) {
		$field = [ 'id' => 'ce_cite_fmt_' . str_replace( '-', '_', $id ), 'label' => $name, 'type' => 'checkbox', 'default' => '1' ];
		if ( $first ) {
			$field['section'] = __( 'Citation styles offered', 'compelling-evidence' );
			$field['desc']    = __( 'Untick a style to leave it out of the box. With every style unticked, all are offered.', 'compelling-evidence' );
			$first            = false;
		}
		$fields[] = $field;
	}
	$first = true;
	foreach ( ce_citation_exports() as $id => $export ) {
		$field = [ 'id' => 'ce_cite_exp_' . str_replace( '-', '_', $id ), 'label' => $export['label'], 'type' => 'checkbox', 'default' => '1' ];
		if ( $first ) {
			$field['section'] = __( 'Exports offered', 'compelling-evidence' );
			$first            = false;
		}
		$fields[] = $field;
	}
	return array_merge(
		$fields,
		[
			[ 'id' => 'ce_pullquote_enabled', 'label' => __( 'Show a pullquote in every article', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1', 'section' => __( 'Pullquotes', 'compelling-evidence' ),
				'desc' => __( 'One sentence from the article, set in a framed card. An article with a WordPress Pullquote block of its own keeps that one instead.', 'compelling-evidence' ) ],
			[ 'id' => 'ce_pullquote_color', 'label' => __( 'Frame colour', 'compelling-evidence' ), 'type' => 'color', 'default' => '#e8455a', 'desc' => __( 'Left at the default, the frame follows the theme accent.', 'compelling-evidence' ) ],
			[ 'id' => 'ce_endmark_enabled', 'label' => __( 'Enable the end mark', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '1', 'section' => __( 'End mark', 'compelling-evidence' ),
				'desc' => __( 'A small symbol that closes the last paragraph of an article, post or reader question.', 'compelling-evidence' ) ],
			[ 'id' => 'ce_endmark_symbol', 'label' => __( 'Symbol', 'compelling-evidence' ), 'type' => 'select', 'default' => '∎', 'options' => $symbols ],
			[ 'id' => 'ce_endmark_color', 'label' => __( 'Colour', 'compelling-evidence' ), 'type' => 'color', 'default' => '#0cd4e0' ],
			[ 'id' => 'ce_endmark_min_words', 'label' => __( 'Shortest piece (words)', 'compelling-evidence' ), 'type' => 'range', 'default' => '0', 'min' => 0, 'max' => 2000, 'step' => 50, 'desc' => __( '0 marks every piece.', 'compelling-evidence' ) ],
			[ 'id' => 'ce_endmark_hide_small', 'label' => __( 'Hide on phones', 'compelling-evidence' ), 'type' => 'checkbox', 'default' => '0', 'desc' => __( 'Leaves the symbol off screens under 600 pixels wide.', 'compelling-evidence' ) ],
		]
	);
}

/**
 * Register the Reading options with their group.
 */
function ce_reading_register_settings(): void {
	foreach ( ce_reading_tab_fields() as $field ) {
		register_setting( 'ce_options_reading', $field['id'], [ 'default' => $field['default'] ] );
	}
}
add_action( 'admin_init', 'ce_reading_register_settings' );
