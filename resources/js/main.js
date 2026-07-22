/**
 * Estatein — main JS entry.
 *
 * Modules are imported statically when global (used on every page)
 * and dynamically when page-specific, so Vite can code-split them.
 */

// In dev, Vite injects styles through this import; in production the
// stylesheet is built separately and enqueued by PHP.
import '../scss/main.scss';

/**
 * Boot per-component modules based on DOM presence.
 * Each module exports a default init(rootElements) function.
 */
const moduleMap = new Map([
	['[data-carousel]', () => import('./modules/carousel.js')],
	['[data-nav-toggle]', () => import('./modules/nav.js')],
	['[data-banner]', () => import('./modules/banner.js')],
	['[data-form]', () => import('./modules/forms.js')],
	['[data-gallery]', () => import('./modules/gallery.js')],
	['[data-tabs]', () => import('./modules/tabs.js')],
]);

function boot() {
	moduleMap.forEach(async (factory, selector) => {
		const nodes = document.querySelectorAll(selector);
		if (!nodes.length) return;
		const { default: init } = await factory();
		init(nodes);
	});
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', boot);
} else {
	boot();
}
