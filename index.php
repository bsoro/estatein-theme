<?php
/**
 * Fallback template (WordPress template hierarchy last resort).
 * Mirrors the archive layout so anything that reaches this file still
 * renders in the design system.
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
			'title' => is_home() ? (string) get_bloginfo( 'name' ) : wp_strip_all_tags( get_the_archive_title() ),
		)
	);
	?>

	<section class="o-container o-section">
		<?php if ( have_posts() ) : ?>
			<div class="c-post-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					estatein_the_component( 'post-card' );
				}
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
			<?php get_template_part( 'template-parts/components/no-results' ); ?>
		<?php endif; ?>
	</section>

</main>

<?php
get_footer();
