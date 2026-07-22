<?php
/**
 * FAQ carousel ("Frequently Asked Questions").
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_query = new WP_Query(
	array(
		'post_type'      => 'faq',
		'posts_per_page' => 9,
		'no_found_rows'  => true,
	)
);

if ( ! $estatein_query->have_posts() ) {
	return;
}
?>
<section class="o-container o-section" aria-labelledby="faq-title">
	<?php
	estatein_the_component(
		'section-header',
		array(
			'id'    => 'faq-title',
			'title' => __( 'Frequently Asked Questions', 'estatein' ),
			'intro' => __( 'Find answers to common questions about Estatein\'s services, property listings, and the real estate process. We\'re here to provide clarity and assist you every step of the way.', 'estatein' ),
		)
	);
	?>

	<div class="c-carousel" data-carousel>
		<div class="c-carousel__track" data-carousel-track>
			<?php
			while ( $estatein_query->have_posts() ) {
				$estatein_query->the_post();

				estatein_the_component(
					'faq-card',
					array(
						'question' => get_the_title(),
						'excerpt'  => get_the_excerpt(),
						'url'      => (string) get_permalink(),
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
				'label' => __( 'questions', 'estatein' ),
			)
		);
		?>
	</div>
</section>
