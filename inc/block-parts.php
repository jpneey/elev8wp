<?php
/**
 * Block template parts: the header and footer in parts/*.html.
 *
 * Editors change them in Appearance → Patterns → Template Parts. The first
 * save stores a copy in the database (post type wp_template_part), and that
 * copy then overrides the file. To keep the theme files current, copy the
 * edited markup back into parts/*.html, or use "Reset" in the Site Editor to
 * return to the file version.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rendered HTML of a block template part.
 *
 * Same lookup as core's block_template_part(), but returned instead of
 * printed. header.php renders the header before wp_head(), so styles that
 * blocks add while rendering (layout, navigation) print in the <head>
 * instead of the footer, which would make the header flash unstyled.
 *
 * @param string $slug Template part slug, e.g. 'header'.
 */
function elev8_get_block_part( string $slug ): string {
	$part = get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );

	if ( ! $part || empty( $part->content ) ) {
		return '';
	}

	return do_blocks( $part->content );
}

add_filter( 'render_block_core/site-logo', 'elev8_site_logo_fallback', 10, 2 );

/**
 * Show the site title where the Site Logo block sits until a logo is set,
 * so a new site's header isn't empty.
 *
 * @param string $html  Rendered block HTML (empty when no logo is set).
 * @param array  $block Parsed block.
 */
function elev8_site_logo_fallback( string $html, array $block ): string {
	if ( '' !== trim( $html ) ) {
		return $html;
	}

	$class = trim( 'site-logo-fallback fs-4 fw-bold ' . ( $block['attrs']['className'] ?? '' ) );

	return render_block(
		array(
			'blockName'    => 'core/site-title',
			'attrs'        => array(
				'level'     => 0,
				'className' => $class,
			),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
}

add_action( 'init', 'elev8_register_block_bindings' );

/**
 * Block Bindings source "elev8/site": site-wide values that blocks can show
 * without hard-coding them, e.g. the footer copyright line.
 *
 * Bind a paragraph's content in the block's markup:
 *   {"metadata":{"bindings":{"content":{"source":"elev8/site","args":{"key":"copyright"}}}}}
 *
 * Keys: copyright ("© 2026 Site name"), year, name.
 * The editor preview comes from src/js/editor.js.
 */
function elev8_register_block_bindings(): void {
	register_block_bindings_source(
		'elev8/site',
		array(
			'label'              => __( 'Site data', 'elev8' ),
			'get_value_callback' => 'elev8_site_binding_value',
		)
	);
}

/**
 * Value for the elev8/site binding source.
 *
 * @param array $args Binding args; 'key' picks the value.
 */
function elev8_site_binding_value( array $args ): ?string {
	$name = get_bloginfo( 'name' );
	$year = wp_date( 'Y' );

	return match ( $args['key'] ?? '' ) {
		'copyright' => esc_html( sprintf( '© %1$s %2$s', $year, $name ) ),
		'year'      => esc_html( $year ),
		'name'      => esc_html( $name ),
		default     => null,
	};
}
