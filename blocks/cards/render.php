<?php
/**
 * Cards block.
 *
 * Fields (acf-json/group_elev8_cards.json): columns, card_style, image_ratio,
 * cards (repeater: image, title, text, link). The intro is inner blocks.
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$elev8_cards   = get_field( 'cards' ) ?: array();
$elev8_columns = in_array( (string) get_field( 'columns' ), array( '2', '3', '4' ), true ) ? (int) get_field( 'columns' ) : 3;
$elev8_style   = get_field( 'card_style' ) ?: 'shadow';
$elev8_ratio   = get_field( 'image_ratio' ) ?: '3x2';

$elev8_row_classes = array(
	2 => 'row-cols-1 row-cols-md-2',
	3 => 'row-cols-1 row-cols-md-2 row-cols-lg-3',
	4 => 'row-cols-1 row-cols-sm-2 row-cols-lg-4',
);

$elev8_card_classes = array(
	'shadow' => 'border-0 shadow-sm',
	'border' => '',
	'plain'  => 'border-0 bg-transparent',
);

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 2,
			'placeholder' => __( 'Section heading (optional)', 'elev8' ),
		),
	),
);

$elev8_sizes = sprintf( '(min-width: 992px) %dvw, (min-width: 768px) 50vw, 100vw', (int) ( 100 / $elev8_columns ) );
?>
<section <?php echo elev8_block_attrs( $block, array( 'cards', 'cards--' . $elev8_style ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="container">

		<div class="block-intro">
			<?php elev8_inner_blocks( $elev8_template, array( 'core/heading', 'core/paragraph', 'core/buttons' ) ); ?>
		</div>

		<?php if ( $elev8_cards ) : ?>
			<div class="row <?php echo esc_attr( $elev8_row_classes[ $elev8_columns ] ); ?> g-4">
				<?php foreach ( $elev8_cards as $elev8_card ) : ?>
					<?php
					$elev8_link   = $elev8_card['link'] ?? null;
					$elev8_has_ln = is_array( $elev8_link ) && ! empty( $elev8_link['url'] );
					?>
					<div class="col">
						<article class="card cards__card h-100 <?php echo esc_attr( $elev8_card_classes[ $elev8_style ] ?? '' ); ?>">

							<?php if ( ! empty( $elev8_card['image'] ) ) : ?>
								<div class="cards__media" style="<?php echo esc_attr( elev8_ratio_style( $elev8_ratio ) ); ?>">
									<?php
									echo wp_get_attachment_image(
										(int) $elev8_card['image'],
										'medium_large',
										false,
										array(
											'class' => 'cards__image',
											'sizes' => $elev8_sizes,
										)
									);
									?>
								</div>
							<?php endif; ?>

							<div class="card-body d-flex flex-column">
								<h3 class="h5 card-title">
									<?php if ( $elev8_has_ln && ! $is_preview ) : ?>
										<a class="stretched-link" href="<?php echo esc_url( $elev8_link['url'] ); ?>"<?php echo '_blank' === ( $elev8_link['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $elev8_card['title'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $elev8_card['title'] ); ?>
									<?php endif; ?>
								</h3>

								<?php if ( ! empty( $elev8_card['text'] ) ) : ?>
									<p class="card-text"><?php echo esc_html( $elev8_card['text'] ); ?></p>
								<?php endif; ?>

								<?php if ( $elev8_has_ln && ! empty( $elev8_link['title'] ) ) : ?>
									<span class="cards__more mt-auto" aria-hidden="true"><?php echo esc_html( $elev8_link['title'] ); ?> &rarr;</span>
								<?php endif; ?>
							</div>

						</article>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php elev8_block_placeholder( $is_preview, __( 'Add cards in the block settings.', 'elev8' ) ); ?>
		<?php endif; ?>

	</div>
</section>
