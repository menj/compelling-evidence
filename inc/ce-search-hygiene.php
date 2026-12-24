<?php
/**
 * Keep pages that should not be in search out of Rank Math's index and sitemap,
 * and retire the WordPress sample page.
 *
 * Rank Math prints its own robots tag and builds its own sitemap, so the
 * wp_robots and core sitemap filters in functions.php do not reach it.
 *
 * @since 2.24.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * My Progress renders from the reader's own browser, so it stays noindexed.
 *
 * @param array $robots Rank Math's robots directives.
 * @return array
 */
function ce_rankmath_private_robots( $robots ) {
	if ( is_page( 'my-progress' ) ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'follow';
	}
	return $robots;
}
add_filter( 'rank_math/frontend/robots', 'ce_rankmath_private_robots', 20 );

/**
 * Drop redirecting pages, private pages and unreviewed questions from the
 * Rank Math sitemap. A question that is not "published" answers 404.
 *
 * @param array|false $url    Sitemap entry.
 * @param string      $type   Entry type.
 * @param object      $object Post or term.
 * @return array|false
 */
function ce_rankmath_sitemap_hygiene( $url, $type = '', $object = null ) {
	if ( 'post' !== $type || ! is_object( $object ) || ! isset( $object->ID, $object->post_type, $object->post_name ) ) {
		return $url;
	}
	if ( 'page' === $object->post_type && preg_match( '/^(journey|my-progress|sample-page|rights-freedom(-\d+)?)$/', $object->post_name ) ) {
		// Only the top-level pages; a child page may share the slug.
		if ( empty( $object->post_parent ) ) {
			return false;
		}
	}
	if ( 'ce_question' === $object->post_type ) {
		$statuses = wp_get_object_terms( $object->ID, 'ce_qstatus', array( 'fields' => 'slugs' ) );
		if ( is_wp_error( $statuses ) || ! in_array( 'published', $statuses, true ) ) {
			return false;
		}
	}
	return $url;
}
add_filter( 'rank_math/sitemap/entry', 'ce_rankmath_sitemap_hygiene', 20, 3 );

/**
 * Move the untouched WordPress sample page to draft, once. An edited page is
 * left alone, and a draft can be republished.
 */
function ce_retire_sample_page() {
	if ( get_option( 'ce_sample_page_retired' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$page = get_page_by_path( 'sample-page' );
	if ( $page && 'publish' === $page->post_status
		&& false !== strpos( $page->post_content, 'This is an example page' )
		&& $page->post_date_gmt === $page->post_modified_gmt ) {
		wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'draft' ) );
	}
	// Rank Math caches its sitemap; rebuild it with the filter above.
	if ( class_exists( '\RankMath\Sitemap\Cache' ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
	update_option( 'ce_sample_page_retired', time(), false );
}
add_action( 'admin_init', 'ce_retire_sample_page' );
