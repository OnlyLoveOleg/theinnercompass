<?php
/**
 * Compact-on-scroll header, driven by the Interactivity API.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds Interactivity API directives to the header Group at render time and
 * loads its view module. The native Navigation block keeps its own mobile overlay.
 */
final class Light_Header {

	/**
	 * Interactivity store namespace.
	 */
	private const STORE = 'light/header';

	/**
	 * Class name that marks the header Group.
	 */
	private const HEADER_CLASS = 'light-header';

	/**
	 * Declare hooks.
	 *
	 * @param Light_Loader $loader Hook Loader.
	 * @return void
	 */
	public function register( Light_Loader $loader ): void {
		$loader->add_action( 'init', array( $this, 'register_module' ) );
		$loader->add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_module' ) );
		$loader->add_filter( 'render_block_core/group', array( $this, 'add_directives' ), 10, 2 );
	}

	/**
	 * Register the header view module.
	 *
	 * @return void
	 */
	public function register_module(): void {
		wp_register_script_module(
			'@light/header',
			get_theme_file_uri( 'assets/js/header.js' ),
			array( '@wordpress/interactivity' ),
			LIGHT_VERSION
		);
	}

	/**
	 * Enqueue the module and seed its server state on the front end.
	 *
	 * @return void
	 */
	public function enqueue_module(): void {
		wp_interactivity_state( self::STORE, array( 'isCompact' => false ) );
		wp_enqueue_script_module( '@light/header' );
	}

	/**
	 * Attach directives to the header Group without changing its saved markup.
	 *
	 * @param string               $html  Rendered Group block.
	 * @param array<string, mixed> $block Parsed block data.
	 * @return string
	 */
	public function add_directives( string $html, array $block ): string {
		$class_name = $block['attrs']['className'] ?? '';
		if ( is_admin() || ! is_string( $class_name ) || ! in_array( self::HEADER_CLASS, explode( ' ', $class_name ), true ) ) {
			return $html;
		}

		$header = new WP_HTML_Tag_Processor( $html );
		if ( ! $header->next_tag() ) {
			return $html;
		}
		$header->set_attribute( 'data-wp-interactive', self::STORE );
		$header->set_attribute( 'data-wp-class--is-compact', 'state.isCompact' );
		$header->set_attribute( 'data-wp-init', 'callbacks.update' );
		$header->set_attribute( 'data-wp-on-async-window--scroll', 'callbacks.update' );
		$header->set_attribute( 'data-wp-on-async-window--resize', 'callbacks.update' );
		return $header->get_updated_html();
	}
}
