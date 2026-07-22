<?php
/**
 * Property details meta box.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

/**
 * Structured fields for the `property` post type — everything the
 * cards, archive filters and detail page need.
 */
final class PropertyMeta extends MetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_property_details';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Property Details', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'property' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function fields(): array {
		return array(
			'price'      => array(
				'label'       => __( 'Price (USD)', 'estatein' ),
				'type'        => 'number',
				'description' => __( 'Numeric value only, e.g. 550000.', 'estatein' ),
			),
			'bedrooms'   => array(
				'label' => __( 'Bedrooms', 'estatein' ),
				'type'  => 'number',
			),
			'bathrooms'  => array(
				'label'       => __( 'Bathrooms', 'estatein' ),
				'type'        => 'number',
				'description' => __( 'Halves allowed, e.g. 2.5.', 'estatein' ),
			),
			'area'       => array(
				'label'       => __( 'Area (square feet)', 'estatein' ),
				'type'        => 'number',
				'description' => __( 'Numeric value only, e.g. 2500 — rendered as "2,500 Square Feet".', 'estatein' ),
			),
			'location'   => array(
				'label'       => __( 'Location', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'E.g. "Malibu, California".', 'estatein' ),
			),
			'build_year' => array(
				'label' => __( 'Build Year', 'estatein' ),
				'type'  => 'number',
			),
			'tagline'    => array(
				'label'       => __( 'Card tagline', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'Pill shown on archive cards, e.g. "Coastal Escapes - Where Waves Beckon".', 'estatein' ),
			),
			'featured'   => array(
				'label'       => __( 'Featured property', 'estatein' ),
				'type'        => 'checkbox',
				'description' => __( 'Show in the home page "Featured Properties" carousel.', 'estatein' ),
			),
		);
	}
}
