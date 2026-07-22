<?php
/**
 * Home hero.
 * Figma: split layout — copy column (H1 60, intro 18 Grey/60,
 * two buttons, three stat cards) and full-height imagery with a
 * 175px rotating circular badge bridging the columns.
 * Content: Home Hero meta box; image: page featured image.
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_page_id = (int) get_the_ID();

$estatein_heading = estatein_meta( 'hero_heading', $estatein_page_id );
if ( '' === $estatein_heading ) {
	$estatein_heading = __( 'Discover Your Dream Property with Estatein', 'estatein' );
}

$estatein_text = estatein_meta( 'hero_text', $estatein_page_id );
if ( '' === $estatein_text ) {
	$estatein_text = __( 'Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.', 'estatein' );
}

$estatein_primary_label   = estatein_meta( 'hero_primary_label', $estatein_page_id );
$estatein_primary_url     = estatein_meta( 'hero_primary_url', $estatein_page_id );
$estatein_secondary_label = estatein_meta( 'hero_secondary_label', $estatein_page_id );
$estatein_secondary_url   = estatein_meta( 'hero_secondary_url', $estatein_page_id );

if ( '' === $estatein_primary_label ) {
	$estatein_primary_label = __( 'Browse Properties', 'estatein' );
	$estatein_primary_url   = (string) get_post_type_archive_link( 'property' );
}

$estatein_stats = array();
foreach ( array( 1, 2, 3 ) as $estatein_i ) {
	$estatein_value = estatein_meta( "stat_{$estatein_i}_value", $estatein_page_id );
	$estatein_label = estatein_meta( "stat_{$estatein_i}_label", $estatein_page_id );

	if ( '' !== $estatein_value && '' !== $estatein_label ) {
		$estatein_stats[] = array(
			'value' => $estatein_value,
			'label' => $estatein_label,
		);
	}
}

if ( array() === $estatein_stats ) {
	$estatein_stats = array(
		array(
			'value' => '200+',
			'label' => __( 'Happy Customers', 'estatein' ),
		),
		array(
			'value' => '10k+',
			'label' => __( 'Properties For Clients', 'estatein' ),
		),
		array(
			'value' => '16+',
			'label' => __( 'Years of Experience', 'estatein' ),
		),
	);
}
?>
<section class="c-hero" aria-labelledby="hero-title">
	<div class="c-hero__inner">
		<div class="c-hero__content">
			<h1 class="c-hero__title" id="hero-title"><?php echo esc_html( $estatein_heading ); ?></h1>
			<p class="c-hero__text"><?php echo esc_html( $estatein_text ); ?></p>

			<div class="c-hero__actions">
				<?php if ( '' !== $estatein_secondary_label && '' !== $estatein_secondary_url ) : ?>
					<a class="c-btn c-btn--secondary" href="<?php echo esc_url( $estatein_secondary_url ); ?>"><?php echo esc_html( $estatein_secondary_label ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== $estatein_primary_label && '' !== $estatein_primary_url ) : ?>
					<a class="c-btn c-btn--primary" href="<?php echo esc_url( $estatein_primary_url ); ?>"><?php echo esc_html( $estatein_primary_label ); ?></a>
				<?php endif; ?>
			</div>

			<ul class="c-hero__stats">
				<?php foreach ( $estatein_stats as $estatein_stat ) : ?>
					<li class="c-stat">
						<span class="c-stat__value"><?php echo esc_html( $estatein_stat['value'] ); ?></span>
						<span class="c-stat__label"><?php echo esc_html( $estatein_stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="c-hero__media">
			<?php if ( has_post_thumbnail( $estatein_page_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $estatein_page_id, 'estatein-hero', array( 'fetchpriority' => 'high' ) ); ?>
			<?php endif; ?>
		</div>

		<?php if ( '' !== $estatein_primary_url ) : ?>
			<a class="c-hero__badge" href="<?php echo esc_url( $estatein_primary_url ); ?>" aria-label="<?php echo esc_attr( $estatein_primary_label ); ?>">
				<svg class="c-hero__badge-ring" viewBox="0 0 144 144" aria-hidden="true">
					<defs>
						<path id="hero-badge-circle" d="M72,72 m-60,0 a60,60 0 1,1 120,0 a60,60 0 1,1 -120,0"></path>
					</defs>
					<text>
						<textPath href="#hero-badge-circle"><?php esc_html_e( '✨ Discover Your Dream Property ✨', 'estatein' ); ?></textPath>
					</text>
				</svg>
				<span class="c-hero__badge-arrow"><?php estatein_icon( 'arrow-up-right' ); ?></span>
			</a>
		<?php endif; ?>
	</div>
</section>
