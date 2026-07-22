<?php
/**
 * Testimonial post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Registers the `testimonial` CPT (no public single/archive —
 * testimonials render inside carousels only).
 */
final class Testimonial {

	public const POST_TYPE = 'testimonial';

	/**
	 * Hook registration on init.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	/**
	 * Register the post type.
	 */
	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'              => array(
					'name'          => __( 'Testimonials', 'estatein' ),
					'singular_name' => __( 'Testimonial', 'estatein' ),
					'add_new_item'  => __( 'Add New Testimonial', 'estatein' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'menu_icon'           => 'dashicons-format-quote',
				'menu_position'       => 21,
				'supports'            => array( 'title', 'editor', 'thumbnail' ),
				'show_in_rest'        => true,
			)
		);
	}
}
