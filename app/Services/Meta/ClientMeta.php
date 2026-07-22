<?php
/**
 * Client meta box.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

/**
 * Fields for the `client` cards on the About page.
 */
final class ClientMeta extends MetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_client_details';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Client Details', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'client' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function fields(): array {
		return array(
			'since'    => array(
				'label'       => __( 'Client since (year)', 'estatein' ),
				'type'        => 'number',
				'description' => __( 'E.g. 2019.', 'estatein' ),
			),
			'website'  => array(
				'label' => __( 'Website URL', 'estatein' ),
				'type'  => 'text',
			),
			'domain'   => array(
				'label'       => __( 'Domain', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'E.g. "Commercial Real Estate".', 'estatein' ),
			),
			'category' => array(
				'label'       => __( 'Category', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'E.g. "Luxury Home Development".', 'estatein' ),
			),
		);
	}
}
