<?php
/**
 * Client post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Registers the `client` CPT ("Our Valued Clients" carousel on the
 * About page). Name = title, testimonial quote = content.
 */
final class Client {

	public const POST_TYPE = 'client';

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
					'name'          => __( 'Clients', 'estatein' ),
					'singular_name' => __( 'Client', 'estatein' ),
					'add_new_item'  => __( 'Add New Client', 'estatein' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'menu_icon'           => 'dashicons-portfolio',
				'menu_position'       => 25,
				'supports'            => array( 'title', 'editor', 'page-attributes' ),
				'show_in_rest'        => true,
			)
		);
	}
}
