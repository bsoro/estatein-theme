<?php
/**
 * Feature cards strip — 4 icon cards under the hero (also reused
 * on the Services page). Figma: full-width Grey/10 band, cards
 * 455×212 (padding 20), 82px icon circle, 20px centered label,
 * 34px arrow top-right.
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_services_page = get_page_by_path( 'services' );
$estatein_services_url  = $estatein_services_page instanceof WP_Post ? (string) get_permalink( $estatein_services_page ) : '#';

/**
 * Filterable so the Services page (or a child theme) can adjust
 * targets without template changes.
 *
 * @param array<int, array{icon: string, label: string, url: string}> $cards Feature cards.
 */
$estatein_cards = apply_filters(
	'estatein_feature_cards',
	array(
		array(
			'icon'  => 'feature-home',
			'label' => __( 'Find Your Dream Home', 'estatein' ),
			'url'   => (string) get_post_type_archive_link( 'property' ),
		),
		array(
			'icon'  => 'feature-value',
			'label' => __( 'Unlock Property Value', 'estatein' ),
			'url'   => $estatein_services_url . '#selling',
		),
		array(
			'icon'  => 'feature-management',
			'label' => __( 'Effortless Property Management', 'estatein' ),
			'url'   => $estatein_services_url . '#management',
		),
		array(
			'icon'  => 'feature-investments',
			'label' => __( 'Smart Investments, Informed Decisions', 'estatein' ),
			'url'   => $estatein_services_url . '#investments',
		),
	)
);
?>
<section class="c-features" aria-label="<?php esc_attr_e( 'Our services', 'estatein' ); ?>">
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
	</ul>
</section>
