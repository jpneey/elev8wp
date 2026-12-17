<?php
/**
 * Listing router: blog home, archives, search and empty results.
 *
 * Loads template-parts/archive/archive-{variant}.php, falling back to
 * archive.php. The variant is the post type, or "search" on search pages.
 * For a custom listing, add e.g. template-parts/archive/archive-elev8_review.php.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main">
	<?php get_template_part( 'template-parts/archive/archive', elev8_archive_variant() ); ?>
</main>

<?php
get_footer();
