<?php
/**
 * Service provider base class.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Core;

/**
 * Base class every theme service provider extends.
 * Providers receive the shared container and hook into WordPress
 * inside register().
 */
abstract class ServiceProvider {

	/**
	 * Shared service container.
	 *
	 * @var Container
	 */
	protected Container $container;

	/**
	 * Store the container reference.
	 *
	 * @param Container $container Shared container.
	 */
	public function __construct( Container $container ) {
		$this->container = $container;
	}

	/**
	 * Register bindings and WordPress hooks.
	 */
	abstract public function register(): void;
}
