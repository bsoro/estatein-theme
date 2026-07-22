<?php
/**
 * Inquiry post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Stores form submissions (contact / property inquiry / newsletter)
 * as private admin-only entries, so nothing is lost even if mail
 * delivery fails.
 */
final class Inquiry {

	public const POST_TYPE = 'inquiry';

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
					'name'          => __( 'Inquiries', 'estatein' ),
					'singular_name' => __( 'Inquiry', 'estatein' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'menu_icon'           => 'dashicons-email-alt',
				'menu_position'       => 23,
				'supports'            => array( 'title', 'editor' ),
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
			)
		);
	}
}
