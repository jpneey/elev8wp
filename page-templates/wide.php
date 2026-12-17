<?php
/**
 * Template Name: Wide
 * Template Post Type: page
 *
 * Page with every block at the wide width (1320px) instead of the content
 * width (760px).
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
		get_template_part( 'template-parts/single/single', 'page', array( 'width' => 'wide' ) );
	endwhile;
	?>
</main>

<?php
get_footer();
