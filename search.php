<?php
/**
 * Search results.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();

global $wp_query;
$estatein_found = (int) $wp_query->found_posts;
$estatein_term  = get_search_query();
?>

<main id="main-content">

	<?php
	estatein_the_component(
		'page-hero',
		array(
			'title' => sprintf(
				/* translators: %s: search term. */
				__( 'Results for "%s"', 'estatein' ),
				$estatein_term
			),
			'intro' => sprintf(
				/* translators: %s: number of results. */
				_n( '%s result found.', '%s results found.', $estatein_found, 'estatein' ),
				number_format_i18n( $estatein_found )
			),
		)
	);
	?>

	<section class="o-container o-section">
		<div class="c-search-form"><?php get_search_form(); ?></div>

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
					'title' => __( 'No matches found', 'estatein' ),
					'text'  => __( 'We couldn\'t find anything for that search. Try a different term, or browse our properties.', 'estatein' ),
				)
			);
			?>
		<?php endif; ?>
	</section>

</main>

<?php
get_footer();
