<?php
/**
 * Page: optional title header, then block content.
 *
 * Page templates pass $args to change the layout:
 *   show_title (bool)   Show the page header. Default true.
 *   width      (string) 'content' (760px) or 'wide' (1320px). Default 'content'.
 *
 * Full-width blocks (align: full) always span the viewport.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

$elev8_args = wp_parse_args(
	$args ?? array(),
	array(
		'show_title' => true,
		'width'      => 'content',
	)
);
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php if ( $elev8_args['show_title'] ) : ?>
		<?php get_template_part( 'template-parts/partials/page-header', null, array( 'title' => get_the_title() ) ); ?>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/partials/content', null, array( 'width' => $elev8_args['width'] ) ); ?>

</article>
