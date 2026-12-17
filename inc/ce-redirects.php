<?php
/**
 * Permanent redirects: Rank Math sends them, or nobody does.
 *
 * Owner's rule (2026-12-17): every 301 goes through Rank Math. With Rank Math
 * off, or its Redirections module off, the theme sends no 301. WordPress
 * core's own canonical redirects are the only exception, and they are core's.
 *
 * Every module that once sent its own 301 calls ce_permanent_redirect(). It
 * returns false when Rank Math is not there to own the redirect, and the caller
 * then lets the request carry on. The admin screens' own redirects are not
 * permanent redirects and are not gated.
 *
 * @package CompellingEvidence
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Rank Math is active with its Redirections module on.
 */
function ce_redirections_active(): bool {
	if ( ! ce_is_rankmath_active() ) {
		return false;
	}
	if ( class_exists( 'RankMath\\Helper' ) && method_exists( 'RankMath\\Helper', 'is_module_active' ) ) {
		return (bool) \RankMath\Helper::is_module_active( 'redirections' );
	}
	return false; // Fail closed: without Rank Math's own check the theme sends nothing.
}

/**
 * Keep the redirect in Rank Math's own list, so Rank Math serves it from the
 * next request on. Quiet when Rank Math's API is not as expected.
 *
 * @param string $from Request path.
 * @param string $to   Target URL.
 */
function ce_redirections_remember( string $from, string $to ): void {
	$from = trim( $from, '/' );
	if ( '' === $from || ! class_exists( 'RankMath\\Redirections\\Redirection' ) ) {
		return;
	}
	try {
		if ( class_exists( 'RankMath\\Redirections\\DB' ) && method_exists( 'RankMath\\Redirections\\DB', 'match_redirections_source' ) && \RankMath\Redirections\DB::match_redirections_source( $from ) ) {
			return;
		}
		\RankMath\Redirections\Redirection::from(
			[
				'url_to'      => $to,
				'header_code' => 301,
				'sources'     => [ [ 'pattern' => $from, 'comparison' => 'exact' ] ],
			]
		)->save();
	} catch ( \Throwable $e ) {
		return;
	}
}

/**
 * Send a 301 through Rank Math, or do nothing.
 *
 * @param string $url  Where to send the visitor.
 * @param string $from Request path to remember in Rank Math; empty to skip it.
 * @return bool False when Rank Math does not own redirects here; the caller carries on.
 */
function ce_permanent_redirect( string $url, string $from = '' ): bool {
	if ( '' === $url || ! ce_redirections_active() ) {
		return false;
	}
	if ( '' !== $from ) {
		ce_redirections_remember( $from, $url );
	}
	wp_safe_redirect( $url, 301 );
	exit;
}
