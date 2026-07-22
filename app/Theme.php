<?php
/**
 * Theme kernel.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein;

use Estatein\Core\Container;
use Estatein\Core\ServiceProvider;
use Estatein\Providers\AssetsProvider;
use Estatein\Providers\ContentProvider;
use Estatein\Providers\NavigationProvider;
use Estatein\Providers\OptionsProvider;
use Estatein\Providers\SeoProvider;
use Estatein\Providers\ThemeSetupProvider;

/**
 * Boots the theme by registering every service provider
 * against a shared service container.
 */
final class Theme {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * Service container shared by all providers.
	 *
	 * @var Container
	 */
	private Container $container;

	/**
	 * Service providers to boot, in order.
	 *
	 * @var array<int, class-string<ServiceProvider>>
	 */
	private array $providers = array(
		ThemeSetupProvider::class,
		AssetsProvider::class,
		OptionsProvider::class,
		NavigationProvider::class,
		ContentProvider::class,
		SeoProvider::class,
	);

	/**
	 * Private constructor — use instance().
	 */
	private function __construct() {
		$this->container = new Container();
	}

	/**
	 * Access the shared theme instance.
	 */
	public static function instance(): self {
		return self::$instance ??= new self();
	}

	/**
	 * Register and boot all service providers.
	 */
	public function boot(): void {
		foreach ( $this->providers as $provider_class ) {
			$provider = new $provider_class( $this->container );
			$provider->register();
		}

		do_action( 'estatein_booted', $this->container );
	}

	/**
	 * Expose the container for template helpers.
	 */
	public function container(): Container {
		return $this->container;
	}
}
