<?php
/**
 * Office meta box.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

/**
 * Fields for the `office` cards on the Contact page: the small
 * eyebrow label, the three contact chips and the directions link.
 */
final class OfficeMeta extends MetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_office_details';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Office Details', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'office' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function fields(): array {
		return array(
			'label'          => array(
				'label'       => __( 'Eyebrow label', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'Shown above the address, e.g. "Main Headquarters".', 'estatein' ),
			),
			'email'          => array(
				'label' => __( 'Email address', 'estatein' ),
				'type'  => 'text',
			),
			'phone'          => array(
				'label' => __( 'Phone number', 'estatein' ),
				'type'  => 'text',
			),
			'city'           => array(
				'label'       => __( 'City', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'E.g. "Metropolis".', 'estatein' ),
			),
			'directions_url' => array(
				'label'       => __( 'Directions URL', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'Link for the "Get Direction" button (e.g. Google Maps).', 'estatein' ),
			),
		);
	}
}
