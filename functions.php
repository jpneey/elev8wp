<?php
/**
 * elev8 theme bootstrap: loads the files in inc/.
 *
 * Keep this file to the include list. Put functionality in inc/.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

define( 'ELEV8_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'ELEV8_DIR', get_template_directory() );
define( 'ELEV8_URI', get_template_directory_uri() );

$elev8_includes = array(
	'setup.php',         // Theme supports, text domain, block template parts.
	'cleanup.php',       // Remove WordPress head clutter.
	'enqueue.php',       // Front-end and editor assets.
	'block-parts.php',   // Header/footer block template parts, logo fallback, bindings.
	'template-tags.php', // Helpers used by templates: meta, pagination, titles.
	'scf.php',           // Secure Custom Fields: acf-json path, admin visibility.
	'cpt.php',           // Post types: reviews.
	'reviews.php',       // Review helpers, star ratings, admin columns.
	'blocks.php',        // SCF blocks: registration, category, render helpers.
);

foreach ( $elev8_includes as $elev8_file ) {
	require_once ELEV8_DIR . '/inc/' . $elev8_file;
}

unset( $elev8_includes, $elev8_file );
