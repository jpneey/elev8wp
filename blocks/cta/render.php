<?php
/**
 * Call to action block.
 *
 * Fields (acf-json/group_elev8_cta.json): layout, boxed.
 * Content is editable inner blocks. The block's colours go on the band, or on
 * the panel when "Boxed" is on (see elev8_color_classes()).
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$elev8_layout = get_field( 'layout' ) ?: 'centered';
$elev8_boxed  = (bool) get_field( 'boxed' );
$elev8_colors = elev8_color_classes( $block );

$elev8_classes = array( 'cta', 'cta--' . $elev8_layout );
if ( $elev8_boxed ) {
	$elev8_classes[] = 'cta--boxed';
} else {
	$elev8_classes[] = $elev8_colors;
}

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 2,
			'placeholder' => __( 'Ready to get started?', 'elev8' ),
		),
	),
	array( 'core/paragraph', array( 'placeholder' => __( 'One line on what happens next.', 'elev8' ) ) ),
	array(
		'core/buttons',
		array(),
		array( array( 'core/button', array( 'text' => __( 'Get in touch', 'elev8' ) ) ) ),
	),
);

$elev8_allowed = array( 'core/heading', 'core/paragraph', 'core/buttons' );
?>
<section <?php echo elev8_block_attrs( $block, $elev8_classes ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="container">
		<div class="cta__panel <?php echo $elev8_boxed ? esc_attr( $elev8_colors ) : ''; ?>">
			<?php elev8_inner_blocks( $elev8_template, $elev8_allowed, 'block-content cta__content' ); ?>
		</div>
	</div>
</section>
