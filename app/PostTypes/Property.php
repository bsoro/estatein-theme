<?php
/**
 * Property post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Registers the `property` CPT and its `property_type` taxonomy.
 */
final class Property {

	public const POST_TYPE = 'property';
	public const TAXONOMY  = 'property_type';

	/**
	 * Hook registration on init.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'register_taxonomy' ) );
	}

	/**
	 * Register the post type.
	 */
	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array(
					'name'          => __( 'Properties', 'estatein' ),
					'singular_name' => __( 'Property', 'estatein' ),
					'add_new_item'  => __( 'Add New Property', 'estatein' ),
					'edit_item'     => __( 'Edit Property', 'estatein' ),
					'not_found'     => __( 'No properties found.', 'estatein' ),
				),
				'public'        => true,
				'has_archive'   => 'properties',
				'rewrite'       => array( 'slug' => 'property' ),
				'menu_icon'     => 'dashicons-building',
				'menu_position' => 20,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'show_in_rest'  => true,
			)
		);
	}

	/**
	 * Register the property type taxonomy (Villa, Apartment, …).
	 */
	public function register_taxonomy(): void {
		register_taxonomy(
			self::TAXONOMY,
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Property Types', 'estatein' ),
					'singular_name' => __( 'Property Type', 'estatein' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'property-type' ),
			)
		);
	}
}
