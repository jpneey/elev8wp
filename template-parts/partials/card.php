<?php
/**
 * Card for listings: image, title, excerpt, link.
 *
 * Loaded as template-parts/partials/card-{post_type}.php if one exists.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;
?>

<article <?php post_class( 'card h-100 border-0 shadow-sm' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top object-fit-cover', 'style' => 'aspect-ratio: 16 / 9;' ) ); ?>
	<?php endif; ?>

	<div class="card-body d-flex flex-column">
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="small text-body-secondary mb-2"><?php echo esc_html( get_the_date() ); ?></p>
		<?php endif; ?>

		<h2 class="h5 card-title">
			<a class="stretched-link text-decoration-none text-body" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="card-text mb-0"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>

</article>
