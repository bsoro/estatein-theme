<?php
/**
 * Minimal service container.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Core;

use Closure;
use RuntimeException;

/**
 * A small PSR-11-style container providing lazy singletons.
 * Keeps constructor injection possible without a framework dependency.
 */
final class Container {

	/**
	 * Registered factories keyed by service id.
	 *
	 * @var array<string, Closure(Container): mixed>
	 */
	private array $factories = array();

	/**
	 * Resolved singleton instances keyed by service id.
	 *
	 * @var array<string, mixed>
	 */
	private array $instances = array();

	/**
	 * Register a lazy singleton factory.
	 *
	 * @param string  $id      Service id (usually a class name).
	 * @param Closure $factory Factory receiving the container.
	 *
	 * @phpstan-param Closure(Container): mixed $factory
	 */
	public function singleton( string $id, Closure $factory ): void {
		$this->factories[ $id ] = $factory;
	}

	/**
	 * Resolve a service, instantiating it on first access.
	 *
	 * @param string $id Service id.
	 * @throws RuntimeException When the service is unknown.
	 */
	public function get( string $id ): mixed {
		if ( array_key_exists( $id, $this->instances ) ) {
			return $this->instances[ $id ];
		}

		if ( isset( $this->factories[ $id ] ) ) {
			$this->instances[ $id ] = ( $this->factories[ $id ] )( $this );

			return $this->instances[ $id ];
		}

		// Zero-config fallback: instantiate concrete classes directly.
		if ( class_exists( $id ) ) {
			$this->instances[ $id ] = new $id();

			return $this->instances[ $id ];
		}

		throw new RuntimeException( sprintf( 'Service "%s" is not registered in the container.', esc_html( $id ) ) );
	}

	/**
	 * Whether a service id can be resolved.
	 *
	 * @param string $id Service id.
	 */
	public function has( string $id ): bool {
		return isset( $this->factories[ $id ] ) || isset( $this->instances[ $id ] ) || class_exists( $id );
	}
}
