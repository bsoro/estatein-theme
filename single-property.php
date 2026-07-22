<?php
/**
 * Property details.
 * Figma: title bar (name + location badge | price) → gallery card
 * (thumbs, twin main images, nav) → description + key features →
 * "Inquire About …" split form → pricing details (note bar,
 * listing price, four fee tables) → FAQ carousel.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();

while ( have_posts() ) :
	the_post();

	$estatein_id       = (int) get_the_ID();
	$estatein_location = estatein_meta( 'location', $estatein_id );
	$estatein_price    = estatein_format_price( estatein_meta( 'price', $estatein_id ) );
	$estatein_gallery  = estatein_property_gallery_ids( $estatein_id );
	$estatein_features = estatein_repeater( 'key_features', $estatein_id );

	$estatein_facts = array_filter(
		array(
			array(
				'icon'  => 'bed',
				'label' => __( 'Bedrooms', 'estatein' ),
				'value' => estatein_meta( 'bedrooms', $estatein_id ),
			),
			array(
				'icon'  => 'bath',
				'label' => __( 'Bathrooms', 'estatein' ),
				'value' => estatein_meta( 'bathrooms', $estatein_id ),
			),
			array(
				'icon'  => 'size',
				'label' => __( 'Area', 'estatein' ),
				'value' => estatein_format_area( estatein_meta( 'area', $estatein_id ) ),
			),
		),
		static fn( array $fact ): bool => '' !== $fact['value']
	);

	$estatein_fee_tables = array(
		'additional_fees'  => __( 'Additional Fees', 'estatein' ),
		'monthly_costs'    => __( 'Monthly Costs', 'estatein' ),
		'initial_costs'    => __( 'Total Initial Costs', 'estatein' ),
		'monthly_expenses' => __( 'Monthly Expenses', 'estatein' ),
	);
	?>

<main id="main-content">
	<article <?php post_class(); ?>>

		<div class="o-container o-section c-property">
			<header class="c-property__bar">
				<div class="c-property__heading">
					<h1 class="c-property__title"><?php the_title(); ?></h1>
					<?php if ( '' !== $estatein_location ) : ?>
						<span class="c-badge c-property__location">
							<?php estatein_icon( 'location' ); ?>
							<?php echo esc_html( $estatein_location ); ?>
						</span>
					<?php endif; ?>
				</div>
				<?php if ( '' !== $estatein_price ) : ?>
					<p class="c-property__price-wrap">
						<span class="c-property__price-label"><?php esc_html_e( 'Price', 'estatein' ); ?></span>
						<span class="c-property__price"><?php echo esc_html( $estatein_price ); ?></span>
					</p>
				<?php endif; ?>
			</header>

			<?php if ( array() !== $estatein_gallery ) : ?>
				<div class="c-gallery c-card" data-gallery>
					<?php if ( count( $estatein_gallery ) > 2 ) : ?>
						<ul class="c-gallery__thumbs" data-gallery-thumbs>
							<?php foreach ( $estatein_gallery as $estatein_index => $estatein_image_id ) : ?>
								<li>
									<button type="button" class="c-gallery__thumb<?php echo 0 === $estatein_index ? ' is-active' : ''; ?>" data-gallery-thumb="<?php echo esc_attr( (string) $estatein_index ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: image number. */ __( 'Show image %d', 'estatein' ), $estatein_index + 1 ) ); ?>">
										<?php echo wp_get_attachment_image( $estatein_image_id, 'estatein-thumb', false, array( 'loading' => 'lazy' ) ); ?>
									</button>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<div class="c-gallery__track" data-gallery-track>
						<?php foreach ( $estatein_gallery as $estatein_index => $estatein_image_id ) : ?>
							<figure class="c-gallery__slide" data-gallery-slide>
								<?php
								echo wp_get_attachment_image(
									$estatein_image_id,
									'estatein-gallery',
									false,
									array( 'loading' => 0 === $estatein_index ? 'eager' : 'lazy' )
								);
								?>
							</figure>
						<?php endforeach; ?>
					</div>

					<div class="c-gallery__nav">
						<button type="button" class="c-carousel__button" data-gallery-prev aria-label="<?php esc_attr_e( 'Previous image', 'estatein' ); ?>">
							<?php estatein_icon( 'arrow-left' ); ?>
						</button>
						<span class="c-gallery__dots" data-gallery-dots aria-hidden="true"></span>
						<button type="button" class="c-carousel__button" data-gallery-next aria-label="<?php esc_attr_e( 'Next image', 'estatein' ); ?>">
							<?php estatein_icon( 'arrow-right' ); ?>
						</button>
					</div>
				</div>
			<?php endif; ?>

			<div class="c-property__columns">
				<section class="c-card c-property__description" aria-label="<?php esc_attr_e( 'Description', 'estatein' ); ?>">
					<div>
						<h2 class="c-property__section-title"><?php esc_html_e( 'Description', 'estatein' ); ?></h2>
						<div class="c-property__content u-text-muted"><?php the_content(); ?></div>
					</div>

					<?php if ( array() !== $estatein_facts ) : ?>
						<ul class="c-property__facts">
							<?php foreach ( $estatein_facts as $estatein_fact ) : ?>
								<li class="c-property__fact">
									<span class="c-property__fact-label">
										<?php estatein_icon( $estatein_fact['icon'] ); ?>
										<?php echo esc_html( $estatein_fact['label'] ); ?>
									</span>
									<span class="c-property__fact-value"><?php echo esc_html( $estatein_fact['value'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</section>

				<?php if ( array() !== $estatein_features ) : ?>
					<section class="c-card c-property__features" aria-label="<?php esc_attr_e( 'Key features and amenities', 'estatein' ); ?>">
						<h2 class="c-property__section-title"><?php esc_html_e( 'Key Features and Amenities', 'estatein' ); ?></h2>
						<ul class="c-property__features-list">
							<?php foreach ( $estatein_features as $estatein_feature ) : ?>
								<?php if ( '' !== ( $estatein_feature['text'] ?? '' ) ) : ?>
									<li>
										<?php estatein_icon( 'check' ); ?>
										<span><?php echo esc_html( $estatein_feature['text'] ); ?></span>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
			</div>
		</div>

		<?php
		get_template_part(
			'template-parts/sections/inquiry-form',
			null,
			array(
				/* translators: %s: property title. */
				'title'             => sprintf( __( 'Inquire About %s', 'estatein' ), get_the_title() ),
				'intro'             => __( 'Interested in this property? Fill out the form below, and our real estate experts will get back to you with more details, including scheduling a viewing and answering any questions you may have.', 'estatein' ),
				'selected_property' => sprintf( '%s, %s', get_the_title(), $estatein_location ),
			)
		);
		?>

		<section class="o-container o-section c-pricing" aria-labelledby="pricing-title">
			<?php
			estatein_the_component(
				'section-header',
				array(
					'id'    => 'pricing-title',
					'title' => __( 'Comprehensive Pricing Details', 'estatein' ),
					'intro' => __( 'At Estatein, transparency is key. We want you to have a clear understanding of all costs associated with your property investment. Below, we break down the pricing for this property, including additional fees and monthly costs.', 'estatein' ),
				)
			);
			?>

			<p class="c-pricing__note">
				<strong><?php esc_html_e( 'Note', 'estatein' ); ?></strong>
				<span><?php esc_html_e( 'The figures provided above are estimates and may vary depending on the property, location, and individual circumstances.', 'estatein' ); ?></span>
			</p>

			<div class="c-pricing__layout">
				<?php if ( '' !== $estatein_price ) : ?>
					<p class="c-pricing__listing">
						<span class="c-pricing__listing-label"><?php esc_html_e( 'Listing Price', 'estatein' ); ?></span>
						<span class="c-pricing__listing-value"><?php echo esc_html( $estatein_price ); ?></span>
					</p>
				<?php endif; ?>

				<div class="c-pricing__tables">
					<?php foreach ( $estatein_fee_tables as $estatein_group => $estatein_table_title ) : ?>
						<?php
						$estatein_rows = estatein_repeater( $estatein_group, $estatein_id );
						if ( array() === $estatein_rows ) {
							continue;
						}
						?>
						<section class="c-pricing__table" aria-label="<?php echo esc_attr( $estatein_table_title ); ?>">
							<header class="c-pricing__table-head">
								<h3><?php echo esc_html( $estatein_table_title ); ?></h3>
							</header>
							<ul class="c-pricing__rows">
								<?php foreach ( $estatein_rows as $estatein_row ) : ?>
									<li class="c-pricing__row">
										<span class="c-pricing__row-label"><?php echo esc_html( $estatein_row['label'] ?? '' ); ?></span>
										<span class="c-pricing__row-value">
											<strong><?php echo esc_html( $estatein_row['amount'] ?? '' ); ?></strong>
											<?php if ( '' !== ( $estatein_row['note'] ?? '' ) ) : ?>
												<span class="c-pricing__row-note"><?php echo esc_html( $estatein_row['note'] ); ?></span>
											<?php endif; ?>
										</span>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php get_template_part( 'template-parts/sections/faq' ); ?>

	</article>
</main>

	<?php
endwhile;

get_footer();
