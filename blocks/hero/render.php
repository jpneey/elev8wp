<?php
/**
 * Hero block.
 *
 * Fields (acf-json/group_elev8_hero.json): layout, image, min_height, overlay.
 * Content (heading, intro, buttons) is editable inner blocks.
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$elev8_layout     = get_field( 'layout' ) ?: 'background';
$elev8_image      = (int) get_field( 'image' );
$elev8_min_height = get_field( 'min_height' ) ?: 'auto';
$elev8_overlay    = get_field( 'overlay' );
$elev8_overlay    = is_numeric( $elev8_overlay ) ? (int) $elev8_overlay : 50;

$elev8_heights = array(
	'half'  => 50,
	'large' => 75,
	'full'  => 100,
);
$elev8_style   = isset( $elev8_heights[ $elev8_min_height ] ) ? sprintf( '--hero-min-height: %dvh;', $elev8_heights[ $elev8_min_height ] ) : '';

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 1,
			'placeholder' => __( 'Page heading', 'elev8' ),
		),
	),
	array(
		'core/paragraph',
		array(
			'className'   => 'lead',
			'placeholder' => __( 'A sentence or two introducing the page.', 'elev8' ),
		),
	),
	array(
		'core/buttons',
		array(),
		array( array( 'core/button', array( 'text' => __( 'Find out more', 'elev8' ) ) ) ),
	),
);

$elev8_allowed = array( 'core/heading', 'core/paragraph', 'core/buttons', 'core/list' );
?>
<section <?php echo elev8_block_attrs( $block, array( 'hero', 'hero--' . $elev8_layout ), $elev8_style ? array( 'style' => $elev8_style ) : array() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>

	<?php if ( 'background' === $elev8_layout && $elev8_image ) : ?>
		<div class="hero__media" aria-hidden="true">
			<?php
			echo wp_get_attachment_image(
				$elev8_image,
				'full',
				false,
				array(
					'class'         => 'hero__image',
					'alt'           => '',
					'sizes'         => '100vw',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
				)
			);
			?>
			<span class="hero__overlay" style="opacity: <?php echo esc_attr( $elev8_overlay / 100 ); ?>;"></span>
		</div>
	<?php endif; ?>

	<div class="container">
		<div class="row align-items-center g-5">

			<div class="<?php echo 'split' === $elev8_layout ? 'col-lg-6' : 'col-lg-9 col-xl-8'; ?>">
				<?php elev8_inner_blocks( $elev8_template, $elev8_allowed ); ?>
			</div>

			<?php if ( 'split' === $elev8_layout ) : ?>
				<div class="col-lg-6">
					<?php if ( $elev8_image ) : ?>
						<figure class="hero__figure mb-0">
							<?php
							echo wp_get_attachment_image(
								$elev8_image,
								'large',
								false,
								array(
									'class'         => 'hero__figure-image',
									'sizes'         => '(min-width: 992px) 50vw, 100vw',
									'loading'       => 'eager',
									'fetchpriority' => 'high',
								)
							);
							?>
						</figure>
					<?php else : ?>
						<?php elev8_block_placeholder( $is_preview, __( 'Choose an image in the block settings.', 'elev8' ) ); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
