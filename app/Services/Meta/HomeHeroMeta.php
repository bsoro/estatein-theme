<?php
/**
 * Home hero meta box.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

use WP_Post;

/**
 * Hero content for the front page only. The hero image is the
 * page's featured image; all copy is editable here.
 */
final class HomeHeroMeta extends MetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_home_hero';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Home Hero', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'page' );
	}

	/**
	 * Only the designated front page gets the hero box.
	 *
	 * @param WP_Post $post Current post.
	 */
	protected function applies_to( WP_Post $post ): bool {
		return (int) get_option( 'page_on_front' ) === $post->ID;
	}

	/**
	 * {@inheritDoc}
	 */
	protected function fields(): array {
		return array(
			'hero_heading'         => array(
				'label' => __( 'Heading', 'estatein' ),
				'type'  => 'text',
			),
			'hero_text'            => array(
				'label' => __( 'Intro text', 'estatein' ),
				'type'  => 'textarea',
			),
			'hero_primary_label'   => array(
				'label' => __( 'Primary button label', 'estatein' ),
				'type'  => 'text',
			),
			'hero_primary_url'     => array(
				'label' => __( 'Primary button URL', 'estatein' ),
				'type'  => 'text',
			),
			'hero_secondary_label' => array(
				'label' => __( 'Secondary button label', 'estatein' ),
				'type'  => 'text',
			),
			'hero_secondary_url'   => array(
				'label' => __( 'Secondary button URL', 'estatein' ),
				'type'  => 'text',
			),
			'stat_1_value'         => array(
				'label' => __( 'Stat 1 value', 'estatein' ),
				'type'  => 'text',
			),
			'stat_1_label'         => array(
				'label' => __( 'Stat 1 label', 'estatein' ),
				'type'  => 'text',
			),
			'stat_2_value'         => array(
				'label' => __( 'Stat 2 value', 'estatein' ),
				'type'  => 'text',
			),
			'stat_2_label'         => array(
				'label' => __( 'Stat 2 label', 'estatein' ),
				'type'  => 'text',
			),
			'stat_3_value'         => array(
				'label' => __( 'Stat 3 value', 'estatein' ),
				'type'  => 'text',
			),
			'stat_3_label'         => array(
				'label' => __( 'Stat 3 label', 'estatein' ),
				'type'  => 'text',
			),
		);
	}
}
