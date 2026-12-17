<?php
/**
 * Search form, in Bootstrap's input-group markup.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

$elev8_search_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $elev8_search_id ); ?>"><?php esc_html_e( 'Search for:', 'elev8' ); ?></label>
	<div class="input-group">
		<input type="search" class="form-control" id="<?php echo esc_attr( $elev8_search_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search&hellip;', 'elev8' ); ?>">
		<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search', 'elev8' ); ?></button>
	</div>
</form>
