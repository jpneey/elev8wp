<?php
/**
 * 404: page not found.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main">
	<section class="container py-5 text-center">
		<p class="display-1 fw-bold text-primary mb-0">404</p>
		<h1 class="h2 mb-3"><?php esc_html_e( 'Page not found', 'elev8' ); ?></h1>
		<p class="lead mb-4"><?php esc_html_e( 'The page you were looking for has moved or doesn\'t exist.', 'elev8' ); ?></p>

		<div class="mx-auto mb-4" style="max-width: 28rem;">
			<?php get_search_form(); ?>
		</div>

		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'elev8' ); ?></a>
	</section>
</main>

<?php
get_footer();
