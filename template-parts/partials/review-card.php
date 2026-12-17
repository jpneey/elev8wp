<?php
/**
 * Review card: stars, quote, reviewer.
 *
 * Used by the Reviews block; reusable anywhere with
 *   get_template_part( 'template-parts/partials/review-card', null, array( 'review' => elev8_get_review( $id ) ) );
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

$elev8_r = $args['review'] ?? null;
if ( ! $elev8_r ) {
	return;
}

$elev8_meta = array_filter(
	array(
		$elev8_r['source'],
		$elev8_r['date'] ? wp_date( get_option( 'date_format' ), $elev8_r['date']->getTimestamp() ) : '',
	)
);
?>
<figure class="review-card card h-100 mb-0">
	<div class="card-body d-flex flex-column">

		<?php echo elev8_star_rating( $elev8_r['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>

		<blockquote class="review-card__quote mt-3 mb-4">
			<?php echo wp_kses_post( wpautop( esc_html( $elev8_r['quote'] ) ) ); ?>
		</blockquote>

		<figcaption class="review-card__author mt-auto d-flex align-items-center gap-3">
			<?php if ( $elev8_r['photo'] ) : ?>
				<?php echo wp_get_attachment_image( $elev8_r['photo'], 'thumbnail', false, array( 'class' => 'review-card__photo', 'alt' => '' ) ); ?>
			<?php else : ?>
				<span class="review-card__initial" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $elev8_r['name'], 0, 1 ) ) ); ?></span>
			<?php endif; ?>

			<span class="d-block">
				<cite class="review-card__name d-block fst-normal fw-semibold"><?php echo esc_html( $elev8_r['name'] ); ?></cite>
				<?php if ( $elev8_r['role'] ) : ?>
					<span class="d-block small text-body-secondary"><?php echo esc_html( $elev8_r['role'] ); ?></span>
				<?php endif; ?>
				<?php if ( $elev8_meta ) : ?>
					<span class="d-block small text-body-secondary">
						<?php if ( $elev8_r['link'] ) : ?>
							<a class="text-reset" href="<?php echo esc_url( $elev8_r['link'] ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( implode( ' · ', $elev8_meta ) ); ?></a>
						<?php else : ?>
							<?php echo esc_html( implode( ' · ', $elev8_meta ) ); ?>
						<?php endif; ?>
					</span>
				<?php endif; ?>
			</span>
		</figcaption>

	</div>
</figure>
