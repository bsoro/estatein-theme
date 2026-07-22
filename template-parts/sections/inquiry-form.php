<?php
/**
 * Property inquiry form ("Let's Make it Happen").
 * Figma: 4-column field grid (labels 20 SemiBold, inputs Grey/10),
 * message textarea, consent checkbox + purple submit. Submits to
 * the estatein/v1/forms REST endpoint via resources/js/modules/forms.js.
 *
 * @package Estatein
 *
 * @var array{title?: string, intro?: string, selected_property?: string} $args
 */

declare( strict_types=1 );

$estatein_title = $args['title'] ?? __( "Let's Make it Happen", 'estatein' );
$estatein_intro = $args['intro'] ?? __( "Ready to take the first step toward your dream property? Fill out the form below, and our real estate wizards will work their magic to find your perfect match. Don't wait; let's embark on this exciting journey together.", 'estatein' );

$estatein_selected = $args['selected_property'] ?? '';

$estatein_types = get_terms(
	array(
		'taxonomy'   => 'property_type',
		'hide_empty' => false,
	)
);
$estatein_types = is_array( $estatein_types ) ? $estatein_types : array();
?>
<section class="o-container o-section c-inquiry<?php echo '' !== $estatein_selected ? ' c-inquiry--split' : ''; ?>" aria-labelledby="inquiry-title">
	<?php
	estatein_the_component(
		'section-header',
		array(
			'id'    => 'inquiry-title',
			'title' => $estatein_title,
			'intro' => $estatein_intro,
		)
	);
	?>

	<form class="c-form c-card c-inquiry-form" data-form="inquiry" novalidate>
		<div class="c-form__grid" style="--form-cols: 4;">
			<p class="c-form__field">
				<label class="c-form__label" for="inq-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
				<input class="c-form__input" type="text" id="inq-first-name" name="first_name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" required>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="inq-last-name"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
				<input class="c-form__input" type="text" id="inq-last-name" name="last_name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" required>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="inq-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
				<input class="c-form__input" type="email" id="inq-email" name="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" required>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="inq-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
				<input class="c-form__input" type="tel" id="inq-phone" name="phone" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>">
			</p>

			<?php if ( '' !== $estatein_selected ) : ?>
				<p class="c-form__field c-form__field--wide">
					<label class="c-form__label" for="inq-selected"><?php esc_html_e( 'Selected Property', 'estatein' ); ?></label>
					<input class="c-form__input" type="text" id="inq-selected" name="selected_property" value="<?php echo esc_attr( $estatein_selected ); ?>" readonly>
				</p>
			<?php else : ?>
				<p class="c-form__field">
					<label class="c-form__label" for="inq-location"><?php esc_html_e( 'Preferred Location', 'estatein' ); ?></label>
					<span class="c-form__select-wrap">
						<select class="c-form__select" id="inq-location" name="preferred_location">
							<option value=""><?php esc_html_e( 'Select Location', 'estatein' ); ?></option>
							<?php foreach ( \Estatein\Services\PropertyFilter::distinct_meta_values( 'location' ) as $estatein_loc ) : ?>
								<option value="<?php echo esc_attr( $estatein_loc ); ?>"><?php echo esc_html( $estatein_loc ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down' ); ?>
					</span>
				</p>
				<p class="c-form__field">
					<label class="c-form__label" for="inq-type"><?php esc_html_e( 'Property Type', 'estatein' ); ?></label>
					<span class="c-form__select-wrap">
						<select class="c-form__select" id="inq-type" name="property_type">
							<option value=""><?php esc_html_e( 'Select Property Type', 'estatein' ); ?></option>
							<?php foreach ( $estatein_types as $estatein_type ) : ?>
								<option value="<?php echo esc_attr( $estatein_type->name ); ?>"><?php echo esc_html( $estatein_type->name ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down' ); ?>
					</span>
				</p>
				<p class="c-form__field">
					<label class="c-form__label" for="inq-bathrooms"><?php esc_html_e( 'No. of Bathrooms', 'estatein' ); ?></label>
					<span class="c-form__select-wrap">
						<select class="c-form__select" id="inq-bathrooms" name="bathrooms">
							<option value=""><?php esc_html_e( 'Select no. of Bathrooms', 'estatein' ); ?></option>
							<?php foreach ( array( '1', '2', '3', '4+' ) as $estatein_n ) : ?>
								<option value="<?php echo esc_attr( $estatein_n ); ?>"><?php echo esc_html( $estatein_n ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down' ); ?>
					</span>
				</p>
				<p class="c-form__field">
					<label class="c-form__label" for="inq-bedrooms"><?php esc_html_e( 'No. of Bedrooms', 'estatein' ); ?></label>
					<span class="c-form__select-wrap">
						<select class="c-form__select" id="inq-bedrooms" name="bedrooms">
							<option value=""><?php esc_html_e( 'Select no. of Bedrooms', 'estatein' ); ?></option>
							<?php foreach ( array( '1', '2', '3', '4', '5+' ) as $estatein_n ) : ?>
								<option value="<?php echo esc_attr( $estatein_n ); ?>"><?php echo esc_html( $estatein_n ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down' ); ?>
					</span>
				</p>
				<p class="c-form__field c-form__field--half">
					<label class="c-form__label" for="inq-budget"><?php esc_html_e( 'Budget', 'estatein' ); ?></label>
					<span class="c-form__select-wrap">
						<select class="c-form__select" id="inq-budget" name="budget">
							<option value=""><?php esc_html_e( 'Select Budget', 'estatein' ); ?></option>
							<?php foreach ( \Estatein\Services\PropertyFilter::PRICE_RANGES as $estatein_value => $estatein_label ) : ?>
								<option value="<?php echo esc_attr( $estatein_label ); ?>"><?php echo esc_html( $estatein_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php estatein_icon( 'chevron-down' ); ?>
					</span>
				</p>
				<fieldset class="c-form__field c-form__field--half c-form__contact-method">
					<legend class="c-form__label"><?php esc_html_e( 'Preferred Contact Method', 'estatein' ); ?></legend>
					<span class="c-form__radio-row">
						<label class="c-form__radio">
							<input type="radio" name="contact_method" value="phone" checked>
							<span><?php esc_html_e( 'Phone', 'estatein' ); ?></span>
						</label>
						<label class="c-form__radio">
							<input type="radio" name="contact_method" value="email">
							<span><?php esc_html_e( 'Email', 'estatein' ); ?></span>
						</label>
					</span>
				</fieldset>
			<?php endif; ?>

			<p class="c-form__field c-form__field--wide">
				<label class="c-form__label" for="inq-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
				<textarea class="c-form__textarea" id="inq-message" name="message" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
			</p>
		</div>

		<?php // Honeypot — hidden from humans, filled by bots. ?>
		<p class="u-visually-hidden" aria-hidden="true">
			<label for="inq-website"><?php esc_html_e( 'Leave this field empty', 'estatein' ); ?></label>
			<input type="text" id="inq-website" name="website" tabindex="-1" autocomplete="off">
		</p>

		<div class="c-form__footer">
			<label class="c-form__consent">
				<input class="c-form__checkbox" type="checkbox" name="consent" value="1" required>
				<span><?php esc_html_e( 'I agree with Terms of Use and Privacy Policy', 'estatein' ); ?></span>
			</label>
			<button class="c-btn c-btn--primary" type="submit"><?php esc_html_e( 'Send Your Message', 'estatein' ); ?></button>
		</div>

		<p class="c-form__status" data-form-status role="status" aria-live="polite"></p>
	</form>
</section>
