<?php
/**
 * Testimonial card.
 * Figma: 512×442, padding 50, five 44px star badges, title 24
 * SemiBold, quote 18, 60px avatar + name/location.
 *
 * @package Estatein
 *
 * @var array{
 *     title: string,
 *     quote: string,
 *     author?: string,
 *     location?: string,
 *     rating?: string,
 *     image_id?: int,
 * } $args
 */

declare( strict_types=1 );

$estatein_title    = $args['title'] ?? '';
$estatein_quote    = $args['quote'] ?? '';
$estatein_author   = $args['author'] ?? '';
$estatein_location = $args['location'] ?? '';
$estatein_image_id = (int) ( $args['image_id'] ?? 0 );

$estatein_rating = (int) ( $args['rating'] ?? 5 );
$estatein_rating = ( $estatein_rating >= 1 && $estatein_rating <= 5 ) ? $estatein_rating : 5;

if ( '' === $estatein_title ) {
	return;
}
?>
<article class="c-card c-testimonial-card">
	<div class="c-stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating out of five. */ __( 'Rated %d out of 5 stars', 'estatein' ), $estatein_rating ) ); ?>">
		<?php for ( $estatein_i = 1; $estatein_i <= $estatein_rating; $estatein_i++ ) : ?>
			<span class="c-stars__star" aria-hidden="true"><?php estatein_icon( 'star' ); ?></span>
		<?php endfor; ?>
	</div>

	<div class="c-testimonial-card__body">
		<h3 class="c-testimonial-card__title"><?php echo esc_html( $estatein_title ); ?></h3>
		<?php if ( '' !== $estatein_quote ) : ?>
			<blockquote class="c-testimonial-card__quote"><?php echo esc_html( $estatein_quote ); ?></blockquote>
		<?php endif; ?>
	</div>

	<?php if ( '' !== $estatein_author ) : ?>
		<footer class="c-testimonial-card__author">
			<?php if ( $estatein_image_id > 0 ) : ?>
				<?php
				echo wp_get_attachment_image(
					$estatein_image_id,
					'thumbnail',
					false,
					array(
						'class'   => 'c-testimonial-card__avatar',
						'loading' => 'lazy',
					)
				);
				?>
			<?php endif; ?>
			<p>
				<span class="c-testimonial-card__name"><?php echo esc_html( $estatein_author ); ?></span>
				<?php if ( '' !== $estatein_location ) : ?>
					<span class="c-testimonial-card__location"><?php echo esc_html( $estatein_location ); ?></span>
				<?php endif; ?>
			</p>
		</footer>
	<?php endif; ?>
</article>
