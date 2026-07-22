<?php
/**
 * Options provider.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Providers;

use Estatein\Core\ServiceProvider;
use Estatein\Services\ThemeOptions;

/**
 * Wires the ThemeOptions settings page into WordPress.
 */
final class OptionsProvider extends ServiceProvider {

	/**
	 * Register bindings and hooks.
	 */
	public function register(): void {
		$this->container->singleton( ThemeOptions::class, static fn(): ThemeOptions => new ThemeOptions() );

		$options = $this->container->get( ThemeOptions::class );
		assert( $options instanceof ThemeOptions );
		$options->register();
	}
}
