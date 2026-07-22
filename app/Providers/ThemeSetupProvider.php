<?php
/**
 * Theme setup provider.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Providers;

use Estatein\Core\ServiceProvider;

/**
 * Registers theme supports, navigation menus, image sizes,
 * and content-width defaults.
 */
final class ThemeSetupProvider extends ServiceProvider {

	/**
	 * Custom image sizes: name => [ width, height, crop ].
	 *
	 * Sized at 2x their largest rendered dimension for retina screens.
	 *
	 * @var array<string, array{0: int, 1: int, 2: bool}>
	 */
	private const IMAGE_SIZES = array(
		'estatein-card'     => array( 800, 520, true ),   // Property / blog cards.
		'estatein-gallery'  => array( 1600, 1000, true ), // Property detail gallery.
		'estatein-thumb'    => array( 320, 200, true ),   // Gallery thumbnails.
		'estatein-portrait' => array( 600, 640, true ),   // Team member photos.
		'estatein-hero'     => array( 1920, 1080, false ), // Hero imagery.
	);

	/**
	 * Accurate `sizes` per custom image size. WordPress defaults to
	 * `100vw` up to the file width, which badly over-fetches for images
	 * that render inside a multi-column grid.
	 *
	 * @var array<string, string>
	 */
	private const IMAGE_SIZES_ATTR = array(
		'estatein-card'     => '(max-width: 48em) 100vw, (max-width: 80em) 50vw, 33vw',
		'estatein-portrait' => '(max-width: 48em) 100vw, (max-width: 64em) 50vw, 25vw',
		'estatein-thumb'    => '(max-width: 48em) 33vw, 20vw',
		'estatein-gallery'  => '(max-width: 64em) 100vw, 50vw',
		'estatein-hero'     => '100vw',
	);

	/**
	 * Hook everything up.
	 */
	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
		add_action( 'after_setup_theme', array( $this, 'content_width' ), 0 );
		add_filter( 'wp_get_attachment_image_attributes', array( $this, 'image_sizes_attr' ), 10, 3 );
	}

	/**
	 * Replace the default `sizes` attribute for the theme's own sizes.
	 *
	 * @param array<string, string> $attr       Image attributes.
	 * @param \WP_Post              $attachment Attachment post.
	 * @param string|array<int,int> $size       Requested size.
	 * @return array<string, string>
	 */
	public function image_sizes_attr( array $attr, \WP_Post $attachment, string|array $size ): array {
		if ( is_string( $size ) && isset( self::IMAGE_SIZES_ATTR[ $size ] ) ) {
			$attr['sizes'] = self::IMAGE_SIZES_ATTR[ $size ];
		}

		return $attr;
	}

	/**
	 * Theme supports, menus and image sizes.
	 */
	public function setup(): void {
		load_theme_textdomain( 'estatein', ESTATEIN_PATH . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
		);

		register_nav_menus(
			array(
				'primary'      => __( 'Primary Navigation', 'estatein' ),
				'footer-legal' => __( 'Footer Legal Navigation', 'estatein' ),
			)
		);

		foreach ( self::IMAGE_SIZES as $name => $size ) {
			add_image_size( $name, $size[0], $size[1], $size[2] );
		}
	}

	/**
	 * Default embed/content width matching the design container.
	 */
	public function content_width(): void {
		$GLOBALS['content_width'] = 1596;
	}
}
