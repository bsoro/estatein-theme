<?php
/**
 * Empty state — shared by the blog index, archives, search and 404.
 *
 * @package Estatein
 *
 * @var array{title?: string, text?: string, search?: bool} $args
 */

declare( strict_types=1 );

$estatein_title  = $args['title'] ?? __( 'Nothing here yet', 'estatein' );
$estatein_text   = $args['text'] ?? __( 'There\'s no content to show right now. Try another page, or head back to the homepage.', 'estatein' );
$estatein_search = (bool) ( $args['search'] ?? false );
?>
<div class="c-card c-empty">
	<h2 class="c-empty__title"><?php echo esc_html( $estatein_title ); ?></h2>
	<p class="c-empty__text u-text-muted"><?php echo esc_html( $estatein_text ); ?></p>

	<?php if ( $estatein_search ) : ?>
		<div class="c-empty__search"><?php get_search_form(); ?></div>
	<?php endif; ?>

	<div class="c-empty__actions">
		<a class="c-btn c-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'Back to Home', 'estatein' ); ?>
		</a>
		<a class="c-btn c-btn--tertiary" href="<?php echo esc_url( (string) get_post_type_archive_link( 'property' ) ); ?>">
			<?php esc_html_e( 'Browse Properties', 'estatein' ); ?>
		</a>
	</div>
</div>
