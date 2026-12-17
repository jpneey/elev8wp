<?php
/**
 * Asset loading.
 *
 * Built files live in dist/ (see package.json). Versions use the file's
 * modified time, so browsers pick up each new build.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a built asset: its modified time, or the theme version
 * if the file is missing.
 *
 * @param string $path Path relative to the theme root, e.g. 'dist/css/main.css'.
 */
function elev8_asset_version( string $path ): string {
	$file = ELEV8_DIR . '/' . $path;
	return file_exists( $file ) ? (string) filemtime( $file ) : ELEV8_VERSION;
}

add_action( 'wp_enqueue_scripts', 'elev8_enqueue_assets' );

/**
 * Front-end CSS and JS.
 */
function elev8_enqueue_assets(): void {
	wp_enqueue_style( 'elev8', ELEV8_URI . '/dist/css/main.css', array(), elev8_asset_version( 'dist/css/main.css' ) );

	wp_enqueue_script(
		'elev8',
		ELEV8_URI . '/dist/js/main.js',
		array(),
		elev8_asset_version( 'dist/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

add_action( 'enqueue_block_assets', 'elev8_enqueue_editor_canvas_assets' );

/**
 * Theme CSS inside the editor canvas, so blocks preview as on the front end.
 *
 * enqueue_block_assets also fires on the front end, where main.css is already
 * loaded, so this only runs in the admin. The editor canvas is an iframe, so
 * Bootstrap's reboot doesn't touch the admin screens around it.
 */
function elev8_enqueue_editor_canvas_assets(): void {
	if ( ! is_admin() ) {
		return;
	}

	wp_enqueue_style( 'elev8', ELEV8_URI . '/dist/css/main.css', array(), elev8_asset_version( 'dist/css/main.css' ) );
	wp_enqueue_style( 'elev8-editor', ELEV8_URI . '/dist/css/editor.css', array( 'elev8' ), elev8_asset_version( 'dist/css/editor.css' ) );
}

add_action( 'enqueue_block_editor_assets', 'elev8_enqueue_editor_script' );

/**
 * Editor-only script (block style tweaks). Runs in the editor UI, not the canvas.
 */
function elev8_enqueue_editor_script(): void {
	wp_enqueue_script(
		'elev8-editor',
		ELEV8_URI . '/dist/js/editor.js',
		array( 'wp-blocks', 'wp-dom-ready', 'wp-data', 'wp-core-data' ),
		elev8_asset_version( 'dist/js/editor.js' ),
		array( 'in_footer' => true )
	);
}
