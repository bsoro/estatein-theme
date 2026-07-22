<?php
/**
 * Contact info strip — the four cards under the Contact page hero
 * (email, phone, head office, social links). Shares the feature-strip
 * geometry: full-width Grey/10 band, cards 455×212, 82px icon circle,
 * 34px arrow top-right. Content comes from Appearance → Theme Settings.
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_email   = estatein_option( 'contact_email' );
$estatein_phone   = estatein_option( 'contact_phone' );
$estatein_address = estatein_option( 'contact_address' );

$estatein_socials = array_filter(
	array(
		'facebook' => estatein_option( 'social_facebook' ),
		'linkedin' => estatein_option( 'social_linkedin' ),
		'twitter'  => estatein_option( 'social_twitter' ),
		'youtube'  => estatein_option( 'social_youtube' ),
	),
	static fn( string $url ): bool => '' !== $url
);

$estatein_social_labels = array(
	'facebook' => __( 'Facebook', 'estatein' ),
	'linkedin' => __( 'LinkedIn', 'estatein' ),
	'twitter'  => __( 'Twitter', 'estatein' ),
	'youtube'  => __( 'YouTube', 'estatein' ),
);

$estatein_cards = array();

if ( '' !== $estatein_email ) {
	$estatein_cards[] = array(
		'icon'  => 'mail',
		'label' => $estatein_email,
		'url'   => 'mailto:' . $estatein_email,
	);
}

if ( '' !== $estatein_phone ) {
	$estatein_cards[] = array(
		'icon'  => 'phone',
		'label' => $estatein_phone,
		'url'   => 'tel:' . preg_replace( '/[^\d+]/', '', $estatein_phone ),
	);
}

if ( '' !== $estatein_address ) {
	$estatein_cards[] = array(
		'icon'  => 'location',
		'label' => $estatein_address,
		'url'   => '#offices',
	);
}
?>
<section class="c-features c-contact-cards" aria-label="<?php esc_attr_e( 'Contact details', 'estatein' ); ?>">
	<ul class="c-features__list">
		<?php foreach ( $estatein_cards as $estatein_card ) : ?>
			<li class="c-features__item">
				<a class="c-feature-card" href="<?php echo esc_url( $estatein_card['url'] ); ?>">
					<span class="c-feature-card__arrow" aria-hidden="true"><?php estatein_icon( 'arrow-up-right' ); ?></span>
					<span class="c-icon-circle c-feature-card__icon"><?php estatein_icon( $estatein_card['icon'] ); ?></span>
					<span class="c-feature-card__label"><?php echo esc_html( $estatein_card['label'] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>

		<?php if ( array() !== $estatein_socials ) : ?>
			<li class="c-features__item">
				<div class="c-feature-card c-feature-card--static">
					<span class="c-icon-circle c-feature-card__icon"><?php estatein_icon( 'share' ); ?></span>
					<span class="c-feature-card__label c-contact-cards__socials">
						<?php foreach ( $estatein_socials as $estatein_key => $estatein_url ) : ?>
							<a href="<?php echo esc_url( $estatein_url ); ?>" rel="noopener noreferrer" target="_blank">
								<?php echo esc_html( $estatein_social_labels[ $estatein_key ] ); ?>
							</a>
						<?php endforeach; ?>
					</span>
				</div>
			</li>
		<?php endif; ?>
	</ul>
</section>
