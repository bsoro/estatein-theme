<?php
/**
 * Generic archive — category, tag, author and date archives.
 * (Properties have their own `archive-property.php`.)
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
			'title' => wp_strip_all_tags( get_the_archive_title() ),
			'intro' => wp_strip_all_tags( get_the_archive_description() ),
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
			<?php
			estatein_the_component(
				'no-results',
				array(
					'title' => __( 'Nothing in this archive yet', 'estatein' ),
					'text'  => __( 'There are no posts here right now. Try another section of the site.', 'estatein' ),
				)
			);
			?>
		<?php endif; ?>
	</section>

</main>

<?php
get_footer();
