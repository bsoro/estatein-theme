<?php
/**
 * Service promo tile — dark card with the abstract line pattern,
 * a heading, supporting copy and a "Learn More" button.
 * Figma: 1052×266 (button beside the heading) or 519×340 with the
 * button stacked full-width underneath when `block` is true.
 *
 * Source order is title → text → action; the wide variant lifts the
 * action beside the title with grid placement.
 *
 * @package Estatein
 *
 * @var array{title: string, text?: string, label?: string, url?: string, block?: bool} $args
 */

declare( strict_types=1 );

$estatein_title = $args['title'] ?? '';
$estatein_text  = $args['text'] ?? '';
$estatein_label = $args['label'] ?? __( 'Learn More', 'estatein' );
$estatein_url   = $args['url'] ?? '';
$estatein_block = (bool) ( $args['block'] ?? false );

if ( '' === $estatein_title ) {
	return;
}
?>
<div class="c-card c-service-promo<?php echo $estatein_block ? ' c-service-promo--block' : ''; ?>">
	<h3 class="c-service-promo__title"><?php echo esc_html( $estatein_title ); ?></h3>
	<?php if ( '' !== $estatein_text ) : ?>
		<p class="c-service-promo__text"><?php echo esc_html( $estatein_text ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $estatein_url ) : ?>
		<a class="c-btn c-btn--tertiary c-service-promo__action" href="<?php echo esc_url( $estatein_url ); ?>">
			<?php echo esc_html( $estatein_label ); ?>
		</a>
	<?php endif; ?>
</div>
