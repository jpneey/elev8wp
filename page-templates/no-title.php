<?php
/**
 * Template Name: No title
 * Template Post Type: page
 *
 * Page without the title header, for pages built entirely from blocks
 * (e.g. a home page that starts with a hero block).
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
		get_template_part( 'template-parts/single/single', 'page', array( 'show_title' => false ) );
	endwhile;
	?>
</main>

<?php
get_footer();
