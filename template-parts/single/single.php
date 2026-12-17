<?php
/**
 * Default single item: header, featured image, content.
 *
 * Fallback for any post type without its own single-{post_type}.php.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php get_template_part( 'template-parts/partials/page-header', null, array( 'title' => get_the_title() ) ); ?>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="container mb-5">
			<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded w-100' ) ); ?>
		</div>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/partials/content' ); ?>

</article>
