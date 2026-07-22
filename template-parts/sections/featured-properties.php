<?php
/**
 * Featured Properties carousel.
 * Queries properties flagged "featured", falling back to the
 * latest six so the section never renders empty while content
 * is being added.
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'property',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
		'meta_key'       => '_estatein_featured', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Small curated set, cached by WP.
		'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	)
);

if ( ! $estatein_query->have_posts() ) {
	$estatein_query = new WP_Query(
		array(
			'post_type'      => 'property',
			'posts_per_page' => 6,
			'no_found_rows'  => true,
		)
	);
}

if ( ! $estatein_query->have_posts() ) {
	return;
}
?>
<section class="o-container o-section" aria-labelledby="featured-properties-title">
	<?php
	estatein_the_component(
		'section-header',
		array(
			'id'           => 'featured-properties-title',
			'title'        => __( 'Featured Properties', 'estatein' ),
			'intro'        => __( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein. Click "View Details" for more information.', 'estatein' ),
			'action_label' => __( 'View All Properties', 'estatein' ),
			'action_url'   => (string) get_post_type_archive_link( 'property' ),
		)
	);
	?>

	<div class="c-carousel" data-carousel>
		<div class="c-carousel__track" data-carousel-track>
			<?php
			while ( $estatein_query->have_posts() ) {
				$estatein_query->the_post();
				estatein_the_component( 'property-card', estatein_property_card_args( (int) get_the_ID() ) );
			}
			wp_reset_postdata();
			?>
		</div>
		<?php
		estatein_the_component(
			'carousel-controls',
			array(
				'total' => (int) $estatein_query->post_count,
				'label' => __( 'properties', 'estatein' ),
			)
		);
		?>
	</div>
</section>
