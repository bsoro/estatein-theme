<?php
/**
 * Dismissible top banner.
 * Figma: Grey/10 bg, Grey/15 bottom border, 18px centered text,
 * underlined link, circular close button right (white 10% bg).
 * Dismissal persists in localStorage (resources/js/modules/banner.js).
 *
 * @package Estatein
 */

declare( strict_types=1 );

if ( ! estatein_option_enabled( 'banner_enabled' ) || '' === estatein_option( 'banner_text' ) ) {
	return;
}

$estatein_link_label = estatein_option( 'banner_link_label' );
$estatein_link_url   = estatein_option( 'banner_link_url' );
?>
<div class="c-banner" data-banner hidden>
	<p class="c-banner__text">
		<?php echo esc_html( estatein_option( 'banner_text' ) ); ?>
		<?php if ( '' !== $estatein_link_label && '' !== $estatein_link_url ) : ?>
			<a class="c-banner__link" href="<?php echo esc_url( $estatein_link_url ); ?>"><?php echo esc_html( $estatein_link_label ); ?></a>
		<?php endif; ?>
	</p>
	<button type="button" class="c-banner__close" data-banner-close aria-label="<?php esc_attr_e( 'Dismiss banner', 'estatein' ); ?>">
		<?php estatein_icon( 'close' ); ?>
	</button>
</div>
