<?php
/**
 * Estatein theme bootstrap.
 *
 * All theme logic lives in the PSR-4 autoloaded `app/` directory.
 * This file only wires the autoloader and boots the Theme kernel.
 *
 * @package Estatein
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

define( 'ESTATEIN_VERSION', '0.1.0' );
define( 'ESTATEIN_PATH', get_template_directory() );
define( 'ESTATEIN_URI', get_template_directory_uri() );

// Composer autoloader (dev environments). Falls back to a minimal
// PSR-4 autoloader so the theme also runs from a plain zip install.
$estatein_autoload = ESTATEIN_PATH . '/vendor/autoload.php';

if ( is_readable( $estatein_autoload ) ) {
	require $estatein_autoload;
} else {
	spl_autoload_register(
		static function ( string $class_name ): void {
			if ( ! str_starts_with( $class_name, 'Estatein\\' ) ) {
				return;
			}

			$relative = substr( $class_name, strlen( 'Estatein\\' ) );
			$file     = ESTATEIN_PATH . '/app/' . str_replace( '\\', '/', $relative ) . '.php';

			if ( is_readable( $file ) ) {
				require $file;
			}
		}
	);
}

require ESTATEIN_PATH . '/app/helpers.php';

// Boot the theme.
add_action(
	'after_setup_theme',
	static function (): void {
		\Estatein\Theme::instance()->boot();
	},
	0
);
