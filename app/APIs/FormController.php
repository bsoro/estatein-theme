<?php
/**
 * REST endpoints for front-end forms.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\APIs;

use Estatein\PostTypes\Inquiry;
use Estatein\Services\ThemeOptions;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

/**
 * Handles inquiry / contact / newsletter submissions:
 * nonce-verified, honeypot-guarded, sanitized, stored as a
 * private `inquiry` post and forwarded via wp_mail.
 */
final class FormController {

	private const NAMESPACE = 'estatein/v1';

	/**
	 * Allowed form types and their admin labels.
	 *
	 * @var array<string, string>
	 */
	private const FORM_TYPES = array(
		'inquiry'    => 'Property Inquiry',
		'contact'    => 'Contact Message',
		'newsletter' => 'Newsletter Signup',
	);

	/**
	 * Hook route registration.
	 */
	public function register(): void {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register the submission route.
	 */
	public function register_routes(): void {
		register_rest_route(
			self::NAMESPACE,
			'/forms',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle' ),
				'permission_callback' => '__return_true', // Public form; abuse is limited by nonce + honeypot below.
				'args'                => array(
					'form'  => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_key',
					),
					'email' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_email',
					),
				),
			)
		);
	}

	/**
	 * Handle a submission.
	 *
	 * @param WP_REST_Request $request Incoming request.
	 *
	 * @phpstan-param WP_REST_Request<array<string, mixed>> $request
	 */
	public function handle( WP_REST_Request $request ): WP_REST_Response|WP_Error {
		// Same-origin check: the REST nonce ties the request to a real page view.
		if ( false === wp_verify_nonce( (string) $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
			return new WP_Error( 'estatein_invalid_nonce', __( 'Your session expired. Please reload the page and try again.', 'estatein' ), array( 'status' => 403 ) );
		}

		// Honeypot: bots fill every field; humans never see this one.
		if ( '' !== (string) $request->get_param( 'website' ) ) {
			return new WP_REST_Response( array( 'ok' => true ), 200 );
		}

		$form = (string) $request->get_param( 'form' );

		if ( ! isset( self::FORM_TYPES[ $form ] ) ) {
			return new WP_Error( 'estatein_invalid_form', __( 'Unknown form.', 'estatein' ), array( 'status' => 400 ) );
		}

		$email = (string) $request->get_param( 'email' );

		if ( ! is_email( $email ) ) {
			return new WP_Error( 'estatein_invalid_email', __( 'Please enter a valid email address.', 'estatein' ), array( 'status' => 400 ) );
		}

		if ( 'newsletter' !== $form && '1' !== (string) $request->get_param( 'consent' ) ) {
			return new WP_Error( 'estatein_consent_required', __( 'Please agree to the Terms of Use and Privacy Policy.', 'estatein' ), array( 'status' => 400 ) );
		}

		$fields = $this->collect_fields( $request );

		$post_id = wp_insert_post(
			array(
				'post_type'    => Inquiry::POST_TYPE,
				'post_status'  => 'private',
				'post_title'   => sprintf( '%s — %s', self::FORM_TYPES[ $form ], $email ),
				'post_content' => $this->format_fields( $fields ),
			),
			true
		);

		if ( $post_id instanceof WP_Error ) {
			return new WP_Error( 'estatein_store_failed', __( 'Something went wrong. Please try again later.', 'estatein' ), array( 'status' => 500 ) );
		}

		$this->notify( $form, $fields );

		return new WP_REST_Response(
			array(
				'ok'      => true,
				'message' => 'newsletter' === $form
					? __( 'Thanks for subscribing!', 'estatein' )
					: __( 'Thank you! Your message has been sent — we\'ll get back to you shortly.', 'estatein' ),
			),
			201
		);
	}

	/**
	 * Collect and sanitize whitelisted submission fields.
	 *
	 * @param WP_REST_Request $request Incoming request.
	 * @return array<string, string>
	 *
	 * @phpstan-param WP_REST_Request<array<string, mixed>> $request
	 */
	private function collect_fields( WP_REST_Request $request ): array {
		$whitelist = array(
			'first_name',
			'last_name',
			'email',
			'phone',
			'preferred_location',
			'property_type',
			'bedrooms',
			'bathrooms',
			'budget',
			'contact_method',
			'inquiry_type',
			'referral_source',
			'selected_property',
			'message',
		);

		$fields = array();

		foreach ( $whitelist as $key ) {
			$value = $request->get_param( $key );

			if ( is_string( $value ) && '' !== trim( $value ) ) {
				$fields[ $key ] = 'message' === $key
					? sanitize_textarea_field( $value )
					: sanitize_text_field( $value );
			}
		}

		return $fields;
	}

	/**
	 * Render fields as readable admin content.
	 *
	 * @param array<string, string> $fields Sanitized fields.
	 */
	private function format_fields( array $fields ): string {
		$lines = array();

		foreach ( $fields as $key => $value ) {
			$lines[] = ucwords( str_replace( '_', ' ', $key ) ) . ': ' . $value;
		}

		return implode( "\n", $lines );
	}

	/**
	 * Forward the submission to the site contact address.
	 *
	 * @param string                $form   Form type.
	 * @param array<string, string> $fields Sanitized fields.
	 */
	private function notify( string $form, array $fields ): void {
		$to = ThemeOptions::get( 'contact_email' );

		if ( '' === $to || ! is_email( $to ) ) {
			return;
		}

		wp_mail(
			$to,
			sprintf( '[%s] %s', get_bloginfo( 'name' ), self::FORM_TYPES[ $form ] ),
			$this->format_fields( $fields )
		);
	}
}
