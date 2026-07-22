<?php
/**
 * Document head, top banner and site header.
 * Figma: nav bar Grey/10 bg + Grey/15 bottom border, logo 160×48,
 * centered 18px links (active = bordered pill), Contact Us button
 * at the end (purple when current).
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_contact_page = get_page_by_path( 'contact' );
$estatein_contact_url  = $estatein_contact_page instanceof WP_Post ? (string) get_permalink( $estatein_contact_page ) : '';
$estatein_is_contact   = $estatein_contact_page instanceof WP_Post && is_page( $estatein_contact_page->ID );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="u-skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'estatein' ); ?></a>

<?php get_template_part( 'template-parts/layout/banner' ); ?>

<header class="c-header">
	<div class="o-container o-container--wide c-header__inner">
		<?php estatein_the_component( 'logo' ); ?>

		<nav class="c-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary', 'estatein' ); ?>" data-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'c-nav__list',
					'depth'          => 1,
					'fallback_cb'    => array( \Estatein\Services\Navigation::class, 'fallback' ),
				)
			);
			?>
			<?php if ( '' !== $estatein_contact_url ) : ?>
				<a class="c-btn <?php echo $estatein_is_contact ? 'c-btn--primary' : 'c-btn--secondary'; ?> c-nav__contact" href="<?php echo esc_url( $estatein_contact_url ); ?>">
					<?php esc_html_e( 'Contact Us', 'estatein' ); ?>
				</a>
			<?php endif; ?>
		</nav>

		<button type="button" class="c-header__toggle" data-nav-toggle aria-expanded="false" aria-controls="site-navigation">
			<span class="u-visually-hidden"><?php esc_html_e( 'Menu', 'estatein' ); ?></span>
			<span class="c-header__toggle-bar" aria-hidden="true"></span>
			<span class="c-header__toggle-bar" aria-hidden="true"></span>
			<span class="c-header__toggle-bar" aria-hidden="true"></span>
		</button>
	</div>
</header>
