<?php
/**
 * Content provider — post types, taxonomies and meta boxes.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Providers;

use Estatein\APIs\FormController;
use Estatein\Core\ServiceProvider;
use Estatein\PostTypes\Client;
use Estatein\PostTypes\Faq;
use Estatein\PostTypes\Inquiry;
use Estatein\PostTypes\Office;
use Estatein\PostTypes\Property;
use Estatein\PostTypes\TeamMember;
use Estatein\PostTypes\Testimonial;
use Estatein\Services\Meta\ClientMeta;
use Estatein\Services\Meta\HomeHeroMeta;
use Estatein\Services\Meta\OfficeMeta;
use Estatein\Services\Meta\TeamMemberMeta;
use Estatein\Services\Meta\PropertyExtrasMeta;
use Estatein\Services\Meta\PropertyMeta;
use Estatein\Services\Meta\TestimonialMeta;
use Estatein\Services\PropertyFilter;

/**
 * Registers all custom content models.
 */
final class ContentProvider extends ServiceProvider {

	/**
	 * Services to instantiate and register.
	 *
	 * @var array<int, class-string>
	 */
	private const SERVICES = array(
		Property::class,
		Testimonial::class,
		Faq::class,
		Inquiry::class,
		TeamMember::class,
		Client::class,
		Office::class,
		PropertyMeta::class,
		TeamMemberMeta::class,
		ClientMeta::class,
		OfficeMeta::class,
		PropertyExtrasMeta::class,
		TestimonialMeta::class,
		HomeHeroMeta::class,
		PropertyFilter::class,
		FormController::class,
	);

	/**
	 * Register bindings and hooks.
	 */
	public function register(): void {
		foreach ( self::SERVICES as $service_class ) {
			$this->container->singleton( $service_class, static fn(): object => new $service_class() );

			$service = $this->container->get( $service_class );

			if ( is_object( $service ) && method_exists( $service, 'register' ) ) {
				$service->register();
			}
		}
	}
}
