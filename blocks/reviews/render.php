<?php
/**
 * Reviews block.
 *
 * Fields (acf-json/group_elev8_reviews.json): selection, items, count,
 * min_rating, layout, columns, show_summary. The intro is inner blocks.
 * Review data comes from the elev8_review post type (inc/reviews.php).
 *
 * No Review/AggregateRating structured data: search engines ignore reviews a
 * business publishes about itself on its own site.
 *
 * @package elev8
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$elev8_layout  = 'slider' === get_field( 'layout' ) ? 'slider' : 'grid';
$elev8_columns = '2' === (string) get_field( 'columns' ) ? 2 : 3;

if ( 'choose' === get_field( 'selection' ) ) {
	$elev8_ids = array_map( 'intval', (array) get_field( 'items' ) );
} else {
	$elev8_min = get_field( 'min_rating' );
	$elev8_ids = elev8_latest_review_ids( (int) ( get_field( 'count' ) ?: 6 ), is_numeric( $elev8_min ) ? (int) $elev8_min : 1 );
}

$elev8_reviews = array_map( 'elev8_get_review', array_filter( $elev8_ids, fn( $id ) => 'publish' === get_post_status( $id ) ) );
$elev8_summary = get_field( 'show_summary' ) ? elev8_review_summary() : null;
$elev8_label   = wp_unique_id( 'reviews-label-' );

$elev8_template = array(
	array(
		'core/heading',
		array(
			'level'       => 2,
			'placeholder' => __( 'What our customers say', 'elev8' ),
		),
	),
);

$elev8_grid = 2 === $elev8_columns ? 'row-cols-1 row-cols-md-2' : 'row-cols-1 row-cols-md-2 row-cols-lg-3';
?>
<section <?php echo elev8_block_attrs( $block, array( 'reviews', 'reviews--' . $elev8_layout ), array( 'style' => '--reviews-columns: ' . $elev8_columns . ';' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="container">

		<div class="block-intro reviews__intro">
			<div id="<?php echo esc_attr( $elev8_label ); ?>">
				<?php elev8_inner_blocks( $elev8_template, array( 'core/heading', 'core/paragraph' ) ); ?>
			</div>

			<?php if ( $elev8_summary && $elev8_summary['count'] ) : ?>
				<p class="reviews__summary mb-0">
					<?php echo elev8_star_rating( $elev8_summary['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
					<span>
						<?php
						printf(
							/* translators: 1: average rating, 2: number of reviews. */
							esc_html( _n( '%1$s out of 5 from %2$s review', '%1$s out of 5 from %2$s reviews', $elev8_summary['count'], 'elev8' ) ),
							'<strong>' . esc_html( number_format_i18n( $elev8_summary['average'], 1 ) ) . '</strong>',
							esc_html( number_format_i18n( $elev8_summary['count'] ) )
						);
						?>
					</span>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( ! $elev8_reviews ) : ?>

			<?php elev8_block_placeholder( $is_preview, __( 'No reviews to show. Add some under Reviews in the admin menu, or change the block settings.', 'elev8' ) ); ?>

		<?php elseif ( 'slider' === $elev8_layout ) : ?>

			<div class="reviews__slider" data-reviews-slider>
				<div class="reviews__track" role="region" aria-labelledby="<?php echo esc_attr( $elev8_label ); ?>" tabindex="0">
					<?php foreach ( $elev8_reviews as $elev8_review ) : ?>
						<div class="reviews__slide">
							<?php get_template_part( 'template-parts/partials/review-card', null, array( 'review' => $elev8_review ) ); ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="reviews__controls">
					<button type="button" class="reviews__arrow" data-reviews-prev aria-label="<?php esc_attr_e( 'Previous reviews', 'elev8' ); ?>">
						<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
					<button type="button" class="reviews__arrow" data-reviews-next aria-label="<?php esc_attr_e( 'Next reviews', 'elev8' ); ?>">
						<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
				</div>
			</div>

		<?php else : ?>

			<div class="row <?php echo esc_attr( $elev8_grid ); ?> g-4">
				<?php foreach ( $elev8_reviews as $elev8_review ) : ?>
					<div class="col">
						<?php get_template_part( 'template-parts/partials/review-card', null, array( 'review' => $elev8_review ) ); ?>
					</div>
				<?php endforeach; ?>
			</div>

		<?php endif; ?>

	</div>
</section>
