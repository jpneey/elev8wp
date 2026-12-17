<?php
/**
 * FAQs block: Bootstrap accordion plus FAQPage structured data.
 *
 * Fields (acf-json/group_elev8_faqs.json): items (repeater: question,
 * answer), open_first, schema. The intro is inner blocks.
 *
 * Structured data from every FAQs block on the page is merged into one
 * FAQPage script in the footer (see elev8_faq_schema()).
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$elev8_items      = get_field( 'items' ) ?: array();
$elev8_open_first = (bool) get_field( 'open_first' );
$elev8_id         = 'faqs-' . substr( md5( $block['id'] ?? wp_unique_id() ), 0, 8 );

if ( $elev8_items && get_field( 'schema' ) && ! $is_preview ) {
	elev8_faq_schema( $elev8_items );
}

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 2,
			'placeholder' => __( 'Frequently asked questions', 'elev8' ),
		),
	),
);
?>
<section <?php echo elev8_block_attrs( $block, array( 'faqs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="container">
		<div class="faqs__inner mx-auto">

			<div class="block-intro">
				<?php elev8_inner_blocks( $elev8_template, array( 'core/heading', 'core/paragraph' ) ); ?>
			</div>

			<?php if ( $elev8_items ) : ?>
				<div class="accordion" id="<?php echo esc_attr( $elev8_id ); ?>">
					<?php foreach ( $elev8_items as $elev8_i => $elev8_item ) : ?>
						<?php
						$elev8_open    = $elev8_open_first && 0 === $elev8_i;
						$elev8_item_id = $elev8_id . '-' . $elev8_i;
						?>
						<div class="accordion-item">
							<h3 class="accordion-header" id="<?php echo esc_attr( $elev8_item_id ); ?>-q">
								<button class="accordion-button<?php echo $elev8_open ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $elev8_item_id ); ?>-a" aria-expanded="<?php echo $elev8_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $elev8_item_id ); ?>-a">
									<?php echo esc_html( $elev8_item['question'] ); ?>
								</button>
							</h3>
							<div id="<?php echo esc_attr( $elev8_item_id ); ?>-a" class="accordion-collapse collapse<?php echo $elev8_open ? ' show' : ''; ?>" aria-labelledby="<?php echo esc_attr( $elev8_item_id ); ?>-q" data-bs-parent="#<?php echo esc_attr( $elev8_id ); ?>">
								<div class="accordion-body">
									<?php echo wp_kses_post( $elev8_item['answer'] ); ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<?php elev8_block_placeholder( $is_preview, __( 'Add questions in the block settings.', 'elev8' ) ); ?>
			<?php endif; ?>

		</div>
	</div>
</section>
