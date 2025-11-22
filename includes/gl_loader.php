<?php

/**
 * Register all actions and filters for the plugin
 *
 * @link       https://luis-saravia.com
 * @since      1.0.0
 *
 * @package    Good_Life
 * @subpackage Good_Life/includes
 */

class GL_Loader {

	/**
	 * The single instance of the class
	 *
	 * @since 1.0.0
	 * @var GL_Loader|null
	 */
	private static $instance = null;

	/**
	 * The array of actions registered with WordPress.
	 *
	 * @since    1.0.0
	 * @var      array
	 */
	protected $actions;

	/**
	 * The array of filters registered with WordPress.
	 *
	 * @since    1.0.0
	 * @var      array
	 */
	protected $filters;

	/**
	 * Private constructor to prevent direct instantiation
	 *
	 * @since 1.0.0
	 */
	private function __construct() {
		$this->actions = array();
		$this->filters = array();
	}

	/**
	 * Accessor: Get the single instance of the loader
	 *
	 * @since 1.0.0
	 * @return GL_Loader
	 */
	public static function get_instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Add a new action to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Add a new filter to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
	}

	/**
	 * Utility to register actions/filters into the internal collection
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function add( $hooks, $hook, $component, $callback, $priority, $accepted_args ) {

		$hooks[] = array(
			'hook'          => $hook,
			'component'     => $component,
			'callback'      => $callback,
			'priority'      => $priority,
			'accepted_args' => $accepted_args
		);

		return $hooks;
	}

	/**
	 * Register all filters and actions with WordPress
	 *
	 * @since 1.0.0
	 */
	public function run() {

		foreach ( $this->filters as $hook ) {
			add_filter(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['accepted_args']
			);
		}

		foreach ( $this->actions as $hook ) {
			add_action(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['accepted_args']
			);
		}

	}

}
