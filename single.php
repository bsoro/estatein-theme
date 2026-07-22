<?php
/**
 * Single blog post.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();
the_post();

$estatein_post_id = (int) get_the_ID();
?>

<main id="main-content">

	<article <?php post_class( 'c-post' ); ?>>

		<div class="c-page-hero c-page-hero--flush">
			<div class="o-container c-page-hero__inner c-post__head">
				<p class="c-post__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span class="c-post__dot" aria-hidden="true">&middot;</span>
					<span>
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: reading time in minutes. */
								_n( '%s min read', '%s min read', estatein_reading_time( $estatein_post_id ), 'estatein' ),
								number_format_i18n( estatein_reading_time( $estatein_post_id ) )
							)
						);
						?>
					</span>
				</p>
				<h1 class="c-page-hero__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="c-page-hero__intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="o-container o-section c-post__layout">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="c-post__media">
					<?php the_post_thumbnail( 'estatein-hero', array( 'loading' => 'eager' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="c-post__content s-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="c-post__pages">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>

			<?php
			$estatein_tags = get_the_tags();

			if ( is_array( $estatein_tags ) && array() !== $estatein_tags ) :
				?>
				<ul class="c-post__tags">
					<?php foreach ( $estatein_tags as $estatein_tag ) : ?>
						<li>
							<a class="c-chip" href="<?php echo esc_url( (string) get_tag_link( $estatein_tag->term_id ) ); ?>">
								<?php echo esc_html( $estatein_tag->name ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

	</article>

	<?php
	$estatein_prev = get_previous_post();
	$estatein_next = get_next_post();

	if ( $estatein_prev instanceof WP_Post || $estatein_next instanceof WP_Post ) :
		?>
		<nav class="o-container o-section c-post-nav" aria-label="<?php esc_attr_e( 'More posts', 'estatein' ); ?>">
			<?php if ( $estatein_prev instanceof WP_Post ) : ?>
				<a class="c-card c-post-nav__link" href="<?php echo esc_url( (string) get_permalink( $estatein_prev ) ); ?>">
					<span class="c-post-nav__label"><?php esc_html_e( 'Previous', 'estatein' ); ?></span>
					<span class="c-post-nav__title"><?php echo esc_html( get_the_title( $estatein_prev ) ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( $estatein_next instanceof WP_Post ) : ?>
				<a class="c-card c-post-nav__link c-post-nav__link--next" href="<?php echo esc_url( (string) get_permalink( $estatein_next ) ); ?>">
					<span class="c-post-nav__label"><?php esc_html_e( 'Next', 'estatein' ); ?></span>
					<span class="c-post-nav__title"><?php echo esc_html( get_the_title( $estatein_next ) ); ?></span>
				</a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>

</main>

<?php
get_footer();
