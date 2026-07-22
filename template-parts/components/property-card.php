<?php
/**
 * Property card component.
 *
 * Renders from explicit args so it works with sample data (styleguide)
 * and real `property` posts alike (Phase 3 passes post-derived args).
 *
 * @package Estatein
 *
 * @var array{
 *     title: string,
 *     url: string,
 *     excerpt?: string,
 *     image?: string,
 *     image_id?: int,
 *     tag?: string,
 *     price?: string,
 *     meta?: array<int, array{icon: string, label: string}>,
 * } $args
 */

declare( strict_types=1 );

$estatein_title    = $args['title'] ?? '';
$estatein_url      = $args['url'] ?? '';
$estatein_excerpt  = $args['excerpt'] ?? '';
$estatein_image    = $args['image'] ?? '';
$estatein_image_id = (int) ( $args['image_id'] ?? 0 );
$estatein_tag      = $args['tag'] ?? '';
$estatein_price    = $args['price'] ?? '';
$estatein_meta     = is_array( $args['meta'] ?? null ) ? $args['meta'] : array();

if ( '' === $estatein_title ) {
	return;
}
?>
<article class="c-card c-property-card">
	<div class="c-property-card__media">
		<?php if ( $estatein_image_id > 0 ) : ?>
			<?php echo wp_get_attachment_image( $estatein_image_id, 'estatein-card', false, array( 'loading' => 'lazy' ) ); ?>
		<?php elseif ( '' !== $estatein_image ) : ?>
			<img src="<?php echo esc_url( $estatein_image ); ?>" alt="" loading="lazy">
		<?php endif; ?>
		<?php if ( '' !== $estatein_tag ) : ?>
			<span class="c-badge c-badge--tag c-property-card__tag"><?php echo esc_html( $estatein_tag ); ?></span>
		<?php endif; ?>
	</div>

	<div class="c-property-card__body">
		<div class="c-property-card__text">
			<h3 class="c-property-card__title"><?php echo esc_html( $estatein_title ); ?></h3>
			<?php if ( '' !== $estatein_excerpt ) : ?>
				<p class="c-property-card__excerpt">
					<?php echo esc_html( $estatein_excerpt ); ?>
					<a href="<?php echo esc_url( $estatein_url ); ?>"><?php esc_html_e( 'Read More', 'estatein' ); ?></a>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( array() !== $estatein_meta ) : ?>
			<ul class="c-property-card__meta">
				<?php foreach ( $estatein_meta as $estatein_item ) : ?>
					<li class="c-badge">
						<?php estatein_icon( (string) ( $estatein_item['icon'] ?? '' ) ); ?>
						<?php echo esc_html( (string) ( $estatein_item['label'] ?? '' ) ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="c-property-card__footer">
			<?php if ( '' !== $estatein_price ) : ?>
				<p>
					<span class="c-property-card__price-label"><?php esc_html_e( 'Price', 'estatein' ); ?></span><br>
					<span class="c-property-card__price"><?php echo esc_html( $estatein_price ); ?></span>
				</p>
			<?php endif; ?>
			<a class="c-btn c-btn--primary c-property-card__action" href="<?php echo esc_url( $estatein_url ); ?>">
				<?php esc_html_e( 'View Property Details', 'estatein' ); ?>
			</a>
		</div>
	</div>
</article>
