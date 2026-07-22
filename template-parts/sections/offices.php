<?php
/**
 * Office locations ("Discover Our Office Locations").
 * Figma: section header, a 3-tab pill filter (All / <regions>) and
 * 783.5×472 office cards — eyebrow label, address heading, description,
 * three contact chips and a full-width "Get Direction" button.
 *
 * Cards are all rendered and filtered client-side by `tabs.js` so the
 * list stays available without JavaScript.
 *
 * @package Estatein
 */

declare( strict_types=1 );

use Estatein\PostTypes\Office;

$estatein_offices = new WP_Query(
	array(
		'post_type'      => Office::POST_TYPE,
		'posts_per_page' => 12,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);

if ( ! $estatein_offices->have_posts() ) {
	return;
}

$estatein_regions = get_terms(
	array(
		'taxonomy'   => Office::TAXONOMY,
		'hide_empty' => true,
	)
);
$estatein_regions = is_array( $estatein_regions ) ? $estatein_regions : array();
?>
<section id="offices" class="o-container o-section c-offices" aria-labelledby="offices-title">
	<?php
	estatein_the_component(
		'section-header',
		array(
			'id'    => 'offices-title',
			'title' => __( 'Discover Our Office Locations', 'estatein' ),
			'intro' => __( 'Estatein is here to serve you across multiple locations. Whether you\'re looking to meet our team, discuss real estate opportunities, or simply drop by for a chat, we have offices conveniently located to serve your needs. Explore the categories below to find the Estatein office nearest to you.', 'estatein' ),
		)
	);
	?>

	<?php if ( array() !== $estatein_regions ) : ?>
		<?php // Filter toggles rather than ARIA tabs: every card stays in one list. ?>
		<div class="c-tabs" role="group" aria-label="<?php esc_attr_e( 'Filter offices by region', 'estatein' ); ?>" data-tabs>
			<button class="c-tabs__tab is-active" type="button" aria-pressed="true" data-tab-filter="all">
				<?php esc_html_e( 'All', 'estatein' ); ?>
			</button>
			<?php foreach ( $estatein_regions as $estatein_region ) : ?>
				<button class="c-tabs__tab" type="button" aria-pressed="false" data-tab-filter="<?php echo esc_attr( $estatein_region->slug ); ?>">
					<?php echo esc_html( $estatein_region->name ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<ul class="c-offices__list" data-tab-panel>
		<?php
		while ( $estatein_offices->have_posts() ) {
			$estatein_offices->the_post();
			$estatein_office_id = (int) get_the_ID();
			$estatein_label     = estatein_meta( 'label', $estatein_office_id );
			$estatein_email     = estatein_meta( 'email', $estatein_office_id );
			$estatein_phone     = estatein_meta( 'phone', $estatein_office_id );
			$estatein_city      = estatein_meta( 'city', $estatein_office_id );
			$estatein_map       = estatein_meta( 'directions_url', $estatein_office_id );
			$estatein_slugs     = wp_get_post_terms( $estatein_office_id, Office::TAXONOMY, array( 'fields' => 'slugs' ) );
			$estatein_slugs     = is_array( $estatein_slugs ) ? $estatein_slugs : array();
			?>
			<li class="c-card c-office-card" data-tab-item="<?php echo esc_attr( implode( ' ', $estatein_slugs ) ); ?>">
				<div class="c-office-card__body">
					<?php if ( '' !== $estatein_label ) : ?>
						<p class="c-office-card__label"><?php echo esc_html( $estatein_label ); ?></p>
					<?php endif; ?>
					<h3 class="c-office-card__title"><?php the_title(); ?></h3>
					<div class="c-office-card__text u-text-muted"><?php the_excerpt(); ?></div>
				</div>

				<ul class="c-office-card__chips">
					<?php if ( '' !== $estatein_email ) : ?>
						<li class="c-chip">
							<?php estatein_icon( 'mail' ); ?>
							<span><?php echo esc_html( $estatein_email ); ?></span>
						</li>
					<?php endif; ?>
					<?php if ( '' !== $estatein_phone ) : ?>
						<li class="c-chip">
							<?php estatein_icon( 'phone' ); ?>
							<span><?php echo esc_html( $estatein_phone ); ?></span>
						</li>
					<?php endif; ?>
					<?php if ( '' !== $estatein_city ) : ?>
						<li class="c-chip">
							<?php estatein_icon( 'location' ); ?>
							<span><?php echo esc_html( $estatein_city ); ?></span>
						</li>
					<?php endif; ?>
				</ul>

				<?php if ( '' !== $estatein_map ) : ?>
					<a class="c-btn c-btn--primary c-btn--block" href="<?php echo esc_url( $estatein_map ); ?>" rel="noopener noreferrer" target="_blank">
						<?php esc_html_e( 'Get Direction', 'estatein' ); ?>
					</a>
				<?php endif; ?>
			</li>
			<?php
		}
		wp_reset_postdata();
		?>
	</ul>
</section>
