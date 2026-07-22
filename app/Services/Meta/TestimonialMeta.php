<?php
/**
 * Testimonial meta box.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

/**
 * Author fields for the `testimonial` post type. The quote is the
 * post content, the headline is the post title, the avatar is the
 * featured image.
 */
final class TestimonialMeta extends MetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_testimonial_details';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Testimonial Details', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'testimonial' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function fields(): array {
		return array(
			'author'   => array(
				'label' => __( 'Client name', 'estatein' ),
				'type'  => 'text',
			),
			'location' => array(
				'label'       => __( 'Client location', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'E.g. "USA, California".', 'estatein' ),
			),
			'rating'   => array(
				'label'       => __( 'Star rating (1–5)', 'estatein' ),
				'type'        => 'number',
				'description' => __( 'Defaults to 5 when empty.', 'estatein' ),
			),
		);
	}
}
