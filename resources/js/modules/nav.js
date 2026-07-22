/**
 * Mobile navigation drawer.
 *
 * Toggles the primary nav overlay below the `lg` breakpoint:
 * syncs aria-expanded, locks page scroll, closes on Escape and
 * returns focus to the toggle.
 */

const OPEN_CLASS = 'is-nav-open';

function initNav(toggle) {
	const nav = document.getElementById(toggle.getAttribute('aria-controls'));
	if (!nav) return;

	const root = document.documentElement;

	const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

	function setOpen(open) {
		toggle.setAttribute('aria-expanded', String(open));
		root.classList.toggle(OPEN_CLASS, open);
	}

	toggle.addEventListener('click', () => setOpen(!isOpen()));

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && isOpen()) {
			setOpen(false);
			toggle.focus();
		}
	});

	// Close when a nav link is chosen (same-page anchors).
	nav.addEventListener('click', (event) => {
		if (event.target.closest('a') && isOpen()) {
			setOpen(false);
		}
	});

	// Reset state if the viewport grows past the drawer breakpoint.
	const mq = window.matchMedia('(min-width: 64em)');
	mq.addEventListener('change', (event) => {
		if (event.matches) setOpen(false);
	});
}

export default function init(nodes) {
	nodes.forEach(initNav);
}
