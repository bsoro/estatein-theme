<?php
/**
 * Property archive filtering.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services;

use WP_Query;

/**
 * Maps the archive filter bar (GET params) onto the main
 * property archive query, and supplies the dropdown options.
 *
 * Params: location, ptype (term slug), price (a-b|a-), sqft (a-b|a-),
 * year, plus the standard `s` keyword.
 */
final class PropertyFilter {

	/**
	 * Price ranges shown in the dropdown: value => label.
	 *
	 * @var array<string, string>
	 */
	public const PRICE_RANGES = array(
		'0-250000'       => '$0 – $250k',
		'250000-500000'  => '$250k – $500k',
		'500000-1000000' => '$500k – $1M',
		'1000000-'       => '$1M+',
	);

	/**
	 * Area ranges (sq ft): value => label.
	 *
	 * @var array<string, string>
	 */
	public const SIZE_RANGES = array(
		'0-1000'    => 'Up to 1,000 sq ft',
		'1000-2500' => '1,000 – 2,500 sq ft',
		'2500-5000' => '2,500 – 5,000 sq ft',
		'5000-'     => '5,000+ sq ft',
	);

	/**
	 * Hook the query filter.
	 */
	public function register(): void {
		add_action( 'pre_get_posts', array( $this, 'apply' ) );
	}

	/**
	 * Read a filter param from the request (GET, nonce-free by
	 * design — filters are shareable URLs, not state changes).
	 *
	 * @param string $key Param name.
	 */
	public static function param( string $key ): string {
		return sanitize_text_field( wp_unslash( $_GET[ $key ] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filtering.
	}

	/**
	 * Apply filters to the main property archive query.
	 *
	 * @param WP_Query $query Current query.
	 */
	public function apply( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'property' ) ) {
			return;
		}

		$query->set( 'posts_per_page', 12 );

		$meta_query = array();

		$location = self::param( 'location' );
		if ( '' !== $location ) {
			$meta_query[] = array(
				'key'     => '_estatein_location',
				'value'   => $location,
				'compare' => 'LIKE',
			);
		}

		$price_range = $this->parse_range( self::param( 'price' ), self::PRICE_RANGES );
		if ( null !== $price_range ) {
			$meta_query[] = $this->range_clause( '_estatein_price', $price_range );
		}

		$size_range = $this->parse_range( self::param( 'sqft' ), self::SIZE_RANGES );
		if ( null !== $size_range ) {
			$meta_query[] = $this->range_clause( '_estatein_area', $size_range );
		}

		$year = self::param( 'year' );
		if ( '' !== $year && 1 === preg_match( '/^\d{4}$/', $year ) ) {
			$meta_query[] = array(
				'key'     => '_estatein_build_year',
				'value'   => $year,
				'compare' => '=',
			);
		}

		if ( array() !== $meta_query ) {
			$query->set( 'meta_query', $meta_query ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Intentional archive filtering.
		}

		$type = self::param( 'ptype' );
		if ( '' !== $type ) {
			$query->set(
				'tax_query', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Intentional archive filtering.
				array(
					array(
						'taxonomy' => 'property_type',
						'field'    => 'slug',
						'terms'    => $type,
					),
				)
			);
		}
	}

	/**
	 * Validate a range param against the allowed set.
	 *
	 * @param string                $raw     Raw param, e.g. `0-250000`.
	 * @param array<string, string> $allowed Allowed ranges.
	 * @return array{0: float, 1: float|null}|null [min, max] or null.
	 */
	private function parse_range( string $raw, array $allowed ): ?array {
		if ( '' === $raw || ! isset( $allowed[ $raw ] ) ) {
			return null;
		}

		list( $min, $max ) = array_pad( explode( '-', $raw, 2 ), 2, '' );

		return array( (float) $min, '' !== $max ? (float) $max : null );
	}

	/**
	 * Build a numeric meta_query clause for a range.
	 *
	 * @param string                         $meta_key Meta key.
	 * @param array{0: float, 1: float|null} $range    [min, max|null].
	 * @return array<string, mixed>
	 */
	private function range_clause( string $meta_key, array $range ): array {
		if ( null === $range[1] ) {
			return array(
				'key'     => $meta_key,
				'value'   => $range[0],
				'type'    => 'NUMERIC',
				'compare' => '>=',
			);
		}

		return array(
			'key'     => $meta_key,
			'value'   => array( $range[0], $range[1] ),
			'type'    => 'NUMERIC',
			'compare' => 'BETWEEN',
		);
	}

	/**
	 * Distinct meta values for a dropdown (locations, build years).
	 *
	 * @param string $key Meta key without prefix.
	 * @return string[]
	 */
	public static function distinct_meta_values( string $key ): array {
		global $wpdb;

		$meta_key  = '_estatein_' . $key;
		$cache_key = 'estatein_distinct_' . $key;
		$values    = wp_cache_get( $cache_key, 'estatein' );

		if ( ! is_array( $values ) ) {
			$values = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Aggregate not exposed by WP_Query; cached below.
				$wpdb->prepare(
					"SELECT DISTINCT pm.meta_value
					 FROM {$wpdb->postmeta} pm
					 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
					 WHERE pm.meta_key = %s AND p.post_status = 'publish' AND p.post_type = 'property'
					 ORDER BY pm.meta_value",
					$meta_key
				)
			);

			$values = array_values( array_filter( array_map( 'strval', $values ) ) );
			wp_cache_set( $cache_key, $values, 'estatein', 5 * MINUTE_IN_SECONDS );
		}

		return $values;
	}
}
