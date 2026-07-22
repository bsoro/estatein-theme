<?php
/**
 * Blog index.
 *
 * No Figma design exists for the blog — this composes the existing
 * design system (page hero, card grid, pagination) so it reads as part
 * of the same site.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();

$estatein_blog_id = (int) get_option( 'page_for_posts' );
?>

<main id="main-content">

	<?php
	estatein_the_component(
		'page-hero',
		array(
			'title' => 0 !== $estatein_blog_id ? get_the_title( $estatein_blog_id ) : __( 'Insights & News', 'estatein' ),
			'intro' => 0 !== $estatein_blog_id && '' !== get_post_field( 'post_excerpt', $estatein_blog_id )
				? get_post_field( 'post_excerpt', $estatein_blog_id )
				: __( 'Market insight, buying guides and news from the Estatein team.', 'estatein' ),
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
