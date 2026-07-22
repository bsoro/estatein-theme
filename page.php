<?php
/**
 * Default page template — used by pages with no template assigned.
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
			'intro' => has_excerpt() ? get_the_excerpt() : '',
		)
	);
	?>

	<div class="o-container o-section">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="c-post__media">
				<?php the_post_thumbnail( 'estatein-hero', array( 'loading' => 'eager' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="c-post__content s-content">
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<nav class="c-post__pages">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>
	</div>

</main>

<?php
get_footer();
