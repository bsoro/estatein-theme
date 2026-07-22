<?php
/**
 * Properties archive.
 * Figma: page hero band → overlapping search bar + 5 filters →
 * "Discover a World of Possibilities" property carousel (cards
 * with tagline pills) → inquiry form. CTA + footer are global.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();
?>

<main id="main-content">
	<?php
	estatein_the_component(
		'page-hero',
		array(
			'title' => __( 'Find Your Dream Property', 'estatein' ),
			'intro' => __( 'Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated selection of properties, each offering a unique story and a chance to redefine your life. With categories to suit every dreamer, your journey', 'estatein' ),
			'flush' => true,
		)
	);

	get_template_part( 'template-parts/sections/property-search' );
	?>

	<section class="o-container o-section" aria-labelledby="properties-title">
		<?php
		estatein_the_component(
			'section-header',
			array(
				'id'    => 'properties-title',
				'title' => __( 'Discover a World of Possibilities', 'estatein' ),
				'intro' => __( 'Our portfolio of properties is as diverse as your dreams. Explore the following categories to find the perfect property that resonates with your vision of home', 'estatein' ),
			)
		);
		?>

		<?php if ( have_posts() ) : ?>
			<div class="c-carousel" data-carousel>
				<div class="c-carousel__track" data-carousel-track>
					<?php
					while ( have_posts() ) {
						the_post();
						estatein_the_component( 'property-card', estatein_property_card_args( (int) get_the_ID(), true ) );
					}
					?>
				</div>
				<?php
				global $wp_query;
				estatein_the_component(
					'carousel-controls',
					array(
						'total' => (int) $wp_query->post_count,
						'label' => __( 'properties', 'estatein' ),
					)
				);
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'class'     => 'c-pagination',
					'prev_text' => __( 'Previous', 'estatein' ),
					'next_text' => __( 'Next', 'estatein' ),
				)
			);
			?>
		<?php else : ?>
			<p class="u-text-muted"><?php esc_html_e( 'No properties match your filters yet. Try adjusting or clearing them.', 'estatein' ); ?></p>
		<?php endif; ?>
	</section>

	<?php get_template_part( 'template-parts/sections/inquiry-form' ); ?>
</main>

<?php
get_footer();
