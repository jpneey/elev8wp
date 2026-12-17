<?php
/**
 * Secure Custom Fields integration.
 *
 * Field groups are stored as JSON in acf-json/ so they live in version
 * control. Changes made in Custom Fields → Field Groups are written back to
 * that folder. On another environment, groups that differ show under
 * "Sync available" until synced, but they work straight from the JSON.
 *
 * @package elev8
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'acf/settings/save_json', fn() => ELEV8_DIR . '/acf-json' );

add_filter(
	'acf/settings/load_json',
	static function ( array $paths ): array {
		$paths[] = ELEV8_DIR . '/acf-json';
		return array_unique( $paths );
	}
);

/**
 * Hide the Custom Fields admin menu outside local and development
 * environments, so field groups are changed in code and deployed, not
 * edited on the live site. Set WP_ENVIRONMENT_TYPE in wp-config.php.
 */
add_filter(
	'acf/settings/show_admin',
	static fn( $show ) => in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ? $show : false
);

add_action( 'admin_notices', 'elev8_scf_missing_notice' );

/**
 * Warn when Secure Custom Fields is inactive: the theme's blocks need it.
 */
function elev8_scf_missing_notice(): void {
	if ( function_exists( 'acf_register_block_type' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'The elev8 theme needs the Secure Custom Fields plugin. Its blocks will not render until the plugin is active.', 'elev8' )
	);
}
