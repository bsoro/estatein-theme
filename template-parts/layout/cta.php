<?php
/**
 * Site-wide CTA banner above the footer.
 * Figma: Grey/10 band with top/bottom Grey/15 borders, abstract
 * line art at both edges, H2 48 + intro Grey/60, primary button
 * vertically centered at the end.
 *
 * @package Estatein
 */

declare( strict_types=1 );

if ( ! estatein_option_enabled( 'cta_enabled' ) || '' === estatein_option( 'cta_title' ) ) {
	return;
}

$estatein_button_label = estatein_option( 'cta_button_label' );
$estatein_button_url   = estatein_option( 'cta_button_url' );

if ( '' === $estatein_button_url ) {
	$estatein_button_url = (string) get_post_type_archive_link( 'property' );
}
?>
<section class="c-cta" aria-labelledby="cta-title">
	<div class="o-container c-cta__inner">
		<div class="c-cta__body">
			<h2 class="c-cta__title" id="cta-title"><?php echo esc_html( estatein_option( 'cta_title' ) ); ?></h2>
			<?php if ( '' !== estatein_option( 'cta_text' ) ) : ?>
				<p class="c-cta__text"><?php echo esc_html( estatein_option( 'cta_text' ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $estatein_button_label && '' !== $estatein_button_url ) : ?>
			<a class="c-btn c-btn--primary c-cta__action" href="<?php echo esc_url( $estatein_button_url ); ?>">
				<?php echo esc_html( $estatein_button_label ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
