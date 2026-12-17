<?php
/**
 * Reviews: data helpers, star rating markup, admin screens.
 *
 * Fields (acf-json/group_elev8_review.json): rating, review_date, quote,
 * role, source, link. The post title is the reviewer's name and the
 * featured image is their photo.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

/**
 * Review sources and their labels.
 */
function elev8_review_sources(): array {
	return array(
		'google'     => __( 'Google', 'elev8' ),
		'trustpilot' => __( 'Trustpilot', 'elev8' ),
		'facebook'   => __( 'Facebook', 'elev8' ),
		'website'    => __( 'Website', 'elev8' ),
		'other'      => __( 'Other', 'elev8' ),
	);
}

/**
 * Everything a review card needs, in one array.
 *
 * @param int $post_id Review post ID.
 */
function elev8_get_review( int $post_id ): array {
	$date    = get_field( 'review_date', $post_id );
	$sources = elev8_review_sources();
	$source  = (string) get_field( 'source', $post_id );

	return array(
		'id'     => $post_id,
		'name'   => get_the_title( $post_id ),
		'rating' => max( 1, min( 5, (int) get_field( 'rating', $post_id ) ?: 5 ) ),
		'quote'  => (string) get_field( 'quote', $post_id ),
		'role'   => (string) get_field( 'role', $post_id ),
		'source' => $sources[ $source ] ?? '',
		'link'   => (string) get_field( 'link', $post_id ),
		'date'   => $date ? DateTime::createFromFormat( 'Ymd', $date ) : null,
		'photo'  => (int) get_post_thumbnail_id( $post_id ),
	);
}

/**
 * Review post IDs for the Reviews block.
 *
 * @param int $count      How many.
 * @param int $min_rating Lowest rating to include (1 = any).
 */
function elev8_latest_review_ids( int $count, int $min_rating = 1 ): array {
	$args = array(
		'post_type'      => 'elev8_review',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'fields'         => 'ids',
		'no_found_rows'  => true,
	);

	if ( $min_rating > 1 ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery -- small post type.
			array(
				'key'     => 'rating',
				'value'   => $min_rating,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			),
		);
	}

	return get_posts( $args );
}

/**
 * Average rating and count over every published review. Cached until a
 * review is saved or deleted.
 *
 * @return array{average: float, count: int}
 */
function elev8_review_summary(): array {
	$cached = get_transient( 'elev8_review_summary' );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	global $wpdb;
	$row = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- cached in a transient.
		"SELECT COUNT(*) AS total, AVG( CAST( m.meta_value AS UNSIGNED ) ) AS average
		FROM {$wpdb->posts} p
		JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'rating'
		WHERE p.post_type = 'elev8_review' AND p.post_status = 'publish'"
	);

	$summary = array(
		'average' => $row ? round( (float) $row->average, 1 ) : 0.0,
		'count'   => $row ? (int) $row->total : 0,
	);

	set_transient( 'elev8_review_summary', $summary, DAY_IN_SECONDS );
	return $summary;
}

/**
 * Clear the cached summary when reviews change.
 *
 * @param int $post_id Post ID.
 */
function elev8_flush_review_summary( int $post_id ): void {
	if ( 'elev8_review' === get_post_type( $post_id ) ) {
		delete_transient( 'elev8_review_summary' );
	}
}
add_action( 'save_post', 'elev8_flush_review_summary' );
add_action( 'deleted_post', 'elev8_flush_review_summary' );
add_action( 'trashed_post', 'elev8_flush_review_summary' );

/**
 * Star rating markup: five SVG stars with an accessible label.
 *
 * @param float $rating Rating out of 5. Halves round to the nearest half star.
 */
function elev8_star_rating( float $rating ): string {
	$rating = max( 0, min( 5, round( $rating * 2 ) / 2 ) );
	$path   = 'M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6-4.9-4.6 6.6-.8z';
	$stars  = '';

	for ( $i = 1; $i <= 5; $i++ ) {
		$fill   = $rating >= $i ? 'full' : ( $rating >= $i - 0.5 ? 'half' : 'empty' );
		$grad   = '';
		$paint  = 'currentColor';
		if ( 'half' === $fill ) {
			$id    = wp_unique_id( 'elev8-half-' );
			$grad  = sprintf( '<defs><linearGradient id="%1$s"><stop offset="50%%" stop-color="currentColor"/><stop offset="50%%" stop-color="currentColor" stop-opacity=".25"/></linearGradient></defs>', $id );
			$paint = 'url(#' . $id . ')';
		}
		$stars .= sprintf(
			'<svg class="star star--%1$s" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">%2$s<path d="%3$s" fill="%4$s"/></svg>',
			$fill,
			$grad,
			$path,
			esc_attr( $paint )
		);
	}

	return sprintf(
		'<span class="star-rating" role="img" aria-label="%1$s">%2$s</span>',
		/* translators: %s: rating, e.g. 4.5. */
		esc_attr( sprintf( __( 'Rated %s out of 5', 'elev8' ), number_format_i18n( $rating, floor( $rating ) === $rating ? 0 : 1 ) ) ),
		$stars
	);
}

/*
 * Admin -----------------------------------------------------------------------
 */

add_filter(
	'enter_title_here',
	static fn( string $text, WP_Post $post ) => 'elev8_review' === $post->post_type ? __( 'Reviewer name', 'elev8' ) : $text,
	10,
	2
);

add_action( 'acf/save_post', 'elev8_sync_review_date', 20 );

/**
 * Set the post date from the Review date field, so reviews sort by when they
 * were written.
 *
 * @param int|string $post_id Post ID (SCF also passes option and term IDs).
 */
function elev8_sync_review_date( $post_id ): void {
	if ( ! is_numeric( $post_id ) || 'elev8_review' !== get_post_type( (int) $post_id ) ) {
		return;
	}

	$date = DateTime::createFromFormat( 'Ymd H:i:s', get_field( 'review_date', $post_id ) . ' 12:00:00', wp_timezone() );
	if ( ! $date ) {
		return;
	}

	$local = $date->format( 'Y-m-d H:i:s' );
	if ( get_post_field( 'post_date', $post_id ) === $local ) {
		return;
	}

	remove_action( 'acf/save_post', 'elev8_sync_review_date', 20 );
	wp_update_post(
		array(
			'ID'            => (int) $post_id,
			'post_date'     => $local,
			'post_date_gmt' => get_gmt_from_date( $local ),
			'edit_date'     => true,
		)
	);
	add_action( 'acf/save_post', 'elev8_sync_review_date', 20 );
}

add_filter( 'manage_elev8_review_posts_columns', 'elev8_review_columns' );

/**
 * Admin list columns: rating and source after the name.
 *
 * @param array $columns Columns.
 */
function elev8_review_columns( array $columns ): array {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['title']        = __( 'Reviewer', 'elev8' );
			$new['elev8_rating'] = __( 'Rating', 'elev8' );
			$new['elev8_source'] = __( 'Source', 'elev8' );
		}
	}
	return $new;
}

add_action( 'manage_elev8_review_posts_custom_column', 'elev8_review_column_content', 10, 2 );

/**
 * Admin list column content.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function elev8_review_column_content( string $column, int $post_id ): void {
	if ( 'elev8_rating' === $column ) {
		echo esc_html( str_repeat( '★', (int) get_field( 'rating', $post_id ) ) );
	}
	if ( 'elev8_source' === $column ) {
		echo esc_html( elev8_review_sources()[ get_field( 'source', $post_id ) ] ?? '—' );
	}
}
