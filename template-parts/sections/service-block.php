<?php
/**
 * Service block — a section header plus a grid of service cards and a
 * promo tile. Two Figma layouts share this markup:
 *
 * - `wide`  (Unlock Property Value / Effortless Property Management):
 *   header on top, cards 512×266 in a 3-column grid, last row = one card
 *   + a 1052×266 promo tile spanning two columns.
 * - `split` (Smart Investments): header + a 519×340 promo tile in a left
 *   column, four 493.5×293 cards in a 2×2 grid on the right.
 *
 * @package Estatein
 *
 * @var array{
 *     id: string,
 *     title: string,
 *     intro?: string,
 *     layout?: string,
 *     items?: array<int, array{icon: string, title: string, text: string}>,
 *     promo?: array{title: string, text: string, label?: string, url?: string},
 * } $args
 */

declare( strict_types=1 );

$estatein_id     = $args['id'] ?? '';
$estatein_title  = $args['title'] ?? '';
$estatein_intro  = $args['intro'] ?? '';
$estatein_layout = 'split' === ( $args['layout'] ?? 'wide' ) ? 'split' : 'wide';
$estatein_items  = $args['items'] ?? array();
$estatein_promo  = $args['promo'] ?? array();

if ( '' === $estatein_title ) {
	return;
}

$estatein_promo_url   = $estatein_promo['url'] ?? '';
$estatein_promo_label = $estatein_promo['label'] ?? __( 'Learn More', 'estatein' );
?>
<section
	class="o-container o-section c-service-block c-service-block--<?php echo esc_attr( $estatein_layout ); ?>"
	<?php echo '' !== $estatein_id ? ' id="' . esc_attr( $estatein_id ) . '"' : ''; ?>
>
	<div class="c-service-block__intro">
		<?php
		estatein_the_component(
			'section-header',
			array(
				'title' => $estatein_title,
				'intro' => $estatein_intro,
			)
		);
		?>

		<?php if ( 'split' === $estatein_layout && array() !== $estatein_promo ) : ?>
			<?php
			estatein_the_component(
				'service-promo',
				array(
					'title' => $estatein_promo['title'],
					'text'  => $estatein_promo['text'],
					'label' => $estatein_promo_label,
					'url'   => $estatein_promo_url,
					'block' => true,
				)
			);
			?>
		<?php endif; ?>
	</div>

	<?php if ( array() !== $estatein_items ) : ?>
		<ul class="c-service-block__grid">
			<?php foreach ( $estatein_items as $estatein_item ) : ?>
				<li class="c-card c-service-card">
					<span class="c-service-card__head">
						<span class="c-icon-circle c-service-card__icon"><?php estatein_icon( $estatein_item['icon'] ); ?></span>
						<span class="c-service-card__title"><?php echo esc_html( $estatein_item['title'] ); ?></span>
					</span>
					<span class="c-service-card__text"><?php echo esc_html( $estatein_item['text'] ); ?></span>
				</li>
			<?php endforeach; ?>

			<?php if ( 'wide' === $estatein_layout && array() !== $estatein_promo ) : ?>
				<li class="c-service-block__promo">
					<?php
					estatein_the_component(
						'service-promo',
						array(
							'title' => $estatein_promo['title'],
							'text'  => $estatein_promo['text'],
							'label' => $estatein_promo_label,
							'url'   => $estatein_promo_url,
						)
					);
					?>
				</li>
			<?php endif; ?>
		</ul>
	<?php endif; ?>
</section>
