<?php
/**
 * Contact form ("Let's Connect").
 * Figma: 3-column field grid — First/Last/Email, Phone/Inquiry Type/
 * Referral — then a full-width message textarea, consent checkbox and
 * purple submit. Posts to estatein/v1/forms with `form=contact`
 * (fields already whitelisted in FormController) via forms.js.
 *
 * @package Estatein
 *
 * @var array{title?: string, intro?: string} $args
 */

declare( strict_types=1 );

$estatein_title = $args['title'] ?? __( "Let's Connect", 'estatein' );
$estatein_intro = $args['intro'] ?? __( "We're excited to connect with you and learn more about your real estate goals. Use the form below to get in touch with Estatein. Whether you're a prospective client, partner, or simply curious about our services, we're here to answer your questions and provide the assistance you need.", 'estatein' );

/**
 * Options for the "Inquiry Type" select.
 *
 * @param array<int, string> $types Inquiry types.
 */
$estatein_inquiry_types = apply_filters(
	'estatein_contact_inquiry_types',
	array(
		__( 'Buying a property', 'estatein' ),
		__( 'Selling a property', 'estatein' ),
		__( 'Property management', 'estatein' ),
		__( 'Investment advisory', 'estatein' ),
		__( 'General question', 'estatein' ),
	)
);

/**
 * Options for the "How Did You Hear About Us?" select.
 *
 * @param array<int, string> $sources Referral sources.
 */
$estatein_sources = apply_filters(
	'estatein_contact_referral_sources',
	array(
		__( 'Search engine', 'estatein' ),
		__( 'Social media', 'estatein' ),
		__( 'Friend or family', 'estatein' ),
		__( 'Advertisement', 'estatein' ),
		__( 'Other', 'estatein' ),
	)
);
?>
<section class="o-container o-section c-inquiry" aria-labelledby="contact-form-title">
	<?php
	estatein_the_component(
		'section-header',
		array(
			'id'    => 'contact-form-title',
			'title' => $estatein_title,
			'intro' => $estatein_intro,
		)
	);
	?>

	<form class="c-form c-card c-inquiry-form" data-form="contact" novalidate>
		<div class="c-form__grid" style="--form-cols: 3;">
			<p class="c-form__field">
				<label class="c-form__label" for="con-first-name"><?php esc_html_e( 'First Name', 'estatein' ); ?></label>
				<input class="c-form__input" type="text" id="con-first-name" name="first_name" placeholder="<?php esc_attr_e( 'Enter First Name', 'estatein' ); ?>" required>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="con-last-name"><?php esc_html_e( 'Last Name', 'estatein' ); ?></label>
				<input class="c-form__input" type="text" id="con-last-name" name="last_name" placeholder="<?php esc_attr_e( 'Enter Last Name', 'estatein' ); ?>" required>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="con-email"><?php esc_html_e( 'Email', 'estatein' ); ?></label>
				<input class="c-form__input" type="email" id="con-email" name="email" placeholder="<?php esc_attr_e( 'Enter your Email', 'estatein' ); ?>" required>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="con-phone"><?php esc_html_e( 'Phone', 'estatein' ); ?></label>
				<input class="c-form__input" type="tel" id="con-phone" name="phone" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'estatein' ); ?>">
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="con-inquiry-type"><?php esc_html_e( 'Inquiry Type', 'estatein' ); ?></label>
				<span class="c-form__select-wrap">
					<select class="c-form__select" id="con-inquiry-type" name="inquiry_type">
						<option value=""><?php esc_html_e( 'Select Inquiry Type', 'estatein' ); ?></option>
						<?php foreach ( $estatein_inquiry_types as $estatein_type ) : ?>
							<option value="<?php echo esc_attr( $estatein_type ); ?>"><?php echo esc_html( $estatein_type ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php estatein_icon( 'chevron-down' ); ?>
				</span>
			</p>
			<p class="c-form__field">
				<label class="c-form__label" for="con-referral"><?php esc_html_e( 'How Did You Hear About Us?', 'estatein' ); ?></label>
				<span class="c-form__select-wrap">
					<select class="c-form__select" id="con-referral" name="referral_source">
						<option value=""><?php esc_html_e( 'Select', 'estatein' ); ?></option>
						<?php foreach ( $estatein_sources as $estatein_source ) : ?>
							<option value="<?php echo esc_attr( $estatein_source ); ?>"><?php echo esc_html( $estatein_source ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php estatein_icon( 'chevron-down' ); ?>
				</span>
			</p>

			<p class="c-form__field c-form__field--wide">
				<label class="c-form__label" for="con-message"><?php esc_html_e( 'Message', 'estatein' ); ?></label>
				<textarea class="c-form__textarea" id="con-message" name="message" placeholder="<?php esc_attr_e( 'Enter your Message here..', 'estatein' ); ?>"></textarea>
			</p>
		</div>

		<?php // Honeypot — hidden from humans, filled by bots. ?>
		<p class="u-visually-hidden" aria-hidden="true">
			<label for="con-website"><?php esc_html_e( 'Leave this field empty', 'estatein' ); ?></label>
			<input type="text" id="con-website" name="website" tabindex="-1" autocomplete="off">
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
