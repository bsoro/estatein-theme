<?php
/**
 * Front-end asset provider.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Providers;

use Estatein\Core\ServiceProvider;
use Estatein\Core\Vite;

/**
 * Enqueues Vite-built scripts and styles, self-hosted fonts,
 * and adds module/preload attributes.
 */
final class AssetsProvider extends ServiceProvider {

	private const JS_ENTRY  = 'resources/js/main.js';
	private const CSS_ENTRY = 'resources/scss/main.scss';

	/**
	 * Register hooks and container bindings.
	 */
	public function register(): void {
		$this->container->singleton( Vite::class, static fn(): Vite => new Vite() );

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_filter( 'script_loader_tag', array( $this, 'module_type' ), 10, 2 );
	}

	/**
	 * Enqueue theme styles and scripts.
	 */
	public function enqueue(): void {
		$vite = $this->container->get( Vite::class );
		assert( $vite instanceof Vite );

		if ( $vite->is_dev() ) {
			// Dev: Vite serves everything (HMR client + on-the-fly SCSS).
			wp_enqueue_script( 'estatein-vite-client', $vite->dev_origin() . '/@vite/client', array(), null, false ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Dev server asset.
			wp_enqueue_script( 'estatein-main', (string) $vite->asset( self::JS_ENTRY ), array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Dev server asset.

			return;
		}

		$css = $vite->asset( self::CSS_ENTRY );
		if ( $css ) {
			wp_enqueue_style( 'estatein-main', $css, array(), ESTATEIN_VERSION );
		}

		$js = $vite->asset( self::JS_ENTRY );
		if ( $js ) {
			wp_enqueue_script( 'estatein-main', $js, array(), ESTATEIN_VERSION, true );
		}

		$this->localize();
	}

	/**
	 * Expose REST config for the forms module.
	 */
	private function localize(): void {
		wp_add_inline_script(
			'estatein-main',
			'window.estatein = ' . wp_json_encode(
				array(
					'restUrl'   => esc_url_raw( rest_url( 'estatein/v1' ) ),
					'restNonce' => wp_create_nonce( 'wp_rest' ),
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Emit theme bundles as ES modules.
	 *
	 * @param string $tag    Rendered script tag.
	 * @param string $handle Script handle.
	 */
	public function module_type( string $tag, string $handle ): string {
		if ( in_array( $handle, array( 'estatein-main', 'estatein-vite-client' ), true ) ) {
			return str_replace( '<script ', '<script type="module" ', $tag );
		}

		return $tag;
	}
}
