<?php
/**
 * Property search bar + filter dropdowns.
 * Figma: 1300px search input (103px, raised card) overlapping the
 * hero band, then five 299×72 filter selects with leading icon +
 * chevron. Filters submit as GET params handled by PropertyFilter.
 *
 * @package Estatein
 */

declare( strict_types=1 );

use Estatein\Services\PropertyFilter;

$estatein_locations = PropertyFilter::distinct_meta_values( 'location' );
$estatein_years     = PropertyFilter::distinct_meta_values( 'build_year' );
$estatein_types     = get_terms(
	array(
		'taxonomy'   => 'property_type',
		'hide_empty' => true,
	)
);
$estatein_types     = is_array( $estatein_types ) ? $estatein_types : array();

$estatein_filters = array(
	'location' => array(
		'label'   => __( 'Location', 'estatein' ),
		'icon'    => 'location',
		'current' => PropertyFilter::param( 'location' ),
		'options' => array_combine( $estatein_locations, $estatein_locations ),
	),
	'ptype'    => array(
		'label'   => __( 'Property Type', 'estatein' ),
		'icon'    => 'property-type',
		'current' => PropertyFilter::param( 'ptype' ),
		'options' => wp_list_pluck( $estatein_types, 'name', 'slug' ),
	),
	'price'    => array(
		'label'   => __( 'Pricing Range', 'estatein' ),
		'icon'    => 'pricing',
		'current' => PropertyFilter::param( 'price' ),
		'options' => PropertyFilter::PRICE_RANGES,
	),
	'sqft'     => array(
		'label'   => __( 'Property Size', 'estatein' ),
		'icon'    => 'size',
		'current' => PropertyFilter::param( 'sqft' ),
		'options' => PropertyFilter::SIZE_RANGES,
	),
	'year'     => array(
		'label'   => __( 'Build Year', 'estatein' ),
		'icon'    => 'calendar',
		'current' => PropertyFilter::param( 'year' ),
		'options' => array_combine( $estatein_years, $estatein_years ),
	),
);
?>
<form class="c-property-search" method="get" action="<?php echo esc_url( (string) get_post_type_archive_link( 'property' ) ); ?>" role="search" aria-label="<?php esc_attr_e( 'Property search', 'estatein' ); ?>">
	<div class="o-container">
		<div class="c-property-search__bar">
			<label class="u-visually-hidden" for="property-search-keyword"><?php esc_html_e( 'Search for a property', 'estatein' ); ?></label>
			<input
				class="c-property-search__input"
				type="search"
				id="property-search-keyword"
				name="s"
				value="<?php echo esc_attr( (string) get_search_query() ); ?>"
				placeholder="<?php esc_attr_e( 'Search For A Property', 'estatein' ); ?>"
			>
			<button class="c-btn c-btn--primary c-property-search__submit" type="submit">
				<?php estatein_icon( 'search' ); ?>
				<?php esc_html_e( 'Find Property', 'estatein' ); ?>
			</button>
		</div>

		<div class="c-property-search__filters">
			<?php foreach ( $estatein_filters as $estatein_name => $estatein_filter ) : ?>
				<?php
				if ( ! is_array( $estatein_filter['options'] ) || array() === $estatein_filter['options'] ) {
					continue;
				}
				?>
				<div class="c-property-search__filter">
					<label class="u-visually-hidden" for="filter-<?php echo esc_attr( $estatein_name ); ?>"><?php echo esc_html( $estatein_filter['label'] ); ?></label>
					<?php estatein_icon( $estatein_filter['icon'], array( 'class' => 'c-property-search__filter-icon' ) ); ?>
					<select
						class="c-property-search__select"
						id="filter-<?php echo esc_attr( $estatein_name ); ?>"
						name="<?php echo esc_attr( $estatein_name ); ?>"
						data-auto-submit
					>
						<option value=""><?php echo esc_html( $estatein_filter['label'] ); ?></option>
						<?php foreach ( $estatein_filter['options'] as $estatein_value => $estatein_label ) : ?>
							<option value="<?php echo esc_attr( (string) $estatein_value ); ?>" <?php selected( (string) $estatein_value, $estatein_filter['current'] ); ?>>
								<?php echo esc_html( (string) $estatein_label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php estatein_icon( 'chevron-down', array( 'class' => 'c-property-search__filter-chevron' ) ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</form>
