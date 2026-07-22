<?php
/**
 * Navigation menu presentation.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services;

/**
 * Applies the Figma nav styling contract to WordPress menus:
 * every primary link is a .c-nav__link; the current item becomes
 * a bordered pill (purple for the contact CTA), so menus stay
 * fully manageable from Appearance → Menus.
 */
final class Navigation {

	/**
	 * Hook menu filters.
	 */
	public function register(): void {
		add_filter( 'nav_menu_css_class', array( $this, 'item_classes' ), 10, 3 );
		add_filter( 'nav_menu_link_attributes', array( $this, 'link_attributes' ), 10, 2 );
	}

	/**
	 * BEM classes on <li> items.
	 *
	 * @param string[]  $classes Current classes.
	 * @param \WP_Post  $item    Menu item.
	 * @param \stdClass $nav_args Menu args.
	 * @return string[]
	 */
	public function item_classes( array $classes, \WP_Post $item, \stdClass $nav_args ): array {
		if ( 'primary' !== ( $nav_args->theme_location ?? '' ) ) {
			return $classes;
		}

		$classes[] = 'c-nav__item';

		if ( in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true ) ) {
			$classes[] = 'is-active';
		}

		return $classes;
	}

	/**
	 * BEM class on <a> links.
	 *
	 * @param array<string, string> $atts Anchor attributes.
	 * @param \WP_Post              $item Menu item (unused; fixed filter signature).
	 * @return array<string, string>
	 */
	public function link_attributes( array $atts, \WP_Post $item ): array { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Filter signature.
		$existing      = $atts['class'] ?? '';
		$atts['class'] = trim( $existing . ' c-nav__link' );

		return $atts;
	}

	/**
	 * Fallback for the primary menu before one is assigned:
	 * mirrors the Figma nav (Home / About / Properties / Services).
	 */
	public static function fallback(): void {
		$items = array(
			home_url( '/' ) => __( 'Home', 'estatein' ),
		);

		foreach ( array( 'about', 'properties', 'services' ) as $slug ) {
			$page = get_page_by_path( $slug );

			if ( $page instanceof \WP_Post ) {
				$items[ (string) get_permalink( $page ) ] = get_the_title( $page );
			}
		}

		echo '<ul class="c-nav__list">';

		foreach ( $items as $url => $label ) {
			printf(
				'<li class="c-nav__item"><a class="c-nav__link" href="%s">%s</a></li>',
				esc_url( $url ),
				esc_html( $label )
			);
		}

		echo '</ul>';
	}
}
