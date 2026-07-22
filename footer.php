<?php
/**
 * CTA banner, site footer and closing body.
 * Figma footer: logo + newsletter column (423px input, mail +
 * send icons), five 16px link columns, full-bleed Grey/10 bottom
 * bar with copyright / terms left and circular social buttons right.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_template_part( 'template-parts/layout/cta' );

$estatein_socials = array(
	'facebook' => estatein_option( 'social_facebook' ),
	'linkedin' => estatein_option( 'social_linkedin' ),
	'twitter'  => estatein_option( 'social_twitter' ),
	'youtube'  => estatein_option( 'social_youtube' ),
);
$estatein_socials = array_filter( $estatein_socials );
?>

<footer class="c-footer">
	<div class="o-container c-footer__main">
		<div class="c-footer__brand">
			<?php estatein_the_component( 'logo' ); ?>

			<?php if ( estatein_option_enabled( 'newsletter_enabled' ) ) : ?>
				<form class="c-footer__newsletter" action="#" method="post" data-form="newsletter">
					<label class="u-visually-hidden" for="footer-newsletter-email"><?php esc_html_e( 'Email address', 'estatein' ); ?></label>
					<?php estatein_icon( 'mail', array( 'class' => 'c-footer__newsletter-icon' ) ); ?>
					<input type="email" id="footer-newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'estatein' ); ?>" required>
					<button type="submit" aria-label="<?php esc_attr_e( 'Subscribe', 'estatein' ); ?>">
						<?php estatein_icon( 'send' ); ?>
					</button>
				</form>
			<?php endif; ?>
		</div>

		<nav class="c-footer__columns" aria-label="<?php esc_attr_e( 'Footer', 'estatein' ); ?>">
			<?php
			// Footer columns mirror the primary structure; each column is a
			// top-level item with children in the same menu (depth 2).
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'c-footer__columns-list',
					'depth'          => 2,
					'fallback_cb'    => '__return_empty_string',
				)
			);
			?>
		</nav>
	</div>

	<div class="c-footer__bar">
		<div class="o-container c-footer__bar-inner">
			<p class="c-footer__legal">
				<span><?php echo esc_html( estatein_option( 'copyright_text' ) ); ?></span>
				<?php if ( '' !== estatein_option( 'terms_label' ) && '' !== estatein_option( 'terms_url' ) ) : ?>
					<a href="<?php echo esc_url( estatein_option( 'terms_url' ) ); ?>"><?php echo esc_html( estatein_option( 'terms_label' ) ); ?></a>
				<?php endif; ?>
			</p>

			<?php if ( array() !== $estatein_socials ) : ?>
				<ul class="c-footer__social">
					<?php foreach ( $estatein_socials as $estatein_network => $estatein_url ) : ?>
						<li>
							<a class="c-footer__social-link" href="<?php echo esc_url( $estatein_url ); ?>" rel="noopener noreferrer" target="_blank">
								<span class="u-visually-hidden"><?php echo esc_html( ucfirst( $estatein_network ) ); ?></span>
								<?php estatein_icon( $estatein_network ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
