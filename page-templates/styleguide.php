<?php
/**
 * Template Name: Styleguide
 * Template Post Type: page
 *
 * Internal design-system reference page. Renders every base
 * component with sample data for visual QA against Figma.
 * Not linked anywhere publicly.
 *
 * @package Estatein
 */

declare( strict_types=1 );

get_header();

$estatein_sample_meta = array(
	array(
		'icon'  => 'bed',
		'label' => __( '4-Bedroom', 'estatein' ),
	),
	array(
		'icon'  => 'bath',
		'label' => __( '3-Bathroom', 'estatein' ),
	),
	array(
		'icon'  => 'villa',
		'label' => __( 'Villa', 'estatein' ),
	),
);
?>

<main id="main-content" class="o-container o-section">

	<h1><?php esc_html_e( 'Styleguide', 'estatein' ); ?></h1>

	<section class="o-section" aria-label="Buttons">
		<h2><?php esc_html_e( 'Buttons', 'estatein' ); ?></h2>
		<p style="display:flex;gap:1rem;flex-wrap:wrap;margin-block-start:1.5rem;">
			<a class="c-btn c-btn--primary" href="#"><?php esc_html_e( 'Browse Properties', 'estatein' ); ?></a>
			<a class="c-btn c-btn--secondary" href="#"><?php esc_html_e( 'Learn More', 'estatein' ); ?></a>
			<a class="c-btn c-btn--tertiary" href="#"><?php esc_html_e( 'View All Properties', 'estatein' ); ?></a>
			<button type="button" class="c-btn c-btn--tertiary c-btn--icon" aria-label="<?php esc_attr_e( 'Next', 'estatein' ); ?>"><?php estatein_icon( 'arrow-right' ); ?></button>
		</p>
	</section>

	<section class="o-section" aria-label="Section header">
		<?php
		estatein_the_component(
			'section-header',
			array(
				'title'        => __( 'Featured Properties', 'estatein' ),
				'intro'        => __( 'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.', 'estatein' ),
				'action_label' => __( 'View All Properties', 'estatein' ),
				'action_url'   => '#',
			)
		);
		?>
	</section>

	<section class="o-section" aria-label="Property carousel">
		<div class="c-carousel" data-carousel>
			<div class="c-carousel__track" data-carousel-track>
				<?php for ( $estatein_i = 0; $estatein_i < 5; $estatein_i++ ) : ?>
					<?php
					estatein_the_component(
						'property-card',
						array(
							'title'   => __( 'Seaside Serenity Villa', 'estatein' ),
							'url'     => '#',
							'excerpt' => __( 'A stunning 4-bedroom, 3-bathroom villa in a peaceful suburban neighborhood...', 'estatein' ),
							'price'   => '$550,000',
							'meta'    => $estatein_sample_meta,
						)
					);
					?>
				<?php endfor; ?>
			</div>
			<?php
			estatein_the_component(
				'carousel-controls',
				array(
					'total' => 5,
					'label' => __( 'properties', 'estatein' ),
				)
			);
			?>
		</div>
	</section>

	<section class="o-section" aria-label="Badges">
		<h2><?php esc_html_e( 'Badges', 'estatein' ); ?></h2>
		<p style="display:flex;gap:0.625rem;flex-wrap:wrap;margin-block-start:1.5rem;">
			<?php foreach ( $estatein_sample_meta as $estatein_item ) : ?>
				<span class="c-badge"><?php estatein_icon( $estatein_item['icon'] ); ?><?php echo esc_html( $estatein_item['label'] ); ?></span>
			<?php endforeach; ?>
			<span class="c-badge c-badge--tag"><?php esc_html_e( 'Coastal Escapes - Where Waves Beckon', 'estatein' ); ?></span>
		</p>
	</section>

	<section class="o-section" aria-label="Forms">
		<h2><?php esc_html_e( 'Forms', 'estatein' ); ?></h2>
		<form class="c-form c-card" style="margin-block-start:1.5rem;" action="#" method="post">
			<div class="c-form__grid" style="--form-cols: 2;">
				<p class="c-form__field">
					<label class="c-form__label" for="sg-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
					<input class="c-form__input" type="text" id="sg-first-name" name="first_name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>">
				</p>
				<p class="c-form__field">
					<label class="c-form__label" for="sg-location"><?php esc_html_e( 'Preferred Location', 'estatein' ); ?></label>
					<span class="c-form__select-wrap">
						<select class="c-form__select" id="sg-location" name="location">
							<option value=""><?php esc_html_e( 'Select Location', 'estatein' ); ?></option>
							<option value="malibu"><?php esc_html_e( 'Malibu, California', 'estatein' ); ?></option>
						</select>
						<?php estatein_icon( 'chevron-down' ); ?>
					</span>
				</p>
				<p class="c-form__field c-form__field--wide">
					<label class="c-form__label" for="sg-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
					<textarea class="c-form__textarea" id="sg-message" name="message" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
				</p>
			</div>
			<div class="c-form__footer">
				<label class="c-form__consent">
					<input class="c-form__checkbox" type="checkbox" name="consent">
					<span><?php esc_html_e( 'I agree with Terms of Use and Privacy Policy', 'estatein' ); ?></span>
				</label>
				<button class="c-btn c-btn--primary" type="submit"><?php esc_html_e( 'Send Your Message', 'estatein' ); ?></button>
			</div>
		</form>
	</section>

</main>

<?php
get_footer();
