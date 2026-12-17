<?php
/**
 * Remove WordPress output the theme doesn't use.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'elev8_cleanup_head' );

/**
 * Strip emoji scripts, the generator tag and legacy head links.
 */
function elev8_cleanup_head(): void {
	// Emoji detection script and styles.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	// Head links nobody needs.
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}

// Bootstrap's reboot already does what the classic-theme compat styles do.
add_action( 'wp_enqueue_scripts', fn() => wp_dequeue_style( 'classic-theme-styles' ), 20 );
