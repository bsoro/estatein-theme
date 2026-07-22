<?php
/**
 * FAQ post type.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\PostTypes;

/**
 * Registers the `faq` CPT. Question = title, answer = content,
 * card excerpt = excerpt. Rendered in carousels; singles are
 * public so "Read More" has a destination.
 */
final class Faq {

	public const POST_TYPE = 'faq';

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
				'labels'        => array(
					'name'          => __( 'FAQs', 'estatein' ),
					'singular_name' => __( 'FAQ', 'estatein' ),
					'add_new_item'  => __( 'Add New FAQ', 'estatein' ),
				),
				'public'        => true,
				'has_archive'   => false,
				'rewrite'       => array( 'slug' => 'faq' ),
				'menu_icon'     => 'dashicons-editor-help',
				'menu_position' => 22,
				'supports'      => array( 'title', 'editor', 'excerpt' ),
				'show_in_rest'  => true,
			)
		);
	}
}
