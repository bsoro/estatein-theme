<?php
/**
 * Repeater meta box base.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

use WP_Post;

/**
 * Declarative repeater groups (add/remove rows, multiple columns)
 * stored as JSON post meta — the theme's ACF-Repeater replacement.
 * Row management is a few lines of dependency-free admin JS.
 */
abstract class RepeaterMetaBox {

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
	 * Repeater groups keyed by group key.
	 *
	 * @return array<string, array{label: string, columns: array<string, string>}>
	 */
	abstract protected function groups(): array;

	/**
	 * Read stored rows for a group.
	 *
	 * @param int    $post_id Post id.
	 * @param string $group   Group key.
	 * @return array<int, array<string, string>>
	 */
	public static function rows( int $post_id, string $group ): array {
		$raw = get_post_meta( $post_id, '_estatein_rep_' . $group, true );

		if ( ! is_string( $raw ) || '' === $raw ) {
			return array();
		}

		$decoded = json_decode( $raw, true );

		if ( ! is_array( $decoded ) ) {
			return array();
		}

		return array_values(
			array_map(
				static fn( $row ): array => is_array( $row ) ? array_map( 'strval', $row ) : array(),
				$decoded
			)
		);
	}

	/**
	 * Hook registration.
	 */
	public function register(): void {
		add_action( 'add_meta_boxes', array( $this, 'add_box' ) );
		add_action( 'save_post', array( $this, 'save' ), 10, 2 );
		add_action( 'admin_footer', array( $this, 'row_script' ) );
	}

	/**
	 * Add the box on its post types.
	 *
	 * @param string $post_type Current post type.
	 */
	public function add_box( string $post_type ): void {
		if ( ! in_array( $post_type, $this->post_types(), true ) ) {
			return;
		}

		add_meta_box( $this->id(), $this->title(), array( $this, 'render' ), $post_type, 'normal', 'default' );
	}

	/**
	 * Render all groups.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render( WP_Post $post ): void {
		wp_nonce_field( $this->id(), $this->id() . '_nonce' );

		foreach ( $this->groups() as $group_key => $group ) {
			$rows = self::rows( $post->ID, $group_key );
			?>
			<div class="estatein-rep" data-estatein-rep>
				<h4><?php echo esc_html( $group['label'] ); ?></h4>
				<table class="widefat striped">
					<thead>
						<tr>
							<?php foreach ( $group['columns'] as $column_label ) : ?>
								<th><?php echo esc_html( $column_label ); ?></th>
							<?php endforeach; ?>
							<th style="width:60px"></th>
						</tr>
					</thead>
					<tbody data-estatein-rep-rows>
						<?php foreach ( $rows as $index => $row ) : ?>
							<tr>
								<?php foreach ( array_keys( $group['columns'] ) as $column_key ) : ?>
									<td>
										<input
											type="text"
											class="widefat"
											name="<?php echo esc_attr( sprintf( 'estatein_rep[%s][%d][%s]', $group_key, $index, $column_key ) ); ?>"
											value="<?php echo esc_attr( $row[ $column_key ] ?? '' ); ?>"
										>
									</td>
								<?php endforeach; ?>
								<td><button type="button" class="button-link-delete" data-estatein-rep-remove aria-label="<?php esc_attr_e( 'Remove row', 'estatein' ); ?>">&times;</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<template data-estatein-rep-template>
					<tr>
						<?php foreach ( array_keys( $group['columns'] ) as $column_key ) : ?>
							<td>
								<input
									type="text"
									class="widefat"
									data-name-template="<?php echo esc_attr( sprintf( 'estatein_rep[%s][__i__][%s]', $group_key, $column_key ) ); ?>"
								>
							</td>
						<?php endforeach; ?>
						<td><button type="button" class="button-link-delete" data-estatein-rep-remove aria-label="<?php esc_attr_e( 'Remove row', 'estatein' ); ?>">&times;</button></td>
					</tr>
				</template>
				<p><button type="button" class="button" data-estatein-rep-add><?php esc_html_e( 'Add Row', 'estatein' ); ?></button></p>
			</div>
			<?php
		}
	}

	/**
	 * Persist repeater rows as JSON.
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

		$submitted = wp_unslash( $_POST['estatein_rep'] ?? array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each cell sanitized below.
		$submitted = is_array( $submitted ) ? $submitted : array();

		foreach ( $this->groups() as $group_key => $group ) {
			$clean = array();

			foreach ( array_values( is_array( $submitted[ $group_key ] ?? null ) ? $submitted[ $group_key ] : array() ) as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}

				$clean_row = array();

				foreach ( array_keys( $group['columns'] ) as $column_key ) {
					$clean_row[ $column_key ] = sanitize_text_field( (string) ( $row[ $column_key ] ?? '' ) );
				}

				// Skip fully empty rows.
				if ( '' !== implode( '', $clean_row ) ) {
					$clean[] = $clean_row;
				}
			}

			$meta_key = '_estatein_rep_' . $group_key;

			if ( array() === $clean ) {
				delete_post_meta( $post_id, $meta_key );
			} else {
				update_post_meta( $post_id, $meta_key, (string) wp_json_encode( $clean ) );
			}
		}
	}

	/**
	 * Tiny row add/remove script, printed once per admin page.
	 */
	public function row_script(): void {
		$screen = get_current_screen();

		if ( null === $screen || ! in_array( $screen->post_type, $this->post_types(), true ) ) {
			return;
		}

		static $printed = false;

		if ( $printed ) {
			return;
		}

		$printed = true;
		?>
		<script>
		( function () {
			document.addEventListener( 'click', function ( event ) {
				var addButton = event.target.closest( '[data-estatein-rep-add]' );
				if ( addButton ) {
					var wrap = addButton.closest( '[data-estatein-rep]' );
					var body = wrap.querySelector( '[data-estatein-rep-rows]' );
					var template = wrap.querySelector( '[data-estatein-rep-template]' );
					var index = Date.now();
					var fragment = template.content.cloneNode( true );
					fragment.querySelectorAll( '[data-name-template]' ).forEach( function ( input ) {
						input.name = input.getAttribute( 'data-name-template' ).replace( '__i__', index );
					} );
					body.appendChild( fragment );
				}

				var removeButton = event.target.closest( '[data-estatein-rep-remove]' );
				if ( removeButton ) {
					removeButton.closest( 'tr' ).remove();
				}
			} );
		}() );
		</script>
		<?php
	}
}
