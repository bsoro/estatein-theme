<?php
/**
 * Testimonials carousel ("What Our Clients Say").
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'testimonial',
		'posts_per_page' => 9,
		'no_found_rows'  => true,
	)
);

if ( ! $estatein_query->have_posts() ) {
	return;
}
?>
<section class="o-container o-section" aria-labelledby="testimonials-title">
	<?php
	estatein_the_component(
		'section-header',
		array(
			'id'    => 'testimonials-title',
			'title' => __( 'What Our Clients Say', 'estatein' ),
			'intro' => __( 'Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.', 'estatein' ),
		)
	);
	?>

	<div class="c-carousel" data-carousel>
		<div class="c-carousel__track" data-carousel-track>
			<?php
			while ( $estatein_query->have_posts() ) {
				$estatein_query->the_post();
				$estatein_id = (int) get_the_ID();

				estatein_the_component(
					'testimonial-card',
					array(
						'title'    => get_the_title(),
						'quote'    => wp_strip_all_tags( get_the_content() ),
						'author'   => estatein_meta( 'author', $estatein_id ),
						'location' => estatein_meta( 'location', $estatein_id ),
						'rating'   => estatein_meta( 'rating', $estatein_id ),
						'image_id' => (int) get_post_thumbnail_id( $estatein_id ),
					)
				);
			}
			wp_reset_postdata();
			?>
		</div>
		<?php
		estatein_the_component(
			'carousel-controls',
			array(
				'total' => (int) $estatein_query->post_count,
				'label' => __( 'testimonials', 'estatein' ),
			)
		);
		?>
	</div>
</section>
