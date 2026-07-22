<?php
/**
 * Global template helper functions.
 *
 * Thin, prefixed wrappers around namespaced classes so templates
 * stay terse and free of use-statements.
 *
 * @package Estatein
 */

declare( strict_types=1 );

use Estatein\Helpers\Icon;
use Estatein\Services\Meta\RepeaterMetaBox;
use Estatein\Services\ThemeOptions;

if ( ! function_exists( 'estatein_icon' ) ) {
	/**
	 * Echo an inline SVG icon from resources/icons/.
	 *
	 * @param string                                            $name Icon name, e.g. `bed`, `arrow-right`.
	 * @param array{class?: string, size?: int, label?: string} $args Optional class, pixel size, accessible label.
	 */
	function estatein_icon( string $name, array $args = array() ): void {
		echo Icon::render( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized via wp_kses in Icon::render().
	}
}

if ( ! function_exists( 'estatein_option' ) ) {
	/**
	 * Read a theme option (design defaults applied).
	 *
	 * @param string $key Option key, e.g. `contact_email`.
	 */
	function estatein_option( string $key ): string {
		return ThemeOptions::get( $key );
	}
}

if ( ! function_exists( 'estatein_option_enabled' ) ) {
	/**
	 * Whether a checkbox theme option is enabled.
	 *
	 * @param string $key Option key, e.g. `banner_enabled`.
	 */
	function estatein_option_enabled( string $key ): bool {
		return ThemeOptions::enabled( $key );
	}
}

if ( ! function_exists( 'estatein_meta' ) ) {
	/**
	 * Read an Estatein post meta value (stored as `_estatein_{key}`).
	 *
	 * @param string $key     Meta key without prefix, e.g. `price`.
	 * @param int    $post_id Post id (current post when 0).
	 */
	function estatein_meta( string $key, int $post_id = 0 ): string {
		$post_id = 0 !== $post_id ? $post_id : (int) get_the_ID();

		return (string) get_post_meta( $post_id, '_estatein_' . $key, true );
	}
}

if ( ! function_exists( 'estatein_format_price' ) ) {
	/**
	 * Format a stored numeric price as the design shows it ($550,000).
	 *
	 * @param string $raw Raw meta value.
	 */
	function estatein_format_price( string $raw ): string {
		if ( '' === $raw || ! is_numeric( $raw ) ) {
			return $raw;
		}

		return '$' . number_format_i18n( (float) $raw );
	}
}

if ( ! function_exists( 'estatein_format_area' ) ) {
	/**
	 * Format a stored numeric area as the design shows it
	 * ("2,500 Square Feet").
	 *
	 * @param string $raw Raw meta value.
	 */
	function estatein_format_area( string $raw ): string {
		if ( '' === $raw || ! is_numeric( $raw ) ) {
			return $raw;
		}

		/* translators: %s: formatted number of square feet. */
		return sprintf( __( '%s Square Feet', 'estatein' ), number_format_i18n( (float) $raw ) );
	}
}

if ( ! function_exists( 'estatein_property_card_args' ) ) {
	/**
	 * Build property-card component args from a `property` post.
	 *
	 * @param int  $post_id  Property post id.
	 * @param bool $with_tag Include the archive tagline pill.
	 * @return array<string, mixed>
	 */
	function estatein_property_card_args( int $post_id, bool $with_tag = false ): array {
		$meta = array();

		$bedrooms = estatein_meta( 'bedrooms', $post_id );
		if ( '' !== $bedrooms ) {
			$meta[] = array(
				'icon'  => 'bed',
				/* translators: %s: number of bedrooms. */
				'label' => sprintf( __( '%s-Bedroom', 'estatein' ), $bedrooms ),
			);
		}

		$bathrooms = estatein_meta( 'bathrooms', $post_id );
		if ( '' !== $bathrooms ) {
			$meta[] = array(
				'icon'  => 'bath',
				/* translators: %s: number of bathrooms. */
				'label' => sprintf( __( '%s-Bathroom', 'estatein' ), $bathrooms ),
			);
		}

		$types = get_the_terms( $post_id, 'property_type' );
		if ( is_array( $types ) && array() !== $types ) {
			$meta[] = array(
				'icon'  => 'villa',
				'label' => $types[0]->name,
			);
		}

		return array(
			'title'    => get_the_title( $post_id ),
			'url'      => (string) get_permalink( $post_id ),
			'excerpt'  => get_the_excerpt( $post_id ),
			'image_id' => (int) get_post_thumbnail_id( $post_id ),
			'price'    => estatein_format_price( estatein_meta( 'price', $post_id ) ),
			'tag'      => $with_tag ? estatein_meta( 'tagline', $post_id ) : '',
			'meta'     => $meta,
		);
	}
}

if ( ! function_exists( 'estatein_repeater' ) ) {
	/**
	 * Read repeater rows stored by a RepeaterMetaBox group.
	 *
	 * @param string $group   Group key, e.g. `key_features`.
	 * @param int    $post_id Post id (current post when 0).
	 * @return array<int, array<string, string>>
	 */
	function estatein_repeater( string $group, int $post_id = 0 ): array {
		$post_id = 0 !== $post_id ? $post_id : (int) get_the_ID();

		return RepeaterMetaBox::rows( $post_id, $group );
	}
}

if ( ! function_exists( 'estatein_property_gallery_ids' ) ) {
	/**
	 * Gallery images for a property: the featured image followed by
	 * all image attachments uploaded to the property (menu order).
	 *
	 * @param int $post_id Property post id.
	 * @return int[] Attachment ids (unique, featured first).
	 */
	function estatein_property_gallery_ids( int $post_id ): array {
		$ids = array();

		$thumbnail_id = (int) get_post_thumbnail_id( $post_id );
		if ( $thumbnail_id > 0 ) {
			$ids[] = $thumbnail_id;
		}

		$attachments = get_children(
			array(
				'post_parent'    => $post_id,
				'post_type'      => 'attachment',
				'post_mime_type' => 'image',
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
				'fields'         => 'ids',
			)
		);

		foreach ( array_map( 'intval', array_keys( $attachments ) ) as $attachment_id ) {
			if ( ! in_array( $attachment_id, $ids, true ) ) {
				$ids[] = $attachment_id;
			}
		}

		return $ids;
	}
}

if ( ! function_exists( 'estatein_the_component' ) ) {
	/**
	 * Render a component template part with data.
	 *
	 * @param string               $name Component file in template-parts/components/, no extension.
	 * @param array<string, mixed> $args Data passed to the template part as $args.
	 */
	function estatein_the_component( string $name, array $args = array() ): void {
		get_template_part( 'template-parts/components/' . $name, null, $args );
	}
}

if ( ! function_exists( 'estatein_reading_time' ) ) {
	/**
	 * Estimated reading time in whole minutes (200 wpm), minimum 1.
	 *
	 * @param int $post_id Post id. Defaults to the current post.
	 */
	function estatein_reading_time( int $post_id = 0 ): int {
		$post_id = 0 !== $post_id ? $post_id : (int) get_the_ID();
		$words   = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );

		return max( 1, (int) ceil( $words / 200 ) );
	}
}
