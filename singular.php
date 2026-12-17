<?php
/**
 * Single-item router: posts, pages, attachments and custom post types.
 *
 * Loads template-parts/single/single-{post_type}.php, falling back to
 * single.php. Page templates in page-templates/ load the same parts with
 * different $args.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/single/single', get_post_type() );
	endwhile;
	?>
</main>

<?php
get_footer();
