<?php
/**
 * Message for empty listings and searches.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="text-center py-5">
	<?php if ( is_search() ) : ?>
		<p class="lead"><?php esc_html_e( 'Nothing matched your search. Try different words.', 'elev8' ); ?></p>
	<?php else : ?>
		<p class="lead"><?php esc_html_e( 'There\'s nothing here yet.', 'elev8' ); ?></p>
	<?php endif; ?>
</div>
