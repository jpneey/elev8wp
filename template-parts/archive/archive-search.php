<?php
/**
 * Search results: a single column list, since results mix post types.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

get_template_part(
	'template-parts/partials/page-header',
	null,
	array( 'title' => elev8_listing_title() )
);
?>

<div class="container pb-5">
	<div class="mx-auto mw-content">

		<div class="mb-5">
			<?php get_search_form(); ?>
		</div>

		<?php if ( have_posts() ) : ?>

			<ol class="list-unstyled">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li <?php post_class( 'border-bottom pb-4 mb-4' ); ?>>
						<p class="small text-uppercase text-body-secondary mb-1"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p>
						<h2 class="h4"><a class="text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="mb-0"><?php echo esc_html( get_the_excerpt() ); ?></p>
					</li>
				<?php endwhile; ?>
			</ol>

			<?php elev8_pagination(); ?>

		<?php else : ?>

			<?php get_template_part( 'template-parts/partials/no-results' ); ?>

		<?php endif; ?>
	</div>
</div>
