<?php
/**
 * Blog post card — used by the blog index, archives and search results.
 * No Figma source: composed from the design system (card surface,
 * 12px radius, muted excerpt, tertiary "Read More" action) so the blog
 * sits alongside the designed pages without inventing new styling.
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_post_id = (int) get_the_ID();
?>
<article <?php post_class( 'c-card c-post-card' ); ?>>
	<?php if ( has_post_thumbnail( $estatein_post_id ) ) : ?>
		<figure class="c-post-card__media">
			<?php the_post_thumbnail( 'estatein-card', array( 'loading' => 'lazy' ) ); ?>
		</figure>
	<?php endif; ?>

	<div class="c-post-card__body">
		<p class="c-post-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php
			$estatein_cats = get_the_category();

			if ( is_array( $estatein_cats ) && array() !== $estatein_cats ) :
				?>
				<span class="c-post-card__dot" aria-hidden="true">&middot;</span>
				<span><?php echo esc_html( $estatein_cats[0]->name ); ?></span>
			<?php endif; ?>
		</p>

		<?php // One link per card: it stretches over the whole card in CSS. ?>
		<h2 class="c-post-card__title">
			<a class="c-post-card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="c-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
	</div>

	<span class="c-btn c-btn--tertiary c-post-card__action" aria-hidden="true">
		<?php esc_html_e( 'Read More', 'estatein' ); ?>
	</span>
</article>
