<?php
/**
 * Theme options via the native Settings API.
 *
 * All global content from the Figma design (top banner, contact
 * details, social links, CTA banner, footer) is editable here —
 * nothing is hardcoded in templates and no plugin is required.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services;

/**
 * Registers the "Theme Settings" admin page and provides
 * typed access to stored options with design defaults.
 */
final class ThemeOptions {

	public const OPTION_KEY = 'estatein_settings';

	/**
	 * Field definitions grouped by section.
	 * type: text | textarea | url | email | checkbox.
	 *
	 * @var array<string, array{label: string, fields: array<string, array{label: string, type: string, default: string}>}>
	 */
	private const SECTIONS = array(
		'banner'  => array(
			'label'  => 'Top Banner',
			'fields' => array(
				'banner_enabled'    => array(
					'label'   => 'Show top banner',
					'type'    => 'checkbox',
					'default' => '1',
				),
				'banner_text'       => array(
					'label'   => 'Banner text',
					'type'    => 'text',
					'default' => '✨Discover Your Dream Property with Estatein',
				),
				'banner_link_label' => array(
					'label'   => 'Banner link label',
					'type'    => 'text',
					'default' => 'Learn More',
				),
				'banner_link_url'   => array(
					'label'   => 'Banner link URL',
					'type'    => 'url',
					'default' => '',
				),
			),
		),
		'contact' => array(
			'label'  => 'Contact Information',
			'fields' => array(
				'contact_email'   => array(
					'label'   => 'Email address',
					'type'    => 'email',
					'default' => 'info@estatein.com',
				),
				'contact_phone'   => array(
					'label'   => 'Phone number',
					'type'    => 'text',
					'default' => '+1 (123) 456-7890',
				),
				'contact_address' => array(
					'label'   => 'Office address',
					'type'    => 'text',
					'default' => 'Main Headquarters',
				),
			),
		),
		'social'  => array(
			'label'  => 'Social Media',
			'fields' => array(
				'social_facebook' => array(
					'label'   => 'Facebook URL',
					'type'    => 'url',
					'default' => '',
				),
				'social_linkedin' => array(
					'label'   => 'LinkedIn URL',
					'type'    => 'url',
					'default' => '',
				),
				'social_twitter'  => array(
					'label'   => 'Twitter / X URL',
					'type'    => 'url',
					'default' => '',
				),
				'social_youtube'  => array(
					'label'   => 'YouTube URL',
					'type'    => 'url',
					'default' => '',
				),
			),
		),
		'cta'     => array(
			'label'  => 'CTA Banner',
			'fields' => array(
				'cta_enabled'      => array(
					'label'   => 'Show CTA banner above footer',
					'type'    => 'checkbox',
					'default' => '1',
				),
				'cta_title'        => array(
					'label'   => 'CTA title',
					'type'    => 'text',
					'default' => 'Start Your Real Estate Journey Today',
				),
				'cta_text'         => array(
					'label'   => 'CTA text',
					'type'    => 'textarea',
					'default' => 'Your dream property is just a click away. Whether you\'re looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way. Take the first step towards your real estate goals and explore our available properties or get in touch with our team for personalized assistance.',
				),
				'cta_button_label' => array(
					'label'   => 'CTA button label',
					'type'    => 'text',
					'default' => 'Explore Properties',
				),
				'cta_button_url'   => array(
					'label'   => 'CTA button URL',
					'type'    => 'url',
					'default' => '',
				),
			),
		),
		'footer'  => array(
			'label'  => 'Footer',
			'fields' => array(
				'newsletter_enabled' => array(
					'label'   => 'Show newsletter signup',
					'type'    => 'checkbox',
					'default' => '1',
				),
				'copyright_text'     => array(
					'label'   => 'Copyright text',
					'type'    => 'text',
					'default' => '@2023 Estatein. All Rights Reserved.',
				),
				'terms_label'        => array(
					'label'   => 'Terms link label',
					'type'    => 'text',
					'default' => 'Terms & Conditions',
				),
				'terms_url'          => array(
					'label'   => 'Terms link URL',
					'type'    => 'url',
					'default' => '',
				),
			),
		),
	);

	/**
	 * Cached options merged with defaults.
	 *
	 * @var array<string, string>|null
	 */
	private static ?array $cache = null;

	/**
	 * Hook into admin.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Read a single option (defaults applied).
	 *
	 * @param string $key Field key, e.g. `contact_email`.
	 */
	public static function get( string $key ): string {
		if ( null === self::$cache ) {
			$stored      = get_option( self::OPTION_KEY, array() );
			$stored      = is_array( $stored ) ? $stored : array();
			self::$cache = array_merge( self::defaults(), array_map( 'strval', $stored ) );
		}

		return self::$cache[ $key ] ?? '';
	}

	/**
	 * Whether a checkbox-type option is on.
	 *
	 * @param string $key Field key.
	 */
	public static function enabled( string $key ): bool {
		return '1' === self::get( $key );
	}

	/**
	 * Default values for every field.
	 *
	 * @return array<string, string>
	 */
	private static function defaults(): array {
		$defaults = array();

		foreach ( self::SECTIONS as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$defaults[ $key ] = $field['default'];
			}
		}

		return $defaults;
	}

	/**
	 * Add the settings page under Appearance.
	 */
	public function add_page(): void {
		add_theme_page(
			__( 'Theme Settings', 'estatein' ),
			__( 'Theme Settings', 'estatein' ),
			'manage_options',
			'estatein-settings',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Register the option, sections and fields.
	 */
	public function register_settings(): void {
		register_setting(
			'estatein_settings_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
			)
		);

		foreach ( self::SECTIONS as $section_key => $section ) {
			add_settings_section(
				'estatein_' . $section_key,
				$section['label'],
				'__return_null',
				'estatein-settings'
			);

			foreach ( $section['fields'] as $field_key => $field ) {
				add_settings_field(
					$field_key,
					$field['label'],
					array( $this, 'render_field' ),
					'estatein-settings',
					'estatein_' . $section_key,
					array(
						'key'       => $field_key,
						'type'      => $field['type'],
						'label_for' => 'estatein-' . $field_key,
					)
				);
			}
		}
	}

	/**
	 * Sanitize the whole settings array on save.
	 *
	 * @param mixed $input Raw input.
	 * @return array<string, string>
	 */
	public function sanitize( mixed $input ): array {
		$input = is_array( $input ) ? $input : array();
		$clean = array();

		foreach ( self::SECTIONS as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$raw = (string) ( $input[ $key ] ?? '' );

				$clean[ $key ] = match ( $field['type'] ) {
					'checkbox' => '' !== $raw ? '1' : '0',
					'url'      => esc_url_raw( $raw ),
					'email'    => sanitize_email( $raw ),
					'textarea' => sanitize_textarea_field( $raw ),
					default    => sanitize_text_field( $raw ),
				};
			}
		}

		return $clean;
	}

	/**
	 * Render a single field control.
	 *
	 * @param array{key: string, type: string} $args Field args.
	 */
	public function render_field( array $args ): void {
		$key   = $args['key'];
		$type  = $args['type'];
		$value = self::get( $key );
		$name  = self::OPTION_KEY . '[' . $key . ']';
		$id    = 'estatein-' . $key;

		switch ( $type ) {
			case 'checkbox':
				printf(
					'<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s>',
					esc_attr( $id ),
					esc_attr( $name ),
					checked( '1', $value, false )
				);
				break;

			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_textarea( $value )
				);
				break;

			default:
				printf(
					'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text">',
					esc_attr( 'url' === $type ? 'url' : ( 'email' === $type ? 'email' : 'text' ) ),
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value )
				);
		}
	}

	/**
	 * Render the settings page shell.
	 */
	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Estatein Theme Settings', 'estatein' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'estatein_settings_group' );
				do_settings_sections( 'estatein-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
