<?php
/**
 * Default listing: page header, card grid, pagination.
 *
 * Used for the blog, category/tag/date/author archives and any post type
 * without its own archive-{post_type}.php.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

get_template_part(
	'template-parts/partials/page-header',
	null,
	array(
		'title'       => elev8_listing_title(),
		'description' => is_archive() ? get_the_archive_description() : '',
		'width'       => 'container',
	)
);
?>

<div class="container pb-5">
	<?php if ( have_posts() ) : ?>

		<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<div class="col">
					<?php get_template_part( 'template-parts/partials/card', get_post_type() ); ?>
				</div>
			<?php endwhile; ?>
		</div>

		<?php elev8_pagination(); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/partials/no-results' ); ?>

	<?php endif; ?>
</div>
