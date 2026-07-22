<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Figma (`104:12305`): page hero ("Get in Touch with Estatein") →
 * contact info strip (theme settings) → "Let's Connect" form →
 * "Discover Our Office Locations" (office CPT + region filter) →
 * "Explore Estatein's World" image collage. CTA + footer are global.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();
the_post();
?>

<main id="main-content">

	<?php
	estatein_the_component(
		'page-hero',
		array(
			'title' => get_the_title(),
			'intro' => has_excerpt()
				? get_the_excerpt()
				: __( "Welcome to Estatein's Contact Us page. We're here to assist you with any inquiries, requests, or feedback you may have. Whether you're looking to buy or sell a property, explore investment opportunities, or simply want to connect, we're just a message away. Reach out to us, and let's start a conversation.", 'estatein' ),
			'flush' => true,
		)
	);

	get_template_part( 'template-parts/sections/contact-cards' );
	get_template_part( 'template-parts/sections/contact-form' );
	get_template_part( 'template-parts/sections/offices' );
	get_template_part( 'template-parts/sections/gallery-collage' );
	?>

	<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
		<section class="o-container o-section c-contact-content">
			<?php the_content(); ?>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer();
