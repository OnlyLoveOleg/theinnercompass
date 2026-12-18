<?php
/**
 * Hook Loader.
 *
 * @package Light
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Collects actions and filters from theme components and registers them in one place.
 */
final class Light_Loader {

	/**
	 * Queued actions.
	 *
	 * @var array<int, array{hook: string, callback: callable, priority: int, accepted_args: int}>
	 */
	private array $actions = array();

	/**
	 * Queued filters.
	 *
	 * @var array<int, array{hook: string, callback: callable, priority: int, accepted_args: int}>
	 */
	private array $filters = array();

	/**
	 * Queue an action.
	 *
	 * @param string   $hook          Action name.
	 * @param callable $callback      Callback.
	 * @param int      $priority      Priority.
	 * @param int      $accepted_args Number of accepted arguments.
	 * @return void
	 */
	public function add_action( string $hook, callable $callback, int $priority = 10, int $accepted_args = 1 ): void {
		$this->actions[] = compact( 'hook', 'callback', 'priority', 'accepted_args' );
	}

	/**
	 * Queue a filter.
	 *
	 * @param string   $hook          Filter name.
	 * @param callable $callback      Callback.
	 * @param int      $priority      Priority.
	 * @param int      $accepted_args Number of accepted arguments.
	 * @return void
	 */
	public function add_filter( string $hook, callable $callback, int $priority = 10, int $accepted_args = 1 ): void {
		$this->filters[] = compact( 'hook', 'callback', 'priority', 'accepted_args' );
	}

	/**
	 * Register every queued hook with WordPress.
	 *
	 * @return void
	 */
	public function run(): void {
		foreach ( $this->filters as $hook ) {
			add_filter( $hook['hook'], $hook['callback'], $hook['priority'], $hook['accepted_args'] );
		}
		foreach ( $this->actions as $hook ) {
			add_action( $hook['hook'], $hook['callback'], $hook['priority'], $hook['accepted_args'] );
		}
	}
}
