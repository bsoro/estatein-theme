<?php
/**
 * "Explore Estatein's World" image collage.
 * Figma (`104:13642`): 1597×952 panel, 80px inset, a 2×(708.5px)
 * column grid — rows 236/236/280 — where the bottom-left cell holds
 * the heading + copy and the middle-right cell splits into two images.
 *
 * Images are whatever is attached to the page (menu order), so editors
 * just upload into the page's media. Up to six are placed.
 *
 * @package Estatein
 */

declare( strict_types=1 );

$estatein_images = get_posts(
	array(
		'post_type'      => 'attachment',
		'post_mime_type' => 'image',
		'post_parent'    => (int) get_the_ID(),
		'posts_per_page' => 6,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'inherit',
	)
);

if ( array() === $estatein_images ) {
	return;
}
?>
<section class="o-container o-section" aria-labelledby="collage-title">
	<div class="c-collage">
		<div class="c-collage__intro">
			<?php
			estatein_the_component(
				'section-header',
				array(
					'id'    => 'collage-title',
					'title' => __( "Explore Estatein's World", 'estatein' ),
					'intro' => __( 'Step inside the world of Estatein, where professionalism meets warmth, and expertise meets passion. Our gallery offers a glimpse into our team and workspaces, inviting you to get to know us better.', 'estatein' ),
				)
			);
			?>
		</div>

		<?php foreach ( $estatein_images as $estatein_image ) : ?>
			<figure class="c-collage__item">
				<?php echo wp_get_attachment_image( (int) $estatein_image->ID, 'large', false, array( 'loading' => 'lazy' ) ); ?>
			</figure>
		<?php endforeach; ?>
	</div>
</section>
