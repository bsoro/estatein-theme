<?php
/**
 * Section header component — sparkles marker, title, intro,
 * optional action button.
 *
 * @package Estatein
 *
 * @var array{
 *     title: string,
 *     intro?: string,
 *     action_label?: string,
 *     action_url?: string,
 *     level?: string,
 *     id?: string,
 * } $args
 */

declare( strict_types=1 );

$estatein_id           = $args['id'] ?? '';
$estatein_title        = $args['title'] ?? '';
$estatein_intro        = $args['intro'] ?? '';
$estatein_action_label = $args['action_label'] ?? '';
$estatein_action_url   = $args['action_url'] ?? '';
$estatein_level        = in_array( $args['level'] ?? 'h2', array( 'h1', 'h2', 'h3' ), true ) ? ( $args['level'] ?? 'h2' ) : 'h2';

if ( '' === $estatein_title ) {
	return;
}
?>
<header class="c-section-header">
	<div class="c-section-header__body">
		<span class="c-section-header__sparkles"><?php estatein_icon( 'sparkles' ); ?></span>
		<?php // The id is what section-level aria-labelledby points at. ?>
		<<?php echo esc_html( $estatein_level ); ?> class="c-section-header__title"<?php echo '' !== $estatein_id ? ' id="' . esc_attr( $estatein_id ) . '"' : ''; ?>><?php echo esc_html( $estatein_title ); ?></<?php echo esc_html( $estatein_level ); ?>>
		<?php if ( '' !== $estatein_intro ) : ?>
			<p class="c-section-header__intro"><?php echo esc_html( $estatein_intro ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $estatein_action_label && '' !== $estatein_action_url ) : ?>
		<a class="c-btn c-btn--tertiary c-section-header__action" href="<?php echo esc_url( $estatein_action_url ); ?>">
			<?php echo esc_html( $estatein_action_label ); ?>
		</a>
	<?php endif; ?>
</header>
