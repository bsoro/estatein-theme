<?php
/**
 * Team member post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Registers the `team_member` CPT (admin-only; rendered on the
 * About page). Name = title, photo = featured image.
 */
final class TeamMember {

	public const POST_TYPE = 'team_member';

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
					'name'          => __( 'Team Members', 'estatein' ),
					'singular_name' => __( 'Team Member', 'estatein' ),
					'add_new_item'  => __( 'Add New Team Member', 'estatein' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'menu_icon'           => 'dashicons-groups',
				'menu_position'       => 24,
				'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
				'show_in_rest'        => true,
			)
		);
	}
}
