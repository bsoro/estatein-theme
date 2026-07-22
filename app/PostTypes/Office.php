<?php
/**
 * Office post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Registers the `office` CPT ("Discover Our Office Locations" on the
 * Contact page). Address = title, description = content. The
 * All / Regional / International tab filter is driven by the
 * `office_region` taxonomy.
 */
final class Office {

	public const POST_TYPE = 'office';

	public const TAXONOMY = 'office_region';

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
				'labels'              => array(
					'name'          => __( 'Offices', 'estatein' ),
					'singular_name' => __( 'Office', 'estatein' ),
					'add_new_item'  => __( 'Add New Office', 'estatein' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'menu_icon'           => 'dashicons-building',
				'menu_position'       => 26,
				'supports'            => array( 'title', 'editor', 'page-attributes' ),
				'show_in_rest'        => true,
			)
		);
	}

	/**
	 * Register the region taxonomy powering the tab filter.
	 */
	public function register_taxonomy(): void {
		register_taxonomy(
			self::TAXONOMY,
			array( self::POST_TYPE ),
			array(
				'labels'            => array(
					'name'          => __( 'Regions', 'estatein' ),
					'singular_name' => __( 'Region', 'estatein' ),
				),
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
			)
		);
	}
}
