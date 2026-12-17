<?php
/**
 * Custom post types.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'elev8_register_post_types' );

/**
 * Register post types.
 *
 * Reviews are managed in the admin and shown through the Reviews block. They
 * have no single or archive pages (publicly_queryable false), so there are
 * no thin review URLs for search engines to index.
 */
function elev8_register_post_types(): void {
	register_post_type(
		'elev8_review',
		array(
			'labels'              => array(
				'name'               => __( 'Reviews', 'elev8' ),
				'singular_name'      => __( 'Review', 'elev8' ),
				'add_new'            => __( 'Add review', 'elev8' ),
				'add_new_item'       => __( 'Add review', 'elev8' ),
				'edit_item'          => __( 'Edit review', 'elev8' ),
				'new_item'           => __( 'New review', 'elev8' ),
				'view_item'          => __( 'View review', 'elev8' ),
				'search_items'       => __( 'Search reviews', 'elev8' ),
				'not_found'          => __( 'No reviews yet.', 'elev8' ),
				'not_found_in_trash' => __( 'No reviews in the bin.', 'elev8' ),
				'all_items'          => __( 'All reviews', 'elev8' ),
				'menu_name'          => __( 'Reviews', 'elev8' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true, // Needed for the block editor's post picker.
			'menu_position'       => 25,
			'menu_icon'           => 'dashicons-star-filled',
			'supports'            => array( 'title', 'thumbnail' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);
}
