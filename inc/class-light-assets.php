<?php
/**
 * Stylesheets and resource hints.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the shared stylesheets on the front end and in the block editor.
 */
final class Light_Assets {

	/**
	 * Stylesheets loaded on the front end and in the editor, in dependency order.
	 *
	 * @var array<string, array{file: string, deps: string[]}>
	 */
	private const BLOCK_STYLES = array(
		'light-base'          => array(
			'file' => 'assets/css/base.css',
			'deps' => array(),
		),
		'light-design-system' => array(
			'file' => 'assets/css/design-system.css',
			'deps' => array( 'light-base' ),
		),
		'light-header'        => array(
			'file' => 'assets/css/header.css',
			'deps' => array( 'light-design-system' ),
		),
		'light-homepage'      => array(
			'file' => 'assets/css/homepage.css',
			'deps' => array( 'light-design-system' ),
		),
	);

	/**
	 * Declare hooks.
	 *
	 * @param Light_Loader $loader Hook Loader.
	 * @return void
	 */
	public function register( Light_Loader $loader ): void {
		$loader->add_action( 'enqueue_block_assets', array( $this, 'enqueue_block_styles' ) );
		$loader->add_filter( 'wp_preload_resources', array( $this, 'preload_font' ) );
	}

	/**
	 * Enqueue the same small stylesheets on the front end and in the editor canvas.
	 *
	 * @return void
	 */
	public function enqueue_block_styles(): void {
		foreach ( self::BLOCK_STYLES as $handle => $style ) {
			wp_enqueue_style(
				$handle,
				get_theme_file_uri( $style['file'] ),
				$style['deps'],
				LIGHT_VERSION
			);
		}
	}

	/**
	 * Discover the single self-hosted font early; optional display avoids late swaps.
	 *
	 * @param array<int, array<string, string>> $resources Resource hints.
	 * @return array<int, array<string, string>>
	 */
	public function preload_font( array $resources ): array {
		$resources[] = array(
			'href'        => get_theme_file_uri( 'assets/fonts/inter-latin-variable.woff2' ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
		return $resources;
	}
}
