<?php
/**
 * Site footer and document close.
 *
 * The footer itself is the block template part parts/footer.html, editable
 * in Appearance → Patterns → Template Parts.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;
?>

<footer id="site-footer" class="site-footer">
	<?php echo elev8_get_block_part( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput -- rendered block markup. ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
