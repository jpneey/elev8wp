<?php
/**
 * Single blog post: header with date, author and categories, then content.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

ob_start();
elev8_posted_on();
$elev8_meta = ob_get_clean();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	get_template_part(
		'template-parts/partials/page-header',
		null,
		array(
			'title' => get_the_title(),
			'meta'  => $elev8_meta,
		)
	);
	?>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="container mb-5">
			<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded w-100' ) ); ?>
		</div>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/partials/content' ); ?>

	<footer class="container py-4">
		<div class="mx-auto mw-content border-top pt-4">
			<?php elev8_post_categories(); ?>
		</div>
	</footer>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container pb-5">
			<div class="mx-auto mw-content">
				<?php comments_template(); ?>
			</div>
		</div>
	<?php endif; ?>

</article>
