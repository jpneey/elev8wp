<?php
/**
 * Theme setup: supports, text domain, content width.
 *
 * Layout widths, colours, font sizes and spacing for the editor are set in
 * theme.json, not here.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'elev8_setup' );

/**
 * Register theme supports.
 */
function elev8_setup(): void {
	load_theme_textdomain( 'elev8', ELEV8_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Header and footer are block template parts (parts/*.html), editable in
	// Appearance → Editor while the rest of the theme stays PHP.
	add_theme_support( 'block-template-parts' );

	// Block patterns are curated by the theme, not pulled from WordPress.org.
	remove_theme_support( 'core-block-patterns' );
}

add_action( 'after_setup_theme', 'elev8_content_width', 0 );

/**
 * Embed width for oEmbeds and images: theme.json's settings.layout.contentSize,
 * which is generated from $content-width in src/scss/_variables.scss.
 */
function elev8_content_width(): void {
	$size = wp_get_global_settings( array( 'layout', 'contentSize' ) );

	$GLOBALS['content_width'] = is_string( $size ) && (int) $size > 0 ? (int) $size : 760;
}

add_filter( 'excerpt_length', fn() => 24 );
add_filter( 'excerpt_more', fn() => '&hellip;' );
