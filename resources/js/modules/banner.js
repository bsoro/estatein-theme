/**
 * Dismissible top banner.
 *
 * The banner renders `hidden` server-side to avoid a flash for
 * users who dismissed it; this module reveals it unless a
 * dismissal is stored in localStorage.
 */

const STORAGE_KEY = 'estatein:banner-dismissed';

function initBanner(banner) {
	let dismissed = false;

	try {
		dismissed = window.localStorage.getItem(STORAGE_KEY) === '1';
	} catch {
		// Storage unavailable (private mode) — show the banner.
	}

	if (dismissed) return;

	banner.hidden = false;

	banner.querySelector('[data-banner-close]')?.addEventListener('click', () => {
		banner.hidden = true;
		try {
			window.localStorage.setItem(STORAGE_KEY, '1');
		} catch {
			// Non-fatal.
		}
	});
}

export default function init(nodes) {
	nodes.forEach(initBanner);
}
