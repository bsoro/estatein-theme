<?php
/**
 * FAQ card.
 * Figma: 512×346, padding 50, question 24 SemiBold (2-line),
 * excerpt 18 Grey/60, bordered "Read More" button.
 *
 * @package Estatein
 *
 * @var array{question: string, excerpt?: string, url: string} $args
 */

declare( strict_types=1 );

$estatein_question = $args['question'] ?? '';
$estatein_excerpt  = $args['excerpt'] ?? '';
$estatein_url      = $args['url'] ?? '';

if ( '' === $estatein_question ) {
	return;
}
?>
<article class="c-card c-faq-card">
	<h3 class="c-faq-card__question"><?php echo esc_html( $estatein_question ); ?></h3>
	<?php if ( '' !== $estatein_excerpt ) : ?>
		<p class="c-faq-card__excerpt"><?php echo esc_html( $estatein_excerpt ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $estatein_url ) : ?>
		<a class="c-btn c-btn--secondary c-faq-card__action" href="<?php echo esc_url( $estatein_url ); ?>">
			<?php esc_html_e( 'Read More', 'estatein' ); ?>
		</a>
	<?php endif; ?>
</article>
