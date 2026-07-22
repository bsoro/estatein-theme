<?php
/**
 * Navigation provider.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Providers;

use Estatein\Core\ServiceProvider;
use Estatein\Services\Navigation;

/**
 * Wires menu presentation filters.
 */
final class NavigationProvider extends ServiceProvider {

	/**
	 * Register bindings and hooks.
	 */
	public function register(): void {
		$this->container->singleton( Navigation::class, static fn(): Navigation => new Navigation() );

		$navigation = $this->container->get( Navigation::class );
		assert( $navigation instanceof Navigation );
		$navigation->register();
	}
}
