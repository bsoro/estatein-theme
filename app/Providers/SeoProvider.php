<?php
/**
 * SEO provider — social meta tags and schema.org JSON-LD.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Providers;

use Estatein\Core\ServiceProvider;
use Estatein\PostTypes\Property;
use Estatein\Services\ThemeOptions;

/**
 * Outputs Open Graph / Twitter card meta and JSON-LD structured data.
 *
 * Deliberately minimal and self-effacing: if an SEO plugin is active it
 * owns these tags, so everything here bows out rather than duplicating.
 */
final class SeoProvider extends ServiceProvider {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		add_action( 'wp_head', array( $this, 'social_meta' ), 5 );
		add_action( 'wp_head', array( $this, 'schema' ), 6 );
	}

	/**
	 * Whether another plugin already handles meta output.
	 */
	private function handled_elsewhere(): bool {
		return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' );
	}

	/**
	 * Open Graph + Twitter card tags.
	 */
	public function social_meta(): void {
		if ( $this->handled_elsewhere() ) {
			return;
		}

		$title       = wp_get_document_title();
		$description = $this->description();
		$url         = is_singular() ? (string) get_permalink() : home_url( add_query_arg( array() ) );
		$image       = $this->image();
		$type        = is_singular() && ! is_front_page() ? 'article' : 'website';

		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( (string) get_bloginfo( 'name' ) ) );
		printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );

		if ( '' !== $description ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
		}

		if ( '' !== $image ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		}

		printf( '<meta name="twitter:card" content="%s">' . "\n", '' !== $image ? 'summary_large_image' : 'summary' );
		printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );

		if ( '' !== $description ) {
			printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
		}
	}

	/**
	 * Best available description: excerpt → trimmed content → tagline.
	 */
	private function description(): string {
		if ( is_singular() ) {
			$post_id = (int) get_the_ID();
			$excerpt = has_excerpt( $post_id )
				? (string) get_the_excerpt( $post_id )
				: wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );

			if ( '' !== trim( $excerpt ) ) {
				return wp_trim_words( $excerpt, 30, '…' );
			}
		}

		return (string) get_bloginfo( 'description' );
	}

	/**
	 * Best available share image: featured image → custom logo.
	 */
	private function image(): string {
		if ( is_singular() && has_post_thumbnail() ) {
			$src = wp_get_attachment_image_url( (int) get_post_thumbnail_id(), 'estatein-hero' );

			if ( is_string( $src ) ) {
				return $src;
			}
		}

		$logo_id = (int) get_theme_mod( 'custom_logo' );

		if ( 0 !== $logo_id ) {
			$src = wp_get_attachment_image_url( $logo_id, 'full' );

			if ( is_string( $src ) ) {
				return $src;
			}
		}

		return '';
	}

	/**
	 * JSON-LD: RealEstateAgent sitewide, RealEstateListing on properties.
	 */
	public function schema(): void {
		if ( $this->handled_elsewhere() ) {
			return;
		}

		$graph = array( $this->organization_schema() );

		if ( is_singular( Property::POST_TYPE ) ) {
			$graph[] = $this->property_schema();
		}

		echo '<script type="application/ld+json">'
			. wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => $graph,
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			)
			. '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode output inside a JSON-LD script block.
	}

	/**
	 * Sitewide organization node.
	 *
	 * @return array<string, mixed>
	 */
	private function organization_schema(): array {
		$socials = array_values(
			array_filter(
				array(
					ThemeOptions::get( 'social_facebook' ),
					ThemeOptions::get( 'social_linkedin' ),
					ThemeOptions::get( 'social_twitter' ),
					ThemeOptions::get( 'social_youtube' ),
				),
				static fn( string $url ): bool => '' !== $url
			)
		);

		$node = array(
			'@type' => 'RealEstateAgent',
			'@id'   => home_url( '/#organization' ),
			'name'  => (string) get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		);

		$email = ThemeOptions::get( 'contact_email' );
		$phone = ThemeOptions::get( 'contact_phone' );

		if ( '' !== $email ) {
			$node['email'] = $email;
		}

		if ( '' !== $phone ) {
			$node['telephone'] = $phone;
		}

		if ( array() !== $socials ) {
			$node['sameAs'] = $socials;
		}

		return $node;
	}

	/**
	 * Property listing node.
	 *
	 * @return array<string, mixed>
	 */
	private function property_schema(): array {
		$post_id = (int) get_the_ID();

		$node = array(
			'@type'       => 'RealEstateListing',
			'@id'         => (string) get_permalink( $post_id ) . '#listing',
			'name'        => get_the_title( $post_id ),
			'url'         => (string) get_permalink( $post_id ),
			'datePosted'  => (string) get_the_date( 'c', $post_id ),
			'description' => wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), 40, '…' ),
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
		);

		if ( has_post_thumbnail( $post_id ) ) {
			$src = wp_get_attachment_image_url( (int) get_post_thumbnail_id( $post_id ), 'estatein-hero' );

			if ( is_string( $src ) ) {
				$node['image'] = $src;
			}
		}

		$price    = estatein_meta( 'price', $post_id );
		$location = estatein_meta( 'location', $post_id );

		if ( '' !== $price && is_numeric( $price ) ) {
			$node['offers'] = array(
				'@type'         => 'Offer',
				'price'         => (float) $price,
				'priceCurrency' => 'USD',
				'availability'  => 'https://schema.org/InStock',
			);
		}

		if ( '' !== $location ) {
			$node['address'] = array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $location,
			);
		}

		return $node;
	}
}
