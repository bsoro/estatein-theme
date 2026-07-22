<?php
/**
 * Inline SVG icon renderer.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Helpers;

/**
 * Renders sanitized inline SVG icons exported from the Figma file
 * (resources/icons/). Inlining keeps icons styleable via CSS and
 * avoids extra HTTP requests.
 */
final class Icon {

	/**
	 * Per-request cache of raw SVG markup keyed by icon name.
	 *
	 * @var array<string, string>
	 */
	private static array $cache = array();

	/**
	 * Allowed SVG elements/attributes for wp_kses.
	 *
	 * @var array<string, array<string, bool>>
	 */
	private const KSES_SVG = array(
		'svg'      => array(
			'viewbox'     => true,
			'fill'        => true,
			'xmlns'       => true,
			'width'       => true,
			'height'      => true,
			'class'       => true,
			'aria-hidden' => true,
			'aria-label'  => true,
			'role'        => true,
			'focusable'   => true,
		),
		'g'        => array(
			'id'        => true,
			'clip-path' => true,
			'fill'      => true,
			'transform' => true,
		),
		'path'     => array(
			'id'              => true,
			'd'               => true,
			'fill'            => true,
			'fill-rule'       => true,
			'clip-rule'       => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'transform'       => true,
		),
		'rect'     => array(
			'id'        => true,
			'x'         => true,
			'y'         => true,
			'width'     => true,
			'height'    => true,
			'rx'        => true,
			'fill'      => true,
			'transform' => true,
		),
		'circle'   => array(
			'id'   => true,
			'cx'   => true,
			'cy'   => true,
			'r'    => true,
			'fill' => true,
		),
		'defs'     => array(),
		'clippath' => array( 'id' => true ),
		'use'      => array(
			'href'       => true,
			'xlink:href' => true,
		),
	);

	/**
	 * Render an icon.
	 *
	 * @param string                                            $name Icon file name without extension, e.g. `bed`.
	 * @param array{class?: string, size?: int, label?: string} $args Optional class, square pixel size, accessible label.
	 * @return string Sanitized SVG markup (empty string when unknown).
	 */
	public static function render( string $name, array $args = array() ): string {
		$svg = self::load( $name );

		if ( '' === $svg ) {
			return '';
		}

		$attributes = 'class="c-icon c-icon--' . esc_attr( $name ) . ( isset( $args['class'] ) ? ' ' . esc_attr( $args['class'] ) : '' ) . '" focusable="false"';

		if ( isset( $args['size'] ) ) {
			$attributes .= sprintf( ' width="%1$d" height="%1$d"', (int) $args['size'] );
		}

		if ( isset( $args['label'] ) && '' !== $args['label'] ) {
			$attributes .= ' role="img" aria-label="' . esc_attr( $args['label'] ) . '"';
		} else {
			$attributes .= ' aria-hidden="true"';
		}

		$svg = preg_replace( '/<svg /', '<svg ' . $attributes . ' ', $svg, 1 ) ?? $svg;

		return wp_kses( $svg, self::KSES_SVG );
	}

	/**
	 * Load raw SVG file contents with caching.
	 *
	 * @param string $name Icon name (file base name, [a-z0-9-] only).
	 */
	private static function load( string $name ): string {
		if ( isset( self::$cache[ $name ] ) ) {
			return self::$cache[ $name ];
		}

		self::$cache[ $name ] = '';

		if ( 1 === preg_match( '/^[a-z0-9-]+$/', $name ) ) {
			$file = ESTATEIN_PATH . '/resources/icons/' . $name . '.svg';

			if ( is_readable( $file ) ) {
				self::$cache[ $name ] = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
			}
		}

		return self::$cache[ $name ];
	}
}
