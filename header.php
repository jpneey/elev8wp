<?php
/**
 * Document head and site header.
 *
 * The header itself is the block template part parts/header.html, editable
 * in Appearance → Patterns → Template Parts.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

// Render before wp_head() so the blocks' styles print in the <head>.
$elev8_header = elev8_get_block_part( 'header' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'elev8' ); ?></a>

<header id="site-header" class="site-header">
	<?php echo $elev8_header; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered block markup. ?>
</header>
