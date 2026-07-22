<?php
/**
 * Carousel controls — counter + prev/next buttons.
 * Must live inside a [data-carousel] wrapper with a
 * [data-carousel-track] sibling; JS keeps counter/disabled in sync.
 *
 * @package Estatein
 *
 * @var array{total?: int, label?: string} $args
 */

declare( strict_types=1 );

$estatein_total = max( 1, (int) ( $args['total'] ?? 1 ) );
$estatein_label = $args['label'] ?? __( 'carousel', 'estatein' );
?>
<div class="c-carousel__controls">
	<p class="c-carousel__counter" data-carousel-counter aria-live="polite">
		<b>01</b> of <?php echo esc_html( str_pad( (string) $estatein_total, 2, '0', STR_PAD_LEFT ) ); ?>
	</p>
	<div class="c-carousel__buttons">
		<button type="button" class="c-carousel__button" data-carousel-prev aria-label="<?php echo esc_attr( sprintf( /* translators: %s: carousel name. */ __( 'Previous %s slide', 'estatein' ), $estatein_label ) ); ?>">
			<?php estatein_icon( 'arrow-left' ); ?>
		</button>
		<button type="button" class="c-carousel__button" data-carousel-next aria-label="<?php echo esc_attr( sprintf( /* translators: %s: carousel name. */ __( 'Next %s slide', 'estatein' ), $estatein_label ) ); ?>">
			<?php estatein_icon( 'arrow-right' ); ?>
		</button>
	</div>
</div>
