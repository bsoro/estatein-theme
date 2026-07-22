<?php
/**
 * 404 — page not found.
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
			'title' => __( 'Page Not Found', 'estatein' ),
			'intro' => __( 'The page you\'re looking for has moved, or never existed. Let\'s get you back on track.', 'estatein' ),
		)
	);
	?>

	<section class="o-container o-section">
		<?php
		estatein_the_component(
			'no-results',
			array(
				'title'  => __( 'Error 404', 'estatein' ),
				'text'   => __( 'Try searching for what you need, or jump straight to our property listings.', 'estatein' ),
				'search' => true,
			)
		);
		?>
	</section>

</main>

<?php
get_footer();
