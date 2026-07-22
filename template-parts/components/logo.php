<?php
/**
 * Site logo — custom logo when set, bundled Estatein SVG otherwise.
 * Figma: 160×48, symbol 48×48 + wordmark.
 *
 * @package Estatein
 *
 * @var array{link?: bool} $args
 */

declare( strict_types=1 );

$estatein_link = (bool) ( $args['link'] ?? true );
?>
<?php if ( $estatein_link ) : ?>
<a class="c-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
<?php else : ?>
<span class="c-logo">
<?php endif; ?>
	<?php if ( has_custom_logo() ) : ?>
		<?php echo wp_get_attachment_image( (int) get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'c-logo__image' ) ); ?>
	<?php else : ?>
		<img class="c-logo__symbol" src="<?php echo esc_url( ESTATEIN_URI . '/resources/images/logo-symbol.svg' ); ?>" alt="" width="48" height="48">
		<img class="c-logo__text" src="<?php echo esc_url( ESTATEIN_URI . '/resources/images/logo-text.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="102" height="21">
	<?php endif; ?>
<?php if ( $estatein_link ) : ?>
</a>
<?php else : ?>
</span>
<?php endif; ?>
