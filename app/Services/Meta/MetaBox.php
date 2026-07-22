<?php
/**
 * Reusable meta box base.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

use WP_Post;

/**
 * Declarative meta boxes: subclasses define fields once and get
 * rendering, nonce verification, sanitization, and registered
 * post meta (REST-visible) for free. This replaces ACF for the
 * structured fields the design needs.
 */
abstract class MetaBox {

	/**
	 * Unique meta box id (also nonce action).
	 */
	abstract protected function id(): string;

	/**
	 * Meta box title.
	 */
	abstract protected function title(): string;

	/**
	 * Post types the box appears on.
	 *
	 * @return string[]
	 */
	abstract protected function post_types(): array;

	/**
	 * Field definitions keyed by meta key (without prefix).
	 * type: text | number | checkbox | textarea.
	 *
	 * @return array<string, array{label: string, type: string, description?: string}>
	 */
	abstract protected function fields(): array;

	/**
	 * Whether the box should render for the given post.
	 * Override to scope (e.g. front page only).
	 *
	 * @param WP_Post $post Current post.
	 */
	protected function applies_to( WP_Post $post ): bool {
		return in_array( $post->post_type, $this->post_types(), true );
	}

	/**
	 * Meta key prefix — keys are stored as `_estatein_{key}`.
	 *
	 * @param string $key Field key without prefix.
	 */
	protected function meta_key( string $key ): string {
		return '_estatein_' . $key;
	}

	/**
	 * Hook registration.
	 */
	public function register(): void {
		add_action( 'add_meta_boxes', array( $this, 'add_box' ), 10, 2 );
		add_action( 'save_post', array( $this, 'save' ), 10, 2 );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Register post meta for REST/queries.
	 */
	public function register_meta(): void {
		foreach ( $this->fields() as $key => $field ) {
			foreach ( $this->post_types() as $post_type ) {
				register_post_meta(
					$post_type,
					$this->meta_key( $key ),
					array(
						'type'              => 'number' === $field['type'] ? 'number' : 'string',
						'single'            => true,
						'sanitize_callback' => static fn( $value ) => sanitize_text_field( (string) $value ),
						'auth_callback'     => static fn(): bool => current_user_can( 'edit_posts' ),
						'show_in_rest'      => true,
					)
				);
			}
		}
	}

	/**
	 * Add the box when it applies.
	 *
	 * @param string  $post_type Current post type.
	 * @param WP_Post $post      Current post.
	 */
	public function add_box( string $post_type, WP_Post $post ): void {
		if ( ! in_array( $post_type, $this->post_types(), true ) || ! $this->applies_to( $post ) ) {
			return;
		}

		add_meta_box(
			$this->id(),
			$this->title(),
			array( $this, 'render' ),
			$post_type,
			'normal',
			'default'
		);
	}

	/**
	 * Render all fields.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render( WP_Post $post ): void {
		wp_nonce_field( $this->id(), $this->id() . '_nonce' );

		echo '<table class="form-table" role="presentation"><tbody>';

		foreach ( $this->fields() as $key => $field ) {
			$meta_key = $this->meta_key( $key );
			$value    = (string) get_post_meta( $post->ID, $meta_key, true );
			$input_id = $this->id() . '-' . $key;

			echo '<tr><th scope="row"><label for="' . esc_attr( $input_id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

			switch ( $field['type'] ) {
				case 'checkbox':
					printf(
						'<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s>',
						esc_attr( $input_id ),
						esc_attr( $meta_key ),
						checked( '1', $value, false )
					);
					break;

				case 'textarea':
					printf(
						'<textarea id="%1$s" name="%2$s" rows="3" class="large-text">%3$s</textarea>',
						esc_attr( $input_id ),
						esc_attr( $meta_key ),
						esc_textarea( $value )
					);
					break;

				case 'number':
					printf(
						'<input type="number" step="any" id="%1$s" name="%2$s" value="%3$s" class="regular-text">',
						esc_attr( $input_id ),
						esc_attr( $meta_key ),
						esc_attr( $value )
					);
					break;

				default:
					printf(
						'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text">',
						esc_attr( $input_id ),
						esc_attr( $meta_key ),
						esc_attr( $value )
					);
			}

			if ( isset( $field['description'] ) ) {
				echo '<p class="description">' . esc_html( $field['description'] ) . '</p>';
			}

			echo '</td></tr>';
		}

		echo '</tbody></table>';
	}

	/**
	 * Persist fields with nonce + capability checks.
	 *
	 * @param int     $post_id Post id.
	 * @param WP_Post $post    Post object.
	 */
	public function save( int $post_id, WP_Post $post ): void {
		$nonce = sanitize_text_field( wp_unslash( $_POST[ $this->id() . '_nonce' ] ?? '' ) );

		if (
			'' === $nonce
			|| ! wp_verify_nonce( $nonce, $this->id() )
			|| ! in_array( $post->post_type, $this->post_types(), true )
			|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			|| ! current_user_can( 'edit_post', $post_id )
		) {
			return;
		}

		foreach ( $this->fields() as $key => $field ) {
			$meta_key = $this->meta_key( $key );
			$raw      = wp_unslash( $_POST[ $meta_key ] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per field type in the match below.
			$raw      = is_string( $raw ) ? $raw : '';

			$value = match ( $field['type'] ) {
				'checkbox' => '' !== $raw ? '1' : '',
				'textarea' => sanitize_textarea_field( $raw ),
				default    => sanitize_text_field( $raw ),
			};

			if ( '' === $value ) {
				delete_post_meta( $post_id, $meta_key );
			} else {
				update_post_meta( $post_id, $meta_key, $value );
			}
		}
	}
}
