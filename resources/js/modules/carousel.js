/**
 * Carousel — scroll-snap track with prev/next buttons and an
 * "01 of NN" counter, as designed in the Figma carousels
 * (Featured Properties, Testimonials, FAQ, Clients).
 *
 * Markup contract:
 * <div data-carousel>
 *   <div data-carousel-track> …slides… </div>
 *   <span data-carousel-counter><b>01</b> of 10</span>
 *   <button data-carousel-prev>…</button>
 *   <button data-carousel-next>…</button>
 * </div>
 */

const pad = (n) => String(n).padStart(2, '0');

function initCarousel(root) {
	const track = root.querySelector('[data-carousel-track]');
	const prev = root.querySelector('[data-carousel-prev]');
	const next = root.querySelector('[data-carousel-next]');
	const counter = root.querySelector('[data-carousel-counter]');

	if (!track || track.children.length === 0) return;

	const slides = () => Array.from(track.children);

	/** Number of fully/partially visible slides per page. */
	const perPage = () => {
		const slideWidth = slides()[0].getBoundingClientRect().width;
		return Math.max(1, Math.round(track.clientWidth / slideWidth));
	};

	const pageCount = () => Math.max(1, Math.ceil(slides().length / perPage()));

	const currentPage = () => {
		const max = track.scrollWidth - track.clientWidth;
		if (max <= 0) return 0;
		return Math.round((track.scrollLeft / max) * (pageCount() - 1));
	};

	function update() {
		const page = currentPage();
		const total = pageCount();

		if (counter) {
			counter.innerHTML = `<b>${pad(page + 1)}</b> of ${pad(total)}`;
		}
		if (prev) prev.disabled = page <= 0;
		if (next) next.disabled = page >= total - 1;
	}

	function goTo(page) {
		const total = pageCount();
		const clamped = Math.min(Math.max(page, 0), total - 1);
		const max = track.scrollWidth - track.clientWidth;
		track.scrollTo({
			left: total > 1 ? (max / (total - 1)) * clamped : 0,
			behavior: 'smooth',
		});
	}

	prev?.addEventListener('click', () => goTo(currentPage() - 1));
	next?.addEventListener('click', () => goTo(currentPage() + 1));

	// Keep counter in sync with manual scrolling / swiping.
	let raf = 0;
	track.addEventListener(
		'scroll',
		() => {
			cancelAnimationFrame(raf);
			raf = requestAnimationFrame(update);
		},
		{ passive: true }
	);

	// Recalculate on resize (per-page count changes across breakpoints).
	const ro = new ResizeObserver(update);
	ro.observe(track);

	update();
}

export default function init(nodes) {
	nodes.forEach(initCarousel);
}
