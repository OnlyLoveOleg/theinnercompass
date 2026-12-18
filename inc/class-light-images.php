<?php
/**
 * Render-time image and list refinements for the bundled patterns.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adjusts loading hints on core Image blocks and restores list semantics,
 * without adding attributes that would invalidate saved block markup.
 */
final class Light_Images {

	/**
	 * Images that sit above the fold and should load immediately.
	 *
	 * @var string[]
	 */
	private const EAGER_CLASSES = array( 'light-hero__photo' );

	/**
	 * Images that may load lazily.
	 *
	 * @var string[]
	 */
	private const LAZY_CLASSES = array(
		'light-services__image',
		'light-story__photo',
		'light-v1__image',
		'light-area__graphic',
	);

	/**
	 * Lists styled without markers that keep their list role in WebKit.
	 *
	 * @var string[]
	 */
	private const LIST_CLASSES = array( 'light-hero__trust', 'light-area__locations' );

	/**
	 * Declare hooks.
	 *
	 * @param Light_Loader $loader Hook Loader.
	 * @return void
	 */
	public function register( Light_Loader $loader ): void {
		$loader->add_filter( 'render_block_core/image', array( $this, 'loading_hints' ), 10, 2 );
		$loader->add_filter( 'render_block_core/list', array( $this, 'list_role' ), 10, 2 );
	}

	/**
	 * Eager, high-priority hero image; lazy decoding for the rest.
	 *
	 * @param string               $html  Rendered Image block.
	 * @param array<string, mixed> $block Parsed block data.
	 * @return string
	 */
	public function loading_hints( string $html, array $block ): string {
		$classes = self::classes( $block );
		$eager   = (bool) array_intersect( self::EAGER_CLASSES, $classes );
		$lazy    = (bool) array_intersect( self::LAZY_CLASSES, $classes );
		if ( ! $eager && ! $lazy ) {
			return $html;
		}

		$image = new WP_HTML_Tag_Processor( $html );
		if ( ! $image->next_tag( 'img' ) ) {
			return $html;
		}
		$image->set_attribute( 'decoding', 'async' );
		if ( $eager ) {
			$image->set_attribute( 'loading', 'eager' );
			$image->set_attribute( 'fetchpriority', 'high' );
		} else {
			$image->set_attribute( 'loading', 'lazy' );
			$image->remove_attribute( 'fetchpriority' );
		}
		return $image->get_updated_html();
	}

	/**
	 * Add role="list" at render time so native serialization stays untouched.
	 *
	 * @param string               $html  Rendered List block.
	 * @param array<string, mixed> $block Parsed block data.
	 * @return string
	 */
	public function list_role( string $html, array $block ): string {
		if ( ! array_intersect( self::LIST_CLASSES, self::classes( $block ) ) ) {
			return $html;
		}
		$list = new WP_HTML_Tag_Processor( $html );
		if ( $list->next_tag( 'ul' ) ) {
			$list->set_attribute( 'role', 'list' );
		}
		return $list->get_updated_html();
	}

	/**
	 * Custom class names of a parsed block.
	 *
	 * @param array<string, mixed> $block Parsed block data.
	 * @return string[]
	 */
	private static function classes( array $block ): array {
		$class_name = $block['attrs']['className'] ?? '';
		return is_string( $class_name ) ? explode( ' ', $class_name ) : array();
	}
}
