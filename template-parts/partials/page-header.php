<?php
/**
 * Page header: title, with optional meta line and description.
 *
 * $args:
 *   title       (string) Heading text. HTML allowed (archive titles contain spans).
 *   meta        (string) Line above the title, e.g. date and author. HTML allowed.
 *   description (string) Text below the title. HTML allowed.
 *   width       (string) 'content': centred reading column, lines up with post
 *                        text (default). 'container': full container width,
 *                        lines up with card grids on listing pages.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

$elev8_args = wp_parse_args(
	$args ?? array(),
	array(
		'title'       => '',
		'meta'        => '',
		'description' => '',
		'width'       => 'content',
	)
);
?>

<header class="page-header container py-5">
	<div class="<?php echo 'container' === $elev8_args['width'] ? '' : 'mx-auto mw-content'; ?>">

		<?php if ( $elev8_args['meta'] ) : ?>
			<p class="small text-body-secondary mb-2"><?php echo wp_kses_post( $elev8_args['meta'] ); ?></p>
		<?php endif; ?>

		<h1 class="page-title mb-0"><?php echo wp_kses_post( $elev8_args['title'] ); ?></h1>

		<?php if ( $elev8_args['description'] ) : ?>
			<div class="lead mt-3"><?php echo wp_kses_post( $elev8_args['description'] ); ?></div>
		<?php endif; ?>

	</div>
</header>
