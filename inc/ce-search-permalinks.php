<?php
/**
 * Pretty search URLs: the theme links to /search/term/.
 *
 * Native replacement for the "Pretty Search Permalinks" plugin (wp-seo-search
 * 1.3), with three corrections: terms are encoded with rawurlencode(), so a
 * space becomes %20 and never a literal plus sign inside a path; empty
 * searches are left alone instead of redirecting to a bare /search/. Since
 * 2.22.0 /?s=term is not redirected at all: every 301 goes through Rank Math.
 *
 * Since 2.16.0: the base can also be set in Settings > Permalinks, as the
 * plugin allowed; ?s=term&paged=2 keeps its page (/search/term/page/2/);
 * and rewrite rules are flushed once when the theme version changes.
 *
 *
 * @package CE_Theme
 * @since   2.6.33
 */

defined( 'ABSPATH' ) || exit;

function ce_pretty_search_active(): bool {
	return get_option( 'ce_pretty_search', '1' ) === '1' && ! function_exists( 'wpseosearch_rewrite' );
}

/**
 * Slugs the theme's own rewrite rules use; a search base may not take one.
 */
function ce_search_reserved_bases(): array {
	return (array) apply_filters( 'ce_search_reserved_bases', [ 'articles', 'topic', 'qa', 'journey', 'journeys', 'quiz', 'my-progress', 'page', 'feed', 'comments', 'wp-json', 'wp-admin', 'wp-content', 'wp-includes', 'wp-sitemap', 'image-sitemap', 'category', 'tag', 'author', 'embed', 'trackback' ] );
}

/**
 * A usable base from raw input: sanitize_key() (lowercase letters, digits,
 * hyphens and underscores), and never a reserved slug.
 */
function ce_search_clean_base( $raw ): string {
	$base = sanitize_key( is_scalar( $raw ) ? (string) $raw : '' );
	return ( '' === $base || in_array( $base, ce_search_reserved_bases(), true ) ) ? '' : $base;
}

function ce_search_base(): string {
	// A base saved by the plugin is the fallback, so its URLs survive the switch.
	$base = ce_search_clean_base( get_option( 'ce_search_base', get_option( 'wpseosearch_base', 'search' ) ) );
	return '' !== $base ? $base : 'search';
}

/**
 * Tell WordPress which segment carries search terms.
 */
function ce_set_search_base(): void {
	if ( ! ce_pretty_search_active() ) {
		return;
	}
	global $wp_rewrite;
	if ( $wp_rewrite instanceof WP_Rewrite ) {
		$wp_rewrite->search_base = ce_search_base();
	}
}
add_action( 'init', 'ce_set_search_base', 1 );

/*
 * There is no redirect from /?s=term to /base/term/. Every 301 goes through
 * Rank Math (inc/ce-redirects.php), and one redirect per search term does not
 * belong in its list. The search form and the theme's links use the readable address.
 */

/**
 * Flush rewrite rules once when the base changes.
 */
function ce_search_base_changed( $old, $new ): void {
	if ( $old !== $new ) {
		update_option( 'ce_flush_rewrites', 1 );
	}
}
add_action( 'update_option_ce_search_base', 'ce_search_base_changed', 10, 2 );
add_action( 'update_option_ce_pretty_search', 'ce_search_base_changed', 10, 2 );

function ce_maybe_flush_rewrites(): void {
	if ( get_option( 'ce_flush_rewrites' ) ) {
		delete_option( 'ce_flush_rewrites' );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'ce_maybe_flush_rewrites', 99 );

/**
 * Flush once per theme version, so the search rules exist after an update.
 * Never on an ordinary load.
 *
 * @since 2.16.0
 */
function ce_search_flush_on_version(): void {
	global $wp_rewrite;
	$version = (string) wp_get_theme()->get( 'Version' );
	if ( get_option( 'ce_rewrite_version' ) === $version ) {
		return;
	}
	// Plain permalinks keep no rules, so there is nothing to wait for.
	if ( ! ( $wp_rewrite instanceof WP_Rewrite ) || ! $wp_rewrite->using_permalinks() ) {
		update_option( 'ce_rewrite_version', $version );
		return;
	}
	flush_rewrite_rules( false );
	// The marker is written only once the rules hold the search rule, so a
	// flush that failed is tried again on the next request.
	if ( ce_search_rules_ready() ) {
		update_option( 'ce_rewrite_version', $version );
	}
}
add_action( 'init', 'ce_search_flush_on_version', 99 );

/**
 * Whether the stored rules contain the search rule for the current base
 * (or pretty search is off, when no rule is needed).
 */
function ce_search_rules_ready(): bool {
	if ( ! ce_pretty_search_active() ) {
		return true;
	}
	$prefix = ce_search_base() . '/(.+)';
	foreach ( array_keys( (array) get_option( 'rewrite_rules', [] ) ) as $rule ) {
		if ( 0 === strpos( (string) $rule, $prefix ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Search base field in Settings > Permalinks > Optional, as the plugin had.
 * It edits the same option as Theme Options > Links & Tooltips.
 *
 * @since 2.16.0
 */
function ce_search_permalink_settings(): void {
	if ( ! current_user_can( 'manage_options' ) || function_exists( 'wpseosearch_rewrite' ) ) {
		return;
	}
	if ( isset( $_POST['ce_search_base'] ) ) {
		check_admin_referer( 'update-permalink' );
		$base = ce_search_clean_base( wp_unslash( $_POST['ce_search_base'] ) );
		update_option( 'ce_search_base', '' !== $base ? $base : 'search' );
		ce_set_search_base();
	}
	add_settings_field( 'ce_search_base', __( 'Search base', 'compelling-evidence' ), 'ce_search_permalink_input', 'permalink', 'optional' );
}
add_action( 'load-options-permalink.php', 'ce_search_permalink_settings' );

function ce_search_permalink_input(): void {
	echo '<input type="text" name="ce_search_base" id="ce_search_base" class="regular-text code" value="' . esc_attr( ce_search_base() ) . '">';
	echo '<p class="description">' . esc_html__( 'Search results open at /search-base/term/. Lowercase letters, digits, hyphens and underscores; a slug the theme already uses, such as articles or topic, is refused. Also set in CE Theme Options, Links & Tooltips.', 'compelling-evidence' ) . '</p>';
}
