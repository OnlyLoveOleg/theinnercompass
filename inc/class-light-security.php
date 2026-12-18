<?php
/**
 * Small theme-level safeguards. Authentication and host policy belong elsewhere.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hides the generator tag and adds conservative response headers.
 */
final class Light_Security {

	/**
	 * Declare hooks.
	 *
	 * @param Light_Loader $loader Hook Loader.
	 * @return void
	 */
	public function register( Light_Loader $loader ): void {
		$loader->add_filter( 'the_generator', '__return_empty_string' );
		$loader->add_filter( 'wp_headers', array( $this, 'headers' ) );
	}

	/**
	 * Add headers without overriding a host's stronger policy.
	 *
	 * @param array<string, string> $headers Response headers.
	 * @return array<string, string>
	 */
	public function headers( array $headers ): array {
		$headers['X-Content-Type-Options'] ??= 'nosniff';
		$headers['Referrer-Policy']        ??= 'strict-origin-when-cross-origin';
		return $headers;
	}
}
