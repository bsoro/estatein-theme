<?php
/**
 * Front page — Home.
 * Sections per Figma: Hero → Feature Cards strip → Featured
 * Properties → Testimonials → FAQ. CTA + footer are global.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();
?>

<main id="main-content">
	<?php
	get_template_part( 'template-parts/sections/hero' );
	get_template_part( 'template-parts/sections/feature-cards' );
	get_template_part( 'template-parts/sections/featured-properties' );
	get_template_part( 'template-parts/sections/testimonials' );
	get_template_part( 'template-parts/sections/faq' );
	?>
</main>

<?php
get_footer();
