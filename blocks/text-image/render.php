<?php
/**
 * Text and image block.
 *
 * Fields (acf-json/group_elev8_text-image.json): image, image_position,
 * image_ratio, align_items. Text is editable inner blocks.
 *
 * This is the reference pattern for new blocks: fields for settings and
 * media, inner blocks for text, elev8_block_attrs() on the outer element,
 * a Bootstrap .container inside.
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$elev8_image    = (int) get_field( 'image' );
$elev8_position = get_field( 'image_position' ) ?: 'right';
$elev8_ratio    = get_field( 'image_ratio' ) ?: '4x3';
$elev8_align    = 'start' === get_field( 'align_items' ) ? 'align-items-start' : 'align-items-center';

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 2,
			'placeholder' => __( 'Section heading', 'elev8' ),
		),
	),
	array( 'core/paragraph', array( 'placeholder' => __( 'Section text.', 'elev8' ) ) ),
);
?>
<section <?php echo elev8_block_attrs( $block, array( 'text-image', 'text-image--image-' . $elev8_position ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="container">
		<div class="row <?php echo esc_attr( $elev8_align ); ?> g-4 g-lg-5">

			<div class="col-lg-6 <?php echo 'left' === $elev8_position ? 'order-lg-2' : ''; ?>">
				<?php elev8_inner_blocks( $elev8_template ); ?>
			</div>

			<div class="col-lg-6 <?php echo 'left' === $elev8_position ? 'order-lg-1' : ''; ?>">
				<?php if ( $elev8_image ) : ?>
					<figure class="text-image__figure mb-0" style="<?php echo esc_attr( elev8_ratio_style( $elev8_ratio ) ); ?>">
						<?php
						echo wp_get_attachment_image(
							$elev8_image,
							'large',
							false,
							array(
								'class' => 'text-image__image',
								'sizes' => '(min-width: 992px) 50vw, 100vw',
							)
						);
						?>
					</figure>
				<?php else : ?>
					<?php elev8_block_placeholder( $is_preview, __( 'Choose an image in the block settings.', 'elev8' ) ); ?>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
