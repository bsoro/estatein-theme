<?php
/**
 * Vite asset resolution.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Core;

/**
 * Resolves Vite entry points either from the dev server (when the
 * `dist/hot` marker written by the Vite plugin exists) or from the
 * production manifest with hashed filenames.
 */
final class Vite {

	private const HOT_FILE = ESTATEIN_PATH . '/dist/hot';
	private const MANIFEST = ESTATEIN_PATH . '/dist/.vite/manifest.json';

	/**
	 * Parsed manifest cache.
	 *
	 * @var array<string, array<string, mixed>>|null
	 */
	private ?array $manifest = null;

	/**
	 * Whether the Vite dev server is running.
	 */
	public function is_dev(): bool {
		return is_readable( self::HOT_FILE );
	}

	/**
	 * Dev server origin (contents of the hot file).
	 */
	public function dev_origin(): string {
		$origin = trim( (string) file_get_contents( self::HOT_FILE ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.

		return '' !== $origin ? $origin : 'http://localhost:5173';
	}

	/**
	 * Absolute URL for a source entry.
	 *
	 * @param string $entry Source path relative to the theme root, e.g. `resources/js/main.js`.
	 */
	public function asset( string $entry ): ?string {
		if ( $this->is_dev() ) {
			return $this->dev_origin() . '/' . ltrim( $entry, '/' );
		}

		$chunk = $this->manifest()[ $entry ] ?? null;

		return $chunk ? ESTATEIN_URI . '/dist/' . $chunk['file'] : null;
	}

	/**
	 * CSS files imported by a JS entry (production only).
	 *
	 * @param string $entry Source entry path.
	 * @return string[] Absolute URLs.
	 */
	public function entry_css( string $entry ): array {
		if ( $this->is_dev() ) {
			return array();
		}

		$chunk = $this->manifest()[ $entry ] ?? array();

		return array_map(
			static fn( string $file ): string => ESTATEIN_URI . '/dist/' . $file,
			$chunk['css'] ?? array()
		);
	}

	/**
	 * Lazily parse the production manifest.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	private function manifest(): array {
		if ( null === $this->manifest ) {
			$this->manifest = array();

			if ( is_readable( self::MANIFEST ) ) {
				$decoded        = json_decode( (string) file_get_contents( self::MANIFEST ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
				$this->manifest = is_array( $decoded ) ? $decoded : array();
			}
		}

		return $this->manifest;
	}
}
