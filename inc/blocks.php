<?php
/**
 * SCF block system: registration, category, allowed blocks, render helpers.
 *
 * Every folder in blocks/ with a block.json is registered automatically.
 * A block folder holds:
 *   block.json   Name (acf/<slug>), supports, default attributes, "acf" settings.
 *   render.php   Template. Gets $block, $content, $is_preview, $post_id.
 *   style.scss   Compiled to style.css by `npm run build`, loaded only where
 *                the block is used ("style": "file:./style.css" in block.json).
 * Its fields live in acf-json/group_elev8_<slug>.json.
 *
 * Scaffold a new one with: npm run block:new -- <slug> "<Title>"
 *
 * Colour, spacing, alignment and anchor use WordPress's own block supports
 * (theme.json palette and spacing scale). SCF fields hold the block's content.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'elev8_register_blocks' );

/**
 * Register each blocks/<slug>/block.json.
 */
function elev8_register_blocks(): void {
	foreach ( glob( ELEV8_DIR . '/blocks/*/block.json' ) ?: array() as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}

add_filter( 'block_categories_all', 'elev8_block_category' );

/**
 * Put the theme's own category first in the inserter.
 *
 * @param array $categories Registered block categories.
 */
function elev8_block_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'elev8',
			'title' => __( 'Theme blocks', 'elev8' ),
			'icon'  => null,
		)
	);

	return $categories;
}

add_filter( 'allowed_block_types_all', 'elev8_allowed_blocks', 10, 2 );

/**
 * Hide core blocks the theme doesn't style or that duplicate theme blocks.
 *
 * Edit the list to suit the project. Template parts in the Site Editor keep
 * every block, since they use site-wide blocks such as Navigation.
 *
 * @param bool|string[]           $allowed Allowed block names, or true for all.
 * @param WP_Block_Editor_Context $context Editor context.
 */
function elev8_allowed_blocks( $allowed, WP_Block_Editor_Context $context ) {
	if ( 'core/edit-site' === $context->name ) {
		return $allowed;
	}

	$hidden = array(
		// Widgets that belong in templates, not content.
		'core/archives',
		'core/calendar',
		'core/categories',
		'core/latest-comments',
		'core/latest-posts',
		'core/rss',
		'core/tag-cloud',
		'core/search',
		'core/page-list',
		'core/loginout',
		// Layout blocks covered by theme blocks.
		'core/cover',
		'core/media-text',
		'core/pullquote',
		'core/verse',
		'core/more',
		'core/nextpage',
	);

	$all = is_array( $allowed ) ? $allowed : array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() );

	return array_values( array_diff( $all, $hidden ) );
}

/**
 * Wrapper attributes for a block's outer element.
 *
 * On the front end this is get_block_wrapper_attributes(): classes and
 * inline styles from the block's colour, spacing, alignment and anchor
 * settings. In the editor preview the editor's own wrapper already applies
 * those, so only the theme classes, custom class and anchor are added.
 *
 * Usage: <section <?php echo elev8_block_attrs( $block, array( 'hero' ) ); ?>>
 *
 * @param array    $block   The $block array SCF passes to render.php.
 * @param string[] $classes Extra classes.
 * @param array    $extra   Extra attributes, e.g. array( 'style' => '--x: 1' ).
 */
function elev8_block_attrs( array $block, array $classes = array(), array $extra = array() ): string {
	$slug    = str_replace( 'acf/', '', $block['name'] ?? '' );
	$classes = array_merge( array( 'elev8-block', 'elev8-block--' . $slug ), $classes );

	if ( ! empty( $extra['class'] ) ) {
		$classes[] = $extra['class'];
	}
	$extra['class'] = implode( ' ', array_filter( $classes ) );

	$rendering = WP_Block_Supports::$block_to_render['blockName'] ?? null;

	if ( $rendering === ( $block['name'] ?? '' ) ) {
		return get_block_wrapper_attributes( $extra );
	}

	if ( ! empty( $block['className'] ) ) {
		$extra['class'] .= ' ' . $block['className'];
	}
	if ( ! empty( $block['anchor'] ) ) {
		$extra['id'] = $block['anchor'];
	}

	// Padding goes on the block's own element, as on the front end, so
	// backgrounds such as the hero image fill it. editor.scss removes the
	// same padding from the editor's wrapper.
	if ( ! empty( $block['style']['spacing']['padding'] ) ) {
		$padding = wp_style_engine_get_styles( array( 'spacing' => array( 'padding' => $block['style']['spacing']['padding'] ) ) );
		if ( ! empty( $padding['css'] ) ) {
			$extra['style'] = trim( $padding['css'] . ' ' . ( $extra['style'] ?? '' ) );
		}
	}

	$html = array();
	foreach ( $extra as $name => $value ) {
		$html[] = sprintf( '%s="%s"', esc_attr( $name ), esc_attr( (string) $value ) );
	}

	return implode( ' ', $html );
}

/**
 * Print an InnerBlocks area: editable blocks inside an SCF block.
 *
 * @param array    $template Starting blocks, e.g. array( array( 'core/heading', array( 'level' => 2 ) ) ).
 * @param string[] $allowed  Block names allowed inside. Empty = any block.
 * @param string   $class    Class for the wrapper around the inner blocks.
 * @param string   $lock     Template lock: '' (none), 'all' or 'insert'.
 */
function elev8_inner_blocks( array $template, array $allowed = array(), string $class = 'block-content', string $lock = '' ): void {
	$attrs = array(
		'class'    => $class,
		'template' => wp_json_encode( $template ),
	);

	if ( $allowed ) {
		$attrs['allowedBlocks'] = wp_json_encode( $allowed );
	}
	if ( $lock ) {
		$attrs['templateLock'] = $lock;
	}

	echo '<InnerBlocks';
	foreach ( $attrs as $name => $value ) {
		printf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}
	echo ' />';
}

/**
 * Editor-only prompt shown when a block has no content yet.
 *
 * @param bool   $is_preview True in the editor.
 * @param string $message    What to add, e.g. "Add questions in the block settings."
 */
function elev8_block_placeholder( bool $is_preview, string $message ): void {
	if ( $is_preview ) {
		printf( '<div class="elev8-block-placeholder">%s</div>', esc_html( $message ) );
	}
}

/**
 * Colour classes for a block whose block.json sets
 * "color": { "__experimentalSkipSerialization": true }, so the template can
 * put the colour on an inner element (e.g. the CTA's boxed panel).
 *
 * Only palette colours are possible: theme.json turns custom colours off.
 *
 * @param array $block The $block array SCF passes to render.php.
 */
function elev8_color_classes( array $block ): string {
	$classes = array();

	if ( ! empty( $block['backgroundColor'] ) ) {
		$classes[] = 'has-' . sanitize_html_class( $block['backgroundColor'] ) . '-background-color';
		$classes[] = 'has-background';
	}
	if ( ! empty( $block['textColor'] ) ) {
		$classes[] = 'has-' . sanitize_html_class( $block['textColor'] ) . '-color';
		$classes[] = 'has-text-color';
	}

	return implode( ' ', $classes );
}

/**
 * Inline aspect-ratio style for an image-ratio field value.
 *
 * @param string $ratio Field value: 'natural', '1x1', '4x3', '3x2', '16x9'.
 */
function elev8_ratio_style( string $ratio ): string {
	if ( ! preg_match( '/^(\d+)x(\d+)$/', $ratio, $m ) ) {
		return '';
	}

	return sprintf( 'aspect-ratio: %d / %d;', $m[1], $m[2] );
}

/**
 * Collect FAQ items for the page's FAQPage structured data.
 *
 * Called by each FAQs block as it renders. Search engines expect a single
 * FAQPage per page, so items from every block are merged and printed once
 * in the footer.
 *
 * @param array|null $items Repeater rows with 'question' and 'answer'. Null returns the collected list.
 */
function elev8_faq_schema( ?array $items = null ): array {
	static $collected = array();
	static $hooked    = false;

	if ( null === $items ) {
		return $collected;
	}

	foreach ( $items as $item ) {
		if ( empty( $item['question'] ) || empty( $item['answer'] ) ) {
			continue;
		}
		$collected[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $item['question'] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_kses( $item['answer'], array( 'p' => array(), 'br' => array(), 'ul' => array(), 'ol' => array(), 'li' => array(), 'a' => array( 'href' => array() ), 'strong' => array(), 'em' => array() ) ),
			),
		);
	}

	if ( ! $hooked ) {
		$hooked = true;
		add_action( 'wp_footer', 'elev8_print_faq_schema' );
	}

	return $collected;
}

/**
 * Print the merged FAQPage JSON-LD.
 */
function elev8_print_faq_schema(): void {
	$questions = elev8_faq_schema();
	if ( ! $questions ) {
		return;
	}

	wp_print_inline_script_tag(
		wp_json_encode(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $questions,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		),
		array( 'type' => 'application/ld+json' )
	);
}
