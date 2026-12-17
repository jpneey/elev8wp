<?php
/**
 * Post content wrapper.
 *
 * Uses WordPress's constrained layout: normal blocks sit at the content width
 * (theme.json layout.contentSize), "wide" blocks at wideSize, and "full"
 * blocks span the viewport. SCF blocks default to full and add their own
 * Bootstrap .container.
 *
 * $args:
 *   width (string) 'content' or 'wide'. 'wide' sets every block to wideSize.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

$elev8_width   = $args['width'] ?? 'content';
$elev8_classes = array( 'entry-content', 'is-layout-constrained', 'has-global-padding' );

if ( 'wide' === $elev8_width ) {
	$elev8_classes[] = 'entry-content--wide';
}
?>

<div class="<?php echo esc_attr( implode( ' ', $elev8_classes ) ); ?>">
	<?php
	the_content();

	wp_link_pages(
		array(
			'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'elev8' ),
			'after'  => '</nav>',
		)
	);
	?>
</div>
