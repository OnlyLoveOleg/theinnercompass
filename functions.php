<?php
/**
 * Theme bootstrap: constants, components and the hook Loader.
 *
 * Every hook is registered through Light_Loader. Components only declare
 * their hooks in register(); nothing is hooked from a constructor.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LIGHT_VERSION', (string) wp_get_theme( get_template() )->get( 'Version' ) );
define( 'LIGHT_DIR', get_template_directory() );

require_once LIGHT_DIR . '/inc/class-light-loader.php';
require_once LIGHT_DIR . '/inc/class-light-setup.php';
require_once LIGHT_DIR . '/inc/class-light-assets.php';
require_once LIGHT_DIR . '/inc/class-light-images.php';
require_once LIGHT_DIR . '/inc/class-light-header.php';
require_once LIGHT_DIR . '/inc/class-light-security.php';

/**
 * Build the Loader, let each component declare its hooks, then register them.
 *
 * @return void
 */
function light_boot() {
	$loader     = new Light_Loader();
	$components = array(
		new Light_Setup(),
		new Light_Assets(),
		new Light_Images(),
		new Light_Header(),
		new Light_Security(),
	);

	foreach ( $components as $component ) {
		$component->register( $loader );
	}

	$loader->run();
}
light_boot();
