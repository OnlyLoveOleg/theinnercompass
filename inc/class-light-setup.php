<?php
/**
 * Theme setup.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Translation domain, theme supports and the pattern category.
 */
final class Light_Setup {

	/**
	 * Declare hooks.
	 *
	 * @param Light_Loader $loader Hook Loader.
	 * @return void
	 */
	public function register( Light_Loader $loader ): void {
		$loader->add_action( 'after_setup_theme', array( $this, 'setup' ) );
		$loader->add_action( 'init', array( $this, 'register_pattern_category' ) );
	}

	/**
	 * Load translations and declare theme supports.
	 *
	 * @return void
	 */
	public function setup(): void {
		load_theme_textdomain( 'light', LIGHT_DIR . '/languages' );
		add_theme_support( 'custom-logo' );
	}

	/**
	 * Group the theme's patterns in the inserter.
	 *
	 * @return void
	 */
	public function register_pattern_category(): void {
		register_block_pattern_category(
			'light',
			array( 'label' => __( 'Light', 'light' ) )
		);
	}
}
