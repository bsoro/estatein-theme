<?php
/**
 * Page hero band — full-width dark band with title + intro
 * (Properties / Services / Contact pages).
 * Figma: 1920×450-ish band on Grey/10 with bottom border,
 * H1 48–60, intro 18 Grey/60, content at the page gutter.
 *
 * @package Estatein
 *
 * @var array{title: string, intro?: string, flush?: bool} $args
 */

declare( strict_types=1 );

$estatein_title = $args['title'] ?? '';
$estatein_intro = $args['intro'] ?? '';
$estatein_flush = (bool) ( $args['flush'] ?? false ); // No bottom padding when content overlaps (search bar).

if ( '' === $estatein_title ) {
	return;
}
?>
<div class="c-page-hero<?php echo $estatein_flush ? ' c-page-hero--flush' : ''; ?>">
	<div class="o-container c-page-hero__inner">
		<h1 class="c-page-hero__title"><?php echo esc_html( $estatein_title ); ?></h1>
		<?php if ( '' !== $estatein_intro ) : ?>
			<p class="c-page-hero__intro"><?php echo esc_html( $estatein_intro ); ?></p>
		<?php endif; ?>
	</div>
</div>
