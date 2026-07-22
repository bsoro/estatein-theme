/**
 * Filter pills — toggle buttons that show/hide the items of the
 * sibling panel by slug (Contact page office regions). Items keep a
 * space-separated slug list in `data-tab-item`; `all` shows everything.
 */

function initTabs(root) {
	const buttons = Array.from(root.querySelectorAll('[data-tab-filter]'));
	const panel = root.parentElement?.querySelector('[data-tab-panel]');

	if (buttons.length === 0 || !panel) return;

	const items = Array.from(panel.querySelectorAll('[data-tab-item]'));

	function apply(filter) {
		buttons.forEach((button) => {
			const active = button.dataset.tabFilter === filter;
			button.classList.toggle('is-active', active);
			button.setAttribute('aria-pressed', String(active));
		});

		items.forEach((item) => {
			const slugs = (item.dataset.tabItem || '').split(' ').filter(Boolean);
			const visible = filter === 'all' || slugs.includes(filter);
			item.hidden = !visible;
		});
	}

	root.addEventListener('click', (event) => {
		const button = event.target.closest('[data-tab-filter]');
		if (button) apply(button.dataset.tabFilter);
	});
}

export default function init(nodes) {
	nodes.forEach(initTabs);
}
