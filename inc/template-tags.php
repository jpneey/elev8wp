<?php
/**
 * Template helpers: routing, titles, post meta, pagination.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

/**
 * Template-part variant for the current listing view.
 *
 * index.php loads template-parts/archive/archive-{variant}.php and falls back
 * to archive.php. On search pages get_post_type() returns the first result's
 * type, so search gets its own variant.
 */
function elev8_archive_variant(): string {
	if ( is_search() ) {
		return 'search';
	}

	return (string) get_post_type();
}

/**
 * Remove the "Category:", "Tag:" and "Archives:" prefixes from archive titles.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Heading for the current listing view: blog, archive, search or no results.
 */
function elev8_listing_title(): string {
	if ( is_search() ) {
		/* translators: %s: search query. */
		return sprintf( __( 'Search results for &ldquo;%s&rdquo;', 'elev8' ), esc_html( get_search_query() ) );
	}

	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		return $posts_page ? get_the_title( $posts_page ) : __( 'Latest posts', 'elev8' );
	}

	if ( is_archive() ) {
		return get_the_archive_title();
	}

	return __( 'Nothing found', 'elev8' );
}

/**
 * Print the post date and author.
 */
function elev8_posted_on(): void {
	$time = sprintf(
		'<time class="entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	printf(
		'<span class="posted-on">%1$s</span> <span class="byline">%2$s <a href="%3$s">%4$s</a></span>',
		$time, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		esc_html__( 'by', 'elev8' ),
		esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Print the post's categories as Bootstrap badges.
 */
function elev8_post_categories(): void {
	$categories = get_the_category();
	if ( ! $categories ) {
		return;
	}

	echo '<ul class="list-inline mb-0">';
	foreach ( $categories as $category ) {
		printf(
			'<li class="list-inline-item"><a class="badge text-bg-light text-decoration-none" href="%1$s">%2$s</a></li>',
			esc_url( get_category_link( $category ) ),
			esc_html( $category->name )
		);
	}
	echo '</ul>';
}

/**
 * Print numbered pagination for the main query, using Bootstrap's markup.
 */
function elev8_pagination(): void {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'mid_size'  => 1,
			'prev_text' => '<span aria-hidden="true">&laquo;</span><span class="visually-hidden">' . esc_html__( 'Previous', 'elev8' ) . '</span>',
			'next_text' => '<span class="visually-hidden">' . esc_html__( 'Next', 'elev8' ) . '</span><span aria-hidden="true">&raquo;</span>',
		)
	);

	if ( ! $links ) {
		return;
	}

	echo '<nav class="mt-5" aria-label="' . esc_attr__( 'Posts navigation', 'elev8' ) . '"><ul class="pagination justify-content-center">';
	foreach ( $links as $link ) {
		$is_current = str_contains( $link, 'current' );
		$link       = str_replace( 'page-numbers', 'page-link', $link );
		printf(
			'<li class="page-item%1$s">%2$s</li>',
			$is_current ? ' active' : '',
			$link // phpcs:ignore WordPress.Security.EscapeOutput -- built by paginate_links().
		);
	}
	echo '</ul></nav>';
}
